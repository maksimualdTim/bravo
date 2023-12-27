<?php
get_header();
$all_services_page_url = get_permalink(2);
$all_projects_page_url = get_permalink(37);
$cp_offer = get_permalink(39);
?>

<div class="why-is-this-container-exists">
    <!--Header-->
    <div class="container production-header" >
        <div class="row">
            <div class="col-6 header-left-container">
                <div>
                    <p class="header-left-container-paragraph">PRODUCTION</p>
                    <h1 class="header-left-container-title">Мебельное <span>производство</span></h1>
                    <hr class="header-left-container-hr">
                    <p class="header-left-container-description">
                        Производство <span class="red">Bravo</span> оснащено передовым оборудованием, что позволяет нам гарантировать надёжность и высокое качество нашей продукции, соответствующее <span class="dark">мировым стандартам.</span>
                    </p>
                    <div class="header-left-container-buttons">
                        <a class="request request-top commercial-link" href="<?=$cp_offer?>" style="color: #fff;">Запросить КП</a>
                        <a class="call call-top" href="<?=get_theme_mod('telegram_link');?>">Связаться с проект менеджером</a>
                    </div>
                </div>
            </div>
            <div class="col-6 header-right-container">
                <div class="header-right-container-inner">
                    <div class="header-right-container-img">
                        <img src="<?=get_template_directory_uri()?>/assets/img/Rectangle.png">
                    </div>
                </div>
                <div class="header-right-container-buttons">
                    <button class="skill">
                        <p class="first-paragraph">17+  |</p>
                        <p class="second-paragraph">Лет </br>на рынке</p>
                    </button>
                    <a class="showroom" href="#">
                        <p class="go-to-showroom">Перейти <br> в шоурум</p>
                        <div class="showroom-svg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M29.3333 12.0667V8.66671C29.3333 4.62271 26.044 1.33337 22 1.33337H10C5.956 1.33337 2.66667 4.62271 2.66667 8.66671V12.0667C1.14667 12.376 0 13.7227 0 15.3334V22C0 24.076 1.06 25.9094 2.66667 26.9867V30C2.66667 30.368 2.96533 30.6667 3.33333 30.6667C3.70133 30.6667 4 30.368 4 30V27.6574C4.62533 27.8787 5.29867 28 6 28H26C26.7013 28 27.3747 27.8787 28 27.6574V30C28 30.368 28.2987 30.6667 28.6667 30.6667C29.0347 30.6667 29.3333 30.368 29.3333 30V26.9867C30.94 25.9094 32 24.076 32 22V15.3334C32 13.724 30.8533 12.3774 29.3333 12.0667ZM10 2.66671H22C25.308 2.66671 28 5.35871 28 8.66671V12.0667C26.48 12.376 25.3333 13.7227 25.3333 15.3334V20H6.66667V15.3334C6.66667 13.724 5.52 12.3774 4 12.0667V8.66671C4 5.35871 6.692 2.66671 10 2.66671ZM30.6667 22C30.6667 24.5734 28.5733 26.6667 26 26.6667H6C3.42667 26.6667 1.33333 24.5734 1.33333 22V15.3334C1.33333 14.2307 2.23067 13.3334 3.33333 13.3334C4.436 13.3334 5.33333 14.2307 5.33333 15.3334V20.6667C5.33333 21.0347 5.632 21.3334 6 21.3334H26C26.368 21.3334 26.6667 21.0347 26.6667 20.6667V15.3334C26.6667 14.2307 27.564 13.3334 28.6667 13.3334C29.7693 13.3334 30.6667 14.2307 30.6667 15.3334V22Z" fill="white"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                <path d="M21.3244 9.38398C21.7525 9.80656 21.9945 10.3905 22 11.0001C21.9982 11.6032 21.7635 12.1881 21.3391 12.6189L17.7476 16.3598C17.6578 16.4533 17.5377 16.5001 17.4167 16.5001C17.3021 16.5001 17.1875 16.4579 17.0995 16.3717C16.9171 16.1976 16.9107 15.9061 17.0858 15.7236L20.6818 11.9781C20.8313 11.8269 20.9412 11.65 21.0072 11.4584H0.458333C0.205333 11.4584 0 11.2531 0 11.0001C0 10.7471 0.205333 10.5417 0.458333 10.5417H21.0017C20.933 10.3511 20.8221 10.1769 20.6736 10.0302L17.0482 6.31773C16.8713 6.13714 16.8749 5.84656 17.0564 5.66964C17.2379 5.49364 17.5276 5.49639 17.7045 5.67789L21.3235 9.38398H21.3244Z" fill="white"/>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!--Mobile Header-->
    <div class="mobile-header">
        <div class="container">
            <div class="header-right-container">
                <div class="header-right-container-inner">
                    <div class="header-right-container-buttons header-right-container-buttons-mobile">
                        <button class="skill">
                            <p class="first-paragraph">17+  |</p>
                            <p class="second-paragraph">Лет </br>на рынке</p>
                        </button>
                        <a class="showroom">
                            <p class="go-to-showroom">Перейти <br> в шоурум</p>
                            <div class="showroom-svg">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                    <path d="M29.3333 12.0667V8.66671C29.3333 4.62271 26.044 1.33337 22 1.33337H10C5.956 1.33337 2.66667 4.62271 2.66667 8.66671V12.0667C1.14667 12.376 0 13.7227 0 15.3334V22C0 24.076 1.06 25.9094 2.66667 26.9867V30C2.66667 30.368 2.96533 30.6667 3.33333 30.6667C3.70133 30.6667 4 30.368 4 30V27.6574C4.62533 27.8787 5.29867 28 6 28H26C26.7013 28 27.3747 27.8787 28 27.6574V30C28 30.368 28.2987 30.6667 28.6667 30.6667C29.0347 30.6667 29.3333 30.368 29.3333 30V26.9867C30.94 25.9094 32 24.076 32 22V15.3334C32 13.724 30.8533 12.3774 29.3333 12.0667ZM10 2.66671H22C25.308 2.66671 28 5.35871 28 8.66671V12.0667C26.48 12.376 25.3333 13.7227 25.3333 15.3334V20H6.66667V15.3334C6.66667 13.724 5.52 12.3774 4 12.0667V8.66671C4 5.35871 6.692 2.66671 10 2.66671ZM30.6667 22C30.6667 24.5734 28.5733 26.6667 26 26.6667H6C3.42667 26.6667 1.33333 24.5734 1.33333 22V15.3334C1.33333 14.2307 2.23067 13.3334 3.33333 13.3334C4.436 13.3334 5.33333 14.2307 5.33333 15.3334V20.6667C5.33333 21.0347 5.632 21.3334 6 21.3334H26C26.368 21.3334 26.6667 21.0347 26.6667 20.6667V15.3334C26.6667 14.2307 27.564 13.3334 28.6667 13.3334C29.7693 13.3334 30.6667 14.2307 30.6667 15.3334V22Z" fill="white"/>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                    <path d="M21.3244 9.38398C21.7525 9.80656 21.9945 10.3905 22 11.0001C21.9982 11.6032 21.7635 12.1881 21.3391 12.6189L17.7476 16.3598C17.6578 16.4533 17.5377 16.5001 17.4167 16.5001C17.3021 16.5001 17.1875 16.4579 17.0995 16.3717C16.9171 16.1976 16.9107 15.9061 17.0858 15.7236L20.6818 11.9781C20.8313 11.8269 20.9412 11.65 21.0072 11.4584H0.458333C0.205333 11.4584 0 11.2531 0 11.0001C0 10.7471 0.205333 10.5417 0.458333 10.5417H21.0017C20.933 10.3511 20.8221 10.1769 20.6736 10.0302L17.0482 6.31773C16.8713 6.13714 16.8749 5.84656 17.0564 5.66964C17.2379 5.49364 17.5276 5.49639 17.7045 5.67789L21.3235 9.38398H21.3244Z" fill="white"/>
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--Stages of work-->
    <section class="stages-of-work">
        <div class="container">
            <div class="stages-title-container d-flex align-items-center">
                <h3 class="stages-title">Этапность работ </h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none">
                    <ellipse cx="7.7356" cy="7" rx="7.26441" ry="7" fill="#E16551"/>
                </svg>
            </div>
            <div class="stages-under-title">
                <p>Наш процесс сотрудничества состоит из нескольких ключевых этапов, каждый из которых является важным аспектом для проведения работ.</p>
                <p>Наш комплексный подход позволяет нам учитывать желания и требования заказчика на каждом из этапов сотрудничества.</p>
            </div>
            <div class="stages-info-blog">
                <div class=" stages-info-blog-container">
                    <div>
                        <p class="stages-info-num">1.</p>
                        <h5 class="stages-info-title">Обсуждение</h5>
                    </div>
                    <p class="stages-info-paragraph"><span>Первый этап</span> — согласование деталей. Мы внимательно <br>выслушаем ваши требования, учтем предпочтения и пожелания.</p>
                </div>
                <div class=" stages-info-blog-container">
                    <div>
                        <p class="stages-info-num">2.</p>
                        <h5 class="stages-info-title">Составление ТЗ</h5>
                    </div>

                    <p class="stages-info-paragraph"><span>Первый этап</span> — согласование деталей. Мы внимательно <br>выслушаем ваши требования, учтем предпочтения и пожелания.</p>
                </div>

                <div class=" stages-info-blog-container">
                    <div>
                        <p class="stages-info-num">3.</p>
                        <h5 class="stages-info-title">Коммерческое</h5>
                    </div>

                    <p class="stages-info-paragraph"><span>Первый этап</span> — согласование деталей. Мы внимательно <br>выслушаем ваши требования, учтем предпочтения и пожелания.</p>
                </div>

                <div class=" stages-info-blog-container">
                    <div>
                        <p class="stages-info-num">4.</p>
                        <h5 class="stages-info-title">Договор</h5>
                    </div>
                    <p class="stages-info-paragraph"><span>Первый этап</span> — согласование деталей. Мы внимательно <br>выслушаем ваши требования, учтем предпочтения и пожелания.</p>
                </div>
            </div>

        </div>

    </section>


    <!--Our services-->
    <section class="our-services productions-services-section">
        <div class="container">
            <div class="our-services-title-container d-flex align-items-center">
                <h3 class="our-services-title">Наши услуги</span></h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none">
                    <ellipse cx="7.7356" cy="7" rx="7.26441" ry="7" fill="#E16551"/>
                </svg>
            </div>
            <div class="our-services-under-title">
                <p>Мы предлагаем комплексный подход, индивидуальный дизайн и высокое качество, обеспечивая <span> полный комплекс</span> услуг по производсвту мебели.</p>
                <p><span>Bravo</span> — это профессионализм, большой опыт, собственная фабрика, а также специализированная дизайн студия.</p>
            </div>
            <div class="our-services-cards">
                <?php
                $services = get_terms([
                    'taxonomy' => 'services',
                    'hide_empty' => false,
                    'parent' => 0,
                    'meta_key' => 'show_on_index',
                    'meta_value' => true
                ]);
                foreach ($services as $service):
                    ?>
                    <div class="our-services-card card" style="width: 18rem;">
                        <a href="<?=get_term_link($service->term_id, 'services');?>">
                            <?=getTermPreview($service)?>
                            <div class="card-body">
                                <h5 class="card-title"><?=$service->name?></h5>
                                <p class="card-text"><?=$service->description?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach;?>
                <div class=" card our-services-card-call-back" style="width: 18rem;">
                    <div class="our-services-card-call-back-tittle">
                        <p>Связаться </br>
                            с нами</p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="67" height="67" viewBox="0 0 243 243" fill="none">
                            <path d="M121.5 243C188.603 243 243 188.603 243 121.5C243 54.3974 188.603 0 121.5 0C54.3974 0 0 54.3974 0 121.5C0 188.603 54.3974 243 121.5 243Z" fill="white"/>
                            <mask id="mask0_1271_328" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="61" y="62" width="116" height="116">
                                <path d="M176.727 62.646H61.8547V177.519H176.727V62.646Z" fill="white"/>
                            </mask>
                            <g mask="url(#mask0_1271_328)">
                                <path d="M119.291 62.646C87.6196 62.646 61.8547 88.4109 61.8547 120.082C61.8547 151.754 87.6196 177.519 119.291 177.519H176.727V120.082C176.727 88.4109 150.962 62.646 119.291 62.646ZM171.941 172.732H119.291C90.2618 172.732 66.6411 149.112 66.6411 120.082C66.6411 91.0531 90.2618 67.4324 119.291 67.4324C148.32 67.4324 171.941 91.0531 171.941 120.082V172.732ZM124.077 120.082C124.077 122.724 121.933 124.869 119.291 124.869C116.649 124.869 114.504 122.724 114.504 120.082C114.504 117.44 116.649 115.296 119.291 115.296C121.933 115.296 124.077 117.44 124.077 120.082ZM148.009 120.082C148.009 122.724 145.865 124.869 143.223 124.869C140.581 124.869 138.436 122.724 138.436 120.082C138.436 117.44 140.581 115.296 143.223 115.296C145.865 115.296 148.009 117.44 148.009 120.082ZM100.145 120.082C100.145 122.724 98.0012 124.869 95.359 124.869C92.7172 124.869 90.5726 122.724 90.5726 120.082C90.5726 117.44 92.7172 115.296 95.359 115.296C98.0012 115.296 100.145 117.44 100.145 120.082Z" fill="#DD4D4D"/>
                            </g>
                        </svg>
                    </div>
                    <div class="our-services-card-call-back-buttons header-left-container-buttons">

                        <a class="request commercial-link" href="<?=$cp_offer?>">Запросить КП</a>
                        <a class="call" href="<?=get_theme_mod('telegram_link');?>">Связаться с проект менеджером</a>
                    </div>
                </div>
            </div>

            <div class="infinity-carousel-link all-services-link">
                <a href="<?=$all_services_page_url?>">Все услуги →</a>
            </div>
        </div>

    </section>


    <!--Our projects-->
    <section class="our-projects production-our-projects">
        <div class="container">
            <div class="our-services-title-container d-flex align-items-center">
                <h3 class="our-services-title">Наши проекты</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none">
                    <ellipse cx="7.7356" cy="7" rx="7.26441" ry="7" fill="#E16551"/>
                </svg>
            </div>
            <div class="our-projects-paragraph-container">
                <div class="col-6 our-projects-paragraph-left">
                    <p class="our-projects-paragraph-left-first"><span>Bravo </span>— это не только мебельный салон, это целая компания, которая занимается осуществлением проектов различных масштабов. </p>
                    <p class="our-projects-paragraph-left-second">Помимо предоставления европейских строительных материалов, наша компания также занимается полным дизайном и отделкой интерьеров для наших корпоративных клиентов.</p>
                </div>
                <div class="col-6 our-projects-paragraph-right">
                    <p class="our-projects-paragraph-right-paragraph"> Отделка интерьеров включает в себя различные услуги, такие как:</p>
                    <div class="d-flex our-projects-paragraph-right-list-container">
                        <ul class="our-projects-list">
                            <li class="our-projects-list-item">Меблировка</li>
                            <li class="our-projects-list-item">Покрытие полов</li>
                            <li class="our-projects-list-item">Отделка потолков</li>
                            <li class="our-projects-list-item">Освещение помещений</li>
                        </ul>
                        <ul class="our-projects-list our-projects-list-right ">
                            <li class="our-projects-list-item">Обшивка стен</li>
                            <li class="our-projects-list-item">Подбор и установка штор, занавесок и гардин</li>
                            <li class="our-projects-list-item">Установка картин и других аксессуаров</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row projects-card-container">
            	<?php
            	   $projects = get_posts([
            	       'post_type' => 'projects',
            	       'meta_key' => 'show_on_main',
            	       'meta_value' => true,
            	   ]);

            	   foreach ($projects as $project):
                       $additional_thumbnail_url = get_field('additional_project_thumbnail', $project->ID);

                       ?>
                       <div class="col-3 project-card">
                           <a href="<?= get_permalink($project) ?>" class="project-link">
                               <img src="<?= get_the_post_thumbnail_url($project) ?>" alt="" class="main-thumbnail">
                               <?php if ($additional_thumbnail_url) : ?>
                                   <img src="<?= $additional_thumbnail_url ?>" alt="" class="additional-thumbnail">
                               <?php endif; ?>
                           </a>
                       </div>

        	       <?php endforeach;?>
            </div>

            <div class="infinity-carousel-link all-projects-link">
                <a href="<?=$all_projects_page_url?>">Все проекты →</a>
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
</div>

<?php
get_footer();
