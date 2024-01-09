<?php
/*
 Template Name: Каталог
 */
get_header();
$categories = get_terms([
    'taxonomy' => 'product_cat'
]);
?>
<!--Title-->
<div class="container services-title-container">
    <div class="row">
        <h1 class="services-title">Каталог</h1>
    </div>
</div>
<!--Our services-->
<section class="our-services">
    <div class="container">
        <!--Mobile services-->
        
        <div class="our-services-cards">
        	<?php foreach ($categories as $category):
        	$preview = wp_get_attachment_image_url(get_term_meta($category->term_id, 'thumbnail_id', true));
        	?>
            <div class="our-services-card card catalog-cat-card" style="width: 18rem;">
                <a href="<?=get_term_link($category, 'product_cat')?>">
                    <?php if ($preview && $preview[0]): ?>
                        <img src="<?=$preview?>" class="card-img-top" alt="...">
                    <?php else: ?>
                        <!-- Output default placeholder image -->
                        <?php display_custom_placeholder_img('card-img-top'); ?>
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title"><?=$category->name?></h5>
                        <p class="card-text"><?=$category->description?></p>
                    </div>
                </a>
            </div>
            <?php endforeach;?>
        </div>

    </div>

</section>
<?php
get_footer();