<?php
/* @var WP_Post $product*/
$product = wc_get_product($product);
$category_ids = $product->get_category_ids();
$category = get_term($category_ids[0], 'product_cat');
$preview = wp_get_attachment_image_src($product->get_image_id(), 'full');

// Get WooCommerce default placeholder image
$placeholder_img = wc_placeholder_img('thumbnail');

?>

<div class="item" >
<a href="<?=get_permalink($product->get_id());?>">
<div class="<?php if(!$product->is_in_stock()) echo 'not-available';?> is-available">
<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
<circle cx="5" cy="5" r="5" fill="<?php if(!$product->is_in_stock()) echo '#D3280C'; else echo '#0DB990'?>"/>
</svg>
<?php if($product->is_in_stock()):?>
                            	<p> Есть в наличии</p>
                            <?php else:?>
                            	<p> Нет в наличии</p>
                            <?php endif;?>
                        </div>

                            <?php if($preview): ?>
                                    <img src="<?= $preview[0] ?>" class="card-img-top card-product-image" alt="...">
                                <?php else: ?>
                                <!-- Output default placeholder image -->
                                <?php display_custom_placeholder_img('card-img-top card-product-image'); ?>
                            <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-product-title">
                                <?=$product->get_name()?>
                                <?php
                                $sku = $product->get_sku();
                                if ( $sku ) {
                                    echo $sku;
                                }
                                ?>
                            </h5>

                            <p class="card-product-description"><?=$category->name?></p>
                            <p class="card-product-price"><?=str_replace('.00', '', number_format($product->get_price(), 2, '.', ' '));?> <span>сум</span></p>
                        </div>
                    </a>
                </div>