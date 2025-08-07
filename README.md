# Core Module

## Overview
The Core module provides fundamental functionality and base classes for the entire DS2 module ecosystem, serving as the foundation for all other modules in the system.

## Features
- Base classes and interfaces
- Common utilities and helpers
- Core configuration management
- Shared database schemas
- Common API endpoints
- Base functionality for other modules

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable Core`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Core** to configure module settings.

## Dependencies
This module is a dependency for all other DS2 modules and should be installed first.

## Features
- Base classes for all DS2 modules
- Common utility functions
- Shared configuration management
- Database schema definitions
- API base classes
- Common interfaces and traits

## Core Components
- Base controllers and blocks
- Common models and collections
- Shared helpers and utilities
- Configuration management classes
- Database setup and migration classes
- Common API interfaces

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 