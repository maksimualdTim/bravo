<?php
/*
 Template Name: Форма коммерческого предложения
 */
get_header();
?>
<!--Commercial offer title-->
<div class="container">
    <div class="row commercial-title-container">
        <div class="col-7">
            <h1 class="commercial-title">
                Запросить <span>коммерческое предложение</span>
            </h1>
        </div>
        <div class="col-5">
            <hr>
            <p class="commercial-paragraph">
                Заполните поля ниже и мы свяжемся с вами в самое ближайшее время!
            </p>
        </div>
    </div>
</div>

<!--Commercial offer form-->
<div class="container">

    <form class="commercial-form">
        <div class="row">
            <div class="col-6 commercial-form-title">
                <p>Контактная информация</p>
            </div>
        </div>
        <div class="row commercial-form-input">
            <div class="col-6">
                <div class="mb-3">
                    <input required type="text" class="form-control" id="exampleInputName" name="name" aria-describedby="emailHelp" placeholder="Ваше имя *">
                </div>
                <div class="mb-3">
                    <input required name="phone" type="text" class="form-control tel" id="exampleInputPhone" placeholder="Номер телефона *">
                </div>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="E-mail">
                </div>
                <div class="mb-3">
                    <input type="text" name="company" class="form-control" id="exampleInputOrg" placeholder="Организация">
                </div>
            </div>
        </div>
        <div class="row ">
            <div class="col-6 commercial-form-title">
                <p>Комментарий</p>
            </div>
        </div>
        <div class="row ">
                <div class="">
                    <textarea class="form-control " id="comment" name="comment" placeholder="Оставьте ваш комментарий..." rows="3"></textarea>
                </div>
        </div>

        <div class="submit-agreement-container">
            <button type="submit" class="">Отправить заявку</button>
            <div class="agreement">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
                    <g clip-path="url(#clip0_418_973)">
                        <path d="M7.04167 3.79167C7.04167 4.09067 6.799 4.33333 6.5 4.33333C6.201 4.33333 5.95833 4.09067 5.95833 3.79167C5.95833 3.49267 6.201 3.25 6.5 3.25C6.799 3.25 7.04167 3.49267 7.04167 3.79167ZM13 6.5C13 2.91579 10.0842 0 6.5 0C2.91579 0 0 2.91579 0 6.5C0 10.0842 2.91579 13 6.5 13H13V6.5ZM12.4583 6.5V12.4583H6.5C3.21479 12.4583 0.541667 9.78521 0.541667 6.5C0.541667 3.21479 3.21479 0.541667 6.5 0.541667C9.78521 0.541667 12.4583 3.21479 12.4583 6.5ZM7.04167 6.22917C7.04167 5.78121 6.67713 5.41667 6.22917 5.41667H4.875V5.95833H6.22917C6.37813 5.95833 6.5 6.08021 6.5 6.22917V10.2917H7.04167V6.22917Z" fill="#E16551"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_418_973">
                            <rect width="13" height="13" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
                <p>Отправляя данную форму, вы соглашаетесь на обработку персональных данных.</p>
            </div>
        </div>

    </form>
</div>
<script>
	$('.commercial-form').submit(function(e) {
		e.preventDefault()
		$('#overlay').fadeIn()
		initPopup("", "#popup_success")	    
	    $('#popup_success').fadeIn()
	    
	    const formData = $(".commercial-form").serializeArray();
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'post',
            data: {
                action: 'lead_from_commercial',
                security: ajax_object.ajax_nonce_commercial,
                name: formData[0].value,
                phone: formData[1].value,
                email: formData[2].value,
                company: formData[3].value,
                comment: formData[4].value,
                request_url: window.location.href
            },
            success: function(response) {
                console.log(response);
            }
        });
	})
</script>
<?php
get_footer();