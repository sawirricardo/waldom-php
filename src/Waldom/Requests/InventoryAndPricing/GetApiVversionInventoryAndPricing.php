<?php

namespace Sawirricardo\Waldom\Requests\InventoryAndPricing;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetApiVversionInventoryAndPricing extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v{$this->version}/{$this->apiKey}/InventoryAndPricing/{$this->term}/{$this->inStockOnly}/{$this->exactMatch}/{$this->resultsCount}";
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $term Part number to search for.
	 * @param string $inStockOnly Filter part numbers with in stock quantity, (0 or 1)
	 * @param string $exactMatch Filter part number exact match, (0 or 1)
	 * @param string $resultsCount Result Count, 1 or more.
	 */
	public function __construct(
		protected string $version,
		protected string $apiKey,
		protected string $term,
		protected string $inStockOnly,
		protected string $exactMatch,
		protected string $resultsCount,
	) {
	}
}
