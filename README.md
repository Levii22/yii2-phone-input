This fork is made to use latest `intl-tel-input` and `libphonenumber-for-php`
================================================================================
In the original project, some validations are failing due to outdated `intl-tel-input` and `libphonenumber` metadata.

This extension uses 2 libraries:

- [A JavaScript library for entering and validating international telephone numbers](https://github.com/jackocnr/intl-tel-input) (`^29.0` via `npm-asset/intl-tel-input`)
- [PHP version of Google's phone number handling library](https://github.com/giggsey/libphonenumber-for-php) (`^9.0`)

Demo & options documentation: [https://intl-tel-input.com](https://intl-tel-input.com).

## Requirements

- PHP >= 8.1
- Yii2 (`yiisoft/yii2 >= 2.0.1`)
- `https://asset-packagist.org` repository configured in your root `composer.json`

## Installation

Add the VCS repository and `asset-packagist.org` to your `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/Levii22/yii2-phone-input.git"
    },
    {
        "type": "composer",
        "url": "https://asset-packagist.org"
    }
]
```

Then require the extension:

```bash
composer require "borales/yii2-phone-input:^1.0"
```

## Usage

![Phone input](screenshot.png "Phone input")

Using as an `ActiveField` widget with preferred countries ordered at the top:

```php
use borales\extensions\phoneInput\PhoneInput;

echo $form->field($model, 'phone_number')->widget(PhoneInput::class, [
    'jsOptions' => [
        'countryOrder' => ['no', 'pl', 'ua'],
    ],
]);
```

Using as a simple widget with a limited countries list:

```php
use borales\extensions\phoneInput\PhoneInput;

echo PhoneInput::widget([
    'name' => 'phone_number',
    'jsOptions' => [
        'allowNumberExtensions' => true,
        'onlyCountries' => ['no', 'pl', 'ua'],
    ],
]);
```

Using phone validator in a model (validates the correct country code and phone format):

```php
namespace frontend\models;

use borales\extensions\phoneInput\PhoneInputValidator;

class Company extends Model
{
    public $phone;

    public function rules()
    {
        return [
            [['phone'], 'string'],
            [['phone'], PhoneInputValidator::className()],
        ];
    }
}
```

or if you need to validate phones of some countries:

```php
namespace frontend\models;

use borales\extensions\phoneInput\PhoneInputValidator;

class Company extends Model
{
    public $phone;

    public function rules()
    {
        return [
            [['phone'], 'string'],
            // [['phone'], PhoneInputValidator::className(), 'region' => 'UA'],
            [['phone'], PhoneInputValidator::className(), 'region' => ['PL', 'UA']],
        ];
    }
}
```

Using phone behavior in a model (auto-formats phone string to the required phone format):

```php
namespace frontend\models;

use borales\extensions\phoneInput\PhoneInputBehavior;

class Company extends Model
{
    public $phone;

    public function behaviors()
    {
        return [
            'phoneInput' => PhoneInputBehavior::className(),
        ];
    }
}
```

You can also thanks to this behavior save to database country code of the phone number. Just add your attribute as
 `countryCodeAttribute` and it'll be inserted into database with the phone number.


```php
namespace frontend\models;

use borales\extensions\phoneInput\PhoneInputBehavior;

class Company extends Model
{
    public $phone;
    public $countryCode;

    public function behaviors()
    {
        return [
            [
                'class' => PhoneInputBehavior::className(),
                'countryCodeAttribute' => 'countryCode',
            ],
        ];
    }
}
```

> Note: In `intl-tel-input` v29, `nationalMode` was replaced by `numberDisplayFormat` (`"E164"`, `"INTERNATIONAL"`, or `"NATIONAL"`). See [CHANGELOG.md](CHANGELOG.md) for all v1.0.0 breaking changes.
