<?php
/* @var array $pilons*/
foreach ($pilons as $pilon):
$terms = get_the_terms($pilon->ID, 'categories');
$category = $terms[0];
?>
                       <div class="item offers-card" >

                       <div class="offers-card-top">
                                   <div class="offers-card-top-left">
                                       <span><?=$category->name?></span>
                                       <h5 class="offers-card-top-title">
                                           <?=$pilon->post_title?>
                                       </h5>
                                       <div class="offers-card-top-left-img"></div>
                                       <div class="offers-card-top-description">
                                           <?=$pilon->post_content?>
                                       </div>
                                   </div>
                                   <div class="offers-card-top-right">
                                       <img src="<?=get_the_post_thumbnail_url($pilon)?>" alt="">
                                   </div>
                               </div>
                               <div class="offers-card-characteristics">
                                   <p class="offers-card-characteristics-title">Характеристики</p>
                                   <div class="offers-card-characteristics-paragraph">
                                   		<?=get_field('parametrs', $pilon);?>
                                   </div>
                               </div>
                               <div class="offers-card-order">
                                   <button class="offers-card-order-btn" data-id="<?=$pilon->ID?>" data-category="<?=$category->name?>" data-name="<?=$pilon->post_title?>">Заказать</button>
                                   <div class="">
                                       <p class="offers-card-order-amount">Минимальное количество: <span><?=get_field('min_count', $pilon)?></span></p>
                                       <p class="offers-card-order-price">Стоимость:  <span>от <?=str_replace('.00', '', number_format(get_field('count', $pilon), 2, '.', ' '));?> сум</span></p>
                                   </div>
                               </div>
                       </div>
                   	<?php endforeach;?>