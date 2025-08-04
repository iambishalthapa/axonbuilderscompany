<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Services</title>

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

        .table-responsive {
            overflow-x: auto;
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

        img.service-thumb {
            width: 90px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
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
        }

        .modal-content {
            border-radius: 12px;
        }

        .modal-body img {
            max-width: 100%;
            margin-top: 10px;
        }
/* For screens between 1025px and 1299px */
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

/* For screens 1300px and above */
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


        /* Responsive table (collapse view) */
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

        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .modal-header.bg-primary {
            background-color: #0077ab !important;
            color: white !important;
        }

        .pagination .page-link {
            color: #0077ab;
        }

        .pagination .active .page-link {
            background-color: #0077ab;
            color: white;
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content container">
    <div class="page-header">
        <h2>Manage Services</h2>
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


    <div class="search-bar-container">
        <div class="input-group">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search...">
              <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="serviceTable">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($services as $index => $service)
                <tr>
                    <td data-label="S.N.">{{ $index + 1 }}</td>
                    <td data-label="Title" class="service-title">{{ $service->services_title }}</td>
                    <td data-label="Image">
                        <img src="{{ asset('databaseimages/services/' . $service->services_image) }}" alt="Service Image" class="service-thumb" />
                    </td>
                    <td data-label="Actions">
                        <div class="btn-group">
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $service->id }}"><i class="bi bi-eye"></i>
                                View</button>
                            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i>
                            Edit</a>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $service->id }}"><i class="bi bi-trash"></i>
                            Delete</button>
                        </div>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $service->id }}">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Confirm Delete</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>{{ $service->services_title }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{ route('services.destroy', $service->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger" type="submit">Yes, Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal{{ $service->id }}">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">{{ $service->services_title }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Short Description:</strong></p>
                                        <p>{{ $service->short_description }}</p>
                                        <p><strong>Written Description:</strong></p>
                                        <p>{{ $service->written_description }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No services available.</td></tr>
            @endforelse

            <tr id="noResultsRow" style="display: none;">
                <td colspan="4" class="text-center text-muted">No services found.</td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $services->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const successAlert = document.getElementById('successAlert');
if (successAlert) {
    setTimeout(() => {
        bootstrap.Alert.getOrCreateInstance(successAlert).close();
    }, 4000);
}

const errorAlert = document.getElementById('errorAlert');
if (errorAlert) {
    setTimeout(() => {
        bootstrap.Alert.getOrCreateInstance(errorAlert).close();
    }, 4000);
}


        const searchInput = document.getElementById('liveSearch');
        const rows = document.querySelectorAll('#serviceTable tbody tr');
        const noResultsRow = document.getElementById('noResultsRow');

        searchInput.addEventListener('input', function () {
            const value = this.value.toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                if (row.id === 'noResultsRow') return;
                const title = row.querySelector('.service-title')?.textContent.toLowerCase() || '';
                const match = title.includes(value);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
        });
    });
</script>
</body>
</html>
