<?php
$module_id = "anapril.parsermodule";

use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;

if (!$USER->IsAdmin()) {
    $APPLICATION->AuthForm("Доступ запрещен");
}
$moduleAccess = $APPLICATION->GetGroupRight($module_id);

if ($moduleAccess >= "W"){
    Loader::includeModule($module_id);

    if ($_POST['save'] && check_bitrix_sessid()) {
        Option::set($module_id, "procedure_types", $_POST["procedure_types"] ?? "");
        Option::set($module_id, "fts_decisions", $_POST["fts_decisions"] ?? "");
        Option::set($module_id, "document_codes", $_POST["document_codes"] ?? "");
    }

    $permit_prefix = Option::get($module_id, "procedure_types");
    $default_recipient = Option::get($module_id, "fts_decisions");
    $admin_email = Option::get($module_id, "document_codes");

    $aTabs = array(
        array(
            "DIV" => "edit1",
            "TAB" => "Основные настройки",
            "TITLE" => "Настройки парсера XML"
        )
    );

    $tabControl = new CAdminTabControl("tabControl", $aTabs);
}

?>


<? $tabControl->Begin(); ?>

<form method="post"
      action="<? echo $APPLICATION->GetCurPage() ?>?mid=<?= htmlspecialcharsbx($module_id) ?>&lang=<?= LANGUAGE_ID ?>">
    <?= bitrix_sessid_post() ?>

    <? $tabControl->BeginNextTab(); ?>

    <tr>
        <td width="40%">Виды таможенных процедур:</td>
        <td width="60%">
            <input type="text" name="procedure_types"
                   value="<?= htmlspecialcharsbx(Option::get($module_id, "procedure_types", "0,1,2,3")) ?>"
                   size="30">
        </td>
    </tr>

    <tr>
        <td width="40%">Решения, принятые ФТС:</td>
        <td width="60%">
            <input type="text" name="fts_decisions"
                   value="<?= htmlspecialcharsbx(Option::get($module_id, "fts_decisions", "0,1,2,3")) ?>"
                   size="50">
        </td>
    </tr>

    <tr>
        <td width="40%">Коды документов:</td>
        <td width="60%">
            <input type="text" name="document_codes"
                   value="<?= htmlspecialcharsbx(Option::get($module_id, "document_codes", "00000,11111")) ?>"
                   size="50">
        </td>
    </tr>

    <? $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="Сохранить" class="adm-btn-save">
    <? $tabControl->End(); ?>
</form>
