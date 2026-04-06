// Advanced Blog Functionality

// Reading Progress Indicator
$(document).ready(function() {
    const progressBar = $('<div id="reading-progress"><div id="reading-progress-bar"></div></div>');
    $('body').append(progressBar);
    
    $(window).on('scroll', function() {
        const windowHeight = $(window).height();
        const documentHeight = $(document).height();
        const scrollTop = $(window).scrollTop();
        const progress = (scrollTop / (documentHeight - windowHeight)) * 100;
        
        $('#reading-progress-bar').css('width', Math.min(progress, 100) + '%');
    });
});

// Lazy Loading for Images
$(document).ready(function() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(function(img) {
            imageObserver.observe(img);
        });
    }
});

// Enhanced Navigation Behavior
$(document).ready(function() {
    let lastScrollTop = 0;
    const navbar = $('.navigation');
    
    $(window).on('scroll', function() {
        const scrollTop = $(this).scrollTop();
        
        // Add background on scroll
        if (scrollTop > 100) {
            navbar.addClass('nav-scrolled');
        } else {
            navbar.removeClass('nav-scrolled');
        }
        
        // Hide/show navbar on scroll direction
        if (Math.abs(lastScrollTop - scrollTop) <= 5) return;
        
        if (scrollTop > lastScrollTop && scrollTop > 200) {
            navbar.addClass('nav-hidden');
        } else {
            navbar.removeClass('nav-hidden');
        }
        
        lastScrollTop = scrollTop;
    });
});

// Instagram Feed Integration
function initInstagramFeed() {
    if (typeof Instafeed !== 'undefined' && $('.instagram-slider').length) {
        // Instagram Feed Configuration
        // To enable Instagram feed, update the configuration below with your actual Instagram credentials
        const instagramConfig = {
            userId: window.instagramUserId || null, // Set via window.instagramUserId = 'your-id' in your blade template
            accessToken: window.instagramAccessToken || null // Set via window.instagramAccessToken = 'your-token' in your blade template
        };
        
        if (instagramConfig.userId && instagramConfig.accessToken) {
            const userFeed = new Instafeed({
                get: 'user',
                userId: instagramConfig.userId,
                accessToken: instagramConfig.accessToken,
                resolution: 'standard_resolution',
                template: '<div class="instagram-post"><a href="{{link}}" target="_blank"><img src="{{image}}" alt="Instagram Post"/></a></div>',
                target: 'instagram-slider-container',
                limit: 10,
                after: function() {
                    // Initialize slider after images load
                $('.instagram-slider').slick({
                    infinite: true,
                    slidesToShow: 6,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    arrows: false,
                    responsive: [
                        {
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 4
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 2
                            }
                        }
                    ]
                });
            }
        });
            
            try {
                userFeed.run();
            } catch (e) {
                console.warn('Instagram feed could not be loaded:', e);
                // Fallback to static images if API fails
            }
        } else {
            console.info('Instagram feed disabled: Missing userId or accessToken. Set window.instagramUserId and window.instagramAccessToken in your template to enable.');
        }
    }
}

