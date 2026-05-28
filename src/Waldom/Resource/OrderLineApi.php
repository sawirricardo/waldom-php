<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\OrderLineApi\DeleteApiVversionOrderLineApi;

class OrderLineApi extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number contains the item.
	 * @param int $lineNumber line number.
	 */
	public function deleteApiVversionOrderLineApi(
		string $version,
		string $apiKey,
		string $ponumber,
		int $lineNumber,
	): Response
	{
		return $this->connector->send(new DeleteApiVversionOrderLineApi($version, $apiKey, $ponumber, $lineNumber));
	}
}
