<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UpdateOrderItemShipmentsApi extends SpatieData
{
	public function __construct(
		public ?int $quantity = null,
		public ?string $requestedDate = null,
		public ?string $shipmentGuid = null,
	) {
	}
}
