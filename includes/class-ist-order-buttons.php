<?php
/**
 * Order buttons: start a Telegram, Instagram or WhatsApp chat with the product details.
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the buttons and loads the shared front-end files.
 */
class IST_Order_Buttons {

	/**
	 * Hooks the buttons.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		if ( IST_Settings::get( 'order_buttons' ) ) {
			// Under the add-to-cart button, after the size and color choices; works in classic and block themes.
			add_action( 'woocommerce_after_add_to_cart_form', array( __CLASS__, 'render' ) );
		}
	}

	/**
	 * Registers the CSS and JS; they load only on pages that print a button.
	 */
	public static function register_assets() {
		wp_register_style( 'iran-shop-toolkit', IST_URL . 'assets/ist.css', array(), IST_VERSION );
		wp_register_script( 'iran-shop-toolkit', IST_URL . 'assets/ist.js', array(), IST_VERSION, true );
		wp_localize_script(
			'iran-shop-toolkit',
			'istData',
			array(
				'copied'  => __( 'Product details copied. Paste them in the chat.', 'iran-shop-toolkit' ),
				'chooseOptions' => __( 'Please choose the product options first.', 'iran-shop-toolkit' ),
				'digits'  => (bool) IST_Settings::get( 'persian_digits' ),
			)
		);
	}

	/**
	 * Loads the CSS and JS.
	 */
	public static function enqueue() {
		if ( ! wp_style_is( 'iran-shop-toolkit', 'registered' ) ) {
			self::register_assets();
		}
		wp_enqueue_style( 'iran-shop-toolkit' );
		wp_enqueue_script( 'iran-shop-toolkit' );
	}

	/**
	 * The channels that have a username or number.
	 *
	 * @return array[] Each: key, label, url.
	 */
	public static function channels() {
		$channels  = array();
		$telegram  = (string) IST_Settings::get( 'telegram' );
		$instagram = (string) IST_Settings::get( 'instagram' );
		$whatsapp  = (string) IST_Settings::get( 'whatsapp' );

		if ( '' !== $telegram ) {
			$channels[] = array(
				'key'   => 'telegram',
				'label' => __( 'Order on Telegram', 'iran-shop-toolkit' ),
				'url'   => 'https://t.me/' . rawurlencode( $telegram ),
			);
		}
		if ( '' !== $instagram ) {
			$channels[] = array(
				'key'   => 'instagram',
				'label' => __( 'Order on Instagram', 'iran-shop-toolkit' ),
				'url'   => 'https://ig.me/m/' . rawurlencode( $instagram ),
			);
		}
		if ( '' !== $whatsapp ) {
			$channels[] = array(
				'key'   => 'whatsapp',
				'label' => __( 'Order on WhatsApp', 'iran-shop-toolkit' ),
				'url'   => 'https://wa.me/' . rawurlencode( $whatsapp ),
			);
		}
		return $channels;
	}

	/**
	 * Icon for a channel.
	 *
	 * @param string $key Channel.
	 * @return string SVG.
	 */
	private static function icon( $key ) {
		$paths = array(
			'telegram'  => '<path d="M21.5 4.5 2.9 11.7c-1 .4-1 1.6 0 1.9l4.7 1.5 1.8 5.6c.3.8 1.3 1 1.9.4l2.6-2.5 4.9 3.6c.7.5 1.7.1 1.9-.7L23 5.8c.2-1-.6-1.7-1.5-1.3Z"/><path d="m7.6 15.1 11-7.3-8.4 9.4"/>',
			'instagram' => '<rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.6" cy="6.4" r="0.6" fill="currentColor"/>',
			'whatsapp'  => '<path d="M3.5 20.5 4.8 16A8.5 8.5 0 1 1 8 19.2Z"/><path d="M9 8.5c0 3.6 2.9 6.5 6.5 6.5l1.2-1.4-2-1-.9.9a4.6 4.6 0 0 1-2.8-2.8l.9-.9-1-2Z"/>',
		);
		return '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $paths[ $key ] . '</svg>';
	}

	/**
	 * Price HTML as plain text, without the hidden screen-reader words.
	 *
	 * @param string $html Price HTML.
	 * @return string
	 */
	public static function plain_price( $html ) {
		$html = preg_replace( array( '#<span[^>]*screen-reader-text[^>]*>.*?</span>#s', '#<del[^>]*>.*?</del>#s' ), '', (string) $html );
		$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' );
		return trim( preg_replace( '/\s+/u', ' ', $text ) );
	}

	/**
	 * Prints the buttons on the product page.
	 */
	public static function render() {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		$channels = self::channels();
		if ( ! $channels ) {
			return;
		}
		self::enqueue();

		$price = self::plain_price( $product->get_price_html() );
		// A readable link: Persian slugs stay Persian instead of %d8%aa...
		$link = rawurldecode( (string) get_permalink( $product->get_id() ) );
		?>
		<div class="ist-order"
			data-message="<?php echo esc_attr( IST_Settings::order_message() ); ?>"
			data-product="<?php echo esc_attr( $product->get_name() ); ?>"
			data-price="<?php echo esc_attr( $price ); ?>"
			data-link="<?php echo esc_attr( $link ); ?>"
			data-variable="<?php echo $product->is_type( 'variable' ) ? '1' : '0'; ?>">
			<?php foreach ( $channels as $channel ) : ?>
				<a class="ist-order-button ist-<?php echo esc_attr( $channel['key'] ); ?>"
					href="<?php echo esc_url( $channel['url'] ); ?>"
					data-channel="<?php echo esc_attr( $channel['key'] ); ?>"
					target="_blank" rel="noopener nofollow">
					<?php echo self::icon( $channel['key'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
					<span><?php echo esc_html( $channel['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
			<p class="ist-toast" role="status" aria-live="polite" hidden></p>
		</div>
		<?php
	}
}
