@extends('layouts.admin')

@section('title', 'Create Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Create Menu</h2>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Menus
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Menu Name</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" 
                               class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" 
                               name="slug" 
                               value="{{ old('slug') }}" 
                               required>
                        <div class="form-text">URL-friendly version of the name. Only lowercase letters, numbers, and hyphens.</div>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                        <div class="form-text">Inactive menus will not be displayed on the website.</div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Menu Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Menu Name:</strong> The display name for your menu.</p>
                <p><strong>Slug:</strong> Used to identify the menu programmatically. Make it unique and descriptive.</p>
                <p><strong>Description:</strong> Optional description for admin reference.</p>
                <p><strong>Status:</strong> Only active menus are displayed on the website.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('name').addEventListener('input', function() {
    const nameInput = this;
    const slugInput = document.getElementById('slug');
    
    // Auto-generate slug from name if slug is empty
    if (!slugInput.value) {
        slugInput.value = nameInput.value
            .toLowerCase()
            .replace(/[^a-z0-9\s]/g, '')
            .replace(/\s+/g, '-')
            .trim();
    }
});
</script>
@endpush
@endsection