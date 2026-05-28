<?php

namespace Sawirricardo\Waldom\Requests\InventoryAndPricingPushApitrigger;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetApiVversionInventoryAndPricingPushApitrigger extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/InventoryAndPricingPushAPITrigger/{$this->pn}/{$this->prc}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $pn Part number.
	 * @param string $prc Manufacturer PRC.
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $pn,
		protected string $prc,
	) {
	}
}
