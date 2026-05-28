<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UpsOrderDetails extends SpatieData
{
	public function __construct(
		public ?string $line = null,
		public ?string $partNumber = null,
		public ?int $quantityShipped = null,
		public ?int $quantityShipment = null,
	) {
	}
}
