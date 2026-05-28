<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceLineItem extends SpatieData
{
	public function __construct(
		public ?int $lineNumber = null,
		public ?string $partNumber = null,
		public ?int $quantityOrdered = null,
		public ?int $quantityInvoiced = null,
		public int|float|null $unitPrice = null,
		public int|float|null $totalAmount = null,
		public int|float|null $tariffCharge = null,
		public ?string $comments = null,
	) {
	}
}
