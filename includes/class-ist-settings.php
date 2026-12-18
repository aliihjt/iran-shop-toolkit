<?php
/**
 * The settings screen and the saved options.
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores every option in one array: ist_settings.
 */
class IST_Settings {

	const OPTION = 'ist_settings';
	const PAGE   = 'iran-shop-toolkit';

	/**
	 * Hooks the settings screen.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ), 60 );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'size_guide'     => 1,
			'order_buttons'  => 1,
			'telegram'       => '',
			'instagram'      => '',
			'whatsapp'       => '',
			'order_message'  => '',
			'persian_digits' => 1,
			'jalali'         => 1,
		);
	}

	/**
	 * Reads one option.
	 *
	 * @param string $key Option key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$saved = get_option( self::OPTION, array() );
		$all   = wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * The message sent with an order, with the default when empty.
	 *
	 * @return string
	 */
	public static function order_message() {
		$message = (string) self::get( 'order_message' );
		if ( '' === trim( $message ) ) {
			/* translators: Do not translate {product}, {options}, {price} or {link}: they are replaced with the product details. */
			$message = __( "Hello, I'd like to order this product:\n{product}\n{options}\nPrice: {price}\n{link}", 'iran-shop-toolkit' );
		}
		return $message;
	}

	/**
	 * Adds the page under WooCommerce, or under Settings without WooCommerce.
	 */
	public static function add_page() {
		$parent = class_exists( 'WooCommerce' ) ? 'woocommerce' : 'options-general.php';
		add_submenu_page(
			$parent,
			__( 'Iran Shop Toolkit', 'iran-shop-toolkit' ),
			__( 'Iran Shop Toolkit', 'iran-shop-toolkit' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Registers the option with its clean-up function.
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Cleans what the form sends.
	 *
	 * @param mixed $input Raw form values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();

		foreach ( array( 'size_guide', 'order_buttons', 'persian_digits', 'jalali' ) as $key ) {
			$clean[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
		}

		// Usernames: letters, digits, dot and underscore; a pasted link or @ is removed.
		foreach ( array( 'telegram', 'instagram' ) as $key ) {
			$value         = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
			$value         = preg_replace( '#^https?://[^/]+/(m/)?#i', '', trim( $value ) );
			$value         = ltrim( $value, '@' );
			$clean[ $key ] = preg_replace( '/[^A-Za-z0-9._]/', '', $value );
		}

		// WhatsApp: international number, digits only. 0912... becomes 98912...
		$phone = isset( $input['whatsapp'] ) ? self::latin_digits( (string) $input['whatsapp'] ) : '';
		$phone = preg_replace( '/\D/', '', $phone );
		if ( 0 === strpos( $phone, '00' ) ) {
			$phone = substr( $phone, 2 );
		} elseif ( 0 === strpos( $phone, '09' ) ) {
			$phone = '98' . substr( $phone, 1 );
		}
		$clean['whatsapp'] = $phone;

		$clean['order_message'] = isset( $input['order_message'] ) ? sanitize_textarea_field( $input['order_message'] ) : '';

		return $clean;
	}

	/**
	 * Turns Persian and Arabic digits into 0-9.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	public static function latin_digits( $text ) {
		return strtr(
			$text,
			array(
				'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
				'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
			)
		);
	}

	/**
	 * Prints a checkbox row.
	 *
	 * @param string $key   Option key.
	 * @param string $label Label.
	 * @param string $help  Help text.
	 */
	private static function checkbox( $key, $label, $help = '' ) {
		$id = 'ist-' . $key;
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
		echo '<label for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( self::OPTION . '[' . $key . ']' ) . '" value="1" ' . checked( 1, (int) self::get( $key ), false ) . '> ';
		esc_html_e( 'On', 'iran-shop-toolkit' );
		echo '</label>';
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}

	/**
	 * Prints a text field row.
	 *
	 * @param string $key         Option key.
	 * @param string $label       Label.
	 * @param string $placeholder Placeholder.
	 * @param string $help        Help text.
	 */
	private static function text( $key, $label, $placeholder, $help = '' ) {
		$id = 'ist-' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		echo '<input type="text" class="regular-text" dir="ltr" id="' . esc_attr( $id ) . '" name="' . esc_attr( self::OPTION . '[' . $key . ']' ) . '" value="' . esc_attr( (string) self::get( $key ) ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}

	/**
	 * Prints the settings screen.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$charts_url = admin_url( 'edit.php?post_type=' . IST_Size_Guide::POST_TYPE );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Iran Shop Toolkit', 'iran-shop-toolkit' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( self::PAGE ); ?>

				<h2><?php esc_html_e( 'Size guide', 'iran-shop-toolkit' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php self::checkbox( 'size_guide', __( 'Size guide button', 'iran-shop-toolkit' ), __( 'Shows a "Size guide" button on product pages that have a size chart.', 'iran-shop-toolkit' ) ); ?>
					<tr><th scope="row"><?php esc_html_e( 'Size charts', 'iran-shop-toolkit' ); ?></th><td>
						<a class="button" href="<?php echo esc_url( $charts_url ); ?>"><?php esc_html_e( 'Manage size charts', 'iran-shop-toolkit' ); ?></a>
					</td></tr>
				</table>

				<h2><?php esc_html_e( 'Order by message', 'iran-shop-toolkit' ); ?></h2>
				<p><?php esc_html_e( 'Buttons on the product page that start a chat with your shop and send the product name, chosen size or color, price and link. Leave a channel empty to hide its button.', 'iran-shop-toolkit' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					self::checkbox( 'order_buttons', __( 'Order buttons', 'iran-shop-toolkit' ) );
					self::text( 'telegram', __( 'Telegram username', 'iran-shop-toolkit' ), 'myshop_support' );
					self::text( 'instagram', __( 'Instagram username', 'iran-shop-toolkit' ), 'myshop' );
					self::text( 'whatsapp', __( 'WhatsApp number', 'iran-shop-toolkit' ), '989121234567', __( 'With country code. 0912... is changed to 98912... for you.', 'iran-shop-toolkit' ) );
					?>
					<tr><th scope="row"><label for="ist-order_message"><?php esc_html_e( 'Message', 'iran-shop-toolkit' ); ?></label></th><td>
						<textarea id="ist-order_message" class="large-text" rows="6" name="<?php echo esc_attr( self::OPTION . '[order_message]' ); ?>" placeholder="<?php echo esc_attr( self::order_message() ); ?>"><?php echo esc_textarea( (string) self::get( 'order_message' ) ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Leave empty for the default. You can use {product}, {options}, {price} and {link}.', 'iran-shop-toolkit' ); ?></p>
					</td></tr>
				</table>

				<h2><?php esc_html_e( 'Persian display', 'iran-shop-toolkit' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					self::checkbox( 'persian_digits', __( 'Persian digits', 'iran-shop-toolkit' ), __( 'Shows prices and dates with Persian digits (۱۲۳) on the shop pages.', 'iran-shop-toolkit' ) );
					self::checkbox( 'jalali', __( 'Jalali (Shamsi) dates', 'iran-shop-toolkit' ), __( 'Shows dates on the site (posts, reviews, orders in My account) in the Jalali calendar. The admin area keeps Gregorian dates, so nothing you save changes.', 'iran-shop-toolkit' ) );
					?>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
