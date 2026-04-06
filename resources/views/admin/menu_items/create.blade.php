@extends('layouts.admin')

@section('title', 'Create Menu Item')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Create Menu Item</h2>
    <a href="{{ route('admin.menu-items.index', request()->query()) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Menu Items
    </a>
</div>

<form method="POST" action="{{ route('admin.menu-items.store') }}">
    @csrf
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Menu Item Title</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="menu_id" class="form-label">Menu</label>
                        <select class="form-select @error('menu_id') is-invalid @enderror" 
                                id="menu_id" 
                                name="menu_id" 
                                required>
                            <option value="">Select Menu</option>
                            @foreach($menus as $menu)
                                <option value="{{ $menu->id }}" 
                                        {{ old('menu_id', $menuId) == $menu->id ? 'selected' : '' }}>
                                    {{ $menu->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('menu_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Link Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" 
                                id="type" 
                                name="type" 
                                required>
                            <option value="link" {{ old('type') === 'link' ? 'selected' : '' }}>Custom Link</option>
                            <option value="route" {{ old('type') === 'route' ? 'selected' : '' }}>Laravel Route</option>
                            <option value="category" {{ old('type') === 'category' ? 'selected' : '' }}>Category</option>
                            <option value="post" {{ old('type') === 'post' ? 'selected' : '' }}>Post</option>
                            <option value="page" {{ old('type') === 'page' ? 'selected' : '' }}>Page</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Custom URL -->
                    <div class="mb-3" id="url-field">
                        <label for="url" class="form-label">URL</label>
                        <input type="url" 
                               class="form-control @error('url') is-invalid @enderror" 
                               id="url" 
                               name="url" 
                               value="{{ old('url') }}"
                               placeholder="https://example.com or /relative-path">
                        @error('url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Route Name -->
                    <div class="mb-3" id="route-field" style="display: none;">
                        <label for="route_name" class="form-label">Route Name</label>
                        <input type="text" 
                               class="form-control @error('route_name') is-invalid @enderror" 
                               id="route_name" 
                               name="route_name" 
                               value="{{ old('route_name') }}"
                               placeholder="e.g., home, about, contact">
                        @error('route_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category Selection -->
                    <div class="mb-3" id="category-field" style="display: none;">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="reference_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('reference_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Post Selection -->
                    <div class="mb-3" id="post-field" style="display: none;">
                        <label for="post_id" class="form-label">Post</label>
                        <select class="form-select" id="post_id" name="reference_id">
                            <option value="">Select Post</option>
                            @foreach($posts as $post)
                                <option value="{{ $post->id }}" {{ old('reference_id') == $post->id ? 'selected' : '' }}>
                                    {{ $post->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Page Selection -->
                    <div class="mb-3" id="page-field" style="display: none;">
                        <label for="page_id" class="form-label">Page</label>
                        <select class="form-select" id="page_id" name="reference_id">
                            <option value="">Select Page</option>
                            @foreach($pages as $page)
                                <option value="{{ $page->id }}" {{ old('reference_id') == $page->id ? 'selected' : '' }}>
                                    {{ $page->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Parent Item (Optional)</label>
                        <select class="form-select @error('parent_id') is-invalid @enderror" 
                                id="parent_id" 
                                name="parent_id">
                            <option value="">No Parent (Top Level)</option>
                            @foreach($parentItems as $parentItem)
                                <option value="{{ $parentItem->id }}" {{ old('parent_id') == $parentItem->id ? 'selected' : '' }}>
                                    {{ $parentItem->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="target" class="form-label">Link Target</label>
                        <select class="form-select" id="target" name="target">
                            <option value="_self" {{ old('target', '_self') === '_self' ? 'selected' : '' }}>Same Tab</option>
                            <option value="_blank" {{ old('target') === '_blank' ? 'selected' : '' }}>New Tab</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon Class</label>
                        <input type="text" 
                               class="form-control" 
                               id="icon" 
                               name="icon" 
                               value="{{ old('icon') }}"
                               placeholder="fas fa-home">
                        <div class="form-text">FontAwesome or other icon class</div>
                    </div>

                    <div class="mb-3">
                        <label for="css_class" class="form-label">CSS Class</label>
                        <input type="text" 
                               class="form-control" 
                               id="css_class" 
                               name="css_class" 
                               value="{{ old('css_class') }}"
                               placeholder="custom-class">
                        <div class="form-text">Additional CSS classes</div>
                    </div>

                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" 
                               class="form-control" 
                               id="sort_order" 
                               name="sort_order" 
                               value="{{ old('sort_order', 0) }}">
                        <div class="form-text">Lower numbers appear first</div>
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
                        <div class="form-text">Inactive items won't be displayed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('admin.menu-items.index', request()->query()) }}" class="btn btn-secondary me-2">Cancel</a>
        <button type="submit" class="btn btn-primary">Create Menu Item</button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const urlField = document.getElementById('url-field');
    const routeField = document.getElementById('route-field');
    const categoryField = document.getElementById('category-field');
    const postField = document.getElementById('post-field');
    const pageField = document.getElementById('page-field');
    
    function toggleFields() {
        const selectedType = typeSelect.value;
        
        // Hide all fields first
        urlField.style.display = 'none';
        routeField.style.display = 'none';
        categoryField.style.display = 'none';
        postField.style.display = 'none';
        pageField.style.display = 'none';
        
        // Show relevant field
        switch(selectedType) {
            case 'link':
                urlField.style.display = 'block';
                break;
            case 'route':
                routeField.style.display = 'block';
                break;
            case 'category':
                categoryField.style.display = 'block';
                break;
            case 'post':
                postField.style.display = 'block';
                break;
            case 'page':
                pageField.style.display = 'block';
                break;
        }
    }
    
    typeSelect.addEventListener('change', toggleFields);
    toggleFields(); // Initialize on page load
});
</script>
@endpush
@endsection