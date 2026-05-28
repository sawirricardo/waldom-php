<?php

namespace Sawirricardo\Waldom\Dto;

use Spatie\LaravelData\Data as SpatieData;

class UnauthorizedErrorRespnding extends SpatieData
{
	public function __construct(
		public ?string $type = null,
		public ?string $title = null,
		public ?int $status = null,
		public ?string $traceId = null,
	) {
	}
}
