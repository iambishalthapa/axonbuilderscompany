<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Reviews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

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

        
        /* Star rating inside modal */
        .modal-rating .star {
            font-size: 1.5rem;
            margin-right: 2px;
        }


        .modal-rating .star.filled {
            color: #ffc107; /* Bootstrap warning yellow */
        }
        .modal-rating .star.empty {
            color: #dee2e6; /* light gray */
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content">

    <div class="page-header">
        <h2>Manage Reviews</h2>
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
            <button class="btn btn-outline-secondary" type="button" onclick="searchTable()">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <!-- ✅ Bulk Delete Form (only for checkboxes + delete button) -->
    <form id="bulkDeleteForm" action="{{ route('admin.reviews.bulkdelete') }}" method="POST">
        @csrf
        @method('DELETE')

        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
            <button type="button" class="btn btn-danger" id="deleteSelectedBtn" disabled data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                <i class="bi bi-trash"></i> Delete Selected
            </button>
        </div>
    </form> <!-- ✅ CLOSE form before table -->

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle w-100" id="reviewsTable">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll" class="form-check-input" /></th>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($reviews->count() === 0)
                    <tr id="noReviewsRow">
                        <td colspan="8" class="text-center">No reviews available.</td>
                    </tr>
                @else
                    @foreach($reviews as $index => $review)
                        <tr class="selectable-row" data-id="{{ $review->id }}">
                            <td data-label="Select">
                                <input type="checkbox" name="ids[]" class="reviewCheckbox form-check-input" value="{{ $review->id }}" form="bulkDeleteForm" />
                            </td>
                            <td data-label="#">{{ $index + $reviews->firstItem() }}</td>
                            <td data-label="Name">{{ $review->name }}</td>
                            <td data-label="Email">{{ $review->email }}</td>
                            <td data-label="Rating">
                                @for ($i = 0; $i < 5; $i++)
                                    @if($i < $review->rating)
                                        <span class="text-warning">&#9733;</span>
                                    @else
                                        <span class="text-muted">&#9734;</span>
                                    @endif
                                @endfor
                            </td>
                            <td data-label="Status">
                                @if($review->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td data-label="Submitted At">{{ $review->created_at->format('Y-m-d H:i') }}</td>
                            <td data-label="Actions">
                                <div class="btn-group" role="group" aria-label="Actions">
                                    <!-- View Button -->
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $review->id }}" title="View Review">
                                        <i class="bi bi-eye"></i> View
                                    </button>

                                    <!-- Approve Form (✅ Outside of bulkDeleteForm) -->
                                    @if(!$review->is_approved)
                                        <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to approve this review?');">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Approve Review">
                                                Approve
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal{{ $review->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $review->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="viewModalLabel{{ $review->id }}">Review from {{ $review->name }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Email:</strong> {{ $review->email }}</p>
                                        <hr>
                                        <p><strong>Review:</strong></p>
                                        <p>{{ $review->review }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Row for "No search results" -->
                    <tr id="noSearchResultsRow" style="display:none;">
                        <td colspan="8" class="text-center">No reviews found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $reviews->links('vendor.pagination.bootstrap-5') }}
    </div>

</div>


<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete the selected review(s)? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const selectAllCheckbox = document.getElementById('selectAll');
    const reviewCheckboxes = document.querySelectorAll('.reviewCheckbox');
    const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const noReviewsRow = document.getElementById('noReviewsRow');
    const noSearchResultsRow = document.getElementById('noSearchResultsRow');
    const searchInput = document.getElementById('liveSearch');
    const rows = document.querySelectorAll('tbody tr.selectable-row');

    // Enable or disable bulk delete button based on checkbox state
    function toggleDeleteButton() {
        const anyChecked = Array.from(document.querySelectorAll('.reviewCheckbox')).some(cb => cb.checked);
        deleteSelectedBtn.disabled = !anyChecked;
    }

    // Select/Deselect all checkboxes
    selectAllCheckbox?.addEventListener('change', function() {
        document.querySelectorAll('.reviewCheckbox').forEach(cb => cb.checked = this.checked);
        toggleDeleteButton();
    });

    // Individual checkbox change listener
    document.querySelectorAll('.reviewCheckbox').forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked) {
                selectAllCheckbox.checked = false;
            } else if (Array.from(document.querySelectorAll('.reviewCheckbox')).every(cb => cb.checked)) {
                selectAllCheckbox.checked = true;
            }
            toggleDeleteButton();
        });
    });

    // Search functionality
    searchInput.addEventListener('input', function () {
        const value = this.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const nameCell = row.querySelector('td[data-label="Name"]');
            if (!nameCell) return;
            const nameText = nameCell.textContent.toLowerCase();

            const match = nameText.includes(value);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        if (noSearchResultsRow) {
            noSearchResultsRow.style.display = visibleCount === 0 ? '' : 'none';
        }
        if (noReviewsRow) {
            noReviewsRow.style.display = 'none'; // Hide when searching
        }
    });

    // Handle modal confirm delete button click
    confirmDeleteBtn.addEventListener('click', function () {
        const selectedCount = Array.from(document.querySelectorAll('.reviewCheckbox')).filter(cb => cb.checked).length;
        if (selectedCount === 0) {
            // Hide modal if no selection
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal'));
            modal.hide();
            deleteSelectedBtn.disabled = true;
            return;
        }
        bulkDeleteForm.submit();
    });

    // Auto dismiss success alert after 5 seconds
    window.addEventListener('DOMContentLoaded', () => {
        const successAlert = document.getElementById('successAlert');
        if (successAlert) {
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(successAlert);
                bsAlert.close();
            }, 5000);
        }
    });
</script>

</body>
</html>
