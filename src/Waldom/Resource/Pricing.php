<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\Pricing\CreateApiVversionPricing;

class Pricing extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function createApiVversionPricing(string $version, string $apiKey): Response
	{
		return $this->connector->send(new CreateApiVversionPricing($version, $apiKey));
	}
}
