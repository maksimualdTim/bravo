<?php
get_header();
// Get the product ID for the current post
$product_id = get_the_ID();

// Get the WooCommerce product object
$product = wc_get_product($product_id);
?>
<!--Path-->

<div class="container">
    <div class="row paths-container">
        <div class="col-7 ">
            <ul class="paths-list">
                <li class="d-flex">
                    <p class="m-0">Каталог</p>
                </li>
                <li class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <g opacity="0.4">
                            <path d="M7.69966 4.94003L5.40466 2.64503C5.31098 2.5519 5.18425 2.49963 5.05216 2.49963C4.92006 2.49963 4.79334 2.5519 4.69966 2.64503C4.65279 2.69151 4.6156 2.74681 4.59021 2.80774C4.56483 2.86867 4.55176 2.93402 4.55176 3.00003C4.55176 3.06604 4.56483 3.13139 4.59021 3.19232C4.6156 3.25325 4.65279 3.30855 4.69966 3.35503L6.99966 5.64503C7.04652 5.69151 7.08372 5.74681 7.1091 5.80774C7.13449 5.86867 7.14756 5.93402 7.14756 6.00003C7.14756 6.06604 7.13449 6.13139 7.1091 6.19232C7.08372 6.25325 7.04652 6.30855 6.99966 6.35503L4.69966 8.64503C4.60551 8.73852 4.55235 8.86558 4.55188 8.99826C4.55141 9.13094 4.60367 9.25838 4.69716 9.35253C4.79065 9.44668 4.91771 9.49984 5.05039 9.50031C5.18307 9.50078 5.31051 9.44852 5.40466 9.35503L7.69966 7.06003C7.98056 6.77878 8.13834 6.39753 8.13834 6.00003C8.13834 5.60253 7.98056 5.22128 7.69966 4.94003Z" fill="black"/>
                        </g>
                    </svg>
                    <p class="m-0">Мягкая мебель </p>

                </li>
                <li class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <g opacity="0.4">
                            <path d="M7.69966 4.94003L5.40466 2.64503C5.31098 2.5519 5.18425 2.49963 5.05216 2.49963C4.92006 2.49963 4.79334 2.5519 4.69966 2.64503C4.65279 2.69151 4.6156 2.74681 4.59021 2.80774C4.56483 2.86867 4.55176 2.93402 4.55176 3.00003C4.55176 3.06604 4.56483 3.13139 4.59021 3.19232C4.6156 3.25325 4.65279 3.30855 4.69966 3.35503L6.99966 5.64503C7.04652 5.69151 7.08372 5.74681 7.1091 5.80774C7.13449 5.86867 7.14756 5.93402 7.14756 6.00003C7.14756 6.06604 7.13449 6.13139 7.1091 6.19232C7.08372 6.25325 7.04652 6.30855 6.99966 6.35503L4.69966 8.64503C4.60551 8.73852 4.55235 8.86558 4.55188 8.99826C4.55141 9.13094 4.60367 9.25838 4.69716 9.35253C4.79065 9.44668 4.91771 9.49984 5.05039 9.50031C5.18307 9.50078 5.31051 9.44852 5.40466 9.35503L7.69966 7.06003C7.98056 6.77878 8.13834 6.39753 8.13834 6.00003C8.13834 5.60253 7.98056 5.22128 7.69966 4.94003Z" fill="black"/>
                        </g>
                    </svg>
                    <p class="m-0"><?=$product->get_name()?></p>

                </li>
            </ul>
        </div>
    </div>
</div>

