<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\OrderApi\CreateApiVversionOrderApi;
use Sawirricardo\Waldom\Requests\OrderApi\DeleteApiVversionOrderApi;
use Sawirricardo\Waldom\Requests\OrderApi\GetApiVversionOrderApi;
use Sawirricardo\Waldom\Requests\OrderApi\UpdateApiVversionOrderApi;

class OrderApi extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to search for.
	 */
	public function getApiVversionOrderApi(string $version, string $apiKey, string $ponumber): Response
	{
		return $this->connector->send(new GetApiVversionOrderApi($version, $apiKey, $ponumber));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to upadte on.
	 */
	public function updateApiVversionOrderApi(string $version, string $apiKey, string $ponumber): Response
	{
		return $this->connector->send(new UpdateApiVversionOrderApi($version, $apiKey, $ponumber));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to delete.
	 */
	public function deleteApiVversionOrderApi(string $version, string $apiKey, string $ponumber): Response
	{
		return $this->connector->send(new DeleteApiVversionOrderApi($version, $apiKey, $ponumber));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function createApiVversionOrderApi(string $version, string $apiKey): Response
	{
		return $this->connector->send(new CreateApiVversionOrderApi($version, $apiKey));
	}
}
