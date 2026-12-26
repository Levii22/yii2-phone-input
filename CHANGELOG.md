# CHANGELOG

## 1.0.1 (December 26, 2026)

- Renamed Composer package from `borales/yii2-phone-input` to `levii22/yii2-phone-input` (with `"replace": { "borales/yii2-phone-input": "self.version" }`) for Packagist publishing. PHP namespace `borales\extensions\phoneInput` remains unchanged.

## 1.0.0 (December 26, 2026)

### Breaking Changes

- **PHP >= 8.1 required** (needed for native PHP enums in `libphonenumber` v9).
- **Upgraded `giggsey/libphonenumber-for-php` from `^8` to `^9.0`**:
  - `PhoneNumberFormat` and `PhoneNumberType` are now backed PHP enums instead of integer constants (`PhoneNumberFormat::E164` / `PhoneNumberType::MOBILE` syntax continues to work; legacy integer values remain accepted by `PhoneInputBehavior` and `PhoneInputValidator`).
- **Upgraded `intl-tel-input` from v18 to `^29.0` (`npm-asset/intl-tel-input`)**:
  - Switched Composer dependency from `jackocnr/intl-tel-input` to `npm-asset/intl-tel-input` (requires `https://asset-packagist.org` in the consuming app's `composer.json`).
  - Removed the deprecated jQuery plugin wrapper (`$.fn.intlTelInput`) and `JqueryAsset` dependency from `PhoneInputAsset`; widget initialization, form-submit formatting, and `PhoneInputValidator::clientValidateAttribute()` now use the vanilla JS API (`window.intlTelInput` / `window.intlTelInput.getInstance`).
  - Several `jsOptions` keys were renamed in `intl-tel-input` v29:
    - `allowExtensions` -> `allowNumberExtensions` (temporary compatibility shim included in `PhoneInput`; updating app config is recommended)
    - `preferredCountries` -> `countryOrder`
    - `nationalMode` -> `numberDisplayFormat` (`"E164" | "INTERNATIONAL" | "NATIONAL"`)
    - `autoPlaceholder` -> `placeholderNumberPolicy`
    - `i18n` -> `uiTranslations`
    - `geoIpLookup` -> `initialCountryLookup`
  - `separateDialCode` and `strictMode` now default to `true` in `intl-tel-input` v29.
  - Client-side `isValidNumber()` performs length-based validation (`isPossibleNumberForType`) by default in v29, while server-side `PhoneInputValidator` performs full pattern validation.

### Enhancements

- Bundled `intlTelInputWithUtils.min.js` in `PhoneInputAsset` so `utils` is loaded synchronously without manual `utilsScript` / `loadUtils` configuration.
- Updated phone number metadata (e.g. Moroccan mobile ranges including `+212 788...` now validate on both client and server).
- Added PHPUnit test suite (`tests/PhoneInputTest.php`).

## 0.1.2 (work in progress...)

- Fix #34: `bower-asset/intl-tel-input` composer dependency (via `asset-packagist.org` repository)

## 0.1.1 (June 11, 2017)

- Enh: Using `bower-asset/intl-tel-input: "^11"` dependency

## 0.1.0 (June 10, 2017)

- Enh: Using `bower-asset/intl-tel-input: "^10"` dependency
- Enh: Using `giggsey/libphonenumber-for-php: "^8"` dependency
- Enh [#22](https://github.com/Borales/yii2-phone-input/issues/22): Updgrading `libphonenumber-for-php` library to the latest major release (v8)
- Enh [#16](https://github.com/Borales/yii2-phone-input/pull/16): Validating phone number by type (thanks to [@andrey82k](https://github.com/andrey82k))
- Bug [#17](https://github.com/Borales/yii2-phone-input/issues/17): Fixing `PhoneInputValidator` to work with `unique` validation rule

## 0.0.5 (June 05, 2016)

- Added validation of countries (thanks to @RichWeber)

## 0.0.4 (April 12, 2016)

- Namespace fix (thanks to @sample-game)

## 0.0.3 (March 16, 2016)

- Added client validation (thanks to @wkf928592)

## 0.0.2 (March 04, 2016)

- Fixing assets paths (thanks to @lars-t)
- Adding docs

## 0.0.1 (June 10, 2015)

- Initial release
