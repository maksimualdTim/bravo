<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Showroom
 */
$s=mb_strtolower(get_search_query());
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'meta_value',
    'meta_key'       => '_stock_status',
    'order'          => 'ASC',
    's' => $s
);
$products = get_posts($args);
get_header();
?>
    <div class="gray-bg">
        <div class="container">

            <!--Title-->
            <div class="row d-flex justify-content-around align-items-center">
                <div class="catalog-title-container">
                    <h1 style="font-size: 30px;">Результаты поиска: <?=$s?></h1>
                </div>
            </div>

            <!-- -->
            <div class="catalog-products-card-container">
                <div class="card-group">
					<?php
					if (!empty($products)) {
					    foreach ($products as $product) {
					        require 'templates/product_card.php';
					    }
					} else {
					    echo 'Ничего не найдено';
					}

					?>
                </div>
            </div>
        </div>
    </div>
<?php
get_footer();
