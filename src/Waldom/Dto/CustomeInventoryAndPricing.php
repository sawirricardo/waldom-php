<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class CustomeInventoryAndPricing extends SpatieData
{
	public function __construct(
		public ?string $tradeItemId = null,
		public int|float|null $quantity = null,
	) {
	}
}
