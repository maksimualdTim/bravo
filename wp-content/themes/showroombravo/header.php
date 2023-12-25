<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Showroom
 */

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
<!--    <link rel="stylesheet" href="css/bootstrap.css">-->
<!--    <link rel="stylesheet" href="css/style.css">-->
<!---->
<!---->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <?php wp_head(); ?>
</head>
<body>



<!--Search-->
<div class="search-container">
    <div class="container">
        <div class="search-form-container">
            <input type="text" class="search-form-input" placeholder="Мягкая мебель...">
            <button class="search-form-btn">Поиск</button>
            <button class="close-search-form">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
                    <path d="M13.6019 11.2L22.4122 2.39061C22.9591 1.84372 22.9591 0.957026 22.4122 0.410173C21.8653 -0.136724 20.9786 -0.136724 20.4317 0.410173L11.6223 9.22046L2.81298 0.410173C2.26608 -0.136724 1.37939 -0.136724 0.832536 0.410173C0.285683 0.957069 0.285639 1.84376 0.832536 2.39061L9.64282 11.2L0.832536 20.0094C0.285639 20.5563 0.285639 21.443 0.832536 21.9898C1.37943 22.5367 2.26612 22.5367 2.81298 21.9898L11.6223 13.1795L20.4317 21.9898C20.9786 22.5367 21.8653 22.5367 22.4121 21.9898C22.959 21.4429 22.959 20.5562 22.4121 20.0094L13.6019 11.2Z" fill="#DDDDDD"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<!--Mobile Navigation-->
<div class="mobile-navigation" id="mobileNavModal">
    <div class="mobile-navigation-logo">

        <?php if (has_custom_logo()) : ?>
            <div class="mobile-nav-logo">
                <?php the_custom_logo(); ?>
            </div>
        <?php else : ?>
            <div class="mobile-nav-site-title">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
            </div>
        <?php endif; ?>

        <button class="close-mobile-nav">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <g clip-path="url(#clip0_208_1676)">
                    <path d="M14.1209 12L23.5605 2.56137C24.1465 1.97541 24.1465 1.02538 23.5605 0.43947C22.9745 -0.14649 22.0245 -0.14649 21.4386 0.43947L12 9.87905L2.56137 0.43947C1.97541 -0.14649 1.02538 -0.14649 0.43947 0.43947C-0.146443 1.02543 -0.14649 1.97545 0.43947 2.56137L9.87905 12L0.43947 21.4386C-0.14649 22.0246 -0.14649 22.9746 0.43947 23.5605C1.02543 24.1464 1.97545 24.1465 2.56137 23.5605L12 14.1209L21.4386 23.5605C22.0245 24.1465 22.9745 24.1465 23.5605 23.5605C24.1464 22.9745 24.1464 22.0245 23.5605 21.4386L14.1209 12Z" fill="white"/>
                </g>
                <defs>
                    <clipPath id="clip0_208_1676">
                        <rect width="24" height="24" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </button>
    </div>
    <nav class="mobile-navigation-nav">

<!--        --><?php //wp_nav_menu(array(
//            'theme_location' => 'mobile',
//            'container' => false, // Disable the container
//            'items_wrap' => '<ul id="%1$s" class="%2$s mobile-navigation-nav-list">%3$s</ul>',
//        )); ?>


        <?php
        wp_nav_menu(array(
            'theme_location' => 'mobile',
            'container' => false, // Disable the container
            'items_wrap' => '<ul id="%1$s" class="%2$s mobile-navigation-nav-list">%3$s</ul>',
            'walker' => new Custom_Walker_Nav_Menu(), // Use the custom walker
        ));
        ?>


