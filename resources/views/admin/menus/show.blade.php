@extends('layouts.admin')

@section('title', 'View Menu: ' . $menu->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $menu->name }}</h2>
    <div>
        <a href="{{ route('admin.menu-items.create', ['menu_id' => $menu->id]) }}" class="btn btn-success me-2">
            <i class="fas fa-plus"></i> Add Item
        </a>
        <a href="{{ route('admin.menu-items.index', ['menu_id' => $menu->id]) }}" class="btn btn-primary me-2">
            <i class="fas fa-list"></i> Manage Items
        </a>
        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit"></i> Edit Menu
        </a>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Menus
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Menu Structure</h5>
            </div>
            <div class="card-body">
                @if($menu->items->count() > 0)
                    <div class="menu-tree">
                        @foreach($menu->items as $item)
                            @include('admin.partials.menu-item', ['item' => $item, 'level' => 0])
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-list fa-2x text-muted mb-3"></i>
                        <h5>No Menu Items</h5>
                        <p class="text-muted">This menu doesn't have any items yet.</p>
                        <a href="{{ route('admin.menu-items.create', ['menu_id' => $menu->id]) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add First Item
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Menu Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $menu->name }}</p>
                <p><strong>Slug:</strong> <code>{{ $menu->slug }}</code></p>
                @if($menu->description)
                    <p><strong>Description:</strong> {{ $menu->description }}</p>
                @endif
                <p><strong>Status:</strong> 
                    @if($menu->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </p>
                <p><strong>Created:</strong> {{ $menu->created_at->format('M j, Y g:i A') }}</p>
                <p><strong>Last Modified:</strong> {{ $menu->updated_at->format('M j, Y g:i A') }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Menu Statistics</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Items:</strong> {{ $menu->allItems->count() }}</p>
                <p><strong>Top Level Items:</strong> {{ $menu->items->count() }}</p>
                <p><strong>Active Items:</strong> {{ $menu->allItems->where('is_active', true)->count() }}</p>
                <p><strong>Inactive Items:</strong> {{ $menu->allItems->where('is_active', false)->count() }}</p>
            </div>
        </div>
    </div>
</div>

<style>
.menu-tree {
    font-family: monospace;
}
.menu-item {
    padding: 8px 12px;
    margin: 2px 0;
    border-left: 3px solid #dee2e6;
    background: #f8f9fa;
}
.menu-item:hover {
    background: #e9ecef;
}
.menu-item.level-1 { margin-left: 20px; }
.menu-item.level-2 { margin-left: 40px; }
.menu-item.level-3 { margin-left: 60px; }
.menu-item.inactive {
    opacity: 0.6;
    border-left-color: #6c757d;
}
</style>
@endsection