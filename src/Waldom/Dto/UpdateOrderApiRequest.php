<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UpdateOrderApiRequest extends SpatieData
{
	public function __construct(
		public ?bool $holdStatus = null,
		public ?AddressApi $shippingAddress = null,
		public ?array $orderItem = null,
	) {
	}
}
