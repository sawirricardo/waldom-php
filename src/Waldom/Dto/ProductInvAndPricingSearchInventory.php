<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductInvAndPricingSearchInventory extends SpatieData
{
	public function __construct(
		public ?string $shipsFromRegion = null,
		public ?string $shipsFromWarehouse = null,
		public ?string $availableDate = null,
		public ?int $quantity = null,
		public ?array $dateCodes = null,
	) {
	}
}
