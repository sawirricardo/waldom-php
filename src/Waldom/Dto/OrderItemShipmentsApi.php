<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class OrderItemShipmentsApi extends SpatieData
{
	public function __construct(
		public ?string $shipmentGuid = null,
		public ?string $quantity = null,
		public ?string $requestedDate = null,
		public ?string $promiseDate = null,
		public ?string $itemStatus = null,
		public ?string $itemStatusCode = null,
		public ?string $trackingNumber = null,
		public ?string $invoiceNumber = null,
		public ?string $invoicePdfLink = null,
	) {
	}
}
