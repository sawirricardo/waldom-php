<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductSearchRequest extends SpatieData
{
	public function __construct(
		public ?string $inStockOnly = null,
		public ?string $exactMatch = null,
		public ?string $resultsCount = null,
		public ?array $terms = null,
	) {
	}
}
