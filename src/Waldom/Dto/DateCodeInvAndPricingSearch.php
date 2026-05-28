<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class DateCodeInvAndPricingSearch extends SpatieData
{
	public function __construct(
		public ?int $quantity = null,
		public ?int $reservedQuantity = null,
		public ?string $dateCode = null,
		public ?string $countryOfOrigin = null,
		public ?bool $greenStock = null,
	) {
	}
}
