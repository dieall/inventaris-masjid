// Initialize Theme
(function() {
    'use strict';
    
    // Set initial theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.setAttribute('data-theme', savedTheme);
    
    // Update toggle state
    const toggleDark = document.getElementById('toggle-dark');
    if (toggleDark) {
        toggleDark.checked = savedTheme === 'dark';
    }
})();