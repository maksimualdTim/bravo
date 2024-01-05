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

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-MBH8QBF6');</script>
    <!-- End Google Tag Manager -->
</head>
<?php wp_head();?>
<body>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MBH8QBF6"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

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
