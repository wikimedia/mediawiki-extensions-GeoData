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
		$this->assertTrue( $globe->isKnown() );
		$this->assertSame( -60.0, $globe->getMinLongitude() );
		$this->assertSame( 300.0, $globe->getMaxLongitude() );
		$this->assertSame( 1, $globe->getEastSign() );
		$this->assertNull( $globe->getRadius() );
	}

	public function testEarth() {
		$g = new Globe( Globe::EARTH );
		$this->assertEquals( Globe::EARTH, $g->getName() );
		$this->assertTrue( $g->isKnown() );
		$this->assertSame( -180.0, $g->getMinLongitude() );
		$this->assertSame( 180.0, $g->getMaxLongitude() );
		$this->assertSame( 1, $g->getEastSign() );
		$this->assertSame( Globe::EARTH_RADIUS, $g->getRadius() );
		$this->assertTrue( $g->equalsTo( new Globe( Globe::EARTH ) ) );
		$this->assertTrue( $g->equalsTo( Globe::EARTH ) );
	}

	public function testMars() {
		$g = new Globe( Globe::MARS );
		$this->assertEquals( Globe::MARS, $g->getName() );
		$this->assertTrue( $g->isKnown() );
		$this->assertSame( 0.0, $g->getMinLongitude() );
		$this->assertSame( 360.0, $g->getMaxLongitude() );
		$this->assertSame( 1, $g->getEastSign() );
		$this->assertSame( 3389500.0, $g->getRadius() );
	}

	public function testUnknown() {
		$g = new Globe( '(unknown globe)' );
		$this->assertEquals( '(unknown globe)', $g->getName() );
		$this->assertFalse( $g->isKnown() );
		$this->assertSame( -360.0, $g->getMinLongitude() );
		$this->assertSame( 360.0, $g->getMaxLongitude() );
		$this->assertSame( 1, $g->getEastSign() );
		$this->assertNull( $g->getRadius() );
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
