<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductInvAndPricingSearch extends SpatieData
{
	public function __construct(
		public ?string $id = null,
		public ?string $partNumber = null,
		public ?string $manufacturerName = null,
		public ?string $customerPartNumber = null,
		public ?string $customerManufacturer = null,
		public ?string $leadTime = null,
		public ?array $availableInventory = null,
		public ?array $onOrderInventory = null,
		public ?string $minOrderQuantity = null,
		public ?string $standardPackQuantity = null,
		public ?int $totalStockQuantity = null,
		public ?string $description = null,
		public ?string $uom = null,
		public ?string $htsCode = null,
		public ?string $rohs = null,
		public ?string $exportControlClassificationNumber = null,
		public ?string $dataSheetLink = null,
		public ?string $imageLink = null,
		public ?ProductPriceInvPricing $pricing = null,
		public ?string $status = null,
	) {
	}
}
