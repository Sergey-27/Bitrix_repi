<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");


CModule::IncludeModule("iblock");


$file = $_SERVER["DOCUMENT_ROOT"]."/data.csv";
$IBLOCK_ID = 6;


if (!file_exists($file)) {
    die("Файл не найден: " . $file);
}


if (($handle = fopen($file, "r")) !== false) {

    $row = 1; 
    $header = []; 

    
    while (($data = fgetcsv($handle, 1000, ",")) !== false) {

        
        if (empty($data)) {
            continue;
        }

        if ($row == 1) {
            $header = $data;
            $row++;
            continue;
        }

      
        if (empty($header)) {
            break;
        }

       
        if (count($data) != count($header)) {
            continue; 
        }
        
      
        $fields = array_combine($header, $data);
        
        
        $el = new CIBlockElement;
        
        
        $arLoadProductArray = Array(
            "MODIFIED_BY"    => 1, 
            "IBLOCK_SECTION_ID" => false, 
            "IBLOCK_ID"      => $IBLOCK_ID,
            "PROPERTY_VALUES"=> array(
                "SPECIES" => $fields['SPECIES'],
                "AGE"     => $fields['AGE'],
                "DESCR"   => $fields['DESCR'],
            ),
            "NAME"           => $fields['NAME'],
            "ACTIVE"         => "Y",
        );
        
        
        if($PRODUCT_ID = $el->Add($arLoadProductArray)) {
            echo "Добавлен элемент: " . htmlspecialchars($fields['NAME']) . "<br>";
        } else {
            echo "Ошибка при добавлении '" . htmlspecialchars($fields['NAME']) . "': " . $el->LAST_ERROR . "<br>";
        }
        
        $row++; 

    } 

    fclose($handle); 

} else {
    echo "Не удалось открыть файл для чтения.";
}
?>