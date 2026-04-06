<div class="menu-item-row level-{{ $level }} {{ $item->is_active ? '' : 'inactive' }}" 
     data-id="{{ $item->id }}" 
     data-parent-id="{{ $item->parent_id }}">
    <div class="d-flex justify-content-between align-items-center p-3 mb-2 bg-light border rounded">
        <div class="flex-grow-1">
            <div class="d-flex align-items-center">
                <i class="fas fa-grip-vertical text-muted me-2"></i>
                @if($item->icon)
                    <i class="{{ $item->icon }} me-2"></i>
                @endif
                <strong>{{ $item->title }}</strong>
                <span class="badge bg-info ms-2">{{ ucfirst($item->type) }}</span>
                @if(!$item->is_active)
                    <span class="badge bg-secondary ms-1">Inactive</span>
                @endif
            </div>
            
            <div class="small text-muted mt-1" style="margin-left: {{ ($level * 20) + 24 }}px;">
                @if($item->type === 'category' && $item->category)
                    Category: {{ $item->category->name }}
                @elseif($item->type === 'post' && $item->post)
                    Post: {{ $item->post->title }}
                @elseif($item->type === 'page' && $item->page)
                    Page: {{ $item->page->title }}
                @elseif($item->type === 'route')
                    Route: {{ $item->route_name }}
                @elseif($item->url)
                    URL: {{ $item->url }}
                @endif
            </div>
        </div>
        
        <div class="btn-group" role="group">
            <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                <i class="fas fa-edit"></i>
            </a>
            <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this menu item?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@if($item->children->count() > 0)
    @foreach($item->children as $child)
        @include('admin.partials.menu-item-row', ['item' => $child, 'level' => $level + 1])
    @endforeach
@endif