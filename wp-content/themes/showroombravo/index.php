<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Showroom
 */

get_header();
?>



    <!--Descriptions-->
    <section class="description">
        <div class="container">
            <div class="row align-items-md-stretch">
                <div class="col-md-6">
                    <div class="h-100 ">
                        <p class="description-title-paragraph">Showroom</p>
                        <h2 class="description-title">Мебельный </h2>
                        <div class="d-flex align-items-center">
                            <p class="description-title-separated">салон</p>
                            <button class="btn description-title-button " type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="19" viewBox="0 0 14 19" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14 9.37049L0 18.4535V0.425415L14 9.37049Z" fill="black" fill-opacity="0.3"/>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>
                <div class="col-md-6 ">
                    <div class="h-100 description-container-right">
                        <div class="horizontal-line"></div>
                        <p class="description-right-paragraph"><span class="description-right-paragraph-span">Большой опыт</span>, широкий ассортимент товаров, собственная фабрика, а также специализированная <span class="description-right-paragraph-span" >дизайн студия</span> делает <span class="description-right-paragraph-span">Bravo</span> лучшим выбором как для обычных клиентов, так и для больших организаций.
                            Реализовавыем проекты <span class="description-right-paragraph-span">любой сложности.</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Carousel mobile-->
    <section class="carousel-mobile">
        <div class="container">
            <div id="carouselExampleIndicators" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Carousel-->
    <section class="carousel-section">
        <div class="container">
            <div id="carouselExampleDark" class="carousel carousel-dark slide">
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="10000">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>BRAVO | ШОУРУМ</h5>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="2000">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>BRAVO | ШОУРУМ</h5>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/carousel-elem.png" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>BRAVO | ШОУРУМ</h5>
                        </div>
                    </div>
                </div>

                <div class="num">
                    <div class="indicators">
                        <span class="current-slide">1</span> <span>/</span> <span class="total-slides">3</span>
                    </div>
                </div>
                <!--Prev and Next Arrows-->
                <button class="carousel-control-prev carousel-control-prevv" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                    <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
                        <g clip-path="url(#clip0_13_453)">
                            <path d="M47 23.5C47 18.8521 45.6218 14.3087 43.0395 10.4441C40.4573 6.57955 36.7871 3.5675 32.4931 1.78884C28.199 0.010176 23.4739 -0.455202 18.9154 0.451551C14.3568 1.3583 10.1695 3.59646 6.88299 6.88299C3.59646 10.1695 1.3583 14.3568 0.451544 18.9154C-0.455206 23.4739 0.0101716 28.199 1.78883 32.4931C3.56749 36.7871 6.57954 40.4573 10.4441 43.0395C14.3087 45.6217 18.8521 47 23.5 47C29.7305 46.9933 35.7039 44.5152 40.1096 40.1096C44.5152 35.7039 46.9933 29.7305 47 23.5ZM16.8143 26.2691C16.08 25.5346 15.6675 24.5386 15.6675 23.5C15.6675 22.4614 16.08 21.4654 16.8143 20.7309L25.9655 11.5796L28.7346 14.3487L19.5833 23.5L28.809 32.7277L26.0458 35.4967L16.8143 26.2691Z" fill="white"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_13_453">
                                <rect width="47" height="47" fill="white" transform="translate(47 47) rotate(-180)"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <button class="carousel-control-next carousel-control-nextt" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                    <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
                        <g clip-path="url(#clip0_13_451)">
                            <path d="M0 23.5C0 28.1479 1.37825 32.6913 3.96046 36.5559C6.54268 40.4205 10.2129 43.4325 14.5069 45.2112C18.801 46.9898 23.5261 47.4552 28.0846 46.5485C32.6432 45.6417 36.8305 43.4035 40.117 40.117C43.4035 36.8305 45.6417 32.6432 46.5485 28.0846C47.4552 23.5261 46.9898 18.801 45.2112 14.5069C43.4325 10.2129 40.4205 6.54268 36.5559 3.96046C32.6913 1.37825 28.1479 0 23.5 0C17.2695 0.00673878 11.2961 2.48479 6.89043 6.89043C2.48479 11.2961 0.00673878 17.2695 0 23.5ZM30.1857 20.7309C30.92 21.4654 31.3325 22.4614 31.3325 23.5C31.3325 24.5386 30.92 25.5346 30.1857 26.2691L21.0345 35.4204L18.2654 32.6513L27.4167 23.5L18.191 14.2723L20.9542 11.5033L30.1857 20.7309Z" fill="white"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_13_451">
                                <rect width="47" height="47" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <!--Play button-->
                <div class="carousel-play-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="32" viewBox="0 0 24 32" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M24 15.9422L0 31.513V0.607788L24 15.9422Z" fill="white" fill-opacity="0.3"/>
                    </svg>
                </div>
                <!--Bottom left buttons-->
                <button class="btn carousel-btn-bl-l">Перейти в каталог
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                        <g clip-path="url(#clip0_10_437)">
                            <path d="M11.4583 11.4583H0V3.125C0 2.2962 0.32924 1.50134 0.915291 0.915291C1.50134 0.32924 2.2962 0 3.125 0L11.4583 0V11.4583ZM2.08333 9.375H9.375V2.08333H3.125C2.84873 2.08333 2.58378 2.19308 2.38843 2.38843C2.19308 2.58378 2.08333 2.84873 2.08333 3.125V9.375Z" fill="white" fill-opacity="0.8"/>
                            <path d="M25.0001 11.4583H13.5417V0H21.8751C22.7039 0 23.4987 0.32924 24.0848 0.915291C24.6708 1.50134 25.0001 2.2962 25.0001 3.125V11.4583ZM15.6251 9.375H22.9167V3.125C22.9167 2.84873 22.807 2.58378 22.6117 2.38843C22.4163 2.19308 22.1513 2.08333 21.8751 2.08333H15.6251V9.375Z" fill="white" fill-opacity="0.8"/>
                            <path d="M11.4583 25H3.125C2.2962 25 1.50134 24.6708 0.915291 24.0847C0.32924 23.4986 0 22.7038 0 21.875L0 13.5417H11.4583V25ZM2.08333 15.625V21.875C2.08333 22.1513 2.19308 22.4162 2.38843 22.6116C2.58378 22.8069 2.84873 22.9167 3.125 22.9167H9.375V15.625H2.08333Z" fill="white" fill-opacity="0.8"/>
                            <path d="M21.8751 25H13.5417V13.5417H25.0001V21.875C25.0001 22.7038 24.6708 23.4986 24.0848 24.0847C23.4987 24.6708 22.7039 25 21.8751 25ZM15.6251 22.9167H21.8751C22.1513 22.9167 22.4163 22.8069 22.6117 22.6116C22.807 22.4162 22.9167 22.1513 22.9167 21.875V15.625H15.6251V22.9167Z" fill="white" fill-opacity="0.8"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_10_437">
                                <rect width="25" height="25" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <button class="btn carousel-btn-bl-r">Получить локацию в телеграм
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <g clip-path="url(#clip0_11_447)">
                            <path d="M9.45734 14.7613L9.31334 14.724L20.1333 11.8667L17.3147 22.6667L15.0227 16.972L9.45734 14.7613ZM32 16C32 19.1645 31.0616 22.2579 29.3035 24.8891C27.5454 27.5203 25.0466 29.5711 22.1229 30.7821C19.1993 31.9931 15.9823 32.3099 12.8786 31.6926C9.77487 31.0752 6.92394 29.5514 4.6863 27.3137C2.44866 25.0761 0.924806 22.2251 0.307443 19.1214C-0.309921 16.0177 0.00693258 12.8007 1.21793 9.87707C2.42894 6.95345 4.4797 4.45459 7.11088 2.69649C9.74207 0.938384 12.8355 0 16 0C20.2421 0.00458811 24.3091 1.69177 27.3087 4.69136C30.3082 7.69095 31.9954 11.7579 32 16ZM23.8667 8.13333L8.61467 12.1507C8.05396 12.3034 7.55924 12.6368 7.20709 13.0991C6.85494 13.5614 6.665 14.1269 6.66667 14.708C6.65318 15.2687 6.82183 15.8187 7.14732 16.2754C7.47282 16.7322 7.93761 17.0711 8.47201 17.2413L12.9773 19.0307L14.776 23.484C14.9457 24.0233 15.2839 24.4939 15.7408 24.8267C16.1977 25.1596 16.7494 25.3372 17.3147 25.3333H17.3333C17.918 25.3333 18.4862 25.14 18.9497 24.7836C19.4131 24.4272 19.7458 23.9277 19.896 23.3627L23.8667 8.13333Z" fill="#D3280C" fill-opacity="0.85"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_11_447">
                                <rect width="32" height="32" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!--Infinity carousel-->
    <div class="carousel-container">
        <div class="container">
            <div class="description-mobile-buttons">
                <button class="btn description-mobile-button-t">Перейти в каталог
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                        <g clip-path="url(#clip0_10_437)">
                            <path d="M11.4583 11.4583H0V3.125C0 2.2962 0.32924 1.50134 0.915291 0.915291C1.50134 0.32924 2.2962 0 3.125 0L11.4583 0V11.4583ZM2.08333 9.375H9.375V2.08333H3.125C2.84873 2.08333 2.58378 2.19308 2.38843 2.38843C2.19308 2.58378 2.08333 2.84873 2.08333 3.125V9.375Z" fill="white" fill-opacity="0.8"/>
                            <path d="M25.0001 11.4583H13.5417V0H21.8751C22.7039 0 23.4987 0.32924 24.0848 0.915291C24.6708 1.50134 25.0001 2.2962 25.0001 3.125V11.4583ZM15.6251 9.375H22.9167V3.125C22.9167 2.84873 22.807 2.58378 22.6117 2.38843C22.4163 2.19308 22.1513 2.08333 21.8751 2.08333H15.6251V9.375Z" fill="white" fill-opacity="0.8"/>
                            <path d="M11.4583 25H3.125C2.2962 25 1.50134 24.6708 0.915291 24.0847C0.32924 23.4986 0 22.7038 0 21.875L0 13.5417H11.4583V25ZM2.08333 15.625V21.875C2.08333 22.1513 2.19308 22.4162 2.38843 22.6116C2.58378 22.8069 2.84873 22.9167 3.125 22.9167H9.375V15.625H2.08333Z" fill="white" fill-opacity="0.8"/>
                            <path d="M21.8751 25H13.5417V13.5417H25.0001V21.875C25.0001 22.7038 24.6708 23.4986 24.0848 24.0847C23.4987 24.6708 22.7039 25 21.8751 25ZM15.6251 22.9167H21.8751C22.1513 22.9167 22.4163 22.8069 22.6117 22.6116C22.807 22.4162 22.9167 22.1513 22.9167 21.875V15.625H15.6251V22.9167Z" fill="white" fill-opacity="0.8"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_10_437">
                                <rect width="25" height="25" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <button class="btn description-mobile-button-b">Получить локацию в телеграм
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <g clip-path="url(#clip0_11_447)">
                            <path d="M9.45734 14.7613L9.31334 14.724L20.1333 11.8667L17.3147 22.6667L15.0227 16.972L9.45734 14.7613ZM32 16C32 19.1645 31.0616 22.2579 29.3035 24.8891C27.5454 27.5203 25.0466 29.5711 22.1229 30.7821C19.1993 31.9931 15.9823 32.3099 12.8786 31.6926C9.77487 31.0752 6.92394 29.5514 4.6863 27.3137C2.44866 25.0761 0.924806 22.2251 0.307443 19.1214C-0.309921 16.0177 0.00693258 12.8007 1.21793 9.87707C2.42894 6.95345 4.4797 4.45459 7.11088 2.69649C9.74207 0.938384 12.8355 0 16 0C20.2421 0.00458811 24.3091 1.69177 27.3087 4.69136C30.3082 7.69095 31.9954 11.7579 32 16ZM23.8667 8.13333L8.61467 12.1507C8.05396 12.3034 7.55924 12.6368 7.20709 13.0991C6.85494 13.5614 6.665 14.1269 6.66667 14.708C6.65318 15.2687 6.82183 15.8187 7.14732 16.2754C7.47282 16.7322 7.93761 17.0711 8.47201 17.2413L12.9773 19.0307L14.776 23.484C14.9457 24.0233 15.2839 24.4939 15.7408 24.8267C16.1977 25.1596 16.7494 25.3372 17.3147 25.3333H17.3333C17.918 25.3333 18.4862 25.14 18.9497 24.7836C19.4131 24.4272 19.7458 23.9277 19.896 23.3627L23.8667 8.13333Z" fill="#D3280C" fill-opacity="0.85"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_11_447">
                                <rect width="32" height="32" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
            </div>

            <div>
                <p class="description-right-paragraph-mobile"><span class="description-right-paragraph-span-mobile">Большой опыт</span>, широкий ассортимент товаров, собственная фабрика, а также специализированная <span class="description-right-paragraph-span" >дизайн студия</span> делает <span class="description-right-paragraph-span">Bravo</span> лучшим выбором как для обычных клиентов, так и для больших организаций.
                    Реализовавыем проекты <span class="description-right-paragraph-span-mobile">любой сложности.</span></p>
            </div>

            <div class="infinity-slider-container">

                <div class="infinity-fixed ">
                    <p>Наши <br> клиенты</p>
                    <div class="arrow">
                    </div>
                </div>

                <div class="infinity-wrap">

                    <div class="infinity-items-wrap">
                        <div class="infinity-items marquee">
                            <div class="infinity-item">
                                <img src="img/infinslide1.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide2.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide3.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide4.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide5.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide6.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide7.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide8.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide9.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide10.png" alt="">
                            </div>
                        </div>
                        <div aria-hidden="true" class="infinity-items marquee">
                            <div class="infinity-item">
                                <img src="img/infinslide1.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide2.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide3.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide4.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide5.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide6.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide7.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide8.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide9.png" alt="">
                            </div>
                            <div class="infinity-item">
                                <img src="img/infinslide10.png" alt="">
                            </div>
                        </div>
                    </div>


                </div>

            </div>

            <div class="infinity-carousel-link">
                <a href="#">Перейти к проектам →</a>
            </div>
        </div>
    </div>

    <!--Cards carousel-->
    <section class="cards-carousel">
        <div class="container">
            <div class="card-carousel-top-container">
                <div class="card-carousel-title-container">
                    <h3 class="cards-carousel-title">Популярная <span>мебель</span></h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <circle cx="7" cy="7" r="7" fill="#E16551"/>
                    </svg>
                </div>
                <div class="cards-carousel-btn-container">
                    <button class="cards-carousel-btn cards-carousel-btn-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                            <g clip-path="url(#clip0_169_151)">
                                <path d="M22 -1.9233e-06C34.1312 -8.62761e-07 44 9.86883 44 22C44 34.1312 34.1312 44 22 44C9.86883 44 8.62761e-07 34.1312 1.9233e-06 22C2.98384e-06 9.86883 9.86884 -2.98384e-06 22 -1.9233e-06ZM22 42.1667C33.1192 42.1667 42.1667 33.1192 42.1667 22C42.1667 10.8808 33.1192 1.83333 22 1.83333C10.8808 1.83333 1.83333 10.8808 1.83333 22C1.83333 33.1192 10.8808 42.1667 22 42.1667ZM15.1617 19.998C14.058 21.1017 14.058 22.8947 15.1617 23.9983L24.101 32.9395L25.3972 31.6433L16.4578 22.7022C16.071 22.3135 16.071 21.6828 16.4578 21.2942L25.3917 12.3622L24.0955 11.066L15.1617 19.998Z" fill="#CBCBCB"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_169_151">
                                    <rect width="44" height="44" fill="white" transform="translate(44 44) rotate(-180)"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </button>
                    <button class="cards-carousel-btn  cards-carousel-btn-right">
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
                            <g clip-path="url(#clip0_169_149)">
                                <path d="M22 44C9.86883 44 0 34.1312 0 22C0 9.86883 9.86883 0 22 0C34.1312 0 44 9.86883 44 22C44 34.1312 34.1312 44 22 44ZM22 1.83333C10.8808 1.83333 1.83333 10.8808 1.83333 22C1.83333 33.1192 10.8808 42.1667 22 42.1667C33.1192 42.1667 42.1667 33.1192 42.1667 22C42.1667 10.8808 33.1192 1.83333 22 1.83333ZM28.8383 24.002C29.942 22.8983 29.942 21.1053 28.8383 20.0017L19.899 11.0605L18.6028 12.3567L27.5422 21.2978C27.929 21.6865 27.929 22.3172 27.5422 22.7058L18.6083 31.6378L19.9045 32.934L28.8383 24.002Z" fill="#CBCBCB"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_169_149">
                                    <rect width="44" height="44" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </button>
                </div>
            </div>


            <!--Main slider-->
            <div class="slider-container">
                <div class="slider">
                    <div class="slider-items">
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                        <div class="item" >
                            <a href="product.html">
                                <div class="is-available">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                                    </svg>
                                    <p> Есть в наличии</p>
                                </div>
                                <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                                <div class="card-body">
                                    <h5 class="card-product-title">Мягкая мебель S147</h5>
                                    <p class="card-product-description">Мягкая офисная мебель</p>
                                    <p class="card-product-price">40 000 000 <span>сум</span></p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!--Mobile slider-->
            <div class="carousel-card-container">
                <div class="item" >
                    <a href="product.html">
                        <div class="is-available">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                            </svg>
                            <p> Есть в наличии</p>
                        </div>
                        <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                        <div class="card-body">
                            <h5 class="card-product-title">Мягкая мебель S147</h5>
                            <p class="card-product-description">Мягкая офисная мебель</p>
                            <p class="card-product-price">40 000 000 <span>сум</span></p>
                        </div>
                    </a>
                </div>
                <div class="item" >
                    <a href="product.html">
                        <div class="is-available">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                            </svg>
                            <p> Есть в наличии</p>
                        </div>
                        <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                        <div class="card-body">
                            <h5 class="card-product-title">Мягкая мебель S147</h5>
                            <p class="card-product-description">Мягкая офисная мебель</p>
                            <p class="card-product-price">40 000 000 <span>сум</span></p>
                        </div>
                    </a>
                </div>
                <div class="item" >
                    <a href="product.html">
                        <div class="is-available">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                            </svg>
                            <p> Есть в наличии</p>
                        </div>
                        <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                        <div class="card-body">
                            <h5 class="card-product-title">Мягкая мебель S147</h5>
                            <p class="card-product-description">Мягкая офисная мебель</p>
                            <p class="card-product-price">40 000 000 <span>сум</span></p>
                        </div>
                    </a>
                </div>
                <div class="item" >
                    <a href="product.html">
                        <div class="is-available">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                            </svg>
                            <p> Есть в наличии</p>
                        </div>
                        <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                        <div class="card-body">
                            <h5 class="card-product-title">Мягкая мебель S147</h5>
                            <p class="card-product-description">Мягкая офисная мебель</p>
                            <p class="card-product-price">40 000 000 <span>сум</span></p>
                        </div>
                    </a>
                </div>
                <div class="item" >
                    <a href="product.html">
                        <div class="is-available">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                            </svg>
                            <p> Есть в наличии</p>
                        </div>
                        <img src="img/img_2.png" class="card-img-top card-product-image" alt="...">
                        <div class="card-body">
                            <h5 class="card-product-title">Мягкая мебель S147</h5>
                            <p class="card-product-description">Мягкая офисная мебель</p>
                            <p class="card-product-price">40 000 000 <span>сум</span></p>
                        </div>
                    </a>
                </div>

            </div>

            <div class="infinity-carousel-link">
                <a href="catalog.html">Перейти к каталогу →</a>
            </div>
        </div>
    </section>

    <!--Advantages  section -->
    <section class="advantages-section" id="advantages-section">
        <div class="container">
            <div class="advantages-title-container d-flex align-items-center">
                <h3 class="advantages-title">Наши <span>преимущества</span></h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none">
                    <ellipse cx="7.7356" cy="7" rx="7.26441" ry="7" fill="#E16551"/>
                </svg>
            </div>
            <div class="advantages-container d-flex ">
                <div class="col-md-4 ">
                    <h4 class="advantages-container-title d-flex justify-content-center"><div id="counter1">0</div>+</h4>
                    <p class="advantages-container-paragraph">Лет опыта в сфере мебели</p>
                </div>
                <div class="col-md-4">
                    <h4 class="advantages-container-title d-flex justify-content-center"> <div id="counter2">1000</div>+</h4>
                    <p class="advantages-container-paragraph">Довольных клиентов</p>
                </div>
                <div class="col-md-4 advantages-">
                    <h4 class="advantages-container-title d-flex justify-content-center"> <div id="counter3">0</div>%</h4>
                    <p class="advantages-container-paragraph">Коэффициет удержания клиентов</p>
                </div>
            </div>
        </div>
    </section>

    <!--Contacts section-->
    <section class="contacts-section">
        <div class="container">
            <div class="contacts-section-title-container">
                <h5 class="contacts-section-title">Наши <span>контакты</span></h5>
            </div>
            <div class="row contacts-section-info-container">
                <div class="col-md-6 contacts-section-info-l">
                    <p class="contacts-section-paragraph">
                        Ваш надежный <span>партнёр в мире мебели</span>. Свяжитесь с нами, и мы с удовольствием ответим на все ваши вопросы, поможем <span>выбрать и заказать идеальную мебель</span>, а также обеспечим качественное обслуживание.
                    </p>
                    <p class="contacts-section-paragraph-mobile">
                        Наша <span>команда профессионалов</span> всегда готова помочь вам с выбором и оформлением заказа. Мы ценим ваши потребности и готовы предоставить всю необходимую информацию о наших товарах и услугах.
                    </p>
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
                        <?php
                        $phone_number = get_theme_mod('phone_number');
                        ?>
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

                        <?php
                        $email = get_theme_mod('email_address');
                        ?>
                        <p><a class="email-address" href="mailto:<?=$email?>"><?php echo $email;?></a></p>
                    </div>

                    <?php
                    $address = get_theme_mod('address');
                    ?>
                    <p class="contacts-section-address">
                        <a class="email-address" href="mailto:<?=$email?>"><?php echo $address;?></a>
                    </p>
                    <div class="contacts-section-social-links d-flex">
                        <a href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                                <path d="M6.49663 15.3846L9.85474 23.7793L14.2265 19.4075L21.7222 25.3652L27 1.63477L0 12.8812L6.49663 15.3846ZM19.2847 8.44327L11.0205 15.9812L9.9911 19.8607L8.08958 15.1059L19.2847 8.44327Z" fill="#B0B0B0"/>
                            </svg>
                        </a>
                        <a href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                                <g clip-path="url(#clip0_358_58)">
                                    <path d="M26.9736 7.93807C26.9104 6.50346 26.6784 5.51718 26.3461 4.66255C26.0032 3.75538 25.4758 2.94319 24.7847 2.26802C24.1096 1.58234 23.292 1.04954 22.3954 0.712053C21.5358 0.379721 20.5547 0.147726 19.12 0.0844739C17.6747 0.0158646 17.2159 0 13.5501 0C9.88437 0 9.42553 0.0158646 7.98556 0.079117C6.55094 0.142369 5.56466 0.37457 4.71024 0.706696C3.80287 1.04954 2.99068 1.57698 2.31551 2.26802C1.62983 2.94319 1.09723 3.76074 0.759538 4.6574C0.427206 5.51718 0.195212 6.4981 0.131959 7.93272C0.0633499 9.37805 0.0474854 9.83688 0.0474854 13.5026C0.0474854 17.1684 0.0633499 17.6272 0.126602 19.0672C0.189855 20.5018 0.422055 21.4881 0.754388 22.3427C1.09723 23.2499 1.62983 24.0621 2.31551 24.7373C2.99068 25.4229 3.80822 25.9557 4.70488 26.2932C5.56466 26.6256 6.54559 26.8575 7.98041 26.9208C9.42017 26.9843 9.87922 26.9999 13.545 26.9999C17.2107 26.9999 17.6696 26.9843 19.1095 26.9208C20.5441 26.8575 21.5304 26.6256 22.3849 26.2932C24.1994 25.5917 25.634 24.1571 26.3356 22.3427C26.6677 21.4829 26.8999 20.5018 26.9631 19.0672C27.0264 17.6272 27.0423 17.1684 27.0423 13.5026C27.0423 9.83688 27.0369 9.37805 26.9736 7.93807ZM24.5422 18.9617C24.4841 20.2803 24.2626 20.9924 24.078 21.4671C23.6244 22.6433 22.6908 23.5769 21.5146 24.0306C21.0399 24.2152 20.3227 24.4367 19.0092 24.4945C17.5851 24.558 17.158 24.5737 13.5555 24.5737C9.95298 24.5737 9.52051 24.558 8.10156 24.4945C6.78294 24.4367 6.07089 24.2152 5.59618 24.0306C5.01084 23.8142 4.47804 23.4714 4.04557 23.0231C3.59724 22.5852 3.2544 22.0578 3.03807 21.4724C2.85346 20.9977 2.63197 20.2803 2.57408 18.9671C2.51062 17.543 2.49496 17.1156 2.49496 13.5131C2.49496 9.91064 2.51062 9.47818 2.57408 8.05943C2.63197 6.74081 2.85346 6.02876 3.03807 5.55406C3.2544 4.96851 3.59724 4.43591 4.05093 4.00324C4.48855 3.55491 5.01599 3.21207 5.60154 2.99594C6.07624 2.81133 6.79365 2.58985 8.10691 2.53174C9.53102 2.46849 9.95833 2.45263 13.5606 2.45263C17.1685 2.45263 17.5956 2.46849 19.0146 2.53174C20.3332 2.58985 21.0452 2.81133 21.5199 2.99594C22.1053 3.21207 22.6381 3.55491 23.0705 4.00324C23.5189 4.44106 23.8617 4.96851 24.078 5.55406C24.2626 6.02876 24.4841 6.74596 24.5422 8.05943C24.6055 9.48353 24.6214 9.91064 24.6214 13.5131C24.6214 17.1156 24.6055 17.5376 24.5422 18.9617Z" fill="#B0B0B0"/>
                                    <path d="M13.5501 6.56677C9.72092 6.56677 6.61414 9.67335 6.61414 13.5027C6.61414 17.332 9.72092 20.4386 13.5501 20.4386C17.3794 20.4386 20.486 17.332 20.486 13.5027C20.486 9.67335 17.3794 6.56677 13.5501 6.56677ZM13.5501 18.0019C11.0659 18.0019 9.0509 15.9871 9.0509 13.5027C9.0509 11.0183 11.0659 9.00354 13.5501 9.00354C16.0344 9.00354 18.0492 11.0183 18.0492 13.5027C18.0492 15.9871 16.0344 18.0019 13.5501 18.0019Z" fill="#B0B0B0"/>
                                    <path d="M22.3796 6.29244C22.3796 7.18663 21.6546 7.91166 20.7602 7.91166C19.866 7.91166 19.141 7.18663 19.141 6.29244C19.141 5.39805 19.866 4.67322 20.7602 4.67322C21.6546 4.67322 22.3796 5.39805 22.3796 6.29244Z" fill="#B0B0B0"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_358_58">
                                        <rect width="27" height="27" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                        <a href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                                <g clip-path="url(#clip0_358_62)">
                                    <path d="M17.9967 4.48312H20.4616V0.190125C20.0363 0.131625 18.5738 0 16.8706 0C13.3167 0 10.8822 2.23537 10.8822 6.34387V10.125H6.96045V14.9242H10.8822V27H15.6904V14.9254H19.4536L20.0509 10.1261H15.6893V6.81975C15.6904 5.43262 16.0639 4.48312 17.9967 4.48312Z" fill="#B0B0B0"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_358_62">
                                        <rect width="27" height="27" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                    </div>
                    <div class="contacts-section-telegram-link-btn">
                        <button>


                            <div class="footer-contact-info">
                                <?php
                                $telegram_link = get_theme_mod('telegram_link');

                                if ($telegram_link) {
                                    echo '<p>Telegram: <a href="' . esc_url($telegram_link) . '">' . esc_html($telegram_link) . '</a></p>';
                                }
                                ?>
                            </div>

                            Получить локацию в телеграм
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
                        </button>
                    </div>
                    <div class="contacts-section-telegram-link-btn-mobile">
                        <button>
                            Получить локацию в телеграм
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M9.45734 14.7613L9.31334 14.724L20.1333 11.8667L17.3147 22.6667L15.0227 16.972L9.45734 14.7613ZM32 16C32 19.1645 31.0616 22.2579 29.3035 24.8891C27.5454 27.5203 25.0466 29.5711 22.1229 30.7821C19.1993 31.9931 15.9823 32.3099 12.8786 31.6926C9.77487 31.0752 6.92394 29.5514 4.6863 27.3137C2.44866 25.0761 0.924806 22.2251 0.307443 19.1214C-0.309921 16.0177 0.00693258 12.8007 1.21793 9.87707C2.42894 6.95345 4.4797 4.45459 7.11088 2.69649C9.74207 0.938384 12.8355 0 16 0C20.2421 0.00458811 24.3091 1.69177 27.3087 4.69136C30.3082 7.69095 31.9954 11.7579 32 16ZM23.8667 8.13333L8.61467 12.1507C8.05396 12.3034 7.55924 12.6368 7.20709 13.0991C6.85494 13.5614 6.665 14.1269 6.66667 14.708C6.65318 15.2687 6.82183 15.8187 7.14732 16.2754C7.47282 16.7322 7.93761 17.0711 8.47201 17.2413L12.9773 19.0307L14.776 23.484C14.9457 24.0233 15.2839 24.4939 15.7408 24.8267C16.1977 25.1596 16.7494 25.3372 17.3147 25.3333H17.3333C17.918 25.3333 18.4862 25.14 18.9497 24.7836C19.4131 24.4272 19.7458 23.9277 19.896 23.3627L23.8667 8.13333Z" fill="white"/>
                            </svg>
                        </button>
                    </div>
                    <p class="contacts-section-rights">
                        © 2023 «OOO Bravo» Все права защищены
                    </p>
                    <p class="contacts-section-developed-by">
                        <a href="#">⚡ Разработано iCORP </a>
                    </p>
                </div>
                <div class="col-md-6 contacts-section-info-r">
                    <p class="contacts-section-paragraph">
                        Наша <span>команда профессионалов</span> всегда готова помочь вам с выбором и оформлением заказа. Мы ценим ваши потребности и готовы предоставить всю необходимую информацию о наших товарах и услугах.
                    </p>
                    <p class="contacts-section-form-title">Форма обратной связи</p>
                    <form class="form-horizontal" action="/action_page.php">
                        <div class="form-group">
                            <div class="">
                                <input type="email" class="form-control contacts-section-form-name" id="email" placeholder="Ваше имя" name="email">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="">
                                <input type="password" class="form-control contacts-section-form-phone" id="phone" placeholder="Номер телефона" name="pwd">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="">
                                <textarea class="form-control contacts-section-form-comment" id="comment" placeholder="Комментарий (не обязательно)" rows="3"></textarea>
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
                        <a href="#">⚡ Разработано iCORP </a>
                    </p>


                </div>
            </div>
        </div>
    </section>



<?php
get_sidebar();
get_footer();
