@extends('layouts.admin')

@section('title', 'Menus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Menus</h2>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Menu
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($menus->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Items Count</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                            <tr>
                                <td>
                                    <strong>{{ $menu->name }}</strong>
                                    @if($menu->description)
                                        <br><small class="text-muted">{{ $menu->description }}</small>
                                    @endif
                                </td>
                                <td><code>{{ $menu->slug }}</code></td>
                                <td>
                                    <span class="badge bg-info">{{ $menu->items->count() }}</span>
                                </td>
                                <td>
                                    @if($menu->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $menu->created_at->format('M j, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.menu-items.index', ['menu_id' => $menu->id]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-list"></i>
                                        </a>
                                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this menu?')">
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
            
            {{ $menus->links() }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-bars fa-3x text-muted mb-3"></i>
                <h4>No Menus Found</h4>
                <p class="text-muted">Create your first menu to get started.</p>
                <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Menu
                </a>
            </div>
        @endif
    </div>
</div>
@endsection