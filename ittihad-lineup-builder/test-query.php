<?php
require_once('../../../wp-load.php');
$query_args = array(
    'post_type'      => 'ummm_matches',
    'post_status'    => array('upcoming', 'live', 'finished', 'postponed'),
    'posts_per_page' => 9,
    'orderby'        => 'meta_value',
    'meta_key'       => '_ummm_match_date',
    'order'          => 'ASC',
);
$query = new WP_Query($query_args);
echo "Count: " . count($query->posts) . "\n";
foreach($query->posts as $p) {
    echo $p->post_title . " - " . get_post_meta($p->ID, '_ummm_match_date', true) . "\n";
}
