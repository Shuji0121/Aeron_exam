/**
 * Twitter Clone - Button Handlers
 * Handles all interactive button functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all button handlers
    initializeLikeButtons();
    initializeFollowButtons();
    initializeCommentButtons();
    initializeRetweetButtons();
    initializeShareButtons();
    initializeDeleteButtons();
});

/**
 * Like/Heart Button Handler
 */
function initializeLikeButtons() {
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const tweetId = this.dataset.tweetId;
            if (!tweetId) return;
            
            const likeCount = this.querySelector('.like-count');
            const icon = this.querySelector('svg');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }

            fetch(`/tweets/${tweetId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Update like count
                    if (likeCount) {
                        likeCount.textContent = data.like_count;
                    }
                    
                    // Update visual state
                    if (data.is_liked) {
                        icon.classList.add('fill-red-500');
                        this.classList.add('text-red-500');
                    } else {
                        icon.classList.remove('fill-red-500');
                        this.classList.remove('text-red-500');
                    }
                }
            })
            .catch(error => {
                console.error('Error liking tweet:', error);
                alert('Error liking tweet. Please try again.');
            });
        });
    });
}

/**
 * Follow Button Handler
 */
function initializeFollowButtons() {
    const followButtons = document.querySelectorAll('.follow-btn, .follow-btn-explore');
    
    followButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const userId = this.dataset.userId;
            if (!userId) return;
            
            const originalText = this.textContent.trim();
            const isFollowing = originalText === 'Following';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }
            
            // Disable button during request
            this.disabled = true;
            this.innerHTML = '<span class="inline-block">Loading...</span>';
            
            // Make API call
            const method = isFollowing ? 'DELETE' : 'POST';
            const endpoint = `/users/${userId}/follow`;
            
            fetch(endpoint, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Update button state
                    if (data.is_following) {
                        this.textContent = 'Following';
                        this.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                        this.classList.add('bg-gray-300', 'hover:bg-gray-400');
                    } else {
                        this.textContent = 'Follow';
                        this.classList.remove('bg-gray-300', 'hover:bg-gray-400');
                        this.classList.add('bg-blue-500', 'hover:bg-blue-600');
                    }
                }
                this.disabled = false;
            })
            .catch(error => {
                console.error('Error toggling follow:', error);
                alert('Error following user. Please try again.');
                this.textContent = originalText;
                this.disabled = false;
            });
        });
    });
}

/**
 * Comment/Reply Button Handler
 */
function initializeCommentButtons() {
    const commentButtons = document.querySelectorAll('button[title="Reply"]');
    
    commentButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Get tweet text for reply
            const tweetContent = this.closest('.flex-1') || this.closest('div');
            const tweetText = tweetContent?.querySelector('p')?.textContent || 'Tweet';
            
            console.log('Reply to:', tweetText.substring(0, 50));
            // Placeholder - implement reply modal in future
            alert('Reply feature coming soon!');
        });
    });
}

/**
 * Retweet Button Handler
 */
function initializeRetweetButtons() {
    const retweetButtons = document.querySelectorAll('button[title="Retweet"]');
    
    retweetButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const tweetContent = this.closest('.flex-1') || this.closest('div');
            const tweetText = tweetContent?.querySelector('p')?.textContent || 'Tweet';
            
            console.log('Retweet:', tweetText.substring(0, 50));
            // Placeholder - implement retweet in future
            alert('Retweet feature coming soon!');
        });
    });
}

/**
 * Share Button Handler
 */
function initializeShareButtons() {
    const shareButtons = document.querySelectorAll('button[title="Share"]');
    
    shareButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const tweetContent = this.closest('.flex-1') || this.closest('div');
            const tweetText = tweetContent?.querySelector('p')?.textContent || 'Check out this tweet!';
            
            // Use Web Share API if available
            if (navigator.share) {
                navigator.share({
                    title: 'Twitter Clone',
                    text: tweetText.substring(0, 100),
                    url: window.location.href
                }).catch(err => {
                    if (err.name !== 'AbortError') {
                        console.error('Error sharing:', err);
                    }
                });
            } else {
                // Fallback for browsers without Web Share API
                const shareText = tweetText.substring(0, 50) + '...';
                const copyText = `${shareText}\n${window.location.href}`;
                
                navigator.clipboard.writeText(copyText).then(() => {
                    alert('Copied to clipboard!');
                }).catch(err => {
                    alert('Share: ' + shareText);
                });
            }
        });
    });
}

/**
 * Delete Button Handler
 */
function initializeDeleteButtons() {
    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const confirmed = confirm('Are you sure you want to delete this tweet? This action cannot be undone.');
            if (!confirmed) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
}

/**
 * Initialize character counter for textareas
 */
function initializeCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength="280"]');
    
    textareas.forEach(textarea => {
        const updateCounter = () => {
            const length = textarea.value.length;
            const parent = textarea.closest('form') || textarea.parentElement;
            const counter = parent?.querySelector('.text-xs.md\\:text-sm.text-gray-600') || 
                          parent?.querySelector('[class*="text-gray-600"]');
            
            if (counter) {
                counter.textContent = `${length}/280`;
                
                // Update styling
                counter.classList.remove('text-red-500', 'text-yellow-500');
                if (length > 280) {
                    counter.classList.add('text-red-500');
                } else if (length > 240) {
                    counter.classList.add('text-yellow-500');
                }
            }
        };
        
        textarea.addEventListener('input', updateCounter);
        textarea.addEventListener('keyup', updateCounter);
        updateCounter();
    });
}

// Initialize character counter on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeCharacterCounter);
} else {
    initializeCharacterCounter();
}
