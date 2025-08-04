<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Careers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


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
            min-height: 450px;
            height: 450px;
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

        .expired {
            color: red;
            font-weight: bold;
        }

        tr.selectable-row {
            cursor: pointer;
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

        /* Responsive table for mobile */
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

        /* Modal custom styling */
        .modal-content {
            border-radius: 12px;
        }
        .modal-header.bg-primary {
            background-color: #0077ab !important;
            color: white !important;
        }
        .modal-body p {
            white-space: pre-wrap; /* Preserve formatting */
            word-break: break-word; /* Wrap long words */
            overflow-wrap: break-word; /* Additional wrap */
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content container">

    <div class="page-header">
        <h2>Manage Careers</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="search-bar-container">
        <div class="input-group">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search by Title..." />
        <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
        <a href="{{ route('career.create') }}" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Add New Career</a>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"> <i class="bi bi-trash3 me-1"></i> 
            Delete Selected
        </button>
    </div>

    <form action="{{ route('career.destroy') }}" method="POST" id="deleteForm">
        @csrf
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="careerTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll" class="form-check-input" /></th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Expiry Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($careers as $career)
                        <tr class="selectable-row" data-id="{{ $career->id }}">
                            <td data-label="Select">
                                <input type="checkbox" name="ids[]" value="{{ $career->id }}" class="careerCheckbox form-check-input" />
                            </td>
                            <td data-label="Title" class="career-title">{{ $career->title }}</td>
                            <td data-label="Type">{{ ucfirst(str_replace('-', ' ', $career->type)) }}</td>
                            <td data-label="Location">{{ $career->location }}</td>
                            <td data-label="Expiry Date" class="{{ $career->expiry_date < date('Y-m-d') ? 'expired' : '' }}">
                                {{ $career->expiry_date }}
                            </td>
                            <td data-label="Actions">
                                <div class="btn-group">
                                    <a href="{{ route('career.edit', $career->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <button
                                        type="button"
                                        class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewMoreModal{{ $career->id }}"
                                    >
                                        View More
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- View More Modal -->
                        <div class="modal fade" id="viewMoreModal{{ $career->id }}" tabindex="-1" aria-labelledby="viewMoreModalLabel{{ $career->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary">
                                        <h5 class="modal-title" id="viewMoreModalLabel{{ $career->id }}">{{ $career->title }} - Details</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Minimum Qualifications:</strong></p>
                                        <p>{{ $career->minimum_qualifications }}</p>

                                        <p><strong>Description:</strong></p>
                                        <p>{{ $career->description }}</p>

                                        <p><strong>Responsibilities:</strong></p>
                                        <p>{{ $career->responsibilities }}</p>

                                        @if($career->others)
                                            <p><strong>Others:</strong></p>
                                            <p>{{ $career->others }}</p>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No career available.</td></tr>
                    @endforelse

                    <tr id="noResultsRow" style="display: none;">
                        <td colspan="6" class="text-center text-muted">No career found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>

    <div class="pagination">
        {{ $careers->links('vendor.pagination.bootstrap-5') }}
    </div>

</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the selected careers? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitDeleteForm()">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto dismiss success alert
        const alert = document.getElementById('successAlert');
        if (alert) {
            setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }, 4000);
        }

        // Select All checkbox logic
        const checkAllBox = document.getElementById('checkAll');
        const checkboxes = document.querySelectorAll('.careerCheckbox');

        checkAllBox.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = checkAllBox.checked);
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                if (!cb.checked) {
                    checkAllBox.checked = false;
                } else if ([...checkboxes].every(c => c.checked)) {
                    checkAllBox.checked = true;
                }
            });
        });

        // Search filter logic
        const searchInput = document.getElementById('liveSearch');
        const rows = document.querySelectorAll('#careerTable tbody tr');
        const noResultsRow = document.getElementById('noResultsRow');

        searchInput.addEventListener('input', function () {
            const value = this.value.toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                if (row.id === 'noResultsRow') return;
                const titleCell = row.querySelector('.career-title');
                if (!titleCell) return;
                const titleText = titleCell.textContent.toLowerCase();

                const match = titleText.includes(value);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
        });

        // NEW: Toggle checkbox on row click for small screens
        function isSmallScreen() {
            return window.matchMedia("(max-width: 768px)").matches;
        }

        rows.forEach(row => {
            if (row.id === 'noResultsRow') return;

            row.addEventListener('click', function(e) {
                // Prevent toggle if click is inside buttons or links (e.g. Edit/View More)
                if (
                    e.target.closest('a, button, input[type="checkbox"], .btn, .btn-group, label')
                ) {
                    return;
                }

                if (isSmallScreen()) {
                    const checkbox = this.querySelector('.careerCheckbox');
                    if (checkbox) {
                        checkbox.checked = !checkbox.checked;

                        // Trigger change event to update "Select All" checkbox accordingly
                        checkbox.dispatchEvent(new Event('change'));
                    }
                }
            });

            // Prevent click on checkbox itself from bubbling up and toggling twice
            const checkbox = row.querySelector('.careerCheckbox');
            if (checkbox) {
                checkbox.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });

        // Also update toggle behavior on window resize (optional)
        window.addEventListener('resize', () => {
            // no need to re-attach listeners, behavior is checked dynamically with isSmallScreen()
        });
    });

    function submitDeleteForm() {
        const form = document.getElementById('deleteForm');
        const selected = document.querySelectorAll('.careerCheckbox:checked');
        if (selected.length === 0) {
            alert('Please select at least one career to delete.');
            return;
        }
        form.submit();
    }
</script>

</body>
</html>
