<?php

namespace borales\extensions\phoneInput;

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\widgets\InputWidget;

/**
 * Widget of the phone input
 * @package borales\extensions\phoneInput
 */
class PhoneInput extends InputWidget
{
    /** @var string HTML tag type of the widget input ("tel" by default) */
    public $htmlTagType = 'tel';
    /** @var array Default widget options of the HTML tag */
    public $defaultOptions = ['autocomplete' => "off",'class'=>'form-control'];
    /**
     * @link https://intl-tel-input.com/docs/options More information about JS-widget options.
     * @var array Options of the JS-widget
     */
    public $jsOptions = [];

    public function init()
    {
        parent::init();
        PhoneInputAsset::register($this->view);
        $id = ArrayHelper::getValue($this->options, 'id');
        $jsOptions = $this->jsOptions;
        if (array_key_exists('allowExtensions', $jsOptions) && !array_key_exists('allowNumberExtensions', $jsOptions)) {
            $jsOptions['allowNumberExtensions'] = $jsOptions['allowExtensions'];
            unset($jsOptions['allowExtensions']);
        }
        $idJson = Json::encode($id);
        $jsOptionsJson = empty($jsOptions) ? '{}' : Json::encode($jsOptions);
        $jsInit = <<<JS
(function () {
    "use strict";
    var input = document.getElementById($idJson);
    if (!input || !window.intlTelInput) {
        return;
    }
    window.intlTelInput(input, $jsOptionsJson);
})();
JS;
        $this->view->registerJs($jsInit);
        if ($this->hasModel()) {
            $js = <<<JS
(function () {
    "use strict";
    var input = document.getElementById($idJson);
    var form = input ? (input.form || input.closest('form')) : null;
    if (!form) {
        return;
    }
    var updateInputValue = function () {
        var iti = window.intlTelInput ? window.intlTelInput.getInstance(input) : null;
        if (iti) {
            input.value = iti.getNumber();
        }
    };
    if (window.jQuery) {
        window.jQuery(form).on('submit', function () {
            var activeForm = window.jQuery(form).data('yiiActiveForm');
            if (activeForm && activeForm.settings && activeForm.settings.validateOnSubmit && !activeForm.validated) {
                return;
            }
            updateInputValue();
        }).on('beforeSubmit', updateInputValue);
    } else {
        form.addEventListener('submit', updateInputValue);
    }
})();
JS;
            $this->view->registerJs($js);
        }
    }

    /**
     * @return string
     */
    public function run()
    {
        $options = ArrayHelper::merge($this->defaultOptions, $this->options);
        if ($this->hasModel()) {
            return Html::activeInput($this->htmlTagType, $this->model, $this->attribute, $options);
        }
        return Html::input($this->htmlTagType, $this->name, $this->value, $options);
    }
}
