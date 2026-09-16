<?php
/**
 * Document header
 */

$wp_finder_window_height = 'h-[860px]';

if ( is_single() ) {
	$wp_finder_window_height = 'h-[900px]';
} elseif ( is_404() ) {
	$wp_finder_window_height = 'h-[760px]';
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-h-screen bg-[#0c0c0d] flex flex-col items-center justify-start p-2 sm:p-6 gap-6' ); ?>>
<?php wp_body_open(); ?>

<?php wp_finder_skip_link(); ?>

<?php get_template_part( 'template-parts/window/backdrop' ); ?>

<div class="w-full max-w-[1280px] <?php echo esc_attr( $wp_finder_window_height ); ?> bg-[#f6f6f6]/90 glass shadow-[0_24px_80px_rgba(0,0,0,.35),0_0_0_1px_rgba(0,0,0,.1)] rounded-[12px] overflow-hidden border border-white/20 flex flex-col">

	<?php get_template_part( 'template-parts/window/titlebar' ); ?>

	<div class="relative flex flex-1 min-h-0">
