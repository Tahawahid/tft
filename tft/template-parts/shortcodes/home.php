<?php
/**
 * [tft_home] template part — scaffold (design next).
 *
 * @var int    $tft_page_id
 * @var string $tft_layout
 */
if (! defined('ABSPATH')) {
	exit;
}

$page_id   = isset($tft_page_id) ? (int) $tft_page_id : get_the_ID();
$eyebrow   = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_eyebrow', 'Cockfosters · Established 1991') : '';
$headline  = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_headline', 'Advanced skin, beautifully considered.') : '';
$sub       = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_subheadline') : '';
$hero_id   = function_exists('tft_get_meta') ? (int) tft_get_meta($page_id, '_tft_home_hero_image', 0) : 0;
$cta1_l    = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_cta_primary_label', __('Book a consultation', 'tft')) : '';
$cta1_u    = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_cta_primary_url') : '';
$cta2_l    = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_cta_secondary_label') : '';
$cta2_u    = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_cta_secondary_url') : '';
$intro     = function_exists('tft_get_meta') ? tft_get_meta($page_id, '_tft_home_intro') : '';

if (! $cta1_u && function_exists('tft_get_setting')) {
	$cta1_u = tft_get_setting('booking_url', '');
}
?>
<section class="tft-home-hero relative bg-stone-950 px-4 py-4 md:px-8 md:py-8">
	<div class="relative mx-auto min-h-[560px] max-w-[1500px] overflow-hidden bg-stone-100">
		<?php if ($hero_id) : ?>
			<?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'absolute inset-0 h-full w-full object-cover')); ?>
			<div class="absolute inset-0 bg-gradient-to-r from-stone-100 via-stone-100/85 to-transparent"></div>
		<?php endif; ?>
		<div class="relative z-10 flex min-h-[560px] items-center px-7 py-16 sm:px-12 lg:px-24">
			<div class="max-w-xl">
				<?php if ($eyebrow) : ?>
					<div class="mb-7 flex items-center gap-4">
						<span class="h-px w-12 bg-amber-700"></span>
						<span class="text-[10px] font-bold uppercase tracking-[0.3em] text-amber-800"><?php echo esc_html($eyebrow); ?></span>
					</div>
				<?php endif; ?>
				<h1 class="font-display text-4xl font-light tracking-tight text-stone-900 sm:text-5xl lg:text-6xl"><?php echo esc_html($headline); ?></h1>
				<?php if ($sub) : ?>
					<p class="mt-7 max-w-lg text-sm leading-7 text-stone-600 sm:text-base"><?php echo esc_html($sub); ?></p>
				<?php endif; ?>
				<div class="mt-8 flex flex-wrap gap-4">
					<?php if ($cta1_u && $cta1_l) : ?>
						<a class="inline-flex bg-stone-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-amber-800" href="<?php echo esc_url($cta1_u); ?>"><?php echo esc_html($cta1_l); ?></a>
					<?php endif; ?>
					<?php if ($cta2_u && $cta2_l) : ?>
						<a class="inline-flex border border-stone-400 px-5 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-stone-800 hover:border-amber-800 hover:text-amber-800" href="<?php echo esc_url($cta2_u); ?>"><?php echo esc_html($cta2_l); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ($intro) : ?>
	<section class="mx-auto max-w-[1500px] px-4 py-14 md:px-8">
		<div class="prose max-w-3xl text-stone-700"><?php echo wp_kses_post($intro); ?></div>
	</section>
<?php endif; ?>
