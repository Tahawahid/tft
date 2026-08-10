<?php
/**
 * Single treatment — content + sidebar.
 */
get_header();

$post_id   = get_the_ID();
$eyebrow   = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_eyebrow') : '';
$headline  = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_headline') : '';
$summary   = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_summary') : '';
$sidebar   = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_sidebar_blurb') : '';
$cta_label = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_cta_label', __('Book treatment', 'tft')) : __('Book treatment', 'tft');
$cta_url   = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_cta_url') : '';
$faq_raw   = function_exists('tft_get_meta') ? tft_get_meta($post_id, '_tft_treatment_faq') : '';
$hero_id   = function_exists('tft_get_meta') ? (int) tft_get_meta($post_id, '_tft_treatment_hero_image', 0) : 0;

if (! $cta_url && function_exists('tft_get_setting')) {
	$cta_url = tft_get_setting('booking_url', '');
}
if (! $headline) {
	$headline = get_the_title();
}

$terms = get_the_terms($post_id, 'treatment_category');
?>
<main id="main" class="tft-treatment">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<article <?php post_class(); ?>>
			<header class="border-b border-stone-200 bg-stone-50">
				<div class="mx-auto grid max-w-[1500px] gap-8 px-4 py-12 md:grid-cols-2 md:px-8 lg:py-16">
					<div class="flex flex-col justify-center">
						<?php if ($eyebrow) : ?>
							<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800"><?php echo esc_html($eyebrow); ?></p>
						<?php elseif (! empty($terms) && ! is_wp_error($terms)) : ?>
							<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800">
								<a href="<?php echo esc_url(get_term_link($terms[0])); ?>"><?php echo esc_html($terms[0]->name); ?></a>
							</p>
						<?php endif; ?>
						<h1 class="mt-4 font-display text-4xl font-light tracking-tight text-stone-900 md:text-5xl"><?php echo esc_html($headline); ?></h1>
						<?php if ($summary) : ?>
							<p class="mt-6 max-w-xl text-base leading-7 text-stone-600"><?php echo esc_html($summary); ?></p>
						<?php endif; ?>
						<?php if ($cta_url) : ?>
							<p class="mt-8">
								<a class="inline-flex bg-stone-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-amber-800" href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_label); ?></a>
							</p>
						<?php endif; ?>
					</div>
					<div class="min-h-[280px] bg-stone-200">
						<?php
						if ($hero_id) {
							echo wp_get_attachment_image($hero_id, 'large', false, array('class' => 'h-full w-full object-cover'));
						} elseif (has_post_thumbnail()) {
							the_post_thumbnail('large', array('class' => 'h-full w-full object-cover'));
						}
						?>
					</div>
				</div>
			</header>

			<div class="mx-auto grid max-w-[1500px] gap-10 px-4 py-12 md:grid-cols-[minmax(0,1fr)_300px] md:px-8">
				<div class="prose max-w-none text-stone-700">
					<?php the_content(); ?>

					<?php if ($faq_raw) : ?>
						<section class="tft-faq mt-12 not-prose">
							<h2 class="font-display text-2xl font-light text-stone-900"><?php esc_html_e('FAQs', 'tft'); ?></h2>
							<div class="mt-6 divide-y divide-stone-200 border-y border-stone-200">
								<?php
								$lines = preg_split('/\r\n|\r|\n/', $faq_raw);
								foreach ($lines as $line) {
									$line = trim($line);
									if ('' === $line || false === strpos($line, '|')) {
										continue;
									}
									list($q, $a) = array_map('trim', explode('|', $line, 2));
									?>
									<details class="group py-4">
										<summary class="cursor-pointer font-medium text-stone-900"><?php echo esc_html($q); ?></summary>
										<p class="mt-3 text-sm leading-6 text-stone-600"><?php echo esc_html($a); ?></p>
									</details>
									<?php
								}
								?>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="tft-treatment-sidebar space-y-8">
					<?php if ($sidebar) : ?>
						<div class="border border-stone-200 bg-stone-50 p-6">
							<p class="text-sm leading-6 text-stone-600"><?php echo esc_html($sidebar); ?></p>
						</div>
					<?php endif; ?>

					<?php if (! empty($terms) && ! is_wp_error($terms)) : ?>
						<div>
							<p class="text-xs font-semibold uppercase tracking-[0.18em] text-stone-500"><?php esc_html_e('Category', 'tft'); ?></p>
							<ul class="mt-3 space-y-2 text-sm">
								<?php foreach ($terms as $term) : ?>
									<li><a class="hover:text-amber-800" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if (is_active_sidebar('treatment-sidebar')) : ?>
						<?php dynamic_sidebar('treatment-sidebar'); ?>
					<?php endif; ?>
				</aside>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
