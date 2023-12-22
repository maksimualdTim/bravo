<?php
get_header();
/* @var WP_Term $service*/
/* @var WP_Term | null $children_service*/
?>
<!-- Path -->
<div class="container services-paths-container">
    <div class="row align-items-center">
        <nav class="list-unstyled d-flex align-items-center">
            <li class="services-path-one"><a href="<?=home_url()?>">Главная</a></li>
            <li class="services-path-two">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 12 12" fill="none">
                    <g opacity="0.4">
                        <path d="M7.69966 4.94003L5.40466 2.64503C5.31098 2.5519 5.18425 2.49963 5.05216 2.49963C4.92006 2.49963 4.79334 2.5519 4.69966 2.64503C4.65279 2.69151 4.6156 2.74681 4.59021 2.80774C4.56483 2.86867 4.55176 2.93402 4.55176 3.00003C4.55176 3.06604 4.56483 3.13139 4.59021 3.19232C4.6156 3.25325 4.65279 3.30855 4.69966 3.35503L6.99966 5.64503C7.04652 5.69151 7.08372 5.74681 7.1091 5.80774C7.13449 5.86867 7.14756 5.93402 7.14756 6.00003C7.14756 6.06604 7.13449 6.13139 7.1091 6.19232C7.08372 6.25325 7.04652 6.30855 6.99966 6.35503L4.69966 8.64503C4.60551 8.73852 4.55235 8.86558 4.55188 8.99826C4.55141 9.13094 4.60367 9.25838 4.69716 9.35253C4.79065 9.44668 4.91771 9.49984 5.05039 9.50031C5.18307 9.50078 5.31051 9.44852 5.40466 9.35503L7.69966 7.06003C7.98056 6.77878 8.13834 6.39753 8.13834 6.00003C8.13834 5.60253 7.98056 5.22128 7.69966 4.94003Z" fill="black"></path>
                    </g>
                </svg>
                Все проекты
            </li>
        </nav>
    </div>
</div>
<!--Header-->
<section class="service-header">
        <div class="container service-header-container">
            <h1 class="service-header-title"><?=$service->name?></h1>
            <div class="service-header-carousel">
                <div class="carousel-container col-12">

                    <div class="slides">
                    <?php
                        $slides = get_field('gallery', $service);
                        foreach ($slides as $slide):
                    ?>
                        <div class="slide">
                        	<img src="<?=$slide['url']?>" alt="slide">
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

            <div class="service-header-slider">

            </div>
            <div class="service-header-description">
                <p class="service-header-description-title">
                    Описание
                </p>
                <div class="service-header-description-paragraph">
					<?=get_field('description_full', $service)?>
                </div>
            </div>
            <div class="service-header-buttons">
                <button class="service-header-button first"><a href="">Запросить КП</a></button>
                <button class="service-header-button second"><a href="">Связаться с проект менеджером</a></button>
            </div>
        </div>
</section>


<!--Offers-->
<section class="service-offers">
    <div class="container service-offers-container">
        <h2 class="service-offers">Предложения</h2>

       <div>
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

           <!--Main slider-->
           <div class="slider-container">
               <div class="slider">
                   <div class="slider-items">
                       <div class="item offers-card" >

                       <div class="offers-card-top">
                                   <div class="offers-card-top-left">
                                       <span>Chevrolet</span>
                                       <h5 class="offers-card-top-title">
                                           Рекламный пилон
                                       </h5>
                                       <div class="offers-card-top-left-img"></div>
                                       <p class="offers-card-top-description">
                                           Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                       </p>
                                   </div>
                                   <div class="offers-card-top-right">
                                       <img src="img/projects-card.png" alt="">
                                   </div>
                               </div>
                               <div class="offers-card-characteristics">
                                   <p class="offers-card-characteristics-title">Характеристики</p>
                                   <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                       Толщина панели: 30/38 мм текст для описания характеристики
                                       Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                       Материал: Стекло, металл</p>
                               </div>
                               <div class="offers-card-order">
                                   <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                                   <div class="">
                                       <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                       <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                                   </div>
                               </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                       <div class="item offers-card" >

                           <div class="offers-card-top">
                               <div class="offers-card-top-left">
                                   <span>Chevrolet</span>
                                   <h5 class="offers-card-top-title">
                                       Рекламный пилон
                                   </h5>
                                   <div class="offers-card-top-left-img"></div>
                                   <p class="offers-card-top-description">
                                       Конструкция представляет собой рекламную стелу высотой 3 м, предназначена для размещения рекламной или навигационной информации.
                                   </p>
                               </div>
                               <div class="offers-card-top-right">
                                   <img src="img/projects-card.png" alt="">
                               </div>
                           </div>
                           <div class="offers-card-characteristics">
                               <p class="offers-card-characteristics-title">Характеристики</p>
                               <p class="offers-card-characteristics-paragraph">Размер: 6 × 2 м <br>
                                   Толщина панели: 30/38 мм текст для описания характеристики
                                   Вес системы: 29–35 кг/м2 (без покрытия) текст для очень длинного описания
                                   Материал: Стекло, металл</p>
                           </div>
                           <div class="offers-card-order">
                               <button class="offers-card-order-btn"><a href=""></a>Заказать</button>
                               <div class="">
                                   <p class="offers-card-order-amount">Минимальное количество: <span>3</span></p>
                                   <p class="offers-card-order-price">Стоимость:  <span>от 15 000 000 сум</span></p>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>



    </div>
</section>




<!--Projects-->
<section class="projects-slider">
    <div class="container">
        <p class="projects-slider-sub-title">Меблировка</p>
        <h3 class="projects-section-title">Проекты</h3>


        <div>
            <div class="cards-carousel-btn-container">
                <button class="cards-carousel-btn projects-slider-btn-left">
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
                <button class="cards-carousel-btn  projects-slider-btn-right">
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

            <!--Main slider-->
            <div class="projects-slider-container">
                <div class=" projects-slider-inner">
                    <div class=" projects-slider-items">
                        <div class="projects-item offers-card" >
                                <img src="img/chevrolet.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/jetour.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/holiday.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/hikvision.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/chevrolet.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/jetour.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/holiday.png" alt="">
                        </div>
                        <div class="projects-item offers-card" >
                            <img src="img/hikvision.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php 
get_footer();