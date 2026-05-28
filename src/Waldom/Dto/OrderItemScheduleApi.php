<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class OrderItemScheduleApi extends SpatieData
{
	public function __construct(
		public ?int $scheduleQuantity = null,
		public ?string $requestedDate = null,
	) {
	}
}
