<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background: #f8f9fa;
        }

        .main-content {
            padding: 20px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Scrollable categories list */
        .category-list {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 0.5rem;
        }

        /* Search input for categories */
        #categorySearch {
            margin-bottom: 10px;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            width: 100%;
            box-sizing: border-box;
        }

        /* List item icons and text */
        .category-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .category-list li .category-name {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-grow: 1;
        }

        /* Icon styling */
        .category-list li .bi {
            font-size: 1.25rem;
            color: #0077ab;
        }

        /* Button icons */
        .btn-icon {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .fade-out {
            opacity: 0;
            transition: opacity 0.5s ease-out;
        }

        /* Responsive tweaks */
        @media (min-width: 995px) and (max-width: 1024px) {
            .main-content {
                margin-left: 21px !important;
                padding: 20px;
            }
        }

        @media (min-width: 992px) {
            .main-content {
                margin-left: 250px;
            }
        }

        @media (max-width: 767.98px) {
            .category-list {
                max-height: 200px;
            }

            .card {
                padding: 1rem !important;
            }

            h4, h5 {
                font-size: 1.2rem;
            }

            .col-lg-8, .col-lg-4 {
                width: 95%;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>

@include('admin.admin_navigation') <!-- Sidebar -->

<div class="main-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="mb-4" style="
            background: linear-gradient(135deg, #11abe3, #0077ab);
            color: white;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            text-align: center;
        ">
            <h4 class="mb-1">Add Images to Gallery</h4>
            <p class="mb-0">Upload new images and manage your gallery categories.</p>
        </div>

        <div class="row">
            <!-- Upload Images -->
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="card p-4">
                    @if(session('success'))
                        <div class="alert alert-success auto-dismiss d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if(session('category_error'))
    <div class="alert alert-danger auto-dismiss d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ session('category_error') }}</div>
    </div>
@endif

                    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="category_option" class="form-label">
                                <i class="bi bi-tags"></i> Select Category
                            </label>
                            <select name="category_option" id="category_option" class="form-select">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_option') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="images" class="form-label">
                                <i class="bi bi-upload"></i> Upload Images
                            </label>
                            <input type="file" name="images[]" multiple class="form-control" id="images" />
                            @error('images.*') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 w-lg-auto btn-icon">
                            <i class="bi bi-cloud-upload"></i> Upload Images
                        </button>
                    </form>
                </div>
            </div>

            <!-- Category List + New Category -->
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="card p-4 mb-4">
                    <h5 class="text-center text-lg-start">
                        <i class="bi bi-list-ul"></i> Existing Categories
                    </h5>

                    <input type="text" id="categorySearch" placeholder="Search categories..." aria-label="Search categories" />

                    <ul class="list-group category-list" id="categoryList">
                        @forelse($categories as $category)
                            <li class="list-group-item">
                                <div class="category-name">
                                    <i class="bi bi-folder2-open"></i>
                                    <span>{{ $category->name }}</span>
                                </div>
                                <span class="badge bg-secondary">{{ $category->images->count() }} images</span>
                            </li>
                        @empty
                            <li class="list-group-item">No categories added yet.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="card p-4">
                    <h5 class="text-center text-lg-start">
                        <i class="bi bi-plus-circle"></i> Add New Category
                    </h5>

                    @if(session('category_success'))
                        <div class="alert alert-success auto-dismiss d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div>{{ session('category_success') }}</div>
                        </div>
                    @endif

                    <form action="{{ route('admin.category.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="category_name" class="form-label">
                                <i class="bi bi-tag"></i> Category Name
                            </label>
                            <input type="text" name="category_name" id="category_name" class="form-control" placeholder="Enter category name" value="{{ old('category_name') }}" />
                            @error('category_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-icon">
                            <i class="bi bi-plus-circle"></i> Add Category
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto-dismiss alert messages
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.querySelectorAll('.auto-dismiss').forEach(alert => {
                alert.classList.add('fade-out');
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    });

    // Category search filter
    const categorySearchInput = document.getElementById('categorySearch');
    const categoryListItems = document.querySelectorAll('#categoryList li');

    categorySearchInput.addEventListener('input', () => {
        const filter = categorySearchInput.value.toLowerCase();
        categoryListItems.forEach(li => {
            const categoryName = li.querySelector('span')?.textContent.toLowerCase() || '';
            li.style.display = categoryName.includes(filter) ? '' : 'none';
        });
    });
</script>

</body>
</html>
