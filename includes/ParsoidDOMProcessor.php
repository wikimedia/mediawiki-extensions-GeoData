<?php
declare( strict_types=1 );

namespace GeoData;

use MediaWiki\Config\Config;
use MediaWiki\Parser\ParserOutput;
use Wikimedia\Parsoid\DOM\DocumentFragment;
use Wikimedia\Parsoid\DOM\Element;
use Wikimedia\Parsoid\Ext\DOMProcessor;
use Wikimedia\Parsoid\Ext\ParsoidExtensionAPI;

class ParsoidDOMProcessor extends DOMProcessor {
	public function __construct(
		private readonly Config $config,
	) {
	}

	/** @inheritDoc */
	public function wtPostprocess(
		ParsoidExtensionAPI $extApi, Element|DocumentFragment $root, array $options
	): void {
		$po = $extApi->getMetadata();
		if ( !( $po instanceof ParserOutput ) ) {
			// CMC doesn't expose a getExtensionData
			return;
		}
		$geoData = new CoordinatesOutput();
		$primaryCoords = $po->getExtensionData(
			CoordinatesOutput::GEO_DATA_COORDS_OUTPUT_PRIMARY
		) ?? [];
		foreach ( $primaryCoords as $hash => $unused ) {
			$coord = $po->getExtensionData(
				CoordinatesOutput::GEO_DATA_COORDS_OUTPUT . "-$hash"
			);
			if ( $coord === null ) {
				continue;
			}
			$coord = Coord::newFromJson( $coord );
			if ( $geoData->hasPrimary() ) {
				$extApi->addTrackingCategory( 'geodata-broken-tags-category' );
			} else {
				$geoData->addPrimary( $coord );
			}
		}
		$maxCoordinatesPerPage = $this->config->get( 'MaxCoordinatesPerPage' );
		$secondaryCoords = $po->getExtensionData(
			CoordinatesOutput::GEO_DATA_COORDS_OUTPUT_SECONDARY
		) ?? [];
		foreach ( $secondaryCoords as $hash => $unused ) {
			if (
				$maxCoordinatesPerPage >= 0 &&
				$geoData->getCount() >= $maxCoordinatesPerPage
			) {
				$extApi->addTrackingCategory( 'geodata-broken-tags-category' );
				$geoData->limitExceeded = true;
				continue;
			}
			$coord = $po->getExtensionData(
				CoordinatesOutput::GEO_DATA_COORDS_OUTPUT . "-$hash"
			);
			if ( $coord === null ) {
				continue;
			}
			$coord = Coord::newFromJson( $coord );
			$geoData->addSecondary( $coord );
		}
		if ( $geoData->getCount() > 0 ) {
			$geoData->setToParserOutput( $po );
		}
	}
}
