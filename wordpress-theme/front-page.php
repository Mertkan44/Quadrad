<?php
/**
 * Front Page Template
 *
 * @package Dakingo_Flavor
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/menu-categories' );
get_template_part( 'template-parts/featured-products' );
get_template_part( 'template-parts/promise-section' );
get_template_part( 'template-parts/instagram-section' );

get_footer();
