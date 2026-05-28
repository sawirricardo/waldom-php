<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\InventoryAndPricingPushApitrigger\GetApiVversionInventoryAndPricingPushApitrigger;

class InventoryAndPricingPushApitrigger extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $pn Part number.
	 * @param string $prc Manufacturer PRC.
	 */
	public function getApiVversionInventoryAndPricingPushApitrigger(
		string $version,
		string $apiKey,
		string $pn,
		string $prc,
	): Response
	{
		return $this->connector->send(new GetApiVversionInventoryAndPricingPushApitrigger($version, $apiKey, $pn, $prc));
	}
}
