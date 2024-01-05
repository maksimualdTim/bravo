$(document).ready(function() {
	$('.tel').inputmask("+\\9\\98-99-999-99-99");
	
	$('.offers-card-order-btn').click((e) => {
		$('#popup2').find('input#id').val($(e.currentTarget).data('id'))
		$('#popup2').find('.pop-up_content__subtitle').text($(e.currentTarget).data('category') + ", " + $(e.currentTarget).data('name'))
	})
	
	$('#popup2 > form').submit(function(e){
	    e.preventDefault()
	    $('#popup2').fadeOut()
	    initPopup("", "#popup_success")	    
	    $('#popup_success').fadeIn()
	    
	    const formData = $(".comment-form").serializeArray();
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'post',
            data: {
                action: 'lead_from_pilon',
                security: ajax_object.ajax_nonce_pilon,
                id: formData[0].value,
                name: formData[1].value,
                phone: formData[2].value,
                comment: formData[3].value,
                request_url: window.location.href
            },
            success: function(response) {
                console.log(response);
            }
        });
	})
	initPopup('.offers-card-order-btn', '#popup2')
})

function initPopup(buttonSelector, popupSelector, callback = function (e) {}) {
    const closeBtnSelector = '.pop-up__close';
    const overlaySelector = '#overlay';
    const overlay = document.querySelector(overlaySelector);

    $(buttonSelector).click(function (e) {
        e.preventDefault();
        overlay.style.display = 'block';
        const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = 'hidden';
        document.body.style.marginRight = scrollBarWidth + 'px';
        $(overlaySelector).fadeIn(300)
        $(popupSelector).fadeIn(300)
        callback(e)
    });

    function closePopup() {
        $(overlaySelector).fadeOut(300)
        $(popupSelector).fadeOut(300)
        document.body.style.overflow = 'auto';
        document.body.style.marginRight = '0';
    }
    $(overlaySelector).click(function (e) {
        if (e.target === overlay) {
            closePopup()
        }
    });

    $(closeBtnSelector).click(closePopup);
}
