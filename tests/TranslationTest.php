<?php
/**
 * Translation of release descriptions.
 *
 * @package Dashboard-Changelog
 */

namespace jazzsequence\DashboardChangelog\Widget;

use PHPUnit\Framework\TestCase;

class TranslationTest extends TestCase {
	protected function setUp() : void {
		$GLOBALS['dc_test_cache'] = [];
	}

	public function test_failing_translator_falls_back_to_original_text() {
		$failing = function () {
			throw new \ErrorException( 'Too many requests' );
		};

		$this->assertSame(
			'<p>Fixed a bug</p>',
			translate_description( '<p>Fixed a bug</p>', 'fr_FR', $failing )
		);
	}

	public function test_second_render_does_not_call_the_translator_again() {
		$calls = 0;
		$translator = function () use ( &$calls ) {
			$calls++;
			return '<p>Correction d’un bug</p>';
		};

		translate_description( '<p>Fixed a bug</p>', 'fr_FR', $translator );
		$second = translate_description( '<p>Fixed a bug</p>', 'fr_FR', $translator );

		$this->assertSame( '<p>Correction d’un bug</p>', $second );
		$this->assertSame( 1, $calls );
	}

	public function test_failure_is_not_retried_on_the_next_render() {
		$calls = 0;
		$failing = function () use ( &$calls ) {
			$calls++;
			throw new \ErrorException( 'Too many requests' );
		};

		translate_description( '<p>Fixed a bug</p>', 'fr_FR', $failing );
		$second = translate_description( '<p>Fixed a bug</p>', 'fr_FR', $failing );

		$this->assertSame( '<p>Fixed a bug</p>', $second );
		$this->assertSame( 1, $calls );
	}

	public function test_translator_receives_the_language_code_of_the_locale() {
		$target = null;
		$translator = function ( $text, $lang ) use ( &$target ) {
			$target = $lang;
			return $text;
		};

		translate_description( '<p>Fixed a bug</p>', 'fr_FR', $translator );

		$this->assertSame( 'fr', $target );
	}

	public function test_english_site_is_not_translated() {
		$calls = 0;
		$translator = function ( $text ) use ( &$calls ) {
			$calls++;
			return 'translated';
		};

		$this->assertSame( '<p>Fixed a bug</p>', translate_description( '<p>Fixed a bug</p>', 'en_US', $translator ) );
		$this->assertSame( 0, $calls );
	}
}
