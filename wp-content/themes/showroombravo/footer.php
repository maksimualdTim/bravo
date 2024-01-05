<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Showroom
 */

$address = get_theme_mod('address');
$email = get_theme_mod('email_address');
$phone_number = get_theme_mod('phone_number');

$contact_left = get_post(113);
$contact_right = get_post(115);
?>
<!-- Edem's Popup -->
<div id="overlay" style="display: none;"></div>
<!--Success popup application-->
<div class="pop-up" id="popup_success">
    <form method="post">
        <div class="pop-up__close">
            <svg xmlns="http://www.w3.org/2000/svg" width="41" height="41" viewBox="0 0 41 41" fill="none">
                <g clip-path="url(#clip0_290_4019)">
                    <path d="M30.5603 28.8626L22.0713 20.3736L30.5603 11.8846C30.7855 11.6595 30.912 11.3541 30.912 11.0357C30.912 10.7173 30.7855 10.412 30.5603 10.1868C30.3352 9.96167 30.0298 9.83519 29.7114 9.83519C29.393 9.83519 29.0877 9.96167 28.8625 10.1868L20.3735 18.6758L11.8845 10.1868C11.6594 9.96167 11.354 9.83519 11.0356 9.83519C10.7172 9.83519 10.4119 9.96167 10.1867 10.1868C9.96158 10.412 9.83509 10.7173 9.83509 11.0357C9.83509 11.3541 9.96158 11.6595 10.1867 11.8846L18.6757 20.3736L10.1867 28.8626C9.96158 29.0878 9.83509 29.3931 9.83509 29.7115C9.83509 30.0299 9.96158 30.3353 10.1867 30.5604C10.4119 30.7856 10.7172 30.9121 11.0356 30.9121C11.354 30.9121 11.6594 30.7856 11.8845 30.5604L20.3735 22.0714L28.8625 30.5604C29.0877 30.7856 29.393 30.9121 29.7114 30.9121C30.0298 30.9121 30.3352 30.7856 30.5603 30.5604C30.7855 30.3353 30.912 30.0299 30.912 29.7115C30.912 29.3931 30.7855 29.0878 30.5603 28.8626Z"
                          fill="#DD4D4D"/>
                </g>
                <defs>
                    <clipPath id="clip0_290_4019">
                        <rect width="28.8127" height="28.8127" fill="white"
                              transform="translate(20.3735) rotate(45)"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <div class="pop-up__content">
            <div>
                <p class="pop-up_content__title"><?=pll__('Ваша заявка успешно отправлена')?></p>
            </div>
            <img src="<?=get_template_directory_uri()?>/assets/img/бульп.png" alt="success">
            <p class="pop-up_content__subtitle pop-up_content__subhead"><?=pll__('Скоро мы с вами свяжемся!')?></p>
        </div>
    </form>
