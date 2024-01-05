<?php
/*
 Template Name: Корзина
 */
get_header();
?>

    <div class=" container cart-page-title-container">
        <h1 class="shopping-cart-title">Корзина</h1>
    </div>

<?php
    $catalog_link = get_page_link(95);
    $cart_items = WC()->cart->get_cart();
    $total_price = 0;

    if (!empty($cart_items)) {
    ?>

    <article>
        <div class="container">
            <table class="shopping-cart-table" cellspacing="0">
                <thead class="table-head">
                <!-- ... Your table headers ... -->
                </thead>
                <tbody class="table-body">
                <?php
                if (!empty($cart_items)) {
                    foreach ($cart_items as $cart_item_key => $cart_item) {
                        // Get product data
                        $product_id = $cart_item['product_id'];
                        $product = wc_get_product($product_id);
                        $total_price += floatval($product->get_price());

                        ?>
                        <tr class="table-body-row" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                            <td class="product-remove --with-before">
                                <button class="remove-from-cart" data-product-id="<?php echo esc_attr($product_id); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <g clip-path="url(#clip0_516_394)">
                                            <path d="M14.1209 12L23.5605 2.56137C24.1465 1.97541 24.1465 1.02538 23.5605 0.43947C22.9745 -0.14649 22.0245 -0.14649 21.4386 0.43947L12 9.87905L2.56137 0.43947C1.97541 -0.14649 1.02538 -0.14649 0.43947 0.43947C-0.146443 1.02543 -0.14649 1.97545 0.43947 2.56137L9.87905 12L0.43947 21.4386C-0.14649 22.0246 -0.14649 22.9746 0.43947 23.5605C1.02543 24.1464 1.97545 24.1465 2.56137 23.5605L12 14.1209L21.4386 23.5605C22.0245 24.1465 22.9745 24.1465 23.5605 23.5605C24.1464 22.9745 24.1464 22.0245 23.5605 21.4386L14.1209 12Z" fill="#B93D3D"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_516_394">
                                                <rect width="24" height="24" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                            </td>
                            <td class="product-thumbnail-container">
                                <?php $preview = wp_get_attachment_image_src($product->get_image_id(), 'full');
                                ?>
                                <?php if($preview): ?>
                                    <img src="<?= $preview[0] ?>" class="product-thumbnail" alt="...">
                                <?php else: ?>
                                    <!-- Output default placeholder image -->
                                    <?php display_custom_placeholder_img('product-thumbnail'); ?>
                                <?php endif; ?>
                            </td>
                            <td class="product-name-container --with-before" data-title="Товар">
                                <a  class="product-name" href="<?= $product->get_permalink(); ?>">
                                    <?= $product->get_name(); ?>
                                </a>                                        </td>
                            <td class="product-price --with-before" data-title="Цена">
                                <?= wc_price($product->get_price()); ?>
                            </td>
                            <td class="product-subtotal --with-before" data-title="Подытог">
                                <?= wc_price($product->get_price()); ?>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo 'Корзина Пуста';
                }
                ?>                </tbody>
            </table>
            <div class="cart-collaterals">
                <h2>Сумма заказов</h2>
                <table cellspacing="0" class="">
                    <tbody>
                    <tr class="cart-subtotal">
                        <th>Подытог</th>
                        <td data-title="Подытог">
                                <span class="amount">
                                    <?= wc_price($total_price); ?>
                                </span>
                        </td>
                    </tr>
                    <tr class="order-total">
                        <th>Итого</th>
                        <td data-title="Итого">
                            <?= wc_price($total_price); ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="">

                    <a href="<?=get_page_link(7)?>" class="checkout-button">Оформить заказ</a>
                </div>
            </div>
        </div>
    </article>
<?php
} else {


    echo '<div class="container empty-cart-container">
              <p>Корзина Пуста</p>
              <a href="'.$catalog_link.'">Перейти к каталогу</a>
          </div>';
}
?>



<?php
get_footer('catalog');