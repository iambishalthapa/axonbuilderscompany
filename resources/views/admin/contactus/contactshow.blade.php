<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Contact Us</title>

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

        .table-responsive {
            overflow-x: auto;
            min-height: 450px;
            height: 450px;
        }

        table thead {
            background-color: #1f2937;
            color: #cbd5e1;
        }

        table tbody tr:hover {
            background-color: #e2e8f0;
        }

        tr.selectable-row {
            cursor: pointer;
        }

        .btn-group .btn {
            margin-right: 5px;
            white-space: nowrap;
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

        .modal-content {
            border-radius: 12px;
        }

        .modal-header.bg-primary {
            background-color: #0077ab !important;
            color: white !important;
        }

        /* Wrap long words in modal body to prevent overflow */
        .modal-body p {
            word-wrap: break-word;     /* For legacy browsers */
            overflow-wrap: break-word; /* Standard */
            word-break: break-word;    /* Break long words */
        }

        /* Responsive Layout Adjustments */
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

        /* Mobile Table */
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
                cursor: pointer;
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
        <h2>Manage Contact Us</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="search-bar-container">
        <div class="input-group">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search by Name..." />
               <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <form id="bulkDeleteForm" action="{{ route('admin.contactus.bulkdelete') }}" method="POST">
        @csrf
        @method('DELETE')

        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" id="deleteSelectedBtn" disabled>
                 <i class="bi bi-trash"></i>Delete Selected
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle w-100" id="contactTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll" class="form-check-input" /></th>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Received At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $index => $contact)
                        <tr class="selectable-row" data-id="{{ $contact->id }}">
                            <td data-label="Select">
                                <input type="checkbox" name="ids[]" value="{{ $contact->id }}" class="contactCheckbox form-check-input" />
                            </td>
                            <td data-label="#">{{ $index + 1 }}</td>
                            <td data-label="Full Name" class="contact-name">{{ $contact->fullname }}</td>
                            <td data-label="Email">{{ $contact->email }}</td>
                            <td data-label="Phone">{{ $contact->phone }}</td>
                            <td data-label="Message">{{ Str::limit($contact->message, 30, '...') }}</td>
                            <td data-label="Received At">{{ $contact->created_at->format('Y-m-d H:i') }}</td>
                            <td data-label="Actions">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $contact->id }}" onclick="markAsRead({{ $contact->id }})"><i class="bi bi-eye"></i>View</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div class="modal fade" id="viewModal{{ $contact->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $contact->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="viewModalLabel{{ $contact->id }}">Message from {{ $contact->fullname }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Email:</strong> {{ $contact->email }}</p>
                                        <p><strong>Phone:</strong> {{ $contact->phone }}</p>
                                        <hr>
                                        <p><strong>Message:</strong></p>
                                        <p>{{ $contact->message }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No contact us available.</td></tr>
                    @endforelse

                    <tr id="noResultsRow" style="display: none;">
                        <td colspan="8" class="text-center text-muted">No contact us found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete the selected contacts? This action cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="pagination">
        {{ $contacts->withQueryString()->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alert = document.getElementById('successAlert');
        if (alert) {
            setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }, 4000);
        }

        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.contactCheckbox');
        const deleteBtn = document.getElementById('deleteSelectedBtn');

        selectAll?.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = this.checked);
            toggleDeleteButton();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', toggleDeleteButton);
        });

        function toggleDeleteButton() {
            deleteBtn.disabled = document.querySelectorAll('.contactCheckbox:checked').length === 0;
        }

        const searchInput = document.getElementById('liveSearch');
        const rows = document.querySelectorAll('#contactTable tbody tr');
        const noResultsRow = document.getElementById('noResultsRow');

        searchInput.addEventListener('input', function () {
            const value = this.value.toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                if (row.id === 'noResultsRow') return;
                const nameCell = row.querySelector('.contact-name');
                const match = nameCell && nameCell.textContent.toLowerCase().includes(value);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
        });

        function isSmallScreen() {
            return window.matchMedia("(max-width: 768px)").matches;
        }

        rows.forEach(row => {
            if (row.id === 'noResultsRow') return;

            row.addEventListener('click', function (e) {
                if (e.target.closest('button, input[type="checkbox"], a, .btn')) return;
                if (isSmallScreen()) {
                    const checkbox = this.querySelector('.contactCheckbox');
                    if (checkbox) {
                        checkbox.checked = !checkbox.checked;
                        checkbox.dispatchEvent(new Event('change'));
                    }
                }
            });

            const checkbox = row.querySelector('.contactCheckbox');
            checkbox?.addEventListener('click', e => e.stopPropagation());
        });
    });

    function markAsRead(id) {
        fetch(`/admin/contactus/mark-read/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
    }
</script>

</body>
</html>