</div>
<div class="pop-up" id="popup2">
    <form method="post" class="comment-form">
        <div class="pop-up__close">
            <svg xmlns="http://www.w3.org/2000/svg" width="41" height="41" viewBox="0 0 41 41" fill="none">
                <g clip-path="url(#clip0_290_4019)">
                    <path d="M30.5603 28.8626L22.0713 20.3736L30.5603 11.8846C30.7855 11.6595 30.912 11.3541 30.912 11.0357C30.912 10.7173 30.7855 10.412 30.5603 10.1868C30.3352 9.96167 30.0298 9.83519 29.7114 9.83519C29.393 9.83519 29.0877 9.96167 28.8625 10.1868L20.3735 18.6758L11.8845 10.1868C11.6594 9.96167 11.354 9.83519 11.0356 9.83519C10.7172 9.83519 10.4119 9.96167 10.1867 10.1868C9.96158 10.412 9.83509 10.7173 9.83509 11.0357C9.83509 11.3541 9.96158 11.6595 10.1867 11.8846L18.6757 20.3736L10.1867 28.8626C9.96158 29.0878 9.83509 29.3931 9.83509 29.7115C9.83509 30.0299 9.96158 30.3353 10.1867 30.5604C10.4119 30.7856 10.7172 30.9121 11.0356 30.9121C11.354 30.9121 11.6594 30.7856 11.8845 30.5604L20.3735 22.0714L28.8625 30.5604C29.0877 30.7856 29.393 30.9121 29.7114 30.9121C30.0298 30.9121 30.3352 30.7856 30.5603 30.5604C30.7855 30.3353 30.912 30.0299 30.912 29.7115C30.912 29.3931 30.7855 29.0878 30.5603 28.8626Z"
                          fill="#DD4D4D"/>
                </g>
                <defs>
                    <clipPath id="clip0_290_4019">
                        <rect width="28.8127" height="28.8127" fill="white"
                              transform="translate(20.3735) rotate(45)"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <div class="pop-up__content" style="display: block !important;">
            <p class="pop-up_content__title"><?=pll__('Оставить заявку на заказ')?></p>
            <p class="pop-up_content__subtitle"></p>
            <input type="hidden" name="id" id="id"/>
            <input placeholder="<?=pll__('Ваше имя')?>" type="text" id="comment_name" name="name" required><br><br>
            <input placeholder="<?=pll__('Номер телефона')?>" type="text" id="comment_email" name="phone" required class="tel"><br><br>
            <style>
                #comment_standart {
                    background: url("data:image/svg+xml,<svg height='10px' width='10px' viewBox='0 0 16 16' fill='%23000000' xmlns='http://www.w3.org/2000/svg'><path d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/></svg>") no-repeat;
                    background-position: calc(100% - 1rem) center !important;
                    -moz-appearance:none !important;
                    -webkit-appearance: none !important;
                    appearance: none !important;
                    padding-right: 2rem !important;
                }
            </style>
            <textarea class="pop-up__comment" placeholder="<?=pll__('Отзыв')?>" id="comment" name="comment"
                      required></textarea>

            <button type="submit" class="form__btn submit_review"><?=pll__('Отправить заявку')?></button>
        </div>
    </form>
