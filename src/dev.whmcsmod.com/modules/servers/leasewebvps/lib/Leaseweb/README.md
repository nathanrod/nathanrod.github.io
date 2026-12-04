# Leaseweb VPS PHP SDK

This SDK allows you to interact with Leaseweb's VPS API using PHP 8+.

## Installation

```
composer install
```

## Usage

```php
$client = new LeaseWeb\VpsClient('your-api-key');
$response = $client->power()->start('vps-id');
```
