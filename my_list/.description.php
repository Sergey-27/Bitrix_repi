<?php
if (!defined("BLOG_ROOT")) {
    define("BLOG_ROOT", "/local/components/bitrix");
}
$arComponentDescription = array(
    "NAME" => "Группированные новости",
    "DESCRIPTION" => "Выводит элементы инфоблока, группируя их по ID.",
    "PATH" => array(
        "ID" => "content",
        "CHILD" => array(
            "ID" => "news",
            "NAME" => "Новости"
        )
    ),
    "PARAMETERS" => array(
        "IBLOCK_TYPE" => array(
            "PARENT" => "BASE",
            "NAME" => "Тип инфоблоков",
            "TYPE" => "LIST",
            "VALUES" => CIBlockParameters::GetIBlockTypes(),
            "DEFAULT" => "-",
            "REFRESH" => "Y",
        ),
        "IBLOCK_ID" => array(
            "PARENT" => "BASE",
            "NAME" => "Инфоблок",
            "TYPE" => "LIST",
            "ADDITIONAL_VALUES" => "Y",
            "DEFAULT" => "",
        ),
         // Параметр для фильтрации (оставляем как есть)
        "FILTER_NAME" => array(
            "PARENT" => "DATA_SOURCE",
            "NAME" => "Имя переменной-фильтра",
            "TYPE" => "STRING",
            "DEFAULT" => "arrFilter",
        ),
    ),
);
?>