<!--        <ul class="mobile-navigation-nav-list">-->
<!--            <li class="mobile-navigation-nav-list-item"><a href="#" class="mobile-navigation-nav-list-link">Главная</a></li>-->
<!--            <li class="mobile-navigation-nav-list-item mobile-nav-nested-parent">-->
<!--                <a href="#" class="mobile-navigation-nav-list-link" onclick="rotateAndToggleNavMobile(2)">-->
<!--                    Каталог-->
<!--                    <svg class="mobile-nav-svg" id="mobile-nav-svg" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">-->
<!--                        <path d="M4.1665 7.5L15.8332 7.5L10.589 12.7442C10.4327 12.9004 10.2208 12.9882 9.99984 12.9882C9.77887 12.9882 9.56695 12.9004 9.41067 12.7442L4.1665 7.5Z" fill="white" fill-opacity="0.8"/>-->
<!--                    </svg>-->
<!--                </a>-->
<!--                <div class="accordion-content" id="content2">-->
<!--                    <ul class="mobile-nav-nested-child" >-->
<!--                        <li>Столы для руководителей</li>-->
<!--                        <li>Столы для менеджеров</li>-->
<!--                        <li>Столы для сотрудников</li>-->
<!--                        <li>Столы для переговоров</li>-->
<!--                        <li>Мебель для учебных центров</li>-->
<!--                        <li>Шкафы</li>-->
<!--                        <li>Мягкая мебель</li>-->
<!--                        <li>Кресла</li>-->
<!--                        <li>Предметы интерьера</li>-->
<!--                        <li>Прочая мебель</li>-->
<!--                    </ul>-->
<!--                </div>-->
<!---->
<!--            </li>-->
<!--            <li class="mobile-navigation-nav-list-item"><a href="#" class="mobile-navigation-nav-list-link">О нас</a></li>-->
<!--            <li class="mobile-navigation-nav-list-item"><a href="#" class="mobile-navigation-nav-list-link">Проекты</a></li>-->
<!--            <li class="mobile-navigation-nav-list-item"><a href="newbravo/index.html" class="mobile-navigation-nav-list-link">Производство</a></li>-->
<!--            <li class="mobile-navigation-nav-list-item"><a href="#" class="mobile-navigation-nav-list-link">Контакты</a></li>-->
<!--        </ul>-->

    </nav>
    <div class="mobile-navigation-contacts">
        <p class="mobile-navigation-contacts-phone">+998 (71) 244-00-01</p>
        <p class="mobile-navigation-contacts-mail">info@bravo.uz</p>
        <div class="mobile-navigation-contacts-socials">
            <svg xmlns="http://www.w3.org/2000/svg" width="29" height="30" viewBox="0 0 29 30" fill="none">
                <g clip-path="url(#clip0_208_1772)">
                    <path d="M6.78157 17.0067L10.287 25.7695L14.8505 21.206L22.675 27.425L28.1842 2.65375L0 14.3934L6.78157 17.0067ZM20.1305 9.76087L11.5038 17.6294L10.4293 21.679L8.44438 16.7157L20.1305 9.76087Z" fill="white"/>
                </g>
                <defs>
                    <clipPath id="clip0_208_1772">
                        <rect width="28.1842" height="28.1842" fill="white" transform="translate(0 0.947266)"/>
                    </clipPath>
                </defs>
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="29" height="30" viewBox="0 0 29 30" fill="none">
                <g clip-path="url(#clip0_208_1774)">
                    <path d="M28.174 9.2335C28.108 7.73596 27.8658 6.70642 27.5189 5.81431C27.161 4.86736 26.6105 4.01955 25.8891 3.31476C25.1843 2.59901 24.3309 2.04283 23.3949 1.69055C22.4977 1.34364 21.4735 1.10147 19.976 1.03544C18.4672 0.963826 17.9883 0.947266 14.1618 0.947266C10.3352 0.947266 9.85626 0.963826 8.35313 1.02985C6.85559 1.09588 5.82605 1.33826 4.93415 1.68496C3.98698 2.04283 3.13918 2.59342 2.43439 3.31476C1.71864 4.01955 1.16268 4.87295 0.810178 5.80893C0.463269 6.70642 0.2211 7.73037 0.155073 9.22791C0.0834549 10.7366 0.0668945 11.2156 0.0668945 15.0421C0.0668945 18.8687 0.0834549 19.3476 0.149482 20.8507C0.215508 22.3483 0.457893 23.3778 0.804801 24.2699C1.16268 25.2169 1.71864 26.0647 2.43439 26.7695C3.13918 27.4852 3.99258 28.0414 4.92856 28.3937C5.82605 28.7406 6.85 28.9828 8.34775 29.0488C9.85067 29.115 10.3298 29.1314 14.1564 29.1314C17.9829 29.1314 18.4619 29.115 19.965 29.0488C21.4625 28.9828 22.4921 28.7406 23.384 28.3937C25.2781 27.6614 26.7756 26.1638 27.5079 24.2699C27.8546 23.3724 28.097 22.3483 28.1631 20.8507C28.2291 19.3476 28.2456 18.8687 28.2456 15.0421C28.2456 11.2156 28.2401 10.7366 28.174 9.2335ZM25.636 20.7406C25.5753 22.1171 25.3441 22.8604 25.1514 23.3559C24.6778 24.5837 23.7034 25.5582 22.4755 26.0318C21.98 26.2245 21.2313 26.4557 19.8603 26.5161C18.3737 26.5824 17.9279 26.5987 14.1673 26.5987C10.4068 26.5987 9.9554 26.5824 8.47421 26.5161C7.09776 26.4557 6.35448 26.2245 5.85896 26.0318C5.24794 25.806 4.69177 25.4481 4.24034 24.9801C3.77234 24.5231 3.41447 23.9725 3.18864 23.3615C2.99594 22.866 2.76474 22.1171 2.7043 20.7462C2.63806 19.2597 2.62172 18.8136 2.62172 15.0531C2.62172 11.2926 2.63806 10.8412 2.7043 9.36018C2.76474 7.98373 2.99594 7.24044 3.18864 6.74492C3.41447 6.13369 3.77234 5.57773 4.24593 5.12608C4.70274 4.65809 5.25332 4.30021 5.86455 4.07461C6.36007 3.8819 7.10895 3.6507 8.47981 3.59005C9.96637 3.52402 10.4124 3.50746 14.1727 3.50746C17.9388 3.50746 18.3847 3.52402 19.8659 3.59005C21.2423 3.6507 21.9856 3.8819 22.4811 4.07461C23.0921 4.30021 23.6483 4.65809 24.0997 5.12608C24.5677 5.58311 24.9256 6.13369 25.1514 6.74492C25.3441 7.24044 25.5753 7.9891 25.636 9.36018C25.702 10.8467 25.7186 11.2926 25.7186 15.0531C25.7186 18.8136 25.702 19.2541 25.636 20.7406Z" fill="white"/>
                    <path d="M14.162 7.802C10.1649 7.802 6.92188 11.0448 6.92188 15.0421C6.92188 19.0394 10.1649 22.2823 14.162 22.2823C18.1593 22.2823 21.4021 19.0394 21.4021 15.0421C21.4021 11.0448 18.1593 7.802 14.162 7.802ZM14.162 19.7386C11.5689 19.7386 9.46551 17.6355 9.46551 15.0421C9.46551 12.4488 11.5689 10.3456 14.162 10.3456C16.7553 10.3456 18.8585 12.4488 18.8585 15.0421C18.8585 17.6355 16.7553 19.7386 14.162 19.7386Z" fill="white"/>
                    <path d="M23.3787 7.51574C23.3787 8.44915 22.6219 9.20598 21.6883 9.20598C20.7549 9.20598 19.998 8.44915 19.998 7.51574C19.998 6.58212 20.7549 5.8255 21.6883 5.8255C22.6219 5.8255 23.3787 6.58212 23.3787 7.51574Z" fill="white"/>
                </g>
                <defs>
                    <clipPath id="clip0_208_1774">
                        <rect width="28.1842" height="28.1842" fill="white" transform="translate(0.0175781 0.947266)"/>
                    </clipPath>
                </defs>
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="29" height="30" viewBox="0 0 29 30" fill="none">
                <g clip-path="url(#clip0_208_1778)">
                    <path d="M19.6018 5.62702H22.1748V1.14573C21.7309 1.08466 20.2043 0.947266 18.4263 0.947266C14.7166 0.947266 12.1753 3.28068 12.1753 7.56938V11.5163H8.08154V16.5261H12.1753V29.1315H17.1944V16.5273H21.1226L21.7462 11.5175H17.1933V8.06613C17.1944 6.61816 17.5843 5.62702 19.6018 5.62702Z" fill="white"/>
                </g>
                <defs>
                    <clipPath id="clip0_208_1778">
                        <rect width="28.1842" height="28.1842" fill="white" transform="translate(0.815918 0.947266)"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
    </div>


