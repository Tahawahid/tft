<?php
/**
 * Treatment category hub (parent page for treatments in that category).
 */
get_header();

$term      = get_queried_object();
$term_id   = $term instanceof WP_Term ? (int) $term->term_id : 0;
$eyebrow   = $term_id && function_exists('tft_get_term_meta') ? tft_get_term_meta($term_id, '_tft_cat_eyebrow') : '';
$headline  = $term_id && function_exists('tft_get_term_meta') ? tft_get_term_meta($term_id, '_tft_cat_headline') : '';
$intro     = $term_id && function_exists('tft_get_term_meta') ? tft_get_term_meta($term_id, '_tft_cat_intro') : '';
$hero_id   = $term_id && function_exists('tft_get_term_meta') ? (int) tft_get_term_meta($term_id, '_tft_cat_hero_image', 0) : 0;

if (! $headline && $term instanceof WP_Term) {
	$headline = $term->name;
}
if (! $intro && $term instanceof WP_Term) {
	$intro = $term->description;
}
?>
<main id="main" class="tft-category-hub">
	<header class="border-b border-stone-200 bg-stone-50">
		<div class="mx-auto grid max-w-[1500px] gap-8 px-4 py-12 md:grid-cols-2 md:px-8 lg:py-16">
			<div class="flex flex-col justify-center">
				<?php if ($eyebrow) : ?>
					<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800"><?php echo esc_html($eyebrow); ?></p>
				<?php endif; ?>
				<h1 class="mt-4 font-display text-4xl font-light tracking-tight text-stone-900 md:text-5xl"><?php echo esc_html($headline); ?></h1>
				<?php if ($intro) : ?>
					<p class="mt-6 max-w-xl text-base leading-7 text-stone-600"><?php echo esc_html($intro); ?></p>
				<?php endif; ?>
			</div>
			<div class="min-h-[240px] bg-stone-200">
				<?php
				if ($hero_id) {
					echo wp_get_attachment_image($hero_id, 'large', false, array('class' => 'h-full w-full object-cover'));
				}
				?>
			</div>
		</div>
	</header>

	<section class="mx-auto max-w-[1500px] px-4 py-12 md:px-8">
		<h2 class="font-display text-2xl font-light text-stone-900"><?php esc_html_e('Treatments', 'tft'); ?></h2>
		<div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : ?>
					<?php the_post(); ?>
					<article <?php post_class('border-t border-stone-200 pt-5'); ?>>
						<h3 class="font-display text-xl font-light tracking-tight">
							<a class="hover:text-amber-800" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<?php if (has_excerpt()) : ?>
							<p class="mt-3 text-sm leading-6 text-stone-600"><?php echo esc_html(get_the_excerpt()); ?></p>
						<?php endif; ?>
						<p class="mt-4">
							<a class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-900 hover:text-amber-800" href="<?php the_permalink(); ?>">
								<?php esc_html_e('View treatment', 'tft'); ?> →
							</a>
						</p>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e('No treatments in this category yet.', 'tft'); ?></p>
			<?php endif; ?>
		</div>
		<div class="mt-10"><?php the_posts_pagination(); ?></div>
	</section>
</main>
<?php
get_footer();
