@extends('landlord.layout.main')

@section('content')
<style>
    .category-card {
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
    }
    .category-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-color: #d1d5db;
    }
    .category-card-body {
        padding: 1.25rem;
    }
    .category-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 0.75rem 0;
        color: #111827;
    }
    .category-stats {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        color: #6b7280;
        font-size: 0.875rem;
    }
    .category-image-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        overflow: hidden;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
    }
    .category-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .card-actions {
        display: flex;
        gap: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f3f4f6;
    }
    .btn-action {
        flex: 1;
        padding: 0.5rem;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
        background: #fff;
    }
    .btn-edit {
        color: #374151;
    }
    .btn-edit:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }
    .btn-delete {
        color: #6b7280;
    }
    .btn-delete:hover {
        background: #f9fafb;
        border-color: #d1d5db;
        color: #dc2626;
    }
    .stats-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Marketplace Categories</h4>
            <p class="text-muted mb-0">Manage product categories for your marketplace</p>
        </div>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <i class="fa fa-plus"></i> Add Category
        </button>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Categories</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $categories->count() }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-folder"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Subcategories</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $categories->sum(function($cat) { return $cat->subcategories->count(); }) }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Products</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $categories->sum('products_count') }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search -->
    <div class="card mb-3">
        <div class="card-body">
            <input type="text" id="searchInput" class="form-control" placeholder="Search categories..." oninput="filterCategories()">
        </div>
    </div>

    <!-- Categories Grid -->
    <div id="categoriesGrid" class="row">
        @forelse($categories as $category)
        <div class="col-md-6 col-lg-4 mb-3 category-item" data-name="{{ strtolower($category->name) }}">
            <div class="card category-card h-100">
                <div class="category-card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="category-name">{{ $category->name }}</h5>
                            <div class="category-stats">
                                <div class="stat-item">
                                    <i class="fa fa-list"></i>
                                    <span>{{ $category->subcategories->count() }} subcategories</span>
                                </div>
                                <div class="stat-item">
                                    <i class="fa fa-box"></i>
                                    <span>{{ $category->products_count }} products</span>
                                </div>
                            </div>
                        </div>
                        @if($category->image)
                        <div class="category-image-wrapper ml-3">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="category-image">
                        </div>
                        @else
                        <div class="category-image-wrapper ml-3">
                            <i class="fa fa-image text-muted"></i>
                        </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted">
                            <i class="fa fa-calendar"></i> {{ $category->created_at->format('M d, Y') }}
                        </small>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-action btn-edit" 
                                data-category-id="{{ $category->id }}"
                                data-category-name="{{ addslashes($category->name) }}"
                                data-category-image="{{ $category->image ?? '' }}"
                                onclick="editCategoryFromButton(this)">
                            <i class="fa fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-action btn-delete" onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->name) }}')">
                            <i class="fa fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No categories yet. Create your first category to get started!</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Category</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <input type="hidden" id="categoryId" value="">
                    <div class="form-group">
                        <label for="name">Category Name *</label>
                        <input type="text" class="form-control" id="name" required placeholder="e.g., Electronics">
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <div class="mb-2">
                            <ul class="nav nav-tabs" id="imageTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="url-tab" data-toggle="tab" href="#url-panel" role="tab" aria-controls="url-panel" aria-selected="true">
                                        <i class="fa fa-link"></i> Enter URL
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="upload-tab" data-toggle="tab" href="#upload-panel" role="tab" aria-controls="upload-panel" aria-selected="false">
                                        <i class="fa fa-upload"></i> Upload File
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="imageTabContent">
                            <div class="tab-pane fade show active" id="url-panel" role="tabpanel" aria-labelledby="url-tab">
                                <input type="url" class="form-control" id="image" placeholder="https://example.com/image.jpg">
                                <small class="form-text text-muted">Enter a URL to an image</small>
                            </div>
                            <div class="tab-pane fade" id="upload-panel" role="tabpanel" aria-labelledby="upload-tab">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="imageFile" accept="image/*">
                                    <label class="custom-file-label" for="imageFile">Choose image file...</label>
                                </div>
                                <small class="form-text text-muted">Upload an image file (JPG, PNG, GIF, etc.)</small>
                            </div>
                        </div>
                    </div>
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="imagePreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearImage()">
                            <i class="fa fa-times"></i> Remove Image
                        </button>
                    </div>
                </form>
                <div id="formError" class="alert alert-danger mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveCategory()">
                    <span id="saveBtnText">Save</span>
                    <span id="saveBtnSpinner" class="spinner-border spinner-border-sm ml-2" style="display: none;"></span>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let isEditing = false;
    let editingId = null;
    let imageFile = null;
    let imageUrl = '';
    let shouldDeleteImage = false;

    // Show image preview when URL is entered
    document.getElementById('image').addEventListener('input', function() {
        imageUrl = this.value.trim();
        imageFile = null;
        shouldDeleteImage = false;
        updateImagePreview();
    });

    // Handle file upload
    document.getElementById('imageFile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (!file.type.match('image.*')) {
                alert('Please select an image file');
                this.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Image size should be less than 5MB');
                this.value = '';
                return;
            }
            imageFile = file;
            imageUrl = '';
            document.getElementById('image').value = '';
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreviewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imageFile = null;
            updateImagePreview();
        }
    });

    // Update file input label
    document.getElementById('imageFile').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose image file...';
        const label = this.nextElementSibling;
        label.textContent = fileName;
    });

    function updateImagePreview() {
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('imagePreviewImg');
        if (imageFile) {
            preview.style.display = 'block';
        } else if (imageUrl) {
            img.src = imageUrl;
            img.onerror = () => { preview.style.display = 'none'; };
            img.onload = () => { preview.style.display = 'block'; };
        } else {
            preview.style.display = 'none';
        }
    }

    function clearImage() {
        imageFile = null;
        imageUrl = '';
        shouldDeleteImage = true;
        document.getElementById('image').value = '';
        document.getElementById('imageFile').value = '';
        document.getElementById('imageFile').nextElementSibling.textContent = 'Choose image file...';
        document.getElementById('imagePreview').style.display = 'none';
    }

    function openCreateModal() {
        isEditing = false;
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Add Category';
        document.getElementById('categoryId').value = '';
        document.getElementById('name').value = '';
        document.getElementById('image').value = '';
        document.getElementById('imageFile').value = '';
        document.getElementById('imageFile').nextElementSibling.textContent = 'Choose image file...';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('formError').style.display = 'none';
        $('#url-tab').tab('show');
        imageFile = null;
        imageUrl = '';
        shouldDeleteImage = false;
        $('#categoryModal').modal('show');
    }

    function editCategoryFromButton(button) {
        const id = parseInt(button.getAttribute('data-category-id'));
        const name = button.getAttribute('data-category-name');
        const image = button.getAttribute('data-category-image') || '';
        editCategory(id, name, image);
    }

    function editCategory(id, name, image) {
        isEditing = true;
        editingId = id;
        document.getElementById('modalTitle').textContent = 'Edit Category';
        document.getElementById('categoryId').value = id;
        document.getElementById('name').value = name;
        document.getElementById('imageFile').value = '';
        document.getElementById('imageFile').nextElementSibling.textContent = 'Choose image file...';
        
        imageFile = null;
        imageUrl = image || '';
        shouldDeleteImage = false;
        
        if (image) {
            // image could be a full URL (external) or just a filename (local file)
            const isUrl = image.startsWith('http://') || image.startsWith('https://') || image.startsWith('//');
            if (isUrl) {
                // It's already a full URL (external URL)
                $('#url-tab').tab('show');
                document.getElementById('image').value = image;
                imageUrl = image;
                document.getElementById('imagePreviewImg').src = image;
            } else {
                // It's just a filename, construct full URL for display
                $('#url-tab').tab('show');
                const centralDomain = '{{ env("CENTRAL_DOMAIN", "usetillmate.com") }}';
                const scheme = window.location.protocol === 'https:' ? 'https' : 'http';
                const fullUrl = scheme + '://' + centralDomain + '/images/category/' + image;
                // Show full URL in input for user to see, but we'll save just the filename
                document.getElementById('image').value = fullUrl;
                imageUrl = fullUrl;
                document.getElementById('imagePreviewImg').src = fullUrl;
            }
            document.getElementById('imagePreview').style.display = 'block';
        } else {
            document.getElementById('imagePreview').style.display = 'none';
            $('#url-tab').tab('show');
        }
        
        document.getElementById('formError').style.display = 'none';
        $('#categoryModal').modal('show');
    }

    function saveCategory() {
        const name = document.getElementById('name').value.trim();
        const errorDiv = document.getElementById('formError');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnText = document.getElementById('saveBtnText');
        const saveBtnSpinner = document.getElementById('saveBtnSpinner');

        if (!name) {
            errorDiv.textContent = 'Category name is required';
            errorDiv.style.display = 'block';
            return;
        }

        saveBtn.disabled = true;
        saveBtnText.textContent = isEditing ? 'Updating...' : 'Creating...';
        saveBtnSpinner.style.display = 'inline-block';
        errorDiv.style.display = 'none';

        const url = isEditing 
            ? '{{ route("superadmin.marketplace.categories.update", ":id") }}'.replace(':id', editingId)
            : '{{ route("superadmin.marketplace.categories.store") }}';
        
        const method = isEditing ? 'PUT' : 'POST';

        if (imageFile) {
            const formData = new FormData();
            formData.append('name', name);
            formData.append('image_file', imageFile);
            formData.append('_method', method);
            if (shouldDeleteImage) {
                formData.append('delete_image', '1');
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    errorDiv.textContent = data.error || 'Failed to save category';
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorDiv.textContent = 'An error occurred. Please try again.';
                errorDiv.style.display = 'block';
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtnText.textContent = 'Save';
                saveBtnSpinner.style.display = 'none';
            });
        } else {
            const image = shouldDeleteImage ? '' : document.getElementById('image').value.trim();
            const payload = { name, image };
            if (shouldDeleteImage) {
                payload.delete_image = true;
            }
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    errorDiv.textContent = data.error || 'Failed to save category';
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorDiv.textContent = 'An error occurred. Please try again.';
                errorDiv.style.display = 'block';
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtnText.textContent = 'Save';
                saveBtnSpinner.style.display = 'none';
            });
        }
    }

    function deleteCategory(id, name) {
        if (!confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
            return;
        }

        fetch('{{ route("superadmin.marketplace.categories.destroy", ":id") }}'.replace(':id', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.error || 'Failed to delete category');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    function filterCategories() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const items = document.querySelectorAll('.category-item');
        
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            if (name.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endpush

