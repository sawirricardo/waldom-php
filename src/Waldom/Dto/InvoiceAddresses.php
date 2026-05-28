<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class InvoiceAddresses extends SpatieData
{
	public function __construct(
		public ?ShipsFrom $shipsFrom = null,
		public ?ShipTo $shipTo = null,
		public ?BillTo $billTo = null,
	) {
	}
}