// Post View Tracking
$(document).ready(function() {
    if ($('body').hasClass('single-post')) {
        const postSlug = $('meta[name="post-slug"]').attr('content');
        
        if (postSlug) {
            // Track view after user has been on page for 30 seconds
            setTimeout(function() {
                $.ajax({
                    url: '/post/track-view',
                    method: 'POST',
                    data: {
                        slug: postSlug,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function() {
                        console.log('Post view tracked');
                    }
                });
            }, 30000);
        }
    }
});

// Enhanced Search with Keyboard Navigation
$(document).ready(function() {
    const searchInput = $('#search-query');
    const searchSuggestions = $('#search-suggestions');
    let selectedIndex = -1;
    
    searchInput.on('keydown', function(e) {
        const suggestions = searchSuggestions.find('li');
        
        switch(e.keyCode) {
            case 40: // Down arrow
                e.preventDefault();
                selectedIndex = Math.min(selectedIndex + 1, suggestions.length - 1);
                updateSelection(suggestions);
                break;
                
            case 38: // Up arrow
                e.preventDefault();
                selectedIndex = Math.max(selectedIndex - 1, -1);
                updateSelection(suggestions);
                break;
                
            case 13: // Enter
                if (selectedIndex >= 0) {
                    e.preventDefault();
                    suggestions.eq(selectedIndex).find('a')[0].click();
                }
                break;
                
            case 27: // Escape
                searchSuggestions.hide();
                selectedIndex = -1;
                break;
        }
    });
    
    function updateSelection(suggestions) {
        suggestions.removeClass('selected');
        if (selectedIndex >= 0) {
            suggestions.eq(selectedIndex).addClass('selected');
        }
    }
});

// Table of Contents Generation
$(document).ready(function() {
    if ($('.post-content').length && $('.post-content h2, .post-content h3').length > 2) {
        const toc = $('<div class="table-of-contents"><h4>Table of Contents</h4><ul class="toc-list"></ul></div>');
        const tocList = toc.find('.toc-list');
        
        $('.post-content h2, .post-content h3').each(function(index) {
            const heading = $(this);
            const id = 'heading-' + index;
            heading.attr('id', id);
            
            const level = heading[0].tagName.toLowerCase() === 'h2' ? 'toc-level-1' : 'toc-level-2';
            const tocItem = $(`<li class="${level}"><a href="#${id}">${heading.text()}</a></li>`);
            tocList.append(tocItem);
        });
        
        $('.post-content').prepend(toc);
        
        // Smooth scrolling for TOC links
        $('.toc-list a').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 500);
            }
        });
    }
});

// Print Functionality
$(document).ready(function() {
    if ($('.post-content').length) {
        const printBtn = $('<button class="btn btn-outline-secondary btn-sm print-btn"><i class="ti-printer"></i> Print</button>');
        $('.post-meta, .social-share').first().append(printBtn);
        
        printBtn.on('click', function() {
            window.print();
        });
    }
});

// Comment System Enhancement (if comments are enabled)
$(document).ready(function() {
    // Reply functionality
    $(document).on('click', '.reply-btn', function(e) {
        e.preventDefault();
        const commentId = $(this).data('comment-id');
        const replyForm = $('#reply-form-' + commentId);
        replyForm.toggle();
    });
    
    // Character counter for comment textarea
    $('.comment-textarea').on('input', function() {
        const maxLength = 500;
        const currentLength = $(this).val().length;
        const counter = $(this).siblings('.char-counter');
        
        if (counter.length === 0) {
            $(this).after(`<small class="char-counter text-muted">${currentLength}/${maxLength} characters</small>`);
        } else {
            counter.text(`${currentLength}/${maxLength} characters`);
            
            if (currentLength > maxLength * 0.9) {
                counter.addClass('text-warning');
            } else {
                counter.removeClass('text-warning');
            }
        }
    });
});

// Initialize everything
$(document).ready(function() {
    initInstagramFeed();
});

// CSS for additional features
const additionalStyles = `
<style>
#reading-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: rgba(255,255,255,0.1);
    z-index: 9999;
}

#reading-progress-bar {
    height: 100%;
    background: linear-gradient(to right, #4FD675, #2ECC71);
    transition: width 0.1s ease;
}

.nav-scrolled {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.nav-hidden {
    transform: translateY(-100%);
    transition: transform 0.3s ease;
}

.lazy {
    opacity: 0;
    transition: opacity 0.3s;
}

.loaded {
    opacity: 1;
}

#search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
}

#search-suggestions li:hover,
#search-suggestions li.selected {
    background: #f8f9fa;
}

#search-suggestions a {
    text-decoration: none;
    color: #333;
}

#search-suggestions a:hover {
    text-decoration: none;
}

.table-of-contents {
    background: #f8f9fa;
    padding: 1.5rem;
    margin: 2rem 0;
    border-radius: 8px;
    border-left: 4px solid #4FD675;
}

.toc-list {
    list-style: none;
    padding: 0;
}

.toc-level-1 {
    margin-bottom: 0.5rem;
}

.toc-level-2 {
    margin-left: 1rem;
    margin-bottom: 0.25rem;
}

.toc-list a {
    color: #666;
    text-decoration: none;
    font-size: 0.9rem;
}

.toc-list a:hover {
    color: #4FD675;
}

.print-btn {
    margin-left: 0.5rem;
}

@media print {
    .navigation, .sidebar, .footer, .social-share, .print-btn {
        display: none !important;
    }
    
    .post-content {
        font-size: 12pt;
        line-height: 1.4;
    }
}
</style>
`;

$('head').append(additionalStyles);