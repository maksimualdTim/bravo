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
$telegram_link = get_theme_mod('telegram_link');
$catalog_link = get_page_link(95);
$all_projects_link = get_page_link(104);

$slider_text = get_post(1);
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
                        <div class="description-right-paragraph">
                        	<?=$slider_text->post_content?>
                        </div>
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
                	<?php
                	   $slides = get_posts([
                	       'post_type' => 'sliders'
                	   ]);
                	   foreach ($slides as $slide):
                	?>
                        <div class="carousel-item">
                            <img src="<?=get_the_post_thumbnail_url($slide)?>" class="d-block w-100" alt="...">
                        </div>
                	<?php endforeach;?>
                </div>

            </div>
        </div>
    </section>

    <!--Carousel-->
    <section class="carousel-section">
        <div class="container">
                <div class="container service-header-container">

                    <div class="service-header-carousel">
                        <div class="carousel-container col-12">
                            <div class="slides">
                                <?php foreach ($slides as $slide):?>
                                    <div class="carousel-item active" data-bs-interval="10000">
                                        <img src="<?=get_the_post_thumbnail_url($slide)?>" class="d-block w-100 main-page-carousel-img" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5><?=$slide->post_title?></h5>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                                <!-- Add more slides as needed -->
                            </div>
                            <div class="numeric-indicators">
                                <span class="current-slide">1</span> <span>/</span> <span class="total-slides">3</span>
                            </div>
                            <div class="carousel-btn">
                                <button class="prev-slide">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
                                        <g clip-path="url(#clip0_507_124)">
                                            <path d="M47 23.5C47 18.8521 45.6218 14.3087 43.0395 10.4441C40.4573 6.57955 36.7871 3.5675 32.4931 1.78884C28.199 0.010176 23.4739 -0.455202 18.9154 0.451551C14.3568 1.3583 10.1695 3.59646 6.88299 6.88299C3.59646 10.1695 1.3583 14.3568 0.451544 18.9154C-0.455206 23.4739 0.0101716 28.199 1.78883 32.4931C3.56749 36.7871 6.57954 40.4573 10.4441 43.0395C14.3087 45.6217 18.8521 47 23.5 47C29.7305 46.9933 35.7039 44.5152 40.1096 40.1096C44.5152 35.7039 46.9933 29.7305 47 23.5ZM16.8143 26.2691C16.08 25.5346 15.6675 24.5386 15.6675 23.5C15.6675 22.4614 16.08 21.4654 16.8143 20.7309L25.9655 11.5796L28.7346 14.3487L19.5833 23.5L28.809 32.7277L26.0458 35.4967L16.8143 26.2691Z" fill="white"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_507_124">
                                                <rect width="47" height="47" fill="white" transform="translate(47 47) rotate(-180)"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                                <button class="next-slide">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
                                        <path d="M0 23.5C0 28.1479 1.37825 32.6913 3.96046 36.5559C6.54268 40.4205 10.2129 43.4325 14.5069 45.2112C18.801 46.9898 23.5261 47.4552 28.0846 46.5485C32.6432 45.6417 36.8305 43.4035 40.117 40.117C43.4035 36.8305 45.6417 32.6432 46.5485 28.0846C47.4552 23.5261 46.9898 18.801 45.2112 14.5069C43.4325 10.2129 40.4205 6.54268 36.5559 3.96046C32.6913 1.37825 28.1479 0 23.5 0C17.2695 0.00673878 11.2961 2.48479 6.89043 6.89043C2.48479 11.2961 0.00673878 17.2695 0 23.5ZM30.1857 20.7309C30.92 21.4654 31.3325 22.4614 31.3325 23.5C31.3325 24.5386 30.92 25.5346 30.1857 26.2691L21.0345 35.4204L18.2654 32.6513L27.4167 23.5L18.191 14.2723L20.9542 11.5033L30.1857 20.7309Z" fill="white"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="indicators"></div>
                        </div>
                    </div>

                    <!--Play button-->
                    <div class="carousel-play-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="32" viewBox="0 0 24 32" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M24 15.9422L0 31.513V0.607788L24 15.9422Z" fill="white" fill-opacity="0.3"/>
                        </svg>
                    </div>


                    <!--Bottom left buttons-->
                    <a href="<?=$catalog_link?>" class="carousel-btn-bl-l">
                        Перейти в каталог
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
                    </a>
                    <a href="<?=$telegram_link?>" class="carousel-btn-bl-r">
                        Получить локацию в телеграм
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
                    </a>

                </div>
        </div>
    </section>

    <!--Infinity carousel-->
    <div class="carousel-container">
        <div class="container">
            <div class="description-mobile-buttons">
                
					<a class="description-mobile-button-t" href="<?=$catalog_link?>">
                    	Перейти в каталог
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
					</a>

                    <a class="description-mobile-button-b" href="<?=$telegram_link?>">
                        Получить локацию в телеграм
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
                    </a>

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
                        	<?php
                        	   $clients = get_posts([
                        	       'post_type' => 'our_clients',
                        	       'posts_per_page' => -1
                        	   ]);
                        	   foreach ($clients as $client):
                        	?>
                                <div class="infinity-item">
                                    <img src="<?=get_the_post_thumbnail_url($client)?>" alt="">
                                </div>
                        	<?php endforeach;?>
                        </div>
                        <div aria-hidden="true" class="infinity-items marquee">
                        	<?php foreach ($clients as $client):?>
                                <div class="infinity-item">
                                    <img src="<?=get_the_post_thumbnail_url($client)?>" alt="">
                                </div>
                        	<?php endforeach;?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="infinity-carousel-link">
                <a href="<?=$all_projects_link?>">Перейти к проектам →</a>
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
                    	<?php
                    	   $products = get_posts([
                    	       'meta_key' => 'popular',
                    	       'post_type' => 'product',
                    	       'posts_per_page' => -1,
                    	       'meta_value' => true,
                    	   ]);
                    	   foreach ($products as $product) {
                    	       require 'templates/product_card.php';
                    	   }
                    	   ?>
                    </div>
                </div>
            </div>

            <!--Mobile slider-->
            <div class="carousel-card-container">
            <?php
            foreach ($products as $product) {
                require 'templates/product_card.php';
            }
                ?>
            </div>

            <div class="infinity-carousel-link">
                <a href="<?=$catalog_link?>">Перейти к каталогу →</a>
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
<?php
get_sidebar();
get_footer();
