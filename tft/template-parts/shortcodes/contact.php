<?php
/**
 * [tft_contact] scaffold.
 *
 * @var int $tft_page_id
 */
if (! defined('ABSPATH')) {
	exit;
}

$page_id   = isset($tft_page_id) ? (int) $tft_page_id : get_the_ID();
$headline  = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_contact_headline', get_the_title($page_id)) : get_the_title($page_id);
$intro     = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_contact_intro') : '';
$show_form = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_contact_show_form', '1') : '1';
$map       = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_contact_map_embed') : '';
$phone     = function_exists('tft_get_setting') ? tft_get_setting('phone') : '';
$email     = function_exists('tft_get_setting') ? tft_get_setting('email') : '';
$address   = function_exists('tft_get_setting') ? tft_get_setting('address') : '';
?>
<section class="tft-contact mx-auto max-w-[1500px] px-4 py-12 md:px-8">
	<header class="max-w-2xl">
		<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800"><?php esc_html_e('Contact', 'tft'); ?></p>
		<h1 class="mt-3 font-display text-4xl font-light tracking-tight text-stone-900 md:text-5xl"><?php echo esc_html($headline); ?></h1>
		<?php if ($intro) : ?>
			<p class="mt-6 text-base leading-7 text-stone-600"><?php echo esc_html($intro); ?></p>
		<?php endif; ?>
	</header>

	<div class="mt-12 grid gap-12 lg:grid-cols-2">
		<div class="space-y-4 text-sm leading-6 text-stone-600">
			<?php if ($address) : ?>
				<p><strong class="block text-stone-900"><?php esc_html_e('Visit', 'tft'); ?></strong><?php echo esc_html($address); ?></p>
			<?php endif; ?>
			<?php if ($phone) : ?>
				<p><strong class="block text-stone-900"><?php esc_html_e('Phone', 'tft'); ?></strong><?php echo esc_html($phone); ?></p>
			<?php endif; ?>
			<?php if ($email) : ?>
				<p><strong class="block text-stone-900"><?php esc_html_e('Email', 'tft'); ?></strong><?php echo esc_html($email); ?></p>
			<?php endif; ?>
			<?php if ($map) : ?>
				<div class="mt-6 aspect-video overflow-hidden bg-stone-100">
					<?php echo $map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-provided iframe embed ?>
				</div>
			<?php endif; ?>
		</div>

		<div>
			<?php if ('1' === (string) $show_form) : ?>
				<?php echo do_shortcode('[tft_contact_form]'); ?>
			<?php endif; ?>
		</div>
	</div>
</section>
