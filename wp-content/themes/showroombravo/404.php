<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Showroom
 */

get_header();
?>
	<main class="container">
		<div class="notfound_wrapper">
    		<div class="notfound_title">
    			Страница <span>не найдена</span>
    		</div>
    		<div class="notfound_text">
Возможно, вы ввели неверный адрес. Попробуйте воспользоваться поиском или перейдите на главную страницу
    		</div>
    		<div class="notfound_btn">
    			<a href="<?=home_url()?>">
    				Вернуться на главную
    			</a>
    		</div>
		</div>
	</main>
	<style>
	.notfound_wrapper {
	width: 600px;
	margin: 0 auto;
	margin-top: 166px;
	min-height: 75vh;
	}
	   .notfound_text {
        color: #414141;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 26px; /* 162.5% */
        margin-bottom: 54px;
	   }
	   .notfound_title {
	       margin-bottom: 30px;
           color: rgba(69, 69, 69, 0.70);
           text-align: center;
           font-size: 38px;
           font-style: normal;
           font-weight: 600;
           line-height: 80px; /* 210.526% */
	   }
	   .notfound_title > span {
            color: #E16551;
	   }
	   .notfound_btn {
	   text-align: center;
	   }
	   .notfound_btn > a{
            color: #FFF;
            text-align: center;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: 25px; /* 138.889% */
            border-radius: 100px;
            background: rgba(211, 40, 12, 0.85);
            padding: 16px 30px;
	   }
	   	@media (max-width: 620px) {
	   .notfound_wrapper {
	       width: 100%;
	   }
	}
	</style>
<?php
get_footer('catalog');
