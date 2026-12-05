# Bunce PHP SDK

[![Pull Request Checks](https://github.com/trybunce/bunce-php/actions/workflows/pr.yml/badge.svg)](https://github.com/trybunce/bunce-php/actions/workflows/pr.yml)

[Bunce](https://bunce.so) is a customer engagement platform: segment your customers and message them across channels, based on payment events and customer behavior.

`trybunce/bunce-php` is the PHP SDK for the [Bunce API](https://developers.bunce.so). It wraps the v1 REST API in a small, typed client.

> [!NOTE]
> This SDK is under development and is not yet published on Packagist. The features below describe the planned scope, and `composer require` will work once the first release is published.

## Table of contents

<!--ts-->
- [Features](#features)
- [Requirements](#requirements)
- [Getting started](#getting-started)
  - [Installation](#installation)
  - [Configuration](#configuration)
- [Error handling](#error-handling)
- [Modules](#modules)
  - [Customers](#customers)
  - [Events](#events)
  - [Messaging](#messaging)
  - [Segments](#segments)
  - [Attributes](#attributes)
  - [Broadcasts](#broadcasts)
  - [Webhooks](#webhooks)
- [Types Reference](#types-reference)
  - [BuncePaginatedResult](#buncepaginatedresult)
  - [BunceBulkResult](#buncebulkresult)
  - [Exception classes](#exception-classes)
- [Things to Know](#things-to-know)
- [Coming from @bunce/node](#coming-from-buncenode)
- [Contributing](#contributing)
- [License](#license)
<!--te-->

## Features

- **Six resources**: Customers, Events, Messaging, Segments, Attributes and Broadcasts from the Bunce v1 API, reached through `$bunce->V1`.
- **Node SDK method names**: the methods follow `@bunce/node`, so code and docs carry over between the two SDKs. See [Coming from @bunce/node](#coming-from-buncenode).
- **Plain return values**: arrays, booleans, and two small result objects, `BuncePaginatedResult` for cursor-paginated lists and `BunceBulkResult` for partial-success bulk calls.
- **Typed exceptions**: API and transport failures raise typed `Bunce*Exception` classes that keep the response details.
- **Safe path IDs**: IDs that go into a URL path are validated and encoded before a request is sent.
- **Webhook helper**: `BunceWebhooks::parse()` turns an incoming webhook body into an array, and `BunceWebhookEvents` holds the event names.
- **Strictly typed**: `declare(strict_types=1)`, typed signatures, and PHPStan array shapes in docblocks.
- **Guzzle transport**: requests go through Guzzle, and you can pass your own handler.
- **Runnable examples**: one script per method in [`examples/`](examples/README.md).

## Requirements

- PHP 8.2 or later (CI tests 8.2 and 8.3)
- `ext-json`
- Composer
- A Bunce secret key (`sk_live_...`)

## Getting started

### Installation

```bash
composer require trybunce/bunce-php
```

### Configuration

```php
use trybunce\Bunce\Bunce;

$bunce = new Bunce([
    'authentication' => ['secretKey' => (string) getenv('BUNCE_SECRET_KEY')],
]);
```

| Option | Description | Default |
| --- | --- | --- |
| `authentication.secretKey` | Bunce secret key | Required |
| `clientOptions.baseUrl` | API base URL | `https://api.bunce.so/v1` |
| `clientOptions.timeout` | Request timeout in seconds | `30` |
| `clientOptions.connectTimeout` | Connection timeout in seconds | `10` |
| `clientOptions.handler` | Custom Guzzle handler | Guzzle default |

## Error handling

Every exception the SDK throws extends `trybunce\Bunce\Exceptions\BunceException`. A response with an error status throws a `BunceApiException` (or a subclass chosen by the status code). A request that gets no usable response throws a `BunceTransportException`. Catch the most specific class first.

```php
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceAuthenticationException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceNotFoundException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Exceptions\BunceServerException;
use trybunce\Bunce\Exceptions\BunceTransportException;
use trybunce\Bunce\Exceptions\BunceValidationException;

try {
    $customer = $bunce->V1->Customers->get('0000');
} catch (BunceValidationException $e) {
    // 422: getErrors() holds the validation errors, as a map or a list.
    foreach ($e->getErrors() as $field => $messages) {
        // Handle the error.
    }
} catch (BunceRateLimitException $e) {
    // 429: wait for getRetryAfter() seconds, or null when the API did not say.
    $seconds = $e->getRetryAfter();
} catch (BunceAuthenticationException $e) {
    // 401: the secret key is missing or wrong.
} catch (BunceNotFoundException $e) {
    // 404: the resource or the route does not exist.
} catch (BunceServerException $e) {
    // 5xx: a Bunce or proxy failure. $e->getRawBody() keeps a non-JSON body.
} catch (BunceApiException $e) {
    // Any other error status, such as 400, 405 or 409.
    $status = $e->getStatusCode();
} catch (BunceTransportException $e) {
    // No complete response arrived: a refused connection or a timeout.
} catch (BunceException $e) {
    // Any other SDK error, such as a configuration or argument error.
}
```

`BunceApiException` offers `getStatusCode()`, `getMessage()`, `getErrors()`, `getResponseBody()` (the decoded JSON body, or `null`), and `getRawBody()`. When the body is not JSON, such as an HTML 502 page, the message is `The Bunce API request failed with status <code>.`

`BunceTransportException` keeps the cause as its previous exception, reduced to the original class name and message. It never chains the HTTP client exception, because that exception holds the request and its `X-Authorization` header.

## Modules

### Customers

Manage customers and devices.

<!-- module:customers -->

#### create()

Create a customer. The API requires a first name, last name, and phone number, plus a customer ID or email.

```php
$result = $bunce->V1->Customers->create(['customer_id' => '0000', 'first_name' => 'Ada', 'last_name' => 'Doe', 'phone_no' => '+2348100000000']);
```

#### bulkCreate()

Create multiple customers.

```php
$result = $bunce->V1->Customers->bulkCreate([['customer_id' => '0000', 'first_name' => 'Ada', 'last_name' => 'Doe', 'phone_no' => '+2348100000000']]);
```

#### list()

List customers and page through results. Customer IDs and emails may be strings or lists.

```php
$result = $bunce->V1->Customers->list(['per_page' => 20, 'customer_ids' => ['0000', '1111']]);
```

#### get()

Fetch one customer by ID.

```php
$result = $bunce->V1->Customers->get('0000');
```

#### update()

Update one customer.

```php
$result = $bunce->V1->Customers->update('0000', ['first_name' => 'Ada']);
```

#### bulkUpdate()

Update multiple customers.

```php
$result = $bunce->V1->Customers->bulkUpdate([['customer_id' => '0000', 'first_name' => 'Ada']]);
```

#### createDevices()

Add devices to a customer.

```php
$result = $bunce->V1->Customers->createDevices('0000', [['device_type' => 'ios', 'device_token' => 'device-token']]);
```

#### getDevices()

Fetch customer devices.

```php
$result = $bunce->V1->Customers->getDevices('0000');
```

#### updateDevice()

Update a device by its current token.

```php
$result = $bunce->V1->Customers->updateDevice('0000', ['current_device_token' => 'old-token', 'device_token' => 'new-token']);
```

#### Constants

`BunceDeviceTypes::IOS`, `BunceDeviceTypes::ANDROID`, and `BunceDeviceTypes::WINDOWS` provide device type values.

### Events

Create and trigger events.

<!-- module:events -->


#### `create()`

```php
$event = $bunce->V1->Events->create([
    'name' => 'Purchase',
    'description' => 'A completed purchase',
    'parameters' => [['name' => 'amount', 'type' => 'numeric', 'required' => true]],
]);

print_r($event);
```


#### `list()`

```php
$page = $bunce->V1->Events->list(['per_page' => 20]);

foreach ($page as $event) {
    print_r($event);
}
```


#### `get()`

```php
$event = $bunce->V1->Events->get('event-id');

print_r($event);
```


#### `trigger()`

```php
$triggered = $bunce->V1->Events->trigger('event-id', [
    'email' => 'customer@example.com',
    'amount' => 42,
]);

var_dump($triggered);
```


#### `delete()`

```php
$deleted = $bunce->V1->Events->delete('event-id');

var_dump($deleted);
```

#### Event parameter types

Use `BunceEventParameterTypes::TEXT`, `::NUMERIC`, or `::TIMESTAMP` from the `trybunce\Bunce\SDK\Events` namespace.

### Messaging

Send transactional messages and manage templates.

<!-- module:messaging -->

Messaging constants: `BunceTemplateChannels`, `BunceMessageChannels`, and `BuncePushProviders` in the `trybunce\Bunce\SDK\Messaging` namespace.

#### createTemplate()

```php
$result = $bunce->V1->Messaging->createTemplate(['subject' => 'Verification', 'message' => 'Code: {{code}}', 'channel' => 'sms']);
```

#### listTemplates()

```php
$result = $bunce->V1->Messaging->listTemplates(['per_page' => 20]);
```

#### getTemplate()

```php
$result = $bunce->V1->Messaging->getTemplate('template-id');
```

#### sendEmail()

```php
$result = $bunce->V1->Messaging->sendEmail(['sender_email' => 'sender@example.com', 'sender_name' => 'Sender', 'email' => 'user@example.com', 'message_type' => 'notification', 'subject' => 'Welcome', 'text' => 'Hello']);
```

#### sendSms()

```php
$result = $bunce->V1->Messaging->sendSms(['sender_id' => 'Bunce', 'customer_id' => 'customer-id', 'phone_no' => '+2348100000000', 'subject' => 'Welcome', 'message' => 'Hello']);
```

#### sendPushNotification()

```php
$result = $bunce->V1->Messaging->sendPushNotification(['customer_id' => 'customer-id', 'title' => 'Hello', 'message' => 'Welcome', 'provider' => 'firebase']);
```

#### sendWhatsapp()

```php
$result = $bunce->V1->Messaging->sendWhatsapp(['phone_no' => '+2348100000000', 'whatsapp_template_id' => 'template-id']);
```

#### list()

```php
$result = $bunce->V1->Messaging->list(['per_page' => 20]);
```

#### get()

```php
$result = $bunce->V1->Messaging->get('message-id');
```

### Segments

Manage customer segments.

<!-- module:segments -->


#### `create()`

```php
$segment = $bunce->V1->Segments->create([
    'name' => 'Loyal customers',
    'description' => 'Customers in the loyalty program',
]);

print_r($segment);
```


#### `list()`

```php
$segments = $bunce->V1->Segments->list(['page' => 1, 'per_page' => 20]);

print_r($segments);
```


#### `get()`

```php
$segment = $bunce->V1->Segments->get('segment-id');

print_r($segment);
```


#### `update()`

```php
$segment = $bunce->V1->Segments->update('segment-id', ['name' => 'Loyal members']);

print_r($segment);
```


#### `addCustomers()`

```php
$added = $bunce->V1->Segments->addCustomers('segment-id', [
    ['customer_id' => 'customer-1', 'email' => 'customer@example.com'],
]);

var_dump($added);
```


#### `addAllCustomers()`

```php
$added = $bunce->V1->Segments->addAllCustomers('segment-id');

var_dump($added);
```


#### `removeCustomers()`

```php
$removed = $bunce->V1->Segments->removeCustomers('segment-id', ['customer-1']);

var_dump($removed);
```

#### Segment types

Use `BunceSegmentTypes::AUTOMATIC` or `BunceSegmentTypes::MANUAL` from the `trybunce\Bunce\SDK\Segments` namespace. Adding customer objects creates or updates the customer records.

### Attributes

Manage customer attributes.

<!-- module:attributes -->

`BunceAttributeDataTypes` provides `TEXT`, `TIMESTAMP`, and `NUMERIC` constants in the `trybunce\Bunce\SDK\Attributes` namespace. For timestamp values, use the documented UTC form `YYYY-MM-DDTHH:MM:SSZ`; Bunce skips invalid values. Check `BunceBulkResult::errors` for rejected rows.

#### create()

```php
$result = $bunce->V1->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']);
```

#### list()

```php
$result = $bunce->V1->Attributes->list(['per_page' => 20]);
```

#### update()

```php
$result = $bunce->V1->Attributes->update('attribute-id', ['name' => 'Birth date']);
```

#### delete()

```php
$result = $bunce->V1->Attributes->delete('attribute-id');
```

#### setCustomerValues()

```php
$result = $bunce->V1->Attributes->setCustomerValues([['id' => 'attribute-id', 'customer_id' => 'customer-id', 'value' => '1990-01-01T00:00:00Z']]);
```

### Broadcasts

Send and inspect broadcasts.

<!-- module:broadcasts -->

#### sendEmail()

Sends an email broadcast. Returns `true` when the API reports success. Set `schedule_type` to `send-now` or `send-later`; `send-later` also needs `schedule_date`. Send to everyone with `all_customers`, or pass `recipients` of type `customer` or `segment`.

```php
$sent = $bunce->V1->Broadcasts->sendEmail([
    'subject' => 'Our October newsletter',
    'message' => 'Hello from Bunce',
    'sender_email' => 'news@example.com',
    'sender_name' => 'Example News',
    'email' => 'news@example.com',
    'message_type' => 'broadcast',
    'schedule_type' => 'send-now',
    'recipients' => [
        'type' => 'customer',
        'customers' => [['customer_id' => 'CUS-1', 'email' => 'ada@example.com']],
    ],
]);
```

#### sendSms()

Sends an SMS broadcast. `track_links` and `include_unsubscribe_link` are required. Returns `true` when the API reports success.

```php
$sent = $bunce->V1->Broadcasts->sendSms([
    'subject' => 'Flash sale',
    'message' => 'Everything is 20% off today',
    'track_links' => true,
    'include_unsubscribe_link' => true,
    'schedule_type' => 'send-now',
    'all_customers' => true,
]);
```

#### sendPushNotification()

Sends a push notification broadcast. Customers in `recipients` need `devices`, each with a `device_type` and a `device_token`. Returns `true` when the API reports success.

```php
$sent = $bunce->V1->Broadcasts->sendPushNotification([
    'subject' => 'New feature',
    'message' => 'Open the app to try it',
    'schedule_type' => 'send-now',
    'recipients' => [
        'type' => 'customer',
        'customers' => [[
            'customer_id' => 'CUS-1',
            'devices' => [['device_type' => 'ios', 'device_token' => '111118766834283']],
        ]],
    ],
]);
```

#### sendWhatsapp()

Sends a WhatsApp broadcast. `whatsapp_template_id` is required. Returns `true` when the API reports success.

```php
$sent = $bunce->V1->Broadcasts->sendWhatsapp([
    'subject' => 'Order update',
    'message' => 'Your order has shipped',
    'whatsapp_template_id' => '77384334',
    'schedule_type' => 'send-now',
    'recipients' => ['type' => 'segment', 'segments' => ['seg-1']],
]);
```

#### list()

Returns one page of broadcasts as a `BuncePaginatedResult`. The optional query takes `per_page` and `cursor`.

```php
$page = $bunce->V1->Broadcasts->list(['per_page' => 20]);

foreach ($page as $broadcast) {
    echo $broadcast['id'], ' ', $broadcast['channel'], PHP_EOL;
}

if ($page->hasNextPage()) {
    $next = $bunce->V1->Broadcasts->list(['cursor' => $page->nextCursor()]);
}
```

#### get()

Returns one broadcast as an array, with its totals and tracked `links`. The ID is checked before the request: an empty value, `.`, `..` or a value that contains `/` throws `BunceInvalidArgumentException`.

```php
$broadcast = $bunce->V1->Broadcasts->get('9e73ddb2-1a6c-4165-8609-e225413f3226');

echo $broadcast['subject'], ': ', $broadcast['total_sent'], ' sent', PHP_EOL;
```

#### listLogs()

Returns one page of delivery and engagement logs as a `BuncePaginatedResult`, newest first. Every filter is optional: `statuses`, `channel`, `broadcast_id`, `customer_ids`, `from`, `to`, `per_page` and `cursor`. Logs cover the last 3 months. The `broadcast` and `customer` keys of a log are `null` when the record can no longer be resolved.

```php
$logs = $bunce->V1->Broadcasts->listLogs([
    'statuses' => ['sent', 'opened'],
    'customer_ids' => ['CUS-1'],
    'from' => '2026-11-01',
    'to' => '2026-11-30',
]);

foreach ($logs as $log) {
    echo $log['status'], ' ', $log['action_at'], PHP_EOL;
}
```

#### Broadcast constants

Use these constants instead of string literals.

| Class | Constants |
| --- | --- |
| `BunceScheduleTypes` | `SEND_NOW`, `SEND_LATER` |
| `BunceRecipientTypes` | `CUSTOMER`, `SEGMENT` |
| `BunceBroadcastChannels` | `EMAIL`, `SMS`, `WHATSAPP`, `PUSH_NOTIFICATION` |
| `BunceBroadcastLogStatuses` | `SENT`, `DELIVERED`, `OPENED`, `CLICKED`, `BOUNCED`, `FAILED`, `COMPLAINED`, `UNSUBSCRIBED` |

```php
use trybunce\Bunce\SDK\Broadcasts\BunceBroadcastLogStatuses;
use trybunce\Bunce\SDK\Broadcasts\BunceRecipientTypes;
use trybunce\Bunce\SDK\Broadcasts\BunceScheduleTypes;

$bunce->V1->Broadcasts->sendWhatsapp([
    'subject' => 'Order update',
    'message' => 'Your order has shipped',
    'whatsapp_template_id' => '77384334',
    'schedule_type' => BunceScheduleTypes::SEND_NOW,
    'recipients' => ['type' => BunceRecipientTypes::SEGMENT, 'segments' => ['seg-1']],
]);

$logs = $bunce->V1->Broadcasts->listLogs(['statuses' => [BunceBroadcastLogStatuses::FAILED]]);
```

### Webhooks

Handle outgoing Bunce webhook events.

<!-- module:webhooks -->

#### BunceWebhooks::parse()

Turn the raw request body of an incoming webhook into an array. `BunceWebhooks` is a static helper, not a `V1` resource. It needs no secret key and sends no request.

```php
use trybunce\Bunce\SDK\Webhooks\BunceWebhookEvents;
use trybunce\Bunce\SDK\Webhooks\BunceWebhooks;

$event = BunceWebhooks::parse((string) file_get_contents('php://input'));

if ($event['event'] === BunceWebhookEvents::BROADCAST_FAILED) {
    // $event['failure_reason'] says why the delivery failed.
}
```

`parse()` throws a `BunceInvalidArgumentException` when the body is not valid JSON, is not a JSON object, or has no `event` name or no `event_id`. The exception message never contains the payload, because it can hold customer data.

`BunceWebhookEvents` holds the event names: `BROADCAST_SENT`, `BROADCAST_DELIVERED`, `BROADCAST_OPENED`, `BROADCAST_CLICKED`, `BROADCAST_FAILED`, `BROADCAST_NOT_CONTACTED`, `BROADCAST_COMPLAINED` and `BROADCAST_UNSUBSCRIBED`.

#### Webhook security

Bunce does not sign webhooks, so `parse()` cannot verify who sent a request. The `X-Sender: Bunce` header is not authentication, because anyone can set it. Keep your webhook URL secret, serve it over HTTPS, and treat the payload as untrusted input.

#### Webhook retries and deduplication

Bunce makes up to 4 delivery attempts, waiting 5 s, 15 s and 35 s between them. Any response that is not `2xx`, and any timeout, counts as a failure and is retried, so your endpoint can receive the same event more than once. Deduplicate on `event_id`, and reply with a `2xx` status quickly: store the event or queue it, and do the slow work afterwards.

## Types Reference

This section describes the types used by the SDK.

### BuncePaginatedResult

Cursor-based list methods return a `BuncePaginatedResult`. Its `data` and `meta` properties contain the current page and normalized cursor metadata. Use `hasNextPage()`, `hasPrevPage()`, `nextCursor()`, `prevCursor()`, and `perPage()` to inspect the page. The result is countable and iterable.

```php
$cursor = null;
do {
    $query = $cursor === null ? [] : ['cursor' => $cursor];
    $page = $bunce->V1->Customers->list($query);

    foreach ($page as $customer) {
        // Process the customer.
    }

    $cursor = $page->hasNextPage() ? $page->nextCursor() : null;
} while ($cursor !== null);
```

### BunceBulkResult

Bulk attribute updates return a `BunceBulkResult`. Its `saved` property contains saved rows; `errors` maps failed row indexes to messages. Check `hasErrors()` even when the API request succeeds.

```php
$result = $bunce->V1->Attributes->setCustomerValues($values);

if ($result->hasErrors()) {
    foreach ($result->errors as $row => $message) {
        // Handle the failed row.
    }
}
```

### Exception classes

All classes live in `trybunce\Bunce\Exceptions`.

| Class | Status | Thrown when | Extra methods |
| --- | --- | --- | --- |
| `BunceException` | - | Base class of every SDK exception | - |
| `BunceConfigurationException` | - | The client options are invalid, such as a missing secret key | - |
| `BunceInvalidArgumentException` | - | A method argument is unsafe to send, such as an empty ID | - |
| `BunceApiException` | any other error status | The API answers with an error status that has no class of its own, such as 405 or 409 | `getStatusCode()`, `getErrors()`, `getResponseBody()`, `getRawBody()` |
| `BunceBadRequestException` | 400 | The request is malformed | Same as `BunceApiException` |
| `BunceAuthenticationException` | 401 | The secret key is missing or wrong | Same as `BunceApiException` |
| `BunceNotFoundException` | 404 | The route or the resource does not exist | Same as `BunceApiException` |
| `BunceValidationException` | 422 | The payload failed validation | Same as `BunceApiException` |
| `BunceRateLimitException` | 429 | Too many requests | Same as `BunceApiException`, plus `getRetryAfter()` (seconds, or `null`) |
| `BunceServerException` | 500-599 | The server or a proxy failed | Same as `BunceApiException` |
| `BunceTransportException` | - | No complete HTTP response arrived | - |

`BunceApiException` and its subclasses extend `BunceException`, as do the three classes without a status.

## Things to Know

See the [Bunce API guide](https://developers.bunce.so/guide/introduction) for API conventions.

- **One unique customer identifier per company.** Bunce keeps one unique identifier for customers: either the email or the `customer_id`. You set which one on the Settings page of the dashboard. In a customer object, `customer_id` is required when `email` is absent, and `email` is required when `customer_id` is absent.
- **Customer objects upsert the customer.** A customer object in a broadcast send (`Broadcasts->sendEmail()`, `sendSms()`, `sendPushNotification()` or `sendWhatsapp()`) or in `Segments->addCustomers()` creates the customer, or updates it when the email or `customer_id` already exists.
- **Timestamps are UTC.** Timestamp values, such as event parameters and attribute values of the `timestamp` type, must use `YYYY-MM-DDTHH:MM:SSZ`, for example `2026-11-30T09:30:00Z`. Bunce skips values in any other format.
- **Phone numbers use the international format.** Write phone numbers with the country code, for example `+2348100000000`.
- **Sends use your plan quota or wallet balance.** Transactional sends, and event triggers that start automations, use your plan quota or wallet balance. When it is too low, the call fails with an API error. Top up the wallet or upgrade the plan in the dashboard.
- **Some failures are partial.** `Customers->bulkCreate()` answers a rejected batch with a 422, which throws a `BunceValidationException`; read the failed rows from `getErrors()`. `Attributes->setCustomerValues()` answers HTTP 200 even when some rows fail, so it returns a `BunceBulkResult`: check `hasErrors()` and read `errors`.
- **Empty arrays encode as `[]`.** PHP encodes an empty array as a JSON list, not an object. Where Bunce needs an empty object, pass `new \stdClass()`. The SDK already does this for the calls that need it: `Events->trigger()` with an empty payload sends `{}`, `Segments->addAllCustomers()` sends `{}`, and an empty `variables` array sends `{}` in `Messaging->sendEmail()`, `sendSms()` and `sendWhatsapp()` and in every `Broadcasts` send (`sendEmail()`, `sendSms()`, `sendPushNotification()` and `sendWhatsapp()`).

## Coming from @bunce/node

The method names follow the [`@bunce/node`](https://github.com/trybunce/bunce-node) SDK, so a call carries over with two changes. The resource moves from `bunce.customers` to `$bunce->V1->Customers`, and the payload is a PHP array. `@bunce/node` resolves to the raw axios response, so you read `response.data.data`. A PHP method returns that `data` for you, or a `bool` or a result object.

| `@bunce/node` | PHP | PHP returns |
| --- | --- | --- |
| `new Bunce(apiKey, { baseURL, timeout })` | `new Bunce(['authentication' => ['secretKey' => $key], 'clientOptions' => ['baseUrl' => $url, 'timeout' => 30]])` | `Bunce` (the `timeout` is in seconds) |
| `bunce.customers.create(customer)` | `$bunce->V1->Customers->create($customer)` | `array` |
| `bunce.customers.bulkCreate({ customers })` | `$bunce->V1->Customers->bulkCreate($customers)` | `array` (a `list` of customers) |
| `bunce.customers.list(query)` | `$bunce->V1->Customers->list($query)` | `BuncePaginatedResult` |
| `bunce.customers.get(id)` | `$bunce->V1->Customers->get($id)` | `array` |
| `bunce.customers.update(id, customer)` | `$bunce->V1->Customers->update($id, $customer)` | `bool` |
| `bunce.customers.bulkUpdate({ customers })` | `$bunce->V1->Customers->bulkUpdate($customers)` | `array` |
| `bunce.customers.createDevices(id, { devices })` | `$bunce->V1->Customers->createDevices($id, $devices)` | `array` |
| `bunce.customers.getDevices(id)` | `$bunce->V1->Customers->getDevices($id)` | `array` |
| `bunce.customers.updateDevice(id, device)` | `$bunce->V1->Customers->updateDevice($id, $device)` | `array` |
| `bunce.events.create(event)` | `$bunce->V1->Events->create($event)` | `array` |
| `bunce.events.get(id)` | `$bunce->V1->Events->get($id)` | `array` |
| `bunce.events.list(query)` | `$bunce->V1->Events->list($query)` | `BuncePaginatedResult` |
| `bunce.events.trigger({ event_id, payload })` | `$bunce->V1->Events->trigger($eventId, $payload)` | `bool` |
| `bunce.events.delete(id)` | `$bunce->V1->Events->delete($id)` | `bool` |
| `bunce.messaging.createTemplate(template)` | `$bunce->V1->Messaging->createTemplate($template)` | `array` |
| `bunce.messaging.listTemplates(query)` | `$bunce->V1->Messaging->listTemplates($query)` | `BuncePaginatedResult` |
| `bunce.messaging.getTemplate(id)` | `$bunce->V1->Messaging->getTemplate($id)` | `array` |
| `bunce.messaging.sendEmail(email)` | `$bunce->V1->Messaging->sendEmail($email)` | `bool` |
| `bunce.messaging.sendSms(sms)` | `$bunce->V1->Messaging->sendSms($sms)` | `bool` |
| `bunce.messaging.sendPushNotification(notification)` | `$bunce->V1->Messaging->sendPushNotification($notification)` | `bool` |
| `bunce.messaging.sendWhatsapp(message)` | `$bunce->V1->Messaging->sendWhatsapp($message)` | `bool` |
| `bunce.messaging.list(query)` | `$bunce->V1->Messaging->list($query)` | `BuncePaginatedResult` |
| `bunce.messaging.get(id)` | `$bunce->V1->Messaging->get($id)` | `array` |
| `bunce.segments.create(segment)` | `$bunce->V1->Segments->create($segment)` | `array` |
| `bunce.segments.list(query)` | `$bunce->V1->Segments->list($query)` | `array` (page-based, no cursor) |
| `bunce.segments.get(id)` | `$bunce->V1->Segments->get($id)` | `array` |
| `bunce.segments.update(id, segment)` | `$bunce->V1->Segments->update($id, $segment)` | `array` |
| `bunce.segments.addCustomers(id, { customers })` | `$bunce->V1->Segments->addCustomers($id, $customers)` | `bool` |
| `bunce.segments.addAllCustomers(id)` | `$bunce->V1->Segments->addAllCustomers($id)` | `bool` |
| `bunce.segments.removeCustomers(id, { customers })` | `$bunce->V1->Segments->removeCustomers($id, $customers)` | `bool` |

Differences to know about:

- **Template paths.** The `@bunce/node` `listTemplates()` and `getTemplate()` call `/transactions/templates`, which does not exist: the API answers 404. The PHP SDK uses `/messaging/transactional/templates` for `createTemplate()`, `listTemplates()` and `getTemplate()`.
- **Return values.** The PHP methods return the `data` of the response (an `array`), a `bool`, or a result object (`BuncePaginatedResult`, `BunceBulkResult`). They never return the raw HTTP response.
- **Wrapper keys.** Where `@bunce/node` takes `{ customers }`, `{ devices }` or `{ event_id, payload }`, the PHP method takes the list itself, or the ID and the payload as separate arguments, and builds the wrapper for you.
- **Errors.** An error status throws a typed `Bunce*Exception`, where axios throws its own error. See [Error handling](#error-handling).
- **PHP only.** `@bunce/node` has no Attributes, Broadcasts or Webhooks. The PHP SDK adds the `Attributes` and `Broadcasts` resources and the `BunceWebhooks` helper.

## Contributing

Contributions are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) before you open a pull request. This project follows its [Code of Conduct](CODE_OF_CONDUCT.md). To report a security issue, see [SECURITY.md](SECURITY.md).

## License

Released under the MIT License. See [LICENSE](LICENSE).
