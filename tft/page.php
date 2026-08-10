<?php
/**
 * Default page template — content / shortcodes render here.
 */
get_header();
?>
<main id="main" class="tft-page">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<article <?php post_class(); ?>>
			<?php
			// Shortcode-driven pages usually omit the default title chrome.
			$layout = get_post_meta(get_the_ID(), '_tft_page_layout', true);
			if (! $layout && function_exists('tft_detect_page_shortcode')) {
				$layout = tft_detect_page_shortcode(get_post()->post_content);
			}
			if (! $layout) :
				?>
				<header class="mx-auto max-w-[1500px] px-4 pb-6 pt-12 md:px-8">
					<h1 class="font-display text-4xl font-light tracking-tight text-stone-900"><?php the_title(); ?></h1>
				</header>
			<?php endif; ?>
			<div class="tft-page__content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
