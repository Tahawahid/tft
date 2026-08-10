<?php
/**
 * All treatments archive.
 */
get_header();
?>
<main id="main" class="mx-auto max-w-[1500px] px-4 py-12 md:px-8">
	<header class="mb-10 max-w-2xl">
		<p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-800"><?php esc_html_e('Directory', 'tft'); ?></p>
		<h1 class="mt-3 font-display text-4xl font-light tracking-tight text-stone-900"><?php post_type_archive_title(); ?></h1>
	</header>
	<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : ?>
				<?php the_post(); ?>
				<article <?php post_class('border-t border-stone-200 pt-5'); ?>>
					<h2 class="font-display text-xl font-light">
						<a class="hover:text-amber-800" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<p class="mt-3 text-sm text-stone-600"><?php echo esc_html(get_the_excerpt()); ?></p>
				</article>
			<?php endwhile; ?>
		<?php endif; ?>
	</div>
	<div class="mt-10"><?php the_posts_pagination(); ?></div>
</main>
<?php
get_footer();
