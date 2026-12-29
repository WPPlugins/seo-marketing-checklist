<?php
/**
 * AI SEO toolkit: editable AI discovery documents, live checklist,
 * sitemap generator, and social metadata..
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AI_SEO_Plugin {
	const OPTION        = 'ai_seo_plugin_settings';
	const ENABLED_KEY   = 'enabled_documents';
	const SITEMAP_ROUTE = 'ai-seo-sitemap.xml';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'template_redirect', array( __CLASS__, 'serve_document' ), 0 );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_serve_sitemap' ), 20 );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_serve_robots' ), 0 );
		add_action( 'wp_head', array( __CLASS__, 'social_tags' ), 5 );
		add_action( 'wp_head', array( __CLASS__, 'head_tags' ), 1 );
		add_action( 'init', array( __CLASS__, 'add_sitemap_rewrite' ) );
		add_filter( 'query_vars', array( __CLASS__, 'add_query_var' ) );
	}

	private static function documents() {
		return array(
			'llms.txt'                       => array( 'llms', __( 'A short introduction and links for language-model crawlers. Use Markdown; list the pages you want them to discover.', 'ai-seo-plugin' ) ),
			'llms-full.txt'                  => array( 'llms_full', __( 'An expanded Markdown guide to your site. Add useful public content or links; do not include private information.', 'ai-seo-plugin' ) ),
			'AGENTS.md'                      => array( 'agents', __( 'Instructions and context for agents visiting your site. Edit this Markdown to describe appropriate access and useful resources.', 'ai-seo-plugin' ) ),
			'CHANGELOG.md'                   => array( 'changelog', __( 'A public Markdown history of your site. Add dated entries when your site changes.', 'ai-seo-plugin' ) ),
			'.well-known/ai-discovery.json'  => array( 'discovery', __( 'A custom JSON discovery document listing these resources. Edit valid JSON to change the links or description; this is not a universal discovery standard.', 'ai-seo-plugin' ) ),
		);
	}

	/**
	 * Documents the user has explicitly enabled. Nothing is served until the
	 * user switches each document on in the checklist.
	 */
	private static function enabled_documents() {
		$settings = get_option( self::OPTION, array() );
		$enabled  = isset( $settings[ self::ENABLED_KEY ] ) && is_array( $settings[ self::ENABLED_KEY ] ) ? $settings[ self::ENABLED_KEY ] : array();
		return $enabled;
	}

	private static function is_document_enabled( $key ) {
		return in_array( $key, self::enabled_documents(), true );
	}

	private static function social_fields() {
		return array(
			'og_type'             => array( 'og:type', '{type}' ),
			'og_title'            => array( 'og:title', '{title}' ),
			'og_description'      => array( 'og:description', '{description}' ),
			'og_url'              => array( 'og:url', '{url}' ),
			'og_image'            => array( 'og:image', '{image}' ),
			'og_site_name'        => array( 'og:site_name', '{site_name}' ),
			'og_locale'           => array( 'og:locale', '' ),
			'twitter_card'        => array( 'twitter:card', 'summary_large_image' ),
			'twitter_title'       => array( 'twitter:title', '{title}' ),
			'twitter_description' => array( 'twitter:description', '{description}' ),
			'twitter_image'       => array( 'twitter:image', '{image}' ),
			'twitter_site'        => array( 'twitter:site', '' ),
		);
	}

	/**
	 * On/off features managed by the checklist. Each key maps to a label
	 * shown in the checklist row.
	 */
	private static function features() {
		return array( 'canonical', 'meta_description', 'robots_meta', 'verification' );
	}

	/**
	 * AI crawler user-agents with human-readable names.
	 */
	private static function ai_crawlers() {
		return array(
			'GPTBot'         => 'OpenAI (ChatGPT training)',
			'OAI-SearchBot'  => 'OpenAI (search)',
			'ClaudeBot'      => 'Anthropic (Claude)',
			'CCBot'          => 'Common Crawl',
			'Google-Extended'=> 'Google (Gemini training)',
			'PerplexityBot'  => 'Perplexity',
			'Applebot-Extended' => 'Apple (Apple Intelligence training)',
		);
	}

	private static function defaults() {
		$name        = wp_strip_all_tags( get_bloginfo( 'name' ) );
		$description = wp_strip_all_tags( get_bloginfo( 'description' ) );
		$home        = home_url( '/' );
		$sitemap     = home_url( '/wp-sitemap.xml' );
		$defaults    = array(
			'llms'        => "# {$name}\n\n> {$description}\n\n- [Home]({$home})\n- [Sitemap]({$sitemap})\n- [Full guide](" . home_url( '/llms-full.txt' ) . ")\n",
			'llms_full'   => "# {$name}\n\n{$description}\n\nVisit {$home} and {$sitemap} for public pages.\n",
			'agents'      => "# {$name}\n\nThis file provides context for agents visiting this website. Respect the site's access controls and robots.txt.\n\n- Website: {$home}\n- Sitemap: {$sitemap}\n- Site guide: " . home_url( '/llms.txt' ) . "\n",
			'changelog'   => "# Changelog\n\nSignificant changes to this website can be documented here.\n",
			'discovery'   => wp_json_encode(
				array(
					'name'        => $name,
					'description' => $description,
					'website'     => $home,
					'llms'        => home_url( '/llms.txt' ),
					'llms_full'   => home_url( '/llms-full.txt' ),
					'agents'      => home_url( '/AGENTS.md' ),
					'changelog'   => home_url( '/CHANGELOG.md' ),
					'sitemap'     => $sitemap,
				),
				JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
			),
			'social_enabled' => '0',
			// Feature toggles: everything stays off until the user enables it.
			'robots_mode'        => 'leave',
			'robots_ai_policy'   => 'allow',
			'robots_custom'      => '',
			'canonical'          => '0',
			'meta_description'   => '0',
			'robots_meta'        => '0',
			'verification'       => '0',
			'google_site_verification'   => '',
			'bing_site_verification'     => '',
			'pinterest_site_verification' => '',
			'sitemap_last_state' => '',
			'sitemap_broken_at'  => '',
		);
		foreach ( self::social_fields() as $key => $field ) {
			$defaults[ $key ] = $field[1];
		}
		return $defaults;
	}

	private static function settings() {
		$settings = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $settings ) ? $settings : array(), self::defaults() );
	}

	public static function register_settings() {
		register_setting( 'ai_seo_plugin', self::OPTION, array( 'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ) ) );
	}

	public static function sanitize_settings( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$previous = self::settings();
		$output   = array();

		// Per-document enable toggles. A checkbox only sends a value when it is
		// checked, so build the enabled list explicitly from the submitted map.
		$enabled_map = isset( $input[ self::ENABLED_KEY ] ) && is_array( $input[ self::ENABLED_KEY ] ) ? $input[ self::ENABLED_KEY ] : array();
		$enabled     = array();
		foreach ( self::documents() as $document ) {
			$key = $document[0];
			if ( ! empty( $enabled_map[ $key ] ) ) {
				$enabled[] = $key;
			}
			$value = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? wp_check_invalid_utf8( $input[ $key ] ) : '';
			$value = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', str_replace( array( "\r\n", "\r" ), "\n", $value ) );
			if ( 'discovery' === $key ) {
				$decoded = json_decode( $value );
				if ( JSON_ERROR_NONE !== json_last_error() || ! is_object( $decoded ) ) {
					add_settings_error( self::OPTION, 'invalid_json', __( 'Discovery JSON must be a valid JSON object. Its previous value was retained.', 'ai-seo-plugin' ) );
					$value = $previous[ $key ];
				}
			}
			$output[ $key ] = $value;
		}
		$output[ self::ENABLED_KEY ] = $enabled;

		// Sitemap toggle.
		$sitemap_requested = ! empty( $input['sitemap_enabled'] );
		$output['sitemap_enabled'] = $sitemap_requested ? '1' : '0';
		if ( $sitemap_requested && ! self::sitemap_route_active() ) {
			self::activate_sitemap_route();
		}

		$output['social_enabled'] = empty( $input['social_enabled'] ) ? '0' : '1';
		foreach ( self::social_fields() as $key => $field ) {
			$output[ $key ] = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
		}

		// Feature toggles.
		foreach ( self::features() as $feature ) {
			$output[ $feature ] = empty( $input[ $feature ] ) ? '0' : '1';
		}

		// Verification codes: tags only render when the feature is enabled.
		foreach ( array( 'google_site_verification', 'bing_site_verification', 'pinterest_site_verification' ) as $vkey ) {
			$output[ $vkey ] = isset( $input[ $vkey ] ) && is_string( $input[ $vkey ] ) ? sanitize_text_field( $input[ $vkey ] ) : '';
		}

		// robots.txt mode: 'site' (generate) or 'leave' (do not touch).
		$robots_mode = isset( $input['robots_mode'] ) ? sanitize_key( $input['robots_mode'] ) : 'site';
		$output['robots_mode'] = in_array( $robots_mode, array( 'site', 'leave' ), true ) ? $robots_mode : 'site';
		$ai_policy = isset( $input['robots_ai_policy'] ) ? sanitize_key( $input['robots_ai_policy'] ) : 'allow';
		$output['robots_ai_policy'] = in_array( $ai_policy, array( 'allow', 'block' ), true ) ? $ai_policy : 'allow';
		// Custom rules: one directive per line, restricted to safe characters.
		$custom = isset( $input['robots_custom'] ) && is_string( $input['robots_custom'] ) ? $input['robots_custom'] : '';
		$custom = str_replace( array( "\r\n", "\r" ), "\n", $custom );
		$custom_lines = array();
		foreach ( explode( "\n", $custom ) as $line ) {
			$line = trim( $line );
			if ( '' === $line || preg_match( '/^[A-Za-z-*:][A-Za-z0-9-*:. \/]*$/', $line ) ) {
				$custom_lines[] = $line;
			}
		}
		$output['robots_custom'] = implode( "\n", $custom_lines );

		return $output;
	}

	/* ---------------------------------------------------------------------
	 * Sitemap detection and generator
	 * ------------------------------------------------------------------- */

	/**
	 * Look for a live sitemap on the site: WordPress core's wp-sitemap.xml,
	 * an seo-sitemap style file from another plugin, or this plugin's own
	 * generated sitemap.
	 */
	private static function sitemap_route_active() {
		return '1' === self::settings()['sitemap_enabled'];
	}

	public static function detect_sitemap( $remember = false ) {
		$settings = self::settings();

		// This plugin's own sitemap is active when the toggle is on.
		if ( '1' === ( isset( $settings['sitemap_enabled'] ) ? $settings['sitemap_enabled'] : '' ) ) {
			$result = array(
				'found'  => true,
				'url'    => home_url( '/' . self::SITEMAP_ROUTE ),
				'source' => 'plugin',
			);
			if ( $remember ) {
				self::remember_sitemap_state( $result );
			}
			return $result;
		}

		// WordPress core sitemap (5.5+): probe it directly so the check is live.
		$core = home_url( '/wp-sitemap.xml' );
		if ( self::url_serves_xml( $core ) ) {
			$result = array( 'found' => true, 'url' => $core, 'source' => 'core' );
			if ( $remember ) {
				self::remember_sitemap_state( $result );
			}
			return $result;
		}

		// Common third-party sitemap files (Yoast, Rank Math, All in One SEO).
		foreach ( array( '/sitemap_index.xml', '/sitemap.xml', '/seo-sitemap.xml' ) as $candidate ) {
			$url = home_url( $candidate );
			if ( self::url_serves_xml( $url ) ) {
				$result = array( 'found' => true, 'url' => $url, 'source' => 'other' );
				if ( $remember ) {
					self::remember_sitemap_state( $result );
				}
				return $result;
			}
		}

		if ( $remember ) {
			self::remember_sitemap_state( array( 'found' => false, 'url' => '', 'source' => '' ) );
		}
		return array( 'found' => false, 'url' => '', 'source' => '' );
	}

	/**
	 * Track the last known sitemap state so the checklist can warn when a
	 * previously working sitemap stops responding (broken sitemap alert).
	 */
	private static function remember_sitemap_state( $result ) {
		$settings = get_option( self::OPTION, array() );
		$settings = is_array( $settings ) ? $settings : array();
		$signature = $result['found'] ? $result['source'] . ':' . $result['url'] : '';
		$previous  = isset( $settings['sitemap_last_state'] ) ? (string) $settings['sitemap_last_state'] : '';
		if ( '' !== $signature && $signature !== $previous ) {
			// State changed to a working sitemap; clear any broken alert.
			$settings['sitemap_last_state'] = $signature;
			$settings['sitemap_broken_at'] = '';
			update_option( self::OPTION, $settings, false );
		} elseif ( '' === $signature && '' !== $previous ) {
			// A previously found sitemap is no longer responding.
			if ( '' === ( isset( $settings['sitemap_broken_at'] ) ? $settings['sitemap_broken_at'] : '' ) ) {
				$settings['sitemap_broken_at'] = current_time( 'mysql' );
				update_option( self::OPTION, $settings, false );
			}
		}
	}

	/**
	 * Details about a previously working sitemap that has stopped responding.
	 */
	public static function broken_sitemap_alert() {
		$settings = self::settings();
		if ( '' === (string) $settings['sitemap_broken_at'] || '' === (string) $settings['sitemap_last_state'] ) {
			return false;
		}
		$parts = explode( ':', $settings['sitemap_last_state'], 2 );
		return array(
			'source' => isset( $parts[0] ) ? $parts[0] : '',
			'url'    => isset( $parts[1] ) ? $parts[1] : '',
			'since'  => (string) $settings['sitemap_broken_at'],
		);
	}

	/**
	 * True when the URL answers with HTTP 200 and XML content.
	 */
	private static function url_serves_xml( $url ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'    => 5,
				'redirection' => 0,
				'sslverify'  => true,
			)
		);
		if ( is_wp_error( $response ) ) {
			return false;
		}
		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return false;
		}
		$type = wp_remote_retrieve_header( $response, 'content-type' );
		$body = (string) wp_remote_retrieve_body( $response );
		$is_xml = ( is_string( $type ) && false !== stripos( $type, 'xml' ) )
			|| 0 === stripos( ltrim( $body ), '<?xml' )
			|| false !== stripos( substr( $body, 0, 200 ), '<urlset' )
			|| false !== stripos( substr( $body, 0, 200 ), '<sitemapindex' );
		return $is_xml && false !== stripos( $body, '<url' );
	}

	/**
	 * Register the virtual sitemap route and flush rewrites.
	 */
	public static function activate_sitemap_route() {
		self::add_sitemap_rewrite();
		flush_rewrite_rules( false );
	}

	public static function add_query_var( $vars ) {
		$vars[] = 'ai_seo_sitemap';
		return $vars;
	}

	public static function add_sitemap_rewrite() {
		add_rewrite_rule( '^' . self::SITEMAP_ROUTE . '$', 'index.php?ai_seo_sitemap=1', 'top' );
	}

	/**
	 * Build a urlset sitemap from public posts and pages.
	 */
	private static function build_sitemap() {
		$urls = array( home_url( '/' ) );

		$types = get_post_types( array( 'public' => true, 'publicly_queryable' => true ), 'names' );
		unset( $types['attachment'] );
		foreach ( $types as $type ) {
			$posts = get_posts( array(
				'post_type'        => $type,
				'post_status'      => 'publish',
				'posts_per_page'   => 500,
				'orderby'          => 'modified',
				'order'            => 'DESC',
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => false,
			) );
			foreach ( $posts as $post_id ) {
				$urls[] = get_permalink( $post_id );
			}
		}

		$urls = array_values( array_unique( array_filter( $urls ) ) );

		$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
		$xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
		foreach ( $urls as $url ) {
			$xml .= "\t<url>\n\t\t<loc>" . esc_url( $url ) . "</loc>\n\t</url>\n";
		}
		$xml .= "</urlset>\n";
		return $xml;
	}

	/**
	 * Serve the generated sitemap on the virtual route.
	 */
	public static function maybe_serve_sitemap() {
		if ( ! get_query_var( 'ai_seo_sitemap' ) ) {
			return;
		}
		$settings = self::settings();
		if ( '1' !== ( isset( $settings['sitemap_enabled'] ) ? $settings['sitemap_enabled'] : '' ) ) {
			// Disabled: fall through to normal routing (likely a 404).
			return;
		}
		status_header( 200 );
		nocache_headers();
		header( 'Content-Type: application/xml; charset=UTF-8' );
		echo self::build_sitemap(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- XML document.
		exit;
	}

	/**
	 * Live status check for pass/fail checklist rows that have no toggle.
	 */
	public static function check_feature_state( $feature ) {
		if ( 'favicon' === $feature ) {
			return (bool) get_site_icon_url();
		}
		if ( 'rss' === $feature ) {
			$response = wp_remote_get( home_url( '/feed/' ), array( 'timeout' => 5, 'redirection' => 0 ) );
			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				return false;
			}
			$body = (string) wp_remote_retrieve_body( $response );
			return false !== stripos( $body, '<feed' ) || false !== stripos( $body, '<rss' );
		}
		return false;
	}

	/**
	 * Build the robots.txt content based on the selected AI crawler policy
	 * and any custom rules the user added.
	 */
	private static function build_robots() {
		$settings = self::settings();
		$lines = array( 'User-agent: *', 'Disallow: /wp-admin/', 'Allow: /wp-admin/admin-ajax.php', '' );
		$lines[] = 'Sitemap: ' . self::detect_sitemap()['url'];
		if ( 'block' === $settings['robots_ai_policy'] ) {
			$lines[] = '';
			$lines[] = '# AI crawler rules';
			foreach ( self::ai_crawlers() as $agent => $label ) {
				$lines[] = 'User-agent: ' . $agent;
				$lines[] = 'Disallow: /';
			}
		}
		if ( '' !== trim( (string) $settings['robots_custom'] ) ) {
			$lines[] = '';
			$lines[] = '# Custom rules';
			$lines[] = trim( (string) $settings['robots_custom'] );
		}
		return implode( "\n", $lines ) . "\n";
	}

	/**
	 * Serve the generated robots.txt when no physical file exists.
	 */
	public static function maybe_serve_robots() {
		if ( ! get_option( 'blog_public' ) || ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$path      = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = trailingslashit( $home_path ? $home_path : '/' );
		if ( ! is_string( $path ) || 'robots.txt' !== substr( $path, strlen( $home_path ) ) ) {
			return;
		}
		$settings = self::settings();
		if ( 'leave' === $settings['robots_mode'] ) {
			return; // Do not manage robots.txt.
		}
		// A physical robots.txt in the web root wins; only serve virtually
		// when WordPress routing reaches us.
		status_header( 200 );
		nocache_headers();
		header( 'Content-Type: text/plain; charset=UTF-8' );
		echo self::build_robots(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text.
		exit;
	}

	/**
	 * Detect whether a physical robots.txt file exists in the web root.
	 */
	private static function has_physical_robots() {
		static $cached = null;
		if ( null !== $cached ) {
			return $cached;
		}
		$cached = file_exists( ABSPATH . 'robots.txt' );
		return $cached;
	}

		/* ---------------------------------------------------------------------
	 * Settings page
	 * ------------------------------------------------------------------- */

	public static function enqueue_assets( $hook ) {
		// Load on this plugin's page, the AI SEO PLUGIN page, and the
		// SEO Marketing Checklist page (which embeds the toolkit in a tab).
		$looks_right = false !== strpos( (string) $hook, 'ai-seo' )
			|| false !== strpos( (string) $hook, 'seomarketingchecklist' );
		if ( ! $looks_right ) {
			return;
		}
		$assets_url = defined( 'SEOMARKETINGCHECKLIST_URL' ) ? SEOMARKETINGCHECKLIST_URL : plugin_dir_url( dirname( __DIR__ ) . '/ai-seo-plugin.php' );
		wp_enqueue_style( 'ai-seo-plugin-admin', $assets_url . 'assets/admin.css', array(), '2.0.3' );
		wp_enqueue_script( 'ai-seo-plugin-admin', $assets_url . 'assets/admin.js', array(), '2.0.3', true );
	}

	public static function settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = self::settings();
		$enabled  = self::enabled_documents();
		// Remember=true records the sitemap state so a previously working
		// sitemap that stops responding triggers the broken-sitemap alert.
		$sitemap  = self::detect_sitemap( true );
		$assets_url = defined( 'SEOMARKETINGCHECKLIST_URL' ) ? SEOMARKETINGCHECKLIST_URL : plugin_dir_url( dirname( __DIR__ ) . '/ai-seo-plugin.php' );
		?>
		<div class="wrap ai-seo-wrap">
			<?php // The "AI SEO PLUGIN" heading is only shown on the standalone plugin's own page — the embedded tab in the SEO Marketing Checklist already has its own page heading. ?>
			<?php if ( ! defined( 'SEOMARKETINGCHECKLIST_URL' ) ) : ?>
				<h1><?php esc_html_e( 'AI SEO PLUGIN', 'ai-seo-plugin' ); ?></h1>
			<?php endif; ?>
			<div class="notice notice-info" style="border-left-color:#00a32a;">
				<p><strong><?php esc_html_e( 'The plugin changes nothing on your site until you enable the feature yourself.', 'ai-seo-plugin' ); ?></strong></p>
				<p><?php esc_html_e( 'Every item below is disabled by default. Nothing is served, generated, or output until you switch it on and save. Safe to use alongside another SEO plugin: only enable the items your existing plugin does not already cover, and leave the rest off to avoid duplicate tags.', 'ai-seo-plugin' ); ?></p>
			</div>
			<?php settings_errors( self::OPTION ); ?>
			<p><?php esc_html_e( 'A live checklist of the AI discovery files, sitemap, and social tags this plugin manages. Each item is disabled until you switch it on — nothing is served publicly until you enable it.', 'ai-seo-plugin' ); ?></p>
			<p><?php esc_html_e( 'Your web server must route these paths to WordPress. Existing files or server rules can override the virtual documents. Saved documents keep their URLs, so update them if your site address changes.', 'ai-seo-plugin' ); ?></p>
			<?php if ( ! get_option( 'blog_public' ) ) : ?>
				<p><strong><?php esc_html_e( 'Search engine visibility is disabled; the plugin will not serve its documents or social tags until it is enabled.', 'ai-seo-plugin' ); ?></strong></p>
			<?php endif; ?>

			<!-- Live checklist (inside the main form so toggles save without JS) -->
			<form action="options.php" method="post" id="ai-seo-main-form">
				<?php settings_fields( 'ai_seo_plugin' ); ?>
				<div class="ai-seo-checklist" id="ai-seo-checklist">
				<h2><?php esc_html_e( 'Setup checklist', 'ai-seo-plugin' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Enable each item individually — nothing is live until you switch it on here.', 'ai-seo-plugin' ); ?></p>

				<!-- Sitemap item -->
				<div class="ai-seo-checklist-item <?php echo $sitemap['found'] ? 'ai-seo-item-ok' : 'ai-seo-item-missing'; ?>" id="ai-seo-sitemap-item">
					<div class="ai-seo-checklist-main">
						<p class="ai-seo-checklist-title">
							<span class="ai-seo-status-dot" aria-hidden="true"></span>
							<?php esc_html_e( 'Sitemap', 'ai-seo-plugin' ); ?>
							<code class="ai-seo-path"><?php echo esc_html( $sitemap['found'] ? wp_parse_url( $sitemap['url'], PHP_URL_PATH ) : '/ai-seo-sitemap.xml' ); ?></code>
						</p>
						<?php if ( 'plugin' === $sitemap['source'] ) : ?>
							<p class="ai-seo-checklist-desc">
								<?php esc_html_e( 'This plugin’s sitemap is enabled and being served. It lists every public post and page so crawlers can discover them. Turn this toggle off to stop serving it.', 'ai-seo-plugin' ); ?>
								<a href="<?php echo esc_url( $sitemap['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View sitemap', 'ai-seo-plugin' ); ?></a>
							</p>
						<?php elseif ( $sitemap['found'] ) : ?>
							<p class="ai-seo-checklist-desc">
								<?php
								$labels = array(
									'core'  => __( 'A live WordPress sitemap was found and is being served.', 'ai-seo-plugin' ),
									'other' => __( 'A sitemap from another plugin or the server was found and is being served. There is nothing to enable.', 'ai-seo-plugin' ),
								);
								echo esc_html( isset( $labels[ $sitemap['source'] ] ) ? $labels[ $sitemap['source'] ] : '' );
								?>
								<a href="<?php echo esc_url( $sitemap['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View sitemap', 'ai-seo-plugin' ); ?></a>
							</p>
						<?php else : ?>
							<p class="ai-seo-checklist-desc"><?php esc_html_e( 'No live sitemap was detected. Turn this toggle on and save to create one — it lists every public post and page on your site so crawlers can discover them.', 'ai-seo-plugin' ); ?></p>
						<?php endif; ?>
					</div>
					<div class="ai-seo-checklist-action">
						<?php $sitemap_plugin_state = ( '1' === $settings['sitemap_enabled'] ); ?>
						<?php if ( 'plugin' === $sitemap['source'] || $sitemap_plugin_state ) : ?>
							<label class="ai-seo-switch">
								<input type="checkbox"
									class="ai-seo-toggle"
									name="<?php echo esc_attr( self::OPTION ); ?>[sitemap_enabled]"
									value="1"
									<?php checked( $sitemap_plugin_state ); ?>>
								<span class="ai-seo-slider" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Enable the built-in sitemap', 'ai-seo-plugin' ); ?></span>
							</label>
							<span class="ai-seo-toggle-status"><?php echo esc_html( $sitemap_plugin_state ? __( 'Enabled', 'ai-seo-plugin' ) : __( 'Disabled', 'ai-seo-plugin' ) ); ?></span>
						<?php else : ?>
							<span class="ai-seo-pill"><?php esc_html_e( 'Already active', 'ai-seo-plugin' ); ?></span>
						<?php endif; ?>
					</div>
				</div>

				<!-- Broken sitemap alert -->
				<?php $broken = self::broken_sitemap_alert(); ?>
				<?php if ( $broken ) : ?>
					<div class="ai-seo-checklist-item ai-seo-item-broken">
						<div class="ai-seo-checklist-main">
							<p class="ai-seo-checklist-title">
								<span class="ai-seo-status-dot" aria-hidden="true"></span>
								<?php esc_html_e( 'Sitemap no longer responding', 'ai-seo-plugin' ); ?>
							</p>
							<p class="ai-seo-checklist-desc">
								<?php
								printf(
									/* translators: 1: sitemap URL, 2: date. */
									esc_html__( 'The sitemap at %1$s was working but is no longer responding (detected %2$s). Check your SEO plugin or server configuration, or re-enable the built-in generator.', 'ai-seo-plugin' ),
									esc_html( $broken['url'] ),
									esc_html( $broken['since'] )
								);
								?>
							</p>
						</div>
					</div>
				<?php endif; ?>

				<!-- Feature rows -->
				<?php
				$feature_rows = array(
					'robots'           => array(
						'title' => __( 'robots.txt management', 'ai-seo-plugin' ),
						'desc'  => __( 'robots.txt tells every crawler — including AI crawlers — what they may access. This plugin can generate it for you: choose whether AI crawlers (ChatGPT, Claude, Perplexity and others) are allowed or blocked, and add your own rules. If a physical robots.txt file already exists in your web root, it takes priority and this generator only applies when WordPress serves the file.', 'ai-seo-plugin' ),
					),
					'canonical'        => array(
						'title' => __( 'Canonical URLs', 'ai-seo-plugin' ),
						'desc'  => __( 'Adds a <link rel="canonical"> tag telling search engines the one true address of each page. This prevents duplicate-content problems when the same page is reachable under several URLs — one of the most common SEO issues.', 'ai-seo-plugin' ),
					),
					'meta_description' => array(
						'title' => __( 'Default meta description', 'ai-seo-plugin' ),
						'desc'  => __( 'Outputs a <meta name="description"> tag for every public page. It uses the page excerpt when one is written, and falls back to your site tagline when it is not — so no page is ever sent to search results without a description.', 'ai-seo-plugin' ),
					),
					'robots_meta'      => array(
						'title' => __( 'Search engine indexing controls', 'ai-seo-plugin' ),
						'desc'  => __( 'Adds a robots meta tag that explicitly tells search engines to index pages, follow links, and allow large image previews in Google Discover and search results. Enable this if your theme or another plugin emits conflicting or missing robots directives.', 'ai-seo-plugin' ),
					),
					'verification'     => array(
						'title' => __( 'Site verification tags', 'ai-seo-plugin' ),
						'desc'  => __( 'Adds the verification meta tags that prove to Google Search Console, Bing Webmaster Tools and Pinterest that you own this site. Paste each code below, then enable this item. Verification is required before those tools will show you your site data.', 'ai-seo-plugin' ),
					),
					'favicon'          => array(
						'title' => __( 'Favicon / site icon', 'ai-seo-plugin' ),
						'desc'  => __( 'A site icon is what browsers, bookmarks, and social shares show as your tiny logo. It is also the fallback image for social tags when a page has no featured image. Check whether one is set; if not, set one under Appearance > Customize > Site Identity.', 'ai-seo-plugin' ),
					),
					'rss'              => array(
						'title' => __( 'RSS feed', 'ai-seo-plugin' ),
						'desc'  => __( 'Your RSS feed (yoursite.com/feed) lets subscribers, readers, and AI aggregators follow your content automatically. This check verifies the feed is live. Feeds are enabled in WordPress by default under Settings > Reading.', 'ai-seo-plugin' ),
					),
				);
				foreach ( $feature_rows as $feature_key => $row ) :
					$feature_state = in_array( $feature_key, array( 'favicon', 'rss' ), true ) ? self::check_feature_state( $feature_key ) : ( '1' === $settings[ $feature_key ] );
					$is_toggle = ! in_array( $feature_key, array( 'favicon', 'rss' ), true );
					?>
					<div class="ai-seo-checklist-item <?php echo $feature_state ? 'ai-seo-item-ok' : ( 'favicon' === $feature_key ? 'ai-seo-item-missing' : 'ai-seo-item-off' ); ?>" data-feature-key="<?php echo esc_attr( $feature_key ); ?>">
						<div class="ai-seo-checklist-main">
							<p class="ai-seo-checklist-title">
								<span class="ai-seo-status-dot" aria-hidden="true"></span>
								<?php echo esc_html( $row['title'] ); ?>
							</p>
							<p class="ai-seo-checklist-desc"><?php echo esc_html( $row['desc'] ); ?></p>
							<?php if ( 'favicon' === $feature_key ) : ?>
								<p class="ai-seo-checklist-desc">
									<?php echo esc_html( $feature_state ? __( 'A site icon is set. It will be used as the social image fallback.', 'ai-seo-plugin' ) : __( 'No site icon is set. Social shares will have no image fallback.', 'ai-seo-plugin' ) ); ?>
									<?php if ( ! $feature_state ) : ?>
										<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Set a site icon', 'ai-seo-plugin' ); ?></a>
									<?php endif; ?>
								</p>
							<?php elseif ( 'rss' === $feature_key ) : ?>
								<p class="ai-seo-checklist-desc">
									<?php echo esc_html( $feature_state ? __( 'Your feed is live and responding.', 'ai-seo-plugin' ) : __( 'Your feed did not respond or returned an error. Check Settings > Reading and your permalink settings.', 'ai-seo-plugin' ) ); ?>
									<a href="<?php echo esc_url( home_url( '/feed/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View feed', 'ai-seo-plugin' ); ?></a>
								</p>
							<?php elseif ( 'robots' === $feature_key ) : ?>
								<p class="ai-seo-checklist-desc">
									<a href="<?php echo esc_url( home_url( '/robots.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View robots.txt', 'ai-seo-plugin' ); ?></a>
									<?php if ( self::has_physical_robots() ) : ?>
										— <?php esc_html_e( 'Note: a physical robots.txt file exists in your web root and takes priority over this generator.', 'ai-seo-plugin' ); ?>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</div>
						<div class="ai-seo-checklist-action">
							<?php if ( $is_toggle ) : ?>
								<label class="ai-seo-switch">
									<input type="checkbox"
										name="<?php echo esc_attr( self::OPTION . '[' . $feature_key . ']' ); ?>"
										value="1"
										data-key="<?php echo esc_attr( $feature_key ); ?>"
										<?php checked( '1' === $settings[ $feature_key ] ); ?>>
									<span class="ai-seo-slider" aria-hidden="true"></span>
									<span class="screen-reader-text"><?php echo esc_html( sprintf( __( 'Enable %s', 'ai-seo-plugin' ), $row['title'] ) ); ?></span>
								</label>
								<span class="ai-seo-toggle-status" aria-live="polite"><?php echo esc_html( '1' === $settings[ $feature_key ] ? __( 'Enabled', 'ai-seo-plugin' ) : __( 'Disabled', 'ai-seo-plugin' ) ); ?></span>
							<?php else : ?>
								<span class="ai-seo-pill <?php echo $feature_state ? 'ai-seo-pill-on' : ''; ?>"><?php echo esc_html( $feature_state ? __( 'Active', 'ai-seo-plugin' ) : __( 'Needs attention', 'ai-seo-plugin' ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<!-- Per-document toggles -->
				<?php foreach ( self::documents() as $path => $document ) :
					$key   = $document[0];
					$state = self::is_document_enabled( $key );
					?>
					<div class="ai-seo-checklist-item <?php echo $state ? 'ai-seo-item-ok' : 'ai-seo-item-off'; ?>" data-document-key="<?php echo esc_attr( $key ); ?>">
						<div class="ai-seo-checklist-main">
							<p class="ai-seo-checklist-title">
								<span class="ai-seo-status-dot" aria-hidden="true"></span>
								<?php echo esc_html( $path ); ?>
								<?php if ( $state ) : ?>
									<code class="ai-seo-path"><a href="<?php echo esc_url( home_url( '/' . $path ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/' . $path ) ); ?></a></code>
								<?php else : ?>
									<code class="ai-seo-path ai-seo-path-disabled"><?php echo esc_html( home_url( '/' . $path ) ); ?></code>
								<?php endif; ?>
							</p>
							<p class="ai-seo-checklist-desc"><?php echo esc_html( $document[1] ); ?></p>
						</div>
						<div class="ai-seo-checklist-action">
							<label class="ai-seo-switch">
								<input type="checkbox"
									class="ai-seo-toggle"
									name="<?php echo esc_attr( self::OPTION . '[' . self::ENABLED_KEY . '][' . $key . ']' ); ?>"
									value="1"
									data-key="<?php echo esc_attr( $key ); ?>"
									<?php checked( $state ); ?>>
								<span class="ai-seo-slider" aria-hidden="true"></span>
								<span class="screen-reader-text">
									<?php
									/* translators: %s: document path. */
									printf( esc_html__( 'Enable %s', 'ai-seo-plugin' ), esc_html( $path ) );
									?>
								</span>
							</label>
							<span class="ai-seo-toggle-status" aria-live="polite">
								<?php echo esc_html( $state ? __( 'Enabled', 'ai-seo-plugin' ) : __( 'Disabled', 'ai-seo-plugin' ) ); ?>
							</span>
						</div>
						<div class="ai-seo-doc-editor">
							<label for="ai-seo-<?php echo esc_attr( $key ); ?>">
								<?php esc_html_e( 'Edit the contents of this document, then click Save settings.', 'ai-seo-plugin' ); ?>
							</label>
							<textarea class="large-text code" rows="8" id="ai-seo-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::OPTION . '[' . $key . ']' ); ?>"><?php echo esc_textarea( $settings[ $key ] ); ?></textarea>
						</div>
					</div>
				<?php endforeach; ?>
				</div><!-- /ai-seo-checklist -->

				<!-- robots.txt management -->
				<h2><?php esc_html_e( 'robots.txt management', 'ai-seo-plugin' ); ?></h2>
				<p><?php esc_html_e( 'Choose how this plugin handles robots.txt and whether AI crawlers may access your site.', 'ai-seo-plugin' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'robots.txt handling', 'ai-seo-plugin' ); ?></th>
						<td>
							<label><input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[robots_mode]" value="site" <?php checked( $settings['robots_mode'], 'site' ); ?>> <?php esc_html_e( 'Generate robots.txt with this plugin (recommended)', 'ai-seo-plugin' ); ?></label><br>
							<label><input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[robots_mode]" value="leave" <?php checked( $settings['robots_mode'], 'leave' ); ?>> <?php esc_html_e( 'Do not manage robots.txt (leave it to my server or another plugin)', 'ai-seo-plugin' ); ?></label>
							<p class="description"><?php esc_html_e( 'If a physical robots.txt file exists in your web root, it always takes priority. Delete that file for this generator to serve your settings.', 'ai-seo-plugin' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'AI crawlers', 'ai-seo-plugin' ); ?></th>
						<td>
							<label><input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[robots_ai_policy]" value="allow" <?php checked( $settings['robots_ai_policy'], 'allow' ); ?>> <?php esc_html_e( 'Allow AI crawlers (ChatGPT, Claude, Perplexity, and others) to access my site', 'ai-seo-plugin' ); ?></label><br>
							<label><input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[robots_ai_policy]" value="block" <?php checked( $settings['robots_ai_policy'], 'block' ); ?>> <?php esc_html_e( 'Block AI crawlers from accessing my site', 'ai-seo-plugin' ); ?></label>
							<p class="description"><?php esc_html_e( 'Allowing AI crawlers means your content can appear in AI answers and be used for training. Blocking keeps your content out of AI systems but may also reduce visibility in AI-driven search. This choice pairs with the llms.txt document above, which invites crawlers in.', 'ai-seo-plugin' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ai-seo-robots-custom"><?php esc_html_e( 'Custom rules', 'ai-seo-plugin' ); ?></label></th>
						<td>
							<textarea class="large-text code" rows="5" id="ai-seo-robots-custom" name="<?php echo esc_attr( self::OPTION ); ?>[robots_custom]"><?php echo esc_textarea( $settings['robots_custom'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Optional. One directive per line, for example: Disallow: /private/ — or User-agent: Bingbot with an Allow line beneath it. Lines that do not look like valid robots.txt directives are ignored when saved. Edit the text here and click Save settings to store your changes.', 'ai-seo-plugin' ); ?></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Site verification codes', 'ai-seo-plugin' ); ?></h2>
				<p><?php esc_html_e( 'Paste the verification codes from each service, then enable the Site verification tags item in the checklist. You can edit the fields directly and click Save settings to store them.', 'ai-seo-plugin' ); ?></p>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="ai-seo-google-verification"><?php esc_html_e( 'Google Search Console', 'ai-seo-plugin' ); ?></label></th>
						<td><input class="regular-text" type="text" id="ai-seo-google-verification" name="<?php echo esc_attr( self::OPTION ); ?>[google_site_verification]" value="<?php echo esc_attr( $settings['google_site_verification'] ); ?>">
						<p class="description"><?php esc_html_e( 'From Search Console: choose the HTML tag method and paste only the content value, for example abc123...', 'ai-seo-plugin' ); ?></p></td></tr>
					<tr><th scope="row"><label for="ai-seo-bing-verification"><?php esc_html_e( 'Bing Webmaster Tools', 'ai-seo-plugin' ); ?></label></th>
						<td><input class="regular-text" type="text" id="ai-seo-bing-verification" name="<?php echo esc_attr( self::OPTION ); ?>[bing_site_verification]" value="<?php echo esc_attr( $settings['bing_site_verification'] ); ?>">
						<p class="description"><?php esc_html_e( 'From Bing Webmaster Tools: paste the content value of its meta tag.', 'ai-seo-plugin' ); ?></p></td></tr>
					<tr><th scope="row"><label for="ai-seo-pinterest-verification"><?php esc_html_e( 'Pinterest', 'ai-seo-plugin' ); ?></label></th>
						<td><input class="regular-text" type="text" id="ai-seo-pinterest-verification" name="<?php echo esc_attr( self::OPTION ); ?>[pinterest_site_verification]" value="<?php echo esc_attr( $settings['pinterest_site_verification'] ); ?>">
						<p class="description"><?php esc_html_e( 'From Pinterest: paste the content value of its meta tag.', 'ai-seo-plugin' ); ?></p></td></tr>
				</table>

				<h2><?php esc_html_e( 'Open Graph and X / Twitter tags', 'ai-seo-plugin' ); ?></h2>
				<p><?php esc_html_e( 'These tags describe each public page when shared. Use {title}, {description}, {url}, {image}, {site_name}, or {type} for page-specific values. Leave a field empty to omit that tag. Image and URL fields must resolve to full URLs. Disable these tags if another SEO plugin already produces them. Edit the values directly and click Save settings to store your changes.', 'ai-seo-plugin' ); ?></p>
				<p class="description"><?php esc_html_e( 'Tip: og:locale is the language/region tag for shares, e.g. en_US or de_DE — leave it empty and Facebook will infer it.', 'ai-seo-plugin' ); ?></p>
				<p class="description"><?php esc_html_e( 'You can edit each tag value directly in its text field. Click the Save settings button at the bottom of this page to save your changes.', 'ai-seo-plugin' ); ?></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[social_enabled]" value="1" <?php checked( $settings['social_enabled'], '1' ); ?>> <?php esc_html_e( 'Output social tags', 'ai-seo-plugin' ); ?></label></p>
				<table class="form-table" role="presentation">
					<?php foreach ( self::social_fields() as $key => $field ) : ?>
						<tr><th scope="row"><label for="ai-seo-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
							<td><input class="regular-text" type="text" id="ai-seo-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $settings[ $key ] ); ?>"></td></tr>
					<?php endforeach; ?>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public static function serve_document() {
		if ( ! get_option( 'blog_public' ) || ! isset( $_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'] ) || ! in_array( $_SERVER['REQUEST_METHOD'], array( 'GET', 'HEAD' ), true ) ) {
			return;
		}
		$path      = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = trailingslashit( $home_path ? $home_path : '/' );
		if ( ! is_string( $path ) || 0 !== strpos( $path, $home_path ) ) {
			return;
		}
		$documents = self::documents();
		$relative  = substr( $path, strlen( $home_path ) );
		if ( ! isset( $documents[ $relative ] ) ) {
			return;
		}
		// Only serve documents the user has explicitly enabled.
		if ( ! self::is_document_enabled( $documents[ $relative ][0] ) ) {
			return;
		}
		$settings = self::settings();
		status_header( 200 );
		nocache_headers();
		header( 'Content-Type: ' . ( 'discovery' === $documents[ $relative ][0] ? 'application/json' : 'text/plain' ) . '; charset=UTF-8' );
		header( 'X-Content-Type-Options: nosniff' );
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
			echo $settings[ $documents[ $relative ][0] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text or validated JSON, not HTML.
		}
		exit;
	}

	/**
	 * Output canonical, meta description, robots, and verification tags in
	 * the head. Each part only renders when its feature is enabled.
	 */
	public static function head_tags() {
		$settings = self::settings();
		if ( ! get_option( 'blog_public' ) || is_admin() || is_feed() ) {
			return;
		}

		// Canonical URL.
		if ( '1' === $settings['canonical'] ) {
			$canonical = '';
			if ( is_singular() ) {
				$canonical = get_permalink();
			} elseif ( is_front_page() ) {
				$canonical = home_url( '/' );
			} elseif ( is_home() ) {
				$canonical = get_permalink( get_option( 'page_for_posts' ) );
			} elseif ( is_category() || is_tag() || is_tax() ) {
				$canonical = get_term_link( get_queried_object() );
			}
			if ( is_string( $canonical ) && '' !== $canonical && ! is_wp_error( $canonical ) ) {
				printf( "<link rel=\"canonical\" href=\"%s\" />\n", esc_url( $canonical ) );
			}
		}

		// Meta description: post excerpt when set, otherwise the site tagline.
		if ( '1' === $settings['meta_description'] ) {
			$description = '';
			if ( is_singular() ) {
				$description = get_the_excerpt();
				if ( '' === trim( (string) $description ) ) {
					$description = get_bloginfo( 'description' );
				}
			} else {
				$description = get_bloginfo( 'description' );
			}
			$description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $description ) ), 30, '…' );
			if ( '' !== $description ) {
				printf( "<meta name=\"description\" content=\"%s\" />\n", esc_attr( $description ) );
			}
		}

		// Robots meta (index/noindex and image preview size).
		if ( '1' === $settings['robots_meta'] ) {
			$max = is_singular() ? 'max-image-preview:large' : 'max-image-preview:large';
			printf( "<meta name=\"robots\" content=\"index, follow, %s\" />\n", esc_attr( $max ) );
		}

		// Site verification meta tags.
		if ( '1' === $settings['verification'] ) {
			foreach ( array(
				'google_site_verification'    => 'google-site-verification',
				'bing_site_verification'      => 'msvalidate.01',
				'pinterest_site_verification' => 'p:domain_verify',
			) as $vkey => $meta_name ) {
				$value = trim( (string) $settings[ $vkey ] );
				if ( '' !== $value ) {
					printf( "<meta name=\"%s\" content=\"%s\" />\n", esc_attr( $meta_name ), esc_attr( $value ) );
				}
			}
		}
	}

	public static function social_tags() {
		$settings = self::settings();
		if ( '1' !== $settings['social_enabled'] || ! get_option( 'blog_public' ) || is_feed() || is_404() || ( is_singular() && post_password_required() ) ) {
			return;
		}
		$description = get_bloginfo( 'description' );
		$image       = get_site_icon_url();
		$url         = is_singular() ? get_permalink() : get_pagenum_link();
		if ( is_singular() ) {
			$excerpt = get_the_excerpt();
			if ( $excerpt ) {
				$description = $excerpt;
			}
			$thumbnail = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
			if ( $thumbnail ) {
				$image = $thumbnail;
			}
		}
		$tokens = array(
			'{title}'       => wp_get_document_title(),
			'{description}' => wp_trim_words( wp_strip_all_tags( strip_shortcodes( $description ) ), 40, '…' ),
			'{url}'         => $url,
			'{image}'       => $image ? $image : '',
			'{site_name}'   => get_bloginfo( 'name' ),
			'{type}'        => is_singular() && ! is_front_page() ? 'article' : 'website',
		);
		foreach ( self::social_fields() as $key => $field ) {
			$value = trim( strtr( $settings[ $key ], $tokens ) );
			if ( in_array( $key, array( 'og_url', 'og_image', 'twitter_image' ), true ) ) {
				$parts = wp_parse_url( $value );
				$value = is_array( $parts ) && ! empty( $parts['host'] ) && isset( $parts['scheme'] ) && in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ? esc_url( $value, array( 'http', 'https' ) ) : '';
			} else {
				$value = esc_attr( $value );
			}
			if ( '' !== $value ) {
				printf( "<meta %s=\"%s\" content=\"%s\" />\n", 0 === strpos( $key, 'og_' ) ? 'property' : 'name', esc_attr( $field[0] ), $value );
			}
		}
	}
}
