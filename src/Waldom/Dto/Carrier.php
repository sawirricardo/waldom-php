<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class Carrier extends SpatieData
{
	public function __construct(
		public ?string $carrierType = null,
		public ?string $carrierTrackingId = null,
		public ?string $carrierRouting = null,
	) {
	}
}
