<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UpdateOrderItemApi extends SpatieData
{
	public function __construct(
		public ?int $lineNumber = null,
		public ?array $shipments = null,
	) {
	}
}
