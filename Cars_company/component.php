<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


define('MY_IBLOCK_ID', 7);          //  ID  инфоблока 
define('MY_HL_DRIVER', 3);          //  ID  HL-блока  


use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable as HLBT;

// Подключаем необходимые модули ядра
Loader::includeModule('iblock');
Loader::includeModule('highloadblock');

// Получаем данные из адресной строки (?cat=1&start=...&end=...)
$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$cat = intval($request->getQuery('cat')); 

/*
   ПРАВИЛА ДОСТУПА:
   Ключ = Категория сотрудника | Значение = ID категории авто в HL-блоке
*/
$rules = array(
    1 => array(1), // Категория сотр. 1 видит VIP (ID=1)
    2 => array(2), // Категория сотр. 2 видит Custom (ID=2)
    3 => array(3)  // Категория сотр. 3 видит Econom (ID=3)
);

$arrCategoryIds = array(); 
if ($cat > 0 && isset($rules[$cat])) {
    $arrCategoryIds = $rules[$cat]; 
} else {
    // Если категорию не выбрали - показываем все машины сразу
    $arrCategoryIds = array(1, 2, 3); 
}

CModule::IncludeModule('iblock'); 

/* === БЛОК ФИЛЬТРАЦИИ ПО КАТЕГОРИЯМ СОТРУДНИКОВ === */
$arFilterLogic = array(
    "LOGIC" => "OR"
);
foreach ($arrCategoryIds as $id) {
    $arFilterLogic[] = array("PROPERTY_16" => $id); 
}

$arCarsFilter = array(
    "IBLOCK_ID" => MY_IBLOCK_ID,
    "ACTIVE" => "Y",
    $arFilterLogic
);


$resElements = CIBlockElement::GetList(
    array("SORT" => "ASC", "NAME" => "ASC"), 
    $arCarsFilter, 
    false, 
    false, 
    array("ID", "NAME", "DETAIL_PICTURE", "PROPERTY_SHOFER", "PROPERTY_COMFORT")
);

$cars = array();
while ($obElement = $resElements->GetNextElement()){
    $fields = $obElement->GetFields();
    
    
    $driverName = '';
    if (!empty($fields['PROPERTY_SHOFER_VALUE'])) { 
        
        $hlblockDr = HLBT::getById(MY_HL_DRIVER)->fetch();
        $entityDr = HLBT::compileEntity($hlblockDr);
        $tableClassDr = $entityDr->getDataClass();

        $resDr = $tableClassDr::getRow(array(
            'filter' => array('=ID' => $fields['PROPERTY_SHOFER_VALUE']), 
            'select' => array('UF_NAME')
        ));
        
        if ($resDr) {
            $driverName = $resDr['UF_NAME']; 
        }
    }
    

    $cars[] = array(
        'ID' => $fields['ID'],
        'NAME' => $fields['NAME'],
        'PICTURE' => CFile::ResizeImageGet($fields['DETAIL_PICTURE'], array('width'=>300, 'height'=>220), BX_RESIZE_IMAGE_PROPORTIONAL_ALT),
        'DRIVER' => $driverName ?: 'Не назначен'
    );
}

$startStr = $request->getQuery('start');
$endStr   = $request->getQuery('end');

if ($startStr && $endStr) {
    
    // Переводим строки пользователя в секунды 
    $userStart = strtotime($startStr);
    $userEnd   = strtotime($endStr);

    if ($userStart !== false && $userEnd !== false && $userEnd > $userStart) {
        
        
        srand(crc32(date('H', $userStart))); 

        $filteredCars = array();
        
        foreach ($cars as $car){
            
            // ГЕНЕРАЦИЯ СЛУЧАЙНОЙ БРОНИ ДЛЯ ЭТОЙ МАШИНЫ
           
            $shiftMinutes = rand(0, 480); 
            // Длительность этой случайной броней (от 1 до 4 часов)
            $durationMins = rand(60, 240); 
            
            $bookingStart = time() + ($shiftMinutes * 60);
            $bookingEnd   = $bookingStart + ($durationMins * 60);
           
            $isBusy = ($userStart < $bookingEnd) && ($userEnd > $bookingStart);

            // Оставляем машину только если она НЕ занята
            if (!$isBusy) {
                $filteredCars[] = $car;
            }
        }
        
        // Пересобираем ключи массива (0, 1, 2...) после удаления элементов
        $cars = array_values($filteredCars);
    }
}


// Передаем готовые данные в шаблон template.php
$this->arResult['CARS'] = $cars;
$this->arResult['SELECTED_CAT'] = $cat;

$this->includeComponentTemplate();