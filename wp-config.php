<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

//define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'bravo.uz' );
define( 'PATH_CURRENT_SITE', '/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );
// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'bravo' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'myuser' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'mypass' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'UZ&jiU;dEIh ~58(gz?W)seL7%Y[:#]w@p D0VN)%hchp[=:kVwjr`)a$yD,rWIP' );
define( 'SECURE_AUTH_KEY',  '<r5L0=v,A!OeS;q>|eQnHteJ8KrHt#)&3+)98{YF,JdP.o@ZOFT[W[;vX3a.&W/m' );
define( 'LOGGED_IN_KEY',    'Q9J`q!E|HFb~q1s9j<wxl_;Xa[?>hQ{fe96PJ8wUNS:9ml,Gjz)U0FEfl%<x9B{+' );
define( 'NONCE_KEY',        '0kLsxk< l3,Y0Lk}(pR9/-WN_y{sqIM7,3ZJMktqO[$I8:BM)yirCW!XukgW4..;' );
define( 'AUTH_SALT',        'zX9s5rjhY-!fv^~/Jd2?5rf]fa*izTl+:1&Z@g+Q0@Hnm}L=<PVwIW`gC6X9z0<B' );
define( 'SECURE_AUTH_SALT', 'o?e{}CV11Jm,odhxLFM__`j+8 teX9_2]pB 83j;&p9=GqM^zCxNjj<E}6@smQqp' );
define( 'LOGGED_IN_SALT',   'q*/f>>oV$Yiq/cSCQ[t.:lf=4&3Ks6P4vMALLKTW/&`*Bz5|S?YxU>r#4Ka},YB2' );
define( 'NONCE_SALT',       ',yi!F=#$b!L*IQz@=IB}lnGE@[g-shr<d65$/%WLC0G>(}50ZDH-~Pm(#bk%#R(s' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
