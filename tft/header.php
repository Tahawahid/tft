<?php
/**
 * Header.
 */
if (! defined('ABSPATH')) {
	exit;
}

$clinic_name    = function_exists('tft_get_setting') ? tft_get_setting('clinic_name', 'The Finishing Touch') : 'The Finishing Touch';
$clinic_tagline = function_exists('tft_get_setting') ? tft_get_setting('clinic_tagline', 'Skin & Aesthetics Clinic') : 'Skin & Aesthetics Clinic';
$phone          = function_exists('tft_get_setting') ? tft_get_setting('phone', '') : '';
$phone_href     = function_exists('tft_get_setting') ? tft_get_setting('phone_href', '') : '';
$email          = function_exists('tft_get_setting') ? tft_get_setting('email', '') : '';
$address        = function_exists('tft_get_setting') ? tft_get_setting('address', '') : '';
$maps_url       = function_exists('tft_get_setting') ? tft_get_setting('maps_url', '') : '';
$booking_url    = function_exists('tft_get_setting') ? tft_get_setting('booking_url', '') : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class('antialiased bg-white text-slate-800 font-sans'); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:px-3 focus:py-2" href="#main">
	<?php esc_html_e('Skip to content', 'tft'); ?>
</a>

<header class="tft-header border-b border-stone-200">
	<div class="bg-stone-950 text-stone-200 text-xs">
		<div class="mx-auto flex max-w-[1500px] flex-wrap items-center justify-between gap-2 px-4 py-2 md:px-8">
			<div class="flex flex-wrap gap-4">
				<?php if ($phone) : ?>
					<a class="hover:text-white" href="<?php echo esc_url('tel:' . $phone_href); ?>"><?php echo esc_html($phone); ?></a>
				<?php endif; ?>
				<?php if ($email) : ?>
					<a class="hover:text-white" href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a>
				<?php endif; ?>
			</div>
			<?php if ($address && $maps_url) : ?>
				<a class="hover:text-white" href="<?php echo esc_url($maps_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($address); ?></a>
			<?php elseif ($address) : ?>
				<span><?php echo esc_html($address); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<div class="mx-auto flex max-w-[1500px] items-center justify-between gap-6 px-4 py-4 md:px-8">
		<a class="tft-brand group" href="<?php echo esc_url(home_url('/')); ?>">
			<strong class="block font-display text-lg font-semibold tracking-tight text-stone-900 group-hover:text-amber-800"><?php echo esc_html($clinic_name); ?></strong>
			<span class="block text-[11px] uppercase tracking-[0.18em] text-stone-500"><?php echo esc_html($clinic_tagline); ?></span>
		</a>

		<nav class="hidden lg:block" aria-label="<?php esc_attr_e('Primary', 'tft'); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-6 text-sm font-medium text-stone-700',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="flex items-center gap-3">
			<?php if ($booking_url) : ?>
				<a class="hidden sm:inline-flex bg-stone-900 px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-amber-800" href="<?php echo esc_url($booking_url); ?>" target="_blank" rel="noopener">
					<?php esc_html_e('Book treatment', 'tft'); ?>
				</a>
			<?php endif; ?>
			<button type="button" class="tft-mobile-toggle inline-flex h-10 w-10 items-center justify-center border border-stone-300 lg:hidden" aria-expanded="false" aria-controls="tft-mobile-nav" data-tft-mobile-toggle>
				<span class="sr-only"><?php esc_html_e('Open menu', 'tft'); ?></span>
				<span aria-hidden="true">☰</span>
			</button>
		</div>
	</div>

	<div class="hidden border-t border-stone-200 lg:block">
		<div class="mx-auto max-w-[1500px] px-4 py-3 md:px-8">
			<nav aria-label="<?php esc_attr_e('Treatments', 'tft'); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'treatments',
						'container'      => false,
						'menu_class'     => 'flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-stone-600',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</div>

	<div id="tft-mobile-nav" class="tft-mobile-nav hidden border-t border-stone-200 lg:hidden" hidden>
		<div class="px-4 py-4">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'mobile',
					'container'      => false,
					'menu_class'     => 'flex flex-col gap-3 text-sm font-medium text-stone-800',
					'fallback_cb'    => 'tft_mobile_menu_fallback',
				)
			);
			?>
		</div>
	</div>
</header>
