<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\Inventory\CreateApiVversionInventory;

class Inventory extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function createApiVversionInventory(string $version, string $apiKey): Response
	{
		return $this->connector->send(new CreateApiVversionInventory($version, $apiKey));
	}
}
