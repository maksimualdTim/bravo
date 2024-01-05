<?php
get_header();
$term = get_queried_object();
$products = get_posts([
    'post_type' => 'product',
    'numberposts' => -1,
    'orderby'        => 'meta_value',
    'meta_key'       => '_stock_status',
    'order'          => 'ASC',
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'id',
            'terms' => $term->term_id,
        ),
    ),
    'post_status' => 'publish'
]);
?>
    <!--Catalog top BJ-->
    <div class="catalog-top-bj" style="background: url('<?=get_field('category_banner', $term)?>') top center / cover;"></div>

    <div class="gray-bg">
        <div class="container">

            <!--Title-->
            <div class="row d-flex justify-content-around align-items-center">
                <div class="catalog-title-container">
                    <h1><?=$term->name?></h1>
                </div>
            </div>

            <!-- -->
            <div class="catalog-products-card-container">
                <div class="card-group">
					<?php
					foreach ($products as $product) {
					    require 'templates/product_card.php';
					}
					?>
                </div>
            </div>
        </div>
    </div>

<?php
get_footer('catalog');