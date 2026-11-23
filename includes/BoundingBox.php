<?php

namespace GeoData;

/**
 * Class that represents a bounding box
 */
class BoundingBox {

	private function __construct(
		private readonly Coord $topLeft,
		private readonly Coord $bottomRight,
	) {
	}

	/**
	 * @param float $lat1
	 * @param float $lon1
	 * @param float $lat2
	 * @param float $lon2
	 * @param Globe|string $globe
	 */
	public static function newFromNumbers( $lat1, $lon1, $lat2, $lon2, $globe ): self {
		return new self( new Coord( $lat1, $lon1, $globe ), new Coord( $lat2, $lon2, $globe ) );
	}

	/**
	 * Constructs a bounding box from 2 corner coordinates
	 */
	public static function newFromPoints( Coord $topLeft, Coord $bottomRight ): self {
		return new self( $topLeft, $bottomRight );
	}

	/**
	 * Returns a bounding rectangle around this coordinate
	 */
	public static function newFromRadius( Coord $coord, int $radius ): self {
		if ( $radius <= 0 ) {
			return self::newFromPoints( $coord, $coord );
		}

		$globe = $coord->getGlobeObj();
		$r2lat = rad2deg( $radius / $globe->getRadius() );
		// @todo: doesn't work around poles, should we care?
		if ( abs( $coord->lat ) < 89.9 ) {
			$r2lon = rad2deg( $radius / cos( deg2rad( $coord->lat ) ) / $globe->getRadius() );
		} else {
			$r2lon = 0.1;
		}
		$lat1 = $coord->lat - $r2lat;
		$lon1 = $coord->lon - $r2lon;
		$lat2 = $coord->lat + $r2lat;
		$lon2 = $coord->lon + $r2lon;
		Math::wrapAround( $lat1, $lat2, -90, 90 );
		Math::wrapAround( $lon1, $lon2, $globe->getMinLongitude(), $globe->getMaxLongitude() );
		return self::newFromNumbers( $lat1, $lon1, $lat2, $lon2, $globe );
	}

	/**
	 * @return Coord Top left corner of this bounding box
	 */
	public function topLeft(): Coord {
		return $this->topLeft;
	}

	/**
	 * @return Coord Bottom right corner of this bounding box
	 */
	public function bottomRight(): Coord {
		return $this->bottomRight;
	}

	/**
	 * Computes a (very approximate) area of this bounding box
	 */
	public function area(): float {
		$midLat = ( $this->bottomRight->lat + $this->topLeft->lat ) / 2;
		$radius = $this->topLeft->getGlobeObj()->getRadius();
		$vert = Math::distance( $this->topLeft->lat, 0, $this->bottomRight->lat, 0, $radius );
		$horz = Math::distance( $midLat, $this->topLeft->lon, $midLat, $this->bottomRight->lon, $radius );

		return $horz * $vert;
	}

	/**
	 * Returns center of this bounding box
	 */
	public function center(): Coord {
		$lon = ( $this->bottomRight->lon + $this->topLeft->lon ) / 2.0;
		if ( $this->topLeft->lon > $this->bottomRight->lon ) {
			// Wrap around
			$lon += ( $lon < 0 ) ? 180 : -180;
		}

		return new Coord( ( $this->topLeft->lat + $this->bottomRight->lat ) / 2.0, $lon, $this->topLeft->globe );
	}
}
