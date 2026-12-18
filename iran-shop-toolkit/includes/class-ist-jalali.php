<?php
/**
 * Jalali (Shamsi) calendar: conversion and date formatting.
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Converts Gregorian dates and formats them like PHP's date(), in the Jalali calendar.
 */
class IST_Jalali {

	/**
	 * Gregorian to Jalali.
	 *
	 * @param int $gy Year.
	 * @param int $gm Month 1-12.
	 * @param int $gd Day.
	 * @return int[] Year, month, day.
	 */
	public static function from_gregorian( $gy, $gm, $gd ) {
		$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
		$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
		$days  = 355666 + ( 365 * $gy ) + intdiv( $gy2 + 3, 4 ) - intdiv( $gy2 + 99, 100 ) + intdiv( $gy2 + 399, 400 ) + $gd + $g_d_m[ $gm - 1 ];
		$jy    = -1595 + ( 33 * intdiv( $days, 12053 ) );
		$days %= 12053;
		$jy   += 4 * intdiv( $days, 1461 );
		$days %= 1461;
		if ( $days > 365 ) {
			$jy  += intdiv( $days - 1, 365 );
			$days = ( $days - 1 ) % 365;
		}
		if ( $days < 186 ) {
			$jm = 1 + intdiv( $days, 31 );
			$jd = 1 + ( $days % 31 );
		} else {
			$jm = 7 + intdiv( $days - 186, 30 );
			$jd = 1 + ( ( $days - 186 ) % 30 );
		}
		return array( $jy, $jm, $jd );
	}

	/**
	 * Whether a Jalali year has 366 days.
	 *
	 * @param int $jy Jalali year.
	 * @return bool
	 */
	public static function is_leap( $jy ) {
		return 1 === ( ( ( $jy + 12 ) % 33 ) % 4 );
	}

	/**
	 * Month names.
	 *
	 * @return string[]
	 */
	public static function months() {
		return array( 1 => 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	}

	/**
	 * Weekday names, 0 = Sunday as in date('w').
	 *
	 * @return string[]
	 */
	public static function weekdays() {
		return array( 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه' );
	}

	/**
	 * Formats a moment like date(), with Jalali year, month and day.
	 *
	 * @param string            $format    PHP date format.
	 * @param int               $timestamp Unix time.
	 * @param DateTimeZone|null $timezone  Time zone; the site's when empty.
	 * @return string
	 */
	public static function format( $format, $timestamp, $timezone = null ) {
		if ( ! $timezone instanceof DateTimeZone ) {
			$timezone = wp_timezone();
		}
		$moment = new DateTimeImmutable( '@' . (int) $timestamp );
		$moment = $moment->setTimezone( $timezone );

		list( $jy, $jm, $jd ) = self::from_gregorian( (int) $moment->format( 'Y' ), (int) $moment->format( 'n' ), (int) $moment->format( 'j' ) );
		$months               = self::months();
		$weekdays             = self::weekdays();
		$weekday              = (int) $moment->format( 'w' );

		if ( $jm <= 6 ) {
			$month_days = 31;
		} elseif ( $jm <= 11 ) {
			$month_days = 30;
		} else {
			$month_days = self::is_leap( $jy ) ? 30 : 29;
		}
		$day_of_year = ( $jm <= 7 ) ? ( ( $jm - 1 ) * 31 + $jd - 1 ) : ( 186 + ( $jm - 7 ) * 30 + $jd - 1 );

		$out    = '';
		$length = strlen( $format );
		for ( $i = 0; $i < $length; $i++ ) {
			$char = $format[ $i ];
			if ( '\\' === $char ) {
				++$i;
				$out .= ( $i < $length ) ? $format[ $i ] : '';
				continue;
			}
			switch ( $char ) {
				case 'd':
					$out .= str_pad( (string) $jd, 2, '0', STR_PAD_LEFT );
					break;
				case 'j':
					$out .= $jd;
					break;
				case 'D':
				case 'l':
					$out .= $weekdays[ $weekday ];
					break;
				case 'N':
					$out .= ( ( $weekday + 1 ) % 7 ) + 1; // Saturday = 1.
					break;
				case 'w':
					$out .= ( $weekday + 1 ) % 7; // Saturday = 0.
					break;
				case 'z':
					$out .= $day_of_year;
					break;
				case 'S':
					$out .= 'ام';
					break;
				case 'F':
				case 'M':
					$out .= $months[ $jm ];
					break;
				case 'm':
					$out .= str_pad( (string) $jm, 2, '0', STR_PAD_LEFT );
					break;
				case 'n':
					$out .= $jm;
					break;
				case 't':
					$out .= $month_days;
					break;
				case 'L':
					$out .= self::is_leap( $jy ) ? '1' : '0';
					break;
				case 'Y':
				case 'o':
				case 'X':
				case 'x':
					$out .= $jy;
					break;
				case 'y':
					$out .= str_pad( (string) ( $jy % 100 ), 2, '0', STR_PAD_LEFT );
					break;
				case 'a':
				case 'A':
					$out .= ( (int) $moment->format( 'G' ) < 12 ) ? 'ق.ظ' : 'ب.ظ';
					break;
				default:
					// Times and time zones are the same in both calendars.
					$out .= $moment->format( $char );
			}
		}
		return $out;
	}

	/**
	 * Formats meant for machines (feeds, datetime attributes, form fields) stay Gregorian.
	 *
	 * @param string $format PHP date format.
	 * @return bool
	 */
	public static function is_machine_format( $format ) {
		$plain = preg_replace( '/\\\\./', '', (string) $format );
		if ( preg_match( '/[crUeTOPpZ]/', $plain ) ) {
			return true;
		}
		// Only numbers and separators, like Y-m-d or Y-m-d H:i:s.
		return (bool) preg_match( '/^[YmdHisGjnyv]([\-:.\sTuv]*[YmdHisGjnyv])*$/', $plain ) && false !== strpos( $plain, '-' );
	}
}
