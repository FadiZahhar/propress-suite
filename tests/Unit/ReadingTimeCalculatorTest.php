<?php

use PHPUnit\Framework\TestCase;
use ProSolutions\ProPress\Blocks\Support\ReadingTimeCalculator;

final class ReadingTimeCalculatorTest extends TestCase {
	public function test_empty_content_has_minimum_one_minute() {
		$calculator = new ReadingTimeCalculator();
		$this->assertSame( 1, $calculator->minutes( '' ) );
	}

	public function test_calculates_minutes_from_words() {
		$calculator = new ReadingTimeCalculator();
		$content    = implode( ' ', array_fill( 0, 401, 'word' ) );
		$this->assertSame( 3, $calculator->minutes( $content, 200 ) );
	}

	public function test_strips_markup_and_normalizes_whitespace() {
		$calculator = new ReadingTimeCalculator();
		$content    = '<p>One two</p><p>three&nbsp;four</p>';
		$this->assertSame( 1, $calculator->minutes( $content, 200 ) );
	}

	public function test_clamps_unreasonable_speed() {
		$calculator = new ReadingTimeCalculator();
		$content    = implode( ' ', array_fill( 0, 100, 'word' ) );
		$this->assertSame( 2, $calculator->minutes( $content, 1 ) );
	}
}
