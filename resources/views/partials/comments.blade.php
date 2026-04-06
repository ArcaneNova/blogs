<!-- Comments Section -->
<div class="comments-section mt-5">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="mb-4">Comments ({{ $post->comments()->approved()->count() }})</h4>
            
            <!-- Comment Form -->
            <div class="comment-form-wrapper mb-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Leave a Comment</h5>
                    </div>
                    <div class="card-body">
                        <form id="comment-form" data-post-id="{{ $post->id }}">
                            @csrf
                            <div id="comment-message" class="alert" style="display: none;"></div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label">Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               value="{{ auth()->user()->name ?? old('name') }}" 
                                               {{ auth()->check() ? 'readonly' : '' }}>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" required 
                                               value="{{ auth()->user()->email ?? old('email') }}" 
                                               {{ auth()->check() ? 'readonly' : '' }}>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="website" class="form-label">Website (Optional)</label>
                                <input type="url" class="form-control" id="website" name="website" 
                                       placeholder="https://example.com">
                                <div class="invalid-feedback"></div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="content" class="form-label">Comment *</label>
                                <textarea class="form-control" id="content" name="content" rows="4" required 
                                          placeholder="Share your thoughts..." maxlength="1000"></textarea>
                                <div class="form-text">
                                    <span id="char-count">0</span>/1000 characters
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            
                            <input type="hidden" name="parent_id" id="parent_id" value="">
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="ti-info-alt"></i> 
                                    Comments are moderated and may take a few minutes to appear.
                                </small>
                                <button type="submit" class="btn btn-primary" id="submit-comment">
                                    <span class="btn-text">Post Comment</span>
                                    <span class="btn-loading" style="display: none;">
                                        <i class="ti-reload rotating"></i> Posting...
                                    </span>
                                </button>
                            </div>
                            
                            <div id="reply-info" class="mt-2" style="display: none;">
                                <small class="text-info">
                                    <i class="ti-corner-down-right"></i> 
                                    Replying to <span id="reply-author"></span> 
                                    <button type="button" class="btn btn-link btn-sm p-0" id="cancel-reply">Cancel</button>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Comments List -->
            <div class="comments-list">
                @php
                    $comments = $post->comments()
                        ->approved()
                        ->parentComments()
                        ->with(['user', 'replies.user'])
                        ->orderBy('created_at', 'desc')
                        ->get();
                @endphp

                @forelse($comments as $comment)
                    @include('partials.comment-item', ['comment' => $comment])
                @empty
                    <div class="no-comments text-center py-5">
                        <i class="ti-comment-alt display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">No comments yet</h5>
                        <p class="text-muted">Be the first to share your thoughts!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
.comments-section {
    border-top: 1px solid #eee;
    padding-top: 2rem;
}

.comment-item {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1rem;
}

.comment-item .comment-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.comment-meta {
    font-size: 0.875rem;
    color: #6c757d;
}

.comment-meta .comment-author {
    font-weight: 600;
    color: #495057;
}

.comment-content {
    margin-top: 0.75rem;
    line-height: 1.6;
}

.comment-replies {
    margin-left: 60px;
    margin-top: 1rem;
    border-left: 3px solid #dee2e6;
    padding-left: 1rem;
}

.comment-actions {
    margin-top: 0.75rem;
}

.comment-actions .btn {
    font-size: 0.8rem;
    padding: 0.25rem 0.75rem;
}

.reply-form {
    margin-top: 1rem;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 1rem;
}

