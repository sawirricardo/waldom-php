<?php

namespace Sawirricardo\Waldom;

use InvalidArgumentException;
use Saloon\Http\Connector;
use Sawirricardo\Waldom\Resource\AsnApi;
use Sawirricardo\Waldom\Resource\Inventory;
use Sawirricardo\Waldom\Resource\InventoryAndPricing;
use Sawirricardo\Waldom\Resource\InventoryAndPricingPushApitrigger;
use Sawirricardo\Waldom\Resource\InvoiceApi;
use Sawirricardo\Waldom\Resource\OrderApi;
use Sawirricardo\Waldom\Resource\OrderLineApi;
use Sawirricardo\Waldom\Resource\OrderLineShipmentApi;
use Sawirricardo\Waldom\Resource\Pricing;
use Sawirricardo\Waldom\Resource\ProductSearch;
use Sawirricardo\Waldom\Resource\UpsoutboundOrder;

/**
 * Waldom APIs
 *
 * With Waldom's APIs, you can get quick and reliable access to product data
 */
class Waldom extends Connector
{
	public const ENVIRONMENT_PRODUCTION = 'production';
	public const ENVIRONMENT_SANDBOX = 'sandbox';

	public const DOMAIN_WALDOM_APAC = 'waldomapac.com';
	public const DOMAIN_APAC = 'apac';
	public const DOMAIN_WALDOM = 'waldom.com';

	public const PRODUCTION_URL = 'https://api.waldomapac.com';
	public const SANDBOX_URL = 'https://sandbox.waldomapac.com';
	public const WALDOM_PRODUCTION_URL = 'https://api.waldom.com';
	public const WALDOM_SANDBOX_URL = 'https://sandbox.waldom.com';

	private ?string $baseUrl = null;

	private const ENVIRONMENT_ALIASES = [
		'prod' => self::ENVIRONMENT_PRODUCTION,
		self::ENVIRONMENT_PRODUCTION => self::ENVIRONMENT_PRODUCTION,
		self::ENVIRONMENT_SANDBOX => self::ENVIRONMENT_SANDBOX,
	];

	private const DOMAIN_ALIASES = [
		self::DOMAIN_APAC => self::DOMAIN_WALDOM_APAC,
		'waldomapac' => self::DOMAIN_WALDOM_APAC,
		self::DOMAIN_WALDOM_APAC => self::DOMAIN_WALDOM_APAC,
		'waldom' => self::DOMAIN_WALDOM,
		self::DOMAIN_WALDOM => self::DOMAIN_WALDOM,
	];

	private const BASE_URLS = [
		self::ENVIRONMENT_PRODUCTION => [
			self::DOMAIN_WALDOM_APAC => self::PRODUCTION_URL,
			self::DOMAIN_WALDOM => self::WALDOM_PRODUCTION_URL,
		],
		self::ENVIRONMENT_SANDBOX => [
			self::DOMAIN_WALDOM_APAC => self::SANDBOX_URL,
			self::DOMAIN_WALDOM => self::WALDOM_SANDBOX_URL,
		],
	];

	/**
	 * @param string $environment Use Waldom::ENVIRONMENT_PRODUCTION, Waldom::ENVIRONMENT_SANDBOX, or a full base URL.
	 * @param string $domain Use Waldom::DOMAIN_WALDOM, Waldom::DOMAIN_APAC, or the full domain name.
	 */
	public function __construct(
		protected string $environment = self::ENVIRONMENT_PRODUCTION,
		protected string $domain = self::DOMAIN_WALDOM,
	) {
		$environment = trim($this->environment);
		$domain = strtolower(trim($this->domain));

		if (filter_var($environment, FILTER_VALIDATE_URL) !== false) {
			$this->baseUrl = rtrim($environment, '/');

			return;
		}

		$environment = strtolower($environment);
		$this->environment = self::ENVIRONMENT_ALIASES[$environment] ?? $environment;
		$this->domain = self::DOMAIN_ALIASES[$domain] ?? $domain;

		if (! isset(self::BASE_URLS[$this->environment][$this->domain])) {
			throw new InvalidArgumentException('Unsupported Waldom API environment or domain.');
		}
	}


	public static function production(string $domain = self::DOMAIN_WALDOM): self
	{
		return new self(self::ENVIRONMENT_PRODUCTION, $domain);
	}


	public static function sandbox(string $domain = self::DOMAIN_WALDOM): self
	{
		return new self(self::ENVIRONMENT_SANDBOX, $domain);
	}


	public static function withBaseUrl(string $baseUrl): self
	{
		return new self($baseUrl);
	}


	public function resolveBaseUrl(): string
	{
		if ($this->baseUrl !== null) {
			return $this->baseUrl;
		}

		return self::BASE_URLS[$this->environment][$this->domain];
	}


	public function asnApi(): AsnApi
	{
		return new AsnApi($this);
	}


	public function inventory(): Inventory
	{
		return new Inventory($this);
	}


	public function inventoryAndPricing(): InventoryAndPricing
	{
		return new InventoryAndPricing($this);
	}


	public function inventoryAndPricingPushApitrigger(): InventoryAndPricingPushApitrigger
	{
		return new InventoryAndPricingPushApitrigger($this);
	}


	public function invoiceApi(): InvoiceApi
	{
		return new InvoiceApi($this);
	}


	public function orderApi(): OrderApi
	{
		return new OrderApi($this);
	}


	public function orderLineApi(): OrderLineApi
	{
		return new OrderLineApi($this);
	}


	public function orderLineShipmentApi(): OrderLineShipmentApi
	{
		return new OrderLineShipmentApi($this);
	}


	public function pricing(): Pricing
	{
		return new Pricing($this);
	}


	public function productSearch(): ProductSearch
	{
		return new ProductSearch($this);
	}


	public function upsoutboundOrder(): UpsoutboundOrder
	{
		return new UpsoutboundOrder($this);
	}
}
