.PHONY: help start stop restart shell test test-unit test-functional test-coverage install clean logs

# Default target
help:
	@echo "Available commands:"
	@echo "  make start          - Start Docker containers"
	@echo "  make stop           - Stop Docker containers"
	@echo "  make restart        - Restart Docker containers"
	@echo "  make shell           - Enter PHP container shell"
	@echo "  make install        - Install Composer dependencies"
	@echo "  make test           - Run all tests"
	@echo "  make test-unit      - Run unit tests only"
	@echo "  make test-functional - Run functional tests only"
	@echo "  make test-coverage  - Run tests with coverage report"
	@echo "  make clean          - Clean cache and vendor directory"
	@echo "  make logs           - Show container logs"
	@echo "  make logs-follow    - Follow container logs"
	@echo "  make cs-fix         - Check code style (dry-run)"
	@echo "  make cs-fix-apply   - Fix code style"
	@echo "  make stan           - Run PHPStan static analysis"
	@echo "  make qa             - Run all quality checks (cs-fix, stan, test)"

# Start containers
start:
	@echo "Starting Docker containers..."
	docker-compose up -d
	@echo "Containers started. API available at http://rekrutacja.localhost:8091"

# Stop containers
stop:
	@echo "Stopping Docker containers..."
	docker-compose down

# Restart containers
restart: stop start

# Enter PHP container shell
shell:
	@echo "Entering PHP container..."
	@docker-compose exec php sh -c "cd /app && /bin/sh"

# Install Composer dependencies
install:
	@echo "Installing Composer dependencies..."
	@docker-compose exec php sh -c "cd /app && (test -f composer.phar || curl -sS https://getcomposer.org/installer | php) && php composer.phar install --ignore-platform-reqs"
	@echo "Dependencies installed!"

# Run all tests
test: install
	@echo "Running all tests (Unit + Functional)..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/phpunit --testsuite Default"

# Run unit tests only
test-unit: install
	@echo "Running unit tests..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/phpunit --testsuite Unit --no-coverage"

# Run functional tests only
test-functional: install
	@echo "Running functional tests..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/phpunit --testsuite Functional --no-coverage"

# Run tests with coverage
test-coverage: install
	@echo "Running tests with coverage..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/phpunit --coverage-text"

# Clean cache and vendor
clean:
	@echo "Cleaning cache and vendor directory..."
	@docker-compose exec php sh -c "cd /app && rm -rf vendor .phpunit.cache"
	@echo "Clean complete!"

# Show logs
logs:
	docker-compose logs

# Follow logs
logs-follow:
	docker-compose logs -f

# Code quality
cs-fix: install
	@echo "Running PHP CS Fixer..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/php-cs-fixer fix --dry-run --diff || true"
	@echo "To apply fixes, run: make cs-fix-apply"

cs-fix-apply: install
	@echo "Applying PHP CS Fixer fixes..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/php-cs-fixer fix"

stan: install
	@echo "Running PHPStan..."
	@docker-compose exec php sh -c "cd /app && vendor/bin/phpstan analyse"

qa: cs-fix stan test
	@echo "All quality checks completed!"

