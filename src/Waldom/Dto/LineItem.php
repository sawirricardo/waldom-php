<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class LineItem extends SpatieData
{
	public function __construct(
		public ?int $shipmentLineNumber = null,
		public ?int $orderLineNumber = null,
		public ?string $buyerPartNumber = null,
		public ?string $supplierPartNumber = null,
		public ?string $manufacturerName = null,
		public ?string $countryOrigin = null,
		public ?string $uom = null,
		public ?int $shipmentQuantity = null,
		public ?int $customerOrderQty = null,
	) {
	}
}
