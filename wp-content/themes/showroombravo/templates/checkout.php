<?php
/*
 Template Name: Оплата
 */
get_header();
?>
<div class="container">
    <div class="checkout_page">
        <h1> Оформление заказа</h1>

        <form class="chackout_page__data">

            <div class="checkout_left checkout_column">
                <h3>Детали оплаты</h3>
                <div class="checkout_name">
                    <input required type="text" id="firstName" name="firstName" placeholder="Ваше имя">
                    <input required type="text" id="lastName" name="lastName" placeholder="Ваша фамилия">
                </div>
                <div>
                    <label for="phoneNumber">Номер телефона:</label>
                    <input required type="text" id="phoneNumber" name="phoneNumber" class="tel" placeholder="Введите номер телефона">
                    
                    <label for="phoneNumber">Номер телефона:</label>
                    <input type="email" id="email" name="email" placeholder="Введите email">
                    
                    <label for="address">Адрес:</label>
                    <input type="text" id="address" name="address" placeholder="Номер дома и название улицы">

                    <label for="address">Город:</label>
                    <input type="text" id="address" name="address" placeholder="город Ташкент">

                    <label for="address">Область / район:</label>
                    <input type="text" id="address" name="address" placeholder="Чиланзарский р-н">

                    <label for="orderNote">Примечание к заказу:</label>
                    <textarea id="orderNote" name="orderNote" placeholder="Введите примечание к заказу"></textarea>

                    
                </div>
            </div>

            <div class="checkout_right checkout_column">
                <h2>Ваш заказ</h2>

                <div class="checkout_order">
                    <div class="checkout_order__column">
                        <p>Товар</p>
                        <p>Стоимость</p>
                    </div>

                    <div class="checkout_product">
                        <p>Товар 1</p>
                        <p>12 000 000</p>
                    </div>
                    <div class="checkout_product">
                        <p>Товар 2</p>
                        <p>13 000 000</p>
                    </div>
                    <div class="checkout_product">
                        <p>Товар 3</p>
                        <p>14 000 000</p>
                    </div>

                </div>
                <div class="checkout_order__price">
                    <p>Общая сумма</p>
                    <div class="checkout_price">
                        <p>1232132132</p>
                    </div>
                </div>
                <div class="checkout_payment">
                    <p class="checkout_payment_title">Метод оплаты</p>
                    <label>
                        <input checked type="radio" name="option" value="option1">
                        <div class="payment_desc">
                        <p>Опция 1</p>
                        <img src="payme.png" alt="Логотип 1">
                        </div>
                    </label>
                    
                    <label>
                        <input type="radio" name="option" value="option1">
                        <div class="payment_desc">
                        <p>Опция 2</p>
                        <img src="payme.png" alt="Логотип 1">
                        </div>
                    </label>
                    
                    <label>
                        <input type="radio" name="option" value="option1">
                        <div class="payment_desc">
                        <p>Опция 3</p>
                        <img src="payme.png" alt="Логотип 1">
                        </div>
                    </label>
                </div>

                <div class="order_subtitle">
                    Ваши личные данные будут использоваться для обработки ваших заказов, упрощения вашей работы с сайтом и для других целей, описанных в нашей <a style="color: #DA4831;" href="<?=get_page_link(9)?>" target="_blank">политика конфиденциальности</a>.
                </div>

                <button class="order_submission">Подтвердить</button>
            </div>
            
        </form>

    </div>
</div>
<?php
get_footer('catalog');
?>