<?php
/*
 Template Name: Корзина
 */
get_header();
?>




    <article>
        <div class="container">
            <h1 class="shopping-cart-title">Корзина</h1>
            <tr class="table-container">
                <form class="" action="" method="post">
                    <table class="shopping-cart-table" cellspacing="0">
                        <thead class="table-head">
                        <tr>
                            <th class="product-remove"><span class="th-invisible">Удалить товар</span></th>
                            <th class="product-thumbnail"><span class="th-invisible">Миниатюра</span></th>
                            <th class="product-name">Товар</th>
                            <th class="product-price">Цена</th>
                            <!--                        <th class="product-quantity">Количество</th>-->
                            <th class="product-subtotal">Подытог</th>
                        </tr>
                        </thead>
                        <tbody class="table-body">
                        <tr class="table-body-row">


                            <?php
                            // Get cart items
                            $cart_items = WC()->cart->get_cart();

                            if (!empty($cart_items)) {
                            foreach ($cart_items as $cart_item_key => $cart_item) {
                                        // Get product data
                                        $product_id = $cart_item['product_id'];
                                        $product = wc_get_product($product_id);
                                        ?>
                                    <tr class="table-body-row" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                                        <td class="product-remove">
                                            <button class="remove-from-cart" data-product-id="<?php echo esc_attr($product_id); ?>">Remove</button>
                                        </td>
                                        <td class="product-thumbnail">
                                            <?= get_the_post_thumbnail($product_id, 'thumbnail'); ?>
                                        </td>
                                        <td class="product-name" data-title="Товар">
                                            <?= $product->get_name(); ?>
                                        </td>
                                        <td class="product-price" data-title="Цена">
                                            <?= wc_price($product->get_price()); ?>
                                        </td>
                                        <td class="product-subtotal" data-title="Подытог">
                                            <?= wc_price($product->get_price()); ?>
                                        </td>
                                    </tr>
                        <?php
                        }
                            } else {
                                echo 'Корзина Пуста';
                            }
                            ?>



                        <?php


                        ?>



                            <!--                        <td class="product-quantity" data-title="Количество">-->
                            <!--                            <div class="quantity">-->
                            <!--                                <label class="th-invisible" for="quantity">Количество</label>-->
                            <!--                                <span class="action minus brx-initialized">-->
                            <!--                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="6" y1="12" x2="18" y2="12"></line>-->
                            <!--                                    </svg>-->
                            <!--                                </span>-->
                            <!--                                <input type="number" id="quantity" class="quantity-num" name="" value="1" aria-label="Количество товара" size="4" min="0" max="" step="1" placeholder="" inputmode="" autocomplete="off">-->
                            <!--                                <span class="action plus brx-initialized">-->
                            <!--                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">-->
                            <!--                                                    <line x1="12" y1="6" x2="12" y2="18"></line>-->
                            <!--                                                    <line x1="6" y1="12" x2="18" y2="12"></line>-->
                            <!--                                    </svg>-->
                            <!--                                </span>-->
                            <!--                            </div>-->
                            <!--                        </td>-->

                        </tr>
                        <tr class="table-body-button-row">
                            <td colspan="6" class="">
                                <button type="submit" class="button" name="update_cart" value="Обновить корзину" disabled="">Обновить корзину</button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </form>
                <div class="cart-collaterals">
                    <div class="cart_totals ">
                        <h2>Сумма заказов</h2>
                        <table cellspacing="0" class="">
                            <tbody>
                            <tr class="cart-subtotal">
                                <th>Подытог</th>
                                <td data-title="Подытог">
                             <span class="amount">
                                   <span class="currency-symbol">UZS</span>
                             </span>
                                </td>
                            </tr>
                            <tr class="shipping">
                                <th>Доставка</th>
                                <td data-title="Доставка">
                                </td>
                            </tr>
                            <tr class="order-total">
                                <th>Итого</th>
                                <td data-title="Итого">1</td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="">
                            <a href="#" class="checkout-button">Оформить заказ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>

<?php
get_footer('catalog');