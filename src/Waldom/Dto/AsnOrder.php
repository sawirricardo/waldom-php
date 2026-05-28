<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class AsnOrder extends SpatieData
{
	public function __construct(
		public ?string $packingListNumber = null,
		public ?string $orderNumber = null,
		public ?string $partnerOrderNumber = null,
		public ?string $deliveryDate = null,
		public ?string $shipDate = null,
		public ?string $customerRequestedDate = null,
		public ?string $orderDate = null,
		public int|float|null $totalShipmentAmount = null,
		public ?string $packagingCode = null,
		public ?string $incotermsCode = null,
		public ?string $endCustomerOrderNumber = null,
		public ?string $currency = null,
		public ?string $customerAccountNumber = null,
		public ?int $ladingQuantity = null,
		public ?Weight $weight = null,
		public ?Carrier $carrier = null,
		public ?array $lineItems = null,
	) {
	}
}
