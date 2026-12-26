<?php

namespace borales\extensions\phoneInput;

use yii\web\AssetBundle;

/**
 * Asset Bundle of the phone input widget. Registers required CSS and JS files.
 * @package borales\extensions\phoneInput
 */
class PhoneInputAsset extends AssetBundle
{
    /** @var string */
    public $sourcePath = '@vendor/npm-asset/intl-tel-input/dist';
    /** @var array */
    public $css = ['css/intlTelInput.min.css'];
    /** @var array */
    public $js = [
        'js/intlTelInputWithUtils.min.js',
    ];
    /** @var array */
    public $depends = [];
}
