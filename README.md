# Messages SDK

SDK for integration with the AxMessages messaging service from Axolote Source. This library facilitates sending WhatsApp messages, SMS, emails, and push notifications, as well as reading inbound WhatsApp messages, from Laravel applications.

## Table of Contents

- [Installation](#installation)
- [Configuration](#configuration)
  - [Configuration Variables](#configuration-variables)
- [Usage](#usage)
  - [Send WhatsApp with Template](#send-whatsapp-with-template)
  - [Send Email with Template](#send-email-with-template)
  - [Send SMS](#send-sms)
  - [Send Push Notification](#send-push-notification)
  - [Show Push Notification](#show-push-notification)
  - [Create Push Notification](#create-push-notification)
  - [Update Push Notification](#update-push-notification)
  - [Delete Push Notification](#delete-push-notification)
  - [Incoming WhatsApp Messages](#incoming-whatsapp-messages)
  - [Drivers](#drivers)
  - [Providers](#providers)
- [Testing (Mocking)](#testing-mocking)
- [Debugging](#debugging)

## Installation

You can install the package via Composer:

```bash
composer require axolote-source/messages-sdk
```

## Configuration

To use this SDK in Laravel, you can publish the configuration file:

```bash
php artisan vendor:publish --provider="AxoloteSource\MessagesSdk\AxMessagesServiceProvider" --tag="config"
```

This will create a `config/axMessages.php` file. You can also configure the environment variables in your `.env` file:

```env
AXMESSAGES_URL=https://api.ejemplo.com
AXMESSAGES_TOKEN=your-token-here
AXMESSAGES_DEBUG=false
AXMESSAGES_DISABLED=false
```

### Configuration Variables

- `AXMESSAGES_URL`: The base URL of the messaging service.
- `AXMESSAGES_TOKEN`: Your authentication token.
- `AXMESSAGES_DEBUG`: (Optional) Enables debug mode (detailed logs).
- `AXMESSAGES_DISABLED`: (Optional) Disables the service globally.

## Usage

The main class `AxoloteSource\MessagesSdk\AxMessages` provides static methods to interact with the services.

### Send WhatsApp with Template

You can send a WhatsApp message using a predefined template:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$to = '521234567890';
$templateName = 'welcome_message';
$variables = [
    [
        'key' => 'user',
        'type' => 'text',
        'value' => 'John Doe',
    ],
]

$response = AxMessages::sendWhatsappTemplate($to, $templateName, $variables);

if ($response) {
    // Message sent successfully
    echo $response->id;
}
```

You can also use the fluid instance:

```php
$response = AxMessages::sendWhatsapp()
    ->template($to, $templateName, $variables);
```

### Send Email with Template

To send emails, use the `sendEmailTemplate` method:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$data = [
    'to' => 'user@example.com',
    'subject' => 'Welcome',
    'template' => 'welcome_email',
    'params' => [
        [
            'key' => 'name',
            'value' => 'John Doe'
        ]
    ]
];

$response = AxMessages::sendEmailTemplate($data);
```

Or through the instance:

```php
$response = AxMessages::sendEmail()->template($data);
```

### Send SMS

To send a plain text SMS, use the `sms()` method:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$response = AxMessages::sms()->send('+5213121234567', 'Your verification code is 483921');

if ($response) {
    // Message sent successfully
    echo $response->id;
}
```

### Send Push Notification

To send a push notification, use the `pushNotification()` method which returns a `SendPushNotification` instance:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$userListId = 'user-list-456';
$pushNotificationId = 'push-notification-123';

$response = AxMessages::pushNotification()->send($userListId, $pushNotificationId);

if ($response) {
    // Push notification sent successfully
    echo $response->id;
}
```

### Show Push Notification

You can also retrieve the details of a previously sent push notification:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$pushNotification = AxMessages::pushNotification()->show('1');

if ($pushNotification) {
    echo $pushNotification->title;
    echo $pushNotification->body;
    echo $pushNotification->statusName;
    echo $pushNotification->totalDevices;
    echo $pushNotification->successCount;
    echo $pushNotification->failureCount;
}
```

### Create Push Notification

To create a new push notification, use the `create` method:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$pushNotification = AxMessages::pushNotification()->create(
    title: 'Notification Title',
    body: 'Notification body content',
    data: ['key' => 'value'] // optional
);

if ($pushNotification) {
    echo $pushNotification->id;
    echo $pushNotification->title;
    echo $pushNotification->body;
    echo $pushNotification->statusName;
}
```

### Update Push Notification

To update an existing push notification, use the `update` method. The `id` is required, while `title`, `body`, and `data` are optional:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$pushNotification = AxMessages::pushNotification()->update(
    id: '1',
    title: 'Updated Title', // optional
    body: 'Updated body content', // optional
    data: ['key' => 'value'] // optional
);

if ($pushNotification) {
    echo $pushNotification->id;
    echo $pushNotification->title;
    echo $pushNotification->body;
}
```

### Delete Push Notification

To delete a push notification, use the `destroy` method:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$success = AxMessages::pushNotification()->destroy('1');

if ($success) {
    // Push notification deleted successfully
}
```

### Incoming WhatsApp Messages

To read inbound WhatsApp messages (contacts and messages), use the `incoming()` method which returns an `Incoming` instance:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$contacts = AxMessages::incoming()->listContacts();

foreach ($contacts as $contact) {
    echo $contact->id;
    echo $contact->phone;
    echo $contact->name;
    echo $contact->lastMessageText;
    echo $contact->unreadCount;
}
```

You can also retrieve a single contact by its id:

```php
$contact = AxMessages::incoming()->showContact('1');

if ($contact) {
    echo $contact->name;
    echo $contact->messagesCount;
}
```

To list the messages of a contact:

```php
$messages = AxMessages::incoming()->listMessages('1');

foreach ($messages as $message) {
    echo $message->waMessageId;
    echo $message->type;
    echo $message->text;
    echo $message->waTimestamp;
}
```

And a single message by its id:

```php
$message = AxMessages::incoming()->showMessage('1');

if ($message) {
    echo $message->text;
}
```

You can check if the last operation failed:

```php
$incoming = AxMessages::incoming();
$contacts = $incoming->listContacts();

if ($incoming->hasError()) {
    $error = $incoming->getError();
    echo $error['message'];
}
```

### Drivers

Manage the messaging drivers with `AxMessages::drivers()`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$drivers = AxMessages::drivers()->list();

foreach ($drivers as $driver) {
    echo $driver->id;
    echo $driver->name;
    echo $driver->configKey;
}

$driver = AxMessages::drivers()->show(1);

$created = AxMessages::drivers()->create('Custom Driver', 'custom.driver');
$updated = AxMessages::drivers()->update(1, 'Updated Driver', 'updated.driver');
$deleted = AxMessages::drivers()->destroy(1);
```

### Providers

Manage the messaging providers with their channels and configuration through `AxMessages::providers()`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$providers = AxMessages::providers()->list();

foreach ($providers as $provider) {
    echo $provider->id;
    echo $provider->name;

    foreach ($provider->channels as $channel) {
        echo $channel['name'];
    }

    if ($provider->providerConfig) {
        echo $provider->providerConfig->name;
        echo $provider->providerConfig->driverName;
    }
}

$provider = AxMessages::providers()->show('provider-uuid');

$created = AxMessages::providers()->create(
    name: 'Custom Provider',
    channelIds: [1],
    providerConfig: [
        'name' => 'Custom Provider Config',
        'driver_id' => 2,
        'active' => true,
        'default' => true,
        'config' => ['api' => 'https://example.test'],
    ],
);

$updated = AxMessages::providers()->update(
    id: 'provider-uuid',
    name: 'Updated Provider',
    channelIds: [1, 2],
    providerConfig: [
        'name' => 'Updated Provider Config',
        'driver_id' => 2,
        'active' => true,
        'default' => true,
        'config' => ['api' => 'https://example.test'],
    ],
);

$deleted = AxMessages::providers()->destroy('provider-uuid');
```

## Testing (Mocking)

The SDK includes functionality to simulate message sending in testing environments, avoiding real requests.

```php
use AxoloteSource\MessagesSdk\AxMessages;

// Activate fake mode
AxMessages::fake();

// These calls will not make real requests
AxMessages::sendWhatsappTemplate('...', '...');

// Verify if fake mode is being used
if (AxMessages::isFake()) {
    // ...
}
```

## Debugging

You can manually activate debug mode to get more information in the logs in case of an error:

```php
AxMessages::sendWhatsapp()->activeDebugMode()->template(...);
```
