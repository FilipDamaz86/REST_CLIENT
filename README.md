# REST API Client

Production-ready REST API client for rekrutacja.localhost with clean architecture, PSR-4 autoloading, and PSR-7/PSR-18 compliance.

## Requirements

- PHP 8.0 or higher
- PSR-18 HTTP Client implementation (e.g., Guzzle HTTP)
- PSR-17 HTTP Factory implementations

## Installation

```bash
composer install
```

## Usage

### Basic Example

```php
<?php

require_once 'vendor/autoload.php';

use Rekrutacja\RestClient\RestClient;
use Rekrutacja\RestClient\Model\Producer;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;

// Create PSR-18 compatible HTTP client and factories
$httpClient = new GuzzleClient();
$requestFactory = new HttpFactory();
$streamFactory = new HttpFactory();

// Create REST client
$client = RestClient::create(
    $httpClient,
    $requestFactory,
    $streamFactory,
    'http://rekrutacja.localhost:8091',
    'rest',
    'vKTUeyrt1!'
);

// Get all producers
$producers = $client->producers()->getAll();
foreach ($producers as $producer) {
    echo sprintf("ID: %d, Name: %s\n", $producer->getId(), $producer->getName());
}

// Create a new producer
$newProducer = new Producer('New Producer', 'Producer description');
$created = $client->producers()->createOne($newProducer);
echo sprintf("Created producer with ID: %d\n", $created->getId());
```

### Advanced Usage with Custom Components

```php
<?php

use Rekrutacja\RestClient\RestClient;
use Rekrutacja\RestClient\Auth\BasicAuthenticator;
use Rekrutacja\RestClient\Http\HttpClient;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;

$httpClient = new GuzzleClient();
$requestFactory = new HttpFactory();
$streamFactory = new HttpFactory();

$clientWrapper = new HttpClient($httpClient);
$authenticator = new BasicAuthenticator(
    $clientWrapper,
    $requestFactory,
    $streamFactory,
    'http://rekrutacja.localhost:8091',
    'rest',
    'vKTUeyrt1!'
);

$client = new RestClient(
    $clientWrapper,
    $requestFactory,
    $streamFactory,
    $authenticator,
    'http://rekrutacja.localhost:8091'
);
```

## Architecture

The client is built with extensibility in mind:

- **Interfaces**: `HttpClientInterface`, `AuthenticatorInterface`, `ResourceInterface` - define contracts
- **Abstractions**: `BaseClient`, `AbstractResource` - provide common functionality
- **Concrete Implementations**: `HttpClient`, `BasicAuthenticator`, `ProducerResource` - specific implementations
- **Models**: `Producer` - domain models with serialization/deserialization
- **Exceptions**: Hierarchical exception structure for proper error handling

### Extending for New Resources

To add a new resource (e.g., Products), follow this pattern:

1. Create a model class:
```php
namespace Rekrutacja\RestClient\Model;

class Product
{
    // Model implementation
}
```

2. Create a resource class:
```php
namespace Rekrutacja\RestClient\Resource;

class ProductResource extends AbstractResource
{
    protected function getResourcePath(): string
    {
        return '/api/products';
    }
    
    public function getAll(): array { /* ... */ }
    public function createOne(Product $product): Product { /* ... */ }
}
```

3. Add to RestClient:
```php
private ProductResource $products;

public function products(): ProductResource
{
    return $this->products;
}
```

## Error Handling

The client throws specific exceptions:

- `ClientException` - Base exception for all client errors
- `AuthenticationException` - Authentication failures
- `RequestException` - HTTP request failures (includes status code and response body)

```php
try {
    $producers = $client->producers()->getAll();
} catch (\Rekrutacja\RestClient\Exception\AuthenticationException $e) {
    echo "Authentication failed: " . $e->getMessage();
} catch (\Rekrutacja\RestClient\Exception\RequestException $e) {
    echo "Request failed with status " . $e->getStatusCode();
    echo "Response: " . $e->getResponseBody();
}
```

## Docker Setup

The project includes a `docker-compose.yml` file and a `Makefile` for easy management.

