<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Newsletter Subscribers - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .main-content {
            padding: 1rem;
        }

        .page-header {
            background: linear-gradient(135deg, #11abe3, #0077ab);
            color: white;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .search-bar-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .search-bar-container .input-group {
            max-width: 300px;
            width: 100%;
        }

        table thead {
            background-color: #1f2937;
            color: #cbd5e1;
        }

        table tbody tr:hover {
            background-color: #e2e8f0;
        }

        .btn-group .btn {
            margin-right: 5px;
            white-space: nowrap;
        }
        .modal-header.bg-primary {
            background-color: #0077ab !important;
            color: white !important;
        }

        .pagination {
            justify-content: center;
            margin-top: 20px;
        }

        .pagination .page-link {
            color: #0077ab;
        }

        .pagination .active .page-link {
            background-color: #0077ab;
            color: white;
        }

        /* Responsive Design */
        @media (min-width: 1025px) and (max-width: 1299px) {
            .main-content {
                margin-left: 250px;
                padding: 1rem 10rem;
                min-height: 100vh;
                transition: all 0.3s ease;
            }

            .table-responsive {
                min-height: 463px;
                height: 450px;
            }
        }

        @media (min-width: 1300px) {
            .main-content {
                margin-left: 173px;
                padding: 1rem 10rem;
                min-height: 100vh;
                transition: all 0.3s ease;
            }

            .table-responsive {
                min-height: 463px;
                height: 450px;
            }
        }

        @media (max-width: 768px) {
            table thead {
                display: none;
            }

            table tbody tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 10px;
                background: white;
            }

            table tbody tr td {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }

            table tbody tr td:last-child {
                border-bottom: none;
            }

            table tbody tr td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #6b7280;
                flex-basis: 45%;
            }

            td[data-label="Actions"] .btn-group {
                flex-wrap: wrap;
                gap: 5px;
            }
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content container">
    <div class="page-header">
        <h2>Newsletter Subscribers</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" id="successAlert" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" id="errorAlert" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


    <a href="{{ route('admin.newsletter.export') }}" class="btn btn-primary mb-3">Export CSV</a>

    <!-- Search -->
  <!-- Search -->
 <div class="search-bar-container">
        <div class="input-group">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search...">
        </div>
    </div>


    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="newsletterTable">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Email</th>
                    <th>Subscribed At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($subscribers as $index => $subscriber)
                <tr>
                    <td data-label="S.N.">{{ $index + 1 }}</td>
                    <td data-label="Email" class="subscriber-email">{{ $subscriber->email }}</td>
                    <td data-label="Subscribed At">{{ $subscriber->created_at->format('Y-m-d H:i') }}</td>
                    <td data-label="Actions">
                        <div class="btn-group">
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $subscriber->id }})">Delete</button>
                        </div>
                        <form id="delete-form-{{ $subscriber->id }}" action="{{ route('admin.newsletter.destroy', $subscriber->id) }}" method="POST" style="display: none;">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No subscribers found.</td></tr>
            @endforelse

            <tr id="noResultsRow" style="display: none;">
                <td colspan="4" class="text-center text-muted">No subscribers match your search.</td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
   <!-- Pagination -->
<div class="pagination">
    {{ $subscribers->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
</div>

</div>

<!-- Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this subscriber?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="modalDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss alert
    document.addEventListener('DOMContentLoaded', function () {
        const alert = document.getElementById('successAlert');
        if (alert) {
            setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }, 4000);
        }
          const errorAlert = document.getElementById('errorAlert');
    if (errorAlert) {
        setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(errorAlert).close();
        }, 4000);
    }

        // Live search
        const searchInput = document.getElementById('liveSearch');
        const rows = document.querySelectorAll('#newsletterTable tbody tr');
        const noResultsRow = document.getElementById('noResultsRow');

        searchInput.addEventListener('input', function () {
            const value = this.value.toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                if (row.id === 'noResultsRow') return;
                const email = row.querySelector('.subscriber-email')?.textContent.toLowerCase() || '';
                const match = email.includes(value);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
        });
    });

    let deleteSubscriberId = null;
    function confirmDelete(id) {
        deleteSubscriberId = id;
        const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    }

    document.getElementById('modalDeleteBtn')?.addEventListener('click', () => {
        if (deleteSubscriberId) {
            document.getElementById(`delete-form-${deleteSubscriberId}`)?.submit();
        }
    });
</script>

</body>
</html>
