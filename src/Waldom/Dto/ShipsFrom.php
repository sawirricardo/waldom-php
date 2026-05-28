<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ShipsFrom extends SpatieData
{
	public function __construct(
		public ?string $name = null,
		public ?string $address1 = null,
		public ?string $address2 = null,
		public ?string $city = null,
		public ?string $state = null,
		public ?string $zip = null,
		public ?string $country = null,
		public ?string $phoneNumber = null,
		public ?string $vatNumber = null,
	) {
	}
}
