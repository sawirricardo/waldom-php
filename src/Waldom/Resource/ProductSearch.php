<?php

namespace Sawirricardo\Waldom\Resource;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Sawirricardo\Waldom\Requests\ProductSearch\CreateApiVversionProductSearch;
use Sawirricardo\Waldom\Requests\ProductSearch\GetApiVversionProductSearch;

class ProductSearch extends BaseResource
{
	/**
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $term Part number to search for.
	 * @param string $inStockOnly Filter part numbers with in stock quantity, 0 or 1
	 * @param string $exactMatch Filter part number exact match, 0 or 1
	 * @param string $resultsCount Result Count, 1 or more.
	 * @param string $version
	 */
	public function getApiVversionProductSearch(
		string $apiKey,
		string $term,
		string $inStockOnly,
		string $exactMatch,
		string $resultsCount,
		string $version,
	): Response
	{
		return $this->connector->send(new GetApiVversionProductSearch($apiKey, $term, $inStockOnly, $exactMatch, $resultsCount, $version));
	}


	/**
	 * @param string $apiKey Access key provided by waldom.
	 * @param string $version
	 */
	public function createApiVversionProductSearch(string $apiKey, string $version): Response
	{
		return $this->connector->send(new CreateApiVversionProductSearch($apiKey, $version));
	}
}
