<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\UpsoutboundOrder\CreateApiVversionUpsoutboundOrder;

class UpsoutboundOrder extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function createApiVversionUpsoutboundOrder(string $version, string $apiKey): Response
	{
		return $this->connector->send(new CreateApiVversionUpsoutboundOrder($version, $apiKey));
	}
}
