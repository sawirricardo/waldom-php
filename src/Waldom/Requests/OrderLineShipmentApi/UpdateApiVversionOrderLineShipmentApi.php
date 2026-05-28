<?php

namespace Sawirricardo\Waldom\Requests\OrderLineShipmentApi;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class UpdateApiVversionOrderLineShipmentApi extends Request
{
	protected Method $method = Method::PUT;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/OrderLineShipmentApi/{$this->ponumber}/{$this->lineNumber}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to upadte on.
	 * @param int $lineNumber line number.
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $ponumber,
		protected int $lineNumber,
	) {
	}
}
