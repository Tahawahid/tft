<?php
/**
 * Fallback index.
 */
get_header();
?>
<main id="main" class="mx-auto max-w-[1500px] px-4 py-12 md:px-8">
	<?php if (have_posts()) : ?>
		<?php while (have_posts()) : ?>
			<?php the_post(); ?>
			<article <?php post_class('mb-10'); ?>>
				<h2 class="font-display text-3xl font-light tracking-tight">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
				<div class="prose mt-4 max-w-none text-stone-600">
					<?php the_excerpt(); ?>
				</div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e('No posts found.', 'tft'); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
