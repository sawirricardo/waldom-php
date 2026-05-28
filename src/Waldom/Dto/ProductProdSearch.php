<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ProductProdSearch extends SpatieData
{
	public function __construct(
		public ?string $id = null,
		public ?string $partNumber = null,
		public ?string $manufacturerName = null,
		public ?string $leadTime = null,
		public ?array $inventoryList = null,
		public ?string $minOrderQuantity = null,
		public ?string $standardPackQuantity = null,
		public int|float|null $stockQuantity = null,
		public ?string $hts = null,
		public ?string $uom = null,
		public ?string $rohs = null,
		public ?string $eccn = null,
		public ?string $dataSheetLink = null,
		public ?string $largeImage = null,
		public ?string $description = null,
		public ?array $priceList = null,
	) {
	}
}
