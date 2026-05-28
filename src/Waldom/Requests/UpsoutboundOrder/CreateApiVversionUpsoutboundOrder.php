<?php

namespace Sawirricardo\Waldom\Requests\UpsoutboundOrder;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateApiVversionUpsoutboundOrder extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/UPSOutboundOrder";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
	) {
	}
}