</div>

<!--Header Navigation-->
<div class="header-nav-container">
    <div class="container">
        <header class=" top-nav-container  justify-content-md-between">

<!--            <a href="--><?php //echo home_url()?><!--" class="top-nav-logo   mb-md-0 ">-->

            <?php if (has_custom_logo()) : ?>
                <div class="site-logo top-nav-logo ">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <div class="site-title">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                </div>
            <?php endif; ?>


            <?php
            wp_nav_menu(array(
                'theme_location' => 'top',
                'container' => null,
                'menu_class' => 'nav nav-pills',
                'menu_id' => null,
                'walker' => new Custom_Catalog_Nav_Walker()
            ));
            ?>



            <div class=" nav-interactive">
                <div class="dropdown text-end">
                    <select id="languageDropdown" >
                        <option value="en">EN</option>
                        <option value="ru">RU</option>
                    </select>
                </div>
                <a class="icon-link search-btn" href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <g clip-path="url(#clip0_252_234)">
                            <path d="M22 20.7039L16.2599 14.9637C17.7509 13.1401 18.4841 10.8131 18.3076 8.46414C18.1311 6.11516 17.0585 3.92386 15.3117 2.34352C13.5648 0.763179 11.2774 -0.0853045 8.92255 -0.0264253C6.56768 0.0324538 4.32552 0.994191 2.65986 2.65986C0.994191 4.32552 0.0324538 6.56768 -0.0264253 8.92255C-0.0853045 11.2774 0.763179 13.5648 2.34352 15.3117C3.92386 17.0585 6.11516 18.1311 8.46414 18.3076C10.8131 18.4841 13.1401 17.7509 14.9637 16.2599L20.7039 22L22 20.7039ZM9.16671 16.5C7.71631 16.5 6.29849 16.07 5.09253 15.2642C3.88657 14.4584 2.94664 13.313 2.39159 11.9731C1.83655 10.6331 1.69133 9.15858 1.97429 7.73605C2.25724 6.31352 2.95568 5.00685 3.98126 3.98126C5.00685 2.95568 6.31352 2.25724 7.73605 1.97429C9.15858 1.69133 10.6331 1.83655 11.9731 2.39159C13.313 2.94664 14.4584 3.88657 15.2642 5.09253C16.07 6.29849 16.5 7.71631 16.5 9.16671C16.4979 11.111 15.7245 12.975 14.3497 14.3497C12.975 15.7245 11.111 16.4979 9.16671 16.5Z" fill="#454545"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_252_234">
                                <rect width="22" height="22" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </a>

                <a class="icon-link shopping-cart" href="#">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_219_88)">
                            <path d="M20.8202 3.73725C20.5624 3.42782 20.2396 3.17895 19.8747 3.00833C19.5099 2.83771 19.1119 2.74951 18.7092 2.75H3.8885L3.85 2.42825C3.77121 1.75947 3.44977 1.14284 2.94662 0.695271C2.44346 0.247705 1.79358 0.000313311 1.12017 0L0.916667 0C0.673552 0 0.440394 0.0965771 0.268485 0.268485C0.0965771 0.440394 0 0.673552 0 0.916667C0 1.15978 0.0965771 1.39294 0.268485 1.56485C0.440394 1.73676 0.673552 1.83333 0.916667 1.83333H1.12017C1.34469 1.83336 1.56139 1.91579 1.72917 2.06499C1.89696 2.21419 2.00415 2.41977 2.03042 2.64275L3.29175 13.3678C3.4227 14.4831 3.9586 15.5116 4.79775 16.258C5.63689 17.0044 6.72087 17.4167 7.84392 17.4167H17.4167C17.6598 17.4167 17.8929 17.3201 18.0648 17.1482C18.2368 16.9763 18.3333 16.7431 18.3333 16.5C18.3333 16.2569 18.2368 16.0237 18.0648 15.8518C17.8929 15.6799 17.6598 15.5833 17.4167 15.5833H7.84392C7.27655 15.5817 6.72357 15.4047 6.26077 15.0765C5.79798 14.7483 5.44804 14.2849 5.25892 13.75H16.1856C17.2602 13.7501 18.3006 13.3725 19.1252 12.6834C19.9497 11.9943 20.5059 11.0373 20.6965 9.97975L21.4161 5.98858C21.4879 5.59259 21.4718 5.18565 21.3688 4.79658C21.2658 4.40752 21.0786 4.04587 20.8202 3.73725ZM19.6167 5.66317L18.8962 9.65433C18.7817 10.2896 18.4474 10.8643 17.9519 11.2779C17.4563 11.6915 16.8311 11.9176 16.1856 11.9167H4.96742L4.10483 4.58333H18.7092C18.8438 4.58253 18.977 4.6114 19.0992 4.6679C19.2215 4.7244 19.3298 4.80713 19.4164 4.91022C19.503 5.01331 19.5659 5.13422 19.6005 5.26436C19.6351 5.3945 19.6406 5.53066 19.6167 5.66317Z" fill="#454545"/>
                            <path d="M6.41659 22C7.42911 22 8.24992 21.1792 8.24992 20.1667C8.24992 19.1542 7.42911 18.3334 6.41659 18.3334C5.40406 18.3334 4.58325 19.1542 4.58325 20.1667C4.58325 21.1792 5.40406 22 6.41659 22Z" fill="#454545"/>
                            <path d="M15.5833 22C16.5959 22 17.4167 21.1792 17.4167 20.1667C17.4167 19.1542 16.5959 18.3334 15.5833 18.3334C14.5708 18.3334 13.75 19.1542 13.75 20.1667C13.75 21.1792 14.5708 22 15.5833 22Z" fill="#454545"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_219_88">
                                <rect width="22" height="22" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </a>
                <button class="open-mobile-nav">
                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" viewBox="0 0 27 26" fill="none">
                        <g clip-path="url(#clip0_208_942)">
                            <path d="M24.9421 11.9167H1.10873C0.510416 11.9167 0.0253906 12.4018 0.0253906 13.0001C0.0253906 13.5984 0.510416 14.0834 1.10873 14.0834H24.9421C25.5404 14.0834 26.0254 13.5984 26.0254 13.0001C26.0254 12.4018 25.5404 11.9167 24.9421 11.9167Z" fill="#5E5E5E"/>
                            <path d="M24.9421 4.33337H1.10873C0.510416 4.33337 0.0253906 4.8184 0.0253906 5.41671C0.0253906 6.01502 0.510416 6.50005 1.10873 6.50005H24.9421C25.5404 6.50005 26.0254 6.01502 26.0254 5.41671C26.0254 4.8184 25.5404 4.33337 24.9421 4.33337Z" fill="#5E5E5E"/>
                            <path d="M24.9421 19.5H1.10873C0.510416 19.5 0.0253906 19.985 0.0253906 20.5833C0.0253906 21.1816 0.510416 21.6667 1.10873 21.6667H24.9421C25.5404 21.6667 26.0254 21.1816 26.0254 20.5833C26.0254 19.985 25.5404 19.5 24.9421 19.5Z" fill="#5E5E5E"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_208_942">
                                <rect width="26.0001" height="26.0001" fill="white" transform="translate(0.0253906)"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
            </div>


            <div id="nav-catalog-container" class="nav-catalog-container">
                <div class="container  d-flex mt-5 ">



                    <div class="col-4 left-section">
                        <h5 class="nav-catalog-title">Каталог</h5>
                        <ul class="nav-catalog-links">
                            <li class="nav-catalog-link" data-content="content-1" ><a href="#">Столы для руководителей</a></li>
                            <li class="nav-catalog-link" data-content="content-2"><a href="#">Столы для менеджеров</a></li>
                            <li class="nav-catalog-link" data-content="content-3"><a href="#">Столы для сотрудников</a></li>
                            <li class="nav-catalog-link" data-content="content-4"><a href="#">Столы для переговоров</a></li>
                            <li class="nav-catalog-link" data-content="content-5"><a href="#">Мебель для учебных центров</a></li>
                            <li class="nav-catalog-link" data-content="content-6"><a href="#">Шкафы</a></li>
                            <li class="nav-catalog-link" data-content="content-7"><a href="#">Мягкая мебель</a></li>
                            <li class="nav-catalog-link" data-content="content-8"><a href="#">Кресла</a></li>
                            <li class="nav-catalog-link" data-content="content-9"><a href="#">Предметы интерьера</a></li>
                            <li class="nav-catalog-link" data-content="content-10"><a href="#">Прочая мебель</a></li>
                        </ul>
                    </div>



                    <div class="right-section col-6">
                        <div id="content-1" class="services-right-content">Content 1</div>
                        <div id="content-2" class="services-right-content">Content 2</div>
                        <div id="content-3" class="services-right-content">Content 3</div>
                        <div id="content-4" class="services-right-content">Content 4</div>
                        <div id="content-5" class="services-right-content">Content 5</div>
                    </div>


                </div>

            </div>



        </header>
    </div>
</div>

