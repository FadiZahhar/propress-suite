<?php
/**
 * Pure reading-time calculator.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks\Support;

final class ReadingTimeCalculator {
	/**
	 * Calculate an estimated whole number of minutes.
	 *
	 * @param string $content          Post content or plain text.
	 * @param int    $words_per_minute Reading speed.
	 * @return int
	 */
	public function minutes( $content, $words_per_minute = 200 ) {
		$words_per_minute = max( 50, min( 1000, (int) $words_per_minute ) );
		$text             = html_entity_decode( strip_tags( (string) $content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text             = trim( preg_replace( '/\s+/u', ' ', $text ) );
		if ( '' === $text ) {
			return 1;
		}

		$tokens = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
		$count  = is_array( $tokens ) ? count( $tokens ) : 0;
		return max( 1, (int) ceil( $count / $words_per_minute ) );
	}
}