</div>
<!--Contacts section-->
<a id="contacts" name="contacts"></a>
<section class="contacts-section">
    <div class="container">
        <div class="contacts-section-title-container">
            <h5 class="contacts-section-title">Наши <span>контакты</span></h5>
        </div>
        <div class="row contacts-section-info-container">
            <div class="col-md-6 contacts-section-info-l">
                <div class="contacts-section-paragraph">
                    <?=$contact_left->post_content?>
                </div>
                <div class="contacts-section-paragraph-mobile">
                    <?=$contact_left->post_content?>
                </div>
                <div class="contacts-section-phone-number d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31" height="31" viewBox="0 0 31 31" fill="none">
                        <g clip-path="url(#clip0_358_40)">
                            <path d="M20.0833 1.29167V0C27.2056 0 33 5.79442 33 12.9167H31.7083C31.7083 6.50742 26.4926 1.29167 20.0833 1.29167ZM26.5417 12.9167H27.8333C27.8333 8.64254 24.3575 5.16667 20.0833 5.16667V6.45833C23.6445 6.45833 26.5417 9.35554 26.5417 12.9167ZM24.639 17.8728L31.9744 25.2082L28.2557 28.9269C26.9214 30.2638 25.1144 31 23.1652 31C13.8691 31 2 19.1322 2 9.83346C2 7.88433 2.73625 6.07729 4.07312 4.743L7.79183 1.02429L15.1272 8.35967L10.7704 12.7165C12.7157 17.3135 15.8325 20.4329 20.2771 22.2348L24.639 17.8728ZM30.148 25.2082L24.639 19.6992L20.5961 23.7434L20.2048 23.5936C15.1414 21.6613 11.5092 18.0317 9.41029 12.8056L9.25142 12.409L13.3008 8.35967L7.79183 2.85071L4.98633 5.65621C3.89358 6.74638 3.29167 8.2305 3.29167 9.83346C3.29167 18.3778 14.6222 29.7083 23.1665 29.7083C24.7695 29.7083 26.2523 29.1064 27.3425 28.0137L30.148 25.2082Z" fill="#E16551"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_358_40">
                                <rect width="31" height="31" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <p><a class="phone-number" href="tel:<?=str_replace(['-', ' ', '(', ')'], '', $phone_number)?>"><?=$phone_number?></a></p>
                </div>
                <div class="contacts-section-mail d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31" height="31" viewBox="0 0 31 31" fill="none">
                        <g clip-path="url(#clip0_358_42)">
                            <path d="M27.7708 2.58337H7.10417C5.32167 2.58337 3.875 4.03004 3.875 5.81254V25.8334H31V5.81254C31 4.03004 29.5533 2.58337 27.7708 2.58337ZM7.10417 3.87504H27.7708C28.6621 3.87504 29.4242 4.48212 29.6437 5.32171L20.7829 14.1825C19.0779 15.8875 16.0942 15.8875 14.3892 14.1825L5.30875 5.08921C5.59292 4.37879 6.29042 3.87504 7.10417 3.87504ZM5.16667 24.5417V6.78129L13.485 15.0867C14.5829 16.1846 16.0425 16.7917 17.5925 16.7917C19.1425 16.7917 20.6021 16.1846 21.7 15.0867L29.7083 7.07837V24.5417H5.16667ZM1.29167 28.4167H24.5417V29.7084H0V9.68754C0 8.62837 0.50375 7.69837 1.29167 7.10421V28.4167Z" fill="#E16551"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_358_42">
                                <rect width="31" height="31" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <p><a class="email-address" href="mailto:<?=$email?>"><?php echo $email;?></a></p>
                </div>
                <p class="contacts-section-address">
                   <?php echo $address;?>
                </p>
                <div class="contacts-section-social-links d-flex">
					<a href="https://t.me/bravo_mebel_bot">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                            <g clip-path="url(#clip0_158_239)">
                                <path d="M4.84398 11.471L7.34783 17.7301L10.6075 14.4705L16.1964 18.9126L20.1316 1.21887L0 9.60437L4.84398 11.471ZM14.379 6.29539L8.21701 11.9158L7.44951 14.8084L6.0317 11.2632L14.379 6.29539Z" fill="#B0B0B0"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_158_239">
                                    <rect width="20.1316" height="20.1316" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
					</a>
					<a href="https://www.instagram.com/bravogroup_uz/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                            <g clip-path="url(#clip0_158_241)">
                                <path d="M20.4103 5.91874C20.3631 4.84907 20.1901 4.11368 19.9423 3.47646C19.6867 2.80006 19.2934 2.19449 18.7782 1.69107C18.2748 1.17982 17.6652 0.782549 16.9966 0.530917C16.3557 0.283125 15.6242 0.110147 14.5545 0.0629849C13.4768 0.0118289 13.1347 0 10.4015 0C7.66826 0 7.32614 0.0118289 6.25248 0.0589908C5.18281 0.106153 4.44742 0.279284 3.81035 0.526923C3.1338 0.782549 2.52823 1.17582 2.02481 1.69107C1.51356 2.19449 1.11644 2.80406 0.864657 3.47262C0.616865 4.11368 0.443887 4.84508 0.396725 5.91474C0.345569 6.9924 0.33374 7.33452 0.33374 10.0678C0.33374 12.801 0.345569 13.1431 0.392731 14.2168C0.439893 15.2864 0.613025 16.0218 0.860816 16.6591C1.11644 17.3354 1.51356 17.941 2.02481 18.4444C2.52823 18.9557 3.1378 19.353 3.80636 19.6046C4.44742 19.8524 5.17882 20.0254 6.24864 20.0725C7.32215 20.1198 7.66442 20.1315 10.3977 20.1315C13.1309 20.1315 13.473 20.1198 14.5467 20.0725C15.6163 20.0254 16.3517 19.8524 16.9888 19.6046C18.3417 19.0815 19.4114 18.0118 19.9345 16.6591C20.1821 16.018 20.3553 15.2864 20.4024 14.2168C20.4496 13.1431 20.4614 12.801 20.4614 10.0678C20.4614 7.33452 20.4574 6.9924 20.4103 5.91874ZM18.5974 14.1381C18.554 15.1213 18.3889 15.6522 18.2513 16.0062C17.913 16.8832 17.2169 17.5792 16.3399 17.9175C15.986 18.0552 15.4512 18.2203 14.4719 18.2635C13.41 18.3108 13.0916 18.3225 10.4055 18.3225C7.71941 18.3225 7.39696 18.3108 6.33897 18.2635C5.35579 18.2203 4.82487 18.0552 4.47093 17.9175C4.03449 17.7562 3.63722 17.5006 3.31477 17.1663C2.98049 16.8399 2.72486 16.4466 2.56356 16.0102C2.42592 15.6562 2.26077 15.1213 2.2176 14.1421C2.17029 13.0803 2.15861 12.7617 2.15861 10.0756C2.15861 7.38951 2.17029 7.06706 2.2176 6.00922C2.26077 5.02604 2.42592 4.49513 2.56356 4.14118C2.72486 3.70459 2.98049 3.30748 3.31876 2.98487C3.64506 2.65059 4.03833 2.39496 4.47492 2.23381C4.82887 2.09617 5.36378 1.93103 6.34296 1.8877C7.4048 1.84054 7.72341 1.82871 10.4093 1.82871C13.0994 1.82871 13.4179 1.84054 14.4759 1.8877C15.459 1.93103 15.9899 2.09617 16.3439 2.23381C16.7803 2.39496 17.1776 2.65059 17.5 2.98487C17.8343 3.31132 18.09 3.70459 18.2513 4.14118C18.3889 4.49513 18.554 5.02988 18.5974 6.00922C18.6445 7.07106 18.6564 7.38951 18.6564 10.0756C18.6564 12.7617 18.6445 13.0763 18.5974 14.1381Z" fill="#B0B0B0"/>
                                <path d="M10.4015 4.89624C7.54644 4.89624 5.22998 7.21255 5.22998 10.0678C5.22998 12.923 7.54644 15.2393 10.4015 15.2393C13.2567 15.2393 15.573 12.923 15.573 10.0678C15.573 7.21255 13.2567 4.89624 10.4015 4.89624ZM10.4015 13.4224C8.54929 13.4224 7.04686 11.9201 7.04686 10.0678C7.04686 8.21539 8.54929 6.71312 10.4015 6.71312C12.2539 6.71312 13.7561 8.21539 13.7561 10.0678C13.7561 11.9201 12.2539 13.4224 10.4015 13.4224Z" fill="#B0B0B0"/>
                                <path d="M16.9848 4.69181C16.9848 5.35853 16.4443 5.89912 15.7774 5.89912C15.1107 5.89912 14.5701 5.35853 14.5701 4.69181C14.5701 4.02494 15.1107 3.4845 15.7774 3.4845C16.4443 3.4845 16.9848 4.02494 16.9848 4.69181Z" fill="#B0B0B0"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_158_241">
                                    <rect width="20.1316" height="20.1316" fill="white" transform="translate(0.29834)"/>
                                </clipPath>
                            </defs>
                        </svg>
					</a>
					<a href="https://www.facebook.com/bravo.uz/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                            <g clip-path="url(#clip0_158_245)">
                                <path d="M14.2869 3.34268H16.1247V0.14176C15.8077 0.0981414 14.7172 0 13.4472 0C10.7974 0 8.98222 1.66673 8.98222 4.73008V7.54934H6.05811V11.1277H8.98222V20.1316H12.5673V11.1286H15.3732L15.8186 7.55018H12.5665V5.0849C12.5673 4.05064 12.8458 3.34268 14.2869 3.34268Z" fill="#B0B0B0"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_158_245">
                                    <rect width="20.1316" height="20.1316" fill="white" transform="translate(0.868408)"/>
                                </clipPath>
                            </defs>
                        </svg>
					</a>
                </div>
                <div class="contacts-section-telegram-link-btn">
                            <?php
                            $telegram_link = get_theme_mod('telegram_link');

                            if ($telegram_link) {
                                echo '<a href="' . esc_url($telegram_link) . '">' . 'Получить локацию в телеграм' . '                        
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                        <g clip-path="url(#clip0_358_38)">
                                            <path d="M9.45734 14.7613L9.31334 14.724L20.1333 11.8667L17.3147 22.6667L15.0227 16.972L9.45734 14.7613ZM32 16C32 19.1645 31.0616 22.2579 29.3035 24.8891C27.5454 27.5203 25.0466 29.5711 22.1229 30.7821C19.1993 31.9931 15.9823 32.3099 12.8786 31.6926C9.77487 31.0752 6.92394 29.5514 4.6863 27.3137C2.44866 25.0761 0.924806 22.2251 0.307443 19.1214C-0.309921 16.0177 0.00693258 12.8007 1.21793 9.87707C2.42894 6.95345 4.4797 4.45459 7.11088 2.69649C9.74207 0.938384 12.8355 0 16 0C20.2421 0.00458811 24.3091 1.69177 27.3087 4.69136C30.3082 7.69095 31.9954 11.7579 32 16ZM23.8667 8.13333L8.61467 12.1507C8.05396 12.3034 7.55924 12.6368 7.20709 13.0991C6.85494 13.5614 6.665 14.1269 6.66667 14.708C6.65318 15.2687 6.82183 15.8187 7.14732 16.2754C7.47282 16.7322 7.93761 17.0711 8.47201 17.2413L12.9773 19.0307L14.776 23.484C14.9457 24.0233 15.2839 24.4939 15.7408 24.8267C16.1977 25.1596 16.7494 25.3372 17.3147 25.3333H17.3333C17.918 25.3333 18.4862 25.14 18.9497 24.7836C19.4131 24.4272 19.7458 23.9277 19.896 23.3627L23.8667 8.13333Z" fill="#E16551"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_358_38">
                                                <rect width="32" height="32" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </a>';
                            }
                            ?>
                </div>
                <div class="contacts-section-telegram-link-btn-mobile">
                    <?php
                    $telegram_link = get_theme_mod('telegram_link');

                    if ($telegram_link) {
                        echo '<a href="' . esc_url($telegram_link) . '">' . 'Получить локацию в телеграм' . '                        
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                        <g clip-path="url(#clip0_358_38)">
                                            <path d="M9.45734 14.7613L9.31334 14.724L20.1333 11.8667L17.3147 22.6667L15.0227 16.972L9.45734 14.7613ZM32 16C32 19.1645 31.0616 22.2579 29.3035 24.8891C27.5454 27.5203 25.0466 29.5711 22.1229 30.7821C19.1993 31.9931 15.9823 32.3099 12.8786 31.6926C9.77487 31.0752 6.92394 29.5514 4.6863 27.3137C2.44866 25.0761 0.924806 22.2251 0.307443 19.1214C-0.309921 16.0177 0.00693258 12.8007 1.21793 9.87707C2.42894 6.95345 4.4797 4.45459 7.11088 2.69649C9.74207 0.938384 12.8355 0 16 0C20.2421 0.00458811 24.3091 1.69177 27.3087 4.69136C30.3082 7.69095 31.9954 11.7579 32 16ZM23.8667 8.13333L8.61467 12.1507C8.05396 12.3034 7.55924 12.6368 7.20709 13.0991C6.85494 13.5614 6.665 14.1269 6.66667 14.708C6.65318 15.2687 6.82183 15.8187 7.14732 16.2754C7.47282 16.7322 7.93761 17.0711 8.47201 17.2413L12.9773 19.0307L14.776 23.484C14.9457 24.0233 15.2839 24.4939 15.7408 24.8267C16.1977 25.1596 16.7494 25.3372 17.3147 25.3333H17.3333C17.918 25.3333 18.4862 25.14 18.9497 24.7836C19.4131 24.4272 19.7458 23.9277 19.896 23.3627L23.8667 8.13333Z" fill="#E16551"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_358_38">
                                                <rect width="32" height="32" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </a>';
                    }
                    ?>
                </div>
                <p class="contacts-section-rights">
                    © 2023 «OOO Bravo» Все права защищены
                </p>
                <p class="contacts-section-developed-by">
                    <?php if(pll_current_language() === 'ru'):?>
                        <a href="https://icorp.uz/web">⚡ Разработано iCORP</a>
                    <?php elseif (pll_current_language() === 'uz'):?>
                        <a href="https://icorp.uz/web">⚡ iCORP tomonidan ishlab chiqilgan</a>
                    <?php elseif (pll_current_language() === 'en'):?>
                    	<a href="https://icorp.uz/web">⚡ Developed by iCORP</a>
                    <?php endif;?>
                </p>
            </div>
            <div class="col-md-6 contacts-section-info-r">
                <div class="contacts-section-paragraph">
                    <?=$contact_right->post_content?>
                </div>
                <p class="contacts-section-form-title">Форма обратной связи</p>
                <form class="form-horizontal" action="/action_page.php">
                    <div class="form-group">
                        <div class="">
                            <input required type="text" class="form-control contacts-section-form-name" id="name" placeholder="Ваше имя" name="name">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="">
                            <input required type="text" class="form-control contacts-section-form-phone tel" id="phone" placeholder="Номер телефона" name="phone">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="">
                            <textarea name="comment" class="form-control contacts-section-form-comment" id="comment" placeholder="Комментарий (не обязательно)" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-2 ">
                            <button type="submit" class=" contacts-section-form-button">Отправить заявку</button>
                        </div>
                    </div>
                </form>
                <div class="contacts-section-personal-information d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <g clip-path="url(#clip0_358_66)">
                            <path d="M7.04167 3.79167C7.04167 4.09067 6.799 4.33333 6.5 4.33333C6.201 4.33333 5.95833 4.09067 5.95833 3.79167C5.95833 3.49267 6.201 3.25 6.5 3.25C6.799 3.25 7.04167 3.49267 7.04167 3.79167ZM13 6.5C13 2.91579 10.0842 0 6.5 0C2.91579 0 0 2.91579 0 6.5C0 10.0842 2.91579 13 6.5 13H13V6.5ZM12.4583 6.5V12.4583H6.5C3.21479 12.4583 0.541667 9.78521 0.541667 6.5C0.541667 3.21479 3.21479 0.541667 6.5 0.541667C9.78521 0.541667 12.4583 3.21479 12.4583 6.5ZM7.04167 6.22917C7.04167 5.78121 6.67713 5.41667 6.22917 5.41667H4.875V5.95833H6.22917C6.37813 5.95833 6.5 6.08021 6.5 6.22917V10.2917H7.04167V6.22917Z" fill="#E16551"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_358_66">
                                <rect width="13" height="13" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <p>Отправляя данную форму вы соглашаетесь на обработку персональных данных.</p>
                </div>
                <p class="contacts-section-rights">
                    © 2023 «OOO Bravo» Все права защищены
                </p>
                <p class="contacts-section-developed-by">
                    <?php if(pll_current_language() === 'ru'):?>
                        <a href="https://icorp.uz/web">⚡ Разработано iCORP</a>
                    <?php elseif (pll_current_language() === 'uz'):?>
                        <a href="https://icorp.uz/web">⚡ iCORP tomonidan ishlab chiqilgan</a>
                    <?php elseif (pll_current_language() === 'en'):?>
                    	<a href="https://icorp.uz/web">⚡ Developed by iCORP</a>
                    <?php endif;?>
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Footer -->
<footer class="text-muted">
    <div class="container">
        <div class="row footer-row">
            <div class="col-md-3  col-xl-3  mb-4 footer-nav-container">
                <h6 class="footer-header">
                    Страницы
                </h6>


                <?php wp_nav_menu(array(
                    'theme_location' => 'footer-pages',
                    'container' => null,
                    'menu_class' => 'footer-nav-container-ul',
                    'menu_id' => null
                ));
                ?>


            </div>

            <div class="col-md-5 col-lg-5 col-xl-6  mb-4 footer-catalog-container">
                <h6 class="  footer-header">
                    Каталог
                </h6>
                <div class="footer-catalog">
                    <?php 
                    wp_nav_menu(array(
                        'theme_location' => 'footer-catalog',
                        'container' => null,
                        'menu_class' => 'footer-nav-container-ul',
                        'menu_id' => null
                    ));
                    ?>
                </div>
            </div>


            <div class="col-md-4 col-lg-3 col-xl-3  mb-md-0 mb-4 footer-links-container">
                <div>
                    <h6 class=" footer-header">Контакты</h6>
                    <a class="phone-number" href="tel:<?=str_replace(['-', ' ', '(', ')'], '', $phone_number)?>"><?=$phone_number?></a>
                    <a class="email-address" href="mailto:<?=$email?>"><?php echo $email;?></a>
                    <div class="footer-icons-container  ">
						<a href="https://t.me/bravo_mebel_bot">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                <g clip-path="url(#clip0_158_239)">
                                    <path d="M4.84398 11.471L7.34783 17.7301L10.6075 14.4705L16.1964 18.9126L20.1316 1.21887L0 9.60437L4.84398 11.471ZM14.379 6.29539L8.21701 11.9158L7.44951 14.8084L6.0317 11.2632L14.379 6.29539Z" fill="#B0B0B0"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_158_239">
                                        <rect width="20.1316" height="20.1316" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
						</a>
						<a href="https://www.instagram.com/bravogroup_uz/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                <g clip-path="url(#clip0_158_241)">
                                    <path d="M20.4103 5.91874C20.3631 4.84907 20.1901 4.11368 19.9423 3.47646C19.6867 2.80006 19.2934 2.19449 18.7782 1.69107C18.2748 1.17982 17.6652 0.782549 16.9966 0.530917C16.3557 0.283125 15.6242 0.110147 14.5545 0.0629849C13.4768 0.0118289 13.1347 0 10.4015 0C7.66826 0 7.32614 0.0118289 6.25248 0.0589908C5.18281 0.106153 4.44742 0.279284 3.81035 0.526923C3.1338 0.782549 2.52823 1.17582 2.02481 1.69107C1.51356 2.19449 1.11644 2.80406 0.864657 3.47262C0.616865 4.11368 0.443887 4.84508 0.396725 5.91474C0.345569 6.9924 0.33374 7.33452 0.33374 10.0678C0.33374 12.801 0.345569 13.1431 0.392731 14.2168C0.439893 15.2864 0.613025 16.0218 0.860816 16.6591C1.11644 17.3354 1.51356 17.941 2.02481 18.4444C2.52823 18.9557 3.1378 19.353 3.80636 19.6046C4.44742 19.8524 5.17882 20.0254 6.24864 20.0725C7.32215 20.1198 7.66442 20.1315 10.3977 20.1315C13.1309 20.1315 13.473 20.1198 14.5467 20.0725C15.6163 20.0254 16.3517 19.8524 16.9888 19.6046C18.3417 19.0815 19.4114 18.0118 19.9345 16.6591C20.1821 16.018 20.3553 15.2864 20.4024 14.2168C20.4496 13.1431 20.4614 12.801 20.4614 10.0678C20.4614 7.33452 20.4574 6.9924 20.4103 5.91874ZM18.5974 14.1381C18.554 15.1213 18.3889 15.6522 18.2513 16.0062C17.913 16.8832 17.2169 17.5792 16.3399 17.9175C15.986 18.0552 15.4512 18.2203 14.4719 18.2635C13.41 18.3108 13.0916 18.3225 10.4055 18.3225C7.71941 18.3225 7.39696 18.3108 6.33897 18.2635C5.35579 18.2203 4.82487 18.0552 4.47093 17.9175C4.03449 17.7562 3.63722 17.5006 3.31477 17.1663C2.98049 16.8399 2.72486 16.4466 2.56356 16.0102C2.42592 15.6562 2.26077 15.1213 2.2176 14.1421C2.17029 13.0803 2.15861 12.7617 2.15861 10.0756C2.15861 7.38951 2.17029 7.06706 2.2176 6.00922C2.26077 5.02604 2.42592 4.49513 2.56356 4.14118C2.72486 3.70459 2.98049 3.30748 3.31876 2.98487C3.64506 2.65059 4.03833 2.39496 4.47492 2.23381C4.82887 2.09617 5.36378 1.93103 6.34296 1.8877C7.4048 1.84054 7.72341 1.82871 10.4093 1.82871C13.0994 1.82871 13.4179 1.84054 14.4759 1.8877C15.459 1.93103 15.9899 2.09617 16.3439 2.23381C16.7803 2.39496 17.1776 2.65059 17.5 2.98487C17.8343 3.31132 18.09 3.70459 18.2513 4.14118C18.3889 4.49513 18.554 5.02988 18.5974 6.00922C18.6445 7.07106 18.6564 7.38951 18.6564 10.0756C18.6564 12.7617 18.6445 13.0763 18.5974 14.1381Z" fill="#B0B0B0"/>
                                    <path d="M10.4015 4.89624C7.54644 4.89624 5.22998 7.21255 5.22998 10.0678C5.22998 12.923 7.54644 15.2393 10.4015 15.2393C13.2567 15.2393 15.573 12.923 15.573 10.0678C15.573 7.21255 13.2567 4.89624 10.4015 4.89624ZM10.4015 13.4224C8.54929 13.4224 7.04686 11.9201 7.04686 10.0678C7.04686 8.21539 8.54929 6.71312 10.4015 6.71312C12.2539 6.71312 13.7561 8.21539 13.7561 10.0678C13.7561 11.9201 12.2539 13.4224 10.4015 13.4224Z" fill="#B0B0B0"/>
                                    <path d="M16.9848 4.69181C16.9848 5.35853 16.4443 5.89912 15.7774 5.89912C15.1107 5.89912 14.5701 5.35853 14.5701 4.69181C14.5701 4.02494 15.1107 3.4845 15.7774 3.4845C16.4443 3.4845 16.9848 4.02494 16.9848 4.69181Z" fill="#B0B0B0"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_158_241">
                                        <rect width="20.1316" height="20.1316" fill="white" transform="translate(0.29834)"/>
                                    </clipPath>
                                </defs>
                            </svg>
						</a>
						<a href="https://www.facebook.com/bravo.uz/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                <g clip-path="url(#clip0_158_245)">
                                    <path d="M14.2869 3.34268H16.1247V0.14176C15.8077 0.0981414 14.7172 0 13.4472 0C10.7974 0 8.98222 1.66673 8.98222 4.73008V7.54934H6.05811V11.1277H8.98222V20.1316H12.5673V11.1286H15.3732L15.8186 7.55018H12.5665V5.0849C12.5673 4.05064 12.8458 3.34268 14.2869 3.34268Z" fill="#B0B0B0"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_158_245">
                                        <rect width="20.1316" height="20.1316" fill="white" transform="translate(0.868408)"/>
                                    </clipPath>
                                </defs>
                            </svg>
						</a>
                    </div>

                    <div class="footer-logo">
                        <?php the_custom_logo();?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</footer>
<script>
	$(document).ready(function() {
		$('.form-horizontal').submit(function(e) {
			e.preventDefault();
    	    initPopup("", "#popup_success")
    	    $('#overlay').fadeIn()
    	    $('#popup_success').fadeIn()
			const formData = $(".form-horizontal").serializeArray();
            $.ajax({
                url: ajax_object.ajax_url,
                type: 'post',
                data: {
                    action: 'lead_from_footer',
                    security: ajax_object.ajax_nonce_contact,
                    name: formData[0].value,
                    phone: formData[1].value,
                    comment: formData[2].value
                },
                success: function(response) {
                    console.log(response);
                }
            });
		})
	})
</script>
<!-- Footer -->


<?php wp_footer();?>

</body>
</html>