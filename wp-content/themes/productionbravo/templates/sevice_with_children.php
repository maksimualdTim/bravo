<?php
get_header();
/* @var WP_Term $service*/
/* @var WP_Term $children_services*/
?>
<div class="hotels-top-bj" style="background-image: url('<?=get_field('banner', $service)?>');"></div>

<!--Title-->
<div class="container">
    <div class="row hotel-title-container">
        <h1 class="hotel-title"><?=$service->name?></h1>
    </div>
    <div class="row hotel-paragraph-container">
		<?=get_field('description_full', $service)?>
    </div>
</div>

<!--Our services-->
<section class="our-services">
    <div class="container">
        <!--Mobile services-->

        <div class="our-services-cards">
            <?php
                foreach ($children_services as $child):
            ?>
                <div class="our-services-card card" style="width: 18rem;">
					<a href="<?=get_term_link($child->term_id,'services')?>">
                        <img src="<?=get_field('card_pic', $child)?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?=$child->name?></h5>
                            <p class="card-text"><?=$child->description?></p>
                        </div>
					</a>
                </div>   	
            <?php endforeach;?>
        </div>
    </div>
</section>
<?php
get_footer();