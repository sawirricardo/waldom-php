<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\OrderLineShipmentApi\DeleteApiVversionOrderLineShipmentApi;
use Sawirricardo\Waldom\Requests\OrderLineShipmentApi\GetApiVversionOrderLineShipmentApi;
use Sawirricardo\Waldom\Requests\OrderLineShipmentApi\UpdateApiVversionOrderLineShipmentApi;

class OrderLineShipmentApi extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number contains the item.
	 * @param int $lineNumber line number.
	 * @param string $shipmentGuid shipment guid, set null for all line shipments
	 */
	public function getApiVversionOrderLineShipmentApi(
		string $version,
		string $apiKey,
		string $ponumber,
		int $lineNumber,
		?string $shipmentGuid = null,
	): Response
	{
		return $this->connector->send(new GetApiVversionOrderLineShipmentApi($version, $apiKey, $ponumber, $lineNumber, $shipmentGuid));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to upadte on.
	 * @param int $lineNumber line number.
	 */
	public function updateApiVversionOrderLineShipmentApi(
		string $version,
		string $apiKey,
		string $ponumber,
		int $lineNumber,
	): Response
	{
		return $this->connector->send(new UpdateApiVversionOrderLineShipmentApi($version, $apiKey, $ponumber, $lineNumber));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number contains the item.
	 * @param int $lineNumber line number.
	 * @param string $shipmentGuid shipment guid.
	 */
	public function deleteApiVversionOrderLineShipmentApi(
		string $version,
		string $apiKey,
		string $ponumber,
		int $lineNumber,
		string $shipmentGuid,
	): Response
	{
		return $this->connector->send(new DeleteApiVversionOrderLineShipmentApi($version, $apiKey, $ponumber, $lineNumber, $shipmentGuid));
	}
}
