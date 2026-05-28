<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ShippingDetails extends SpatieData
{
	public function __construct(
		public ?string $shippingMethod = null,
		public ?string $carrierTrackingNumber = null,
		public ?string $shipDate = null,
		public ?string $packingListNumber = null,
	) {
	}
}
