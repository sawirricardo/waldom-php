<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvAndPricingApiResult extends SpatieData
{
	public function __construct(
		public ?array $products = null,
		public ?array $errors = null,
		public ?int $totalCount = null,
	) {
	}
}
