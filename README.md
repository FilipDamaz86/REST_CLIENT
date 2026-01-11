# REST API Client

REST API client library for interacting with the rekrutacja.localhost API. Built with clean architecture principles, PSR standards, and comprehensive testing.

## Features

- **Clean Architecture**: Interfaces, abstractions, and concrete implementations
- **PSR Standards**: PSR-4 autoloading, PSR-7/PSR-18 HTTP messaging
- **HTTP Basic Authentication**: Secure authentication implementation
- **Comprehensive Testing**: Unit and functional tests (36 tests, 127 assertions)
- **Docker Support**: Easy development environment with PHP 8.2 and Nginx
- **Code Quality**: PHP CS Fixer and PHPStan integration
- **Makefile**: Convenient commands for common tasks

## Requirements

- PHP 8.2 or higher
- Docker and Docker Compose
- Composer

## Installation

1. Clone the repository:
```bash
git clone https://github.com/FilipDamaz86/REST_CLIENT.git
cd REST_CLIENT
```

2. Start Docker containers:
```bash
make start
```

3. Install dependencies:
```bash
make install
```

## Usage

### Basic Example

```php
<?php

use Rekrutacja\RestClient\RestClient;
use Rekrutacja\RestClient\Model\Producer;
use GuzzleHttp\Client;
use Http\Factory\Guzzle\RequestFactory;
use Http\Factory\Guzzle\StreamFactory;

// Create HTTP client
$httpClient = new \Rekrutacja\RestClient\Http\HttpClient(
    new Client()
);

// Create request and stream factories
$requestFactory = new RequestFactory();
$streamFactory = new StreamFactory();

// Create REST client
$client = RestClient::create(
    $httpClient,
    $requestFactory,
    $streamFactory,
    'http://rekrutacja.localhost:8091',
    'username',
    'password'
);

// Get all producers
$producers = $client->producers()->getAll();

// Create a new producer
$producer = new Producer('New Producer', 'Description');
$created = $client->producers()->createOne($producer);
```

## Available Resources

### Producers

- `getAll()`: Get all producers
- `createOne(Producer $producer)`: Create a new producer

## Development

### Running Tests

```bash
# Run all tests (Unit + Functional)
make test

# Run unit tests only
make test-unit

# Run functional tests only
make test-functional

# Run tests with coverage
make test-coverage
```

### Code Quality

```bash
# Check code style (dry-run)
make cs-fix

# Fix code style
make cs-fix-apply

# Run PHPStan static analysis
make stan

# Run all quality checks
make qa
```

### Docker Commands

```bash
# Start containers
make start

# Stop containers
make stop

# Restart containers
make restart

# Enter PHP container shell
make shell

# View logs
make logs

# Follow logs
make logs-follow
```

## Project Structure

```
.
├── src/
│   ├── Auth/              # Authentication implementations
│   ├── Client/            # Base client classes
│   ├── Exception/         # Custom exceptions
│   ├── Http/              # HTTP client implementations
│   ├── Model/             # Data models
│   ├── Resource/          # API resource implementations
│   └── RestClient.php     # Main client class
├── tests/
│   ├── Unit/              # Unit tests
│   └── Functional/        # Functional tests
├── docker-compose.yml     # Docker configuration
├── Makefile               # Convenient commands
├── phpunit.xml            # PHPUnit configuration
├── .php-cs-fixer.php      # PHP CS Fixer configuration
└── phpstan.neon           # PHPStan configuration
```

## Architecture

The library follows clean architecture principles:

- **Interfaces**: Define contracts (`HttpClientInterface`, `AuthenticatorInterface`, `ResourceInterface`)
- **Abstractions**: Provide common functionality (`BaseClient`, `AbstractResource`)
- **Concrete Implementations**: Implement specific functionality (`HttpClient`, `BasicAuthenticator`, `ProducerResource`)

## Testing

The project includes comprehensive test coverage:

- **Unit Tests**: Test individual components in isolation
- **Functional Tests**: Test complete workflows with mocked HTTP responses

All tests use PHPUnit 10 and follow PSR standards.

## License

MIT

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests and quality checks: `make qa`
5. Submit a pull request
