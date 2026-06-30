<?php
// Регистрируем обработчик события для добавления своего типа свойства
AddEventHandler("iblock", "OnIBlockPropertyBuildList", ["MyCustomProperty", "GetUserTypeDescription"]);

class MyCustomProperty {
    public static function GetUserTypeDescription() {
        return [
            "PROPERTY_TYPE" => "S", // Тип строка
            "USER_TYPE" => "my_html_editor", // Уникальный код
            "DESCRIPTION" => "Мой HTML Редактор", // Имя в списке
            "GetAdminEditHTML" => ["MyCustomProperty", "GetAdminEditHTML"],
        ];
    }

    public static function GetAdminEditHTML($arProperty, $value, $arParams) {
        $name = htmlspecialcharsbx($arParams["NAME"]);
        $val = htmlspecialcharsbx($value["VALUE"]);
        return '<textarea name="'.$name.'">'.$val.'</textarea><b>Модуль работает!</b>';
    }
}