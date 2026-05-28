<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class Weight extends SpatieData
{
	public function __construct(
		public ?string $grossWeight = null,
		public ?string $weightUom = null,
	) {
	}
}
