<?php
if (!check_bitrix_sessid()) {
    return;
}

if ($REQUEST_METHOD == 'POST' && !empty($Update) && check_bitrix_sessid()) {
    // Сохранение настроек
    echo CAdminMessage::ShowMessage(Loc::getMessage('SAVED'));
}
?>

<form method="post" action="<?= $APPLICATION->GetCurPage() ?>?lang=<?= LANG ?>">
    <?= bitrix_sessid_post() ?>
    <table class="adm-detail-content-table edit-form">
        <tr>
            <td>Настройки модуля:</td>
            <td>Модуль успешно установлен</td>
        </tr>
    </table>
    <input type="submit" name="Update" value="<?= Loc::getMessage('SAVE') ?>">
</form>
