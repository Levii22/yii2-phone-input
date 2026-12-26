<?php

namespace borales\extensions\phoneInput\tests;

use borales\extensions\phoneInput\PhoneInput;
use borales\extensions\phoneInput\PhoneInputAsset;
use borales\extensions\phoneInput\PhoneInputBehavior;
use borales\extensions\phoneInput\PhoneInputValidator;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberType;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\base\DynamicModel;
use yii\base\Event;
use yii\db\BaseActiveRecord;
use yii\web\Application;
use yii\web\AssetManager;
use yii\web\View;

class PhoneInputTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        if (Yii::$app === null) {
            new Application([
                'id' => 'test-phone-input',
                'basePath' => dirname(__DIR__),
                'vendorPath' => dirname(__DIR__) . '/vendor',
                'aliases' => [
                    '@bower' => '@vendor/bower-asset',
                    '@npm' => '@vendor/npm-asset',
                ],
                'components' => [
                    'request' => [
                        'cookieValidationKey' => 'test-key',
                        'scriptFile' => __FILE__,
                        'scriptUrl' => '/index.php',
                    ],
                    'assetManager' => [
                        'class' => AssetManager::class,
                        'basePath' => sys_get_temp_dir(),
                        'baseUrl' => '/assets',
                    ],
                ],
            ]);
        }
    }

    public function testValidatorAcceptsMoroccanMobileNumber(): void
    {
        $validator = new PhoneInputValidator();

        $this->assertTrue($validator->validate('+212788451617'));
        $this->assertTrue($validator->validate('+212 788451617'));
    }

    public function testValidatorRejectsInvalidNumbers(): void
    {
        $validator = new PhoneInputValidator();

        $this->assertFalse($validator->validate('+212123456789'));
        $this->assertFalse($validator->validate('not-a-phone'));
        $this->assertFalse($validator->validate(['+212788451617']));
    }

    public function testValidatorRegionAndDefaultRegion(): void
    {
        $maValidator = new PhoneInputValidator(['region' => 'MA']);
        $this->assertTrue($maValidator->validate('+212788451617'));
        $this->assertFalse($maValidator->validate('+14155552671'));

        $multiRegionValidator = new PhoneInputValidator(['region' => ['US', 'MA']]);
        $this->assertTrue($multiRegionValidator->validate('+212788451617'));

        $defaultRegionValidator = new PhoneInputValidator(['default_region' => 'MA']);
        $this->assertTrue($defaultRegionValidator->validate('788451617'));
        $this->assertFalse($defaultRegionValidator->validate('123456789'));
    }

    public function testValidatorNumberTypeWithEnumAndLegacyInt(): void
    {
        $mobileEnumValidator = new PhoneInputValidator(['type' => PhoneNumberType::MOBILE]);
        $this->assertTrue($mobileEnumValidator->validate('+212788451617'));

        $fixedLineEnumValidator = new PhoneInputValidator(['type' => PhoneNumberType::FIXED_LINE]);
        $this->assertFalse($fixedLineEnumValidator->validate('+212788451617'));

        // Backwards compatibility with legacy integer constant values
        $mobileIntValidator = new PhoneInputValidator(['type' => 1]);
        $this->assertTrue($mobileIntValidator->validate('+212788451617'));

        $invalidIntValidator = new PhoneInputValidator(['type' => 999]);
        $this->assertFalse($invalidIntValidator->validate('+212788451617'));
    }

    public function testBehaviorFormatsPhoneWithV9EnumsAndLegacyInt(): void
    {
        $model = new DynamicModel(['phone' => '+212 788 451 617', 'countryCode' => null]);
        $behavior = new PhoneInputBehavior([
            'countryCodeAttribute' => 'countryCode',
        ]);
        $behavior->attach($model);

        $beforeValidate = new Event(['name' => BaseActiveRecord::EVENT_BEFORE_VALIDATE]);
        $behavior->evaluateAttributes($beforeValidate);
        $this->assertSame('+212788451617', $model->phone);
        $this->assertSame(212, $model->countryCode);

        $afterFind = new Event(['name' => BaseActiveRecord::EVENT_AFTER_FIND]);
        $behavior->formatAttributes($afterFind);
        $this->assertSame('+212 7 88 45 16 17', $model->phone);

        // Legacy integer format values remain supported
        $legacyModel = new DynamicModel(['phone' => '+212 7 88 45 16 17']);
        $legacyBehavior = new PhoneInputBehavior([
            'saveformat' => PhoneNumberFormat::E164->value,
            'displayFormat' => PhoneNumberFormat::INTERNATIONAL->value,
        ]);
        $legacyBehavior->attach($legacyModel);
        $legacyBehavior->evaluateAttributes($beforeValidate);
        $this->assertSame('+212788451617', $legacyModel->phone);
        $legacyBehavior->formatAttributes($afterFind);
        $this->assertSame('+212 7 88 45 16 17', $legacyModel->phone);
    }

    public function testClientValidateAttributeUsesVanillaApi(): void
    {
        $model = new DynamicModel(['phone' => '']);
        $validator = new PhoneInputValidator();
        $js = $validator->clientValidateAttribute($model, 'phone', new View());

        $this->assertStringContainsString('window.intlTelInput.getInstance', $js);
        $this->assertStringContainsString('iti.isValidNumber()', $js);
        $this->assertStringNotContainsString('.intlTelInput(', $js);
    }

    public function testAssetBundlePathsExist(): void
    {
        $bundle = new PhoneInputAsset();
        $sourcePath = Yii::getAlias($bundle->sourcePath);

        $this->assertDirectoryExists($sourcePath);
        foreach ($bundle->css as $cssFile) {
            $this->assertFileExists($sourcePath . DIRECTORY_SEPARATOR . $cssFile);
        }
        foreach ($bundle->js as $jsFile) {
            $this->assertFileExists($sourcePath . DIRECTORY_SEPARATOR . $jsFile);
        }
        $this->assertFileExists($sourcePath . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'flags.webp');
    }

    public function testWidgetRendersAndRegistersVanillaJs(): void
    {
        $view = new View();
        $model = new DynamicModel(['phone' => '+212788451617']);
        $html = PhoneInput::widget([
            'view' => $view,
            'model' => $model,
            'attribute' => 'phone',
            'jsOptions' => [
                'allowExtensions' => true,
                'separateDialCode' => true,
                'strictMode' => true,
            ],
        ]);

        $this->assertStringContainsString('type="tel"', $html);

        $registeredJs = implode("\n", $view->js[View::POS_READY] ?? []);
        $this->assertStringContainsString('window.intlTelInput(input,', $registeredJs);
        $this->assertStringContainsString('"allowNumberExtensions":true', $registeredJs);
        $this->assertStringNotContainsString('"allowExtensions"', $registeredJs);
        $this->assertStringContainsString('window.intlTelInput.getInstance(input)', $registeredJs);
        $this->assertStringContainsString('iti.getNumber()', $registeredJs);
        $this->assertStringNotContainsString(').intlTelInput(', $registeredJs);
    }
}
