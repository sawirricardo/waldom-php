<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class ApiResult extends SpatieData
{
	public function __construct(
		public ?int $statusCode = null,
		public ?array $errors = null,
		public ?bool $success = null,
		public ?string $traceId = null,
	) {
	}
}
