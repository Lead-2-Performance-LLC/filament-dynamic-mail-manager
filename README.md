# Filament Dynamic Mail Manager

Filament Dynamic Mail Manager is a Filament plugin that allows you to manage mailer configurations in the database in addition to those defined in the Laravel configuration. 

This enables sending emails using dynamic configurations tied, for example, to a user or an entity.

![Relation Manager screenshot](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_4.png)

Documentation is available [HERE](https://julienboyer.re/plugins/filament-dyn-mail-manager/readme)

## Installation

Before use `composer` to install this package you need to add this package to your `composer.json` file :

```json
{
    "repositories": [
        {
            "type": "composer",
            "url": "https://filament-dyn-mail-manager.composer.sh"
        }
    ]
}
```

Once the repository has been added to your `composer.json` file, you can install this package via `composer require` command:

To install the plugin, you can use Composer:

```bash
composer require yebor974/filament-dyn-mail-manager
```

You will be prompted to provide your username and password:

```bash
Loading composer repositories with package information
Authentication required (filament-dyn-mail-manager.composer.sh):
Username: [licensee-email]
Password: [license-key]
```

The username will be your email address and the password will be equal to your license key,
followed by a colon (:), followed by the domain you are activating. For example:

```bash
Loading composer repositories with package information
Authentication required (filament-dyn-mail-manager.composer.sh):
Username: your_email@domain.tld
Password: 8c21df8f-6273-4932-b4ba-8bcc723ef500:domain.tld
```

## Settings

- You can publish the config file with:

```bash
php artisan vendor:publish --tag="filament-dyn-mail-manager-config"
```

In config file, you have some default mailers, you can restrict or add mailers with default config keys like this :
```php
'smtp' => [
    'transport' => 'smtp',
    'url' => null,
    'host' => null,
    'port' => null,
    'encryption' => null,
    'username' => null,
    'password' => null,
    'timeout' => null,
    'local_domain' => null,
]
```

> To use some mailers you have to install some packages like `symfony/mailgun-mailer` `symfony/http-client` for mailgun.
> Please refer to the [Laravel Mail documentation](https://laravel.com/docs/11.x/mail#driver-prerequisites).


- You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="filament-dyn-mail-manager-migrations"
php artisan migrate
```

> By default, `DynMailManagerMailer` Model is used. You can defined yours in config file.

Optionally, you can publish translations files with:

```bash
php artisan vendor:publish --tag="filament-dyn-mail-manager-translations"
```

## Usage

1. Register plugin on your(s) panel(s) (this step is optionnal):
```php
use Yebor974\FilamentDynMailManager\DynMailManagerPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            DynMailManagerPlugin::make()
        ])
}
```

2. Implement the `DynMailManagerMailableContract` on your mailable Model and implements methods. Example with an Entity model :
```php
use Yebor974\FilamentDynMailManager\Contracts\DynMailManagerMailableContract;

class Entity extends Model implements DynMailManagerMailableContract
{
    ...
}
```

You can use default `HasDynMailManagerMailers` trait on your mailable Model;
```php
use Yebor974\FilamentDynMailManager\Contracts\DynMailManagerMailableContract;
use Yebor974\FilamentDynMailManager\Traits\HasDynMailManagerMailers;

class Entity extends Model implements DynMailManagerMailableContract
{
    use HasDynMailManagerMailers;
}
```
Or you can define the needed relation `dynMailManagerMailers` function:

```php
use Yebor974\FilamentDynMailManager\Contracts\DynMailManagerMailableContract;
use Yebor974\FilamentDynMailManager\Traits\HasDynMailManagerMailers;

class Entity extends Model implements DynMailManagerMailableContract
{
    use HasDynMailManagerMailers;
    
    public function dynMailManagerMailers(): MorphMany
    {
        return $this->morphMany(
            config('filament-dyn-mail-manager.models.dynMailManagerMailer'),
            'mailable'
        );
    }
}
```

3. On you mailable model resource, you can add the default relation manager to manage custom mailers :
```php
use Yebor974\FilamentDynMailManager\Resources\MailableResource\RelationManagers\DynMailManagerDriversRelationManager;

public static function getRelations(): array
{
    return [
        //...
        DynMailManagerDriversRelationManager::make()
    ];
}
```
> Each created configuration generates a slug that must be used when calling the method to send an email.

### Send email

You have all the Laravel mail system. For example you can :

- Send from notification system on specific mailer by defining the mailer slug on notification :
```php
public function toMail(object $notifiable): MailMessage
{
    return (new MailMessage)
        ->mailer('{YOUR_SLUG_MAILER}')
        //...
}
```

Example:
```php
use Illuminate\Support\HtmlString;
use Yebor974\FilamentDynMailManager\Models\DynMailManagerMailer

class ExampleNotification extends Notification implements ShouldQueue
{
    use Queueable;
    
    public function __construct(protected DynMailManagerMailer $mailer)
    {
        $this->afterCommit();
    }
        
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->mailer($this->mailer->slug)
            //...
    }
    
    //...
}
```

- Send from mail system by defining the slug mailer too :
```php
use Illuminate\Support\Facades\Mail;

Mail::mailer('{YOUR_SLUG_MAILER}')->send(...);
```

> if slug is not found in database, the `MailManager` will try to find config on laravel mails config file.

## Changelog

Please see [CHANGELOG](https://changelog.anystack.sh/filament-dyn-mail-manager) for more information on what has changed recently.

## Security Vulnerabilities / Support

If you discover any security related issues or need support, please email me at contact@julienboyer.re

## License Options

We offer three types of licenses for our plugin:

1. **Annual Single Project License**: Access to all features, updates, and support for one year, activatable on three environments (local, staging, production).
2. **Annual Unlimited Projects License**: Access to all features, updates, and support for one year, with unlimited environment activations.
3. **Unlimited Access License**: Lifetime access to all features, updates, and support, with unlimited environment activations.

For detailed terms and conditions, please see [License Options](https://julienboyer.re/plugins/filament-dyn-mail-manager/license).

## Screenshots

- Mailers relation on an entity resource

![Relation Manager screenshot](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_4.png)

> you can test your mailer with the action table button `Send Test Email Action`
> 
![Test email mailer action](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_5.png)

- Creation of mailgun configuration

![creation screenshot](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_1.png)
![creation mailgun screenshot](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_3.png)
![creation mailgun values screenshot](https://julienboyer.re/assets/github/filament-dyn-mail-manager/screenshot_2.png)

> No-reply values are not mandatory

