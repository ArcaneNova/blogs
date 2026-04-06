@php
    $url = urlencode(request()->fullUrl());
    $title = urlencode($title ?? 'Check out this amazing article');
    $description = urlencode($description ?? 'A great read from our blog');
@endphp

<div class="social-share">
    <h6 class="mb-3">Share this article:</h6>
    <div class="social-share-buttons">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" 
           target="_blank" rel="noopener" 
           class="btn btn-sm btn-facebook me-2 mb-2"
           onclick="shareWindow(this.href); return false;">
            <i class="ti-facebook"></i> Facebook
        </a>
        
        <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}" 
           target="_blank" rel="noopener"
           class="btn btn-sm btn-twitter me-2 mb-2"
           onclick="shareWindow(this.href); return false;">
            <i class="ti-twitter-alt"></i> Twitter
        </a>
        
        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $url }}&title={{ $title }}&summary={{ $description }}" 
           target="_blank" rel="noopener"
           class="btn btn-sm btn-linkedin me-2 mb-2"
           onclick="shareWindow(this.href); return false;">
            <i class="ti-linkedin"></i> LinkedIn
        </a>
        
        <a href="https://wa.me/?text={{ $title }}%20{{ $url }}" 
           target="_blank" rel="noopener"
           class="btn btn-sm btn-whatsapp me-2 mb-2"
           onclick="shareWindow(this.href); return false;">
            <i class="ti-mobile"></i> WhatsApp
        </a>
        
        <button class="btn btn-sm btn-secondary me-2 mb-2" 
                onclick="copyToClipboard('{{ request()->fullUrl() }}')">
            <i class="ti-link"></i> Copy Link
        </button>
        
        <a href="mailto:?subject={{ $title }}&body={{ $description }}%0D%0A%0D%0A{{ $url }}" 
           class="btn btn-sm btn-outline-secondary mb-2">
            <i class="ti-email"></i> Email
        </a>
    </div>
</div>

<style>
.social-share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.btn-facebook {
    background-color: #1877f2;
    color: white;
    border-color: #1877f2;
}

.btn-facebook:hover {
    background-color: #166fe5;
    border-color: #166fe5;
    color: white;
}

.btn-twitter {
    background-color: #1da1f2;
    color: white;
    border-color: #1da1f2;
}

.btn-twitter:hover {
    background-color: #1991db;
    border-color: #1991db;
    color: white;
}

.btn-linkedin {
    background-color: #0077b5;
    color: white;
    border-color: #0077b5;
}

.btn-linkedin:hover {
    background-color: #006ba1;
    border-color: #006ba1;
    color: white;
}

.btn-whatsapp {
    background-color: #25d366;
    color: white;
    border-color: #25d366;
}

.btn-whatsapp:hover {
    background-color: #22c55e;
    border-color: #22c55e;
    color: white;
}

@media (max-width: 576px) {
    .social-share-buttons {
        justify-content: center;
    }
    
    .btn-sm {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
}
</style>

<script>
function shareWindow(url) {
    window.open(url, 'share', 'width=550,height=400,left=' + (screen.width/2 - 275) + ',top=' + (screen.height/2 - 200));
}

function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            showCopyMessage('Link copied to clipboard!');
        });
    } else {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showCopyMessage('Link copied to clipboard!');
    }
}

function showCopyMessage(message) {
    // Create toast notification
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 12px 20px;
        border-radius: 4px;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s ease;
    `;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => toast.style.opacity = '1', 100);
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => document.body.removeChild(toast), 300);
    }, 2000);
}
</script>