    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?=bloginfo('name')?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>
<?php wp_head();?>
<body>



<div class="main-container">

    <div class="main-container-logo-container">
        <img class="main-container-logo" src="<?=get_template_directory_uri()?>/assets/img/mainpagelogo.png" alt="logo">
    </div>
    <div class="sections-container">
        <?php
        $production = get_post(1);
        $showroom = get_post(10);
        ?>

        <div class="production col-6" style="background-image: url('<?=get_the_post_thumbnail_url($production)?>');">
            <div>
                <h1 class="production-title"><?=$showroom->post_title?></h1>
                <p class="showroom-paragraph"><?=strip_tags($showroom->post_content)?></p>
                <a class="showroom-button" href="<?=get_field('link', $showroom)?>">Перейти</a>
            </div>
        </div>
        <div class="logo-in-middle-container">
            <div>
                <img class="main-container-logo" src="<?=get_template_directory_uri()?>/assets/img/mainpagelogo.png" alt="logo">
            </div>
        </div>
        <div class="showroom col-6" style="background-image: url('<?=get_the_post_thumbnail_url($showroom)?>');">
            <div>
                <h1 class="production-title"><?=$production->post_title?></h1>
                <p class="production-paragraph"><?=strip_tags($production->post_content)?></p>
                <a class="production-button" href="<?=get_field('link', $production)?>">Перейти</a>
            </div>
        </div>
    </div>
    <hr class="under-line">

</div>
<?php wp_footer();?>
</body>
</html>
