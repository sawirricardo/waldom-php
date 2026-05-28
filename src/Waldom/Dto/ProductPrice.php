<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductPrice extends SpatieData
{
	public function __construct(
		public ?string $priceBreak = null,
		public int|float|null $price = null,
	) {
	}
}
