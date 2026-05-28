<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class PriceBreaks extends SpatieData
{
	public function __construct(
		public ?int $priceBreakQuantity = null,
		public int|float|null $price = null,
	) {
	}
}
