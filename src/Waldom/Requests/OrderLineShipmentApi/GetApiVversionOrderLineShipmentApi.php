<?php

namespace Sawirricardo\Waldom\Requests\OrderLineShipmentApi;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetApiVversionOrderLineShipmentApi extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/OrderLineShipmentApi/{$this->ponumber}/{$this->lineNumber}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number contains the item.
	 * @param int $lineNumber line number.
	 * @param null|string $shipmentGuid shipment guid, set null for all line shipments
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $ponumber,
		protected int $lineNumber,
		protected ?string $shipmentGuid = null,
	) {
	}


	public function defaultQuery(): array
	{
		return array_filter(['ShipmentGuid' => $this->shipmentGuid]);
	}
}
