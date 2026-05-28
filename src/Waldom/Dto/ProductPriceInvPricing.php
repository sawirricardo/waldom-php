<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductPriceInvPricing extends SpatieData
{
	public function __construct(
		public ?string $currency = null,
		public ?array $priceBreaks = null,
	) {
	}
}
