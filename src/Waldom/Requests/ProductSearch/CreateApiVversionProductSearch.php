<?php

namespace Sawirricardo\Waldom\Requests\ProductSearch;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateApiVversionProductSearch extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/ProductSearch";
	}


	/**
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $version
	 */
	public function __construct(
		protected string $apiKey,
		protected string $version,
	) {
	}
}
