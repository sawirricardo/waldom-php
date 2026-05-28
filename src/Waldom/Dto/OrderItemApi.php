<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class OrderItemApi extends SpatieData
{
	public function __construct(
		public ?int $productId = null,
		public ?int $lineNumber = null,
		public ?string $partNumber = null,
		public ?string $customerPartNumber = null,
		public ?string $manufacturerName = null,
		public int|float|null $price = null,
		public int|float|null $endCustomerCost = null,
		public ?string $dateCode = null,
		public ?string $customerComments = null,
		public ?array $orderItemSchedules = null,
	) {
	}
}
