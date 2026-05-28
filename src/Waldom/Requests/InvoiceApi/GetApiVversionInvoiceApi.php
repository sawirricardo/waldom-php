<?php

namespace Sawirricardo\Waldom\Requests\InvoiceApi;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetApiVversionInvoiceApi extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/InvoiceAPI/{$this->ponumber}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $ponumber Purchase order number to search for.
	 * @param null|string $packingListNumber Packing List Number (Optional).
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $ponumber,
		protected ?string $packingListNumber = null,
	) {
	}


	public function defaultQuery(): array
	{
		return array_filter(['PackingListNumber' => $this->packingListNumber]);
	}
}
