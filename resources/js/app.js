import './bootstrap';

/**
 * Twitter Clone - Main JavaScript Application
 */

document.addEventListener('DOMContentLoaded', function() {
    // Character Counter for Tweets
    initCharacterCounter();
    
    // Like Button Handler
    initLikeButtons();
    
    // Delete Confirmation
    initDeleteConfirmation();
    
    // Form Validation
    initFormValidation();
});

/**
 * Initialize character counter for tweet textarea
 */
function initCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength="280"]');
    
    textareas.forEach(textarea => {
        const container = textarea.parentElement;
        
        // Create counter if it doesn't exist
        let counter = container.querySelector('.char-counter');
        if (!counter) {
            counter = document.createElement('span');
            counter.className = 'char-counter text-sm text-gray-600';
            counter.textContent = '0/280';
            textarea.parentElement.appendChild(counter);
        }
        
        // Update counter on input
        const updateCounter = () => {
            const count = textarea.value.length;
            counter.textContent = `${count}/280`;
            
            // Change color based on character count
            if (count > 280) {
                counter.classList.add('text-red-500');
                counter.classList.remove('text-yellow-500', 'text-gray-600');
            } else if (count > 240) {
                counter.classList.add('text-yellow-500');
                counter.classList.remove('text-red-500', 'text-gray-600');
            } else {
                counter.classList.remove('text-red-500', 'text-yellow-500');
                counter.classList.add('text-gray-600');
            }
            
            // Disable submit button if invalid
            const submitBtn = textarea.form?.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = count === 0 || count > 280;
            }
        };
        
        textarea.addEventListener('input', updateCounter);
        textarea.addEventListener('keyup', updateCounter);
        textarea.addEventListener('change', updateCounter);
        
        // Initial update
        updateCounter();
    });
}

/**
 * Initialize like buttons with AJAX
 */
function initLikeButtons() {
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const tweetId = this.dataset.tweetId;
            const likeCount = this.querySelector('.like-count');
            const icon = this.querySelector('svg');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            if (!csrfToken) {
                // If no CSRF token, redirect to login
                window.location.href = '/login';
                return;
            }
            
            // Show loading state
            btn.style.opacity = '0.6';
            btn.style.pointerEvents = 'none';
            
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
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    likeCount.textContent = data.like_count;
                    
                    // Update UI based on like status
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
                console.error('Error:', error);
                // Show error message
                showNotification('Error updating like. Please try again.', 'error');
            })
            .finally(() => {
                // Remove loading state
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
            });
        });
    });
}

/**
 * Initialize delete confirmation dialogs
 */
function initDeleteConfirmation() {
    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this tweet? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Initialize form validation
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Validate textarea with max-length
            const textarea = this.querySelector('textarea[maxlength="280"]');
            if (textarea) {
                const count = textarea.value.trim().length;
                if (count === 0 || count > 280) {
                    e.preventDefault();
                    showNotification('Tweet must be between 1 and 280 characters.', 'error');
                }
            }
            
            // Validate email fields
            const emailInputs = this.querySelectorAll('input[type="email"]');
            emailInputs.forEach(input => {
                if (!isValidEmail(input.value)) {
                    e.preventDefault();
                    showNotification('Please enter a valid email address.', 'error');
                }
            });
        });
    });
}

/**
 * Show notification/toast message
 */
function showNotification(message, type = 'info') {
    const notificationDiv = document.createElement('div');
    notificationDiv.className = `alert alert-${type} fixed top-4 right-4 z-50 max-w-md animate-slideDown`;
    notificationDiv.textContent = message;
    
    document.body.appendChild(notificationDiv);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        notificationDiv.remove();
    }, 5000);
}

/**
 * Validate email format
 */
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Toggle sidebar on mobile
 */
function toggleMobileSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

/**
 * Format date for display
 */
function formatDate(date) {
    const d = new Date(date);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
}

/**
 * API Helper - Make authenticated requests
 */
const api = {
    async get(url) {
        return fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });
    },
    
    async post(url, data = {}) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify(data)
        });
    },
    
    async put(url, data = {}) {
        return fetch(url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify(data)
        });
    },
    
    async delete(url) {
        return fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });
    }
};

/**
 * Export for use in other modules
 */
window.TwitterClone = {
    api,
    showNotification,
    formatDate,
    toggleMobileSidebar
};
