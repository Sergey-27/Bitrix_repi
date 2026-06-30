<?php
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class yourcompany_cprophtml extends CModule
{
    var $MODULE_ID = "yourcompany.cprophtml";
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;
    var $MODULE_GROUP_RIGHTS = 'N';

    function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = Loc::getMessage('YOURCOMPANY_CPROPHTML_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('YOURCOMPANY_CPROPHTML_MODULE_DESC');
    }

    function InstallDB()
    {
        RegisterModule($this->MODULE_ID);
        return true;
    }

    function UnInstallDB()
    {
        UnRegisterModule($this->MODULE_ID);
        return true;
    }
}
