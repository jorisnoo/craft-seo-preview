# List available recipes
default:
    @just --list

# Install dependencies
install:
    composer install

# Update dependencies
update:
    composer update

# Fix code style
lint:
    vendor/bin/pint

# Check code style without fixing
lint-check:
    vendor/bin/pint --test

# Run all checks
check:
    composer --no-plugins check

# Run the checks GitHub runs, with the installed dependencies
verify:
    composer validate --no-check-publish --no-plugins
    composer --no-plugins audit
    composer --no-plugins check
