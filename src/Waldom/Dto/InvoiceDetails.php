<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceDetails extends SpatieData
{
	public function __construct(
		public ?string $invoiceNumber = null,
		public ?string $invoiceDate = null,
		public ?string $purchaseOrderNumber = null,
		public ?string $termsOfPaymentMethod = null,
		public ?string $invoicePdfLink = null,
		public ?string $currency = null,
		public int|float|null $totalTaxableAmount = null,
		public int|float|null $totalTaxCharge = null,
		public int|float|null $totalTariffCharge = null,
		public int|float|null $freightCharge = null,
		public int|float|null $additionalCharges = null,
		public int|float|null $totalInvoiceAmount = null,
	) {
	}
}
