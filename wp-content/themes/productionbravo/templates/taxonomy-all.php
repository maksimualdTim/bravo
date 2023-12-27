<?php
/*
 Template Name: Все Услуги
 */
get_header();
$services = get_terms([
    'parent' => 0,
    'taxonomy' => 'services',
    'hide_empty' => false
]);

?>
<!--Title-->
<div class="container services-title-container">
    <div class="row">
        <h1 class="services-title">Все услуги</h1>
    </div>
</div>
<!--Our services-->
<section class="our-services all-services-section">
    <div class="container">
        <!--Mobile services-->
        <div class="our-services-cards">
        	<?php foreach ($services as $service):?>
                <div class="our-services-card card" style="width: 18rem;">
                    <a href="<?=get_term_link($service->term_id, 'services');?>">
                        <?=getTermPreview($service);?>
                        <div class="card-body">
                            <h5 class="card-title"><?=$service->name?></h5>
                            <p class="card-text"><?=$service->description?></p>
                        </div>
                    </a>
                </div>
        	<?php endforeach;?>
        </div>
    </div>
</section>
<?php
get_footer();
?>
