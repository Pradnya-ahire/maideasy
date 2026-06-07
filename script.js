// Example JavaScript for future enhancements

// Confirm logout
document.querySelectorAll('a[href*="?logout=1"]').forEach(link => {
    link.addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to logout?')) {
            e.preventDefault();
        }
    });
});
