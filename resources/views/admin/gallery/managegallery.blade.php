<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        /* Prevent horizontal scroll */
        html, body {
            overflow-x: hidden;
        }

        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 100%;
        }

        /* Scrollable categories list */
        .category-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .category-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            word-break: break-word;
        }
        .auto-dismiss {
    transition: opacity 0.5s ease-out;
    opacity: 1;
}

.auto-dismiss.fade-out {
    opacity: 0;
}


        .category-list li:hover {
            background-color: #f1f1f1;
        }

        .category-label {
            flex-grow: 1;
            user-select: none;
        }

        /* Flexible image grid height */
        .image-grid {
            min-height: 400px;
            max-height: none;
        }

        .image-grid img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            user-select: none;
            cursor: pointer;
            max-width: 100%;
        }

        /* On very small screens, make image height auto */
        @media (max-width: 576px) {
            .image-grid img {
                height: auto;
            }
        }

        .card-body.text-center {
            padding: 0.5rem 1rem;
            cursor: pointer;
            user-select: none;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .main-content {
            padding: 1rem;
            margin-left: 0; /* remove left margin on small screens */
            min-height: 100vh;
            max-width: 100vw;
            box-sizing: border-box;
        }

        @media (min-width: 1025px) {
            .main-content {
                margin-left: 200px;
                padding: 1rem 4rem;
                min-height: 100vh;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
                margin-left: 0;
                min-height: auto;
            }

            .image-grid img {
                height: 120px;
            }

            h4, h5 {
                font-size: 1.2rem;
            }
        }

        .gradient-header {
            background: linear-gradient(135deg, #11abe3, #0077ab);
            color: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 20px;
            max-width: 100%;
            box-sizing: border-box;
        }

        .fade-out {
            opacity: 0;
            transition: opacity 0.5s ease-out;
        }

        .pagination {
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination .page-link {
            color: #0077ab;
        }

        .pagination .active .page-link {
            background-color: #0077ab;
            color: white;
        }

        /* New styles for category search input */
        #categorySearch {
            margin-bottom: 10px;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            width: 100%;
            box-sizing: border-box;
        }

        /* Add icon spacing */
        button.btn i.bi {
            margin-right: 6px;
            font-size: 1.1rem;
            vertical-align: middle;
        }

        /* Category list icons */
        .category-icon {
            font-size: 1.2rem;
            color: #0077ab;
            user-select: none;
        }

        /* Make entire image card clickable */
        .gallery-image .card {
            cursor: pointer;
            user-select: none;
        }
        .modal-header.bg-primary {
            background-color: #0077ab !important;
            color: white !important;
        }

        /* Highlight selected image cards */
        .gallery-image.selected .card {
            border: 2px solid #0077ab;
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content">

    <div class="gradient-header">
        <h2 class="mb-0">Manage Gallery</h2>
    </div>

    <div class="container-fluid px-0">
        <div class="row g-4">

            <!-- Categories Sidebar -->
            <div class="col-lg-3">
                <div class="card p-3">
                    <h5 class="mb-3">
                        <i class="bi bi-list-ul category-icon"></i>
                        Categories
                    </h5>

                    @if(session('category_success'))
                        <div class="alert alert-success auto-dismiss">
                            <i class="bi bi-check-circle me-2"></i>{{ session('category_success') }}
                        </div>
                    @endif
                    @if(session('error'))
    <div class="alert alert-danger auto-dismiss">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
    </div>
@endif


                    <!-- Search Input -->
                    <input type="text" id="categorySearch" placeholder="Search categories..." aria-label="Search categories" />

                    <form action="{{ route('admin.gallery.deleteCategories') }}" method="POST" id="categoryCheckboxesForm">
                        @csrf
                        @method('DELETE')

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="selectAllCategories" />
                            <label class="form-check-label" for="selectAllCategories">
                                <i class="bi bi-tags me-1"></i> Select All Categories
                            </label>
                        </div>

                        <ul class="list-group category-list mb-3" id="categoryList">
                            @foreach($categories as $category)
                                <li class="list-group-item" data-category-id="{{ $category->id }}">
                                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" id="cat-{{ $category->id }}" />
                                    <label for="cat-{{ $category->id }}" class="category-label mb-0 ms-2">
                                        <i class="bi bi-folder2-open me-1"></i>
                                        {{ $category->name }}
                                        @if($category->images->count())
                                            <span class="badge bg-secondary">{{ $category->images->count() }}</span>
                                        @endif
                                    </label>
                                </li>
                            @endforeach
                        </ul>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-danger btn-sm" id="deleteCategoriesBtn">
                                <i class="bi bi-trash"></i> Delete Selected
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="selectViewBtn">
                                <i class="bi bi-eye"></i> Select View
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Images Grid -->
            <div class="col-lg-9">
                <div class="card p-4">

                    @if(session('success'))
                        <div class="alert alert-success auto-dismiss">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.gallery.manage') }}" method="GET" id="imageFilterForm">
                        <input type="hidden" name="category_id" id="filterCategoryId" value="{{ request('category_id') ?? '' }}" />

                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllImages" />
                                <label class="form-check-label" for="selectAllImages">Select All Images</label>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" id="deleteImagesBtn">
                                <i class="bi bi-trash"></i> Delete Selected
                            </button>
                        </div>
                    </form>

                    <form action="{{ route('admin.gallery.deleteImages') }}" method="POST" id="imageCheckboxesForm">
                        @csrf
                        <input type="hidden" name="category_id" value="{{ request('category_id') ?? '' }}" />
                        <div class="row g-3 image-grid" id="imageGrid">
                            @foreach($images as $image)
                                <div class="col-6 col-md-4 col-lg-3 gallery-image" data-category="{{ $image->category_id }}">
                                    <div class="card d-flex flex-column">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="Image" />
                                        <div class="card-body text-center">
                                            <input type="checkbox" name="image_ids[]" value="{{ $image->id }}" id="imgchk-{{ $image->id }}" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pagination">  
                            {{ $images->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Category Delete Modal -->
<div class="modal fade" id="confirmCategoryModal" tabindex="-1" aria-labelledby="confirmCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="categoryModalBody">
                Are you sure you want to delete the selected categories?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmCategoryDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Image Delete Modal -->
<div class="modal fade" id="confirmImageModal" tabindex="-1" aria-labelledby="confirmImageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Are you sure you want to delete the selected images?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmImageDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const categoriesWithImages = @json($categories->filter(fn($cat) => $cat->images->count() > 0)->pluck('id')->toArray());

    document.getElementById('selectAllCategories').addEventListener('change', function () {
        document.querySelectorAll('input[name="category_ids[]"]').forEach(cb => cb.checked = this.checked);
    });

    document.getElementById('selectAllImages').addEventListener('change', function () {
        document.querySelectorAll('input[name="image_ids[]"]').forEach(cb => {
            cb.checked = this.checked;
            toggleCardSelectedState(cb);
        });
    });
    // Auto-dismiss alerts after 3 seconds with fade out
document.querySelectorAll('.auto-dismiss').forEach(alert => {
    setTimeout(() => {
        alert.classList.add('fade-out');
        setTimeout(() => alert.remove(), 500); // Remove from DOM after fade out
    }, 3000);
});


    document.getElementById('deleteCategoriesBtn').addEventListener('click', () => {
        const selected = document.querySelectorAll('input[name="category_ids[]"]:checked');
        if(selected.length === 0){
            alert('Please select at least one category to delete.');
            return;
        }
        // Show modal
        const confirmModal = new bootstrap.Modal(document.getElementById('confirmCategoryModal'));
        confirmModal.show();

        document.getElementById('confirmCategoryDeleteBtn').onclick = () => {
            document.getElementById('categoryCheckboxesForm').submit();
        };
    });

    document.getElementById('deleteImagesBtn').addEventListener('click', () => {
        const selected = document.querySelectorAll('input[name="image_ids[]"]:checked');
        if(selected.length === 0){
            alert('Please select at least one image to delete.');
            return;
        }
        // Show modal
        const confirmModal = new bootstrap.Modal(document.getElementById('confirmImageModal'));
        confirmModal.show();

        document.getElementById('confirmImageDeleteBtn').onclick = () => {
            document.getElementById('imageCheckboxesForm').submit();
        };
    });

    // Search categories filter
    document.getElementById('categorySearch').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        document.querySelectorAll('#categoryList li').forEach(li => {
            const label = li.querySelector('.category-label').textContent.toLowerCase();
            li.style.display = label.includes(filter) ? '' : 'none';
        });
    });

    // Select View button handler
    document.getElementById('selectViewBtn').addEventListener('click', () => {
        // Collect selected categories with images
        const selectedCategories = Array.from(document.querySelectorAll('input[name="category_ids[]"]:checked'))
            .map(cb => parseInt(cb.value))
            .filter(id => categoriesWithImages.includes(id));

        if(selectedCategories.length === 0){
            alert('Please select at least one category with images for the view.');
            return;
        }

        // Submit form with selected category_id(s) (for simplicity, just take first one here)
        document.getElementById('filterCategoryId').value = selectedCategories[0];
        document.getElementById('imageFilterForm').submit();
    });

    // Toggle card "selected" style when checkbox changes
    function toggleCardSelectedState(checkbox) {
        const galleryImageDiv = checkbox.closest('.gallery-image');
        if(checkbox.checked){
            galleryImageDiv.classList.add('selected');
        } else {
            galleryImageDiv.classList.remove('selected');
        }
    }

    // Add event listeners to checkboxes inside images to toggle selected state
    document.querySelectorAll('input[name="image_ids[]"]').forEach(cb => {
        cb.addEventListener('change', () => {
            toggleCardSelectedState(cb);
        });
    });

    // Make the entire card clickable to toggle the checkbox
    document.querySelectorAll('.gallery-image .card').forEach(card => {
        card.addEventListener('click', (e) => {
            // Prevent toggling twice if checkbox itself was clicked
            if(e.target.tagName.toLowerCase() === 'input') return;

            const checkbox = card.querySelector('input[type="checkbox"]');
            if(checkbox){
                checkbox.checked = !checkbox.checked;
                toggleCardSelectedState(checkbox);
            }
        });
    });
</script>

</body>
</html>
