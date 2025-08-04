<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Projects</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        html, body {
            margin: 0; padding: 0;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: margin-left 0.3s ease;
        }

        .sidebar-collapsed .main-content {
            margin-left: 0 !important;
        }

        .main-content {
            padding: 1rem;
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

        h2 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .page-header {
            background: linear-gradient(135deg, #11abe3, #0077ab);
            color: white !important;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
         .table-responsive {
            overflow-x: auto;
        }

        .page-header h2 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .search-bar-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            max-width: 100%;
            overflow: hidden;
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

        img.project-thumb {
            width: 90px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .btn-group .btn {
            margin-right: 5px;
            white-space: nowrap;
        }

        .modal-content {
            border-radius: 12px;
            max-width: 850px;
            margin: auto;
        }

        .modal-body img {
            max-width: 100%;
            border-radius: 6px;
            margin-top: 15px;
        }

        .modal-body p {
            word-break: break-word;
            white-space: normal;
        }

        /* Responsive table (collapse view) */
        @media (max-width: 768px) {
            table {
                width: 100% !important;
                border-collapse: separate;
                border-spacing: 0 12px;
            }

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
                box-shadow: 0 2px 4px rgb(0 0 0 / 0.05);
            }

            table tbody tr td {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
                white-space: normal;
                word-break: break-word;
            }

            table tbody tr td:last-child {
                border-bottom: none;
            }

            table tbody tr td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #6b7280;
                flex-basis: 45%;
                white-space: normal;
                padding-right: 10px;
            }

            td[data-label="Actions"] .btn-group {
                flex-wrap: wrap;
                gap: 5px;
            }

            /* Prevent image overflow on small screens */
            img.project-thumb {
                width: 70px;
                height: 50px;
            }
        }

        .pagination {
            justify-content: center;
            margin-top: 2px;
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

        /* No results row styling */
        #noResultsRow {
            background: none !important;
            border: none !important;
        }

        #noResultsRow td {
            text-align: center;
            font-style: italic;
            color: #6c757d;
            padding: 20px 0;
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content container">

    <div class="page-header">
        <h2 Style="color: white !important;">Manage Projects</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="search-bar-container">
        <div class="input-group">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search projects..." autocomplete="off" />
              <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <div class="table-responsive" style="overflow-x:auto;">
        <table class="table table-striped table-hover align-middle" id="projectTable" style="min-width: 100%;">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Project Title</th>
                    <th>Image</th>
                    <th>Date</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $index => $project)
                <tr>
                    <td data-label="S.N.">{{ $index + 1 }}</td>
                    <td data-label="Project Title" class="project-title">{{ $project->feature_project_title }}</td>
                    <td data-label="Image">
                        <img src="{{ asset('storage/' . $project->project_image) }}" alt="Project Image" class="project-thumb" />
                    </td>
                    <td data-label="Date">{{ $project->project_date }}</td>
                    <td data-label="Address">{{ $project->address }}</td>
                    <td data-label="Actions">
                        <div class="btn-group">
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $project->id }}">
                                <i class="bi bi-eye"></i>
                                View
                            </button>

                            <a href="{{ route('admin.project.projects.edit', $project->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i>
                            Edit</a>

                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $project->id }}">
                                <i class="bi bi-trash"></i>
                                Delete
                            </button>
                        </div>

                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal{{ $project->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $project->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="viewModalLabel{{ $project->id }}">{{ $project->feature_project_title }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Short Description:</strong></p>
                                        <p>{{ $project->feature_project_description }}</p>

                                        <p><strong>Written Description:</strong></p>
                                        <p>{!! nl2br(e($project->written_description)) !!}</p>

                                        @if($project->featureImages->count() > 0)
                                            <p><strong>Feature Images:</strong></p>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($project->featureImages as $image)
                                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Feature Image" width="120" class="img-thumbnail" />
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $project->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $project->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $project->id }}">Confirm Delete</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete "<strong>{{ $project->feature_project_title }}</strong>"?
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('admin.project.projects.destroy', $project->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
               @empty
        <tr>
            <td colspan="6" class="text-center text-muted">No Product available.</td>
        </tr>
    @endforelse

    <!-- For live search "no results" fallback -->
    <tr id="noResultsRow" style="display: none;">
        <td colspan="6" class="text-center text-muted">No Product found.</td>
    </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $projects->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto dismiss alerts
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

        // Live search functionality
        const searchInput = document.getElementById('liveSearch');
        const rows = document.querySelectorAll('#projectTable tbody tr');
        const noResultsRow = document.getElementById('noResultsRow');

        searchInput.addEventListener('input', function () {
            const value = this.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                if (row.id === 'noResultsRow') return;

                // Check if project title contains the search term
                const title = row.querySelector('.project-title')?.textContent.toLowerCase() || '';
                const date = row.querySelector('td[data-label="Date"]')?.textContent.toLowerCase() || '';
                const address = row.querySelector('td[data-label="Address"]')?.textContent.toLowerCase() || '';

                if (title.includes(value) || date.includes(value) || address.includes(value)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (noResultsRow) {
                noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        });
    });
</script>

</body>
</html>
