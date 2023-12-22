<?php
/* @var WP_Term $service*/
$service = get_queried_object();
$children_services = get_terms([
    'parent' => $service->term_id,
    'taxonomy' => 'services',
    'hide_empty' => false
]);
$children_service = null;
if (!empty($children_services)) {
    require 'templates/sevice_with_children.php';
} else {
    require 'templates/single_service.php';
}