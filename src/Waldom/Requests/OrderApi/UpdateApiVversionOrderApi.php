<?php

namespace Sawirricardo\Waldom\Requests\OrderApi;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class UpdateApiVversionOrderApi extends Request
{
	protected Method $method = Method::PUT;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/OrderAPI/{$this->ponumber}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to upadte on.
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $ponumber,
	) {
	}
}
