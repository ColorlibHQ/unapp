<?php
/**
 * Optional, private Colorlib Showcase submission.
 *
 * The standalone plugin can also provide this screen on existing installations.
 * The two entry points share one class and one local submission record.
 *
 * @package Unapp
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Unapp_Showcase', false ) ) {
	final class Unapp_Showcase {
		const OPTION   = 'colorlib_showcase_submission';
		const ENDPOINT = 'https://updates.colorlib.com/showcase';
		const PAGE     = 'colorlib-showcase';

		/** Use the parent theme for child sites and recognize renamed installs. */
		private static function product() {
			$theme = wp_get_theme( get_template() );
			$uri   = $theme->get( 'UpdateURI' );
			if ( preg_match( '~^https://updates\.colorlib\.com/(theme/[a-z0-9][a-z0-9-]{0,62})\.json$~D', (string) $uri, $matches ) ) {
				return $matches[1];
			}

			$mirrors = array( 'activello', 'blaskan', 'bonkers', 'dazzling', 'illdy', 'newspaper-x', 'pinbin', 'pixova-lite', 'shapely', 'sparkling', 'travelify', 'tyche' );
			return in_array( get_template(), $mirrors, true ) ? 'theme/' . get_template() : '';
		}

		/** Derive the home page locally. A form field cannot override the URL. */
		private static function homepage() {
			$url = home_url( '/' );
			if ( 'production' !== wp_get_environment_type() || ! get_option( 'blog_public' ) ) {
				return '';
			}
			if ( strlen( $url ) > 512 || ! preg_match( '#^https://(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}(?:/[a-z0-9_~-]+)*/$#iD', $url ) ) {
				return '';
			}
			$host = wp_parse_url( $url, PHP_URL_HOST );
			if ( preg_match( '/(^|\.)(test|invalid|localhost|example|internal|onion|local|lan|home|arpa|colorlibhub\.com|colorlib\.com)$/iD', $host ) ) {
				return '';
			}
			return $url;
		}

		private static function screen_url() {
			return add_query_arg( 'page', self::PAGE, admin_url( 'themes.php' ) );
		}

		public static function menu() {
			if ( self::product() || get_option( self::OPTION ) ) {
				add_theme_page(
					__( 'Share your site with Colorlib', 'unapp' ),
					__( 'Share your site', 'unapp' ),
					'manage_options',
					self::PAGE,
					array( __CLASS__, 'screen' )
				);
			}
		}

		public static function invitation() {
			if ( current_user_can( 'manage_options' ) && ( self::homepage() || get_option( self::OPTION ) ) ) {
				?>
				<p><a href="<?php echo esc_url( self::screen_url() ); ?>"><?php esc_html_e( 'Share your finished site with Colorlib', 'unapp' ); ?></a>
					<?php esc_html_e( 'Optional, for private review only.', 'unapp' ); ?></p>
				<?php
			}
		}

		/** Bind consent to the exact URL and theme shown to the administrator. */
		private static function nonce_action( $entry ) {
			return 'colorlib_showcase_' . ( $entry ? $entry['id'] : self::homepage() . '|' . self::product() );
		}

		public static function screen() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			$entry   = get_option( self::OPTION );
			$url     = $entry ? $entry['url'] : self::homepage();
			$product = $entry ? $entry['product'] : self::product();
			$labels  = array(
				'pending'  => __( 'Submitted for private review. Keep this theme or plugin active while Colorlib checks your site.', 'unapp' ),
				'verified' => __( 'Colorlib verified your site. It is visible only in the team’s private showcase.', 'unapp' ),
				'unknown'  => __( 'Submission could not be confirmed. Check the status or try sending it again.', 'unapp' ),
			);
			$messages = array(
				'removed' => __( 'Your site has been removed from the showcase.', 'unapp' ),
				'absent'  => __( 'There is no longer a matching submission.', 'unapp' ),
				'error'   => __( 'Colorlib could not confirm the request. Your local details are saved so you can retry.', 'unapp' ),
				'blocked' => __( 'This address is already submitted or the review queue is full. No new submission was made.', 'unapp' ),
				'invalid' => __( 'Check that your site has a public HTTPS address and uses a supported Colorlib theme.', 'unapp' ),
			);
			$notice = get_transient( 'colorlib_showcase_notice_' . get_current_user_id() );
			delete_transient( 'colorlib_showcase_notice_' . get_current_user_id() );
			?>
			<div class="wrap">
				<h1><?php esc_html_e( 'Share your site with Colorlib', 'unapp' ); ?></h1>
				<?php if ( isset( $messages[ $notice ] ) ) : ?>
					<div class="notice notice-info inline"><p><?php echo esc_html( $messages[ $notice ] ); ?></p></div>
				<?php endif; ?>
				<div class="card" style="max-width:640px">
					<h2><?php echo esc_html( $entry ? __( 'Your submission', 'unapp' ) : __( 'Show us what you built', 'unapp' ) ); ?></h2>
					<p><?php esc_html_e( 'Only the Colorlib team can review your submission. Sharing is optional and does not affect updates. Your site will not be published in a public gallery.', 'unapp' ); ?></p>
					<?php if ( ! $url || ! $product ) : ?>
						<p><?php esc_html_e( 'Sharing is available for public HTTPS production sites running a supported Colorlib theme.', 'unapp' ); ?></p>
					<?php else : ?>
						<p style="overflow-wrap:anywhere"><strong><?php esc_html_e( 'Website', 'unapp' ); ?></strong> <code><?php echo esc_html( $url ); ?></code></p>
						<p><strong><?php esc_html_e( 'Theme', 'unapp' ); ?></strong> <code><?php echo esc_html( substr( $product, 6 ) ); ?></code></p>
						<p><?php esc_html_e( 'We send the address and theme shown above, your consent and random submission credentials to updates.colorlib.com. A special verification link on your site shows a code to the reviewer. No email, login or update identifier is included.', 'unapp' ); ?></p>
						<p><?php esc_html_e( 'Pending submissions expire after 30 days. Verified sites stay until removed. You can withdraw here at any time. Withdraw before switching themes or removing this feature.', 'unapp' ); ?></p>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="unapp_showcase">
							<?php wp_nonce_field( self::nonce_action( $entry ) ); ?>
							<?php if ( $entry ) : ?>
								<p role="status"><strong><?php echo esc_html( $labels[ $entry['status'] ] ); ?></strong></p>
								<p>
									<button class="button" type="submit" name="mode" value="status"><?php esc_html_e( 'Check status', 'unapp' ); ?></button>
									<button class="button" type="submit" name="mode" value="withdraw"><?php esc_html_e( 'Withdraw site', 'unapp' ); ?></button>
								</p>
							<?php endif; ?>
							<?php if ( ! $entry || 'unknown' === $entry['status'] ) : ?>
								<p><label><input type="checkbox" name="consent" value="yes" <?php echo $entry ? '' : 'required'; ?>>
									<?php esc_html_e( 'I manage this website and agree to share it with Colorlib for private review.', 'unapp' ); ?></label></p>
								<p><button class="button button-primary" type="submit" name="mode" value="submit"><?php esc_html_e( 'Submit my site', 'unapp' ); ?></button></p>
							<?php endif; ?>
						</form>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}

		/** A private review link proves possession without a server-side URL fetch. */
		public static function proof() {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only challenge using a separate random identifier.
			$id = isset( $_GET['colorlib_showcase_check'] ) && is_string( $_GET['colorlib_showcase_check'] ) ? wp_unslash( $_GET['colorlib_showcase_check'] ) : '';
			if ( ! $id ) {
				return;
			}
			$entry = get_option( self::OPTION );
			if ( ! $entry || ! hash_equals( $entry['id'], $id ) || $entry['url'] !== self::homepage() || $entry['product'] !== self::product() ) {
				return;
			}
			nocache_headers();
			header( 'Content-Type: text/plain; charset=UTF-8' );
			header( 'X-Robots-Tag: noindex, nofollow' );
			header( 'Referrer-Policy: no-referrer' );
			echo esc_html( 'Colorlib Showcase · ' . $entry['product'] . ' · ' . $entry['code'] );
			exit;
		}

		/** Keep the local withdrawal key on timeouts, including the first POST. */
		public static function process( $mode, $consent ) {
			$entry = get_option( self::OPTION );
			if ( 'submit' === $mode ) {
				$url     = self::homepage();
				$product = self::product();
				if ( ! $consent || ! $url || ! $product ) {
					return 'invalid';
				}
				if ( ! $entry ) {
					$entry = array(
						'id'      => bin2hex( random_bytes( 16 ) ),
						'key'     => bin2hex( random_bytes( 32 ) ),
						'code'    => bin2hex( random_bytes( 6 ) ),
						'url'     => $url,
						'product' => $product,
						'status'  => 'unknown',
					);
					if ( ! add_option( self::OPTION, $entry, '', false ) ) {
						return 'error';
					}
				}
				if ( $entry['url'] !== $url || $entry['product'] !== $product || 'unknown' !== $entry['status'] ) {
					return 'invalid';
				}
			} elseif ( ! $entry || ! in_array( $mode, array( 'status', 'withdraw' ), true ) ) {
				return 'invalid';
			}

			$body = array(
				'action' => $mode,
				'id'     => $entry['id'],
				'key'    => $entry['key'],
			);
			if ( 'submit' === $mode ) {
				$body['url']     = $entry['url'];
				$body['product'] = $entry['product'];
				$body['proof']   = hash( 'sha256', $entry['code'] );
				$body['consent'] = 'private-review-v1';
			}
			$response = wp_remote_post(
				self::ENDPOINT,
				array(
					'timeout'             => 10,
					'redirection'         => 0,
					'limit_response_size' => 1024,
					'user-agent'          => 'Colorlib-Showcase/1.0',
					'headers'             => array( 'Content-Type' => 'application/json' ),
					'body'                => wp_json_encode( $body ),
				)
			);
			if ( is_wp_error( $response ) || $entry !== get_option( self::OPTION ) ) {
				return 'error';
			}
			$http   = wp_remote_retrieve_response_code( $response );
			$data   = json_decode( wp_remote_retrieve_body( $response ), true );
			$status = $data['status'] ?? '';
			if ( 'submit' === $mode && in_array( $http, array( 400, 409 ), true ) && in_array( $status, array( 'invalid', 'unsupported', 'unavailable' ), true ) ) {
				delete_option( self::OPTION );
				return 409 === $http ? 'blocked' : 'invalid';
			}
			if ( ! in_array( $http, array( 200, 201 ), true ) ) {
				return 'error';
			}
			if ( ( 'withdraw' === $mode && 'removed' === $status ) || ( 'status' === $mode && 'absent' === $status ) ) {
				delete_option( self::OPTION );
				return $status;
			}
			if ( 'withdraw' !== $mode && in_array( $status, array( 'verified', 'pending' ), true ) ) {
				$entry['status'] = $status;
				update_option( self::OPTION, $entry, false );
				return $status;
			}
			return 'error';
		}

		public static function handle() {
			if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You cannot manage this submission.', 'unapp' ), '', array( 'response' => 403 ) );
			}
			check_admin_referer( self::nonce_action( get_option( self::OPTION ) ) );
			$mode   = isset( $_POST['mode'] ) && is_string( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : '';
			$notice = self::process( $mode, 'yes' === ( $_POST['consent'] ?? '' ) );
			set_transient( 'colorlib_showcase_notice_' . get_current_user_id(), $notice, MINUTE_IN_SECONDS );
			wp_safe_redirect( self::screen_url() );
			exit;
		}
	}

	add_action( 'admin_menu', array( 'Unapp_Showcase', 'menu' ) );
	add_action( 'unapp_starter_screen_footer', array( 'Unapp_Showcase', 'invitation' ), 8 );
	add_action( 'admin_post_unapp_showcase', array( 'Unapp_Showcase', 'handle' ) );
	add_action( 'template_redirect', array( 'Unapp_Showcase', 'proof' ), 0 );
}
