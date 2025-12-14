@extends('landlord.layout.main')

@section('content')
<style>
    .product-card {
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        overflow: hidden;
    }
    .product-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-color: #d1d5db;
    }
    .product-image-wrapper {
        position: relative;
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #f9fafb;
    }
    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-price-tag {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: #fff;
        color: #111827;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 600;
        border: 1px solid #e5e7eb;
    }
    .product-card-body {
        padding: 1.25rem;
    }
    .product-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #111827;
        min-height: 48px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .product-badges {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }
    .product-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.6rem;
        border-radius: 4px;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        color: #6b7280;
    }
    .product-badge.brand-badge {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }
    .product-description {
        font-size: 0.875rem;
        color: #6b7280;
        min-height: 40px;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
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
    <div class="mb-4">
        <a href="{{ route('superadmin.marketplace.categories.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Marketplace Products</h4>
                <p class="text-muted mb-0">Manage products for your marketplace</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="fa fa-plus"></i> Add Product
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Products</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $products->count() }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-box"></i>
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
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Average Price</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">${{ $products->count() > 0 ? number_format($products->avg('price'), 2) : '0.00' }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-tag"></i>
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
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Value</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">${{ number_format($products->sum('price'), 2) }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-dollar-sign"></i>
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
                <div class="col-md-3">
                    <select class="form-control" id="categoryFilter" onchange="onCategoryChange()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-control" id="subcategoryFilter" onchange="filterProducts()" disabled>
                        <option value="">All Subcategories</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-control" id="brandFilter" onchange="filterProducts()">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search products..." oninput="filterProducts()">
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div id="productsGrid" class="row">
        @forelse($products as $product)
        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 product-item" data-name="{{ strtolower($product->name) }}" data-category="{{ $product->category_id }}" data-subcategory="{{ $product->subcategory_id }}" data-brand="{{ $product->brand_id ?? '' }}">
            <div class="card product-card h-100">
                <div class="product-image-wrapper">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-image">
                    <div class="product-price-tag">
                        ${{ number_format($product->price, 2) }}
                    </div>
                </div>
                <div class="product-card-body d-flex flex-column">
                    <h5 class="product-title">{{ $product->name }}</h5>
                    <div class="product-badges">
                        <span class="product-badge">{{ $product->category->name }}</span>
                        <span class="product-badge">{{ $product->subcategory->name }}</span>
                        @if($product->brand)
                        <span class="product-badge brand-badge">{{ $product->brand->name }}</span>
                        @endif
                        @if($product->distributor)
                        <span class="product-badge" style="background: #fef3c7; border-color: #fde68a; color: #92400e;">
                            <i class="fa fa-truck" style="font-size: 0.7rem;"></i> {{ $product->distributor->name }}
                        </span>
                        @endif
                    </div>
                    <p class="product-description">{{ $product->description }}</p>
                    <div class="mt-auto">
                        <div class="card-actions">
                            <button class="btn btn-action btn-edit" onclick='editProduct(@json($product))'>
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-action btn-delete" onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fa fa-box fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No products yet. Create your first product to get started!</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Product</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="productForm">
                    <input type="hidden" id="productId" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Product Name *</label>
                                <input type="text" class="form-control" id="name" required placeholder="e.g., iPhone 15 Pro">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Price *</label>
                                <input type="number" class="form-control" id="price" required min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Image URL *</label>
                        <input type="url" class="form-control" id="image" required placeholder="https://example.com/image.jpg">
                    </div>
                    <div id="imagePreview" class="mb-3" style="display: none;">
                        <img id="imagePreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea class="form-control" id="description" required rows="4" placeholder="Product description..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modal_category_id">Category *</label>
                                <select class="form-control" id="modal_category_id" required>
                                    <option value="">Select a category</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modal_subcategory_id">Subcategory *</label>
                                <select class="form-control" id="modal_subcategory_id" required disabled>
                                    <option value="">Select category first</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="units_per_pack">Units per Pack</label>
                                <input type="number" class="form-control" id="units_per_pack" min="1" placeholder="e.g., 12">
                                <small class="form-text text-muted">Number of units in one pack</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_size_value">Unit Size Value</label>
                                <input type="number" class="form-control" id="unit_size_value" min="0" step="0.01" placeholder="e.g., 500">
                                <small class="form-text text-muted">Size value (e.g., 500)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_size_unit">Unit Size Unit</label>
                                <select class="form-control" id="unit_size_unit">
                                    <option value="">Select unit</option>
                                    <option value="ml">ml</option>
                                    <option value="g">g</option>
                                    <option value="kg">kg</option>
                                    <option value="oz">oz</option>
                                    <option value="lb">lb</option>
                                    <option value="l">L</option>
                                    <option value="piece">piece</option>
                                </select>
                                <small class="form-text text-muted">Unit of measurement</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_pack_weight_gml">Total Pack Weight (g/ml)</label>
                                <input type="number" class="form-control" id="total_pack_weight_gml" min="0" step="0.01" placeholder="e.g., 6000">
                                <small class="form-text text-muted">Total weight/volume in grams or milliliters</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="source_currency">Source Currency</label>
                                <select class="form-control" id="source_currency">
                                    <option value="USD" selected>USD</option>
                                    <option value="JMD">JMD</option>
                                    <option value="EUR">EUR</option>
                                    <option value="GBP">GBP</option>
                                    <option value="CAD">CAD</option>
                                </select>
                                <small class="form-text text-muted">Currency for the source price</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="source_product_id">Source Product ID</label>
                                <input type="text" class="form-control" id="source_product_id" placeholder="e.g., PROD-12345">
                                <small class="form-text text-muted">Product ID from the source platform</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="source_product_url">Source Product URL</label>
                                <input type="url" class="form-control" id="source_product_url" placeholder="https://example.com/product/12345">
                                <small class="form-text text-muted">URL to the product on the source platform</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image_url_alt1">Alternative Image URL</label>
                        <input type="url" class="form-control" id="image_url_alt1" placeholder="https://example.com/image-alt.jpg">
                        <small class="form-text text-muted">Optional: Secondary product image</small>
                    </div>
                    <div id="imageAltPreview" class="mb-3" style="display: none;">
                        <img id="imageAltPreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modal_brand_id">Brand (Optional)</label>
                                <select class="form-control" id="modal_brand_id">
                                    <option value="">No Brand</option>
                                    @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Optionally associate this product with a brand</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modal_distributor_id">Distributor (Optional)</label>
                                <select class="form-control" id="modal_distributor_id">
                                    <option value="">No Distributor</option>
                                    @foreach($distributors as $distributor)
                                    <option value="{{ $distributor->id }}">{{ $distributor->name }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Optionally associate this product with a distributor</small>
                            </div>
                        </div>
                    </div>
                </form>
                <div id="formError" class="alert alert-danger mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveProduct()">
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
    const categoriesData = @json($categories);

    // Attach event listener when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('modal_category_id');
        if (categorySelect) {
            categorySelect.addEventListener('change', loadModalSubcategories);
        }
    });

    // Also attach when modal is shown (in case modal is loaded dynamically)
    $('#productModal').on('shown.bs.modal', function() {
        const categorySelect = document.getElementById('modal_category_id');
        if (categorySelect) {
            categorySelect.removeEventListener('change', loadModalSubcategories);
            categorySelect.addEventListener('change', loadModalSubcategories);
        }
    });

    document.getElementById('image').addEventListener('input', function() {
        const url = this.value;
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('imagePreviewImg');
        
        if (url) {
            img.src = url;
            img.onerror = () => { preview.style.display = 'none'; };
            img.onload = () => { preview.style.display = 'block'; };
        } else {
            preview.style.display = 'none';
        }
    });

    // Preview for alternative image
    const imageAltInput = document.getElementById('image_url_alt1');
    if (imageAltInput) {
        imageAltInput.addEventListener('input', function() {
            const url = this.value;
            const preview = document.getElementById('imageAltPreview');
            const img = document.getElementById('imageAltPreviewImg');
            
            if (url) {
                img.src = url;
                img.onerror = () => { preview.style.display = 'none'; };
                img.onload = () => { preview.style.display = 'block'; };
            } else {
                preview.style.display = 'none';
            }
        });
    }

    function onCategoryChange() {
        const categoryId = document.getElementById('categoryFilter').value;
        const subcategoryFilter = document.getElementById('subcategoryFilter');
        
        subcategoryFilter.innerHTML = '<option value="">All Subcategories</option>';
        subcategoryFilter.disabled = !categoryId;
        
        if (categoryId) {
            fetch('{{ route("superadmin.marketplace.subcategories.by-category", ":id") }}'.replace(':id', categoryId))
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.subcategories) {
                        data.subcategories.forEach(sub => {
                            const option = document.createElement('option');
                            option.value = sub.id;
                            option.textContent = sub.name;
                            subcategoryFilter.appendChild(option);
                        });
                    }
                });
        }
        
        filterProducts();
    }

    function loadModalSubcategories() {
        const categoryId = document.getElementById('modal_category_id').value;
        const subcategorySelect = document.getElementById('modal_subcategory_id');
        
        console.log('loadModalSubcategories called with categoryId:', categoryId);
        console.log('subcategorySelect element:', subcategorySelect);
        
        if (!subcategorySelect) {
            console.error('Subcategory select element not found!');
            return;
        }
        
        if (!categoryId) {
            subcategorySelect.innerHTML = '<option value="">Select category first</option>';
            subcategorySelect.disabled = true;
            return;
        }
        
        subcategorySelect.innerHTML = '<option value="">Loading...</option>';
        subcategorySelect.disabled = true;
        
        const url = '{{ route("superadmin.marketplace.subcategories.by-category", ":id") }}'.replace(':id', categoryId);
        console.log('Fetching from URL:', url);
        
        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Subcategories data:', data);
            
            // Re-get the select element to ensure we have the latest reference
            const subcategorySelectRef = document.getElementById('modal_subcategory_id');
            if (!subcategorySelectRef) {
                console.error('Subcategory select element not found after fetch!');
                return;
            }
            
            // Clear existing options using multiple methods to ensure it works
            subcategorySelectRef.innerHTML = '';
            subcategorySelectRef.options.length = 0;
            
            // Add default option
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'Select a subcategory';
            subcategorySelectRef.appendChild(defaultOption);
            
            if (data.success && data.subcategories && Array.isArray(data.subcategories) && data.subcategories.length > 0) {
                console.log('Adding', data.subcategories.length, 'subcategories');
                data.subcategories.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name;
                    subcategorySelectRef.appendChild(option);
                });

                // Auto-select the first available subcategory so the visible text updates
                subcategorySelectRef.value = String(data.subcategories[0].id);

                // Force enable the select using both vanilla JS and jQuery
                subcategorySelectRef.disabled = false;
                subcategorySelectRef.removeAttribute('disabled');

                // Also use jQuery if available (for Bootstrap compatibility)
                if (typeof $ !== 'undefined') {
                    $('#modal_subcategory_id').prop('disabled', false);
                }

                console.log('Subcategory select updated, disabled:', subcategorySelectRef.disabled);
                console.log('Options count:', subcategorySelectRef.options.length);
                console.log('Selected value:', subcategorySelectRef.value);

                // Force a re-render by triggering change event
                subcategorySelectRef.dispatchEvent(new Event('change'));
            } else {
                console.log('No subcategories found or invalid data structure');
                const noOption = document.createElement('option');
                noOption.value = '';
                noOption.textContent = 'No subcategories found';
                subcategorySelectRef.appendChild(noOption);
                subcategorySelectRef.disabled = false;
                subcategorySelectRef.removeAttribute('disabled');
            }
        })
        .catch(error => {
            console.error('Error loading subcategories:', error);
            subcategorySelect.innerHTML = '<option value="">Error loading subcategories</option>';
            subcategorySelect.disabled = false;
        });
    }

    function openCreateModal() {
        isEditing = false;
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Add Product';
        document.getElementById('productId').value = '';
        document.getElementById('name').value = '';
        document.getElementById('price').value = '';
        document.getElementById('image').value = '';
        document.getElementById('description').value = '';
        document.getElementById('modal_category_id').value = '';
        document.getElementById('modal_subcategory_id').innerHTML = '<option value="">Select category first</option>';
        document.getElementById('modal_subcategory_id').disabled = true;
        document.getElementById('modal_brand_id').value = '';
        document.getElementById('modal_distributor_id').value = '';
        document.getElementById('units_per_pack').value = '';
        document.getElementById('unit_size_value').value = '';
        document.getElementById('unit_size_unit').value = '';
        document.getElementById('total_pack_weight_gml').value = '';
        document.getElementById('source_currency').value = 'USD';
        document.getElementById('source_product_id').value = '';
        document.getElementById('source_product_url').value = '';
        document.getElementById('image_url_alt1').value = '';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('imageAltPreview').style.display = 'none';
        document.getElementById('formError').style.display = 'none';
        
        // Ensure event listener is attached
        const categorySelect = document.getElementById('modal_category_id');
        categorySelect.removeEventListener('change', loadModalSubcategories);
        categorySelect.addEventListener('change', loadModalSubcategories);
        
        $('#productModal').modal('show');
    }

    function editProduct(product) {
        isEditing = true;
        editingId = product.id;
        document.getElementById('modalTitle').textContent = 'Edit Product';
        document.getElementById('productId').value = product.id;
        document.getElementById('name').value = product.name;
        document.getElementById('price').value = product.price;
        document.getElementById('image').value = product.image;
        document.getElementById('description').value = product.description;
        document.getElementById('modal_category_id').value = product.category_id;
        document.getElementById('modal_brand_id').value = product.brand_id || '';
        document.getElementById('modal_distributor_id').value = product.distributor_id || '';
        document.getElementById('units_per_pack').value = product.units_per_pack || '';
        document.getElementById('unit_size_value').value = product.unit_size_value || '';
        document.getElementById('unit_size_unit').value = product.unit_size_unit || '';
        document.getElementById('total_pack_weight_gml').value = product.total_pack_weight_gml || '';
        document.getElementById('source_currency').value = product.source_currency || 'USD';
        document.getElementById('source_product_id').value = product.source_product_id || '';
        document.getElementById('source_product_url').value = product.source_product_url || '';
        document.getElementById('image_url_alt1').value = product.image_url_alt1 || '';
        
        loadModalSubcategories();
        
        setTimeout(() => {
            document.getElementById('modal_subcategory_id').value = product.subcategory_id;
        }, 500);
        
        if (product.image) {
            document.getElementById('imagePreviewImg').src = product.image;
            document.getElementById('imagePreview').style.display = 'block';
        }
        
        if (product.image_url_alt1) {
            document.getElementById('imageAltPreviewImg').src = product.image_url_alt1;
            document.getElementById('imageAltPreview').style.display = 'block';
        } else {
            document.getElementById('imageAltPreview').style.display = 'none';
        }
        
        document.getElementById('formError').style.display = 'none';
        $('#productModal').modal('show');
    }

    function saveProduct() {
        const name = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;
        const image = document.getElementById('image').value.trim();
        const description = document.getElementById('description').value.trim();
        const category_id = document.getElementById('modal_category_id').value;
        const subcategory_id = document.getElementById('modal_subcategory_id').value;
        const brand_id = document.getElementById('modal_brand_id').value || null;
        const distributor_id = document.getElementById('modal_distributor_id').value || null;
        const errorDiv = document.getElementById('formError');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnText = document.getElementById('saveBtnText');
        const saveBtnSpinner = document.getElementById('saveBtnSpinner');

        if (!name || !price || !image || !description || !category_id || !subcategory_id) {
            errorDiv.textContent = 'All required fields must be filled';
            errorDiv.style.display = 'block';
            return;
        }

        saveBtn.disabled = true;
        saveBtnText.textContent = isEditing ? 'Updating...' : 'Creating...';
        saveBtnSpinner.style.display = 'inline-block';
        errorDiv.style.display = 'none';

        const url = isEditing 
            ? '{{ route("superadmin.marketplace.products.update", ":id") }}'.replace(':id', editingId)
            : '{{ route("superadmin.marketplace.products.store") }}';
        
        const method = isEditing ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                name, 
                price, 
                image, 
                description, 
                category_id, 
                subcategory_id, 
                brand_id, 
                distributor_id,
                units_per_pack,
                unit_size_value,
                unit_size_unit,
                total_pack_weight_gml,
                source_currency,
                source_product_id,
                source_product_url,
                image_url_alt1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                errorDiv.textContent = data.error || 'Failed to save product';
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

    function deleteProduct(id, name) {
        if (!confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
            return;
        }

        fetch('{{ route("superadmin.marketplace.products.destroy", ":id") }}'.replace(':id', id), {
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
                alert(data.error || 'Failed to delete product');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    function filterProducts() {
        const categoryId = document.getElementById('categoryFilter').value;
        const subcategoryId = document.getElementById('subcategoryFilter').value;
        const brandId = document.getElementById('brandFilter').value;
        const query = document.getElementById('searchInput').value.toLowerCase();
        const items = document.querySelectorAll('.product-item');
        
        items.forEach(item => {
            const itemCategoryId = item.getAttribute('data-category');
            const itemSubcategoryId = item.getAttribute('data-subcategory');
            const itemBrandId = item.getAttribute('data-brand');
            const name = item.getAttribute('data-name');
            
            const matchesCategory = !categoryId || itemCategoryId === categoryId;
            const matchesSubcategory = !subcategoryId || itemSubcategoryId === subcategoryId;
            const matchesBrand = !brandId || itemBrandId === brandId;
            const matchesSearch = !query || name.includes(query);
            
            if (matchesCategory && matchesSubcategory && matchesBrand && matchesSearch) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endpush

