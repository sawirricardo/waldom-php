<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductProdSearchInventory extends SpatieData
{
	public function __construct(
		public ?string $shipsFrom = null,
		public ?string $shipsFromTip = null,
		public ?int $quantity = null,
		public ?string $dueDate = null,
		public ?array $dateCodes = null,
	) {
	}
}
