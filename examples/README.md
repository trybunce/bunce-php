# Examples

Runnable scripts for the Bunce PHP SDK. Each file calls one method. Most of them read their secret key through `bootstrap.php`.

## Run an example

1. Install the dependencies from the repository root with `composer install`.
2. Set your secret key and run a file:

```bash
BUNCE_SECRET_KEY=your_secret_key php examples/customers/get.php
```

These scripts send real requests to the Bunce API with your key. The create, update, delete and send examples change data or send messages, and sends use your plan quota or wallet balance. Replace the placeholder IDs, such as `0000` and `event-id`, with IDs from your own account first, and use an account you can test against.

`bootstrap.php` builds the `Bunce` client from `BUNCE_SECRET_KEY` and throws a `BunceConfigurationException` when the variable is not set. `webhooks/parse.php` needs no key: serve it from a web server and point a test webhook at it.

## Index

- [`bootstrap.php`](bootstrap.php): builds the client the other examples use.
- [`error-handling.php`](error-handling.php): catches each exception class, most specific first.

### Customers

- [`customers/bulkCreate.php`](customers/bulkCreate.php)
- [`customers/bulkUpdate.php`](customers/bulkUpdate.php)
- [`customers/create.php`](customers/create.php)
- [`customers/createDevices.php`](customers/createDevices.php)
- [`customers/get.php`](customers/get.php)
- [`customers/getDevices.php`](customers/getDevices.php)
- [`customers/list.php`](customers/list.php)
- [`customers/update.php`](customers/update.php)
- [`customers/updateDevice.php`](customers/updateDevice.php)

### Events

- [`events/create.php`](events/create.php)
- [`events/delete.php`](events/delete.php)
- [`events/get.php`](events/get.php)
- [`events/list.php`](events/list.php)
- [`events/trigger.php`](events/trigger.php)

### Messaging

- [`messaging/createTemplate.php`](messaging/createTemplate.php)
- [`messaging/get.php`](messaging/get.php)
- [`messaging/getTemplate.php`](messaging/getTemplate.php)
- [`messaging/list.php`](messaging/list.php)
- [`messaging/listTemplates.php`](messaging/listTemplates.php)
- [`messaging/sendEmail.php`](messaging/sendEmail.php)
- [`messaging/sendPushNotification.php`](messaging/sendPushNotification.php)
- [`messaging/sendSms.php`](messaging/sendSms.php)
- [`messaging/sendWhatsapp.php`](messaging/sendWhatsapp.php)

### Segments

- [`segments/addAllCustomers.php`](segments/addAllCustomers.php)
- [`segments/addCustomers.php`](segments/addCustomers.php)
- [`segments/create.php`](segments/create.php)
- [`segments/get.php`](segments/get.php)
- [`segments/list.php`](segments/list.php)
- [`segments/removeCustomers.php`](segments/removeCustomers.php)
- [`segments/update.php`](segments/update.php)

### Attributes

- [`attributes/create.php`](attributes/create.php)
- [`attributes/delete.php`](attributes/delete.php)
- [`attributes/list.php`](attributes/list.php)
- [`attributes/setCustomerValues.php`](attributes/setCustomerValues.php)
- [`attributes/update.php`](attributes/update.php)

### Broadcasts

- [`broadcasts/get.php`](broadcasts/get.php)
- [`broadcasts/list.php`](broadcasts/list.php)
- [`broadcasts/listLogs.php`](broadcasts/listLogs.php)
- [`broadcasts/sendEmail.php`](broadcasts/sendEmail.php)
- [`broadcasts/sendPushNotification.php`](broadcasts/sendPushNotification.php)
- [`broadcasts/sendSms.php`](broadcasts/sendSms.php)
- [`broadcasts/sendWhatsapp.php`](broadcasts/sendWhatsapp.php)

### Webhooks

- [`webhooks/parse.php`](webhooks/parse.php)
