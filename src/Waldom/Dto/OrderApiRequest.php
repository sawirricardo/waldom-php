<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data as SpatieData;

class OrderApiRequest extends SpatieData
{
	public function __construct(
		public ?string $buyerEmail = null,
		public ?string $purchaseOrderNumber = null,
		public ?bool $onHold = null,
		public ?string $shippingMethod = null,
		public ?string $shippingAccountNo = null,
		public ?string $otherShippingCarrier = null,
		#[MapName('invoiceCCEmail')]
		public ?string $invoiceCcemail = null,
		#[MapName('invoiceCCEmail2')]
		public ?string $invoiceCcemail2 = null,
		public ?bool $notifyWhenShipped = null,
		public ?bool $adMuse = null,
		public ?int $orderSplitOption = null,
		public ?AddressApi $shippingAddress = null,
		public ?string $paymentMethod = null,
		public ?string $orderComments = null,
		public ?string $shippingComments = null,
		public ?string $endCustomerNumber = null,
		public ?string $endCustomerOrderNumber = null,
		#[MapName('endCustomerPONumber')]
		public ?string $endCustomerPonumber = null,
		public ?string $endCustomerCurrency = null,
		public ?array $orderItem = null,
	) {
	}
}
