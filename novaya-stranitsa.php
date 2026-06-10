<?php
// 1. ПОДКЛЮЧАЕМ ЗАГОЛОВОК БИТРИКСА
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// 2. УСТАНАВЛИВАЕМ ЗАГОЛОВОК СТРАНИЦЫ
$APPLICATION->SetTitle("Наши вакансии с разных блоков");
?>

<h1>Наши выборки</h1>
<br>

<!-- 3. ВЫЗЫВАЕМ КОМПОНЕНТ С НУЖНЫМИ ПАРАМЕТРАМИ -->
<?$APPLICATION->IncludeComponent(
	"Sergey:my_list", 
	"", 
	Array(
         // Указываем тип
        "IBLOCK_TYPE" => "animals",
		"IBLOCK_ID"   => "", 
        
        // Остальные стандартные параметры удалены,
        // так как они не используются в вашей логике.
	)
); ?>

<?php
// 4. ПОДКЛЮЧАЕМ ПОДВАЛ САЙТА
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>