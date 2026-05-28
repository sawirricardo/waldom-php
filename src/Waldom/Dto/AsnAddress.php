<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data as SpatieData;

class AsnAddress extends SpatieData
{
	public function __construct(
		public ?string $company = null,
		public ?string $address1 = null,
		public ?string $address2 = null,
		public ?string $city = null,
		public ?string $state = null,
		public ?string $zip = null,
		#[MapName('countryTwoletterISOCode')]
		public ?string $countryTwoletterIsocode = null,
		public ?string $identificationCode = null,
		public ?string $name = null,
		public ?string $email = null,
		public ?string $phoneNumber = null,
	) {
	}
}
