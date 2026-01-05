$(document).ready(function () {
    const sidebar = $('.sidebar');
    const sidebarToggle = $('#sidebarToggle');
    const mobileToggle = $('#mobile-toggle');
    const content = $('.content');

    // Sidebar Toggle
    sidebarToggle.on('click', function () {
        sidebar.toggleClass('close');
        content.toggleClass('full-width');
    });

    mobileToggle.on('click', function () {
        sidebar.toggleClass('show');
    });

    // Theme Toggler
    const themeToggler = $('.theme-toggler');
    themeToggler.on('click', function () {
        $('body').toggleClass('dark');
        $(this).find('i').toggleClass('active');

        // Save preference via AJAX if possible
        const isDark = $('body').hasClass('dark');
        fetch('../assets/updateTheme.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'theme=' + (isDark ? 'dark' : 'light')
        });
    });

    // Close sidebar on mobile when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.sidebar').length && !$(e.target).closest('#mobile-toggle').length) {
            sidebar.removeClass('show');
        }
    });
});
