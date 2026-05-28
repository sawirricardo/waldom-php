<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data as SpatieData;

class OrderApiResponse extends SpatieData
{
	public function __construct(
		public ?string $orderId = null,
		public ?string $orderStatus = null,
		public ?string $orderStatusCode = null,
		public ?string $paymentMethod = null,
		public ?string $shippingMethod = null,
		public ?string $accountNumber = null,
		public ?AddressApi $shippingAddress = null,
		public ?AddressApi $billingAddress = null,
		public ?array $orderItems = null,
		public int|float|null $orderTotal = null,
		public ?string $endCustomerNumber = null,
		public ?string $endCustomerOrderNumber = null,
		#[MapName('endCustomerPONumber')]
		public ?string $endCustomerPonumber = null,
		public ?string $endCustomerCurrency = null,
		#[MapName('createDateUTC')]
		public ?string $createDateUtc = null,
		public ?array $errors = null,
		public ?bool $success = null,
	) {
	}
}
