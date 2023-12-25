




var timeoutId;

document.getElementById('nav-item-catalog').addEventListener('mouseover', function() {
    clearTimeout(timeoutId);
    var leftSectionHeight = document.querySelector('.left-section').offsetHeight;
    var rightSectionHeight = document.querySelector('.right-section').offsetHeight;
    var maxHeight = Math.max(leftSectionHeight, rightSectionHeight);

    // Check if the maxHeight is greater than the static height
    var newHeight = maxHeight > 220 ? maxHeight : 220;

    var container = document.getElementById('nav-catalog-container');
    // container.style.paddingBottom = '77px'; // Add padding bottom
    container.style.height = newHeight + 150 + 'px';

});

document.getElementById('nav-item-catalog').addEventListener('mouseout', function() {
    var container = document.getElementById('nav-catalog-container');
    timeoutId = setTimeout(function() {
        container.style.height = '0'; // Set height to 0 for smooth transition
        // container.style.paddingBottom = '0'; // Remove padding bottom
    }, 1000);
});





//services drop down
$(document).ready(function() {
    $('.left-section li').hover(
        function() {
            var contentId = $(this).data('content');
            $('.content').removeClass('active');
            $('#' + contentId).addClass('active');
        }
    );
});