.rotating {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.no-comments {
    background: #f8f9fa;
    border-radius: 8px;
    margin: 2rem 0;
}

@media (max-width: 768px) {
    .comment-replies {
        margin-left: 20px;
        padding-left: 0.75rem;
    }
    
    .comment-item {
        padding: 1rem;
    }
}
</style>

<script>
$(document).ready(function() {
    const commentForm = $('#comment-form');
    const contentTextarea = $('#content');
    const charCount = $('#char-count');
    const submitBtn = $('#submit-comment');
    const messageDiv = $('#comment-message');
    const parentIdInput = $('#parent_id');
    const replyInfo = $('#reply-info');
    const replyAuthor = $('#reply-author');
    const cancelReplyBtn = $('#cancel-reply');

    // Character counter
    contentTextarea.on('input', function() {
        const count = $(this).val().length;
        charCount.text(count);
        
        if (count > 900) {
            charCount.addClass('text-warning');
        } else if (count > 950) {
            charCount.addClass('text-danger').removeClass('text-warning');
        } else {
            charCount.removeClass('text-warning text-danger');
        }
    });

    // Handle comment form submission
    commentForm.on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const btnText = submitBtn.find('.btn-text');
        const btnLoading = submitBtn.find('.btn-loading');
        
        // Show loading state
        btnText.hide();
        btnLoading.show();
        submitBtn.prop('disabled', true);
        messageDiv.hide();
        
        // Clear previous validation errors
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').empty();
        
        $.ajax({
            url: `/posts/${commentForm.data('post-id')}/comments`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                messageDiv.removeClass('alert-danger').addClass('alert-success');
                messageDiv.text(response.message).fadeIn();
                
                if (response.comment.status === 'approved') {
                    // Add comment to list or append to replies
                    if (parentIdInput.val()) {
                        // This is a reply
                        const parentComment = $(`.comment-item[data-comment-id="${parentIdInput.val()}"]`);
                        let repliesContainer = parentComment.find('.comment-replies');
                        if (repliesContainer.length === 0) {
                            repliesContainer = $('<div class="comment-replies"></div>');
                            parentComment.append(repliesContainer);
                        }
                        repliesContainer.append(response.html);
                    } else {
                        // This is a parent comment
                        $('.comments-list').prepend(response.html);
                        $('.no-comments').hide();
                    }
                    
                    // Reset form
                    commentForm[0].reset();
                    charCount.text('0');
                    cancelReply();
                }
            },
            error: function(xhr) {
                let message = 'An error occurred. Please try again.';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(field) {
                        const input = $(`#${field}`);
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(errors[field][0]);
                    });
                    message = 'Please correct the errors below.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                messageDiv.removeClass('alert-success').addClass('alert-danger');
                messageDiv.text(message).fadeIn();
            },
            complete: function() {
                btnText.show();
                btnLoading.hide();
                submitBtn.prop('disabled', false);
                
                setTimeout(function() {
                    messageDiv.fadeOut();
                }, 5000);
            }
        });
    });

    // Handle reply button clicks
    $(document).on('click', '.reply-btn', function(e) {
        e.preventDefault();
        const commentId = $(this).data('comment-id');
        const authorName = $(this).data('author-name');
        
        parentIdInput.val(commentId);
        replyAuthor.text(authorName);
        replyInfo.show();
        
        // Scroll to form
        $('html, body').animate({
            scrollTop: commentForm.offset().top - 100
        }, 500);
        
        contentTextarea.focus();
    });

    // Handle cancel reply
    cancelReplyBtn.on('click', function() {
        cancelReply();
    });

    function cancelReply() {
        parentIdInput.val('');
        replyInfo.hide();
    }

    // Handle delete comment
    $(document).on('click', '.delete-comment-btn', function(e) {
        e.preventDefault();
        
        if (!confirm('Are you sure you want to delete this comment?')) {
            return;
        }
        
        const commentId = $(this).data('comment-id');
        const commentItem = $(`.comment-item[data-comment-id="${commentId}"]`);
        
        $.ajax({
            url: `/comments/${commentId}`,
            method: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                commentItem.fadeOut(function() {
                    $(this).remove();
                });
                
                // Show success message
                showToast(response.message, 'success');
            },
            error: function(xhr) {
                const message = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete comment.';
                showToast(message, 'error');
            }
        });
    });

    function showToast(message, type) {
        const toast = $(`
            <div class="toast-notification toast-${type}">
                <i class="ti-${type === 'success' ? 'check' : 'alert'}"></i>
                ${message}
            </div>
        `);
        
        $('body').append(toast);
        toast.fadeIn();
        
        setTimeout(function() {
            toast.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
});
</script>

<style>
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 12px 20px;
    border-radius: 6px;
    color: white;
    z-index: 9999;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.toast-success {
    background-color: #28a745;
}

.toast-error {
    background-color: #dc3545;
}

.toast-notification i {
    margin-right: 8px;
}
</style>