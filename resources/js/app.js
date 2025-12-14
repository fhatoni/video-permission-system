import './bootstrap';
import Alpine from 'alpinejs';

// Initialize Alpine.js immediately
window.Alpine = Alpine;
Alpine.start();

// Critical performance optimizations
document.addEventListener('DOMContentLoaded', function() {
    // Only run essential features immediately
    initCriticalFeatures();
    
    // Defer non-critical features
    setTimeout(initNonCriticalFeatures, 100);
});

function initCriticalFeatures() {
    // Auto-hide notifications (critical for UX)
    const notifications = document.querySelectorAll('.notification-slide-in');
    if (notifications.length > 0) {
        notifications.forEach(notification => {
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        });
    }

    // Ensure logout works properly
    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function(e) {
            // Don't prevent default, let it submit normally
            console.log('Logout form submitted');
        });
    }

    // Form loading states (critical for login, but exclude logout)
    document.addEventListener('submit', function(e) {
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Skip logout forms completely
        if (submitBtn && submitBtn.textContent && submitBtn.textContent.trim().toLowerCase().includes('logout')) {
            return; // Let logout work normally
        }
        
        if (form.tagName === 'FORM') {
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>Processing...</span>';
                
                // Fallback re-enable
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }, 8000);
            }
        }
    });
}

function initNonCriticalFeatures() {
    // Smooth scrolling (non-critical)
    document.addEventListener('click', function(e) {
        const anchor = e.target.closest('a[href^="#"]');
        if (anchor) {
            e.preventDefault();
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });

    // Lazy loading (non-critical)
    if ('IntersectionObserver' in window) {
        const images = document.querySelectorAll('img[loading="lazy"]');
        if (images.length > 0) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        observer.unobserve(img);
                    }
                });
            });
            images.forEach(img => imageObserver.observe(img));
        }
    }

    // Keyboard shortcuts (non-critical)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Close dropdowns
            const openDropdowns = document.querySelectorAll('[x-data]');
            openDropdowns.forEach(dropdown => {
                if (Alpine.$data(dropdown) && Alpine.$data(dropdown).open) {
                    Alpine.$data(dropdown).open = false;
                }
            });
        }
    });

    // Service Worker (non-critical)
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            // Silently fail if SW registration fails
        });
    }
}
