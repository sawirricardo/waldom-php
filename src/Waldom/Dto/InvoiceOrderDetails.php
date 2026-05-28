<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceOrderDetails extends SpatieData
{
	public function __construct(
		public ?string $orderDate = null,
		public ?string $partnerOrderNumber = null,
		public ?string $customerAccountNumber = null,
		public ?array $lineItems = null,
	) {
	}
}
