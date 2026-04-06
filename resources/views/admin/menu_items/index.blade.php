@extends('layouts.admin')

@section('title', 'Menu Items')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        Menu Items
        @if($menu)
            <small class="text-muted">- {{ $menu->name }}</small>
        @endif
    </h2>
    <div>
        <a href="{{ route('admin.menu-items.create', request()->query()) }}" class="btn btn-success me-2">
            <i class="fas fa-plus"></i> Add Item
        </a>
        @if($menu)
            <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> View Menu
            </a>
        @endif
        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Menus
        </a>
    </div>
</div>

@if(!$menu)
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5>Filter by Menu</h5>
                <p class="text-muted mb-0">Select a menu to manage its items</p>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.menu-items.index') }}">
                    <div class="input-group">
                        <select name="menu_id" class="form-select">
                            <option value="">All Menus</option>
                            @foreach($menus as $menuOption)
                                <option value="{{ $menuOption->id }}" {{ request('menu_id') == $menuOption->id ? 'selected' : '' }}>
                                    {{ $menuOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($menuItems->count() > 0)
            @if($menu)
                <div id="menu-items-sortable" class="menu-items-list">
                    @foreach($menuItems as $item)
                        @include('admin.partials.menu-item-row', ['item' => $item, 'level' => 0])
                    @endforeach
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Menu</th>
                                <th>Type</th>
                                <th>Target</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuItems as $item)
                                <tr>
                                    <td>
                                        @if($item->icon)
                                            <i class="{{ $item->icon }}"></i>
                                        @endif
                                        {{ $item->title }}
                                        @if($item->parent)
                                            <br><small class="text-muted">→ Child of: {{ $item->parent->title }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->menu->name }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($item->type) }}</span></td>
                                    <td>
                                        @if($item->target === '_blank')
                                            <span class="badge bg-warning">New Tab</span>
                                        @else
                                            <span class="badge bg-secondary">Same Tab</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->sort_order }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $menuItems->links() }}
            @endif
        @else
            <div class="text-center py-5">
                <i class="fas fa-list fa-3x text-muted mb-3"></i>
                <h4>No Menu Items Found</h4>
                @if($menu)
                    <p class="text-muted">This menu doesn't have any items yet.</p>
                    <a href="{{ route('admin.menu-items.create', ['menu_id' => $menu->id]) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Item
                    </a>
                @else
                    <p class="text-muted">Create some menu items to get started.</p>
                    <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Menu Item
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@if($menu)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sortable = document.getElementById('menu-items-sortable');
    if (sortable) {
        new Sortable(sortable, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                // Here you would implement AJAX call to update order
                updateMenuOrder();
            }
        });
    }
    
    function updateMenuOrder() {
        const items = [];
        document.querySelectorAll('.menu-item-row').forEach((item, index) => {
            items.push({
                id: item.dataset.id,
                sort_order: index,
                parent_id: item.dataset.parentId || null
            });
        });
        
        fetch('{{ route("admin.menu-items.update-order") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ items: items })
        });
    }
});
</script>
@endpush
@endif
@endsection