<?php
/**
 * [tft_about] scaffold.
 *
 * @var int $tft_page_id
 */
if (! defined('ABSPATH')) {
	exit;
}

$page_id  = isset($tft_page_id) ? (int) $tft_page_id : get_the_ID();
$headline = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_about_headline', get_the_title($page_id)) : get_the_title($page_id);
$sub      = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_about_subheadline') : '';
$hero_id  = function_exists('tft_get_meta') ? (int) tft_get_meta($page_id, '_tft_about_hero_image', 0) : 0;
$body     = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_about_body') : '';
?>
<section class="tft-about mx-auto max-w-[1500px] px-4 py-12 md:px-8">
	<header class="max-w-2xl">
		<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800"><?php esc_html_e('About', 'tft'); ?></p>
		<h1 class="mt-3 font-display text-4xl font-light tracking-tight text-stone-900 md:text-5xl"><?php echo esc_html($headline); ?></h1>
		<?php if ($sub) : ?>
			<p class="mt-6 text-base leading-7 text-stone-600"><?php echo esc_html($sub); ?></p>
		<?php endif; ?>
	</header>
	<?php if ($hero_id) : ?>
		<figure class="mt-10"><?php echo wp_get_attachment_image($hero_id, 'large', false, array('class' => 'w-full')); ?></figure>
	<?php endif; ?>
	<?php if ($body) : ?>
		<div class="prose mt-10 max-w-3xl text-stone-700"><?php echo wp_kses_post($body); ?></div>
	<?php endif; ?>
</section>