<section class="products-carousel-section">
    <div class="container ">
        <div class="product-container">
            <div class="col-7 product-left">
                <div class="products-image-slider">
                    <!-- main images -->

                    <div class="container">
                        <div class="sliders">
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                        </div>
                        <!-- secondary slider -->
                        <div class="sliders-two">
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img " src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                            <div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div><div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div><div class="slider-block">
                                <div class="slider-wrapper"><img class="slider-wrapper-img" src="img/product-card.png" alt=""></div>
                            </div>
                        </div>
                    </div>
                    <div class="is-available-p">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                            <circle cx="5" cy="5" r="5" fill="#0DB990"/>
                        </svg>
                        <p> Есть в наличии</p>
                    </div>
                </div>
            </div>
            <div class="col-5 product-right">
                <h2 class="product-title"><?php the_title()?></h2>
                <p class="product-type">Мягкая мебель </p>
                <p class="product-price"><?=str_replace('.00', '', number_format($product->get_price(), 2, '.', ' '));?> сум</p>
                <p class="product-description">Модель мягкой мебели WeWorth S2052br </br> Исполнен в серых тонах</p>
                <button class="product-button">
                    Добавить в корзину
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <g clip-path="url(#clip0_640_237)">
                            <path d="M17.0347 3.05775C16.8238 2.80458 16.5597 2.60096 16.2612 2.46136C15.9626 2.32176 15.637 2.2496 15.3075 2.25H3.1815L3.15 1.98675C3.08554 1.43956 2.82254 0.935049 2.41087 0.568858C1.9992 0.202667 1.46747 0.000256345 0.9165 0L0.75 0C0.551088 0 0.360322 0.0790176 0.21967 0.21967C0.0790176 0.360322 0 0.551088 0 0.75C0 0.948912 0.0790176 1.13968 0.21967 1.28033C0.360322 1.42098 0.551088 1.5 0.75 1.5H0.9165C1.1002 1.50002 1.2775 1.56747 1.41478 1.68954C1.55206 1.81161 1.63976 1.97981 1.66125 2.16225L2.69325 10.9373C2.80039 11.8498 3.23886 12.6913 3.92543 13.302C4.612 13.9127 5.49889 14.25 6.41775 14.25H14.25C14.4489 14.25 14.6397 14.171 14.7803 14.0303C14.921 13.8897 15 13.6989 15 13.5C15 13.3011 14.921 13.1103 14.7803 12.9697C14.6397 12.829 14.4489 12.75 14.25 12.75H6.41775C5.95354 12.7487 5.5011 12.6038 5.12245 12.3353C4.7438 12.0668 4.45749 11.6877 4.30275 11.25H13.2428C14.122 11.2501 14.9733 10.9412 15.6479 10.3773C16.3225 9.81348 16.7775 9.03052 16.9335 8.16525L17.5223 4.89975C17.581 4.57576 17.5678 4.2428 17.4836 3.92448C17.3993 3.60616 17.2461 3.31026 17.0347 3.05775ZM16.05 4.6335L15.4605 7.899C15.3668 8.41875 15.0934 8.889 14.6879 9.2274C14.2824 9.5658 13.7709 9.7508 13.2428 9.75H4.06425L3.3585 3.75H15.3075C15.4177 3.74934 15.5266 3.77297 15.6267 3.81919C15.7267 3.86542 15.8153 3.93311 15.8861 4.01746C15.957 4.1018 16.0085 4.20073 16.0368 4.3072C16.0651 4.41368 16.0696 4.52508 16.05 4.6335Z" fill="white" fill-opacity="0.85"/>
                            <path d="M5.25 18.0001C6.07843 18.0001 6.75 17.3285 6.75 16.5001C6.75 15.6716 6.07843 15.0001 5.25 15.0001C4.42157 15.0001 3.75 15.6716 3.75 16.5001C3.75 17.3285 4.42157 18.0001 5.25 18.0001Z" fill="white" fill-opacity="0.85"/>
                            <path d="M12.75 18C13.5784 18 14.25 17.3284 14.25 16.5C14.25 15.6716 13.5784 15 12.75 15C11.9216 15 11.25 15.6716 11.25 16.5C11.25 17.3284 11.9216 18 12.75 18Z" fill="white" fill-opacity="0.85"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_640_237">
                                <rect width="18" height="18" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <a class="product-politics" href="<?=get_page_link(9)?>">Политика возврата</a>
<!--                Characteristics-->
                <div class="product-characteristics-container">

                    <div class="">
                        <div class="accordion-header product-characteristics" onclick="rotateAndToggle(1)">
                            <p>Характеристики</p>
                            <svg class="characteristics-arr toggle-btn" id="characteristics-arr" xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
                                <path d="M9.05707 7.91952L4.84957 12.127C4.67884 12.2988 4.58301 12.5311 4.58301 12.7733C4.58301 13.0154 4.67884 13.2478 4.84957 13.4195C4.93478 13.5054 5.03617 13.5736 5.14787 13.6202C5.25958 13.6667 5.37939 13.6907 5.5004 13.6907C5.62141 13.6907 5.74123 13.6667 5.85293 13.6202C5.96463 13.5736 6.06602 13.5054 6.15123 13.4195L10.3496 9.20286C10.4348 9.11694 10.5362 9.04875 10.6479 9.00221C10.7596 8.95567 10.8794 8.93171 11.0004 8.93171C11.1214 8.93171 11.2412 8.95567 11.3529 9.00221C11.4646 9.04875 11.566 9.11694 11.6512 9.20286L15.8496 13.4195C16.021 13.5921 16.2539 13.6896 16.4972 13.6905C16.7404 13.6913 16.974 13.5955 17.1467 13.4241C17.3193 13.2527 17.4167 13.0198 17.4176 12.7765C17.4184 12.5333 17.3226 12.2996 17.1512 12.127L12.9437 7.91952C12.4281 7.40454 11.7292 7.11528 11.0004 7.11528C10.2716 7.11528 9.57269 7.40454 9.05707 7.91952Z" fill="black" fill-opacity="0.5"/>
                            </svg>
                        </div>
                        <div class="accordion-content product-characteristics-atr" id="content1">
                            <ul class="product-characteristics-atr-list">
                                <li class="product-characteristics-item">Производство:</li>
                                <li class="product-characteristics-item">Материал:</li>
                                <li class="product-characteristics-item">Размер дивана:</li>
                                <li class="product-characteristics-item">Размер кресла:</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Add more sections as needed -->
                </div>
            </div>
        </div>
    </div>
</section>

<!--Recommendations carousel-->
<section class="cards-carousel">
    <div class="container">
        <div class="card-carousel-top-container">
            <div class="card-carousel-title-container">
                <h3 class="cards-carousel-title">Рекомендации</h3>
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
</section>
<?php
get_footer('catalog');