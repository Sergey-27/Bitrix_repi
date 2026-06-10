<?php

use Bitrix\Main\Loader;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\SystemException; 

class MyNewsListComponent extends CBitrixComponent
{
    
    public function onPrepareComponentParams($params)
    {
        $params['IBLOCK_TYPE'] = trim($params['IBLOCK_TYPE']);
        $params['IBLOCK_ID'] = intval($params['IBLOCK_ID']); // Приводим ID к числу

        // Задаем имя переменной-фильтра по умолчанию, если оно не указано или неверно
        if (empty($params['FILTER_NAME']) || !preg_match('/^[A-Za-z_][A-Za-z01-9_]*$/', $params['FILTER_NAME'])) {
            $params['FILTER_NAME'] = 'arrFilter';
        }
        return $params;
    }

   
    public function getData()
    {
       
        if (!Loader::includeModule('iblock')) {
             throw new SystemException("Модуль 'Инфоблоки' не установлен."); 
         }

       
        $arFilter = [
            'ACTIVE' => 'Y'
        ];

        if ($this->arParams['IBLOCK_ID'] > 0) {
            
            $arFilter['IBLOCK_ID'] = $this->arParams['IBLOCK_ID'];
        } elseif (!empty($this->arParams['IBLOCK_TYPE'])) {
            
            $arFilter['=IBLOCK.IBLOCK_TYPE_ID'] = $this->arParams['IBLOCK_TYPE'];
        }

        
        if (!empty($this->arParams['FILTER_NAME']) && isset($GLOBALS[$this->arParams['FILTER_NAME']])) {
            $arFilter = array_merge($arFilter, $GLOBALS[$this->arParams['FILTER_NAME']]);
        }

        $rsItems = ElementTable::getList([
            'select' => ['ID', 'NAME', 'IBLOCK_ID', 'ACTIVE_FROM'],
            'filter' => $arFilter,
            'order'  => ['SORT' => 'ASC', 'ID' => 'DESC']
        ]);

        
        while ($arItem = $rsItems->fetch()) {
            $this->arResult['ITEMS'][$arItem['IBLOCK_ID']][] = $arItem;
        }
        
       
        if (empty($this->arResult['ITEMS'])) {
            $this->arResult['ERROR_MESSAGE'] = "По вашему запросу ничего не найдено.";
        }
    }
    
    public function executeComponent()
    {
        try {
            $this->getData(); 

            
            if (!empty($this->arResult['ERROR_MESSAGE'])) {
                ShowError($this->arResult['ERROR_MESSAGE']);
                return; 
            }
            
            
            $this->includeComponentTemplate();

        } catch (\Exception $e) {
            
            ShowError($e->getMessage());
        }
        return $this->arResult;
    }
}