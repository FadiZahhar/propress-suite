<?php

use PHPUnit\Framework\TestCase;

final class ThemeJsonTest extends TestCase {
	public function theme_json_provider() {
		$root  = dirname( __DIR__, 2 );
		$files = glob( $root . '/themes/*/theme.json' );
		return array_map( static function ( $file ) { return array( $file ); }, $files ?: array() );
	}

	/**
	 * @dataProvider theme_json_provider
	 */
	public function test_theme_json_is_version_three( $file ) {
		$data = json_decode( file_get_contents( $file ), true );
		$this->assertIsArray( $data, $file );
		$this->assertSame( 3, $data['version'], $file );
	}
}
