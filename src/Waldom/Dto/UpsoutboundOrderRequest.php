<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data as SpatieData;

class UpsoutboundOrderRequest extends SpatieData
{
	public function __construct(
		public ?string $packingList = null,
		public ?string $trackingNumber = null,
		#[MapName('customerPONumber')]
		public ?string $customerPonumber = null,
		public ?string $orderType = null,
		public int|float|null $weight = null,
		public ?string $dimensions = null,
		public ?string $origin = null,
		public ?string $destination = null,
		public ?string $carrierService = null,
		public ?string $status = null,
		public ?string $statusTimestamp = null,
		public ?string $cancellationReason = null,
		public ?array $orderDetails = null,
	) {
	}
}
