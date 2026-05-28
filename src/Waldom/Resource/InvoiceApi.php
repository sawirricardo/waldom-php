<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\InvoiceApi\GetApiVversionInvoiceApi;

class InvoiceApi extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to search for.
	 * @param string $packingListNumber Packing List Number (Optional).
	 */
	public function getApiVversionInvoiceApi(
		string $version,
		string $apiKey,
		string $ponumber,
		?string $packingListNumber = null,
	): Response
	{
		return $this->connector->send(new GetApiVversionInvoiceApi($version, $apiKey, $ponumber, $packingListNumber));
	}
}
