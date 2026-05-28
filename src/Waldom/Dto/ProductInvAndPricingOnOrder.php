<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductInvAndPricingOnOrder extends SpatieData
{
	public function __construct(
		public ?string $shipsFromRegion = null,
		public ?string $shipsFromWarehouse = null,
		public ?int $quantity = null,
		public ?string $availableDate = null,
	) {
	}
}
