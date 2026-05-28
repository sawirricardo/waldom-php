<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class TaxDetails extends SpatieData
{
	public function __construct(
		public ?string $taxType = null,
		public int|float|null $taxRate = null,
		public int|float|null $totalTaxAmount = null,
	) {
	}
}
