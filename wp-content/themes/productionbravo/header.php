<!doctype html>
<html lang="en" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>
<body>

<!--Mobile Navigation-->
<div class="mobile-navigation" id="mobileNavModal">
    <div class="mobile-navigation-logo">
        <img src="img/logo.png" alt="mobile logo">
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
        <ul class="mobile-navigation-nav-list">
            <li class="mobile-navigation-nav-list-item"><a href="<?=home_url()?>" class="mobile-navigation-nav-list-link">Главная</a></li>
            <li class="mobile-navigation-nav-list-item mobile-nav-nested-parent">
                <a href="#" class="mobile-navigation-nav-list-link" onclick="rotateAndToggleNavMobile(2)">
                    Услуги
                    <svg class="mobile-nav-svg" id="mobile-nav-svg" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.1665 7.5L15.8332 7.5L10.589 12.7442C10.4327 12.9004 10.2208 12.9882 9.99984 12.9882C9.77887 12.9882 9.56695 12.9004 9.41067 12.7442L4.1665 7.5Z" fill="white" fill-opacity="0.8"/>
                    </svg>
                </a>
                <div class="accordion-content" id="content2">
                    <ul class="mobile-nav-nested-child" >
                        <li>Оснащение отелей под ключ</li>
                        <li>Оснащение офисов</li>
                        <li>Оснащение автосалонов</li>
                        <li>Оснащение мед. центров</li>
                        <li>Оснащение учебных учреждений</li>
                    </ul>
                </div>

            </li>
            <li class="mobile-navigation-nav-list-item"><a href="allprojects.html" class="mobile-navigation-nav-list-link">Проекты</a></li>
            <li class="mobile-navigation-nav-list-item"><a href="newbravo/index.html" class="mobile-navigation-nav-list-link">Статьи</a></li>
            <li class="mobile-navigation-nav-list-item"><a href="#" class="mobile-navigation-nav-list-link">Свзаться с нами</a></li>
        </ul>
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

			<div>
                <?php if (has_custom_logo()) : ?>
                	<?php the_custom_logo(); ?>
                <?php endif; ?>
			</div>

            <ul class="nav nav-pills">
                <li class="nav-item"><a href="<?=home_url()?>" class="nav-link active" aria-current="page">Главная</a></li>
                <li class="nav-item nav-item-catalog" id="nav-item-catalog">
                    <a href="#" class="nav-link nav-link-catalog">Услуги</a>
                    <div id="nav-catalog-container" class="nav-catalog-container">
                        <div class="container  d-flex mt-5 ">

                            <div class="left-section col-4 ">
                                <h5 class="nav-catalog-title">Услуги</h5>
                                <ul class="nav-catalog-links">
                                    <li class="nav-catalog-link" data-content="content-1"><a href="#">Оснащение отелей под ключ</a></li>
                                    <li class="nav-catalog-link" data-content="content-2"><a href="#">Оснащение офисов</a></li>
                                    <li class="nav-catalog-link" data-content="content-2"><a href="#">Оснащение автосалонов</a></li>
                                    <li class="nav-catalog-link" data-content="content-2"><a href="#">Оснащение мед. центров</a></li>
                                    <li class="nav-catalog-link" data-content="content-2"><a href="#">Оснащение учебных учреждений</a></li>
                                </ul>
                            </div>

                            <div class="right-section col-6 ">

                                <div id="content-1" class="services-right-content">
                                    <hr style="height: 2px">

                                    <div class="right-side-content">
                                        <ul class="list-unstyled">
                                            <li><a class="right-side-content-link" href="">Меблировка</a></li>
                                            <li><a class="right-side-content-link" href="">Световые решения</a></li>
                                            <li><a class="right-side-content-link" href="">Занавески, шторы, гардины</a></li>
                                            <li><a class="right-side-content-link" href="">Обшивка стен</a></li>
                                            <li><a class="right-side-content-link" href="">Обои</a></li>
                                            <li><a class="right-side-content-link" href="">Ковры, ковровые плитки</a></li>
                                            <li><a class="right-side-content-link" href="">Предметы интерьера</a></li>
                                            <li><a class="right-side-content-link" href="">Огнеупорные и звукоизоляционные двери</a></li>
                                            <li><a class="right-side-content-link" href="">Потолочные решения</a></li>
                                            <li><a class="right-side-content-link" href="">Сантехника</a></li>
                                        </ul>
                                    </div>

                                </div>
                                <div id="content-2" class="services-right-content">Content 2</div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a href="allprojects.html" class="nav-link">Проекты</a></li>
                <li class="nav-item"><a href="newbravo/index.html" class="nav-link">Статьи</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Связаться с нами</a></li>
            </ul>


            <div class=" nav-interactive">
                <div class="dropdown text-end">
                    <select id="languageDropdown">

                        <option value="en">EN</option>
                        <option value="ru">RU</option>
                    </select>
                </div>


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


        </header>
    </div>
</div>
<?php
wp_head();