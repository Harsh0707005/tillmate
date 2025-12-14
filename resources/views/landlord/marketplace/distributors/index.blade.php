@extends('landlord.layout.main')

@section('content')
<style>
    .distributor-card {
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
    }
    .distributor-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-color: #d1d5db;
    }
    .distributor-card-body {
        padding: 1.25rem;
    }
    .distributor-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 0.5rem 0;
        color: #111827;
    }
    .distributor-description {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.75rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 40px;
    }
    .distributor-contact {
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    .distributor-contact i {
        width: 16px;
        text-align: center;
    }
    .distributor-stats {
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
    .distributor-image-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        overflow: hidden;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
    }
    .distributor-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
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
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .status-active {
        background: #dcfce7;
        color: #166534;
    }
    .status-inactive {
        background: #fef2f2;
        color: #991b1b;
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
                <h4 class="mb-1">Marketplace Distributors</h4>
                <p class="text-muted mb-0">Manage product distributors for your marketplace</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="fa fa-plus"></i> Add Distributor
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
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Total Distributors</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $distributors->count() }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-truck"></i>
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
                            <div class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Active Distributors</div>
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $distributors->where('is_active', true)->count() }}</h3>
                        </div>
                        <div class="text-muted" style="font-size: 2rem;">
                            <i class="fa fa-check-circle"></i>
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
                            <h3 class="mb-0" style="font-weight: 600; color: #111827;">{{ $distributors->sum('products_count') }}</h3>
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
            <input type="text" id="searchInput" class="form-control" placeholder="Search distributors..." oninput="filterDistributors()">
        </div>
    </div>

    <!-- Distributors Grid -->
    <div id="distributorsGrid" class="row">
        @forelse($distributors as $distributor)
        <div class="col-md-6 col-lg-4 mb-3 distributor-item" data-name="{{ strtolower($distributor->name) }}">
            <div class="card distributor-card h-100">
                <div class="distributor-card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <h5 class="distributor-name mb-0">{{ $distributor->name }}</h5>
                                <span class="status-badge {{ $distributor->is_active ? 'status-active' : 'status-inactive' }}">
                                    <i class="fa {{ $distributor->is_active ? 'fa-check' : 'fa-times' }}" style="font-size: 0.65rem;"></i>
                                    {{ $distributor->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <p class="distributor-description">{{ $distributor->description ?: 'No description provided' }}</p>
                            @if($distributor->contact_email || $distributor->contact_phone)
                            <div class="mb-2">
                                @if($distributor->contact_email)
                                <div class="distributor-contact">
                                    <i class="fa fa-envelope"></i> {{ $distributor->contact_email }}
                                </div>
                                @endif
                                @if($distributor->contact_phone)
                                <div class="distributor-contact">
                                    <i class="fa fa-phone"></i> {{ $distributor->contact_phone }}
                                </div>
                                @endif
                                @if($distributor->website)
                                <div class="distributor-contact">
                                    <i class="fa fa-globe"></i> <a href="{{ $distributor->website }}" target="_blank" style="color: #6b7280;">{{ $distributor->website }}</a>
                                </div>
                                @endif
                            </div>
                            @endif
                            <div class="distributor-stats">
                                <div class="stat-item">
                                    <i class="fa fa-box"></i>
                                    <span>{{ $distributor->products_count }} products</span>
                                </div>
                            </div>
                        </div>
                        @if($distributor->image)
                        <div class="distributor-image-wrapper ml-3">
                            <img src="{{ $distributor->image }}" alt="{{ $distributor->name }}" class="distributor-image">
                        </div>
                        @else
                        <div class="distributor-image-wrapper ml-3">
                            <i class="fa fa-truck text-muted"></i>
                        </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted">
                            <i class="fa fa-calendar"></i> {{ $distributor->created_at->format('M d, Y') }}
                        </small>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-action btn-edit" onclick='editDistributor(@json($distributor))'>
                            <i class="fa fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-action btn-delete" onclick="deleteDistributor({{ $distributor->id }}, '{{ addslashes($distributor->name) }}')">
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
                    <i class="fa fa-truck fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No distributors yet. Create your first distributor to get started!</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="distributorModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Distributor</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="distributorForm">
                    <input type="hidden" id="distributorId" value="">
                    <div class="form-group">
                        <label for="name">Distributor Name *</label>
                        <input type="text" class="form-control" id="name" required placeholder="e.g., ABC Distributors Inc.">
                    </div>
                    <div class="form-group">
                        <label for="image">Logo URL</label>
                        <input type="url" class="form-control" id="image" placeholder="https://example.com/logo.png">
                        <small class="form-text text-muted">Optional: Provide a URL to the distributor logo</small>
                    </div>
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="imagePreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" rows="3" placeholder="Brief description of the distributor..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contact_email">Contact Email</label>
                                <input type="email" class="form-control" id="contact_email" placeholder="contact@example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contact_phone">Contact Phone</label>
                                <input type="text" class="form-control" id="contact_phone" placeholder="+1 (555) 123-4567">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="website">Website</label>
                        <input type="url" class="form-control" id="website" placeholder="https://www.example.com">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" checked>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                        <small class="form-text text-muted">Inactive distributors won't appear in product selection</small>
                    </div>
                </form>
                <div id="formError" class="alert alert-danger mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveDistributor()">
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

    // Show image preview when URL is entered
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

    function openCreateModal() {
        isEditing = false;
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Add Distributor';
        document.getElementById('distributorId').value = '';
        document.getElementById('name').value = '';
        document.getElementById('image').value = '';
        document.getElementById('description').value = '';
        document.getElementById('contact_email').value = '';
        document.getElementById('contact_phone').value = '';
        document.getElementById('website').value = '';
        document.getElementById('is_active').checked = true;
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('formError').style.display = 'none';
        $('#distributorModal').modal('show');
    }

    function editDistributor(distributor) {
        isEditing = true;
        editingId = distributor.id;
        document.getElementById('modalTitle').textContent = 'Edit Distributor';
        document.getElementById('distributorId').value = distributor.id;
        document.getElementById('name').value = distributor.name;
        document.getElementById('image').value = distributor.image || '';
        document.getElementById('description').value = distributor.description || '';
        document.getElementById('contact_email').value = distributor.contact_email || '';
        document.getElementById('contact_phone').value = distributor.contact_phone || '';
        document.getElementById('website').value = distributor.website || '';
        document.getElementById('is_active').checked = distributor.is_active;
        
        if (distributor.image) {
            document.getElementById('imagePreviewImg').src = distributor.image;
            document.getElementById('imagePreview').style.display = 'block';
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
        
        document.getElementById('formError').style.display = 'none';
        $('#distributorModal').modal('show');
    }

    function saveDistributor() {
        const name = document.getElementById('name').value.trim();
        const image = document.getElementById('image').value.trim();
        const description = document.getElementById('description').value.trim();
        const contact_email = document.getElementById('contact_email').value.trim();
        const contact_phone = document.getElementById('contact_phone').value.trim();
        const website = document.getElementById('website').value.trim();
        const is_active = document.getElementById('is_active').checked;
        const errorDiv = document.getElementById('formError');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnText = document.getElementById('saveBtnText');
        const saveBtnSpinner = document.getElementById('saveBtnSpinner');

        if (!name) {
            errorDiv.textContent = 'Distributor name is required';
            errorDiv.style.display = 'block';
            return;
        }

        saveBtn.disabled = true;
        saveBtnText.textContent = isEditing ? 'Updating...' : 'Creating...';
        saveBtnSpinner.style.display = 'inline-block';
        errorDiv.style.display = 'none';

        const url = isEditing 
            ? '{{ route("superadmin.marketplace.distributors.update", ":id") }}'.replace(':id', editingId)
            : '{{ route("superadmin.marketplace.distributors.store") }}';
        
        const method = isEditing ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ name, image, description, contact_email, contact_phone, website, is_active })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                errorDiv.textContent = data.error || 'Failed to save distributor';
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

    function deleteDistributor(id, name) {
        if (!confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
            return;
        }

        fetch('{{ route("superadmin.marketplace.distributors.destroy", ":id") }}'.replace(':id', id), {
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
                alert(data.error || 'Failed to delete distributor');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    function filterDistributors() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const items = document.querySelectorAll('.distributor-item');
        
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
