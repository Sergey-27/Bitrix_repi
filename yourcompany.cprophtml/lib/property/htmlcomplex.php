<?php
namespace YourCompany\CPropHtml\Property;

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class HtmlComplex
{
    public static function getDescription()
    {
        return [
            'PROPERTY_TYPE' => 'S',
            'USER_TYPE' => 'HTML_COMPLEX',
            'DESCRIPTION' => Loc::getMessage('YOURCOMPANY_CPROPHTML_HTML_COMPLEX_DESC'),
            'GetPropertyFieldHtml' => [__CLASS__, 'GetPropertyFieldHtml'],
            'ConvertToDB' => [__CLASS__, 'ConvertToDB'],
            'ConvertFromDB' => [__CLASS__, 'ConvertFromDB'],
        ];
    }

    public static function GetPropertyFieldHtml($arProperty, $value, $strHTMLControlName)
    {
        $html = '';

        // Безопасное получение значения
        $currentValue = is_array($value) && array_key_exists('VALUE', $value)
            ? $value['VALUE']
            : '';

        $escapedValue = htmlspecialcharsbx($currentValue);
        $controlName = htmlspecialcharsbx($strHTMLControlName['VALUE']);
        $controlId = htmlspecialcharsbx($strHTMLControlName['VALUE']);

        // Поле для HTML‑контента
        $html .= '<textarea
            name="' . $controlName . '"
            id="' . $controlId . '"
            style="width:100%; height:200px;"
            class="bxed">' . $escapedValue . '</textarea>';

        // Инициализация визуального редактора
        $html .= '
        <script>
        BX.ready(function() {
            var editor = new BX.HtmlEditor.Edit("' . $controlId . '", {
                height: "200px",
                toolbarConfig: {
                    buttons: ["bold", "italic", "underline", "link", "unlink", "justify", "image", "table"]
                }
            });
        });
        </script>';

        return $html;
    }

    public static function ConvertToDB($arProperty, $value)
    {
        // Проверка входных данных
        if (!is_array($value) || !array_key_exists('VALUE', $value)) {
            return ['VALUE' => ''];
        }

        $htmlContent = $value['VALUE'];

        // Если значение не строка, возвращаем пустое
        if (!is_string($htmlContent)) {
            AddMessage2Log('Некорректный тип данных в свойстве HTML_COMPLEX: ожидается строка, получено ' . gettype($htmlContent));
            return ['VALUE' => ''];
        }

        // Сохраняем данные в формате JSON
        $dataToSave = [
            'HTML' => $htmlContent,
            'TEXT' => strip_tags($htmlContent)
        ];

        return ['VALUE' => json_encode($dataToSave, JSON_UNESCAPED_UNICODE)];
    }

    public static function ConvertFromDB($arProperty, $value)
    {
        if (!is_array($value) || !array_key_exists('VALUE', $value)) {
            return ['VALUE' => ''];
        }

        $jsonString = $value['VALUE'];

        if (empty($jsonString)) {
            return ['VALUE' => ''];
        }

        $data = json_decode($jsonString, true);

        // Проверка ошибок декодирования JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            AddMessage2Log('Ошибка декодирования JSON в свойстве HTML_COMPLEX: ' . json_last_error_msg());
            return ['VALUE' => ''];
        }

        if ($data && isset($data['HTML'])) {
            return ['VALUE' => $data['HTML']];
        }

        return ['VALUE' => ''];
    }
}
