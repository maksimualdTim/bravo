




var timeoutId;

document.getElementById('nav-item-catalog').addEventListener('mouseover', function() {
    clearTimeout(timeoutId);
    document.getElementById('nav-catalog-container').style.height = '382px';
});

document.getElementById('nav-item-catalog').addEventListener('mouseout', function() {
    timeoutId = setTimeout(function() {
        document.getElementById('nav-catalog-container').style.height = '0px';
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