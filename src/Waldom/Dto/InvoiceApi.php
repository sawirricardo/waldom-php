<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceApi extends SpatieData
{
	public function __construct(
		public ?InvoiceDetails $invoiceDetails = null,
		public ?TaxDetails $taxDetails = null,
		public ?InvoiceAddresses $addresses = null,
		public ?InvoiceOrderDetails $orderDetails = null,
		public ?ShippingDetails $shippingDetails = null,
	) {
	}
}
