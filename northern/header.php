<?php
/**
 * Site header: logo, main menu and the phone menu sheet.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
$nf_links = nf_menu_links( 'primary' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="hdr" id="hdr">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Northern Fruit Company home"><b>Northern</b><span>FRUIT COMPANY</span></a>
		<nav class="nav" aria-label="Main">
			<?php foreach ( $nf_links as $nf_i => $nf_link ) : ?>
				<?php $nf_last = $nf_i === count( $nf_links ) - 1; ?>
				<a<?php echo $nf_last ? ' class="pill"' : ''; ?> href="<?php echo esc_url( $nf_link['url'] ); ?>"<?php echo $nf_link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $nf_link['title'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<button class="burger" id="burger" type="button" aria-expanded="false" aria-controls="sheet"><i></i>Menu</button>
	</div>
</header>
<div class="sheet" id="sheet" aria-label="Menu">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
	<?php foreach ( $nf_links as $nf_link ) : ?>
		<a href="<?php echo esc_url( $nf_link['url'] ); ?>"><?php echo esc_html( $nf_link['title'] ); ?></a>
	<?php endforeach; ?>
	<p><?php echo esc_html( preg_replace( '/\s*\n\s*/', ', ', nf_get( 'addr_northern' ) ) ); ?></p>
</div>
<main id="main">
