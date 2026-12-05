# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0] - Unreleased

First release of the PHP SDK for the Bunce v1 API.

### Added

- `Bunce` entry class. Resources are properties of `Bunce` with PascalCase names, for example `$bunce->Customers` (`Customers`, `Events`, `Messaging`, `Segments`, `Attributes`, `Broadcasts`).
- `Customers`: `create()`, `bulkCreate()`, `get()`, `update()`, `bulkUpdate()`, `list()`, `createDevices()`, `getDevices()` and `updateDevice()`.
- `Events`: `create()`, `list()`, `get()`, `trigger()` and `delete()`.
- `Messaging`: `createTemplate()`, `listTemplates()`, `getTemplate()`, `list()`, `get()`, `sendEmail()`, `sendSms()`, `sendPushNotification()` and `sendWhatsapp()`.
- `Segments`: `create()`, `list()`, `get()`, `update()`, `addCustomers()`, `addAllCustomers()` and `removeCustomers()`.
- `Attributes`: `create()`, `list()`, `update()`, `delete()` and `setCustomerValues()`.
- `Broadcasts`: `sendEmail()`, `sendSms()`, `sendPushNotification()`, `sendWhatsapp()`, `list()`, `get()` and `listLogs()`.
- `BunceWebhooks::parse()` and `BunceWebhookEvents` to read incoming webhook events.
- `BuncePaginatedResult` for cursor-paginated lists, and `BunceBulkResult` for partial-success bulk calls.
- Constants classes for the allowed values, such as `BunceTemplateChannels`, `BunceSegmentTypes` and `BunceAttributeDataTypes`.
- PHPStan array shapes in the docblocks, a runnable script per method in `examples/`, and read-only live tests in `tests/Live`.

### Security

- The base URL must use `https`. Plain `http` is only accepted for `localhost`, `127.0.0.1` and `[::1]`. A base URL with user info, a query or a fragment is rejected.
- Every ID that goes into a URL path is validated and percent-encoded. Empty and whitespace-only IDs, `.`, `..` and any ID that contains `/` throw `BunceInvalidArgumentException` before a request is sent.
- The secret key is sent in the `X-Authorization` header only, and it is hidden from `var_dump()` output of the client.

### Notes

- API and transport failures throw typed exceptions that extend `BunceException`: `BunceBadRequestException`, `BunceAuthenticationException`, `BunceNotFoundException`, `BunceValidationException`, `BunceRateLimitException` (with `getRetryAfter()`), `BunceServerException` and `BunceTransportException`. Error bodies that are not JSON are kept as the raw body.
- Template calls use the `/messaging/transactional/templates` routes, because the `/transactions/templates` routes in the Node SDK and the docs return 404.
- Bunce does not sign webhooks, so the SDK cannot verify a webhook signature. `BunceWebhooks::parse()` only parses the body. Deduplicate events on `event_id`.
- The SDK does not retry requests, and it does not cover the Transactions API.
