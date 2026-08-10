<?php
/**
 * Blog posts index (when a static front page is set, or posts page).
 */
get_header();
?>
<main id="main" class="mx-auto max-w-[1100px] px-4 py-12 md:px-8">
	<header class="mb-10">
		<p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-800"><?php esc_html_e('Journal', 'tft'); ?></p>
		<h1 class="mt-3 font-display text-4xl font-light tracking-tight text-stone-900"><?php esc_html_e('Clinic journal', 'tft'); ?></h1>
	</header>

	<div class="grid gap-10 md:grid-cols-2">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : ?>
				<?php the_post(); ?>
				<article <?php post_class('border-t border-stone-200 pt-6'); ?>>
					<p class="text-xs uppercase tracking-[0.16em] text-stone-500"><?php echo esc_html(get_the_date()); ?></p>
					<h2 class="mt-2 font-display text-2xl font-light tracking-tight">
						<a class="hover:text-amber-800" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<div class="mt-3 text-sm leading-6 text-stone-600"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e('No journal posts yet.', 'tft'); ?></p>
		<?php endif; ?>
	</div>

	<div class="mt-12">
		<?php the_posts_pagination(); ?>
	</div>
</main>
<?php
get_footer();
