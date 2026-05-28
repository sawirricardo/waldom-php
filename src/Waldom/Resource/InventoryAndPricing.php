<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\InventoryAndPricing\CreateApiVversionInventoryAndPricing;
use Sawirricardo\Waldom\Requests\InventoryAndPricing\GetApiVversionInventoryAndPricing;

class InventoryAndPricing extends BaseResource
{
	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $term Part number to search for.
	 * @param string $inStockOnly Filter part numbers with in stock quantity, (0 or 1)
	 * @param string $exactMatch Filter part number exact match, (0 or 1)
	 * @param string $resultsCount Result Count, 1 or more.
	 */
	public function getApiVversionInventoryAndPricing(
		string $version,
		string $apiKey,
		string $term,
		string $inStockOnly,
		string $exactMatch,
		string $resultsCount,
	): Response
	{
		return $this->connector->send(new GetApiVversionInventoryAndPricing($version, $apiKey, $term, $inStockOnly, $exactMatch, $resultsCount));
	}


	/**
	 * @param string $version API version (1)
	 * @param string $apiKey Access key provided by waldom.
	 */
	public function createApiVversionInventoryAndPricing(string $version, string $apiKey): Response
	{
		return $this->connector->send(new CreateApiVversionInventoryAndPricing($version, $apiKey));
	}
}
