<?php
/**
 * Blog single.
 */
get_header();
?>
<main id="main" class="mx-auto max-w-3xl px-4 py-12 md:px-8">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<article <?php post_class(); ?>>
			<header class="mb-8">
				<p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-800"><?php echo esc_html(get_the_date()); ?></p>
				<h1 class="mt-3 font-display text-4xl font-light tracking-tight text-stone-900"><?php the_title(); ?></h1>
			</header>
			<?php if (has_post_thumbnail()) : ?>
				<figure class="mb-8"><?php the_post_thumbnail('large', array('class' => 'w-full')); ?></figure>
			<?php endif; ?>
			<div class="prose max-w-none text-stone-700">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
