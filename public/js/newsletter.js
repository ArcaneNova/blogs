// Newsletter Subscription Handler
$(document).ready(function() {
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const btnText = submitBtn.find('.btn-text');
        const btnLoading = submitBtn.find('.btn-loading');
        const messageDiv = $('#newsletter-message');
        
        // Show loading state
        btnText.hide();
        btnLoading.show();
        submitBtn.prop('disabled', true);
        messageDiv.hide();
        
        // Get form data
        const formData = {
            email: form.find('input[name="email"]').val(),
            name: form.find('input[name="name"]').val(),
            _token: form.find('input[name="_token"]').val()
        };
        
        // Submit via AJAX
        $.ajax({
            url: '/newsletter/subscribe',
            method: 'POST',
            data: formData,
            success: function(response) {
                messageDiv.removeClass('alert-danger').addClass('alert-success');
                messageDiv.text(response.message).fadeIn();
                form[0].reset(); // Clear form
            },
            error: function(xhr) {
                let message = 'An error occurred. Please try again.';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                messageDiv.removeClass('alert-success').addClass('alert-danger');
                messageDiv.text(message).fadeIn();
            },
            complete: function() {
                // Reset button state
                btnText.show();
                btnLoading.hide();
                submitBtn.prop('disabled', false);
                
                // Hide message after 5 seconds
                setTimeout(function() {
                    messageDiv.fadeOut();
                }, 5000);
            }
        });
    });
});

// Advanced Search Enhancement
$(document).ready(function() {
    let searchTimer;
    const searchInput = $('#search-query');
    const searchResults = $('<div id="search-suggestions" class="search-suggestions"></div>');
    
    // Add search suggestions container
    searchInput.after(searchResults);
    
    searchInput.on('input', function() {
        clearTimeout(searchTimer);
        const query = $(this).val().trim();
        
        if (query.length >= 2) {
            searchTimer = setTimeout(function() {
                performSearch(query);
            }, 300);
        } else {
            searchResults.hide();
        }
    });
    
    function performSearch(query) {
        $.ajax({
            url: '/search/suggestions',
            method: 'GET',
            data: { q: query },
            success: function(response) {
                displaySearchSuggestions(response.posts);
            },
            error: function() {
                searchResults.hide();
            }
        });
    }
    
    function displaySearchSuggestions(posts) {
        if (posts.length === 0) {
            searchResults.hide();
            return;
        }
        
        let html = '<ul class="list-unstyled">';
        posts.forEach(function(post) {
            html += `<li><a href="${post.url}" class="d-block p-2">
                <strong>${post.title}</strong>
                <small class="d-block text-muted">${post.excerpt}</small>
            </a></li>`;
        });
        html += '</ul>';
        
        searchResults.html(html).show();
    }
    
    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#search-query, #search-suggestions').length) {
            searchResults.hide();
        }
    });
});