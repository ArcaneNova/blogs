<div class="menu-item level-{{ $level }} {{ $item->is_active ? '' : 'inactive' }}">
    <div class="d-flex justify-content-between align-items-center">
        <div class="flex-grow-1">
            <strong>{{ $item->title }}</strong>
            @if($item->icon)
                <i class="{{ $item->icon }}"></i>
            @endif
            
            <div class="small text-muted">
                <span class="badge bg-info">{{ ucfirst($item->type) }}</span>
                
                @if($item->type === 'category' && $item->category)
                    → {{ $item->category->name }}
                @elseif($item->type === 'post' && $item->post)
                    → {{ $item->post->title }}
                @elseif($item->type === 'page' && $item->page)
                    → {{ $item->page->title }}
                @elseif($item->type === 'route')
                    → {{ $item->route_name }}
                @elseif($item->url)
                    → {{ $item->url }}
                @endif
                
                @if(!$item->is_active)
                    <span class="badge bg-secondary ms-1">Inactive</span>
                @endif
                
                @if($item->target === '_blank')
                    <span class="badge bg-warning ms-1">New Tab</span>
                @endif
            </div>
        </div>
        
        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-outline-warning btn-sm">
                <i class="fas fa-edit"></i>
            </a>
            <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this menu item?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@if($item->children->count() > 0)
    @foreach($item->children as $child)
        @include('admin.partials.menu-item', ['item' => $child, 'level' => $level + 1])
    @endforeach
@endif