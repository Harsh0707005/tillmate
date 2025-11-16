@extends('landlord.layout.main')

@section('content')
<style>
    .subcategory-card {
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
    }
    .subcategory-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-color: #d1d5db;
    }
    .subcategory-card-body {
        padding: 1.25rem;
    }
    .subcategory-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 0.5rem 0;
        color: #111827;
    }
    .parent-category {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.75rem;
    }
    .subcategory-image-wrapper {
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
    .subcategory-image {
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
    .product-count-badge {
        color: #6b7280;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('superadmin.marketplace.categories.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Marketplace Subcategories</h4>
                <p class="text-muted mb-0">Manage subcategories for your marketplace</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="fa fa-plus"></i> Add Subcategory
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Subcategories</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $subcategories->count() }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Products</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $subcategories->sum('products_count') }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <select class="form-control" id="categoryFilter" onchange="filterByCategory()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search subcategories..." oninput="filterSubcategories()">
                </div>
            </div>
        </div>
    </div>

    <!-- Subcategories Grid -->
    <div id="subcategoriesGrid" class="row">
        @forelse($subcategories as $subcategory)
        <div class="col-md-6 col-lg-4 mb-3 subcategory-item" data-name="{{ strtolower($subcategory->name) }}" data-category="{{ $subcategory->category_id }}">
            <div class="card subcategory-card h-100">
                <div class="subcategory-card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="subcategory-name">{{ $subcategory->name }}</h5>
                            <div class="parent-category">
                                <i class="fa fa-folder"></i> {{ $subcategory->category->name }}
                            </div>
                            <div class="product-count-badge">
                                <i class="fa fa-box"></i>
                                <span>{{ $subcategory->products_count }} products</span>
                            </div>
                        </div>
                        @if($subcategory->image)
                        <div class="subcategory-image-wrapper ml-3">
                            <img src="{{ $subcategory->image }}" alt="{{ $subcategory->name }}" class="subcategory-image">
                        </div>
                        @else
                        <div class="subcategory-image-wrapper ml-3">
                            <i class="fa fa-image text-muted"></i>
                        </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted">
                            <i class="fa fa-calendar"></i> {{ $subcategory->created_at->format('M d, Y') }}
                        </small>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-action btn-edit" onclick='editSubcategory(@json($subcategory))'>
                            <i class="fa fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-action btn-delete" onclick="deleteSubcategory({{ $subcategory->id }}, '{{ addslashes($subcategory->name) }}')">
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
                    <p class="text-muted mb-0">No subcategories yet. Create your first subcategory to get started!</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="subcategoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Subcategory</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="subcategoryForm">
                    <input type="hidden" id="subcategoryId" value="">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select class="form-control" id="category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Subcategory Name *</label>
                        <input type="text" class="form-control" id="name" required placeholder="e.g., Smartphones">
                    </div>
                    <div class="form-group">
                        <label for="image">Image URL</label>
                        <input type="url" class="form-control" id="image" placeholder="https://example.com/image.jpg">
                        <small class="form-text text-muted">Optional: Provide a URL to an image</small>
                    </div>
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="imagePreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                </form>
                <div id="formError" class="alert alert-danger mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveSubcategory()">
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

    document.getElementById('image').addEventListener('input', function() {
        const url = this.value;
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('imagePreviewImg');
        
        if (url) {
            img.src = url;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    function openCreateModal() {
        isEditing = false;
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Add Subcategory';
        document.getElementById('subcategoryId').value = '';
        document.getElementById('category_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('image').value = '';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('formError').style.display = 'none';
        $('#subcategoryModal').modal('show');
    }

    function editSubcategory(subcategory) {
        isEditing = true;
        editingId = subcategory.id;
        document.getElementById('modalTitle').textContent = 'Edit Subcategory';
        document.getElementById('subcategoryId').value = subcategory.id;
        document.getElementById('category_id').value = subcategory.category_id;
        document.getElementById('name').value = subcategory.name;
        document.getElementById('image').value = subcategory.image || '';
        
        if (subcategory.image) {
            document.getElementById('imagePreviewImg').src = subcategory.image;
            document.getElementById('imagePreview').style.display = 'block';
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
        
        document.getElementById('formError').style.display = 'none';
        $('#subcategoryModal').modal('show');
    }

    function saveSubcategory() {
        const category_id = document.getElementById('category_id').value;
        const name = document.getElementById('name').value.trim();
        const image = document.getElementById('image').value.trim();
        const errorDiv = document.getElementById('formError');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnText = document.getElementById('saveBtnText');
        const saveBtnSpinner = document.getElementById('saveBtnSpinner');

        if (!category_id) {
            errorDiv.textContent = 'Please select a category';
            errorDiv.style.display = 'block';
            return;
        }

        if (!name) {
            errorDiv.textContent = 'Subcategory name is required';
            errorDiv.style.display = 'block';
            return;
        }

        saveBtn.disabled = true;
        saveBtnText.textContent = isEditing ? 'Updating...' : 'Creating...';
        saveBtnSpinner.style.display = 'inline-block';
        errorDiv.style.display = 'none';

        const url = isEditing 
            ? '{{ route("superadmin.marketplace.subcategories.update", ":id") }}'.replace(':id', editingId)
            : '{{ route("superadmin.marketplace.subcategories.store") }}';
        
        const method = isEditing ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ category_id, name, image })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                errorDiv.textContent = data.error || 'Failed to save subcategory';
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

    function deleteSubcategory(id, name) {
        if (!confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
            return;
        }

        fetch('{{ route("superadmin.marketplace.subcategories.destroy", ":id") }}'.replace(':id', id), {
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
                alert(data.error || 'Failed to delete subcategory');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    function filterByCategory() {
        const categoryId = document.getElementById('categoryFilter').value;
        const items = document.querySelectorAll('.subcategory-item');
        
        items.forEach(item => {
            const itemCategoryId = item.getAttribute('data-category');
            if (!categoryId || itemCategoryId === categoryId) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function filterSubcategories() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const items = document.querySelectorAll('.subcategory-item');
        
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

