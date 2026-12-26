<?php

namespace borales\extensions\phoneInput;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberType;
use yii\validators\Validator;
use yii\helpers\Json;

/**
 * Validates the given attribute value with the PhoneNumberUtil library.
 * @package borales\extensions\phoneInput
 */
class PhoneInputValidator extends Validator
{
    /**
     * @var string|string[]|null
     */
    public $region;
    /**
     * @var PhoneNumberType|int|null
     */
    public $type;

    /**
     * @var string|null
     */
    public $default_region;

    /**
     * @inheritdoc
     */
    public function init()
    {
        if (!$this->message) {
            $this->message = \Yii::t('yii', 'The format of {attribute} is invalid.');
        }
        parent::init();
    }

    /**
     * @param mixed $value
     * @return array|null
     */
    protected function validateValue($value)
    {
        if (!is_string($value) && !is_int($value)) {
            return [$this->message, []];
        }

        $valid = false;
        $phoneUtil = PhoneNumberUtil::getInstance();
        try {
            $phoneProto = $phoneUtil->parse((string) $value, $this->default_region);

            if ($this->region !== null) {
                $regions = is_array($this->region) ? $this->region : [$this->region];
                foreach ($regions as $region) {
                    if ($phoneUtil->isValidNumberForRegion($phoneProto, $region)) {
                        $valid = true;
                        break;
                    }
                }
            } else {
                if ($phoneUtil->isValidNumber($phoneProto)) {
                    $valid = true;
                }
            }

            if ($this->type !== null) {
                $expectedType = $this->type instanceof PhoneNumberType
                    ? $this->type
                    : (is_int($this->type) ? PhoneNumberType::tryFrom($this->type) : null);
                $type = $phoneUtil->getNumberType($phoneProto);
                if ($type !== PhoneNumberType::UNKNOWN) {
                    $valid = $valid && ($expectedType !== null && $type === $expectedType);
                }
            }

        } catch (NumberParseException $e) {
        }
        return $valid ? null : [$this->message, []];
    }

    /**
     * @inheritdoc
     */
    public function clientValidateAttribute($model, $attribute, $view)
    {
        $options = Json::htmlEncode([
            'message' => \Yii::$app->getI18n()->format($this->message, [
                'attribute' => $model->getAttributeLabel($attribute)
            ], \Yii::$app->language)
        ]);

        return <<<JS
var options = $options;
var telInput = (typeof \$form !== 'undefined' && \$form && \$form.find ? \$form.find(attribute.input)[0] : null) || document.querySelector(attribute.input);

if (telInput && telInput.value.trim()) {
    var iti = window.intlTelInput ? window.intlTelInput.getInstance(telInput) : null;
    if (iti && iti.isValidNumber() === false) {
        messages.push(options.message);
    }
}
JS;
    }
}
