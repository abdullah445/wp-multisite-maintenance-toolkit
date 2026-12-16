# WordPress Multisite Maintenance Toolkit (Demo)

Original demo utilities inspired by managing a 49-site WordPress Multisite network. Fake data only — no client code, credentials, or private information.

## What it does
- Checks sites for HTTPS, PHP version, and plugin-count risk signals
- Produces a simple health report per site
- Counts fully healthy sites

## Stack
PHP 8.1+, no dependencies. Structured for extension into WP-CLI commands.

## Run the tests
php -d zend.assertions=1 tests/SiteHealthCheckerTest.php

## Status
Demo / learning project, built with AI assistance and reviewed manually. Part of my move from WordPress delivery into full-stack and AI-assisted development.

## Author
Abdullah Khan — Full-Stack Software Engineer, Derby, UK
LinkedIn: https://www.linkedin.com/in/itsmeshahi/ · Web: https://webgeniuszone.com

## Licence
MIT
