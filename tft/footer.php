<?php
/**
 * Footer.
 */
if (! defined('ABSPATH')) {
	exit;
}

$clinic_name = function_exists('tft_get_setting') ? tft_get_setting('clinic_name', 'The Finishing Touch') : 'The Finishing Touch';
$phone       = function_exists('tft_get_setting') ? tft_get_setting('phone', '') : '';
$email       = function_exists('tft_get_setting') ? tft_get_setting('email', '') : '';
$address     = function_exists('tft_get_setting') ? tft_get_setting('address', '') : '';
$booking_url = function_exists('tft_get_setting') ? tft_get_setting('booking_url', '') : '';
?>

<footer class="tft-footer mt-auto border-t border-stone-200 bg-stone-950 text-stone-300">
	<div class="mx-auto grid max-w-[1500px] gap-10 px-4 py-14 md:grid-cols-3 md:px-8">
		<div>
			<p class="font-display text-xl font-semibold text-white"><?php echo esc_html($clinic_name); ?></p>
			<?php if ($address) : ?>
				<p class="mt-4 text-sm leading-6"><?php echo esc_html($address); ?></p>
			<?php endif; ?>
		</div>
		<div>
			<p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500"><?php esc_html_e('Contact', 'tft'); ?></p>
			<ul class="mt-4 space-y-2 text-sm">
				<?php if ($phone) : ?>
					<li><?php echo esc_html($phone); ?></li>
				<?php endif; ?>
				<?php if ($email) : ?>
					<li><a class="hover:text-white" href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a></li>
				<?php endif; ?>
			</ul>
			<?php if ($booking_url) : ?>
				<a class="mt-6 inline-flex border border-stone-600 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:border-amber-700 hover:bg-amber-800" href="<?php echo esc_url($booking_url); ?>" target="_blank" rel="noopener">
					<?php esc_html_e('Book online', 'tft'); ?>
				</a>
			<?php endif; ?>
		</div>
		<div>
			<p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500"><?php esc_html_e('Explore', 'tft'); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'mt-4 flex flex-col gap-2 text-sm',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
	<div class="border-t border-stone-800">
		<div class="mx-auto flex max-w-[1500px] px-4 py-4 text-xs text-stone-500 md:px-8">
			<span>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html($clinic_name); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
