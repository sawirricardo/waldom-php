<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ApiError extends SpatieData
{
	public function __construct(
		public ?string $errorField = null,
		public ?string $errorMessage = null,
		public ?string $errorDetails = null,
	) {
	}
}
