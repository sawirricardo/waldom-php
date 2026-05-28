<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class Addresses extends SpatieData
{
	public function __construct(
		public ?AsnAddress $shipTo = null,
		public ?AsnAddress $shipFrom = null,
	) {
	}
}
