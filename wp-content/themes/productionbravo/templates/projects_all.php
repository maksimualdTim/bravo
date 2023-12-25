<?php
/*
 Template Name: Все Проекты
 */
get_header();
?>
<!--Title-->
<div class="container services-title-container">
    <div class="row">
        <h1 class="services-title">Все проекты</h1>
    </div>
</div>


<!--All projects-->
<section class="our-projects">
    <div class="container">
        <div class="row projects-card-container">
        	<?php
        	$projects = get_posts([
        	    'post_type' => 'projects',
        	    'meta_key' => 'show_on_main',
        	    'meta_value' => true,
        	]);
        	foreach ($projects as $project):
        	?>
                <div class="col-3 project-card">
                	<a href="<?=get_permalink($project)?>">
                		<img src="<?=get_the_post_thumbnail_url($project)?>" alt="">
                	</a>
                </div>
        	<?php endforeach;?>
        </div>
    </div>
</section>
<?php
get_footer();
?>