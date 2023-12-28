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
        	]);
        	require 'project_card.php';
            ?>
        </div>
    </div>
</section>
<?php
get_footer();
?>