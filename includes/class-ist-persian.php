<?php
/**
 * Persian display on the shop: digits and Jalali dates.
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Changes only what visitors see; nothing saved in the database changes.
 */
class IST_Persian {

	/**
	 * Hooks the filters.
	 */
	public static function init() {
		if ( IST_Settings::get( 'persian_digits' ) ) {
			add_filter( 'wc_price', array( __CLASS__, 'digits_in_html' ), 100 );
		}
		if ( IST_Settings::get( 'jalali' ) ) {
			add_filter( 'wp_date', array( __CLASS__, 'jalali_date' ), 10, 4 );
		}
	}

	/**
	 * Whether we are building a page for a visitor (not admin, REST or a feed).
	 *
	 * @return bool
	 */
	public static function is_visitor_page() {
		if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) || wp_doing_cron() ) {
			return false;
		}
		if ( did_action( 'parse_query' ) && is_feed() ) {
			return false;
		}
		return true;
	}

	/**
	 * Changes 0-9 to Persian digits.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	public static function to_persian_digits( $text ) {
		return strtr( (string) $text, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
	}

	/**
	 * Persian digits when the option is on and a visitor is looking.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	public static function maybe_digits( $text ) {
		if ( IST_Settings::get( 'persian_digits' ) && self::is_visitor_page() ) {
			return self::to_persian_digits( $text );
		}
		return (string) $text;
	}

	/**
	 * Changes digits in the text of HTML, never inside tags, attributes or entities like &#x62A;.
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	public static function digits_in_html( $html ) {
		if ( ! self::is_visitor_page() ) {
			return $html;
		}
		$parts = preg_split( '/(<[^>]*>|&#?[A-Za-z0-9]+;)/', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		foreach ( $parts as $i => $part ) {
			if ( '' !== $part && '<' !== $part[0] && '&' !== $part[0] ) {
				$parts[ $i ] = self::to_persian_digits( $part );
			}
		}
		return implode( '', $parts );
	}

	/**
	 * Filter for wp_date(): Jalali on visitor pages for human-readable formats.
	 *
	 * @param string       $date      Formatted date.
	 * @param string       $format    Format.
	 * @param int          $timestamp Unix time.
	 * @param DateTimeZone $timezone  Time zone.
	 * @return string
	 */
	public static function jalali_date( $date, $format, $timestamp, $timezone ) {
		if ( ! self::is_visitor_page() || IST_Jalali::is_machine_format( $format ) ) {
			return $date;
		}
		$jalali = IST_Jalali::format( $format, $timestamp, $timezone );
		return IST_Settings::get( 'persian_digits' ) ? self::to_persian_digits( $jalali ) : $jalali;
	}
}
