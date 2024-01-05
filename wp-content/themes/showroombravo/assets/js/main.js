$(document).ready(function() {
	$('.tel').inputmask("+\\9\\98-99-999-99-99");
	
	$("a[href^='#']").on("click", function () {
	    let href = $(this).attr("href");
	
	    $("html, body").animate({
	        scrollTop: $(href).offset().top
	    });
	
	    return false;
	});
})