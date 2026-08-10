<?php
/**
 * Site Settings admin page.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Site_Settings {
	const OPTION = 'tft_site_settings';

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
		add_action('admin_menu', array($this, 'register_menu'));
		add_action('admin_init', array($this, 'register_settings'));
	}

	/**
	 * Admin menu.
	 */
	public function register_menu() {
		add_menu_page(
			__('TFT Site Settings', 'tft-core'),
			__('TFT', 'tft-core'),
			'manage_options',
			'tft-site-settings',
			array($this, 'render_page'),
			'dashicons-admin-customizer',
			3
		);

		add_submenu_page(
			'tft-site-settings',
			__('Site Settings', 'tft-core'),
			__('Site Settings', 'tft-core'),
			'manage_options',
			'tft-site-settings',
			array($this, 'render_page')
		);
	}

	/**
	 * Register setting.
	 */
	public function register_settings() {
		register_setting(
			'tft_site_settings_group',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array($this, 'sanitize'),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'clinic_name'       => 'The Finishing Touch',
			'clinic_tagline'    => 'Skin & Aesthetics Clinic',
			'phone'             => '020 8449 7242',
			'phone_href'        => '+442084497242',
			'email'             => 'sallyannelast@aol.com',
			'address'           => '7 Mount Parade, Mount Pleasant, Barnet',
			'maps_url'          => 'https://maps.app.goo.gl/7Dh1sYEEsD4GjUn27',
			'booking_url'       => 'https://book.getslick.com/#/salon/2180/',
			'logo_id'           => 0,
			'contact_recipient' => get_option('admin_email'),
			'contact_subject'   => 'New enquiry from the website',
			'github_repo'       => TFT_CORE_GITHUB_REPO,
		);
	}

	/**
	 * Sanitize settings array.
	 *
	 * @param array $input Raw.
	 * @return array
	 */
	public function sanitize($input) {
		$defaults = self::defaults();
		$output   = array();

		$output['clinic_name']       = sanitize_text_field($input['clinic_name'] ?? $defaults['clinic_name']);
		$output['clinic_tagline']    = sanitize_text_field($input['clinic_tagline'] ?? $defaults['clinic_tagline']);
		$output['phone']             = sanitize_text_field($input['phone'] ?? '');
		$output['phone_href']        = sanitize_text_field($input['phone_href'] ?? '');
		$output['email']             = sanitize_email($input['email'] ?? '');
		$output['address']           = sanitize_text_field($input['address'] ?? '');
		$output['maps_url']          = esc_url_raw($input['maps_url'] ?? '');
		$output['booking_url']       = esc_url_raw($input['booking_url'] ?? '');
		$output['logo_id']           = absint($input['logo_id'] ?? 0);
		$output['contact_recipient'] = sanitize_email($input['contact_recipient'] ?? get_option('admin_email'));
		$output['contact_subject']   = sanitize_text_field($input['contact_subject'] ?? $defaults['contact_subject']);
		$output['github_repo']       = sanitize_text_field($input['github_repo'] ?? TFT_CORE_GITHUB_REPO);

		return $output;
	}

	/**
	 * Render settings page.
	 */
	public function render_page() {
		if (! current_user_can('manage_options')) {
			return;
		}

		$settings   = wp_parse_args(get_option(self::OPTION, array()), self::defaults());
		$shortcodes = TFT_Core_Fields::page_shortcodes();
		$tab        = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'general';
		$tabs       = array(
			'general'    => __('General', 'tft-core'),
			'contact'    => __('Contact & booking', 'tft-core'),
			'shortcodes' => __('Shortcodes', 'tft-core'),
			'updates'    => __('Updates', 'tft-core'),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e('TFT Site Settings', 'tft-core'); ?></h1>
			<nav class="nav-tab-wrapper">
				<?php foreach ($tabs as $key => $label) : ?>
					<a class="nav-tab <?php echo $tab === $key ? 'nav-tab-active' : ''; ?>"
						href="<?php echo esc_url(admin_url('admin.php?page=tft-site-settings&tab=' . $key)); ?>">
						<?php echo esc_html($label); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php if ('shortcodes' === $tab) : ?>
				<div class="card" style="max-width:720px;margin-top:20px;padding:16px 20px;">
					<h2><?php esc_html_e('Available page shortcodes', 'tft-core'); ?></h2>
					<p><?php esc_html_e('Create a Page, select the matching TFT page type (or paste the shortcode), then edit the fields that appear.', 'tft-core'); ?></p>
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e('Page', 'tft-core'); ?></th>
								<th><?php esc_html_e('Shortcode', 'tft-core'); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($shortcodes as $tag => $label) : ?>
								<tr>
									<td><?php echo esc_html($label); ?></td>
									<td><code>[<?php echo esc_html($tag); ?>]</code></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p style="margin-top:16px;">
						<strong><?php esc_html_e('Treatments', 'tft-core'); ?>:</strong>
						<?php esc_html_e('Use Treatments → Add Treatment and assign a Treatment Category. Category archives are the hub pages (no shortcode).', 'tft-core'); ?>
					</p>
				</div>
			<?php elseif ('updates' === $tab) : ?>
				<div class="card" style="max-width:720px;margin-top:20px;padding:16px 20px;">
					<h2><?php esc_html_e('GitHub updates', 'tft-core'); ?></h2>
					<p><?php esc_html_e('Theme and plugin check public GitHub Releases for assets named tft.zip and tft-core.zip.', 'tft-core'); ?></p>
					<form method="post" action="options.php">
						<?php settings_fields('tft_site_settings_group'); ?>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="github_repo"><?php esc_html_e('GitHub repo (owner/repo)', 'tft-core'); ?></label></th>
								<td>
									<input type="text" class="regular-text" id="github_repo" name="<?php echo esc_attr(self::OPTION); ?>[github_repo]" value="<?php echo esc_attr($settings['github_repo']); ?>" placeholder="owner/repo" />
									<p class="description"><?php esc_html_e('Public repository. Create a Release with tft.zip and tft-core.zip attached.', 'tft-core'); ?></p>
								</td>
							</tr>
							<?php
							// Preserve other settings when saving this tab.
							foreach ($settings as $key => $value) {
								if ('github_repo' === $key) {
									continue;
								}
								printf(
									'<input type="hidden" name="%1$s[%2$s]" value="%3$s" />',
									esc_attr(self::OPTION),
									esc_attr($key),
									esc_attr(is_scalar($value) ? (string) $value : '')
								);
							}
							?>
						</table>
						<?php submit_button(); ?>
					</form>
				</div>
			<?php else : ?>
				<form method="post" action="options.php">
					<?php settings_fields('tft_site_settings_group'); ?>
					<table class="form-table" role="presentation">
						<?php if ('general' === $tab) : ?>
							<tr>
								<th><label for="clinic_name"><?php esc_html_e('Clinic name', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="clinic_name" name="<?php echo esc_attr(self::OPTION); ?>[clinic_name]" value="<?php echo esc_attr($settings['clinic_name']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="clinic_tagline"><?php esc_html_e('Tagline', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="clinic_tagline" name="<?php echo esc_attr(self::OPTION); ?>[clinic_tagline]" value="<?php echo esc_attr($settings['clinic_tagline']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="logo_id"><?php esc_html_e('Logo attachment ID', 'tft-core'); ?></label></th>
								<td>
									<input type="number" class="small-text" id="logo_id" name="<?php echo esc_attr(self::OPTION); ?>[logo_id]" value="<?php echo esc_attr((string) $settings['logo_id']); ?>" />
									<p class="description"><?php esc_html_e('Optional for now. Media library image ID; text brand is used if empty.', 'tft-core'); ?></p>
								</td>
							</tr>
							<tr>
								<th><label for="address"><?php esc_html_e('Address', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="address" name="<?php echo esc_attr(self::OPTION); ?>[address]" value="<?php echo esc_attr($settings['address']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="maps_url"><?php esc_html_e('Google Maps URL', 'tft-core'); ?></label></th>
								<td><input type="url" class="regular-text" id="maps_url" name="<?php echo esc_attr(self::OPTION); ?>[maps_url]" value="<?php echo esc_attr($settings['maps_url']); ?>" /></td>
							</tr>
						<?php else : ?>
							<tr>
								<th><label for="phone"><?php esc_html_e('Phone (display)', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="phone" name="<?php echo esc_attr(self::OPTION); ?>[phone]" value="<?php echo esc_attr($settings['phone']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="phone_href"><?php esc_html_e('Phone (tel: link)', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="phone_href" name="<?php echo esc_attr(self::OPTION); ?>[phone_href]" value="<?php echo esc_attr($settings['phone_href']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="email"><?php esc_html_e('Email', 'tft-core'); ?></label></th>
								<td><input type="email" class="regular-text" id="email" name="<?php echo esc_attr(self::OPTION); ?>[email]" value="<?php echo esc_attr($settings['email']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="booking_url"><?php esc_html_e('Booking URL', 'tft-core'); ?></label></th>
								<td><input type="url" class="regular-text" id="booking_url" name="<?php echo esc_attr(self::OPTION); ?>[booking_url]" value="<?php echo esc_attr($settings['booking_url']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="contact_recipient"><?php esc_html_e('Contact form recipient', 'tft-core'); ?></label></th>
								<td><input type="email" class="regular-text" id="contact_recipient" name="<?php echo esc_attr(self::OPTION); ?>[contact_recipient]" value="<?php echo esc_attr($settings['contact_recipient']); ?>" /></td>
							</tr>
							<tr>
								<th><label for="contact_subject"><?php esc_html_e('Contact form subject', 'tft-core'); ?></label></th>
								<td><input type="text" class="regular-text" id="contact_subject" name="<?php echo esc_attr(self::OPTION); ?>[contact_subject]" value="<?php echo esc_attr($settings['contact_subject']); ?>" /></td>
							</tr>
						<?php endif; ?>
					</table>
					<?php
					// Preserve keys not on this tab.
					$preserve = ('general' === $tab)
						? array('phone', 'phone_href', 'email', 'booking_url', 'contact_recipient', 'contact_subject', 'github_repo')
						: array('clinic_name', 'clinic_tagline', 'logo_id', 'address', 'maps_url', 'github_repo');
					foreach ($preserve as $key) {
						printf(
							'<input type="hidden" name="%1$s[%2$s]" value="%3$s" />',
							esc_attr(self::OPTION),
							esc_attr($key),
							esc_attr(isset($settings[ $key ]) ? (string) $settings[ $key ] : '')
						);
					}
					submit_button();
					?>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}
}
