@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Menu</h2>
    <div>
        <a href="{{ route('admin.menu-items.index', ['menu_id' => $menu->id]) }}" class="btn btn-outline-primary me-2">
            <i class="fas fa-list"></i> Manage Items
        </a>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Menus
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.update', $menu) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Menu Name</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $menu->name) }}" 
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
                               value="{{ old('slug', $menu->slug) }}" 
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
                                  rows="3">{{ old('description', $menu->description) }}</textarea>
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
                                   {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                        <div class="form-text">Inactive menus will not be displayed on the website.</div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Menu Statistics</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Items:</strong> {{ $menu->allItems->count() }}</p>
                <p><strong>Top Level Items:</strong> {{ $menu->items->count() }}</p>
                <p><strong>Created:</strong> {{ $menu->created_at->format('M j, Y g:i A') }}</p>
                <p><strong>Last Modified:</strong> {{ $menu->updated_at->format('M j, Y g:i A') }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.menu-items.create', ['menu_id' => $menu->id]) }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                    <i class="fas fa-plus"></i> Add Menu Item
                </a>
                <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-outline-info btn-sm w-100">
                    <i class="fas fa-eye"></i> View Menu
                </a>
            </div>
        </div>
    </div>
</div>
@endsection