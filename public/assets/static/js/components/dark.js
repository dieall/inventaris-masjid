// Dark Theme Component
(function() {
    'use strict';
    
    // Initialize theme on page load
    document.addEventListener('DOMContentLoaded', function() {
        const toggleDark = document.getElementById('toggle-dark');
        const body = document.body;
        
        // Check for saved theme preference
        const currentTheme = localStorage.getItem('theme') || 'light';
        body.setAttribute('data-theme', currentTheme);
        
        if (toggleDark) {
            toggleDark.checked = currentTheme === 'dark';
            
            toggleDark.addEventListener('change', function() {
                const theme = this.checked ? 'dark' : 'light';
                body.setAttribute('data-theme', theme);
                localStorage.setItem('theme', theme);
            });
        }
    });
})();