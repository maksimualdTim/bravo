<?php
get_header();
/* @var WP_Post $project*/
$project = get_queried_object();

$services = get_the_terms($project, 'services');
?>

<!--Path-->

<div class="container services-paths-container">
    <div class="row align-items-center">
        <nav class="list-unstyled d-flex align-items-center">
            <li class="services-path-one">Главная</li>
            <li class="services-path-two">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 12 12" fill="none">
                    <g opacity="0.4">
                        <path d="M7.69966 4.94003L5.40466 2.64503C5.31098 2.5519 5.18425 2.49963 5.05216 2.49963C4.92006 2.49963 4.79334 2.5519 4.69966 2.64503C4.65279 2.69151 4.6156 2.74681 4.59021 2.80774C4.56483 2.86867 4.55176 2.93402 4.55176 3.00003C4.55176 3.06604 4.56483 3.13139 4.59021 3.19232C4.6156 3.25325 4.65279 3.30855 4.69966 3.35503L6.99966 5.64503C7.04652 5.69151 7.08372 5.74681 7.1091 5.80774C7.13449 5.86867 7.14756 5.93402 7.14756 6.00003C7.14756 6.06604 7.13449 6.13139 7.1091 6.19232C7.08372 6.25325 7.04652 6.30855 6.99966 6.35503L4.69966 8.64503C4.60551 8.73852 4.55235 8.86558 4.55188 8.99826C4.55141 9.13094 4.60367 9.25838 4.69716 9.35253C4.79065 9.44668 4.91771 9.49984 5.05039 9.50031C5.18307 9.50078 5.31051 9.44852 5.40466 9.35503L7.69966 7.06003C7.98056 6.77878 8.13834 6.39753 8.13834 6.00003C8.13834 5.60253 7.98056 5.22128 7.69966 4.94003Z" fill="black"/>
                    </g>
                </svg>
                Все проекты
            </li>
        </nav>
    </div>
</div>

<!--Header-->
<section class="projects-header">
    <div class="container">
        <div class="header-container">
            <div class="header-left">
                <div class="header-mobile-mobile-title">
                    <img src="img/chevrolet-logo.png" alt="">
                    <h2 class="header-left-title"><?=$project->post_title?></h2>
                    <p class="header-left-sub-title">Автосалон</p>
                </div>
                <div class="provided-services-container">
                    <p class="provided-services-title">Оказанные услуги:</p>
                    <div class="provided-services">
                    	<?php
                    	   foreach ($services as $service):
                    	?>
                    	<a href="<?=get_term_link($service, 'services')?>"><?=$service->name?></a>
                    	<?php endforeach;?>
                    </div>
                </div>

            </div>
            <div class="header-right">
                <div class="header-right-mobile-title">
                    <img src="img/chevrolet-logo.png" alt="">
                    <h2 class="header-left-title"><?=$project->post_title?></h2>
                    <p class="header-left-sub-title">Автосалон</p>
                </div>
                <div class="products-image-slider">
                    <!-- main images -->

                    <div class="container">
                        <div class="sliders">
                        	<?php $imgs = get_field('gallery', $project);?>
                        	<?php foreach ($imgs as $img):?>
                                <div class="slider-block">
                                    <div class="slider-wrapper"><img class="slider-wrapper-img" src="<?=$img?>" alt=""></div>
                                </div>
                        	<?php endforeach;?>
                        </div>
                        <!-- secondary slider -->
                        <div class="sliders-two">
                        	<?php foreach ($imgs as $img):?>
                                <div class="slider-block">
                                    <div class="slider-wrapper"><img class="slider-wrapper-img" src="<?=$img?>" alt=""></div>
                                </div>
                        	<?php endforeach;?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--Description-->
<section class="project-description">
    <div class="container">
        <h3 class="description-title">Описание проекта</h3>
        <div class="description-paragraph-container">
			<?=$project->post_content?>
        </div>
    </div>
</section>

<!--Offers-->
<section class="offers">
    <div class="container">
        <h3 class="offers-title">Предложения</h3>
        <div class="offers-cards-container">

            <div class="offers-card">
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
            <div class="offers-card">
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
            <div class="offers-card">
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
            <div class="offers-card">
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
            <div class="offers-card">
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
            <div class="offers-card">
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
</section>

<?php
get_footer();