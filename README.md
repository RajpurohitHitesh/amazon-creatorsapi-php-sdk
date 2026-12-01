# Creators API PHP SDK Example

Composer distribution of Amazon's Creators API PHP SDK, maintained by Hitesh Rajpurohit.
This release includes upstream SDK **1.3.0** and retains this package's v3 credential compatibility fix.

## Install with Composer

```bash
composer require rajpurohithitesh/amazon-creatorsapi-php-sdk:^1.3
```

Load `vendor/autoload.php` in your application. Laravel applications load it automatically.

For `SearchItems`, provide a request body with a valid `partnerTag` for the target marketplace.
See [CHANGELOG.md](CHANGELOG.md) for the changes in this release and [Amazon's SDK guide](https://affiliate-program.amazon.com/creatorsapi/docs/en-us/get-started/using-sdk) for upstream documentation.

## Prerequisites

### PHP Version Support
- **Supported**: To run the SDK you need PHP version 8.1 or higher.

## Setup Instructions

### 1. Install and Configure PHP

For PHP installation, you can download it from the official website: https://www.php.net/downloads

```bash
# Check PHP version
php --version
```

### 2. Install Dependencies
```bash
cd {path_to_dir}/creatorsapi-php-sdk
composer install
```

### 3. Run Sample Code
Navigate to the examples directory to run the samples.

```bash
cd examples
```

Before running the samples, you'll need to configure your API credentials in the sample files by replacing the following placeholders:

- `<YOUR CREDENTIAL ID>` - Your API credential ID
- `<YOUR CREDENTIAL SECRET>` - Your API credential secret  
- `<YOUR CREDENTIAL VERSION>` - Your credential version (e.g., "2.1" for NA, "2.2" for EU, "2.3" for FE with Cognito; "3.1" for NA, "3.2" for EU, "3.3" for FE with LWA)
- `<YOUR MARKETPLACE>` - Your marketplace (e.g., "www.amazon.com" for US marketplace)
- `<YOUR PARTNER TAG>` - Add valid Partner Tag for the requested marketplace in applicable sample code snippet files

Run the following commands to run the sample files:

**Get detailed product information:**
```bash
php SampleGetItems.php
```

**Search for products:**
```bash
php SampleSearchItems.php
```

#### Other Samples
Check the `examples` directory for additional sample files with various API operations.

## Development

```bash
composer install
composer test
```

Package versions are published through Git tags, such as `v1.3.0`.
