<?php
/**
 * Northern Fruit theme bootstrap.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

define( 'NF_VERSION', '1.0.0' );
define( 'NF_DIR', get_template_directory() );

require NF_DIR . '/inc/content.php';
require NF_DIR . '/inc/template-tags.php';
require NF_DIR . '/inc/setup.php';
require NF_DIR . '/inc/customizer.php';
require NF_DIR . '/inc/team.php';
require NF_DIR . '/inc/contact-form.php';
require NF_DIR . '/inc/grower-form.php';
require NF_DIR . '/inc/compat.php';
require NF_DIR . '/inc/admin.php';
