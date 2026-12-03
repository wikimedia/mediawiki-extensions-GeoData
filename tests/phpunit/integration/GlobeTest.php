<?php

namespace GeoData\Test;

use GeoData\Globe;
use MediaWikiIntegrationTestCase;

/**
 * @covers \GeoData\Globe
 *
 * @group GeoData
 */
class GlobeTest extends MediaWikiIntegrationTestCase {

	public function testGlobalGlobesConfiguration() {
		$this->overrideConfigValue( 'Globes', [ 'fantasy' => [ 'lon' => [ -60 ] ] ] );
		$globe = new Globe( 'fantasy' );
		$this->assertTrue( $globe->isKnown );
		$this->assertSame( -60.0, $globe->minLongitude );
		$this->assertSame( 300.0, $globe->maxLongitude );
		$this->assertSame( 1, $globe->eastSign );
		$this->assertNull( $globe->radius );
	}

	public function testEarth() {
		$g = new Globe( Globe::EARTH );
		$this->assertSame( Globe::EARTH, $g->name );
		$this->assertTrue( $g->isKnown );
		$this->assertSame( -180.0, $g->minLongitude );
		$this->assertSame( 180.0, $g->maxLongitude );
		$this->assertSame( 1, $g->eastSign );
		$this->assertSame( Globe::EARTH_RADIUS, $g->radius );
		$this->assertTrue( $g->equalsTo( new Globe( Globe::EARTH ) ) );
		$this->assertTrue( $g->equalsTo( Globe::EARTH ) );
	}

	public function testMars() {
		$g = new Globe( Globe::MARS );
		$this->assertSame( Globe::MARS, $g->name );
		$this->assertTrue( $g->isKnown );
		$this->assertSame( 0.0, $g->minLongitude );
		$this->assertSame( 360.0, $g->maxLongitude );
		$this->assertSame( 1, $g->eastSign );
		$this->assertSame( 3389500.0, $g->radius );
	}

	public function testUnknown() {
		$g = new Globe( '(unknown globe)' );
		$this->assertSame( '(unknown globe)', $g->name );
		$this->assertFalse( $g->isKnown );
		$this->assertSame( -360.0, $g->minLongitude );
		$this->assertSame( 360.0, $g->maxLongitude );
		$this->assertSame( 1, $g->eastSign );
		$this->assertNull( $g->radius );
	}

	/**
	 * @dataProvider provideCoordinatesValidation
	 */
	public function testCoordinatesValidation( string $globeName, $lat, $lon, bool $expected ) {
		$globe = new Globe( $globeName );

		$this->assertSame( $expected, $globe->coordinatesAreValid( $lat, $lon ) );
	}

	public static function provideCoordinatesValidation() {
		return [
			[ Globe::EARTH, 'not a number', 0, false ],
			[ Globe::EARTH, 0, 0, true ],
			[ Globe::EARTH, 90, 180, true ],
			[ Globe::EARTH, 90.001, 0, false ],
			[ Globe::EARTH, 0, -181, false ],
			[ Globe::MOON, 0, 0, true ],
			[ Globe::MOON, 89, -179, true ],
			[ Globe::MOON, 0, 181, false ],
			[ '(unknown globe)', 0, 0, true ],
			[ '(unknown globe)', -89, -359, true ],
			[ '(unknown globe)', 89, 359, true ],
			[ '(unknown globe)', -91, 0, false ],
			[ '(unknown globe)', 0, 361, false ],
		];
	}
}
