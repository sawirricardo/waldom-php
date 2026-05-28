<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UpsoutboundOrderResponse extends SpatieData
{
	public function __construct(
		public ?bool $success = null,
		public ?string $message = null,
		public ?string $packingList = null,
		public ?string $dateTimeStatus = null,
		public ?string $status = null,
	) {
	}
}
