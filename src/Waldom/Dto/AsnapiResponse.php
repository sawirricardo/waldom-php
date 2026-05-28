<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class AsnapiResponse extends SpatieData
{
	public function __construct(
		public ?array $orders = null,
		public ?Addresses $addresses = null,
	) {
	}
}
