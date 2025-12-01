<?php
defined('B_PROLOG_INCLUDED') or die();

class anapril_parsermodule extends CModule
{
    public $MODULE_ID = 'anapril.parsermodule';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = array();
        include(dirname(__FILE__) . '/version.php');

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = 'Парсер';
        $this->MODULE_DESCRIPTION = 'Описание';
        $this->PARTNER_NAME = 'Анастасия Прилепская';
        $this->PARTNER_URI = '#';
    }

    public function DoInstall(): bool
    {
        global $APPLICATION;

        // Проверяем права
        if (!$GLOBALS["USER"]->IsAdmin()) {
            $APPLICATION->ThrowException("Для установки модуля необходимы права администратора");
            return false;
        }

        // Регистрируем модуль
        RegisterModule($this->MODULE_ID);

        $this->installOptions();

        return true;
    }

    public function DoUninstall(): bool
    {
        global $APPLICATION;

        if (!$GLOBALS["USER"]->IsAdmin()) {
            $APPLICATION->ThrowException("Для удаления модуля необходимы права администратора");
            return false;
        }

        // Удаляем настройки модуля
        $this->uninstallOptions();

        // Удаляем модуль
        UnRegisterModule($this->MODULE_ID);

        return true;
    }

    protected function installOptions(): void
    {
        COption::SetOptionString($this->MODULE_ID, "procedure_types", "10,40");
        COption::SetOptionString($this->MODULE_ID, "fts_decisions", "10,11,12,13,14,20");
        COption::SetOptionString($this->MODULE_ID, "document_codes", "01154, 156451");
    }

    protected function uninstallOptions()
    {
        COption::RemoveOption($this->MODULE_ID);
    }
}
