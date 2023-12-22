

jQuery(document).ready(function($) {
    // Add class to submenu items
    $('.mobile-nav-nested-parent .sub-menu').addClass('mobile-nav-nested-child');


    // // Add additional elements to submenu items
    // $('.your-menu .sub-menu').each(function() {
    //     $(this).wrap('<div class="custom-submenu-wrapper"></div>');
    // });

    // Wrap submenu items in a div
    $('.mobile-nav-nested-parent .sub-menu').wrap('<div  class="accordion-content" id="content2"></div>');

    $('.mobile-nav-nested-child li').not('.mobile-nav-nested-parent').addClass('your-custom-class');


});