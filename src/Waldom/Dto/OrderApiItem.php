<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class OrderApiItem extends SpatieData
{
	public function __construct(
		public ?string $orderItemGuid = null,
		public ?int $lineNumber = null,
		public ?string $partNumber = null,
		public ?string $manufacturer = null,
		public ?array $shipments = null,
		public ?int $totalQuantity = null,
		public int|float|null $price = null,
		public int|float|null $endCustomerCost = null,
	) {
	}
}
