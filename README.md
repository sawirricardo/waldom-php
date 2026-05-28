# Waldom PHP SDK

PHP client for the Waldom APIs, built on top of [Saloon](https://docs.saloon.dev/).

## Installation

```bash
composer require sawirricardo/waldom-php
```

## Basic Usage

```php
<?php

use Sawirricardo\Waldom\Waldom;

$apiKey = getenv('WALDOM_API_KEY');
$version = '1';

$waldom = Waldom::production();

$response = $waldom
    ->orderApi()
    ->getApiVversionOrderApi($version, $apiKey, 'PO123456');

$order = $response->json();
```

The API key is currently sent as part of the Waldom API path:

```text
https://api.waldom.com/api/v1/{apiKey}/OrderAPI/{poNumber}
```

Keep the API key outside your source code, for example in an environment variable.

## Environments

Production is used by default.

```php
use Sawirricardo\Waldom\Waldom;

$production = new Waldom();
$production = Waldom::production();

$sandbox = Waldom::sandbox();
```

Default URLs:

```text
Production: https://api.waldom.com
Sandbox:    https://sandbox.waldom.com
```

You can also use the `waldomapac.com` domain:

```php
$production = Waldom::production(Waldom::DOMAIN_APAC);
$sandbox = Waldom::sandbox('apac');
```

Those resolve to:

```text
Production: https://api.waldomapac.com
Sandbox:    https://sandbox.waldomapac.com
```

For a custom base URL:

```php
$waldom = Waldom::withBaseUrl('https://api.waldomapac.com');
```

## Examples

### Get an Order

```php
$response = $waldom
    ->orderApi()
    ->getApiVversionOrderApi($version, $apiKey, 'PO123456');

$data = $response->json();
```

### Get an ASN

```php
$response = $waldom
    ->asnApi()
    ->getApiVversionAsnApi($version, $apiKey, 'PO123456');
```

With an optional packing list number:

```php
$response = $waldom
    ->asnApi()
    ->getApiVversionAsnApi($version, $apiKey, 'PO123456', 'PACKING-LIST-123');
```

### Get an Invoice

```php
$response = $waldom
    ->invoiceApi()
    ->getApiVversionInvoiceApi($version, $apiKey, 'PO123456');
```

### Search Products

```php
$response = $waldom
    ->productSearch()
    ->getApiVversionProductSearch(
        $apiKey,
        'PART-NUMBER',
        '1', // inStockOnly: 1 or 0
        '0', // exactMatch: 1 or 0
        '10', // resultsCount
        $version,
    );
```

### Inventory and Pricing

```php
$response = $waldom
    ->inventoryAndPricing()
    ->getApiVversionInventoryAndPricing(
        $version,
        $apiKey,
        'PART-NUMBER',
        '1', // inStockOnly: 1 or 0
        '0', // exactMatch: 1 or 0
        '10', // resultsCount
    );
```

### Order Line Shipments

```php
$response = $waldom
    ->orderLineShipmentApi()
    ->getApiVversionOrderLineShipmentApi($version, $apiKey, 'PO123456', 1);
```

With a shipment GUID:

```php
$response = $waldom
    ->orderLineShipmentApi()
    ->getApiVversionOrderLineShipmentApi($version, $apiKey, 'PO123456', 1, 'SHIPMENT-GUID');
```

## Available Resources

```php
$waldom->asnApi();
$waldom->inventory();
$waldom->inventoryAndPricing();
$waldom->inventoryAndPricingPushApitrigger();
$waldom->invoiceApi();
$waldom->orderApi();
$waldom->orderLineApi();
$waldom->orderLineShipmentApi();
$waldom->pricing();
$waldom->productSearch();
$waldom->upsoutboundOrder();
```

## Handling Responses

Each endpoint returns a Saloon response:

```php
if ($response->successful()) {
    $data = $response->json();
}

$status = $response->status();
$body = $response->body();
```
