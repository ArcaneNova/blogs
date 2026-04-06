<div class="comment-item" data-comment-id="{{ $comment->id }}">
    <div class="d-flex">
        <div class="comment-avatar-wrapper me-3">
            <img src="{{ $comment->avatar }}" alt="{{ $comment->name }}" class="comment-avatar">
        </div>
        
        <div class="comment-content-wrapper flex-grow-1">
            <div class="comment-meta d-flex align-items-center flex-wrap">
                <span class="comment-author me-2">{{ $comment->name }}</span>
                
                @if($comment->website)
                    <a href="{{ $comment->website }}" target="_blank" rel="nofollow" class="text-decoration-none me-2">
                        <i class="ti-world text-muted"></i>
                    </a>
                @endif
                
                <span class="text-muted me-2">•</span>
                <time class="text-muted me-2" datetime="{{ $comment->created_at->toISOString() }}">
                    {{ $comment->created_at->diffForHumans() }}
                </time>
                
                @if($comment->isPending())
                    <span class="badge bg-warning text-dark">Pending Approval</span>
                @endif
            </div>
            
            <div class="comment-content mt-2">
                {!! nl2br(e($comment->content)) !!}
            </div>
            
            <div class="comment-actions mt-2">
                <button type="button" class="btn btn-outline-primary btn-sm reply-btn" 
                        data-comment-id="{{ $comment->id }}" 
                        data-author-name="{{ $comment->name }}">
                    <i class="ti-corner-down-right"></i> Reply
                </button>
                
                @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->isAdmin()))
                    <button type="button" class="btn btn-outline-danger btn-sm delete-comment-btn" 
                            data-comment-id="{{ $comment->id }}">
                        <i class="ti-trash"></i> Delete
                    </button>
                @endif
                
                @if(auth()->check() && auth()->user()->isAdmin() && $comment->isPending())
                    <button type="button" class="btn btn-outline-success btn-sm approve-comment-btn" 
                            data-comment-id="{{ $comment->id }}">
                        <i class="ti-check"></i> Approve
                    </button>
                    <button type="button" class="btn btn-outline-warning btn-sm spam-comment-btn" 
                            data-comment-id="{{ $comment->id }}">
                        <i class="ti-na"></i> Spam
                    </button>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Replies -->
    @if($comment->replies && $comment->replies->count() > 0)
        <div class="comment-replies mt-3">
            @foreach($comment->replies as $reply)
                @include('partials.comment-item', ['comment' => $reply])
            @endforeach
        </div>
    @endif
</div>