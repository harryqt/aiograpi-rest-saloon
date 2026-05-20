# Aiograpi REST PHP

A PHP SDK and API client integration to interact with the Aiograpi REST API, built beautifully using [Saloon v4](https://docs.saloon.dev).

## Features

- **Saloon PHP v4**: A modern, robust, object-oriented API integration framework.
- **Pagination**: Built-in support for paginated responses via the official `saloonphp/pagination-plugin`.
- **Underlying HTTP Client**: Powered by `guzzlehttp/guzzle`.
- **Code Quality**: Opinionated code formatting ensured by Laravel Pint.

## Requirements

- PHP ^8.2
- Composer

## Installation

1. Clone the repository down to your local machine:
   ```bash
   git clone <repository-url>
   ```

2. Install the dependencies via Composer:
   ```bash
   composer install
   ```

## Usage

*TODO: Add examples here on how to instantiate your Saloon Connector, authenticate, and send requests.*

```php
// Example placeholder
// $api = new AiograpiConnector('your-api-token');
// $response = $api->send(new GetSomethingRequest());
// $data = $response->json();
```

## Development

This project uses Laravel Pint for code style enforcement. 

To format your code and automatically fix style issues, run:

```bash
./vendor/bin/pint
```

## License

MIT
