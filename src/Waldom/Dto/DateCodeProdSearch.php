<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class DateCodeProdSearch extends SpatieData
{
	public function __construct(
		public ?int $quantity = null,
		public ?string $date = null,
		public ?string $countryOfOrigin = null,
		public ?string $warehouse = null,
	) {
	}
}