### Quick Start

```bash
# Start the project
make start

# Install dependencies
make install

# Run tests
make test
```

### Available Make Commands

- `make start` - Start Docker containers
- `make stop` - Stop Docker containers
- `make restart` - Restart Docker containers
- `make shell` - Enter PHP container shell
- `make install` - Install Composer dependencies
- `make test` - Run all tests
- `make test-unit` - Run unit tests only
- `make test-functional` - Run functional tests only
- `make test-coverage` - Run tests with coverage report
- `make clean` - Clean cache and vendor directory
- `make logs` - Show container logs
- `make logs-follow` - Follow container logs

### Manual Docker Commands

If you prefer using docker-compose directly:

```bash
# Start the API server
docker-compose up -d

# Enter PHP container
docker-compose exec php /bin/bash

# Install dependencies
docker-compose exec php composer install

# Run tests
docker-compose exec php vendor/bin/phpunit
```

The API will be available at `http://rekrutacja.localhost:8091`.

You may need to add the following to your `/etc/hosts` file:

```
127.0.0.1 rekrutacja.localhost
```

## API Documentation

API documentation is available at:
http://rekrutacja.localhost:8091/api_docs/index.html

## Testing

The project includes comprehensive unit and functional tests.

### Running Tests

Tests should be run inside the Docker container. Use the Makefile commands:

```bash
# Run all tests (automatically installs dependencies if needed)
make test

# Run only unit tests
make test-unit

# Run only functional tests
make test-functional

# Run with coverage (requires Xdebug)
make test-coverage
```

Or manually inside the container:

```bash
# Enter container
make shell

# Then run tests
vendor/bin/phpunit
vendor/bin/phpunit --testsuite Unit
vendor/bin/phpunit --testsuite Functional
```

### Test Structure

- **Unit Tests** (`tests/Unit/`):
  - `Model/ProducerTest.php` - Tests for Producer model
  - `Http/HttpClientTest.php` - Tests for HTTP client
  - `Auth/BasicAuthenticatorTest.php` - Tests for authentication
  - `Resource/ProducerResourceTest.php` - Tests for Producer resource
  - `Client/BaseClientTest.php` - Tests for base client functionality

- **Functional Tests** (`tests/Functional/`):
  - `RestClientFunctionalTest.php` - End-to-end tests for complete client flow
  - `ProducerResourceIntegrationTest.php` - Integration tests for Producer operations

### Test Coverage

The test suite covers:
- Model serialization/deserialization
- HTTP request/response handling
- Authentication flow and token caching
- Error handling and exceptions
- Complete API interaction flows
- Edge cases and error scenarios

## E2E Tests

End-to-end tests that connect to the real API server. These tests require:

1. Running API server (`make start`)
2. API accessible at `http://rekrutacja.localhost:8091`

### Running E2E Tests

```bash
# Make sure API is running
make start

# Run E2E tests
make test-e2e

# Or skip E2E tests if API is not available
SKIP_E2E=1 make test-e2e
```

### E2E Test Coverage

- `testGetAllProducers()` - Tests GET /api/producers endpoint
- `testCreateProducer()` - Tests POST /api/producers endpoint
- `testCreateProducerWithoutDescription()` - Tests creating producer without optional fields
- `testGetAllAfterCreate()` - Tests that created producer appears in getAll()
- `testAuthenticationFailure()` - Tests authentication error handling
- `testTokenCaching()` - Tests that authentication token is cached

E2E tests automatically skip if:
- API server is not available
- `SKIP_E2E=1` environment variable is set

## Code Quality

The project includes code quality tools:

### PHP CS Fixer

Automatically formats code according to PSR-12 standards:

```bash
# Check code style (dry-run)
make cs-fix

# Apply fixes automatically
make cs-fix-apply
```

### PHPStan

Static analysis tool for finding bugs:

```bash
# Run PHPStan analysis
make stan
```

### All Quality Checks

Run all quality checks (CS Fixer, PHPStan, and tests):

```bash
make qa
```

## License

MIT

