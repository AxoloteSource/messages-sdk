# Messages SDK

SDK para la integración con el servicio de mensajería AxMessages de Axolote Source. Esta librería facilita el envío de mensajes de WhatsApp, SMS, correos electrónicos y notificaciones push, así como la lectura de mensajes entrantes de WhatsApp, desde aplicaciones Laravel.

## Índice

- [Instalación](#instalación)
- [Configuración](#configuración)
  - [Variables de Configuración](#variables-de-configuración)
- [Uso](#uso)
  - [Enviar WhatsApp con Plantilla](#enviar-whatsapp-con-plantilla)
  - [Enviar Correo Electrónico con Plantilla](#enviar-correo-electrónico-con-plantilla)
  - [Enviar SMS](#enviar-sms)
  - [Enviar Notificación Push](#enviar-notificación-push)
  - [Mostrar Notificación Push](#mostrar-notificación-push)
  - [Crear Notificación Push](#crear-notificación-push)
  - [Actualizar Notificación Push](#actualizar-notificación-push)
  - [Eliminar Notificación Push](#eliminar-notificación-push)
  - [Mensajes entrantes de WhatsApp](#mensajes-entrantes-de-whatsapp)
  - [Drivers](#drivers)
  - [Providers](#providers)
- [Pruebas (Mocking)](#pruebas-mocking)
- [Depuración](#depuración)

## Instalación

Puedes instalar el paquete a través de Composer:

```bash
composer require axolote-source/messages-sdk
```

## Configuración

Para utilizar este SDK en Laravel, puedes publicar el archivo de configuración:

```bash
php artisan vendor:publish --provider="AxoloteSource\MessagesSdk\AxMessagesServiceProvider" --tag="config"
```

Esto creará un archivo `config/axMessages.php`. También puedes configurar las variables de entorno en tu archivo `.env`:

```env
AXMESSAGES_URL=https://api.ejemplo.com
AXMESSAGES_TOKEN=tu-token-aqui
AXMESSAGES_DEBUG=false
AXMESSAGES_DISABLED=false
```

### Variables de Configuración

- `AXMESSAGES_URL`: La URL base del servicio de mensajería.
- `AXMESSAGES_TOKEN`: Tu token de autenticación.
- `AXMESSAGES_DEBUG`: (Opcional) Habilita el modo de depuración (logs detallados).
- `AXMESSAGES_DISABLED`: (Opcional) Desactiva el servicio globalmente.

## Uso

La clase principal `AxoloteSource\MessagesSdk\AxMessages` proporciona métodos estáticos para interactuar con los servicios.

### Enviar WhatsApp con Plantilla

Puedes enviar un mensaje de WhatsApp utilizando una plantilla predefinida:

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
    // El mensaje se envió correctamente
    echo $response->id;
}
```

También puedes usar la instancia fluida:

```php
$response = AxMessages::sendWhatsapp()
    ->template($to, $templateName, $variables);
```

### Enviar Correo Electrónico con Plantilla

Para enviar correos electrónicos, utiliza el método `sendEmailTemplate`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$data = [
    'to' => 'user@example.com',
    'subject' => 'Bienvenida',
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

O mediante la instancia:

```php
$response = AxMessages::sendEmail()->template($data);
```

### Enviar SMS

Para enviar un SMS de texto plano, utiliza el método `sms()`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$response = AxMessages::sms()->send('+5213121234567', 'Tu código de verificación es 483921');

if ($response) {
    // Mensaje enviado correctamente
    echo $response->id;
}
```

### Enviar Notificación Push

Para enviar una notificación push, utiliza el método `pushNotification()` que retorna una instancia de `SendPushNotification`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$userListId = 'user-list-456';
$pushNotificationId = 'push-notification-123';

$response = AxMessages::pushNotification()->send($userListId, $pushNotificationId);

if ($response) {
    // La notificación push se envió correctamente
    echo $response->id;
}
```

### Mostrar Notificación Push

También puedes consultar los detalles de una notificación push previamente enviada:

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

### Crear Notificación Push

Para crear una nueva notificación push, utiliza el método `create`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$pushNotification = AxMessages::pushNotification()->create(
    title: 'Título de la Notificación',
    body: 'Contenido del cuerpo de la notificación',
    data: ['key' => 'value'] // opcional
);

if ($pushNotification) {
    echo $pushNotification->id;
    echo $pushNotification->title;
    echo $pushNotification->body;
    echo $pushNotification->statusName;
}
```

### Actualizar Notificación Push

Para actualizar una notificación push existente, utiliza el método `update`. El `id` es requerido, mientras que `title`, `body` y `data` son opcionales:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$pushNotification = AxMessages::pushNotification()->update(
    id: '1',
    title: 'Título Actualizado', // opcional
    body: 'Contenido actualizado', // opcional
    data: ['key' => 'value'] // opcional
);

if ($pushNotification) {
    echo $pushNotification->id;
    echo $pushNotification->title;
    echo $pushNotification->body;
}
```

### Eliminar Notificación Push

Para eliminar una notificación push, utiliza el método `destroy`:

```php
use AxoloteSource\MessagesSdk\AxMessages;

$success = AxMessages::pushNotification()->destroy('1');

if ($success) {
    // La notificación push se eliminó correctamente
}
```

### Mensajes entrantes de WhatsApp

Para leer los mensajes entrantes de WhatsApp (contactos y mensajes), utiliza el método `incoming()` que retorna una instancia de `Incoming`:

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

También puedes consultar un contacto por su id:

```php
$contact = AxMessages::incoming()->showContact('1');

if ($contact) {
    echo $contact->name;
    echo $contact->messagesCount;
}
```

Para listar los mensajes de un contacto:

```php
$messages = AxMessages::incoming()->listMessages('1');

foreach ($messages as $message) {
    echo $message->waMessageId;
    echo $message->type;
    echo $message->text;
    echo $message->waTimestamp;
}
```

Y un mensaje por su id:

```php
$message = AxMessages::incoming()->showMessage('1');

if ($message) {
    echo $message->text;
}
```

Puedes verificar si la última operación falló:

```php
$incoming = AxMessages::incoming();
$contacts = $incoming->listContacts();

if ($incoming->hasError()) {
    $error = $incoming->getError();
    echo $error['message'];
}
```

### Drivers

Administra los drivers de mensajería con `AxMessages::drivers()`:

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

Administra los proveedores de mensajería con sus canales y configuración mediante `AxMessages::providers()`:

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

## Pruebas (Mocking)

El SDK incluye una funcionalidad para simular el envío de mensajes en entornos de prueba, evitando realizar peticiones reales.

```php
use AxoloteSource\MessagesSdk\AxMessages;

// Activar el modo fake
AxMessages::fake();

// Estas llamadas no realizarán peticiones reales
AxMessages::sendWhatsappTemplate('...', '...');

// Verificar si se está usando el modo fake
if (AxMessages::isFake()) {
    // ...
}
```

## Depuración

Puedes activar manualmente el modo de depuración para obtener más información en los logs en caso de error:

```php
AxMessages::sendWhatsapp()->activeDebugMode()->template(...);
```
