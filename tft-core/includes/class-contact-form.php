<?php
/**
 * Built-in contact form (no third-party plugins).
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Contact_Form {
	/**
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * @return self
	 */
	public static function instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	public function hooks() {
		add_shortcode('tft_contact_form', array($this, 'render_form'));
		add_action('admin_post_nopriv_tft_contact_submit', array($this, 'handle_submit'));
		add_action('admin_post_tft_contact_submit', array($this, 'handle_submit'));
	}

	/**
	 * Shortcode output.
	 *
	 * @return string
	 */
	public function render_form() {
		$status = isset($_GET['tft_contact']) ? sanitize_key(wp_unslash($_GET['tft_contact'])) : '';

		ob_start();
		?>
		<div class="tft-contact-form" id="tft-contact-form">
			<?php if ('success' === $status) : ?>
				<p class="tft-contact-form__notice tft-contact-form__notice--success" role="status">
					<?php esc_html_e('Thank you — your message has been sent. We will be in touch shortly.', 'tft-core'); ?>
				</p>
			<?php elseif ('error' === $status) : ?>
				<p class="tft-contact-form__notice tft-contact-form__notice--error" role="alert">
					<?php esc_html_e('Sorry, something went wrong. Please check the fields and try again.', 'tft-core'); ?>
				</p>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
				<input type="hidden" name="action" value="tft_contact_submit" />
				<?php wp_nonce_field('tft_contact_submit', 'tft_contact_nonce'); ?>
				<input type="hidden" name="tft_redirect" value="<?php echo esc_url(get_permalink()); ?>" />

				<p class="tft-contact-form__honeypot" aria-hidden="true" style="position:absolute;left:-9999px;height:0;overflow:hidden;">
					<label><?php esc_html_e('Leave blank', 'tft-core'); ?>
						<input type="text" name="tft_website" value="" tabindex="-1" autocomplete="off" />
					</label>
				</p>

				<p>
					<label for="tft_name"><?php esc_html_e('Name', 'tft-core'); ?></label>
					<input type="text" id="tft_name" name="tft_name" required />
				</p>
				<p>
					<label for="tft_email"><?php esc_html_e('Email', 'tft-core'); ?></label>
					<input type="email" id="tft_email" name="tft_email" required />
				</p>
				<p>
					<label for="tft_phone"><?php esc_html_e('Phone (optional)', 'tft-core'); ?></label>
					<input type="text" id="tft_phone" name="tft_phone" />
				</p>
				<p>
					<label for="tft_message"><?php esc_html_e('Message', 'tft-core'); ?></label>
					<textarea id="tft_message" name="tft_message" rows="5" required></textarea>
				</p>
				<p>
					<button type="submit"><?php esc_html_e('Send message', 'tft-core'); ?></button>
				</p>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Handle POST.
	 */
	public function handle_submit() {
		$redirect = isset($_POST['tft_redirect']) ? esc_url_raw(wp_unslash($_POST['tft_redirect'])) : home_url('/');
		$redirect = $redirect ? $redirect : home_url('/');

		$fail = function () use ($redirect) {
			wp_safe_redirect(add_query_arg('tft_contact', 'error', $redirect) . '#tft-contact-form');
			exit;
		};

		if (! isset($_POST['tft_contact_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tft_contact_nonce'])), 'tft_contact_submit')) {
			$fail();
		}

		// Honeypot.
		if (! empty($_POST['tft_website'])) {
			wp_safe_redirect(add_query_arg('tft_contact', 'success', $redirect) . '#tft-contact-form');
			exit;
		}

		// Simple rate limit by transient IP.
		$ip  = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
		$key = 'tft_contact_' . md5($ip);
		if (get_transient($key)) {
			$fail();
		}

		$name    = isset($_POST['tft_name']) ? sanitize_text_field(wp_unslash($_POST['tft_name'])) : '';
		$email   = isset($_POST['tft_email']) ? sanitize_email(wp_unslash($_POST['tft_email'])) : '';
		$phone   = isset($_POST['tft_phone']) ? sanitize_text_field(wp_unslash($_POST['tft_phone'])) : '';
		$message = isset($_POST['tft_message']) ? sanitize_textarea_field(wp_unslash($_POST['tft_message'])) : '';

		if ('' === $name || ! is_email($email) || '' === $message) {
			$fail();
		}

		$to      = tft_get_setting('contact_recipient', get_option('admin_email'));
		$subject = tft_get_setting('contact_subject', 'New enquiry from the website');
		$body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}\n";
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		);

		$sent = wp_mail($to, $subject, $body, $headers);
		if (! $sent) {
			$fail();
		}

		set_transient($key, 1, 60);

		wp_safe_redirect(add_query_arg('tft_contact', 'success', $redirect) . '#tft-contact-form');
		exit;
	}
}
