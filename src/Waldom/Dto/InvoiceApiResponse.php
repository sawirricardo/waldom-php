<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceApiResponse extends SpatieData
{
	public function __construct(
		public ?array $invoices = null,
	) {
	}
}
