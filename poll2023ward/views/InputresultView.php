<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$InputresultView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="finputresultview" id="finputresultview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { inputresult: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var finputresultview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("finputresultview")
        .setPageId("view")
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="inputresult">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->AccreditedVoters->Visible) { // AccreditedVoters ?>
    <tr id="r_AccreditedVoters"<?= $Page->AccreditedVoters->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_AccreditedVoters"><?= $Page->AccreditedVoters->caption() ?></span></td>
        <td data-name="AccreditedVoters"<?= $Page->AccreditedVoters->cellAttributes() ?>>
<span id="el_inputresult_AccreditedVoters">
<span<?= $Page->AccreditedVoters->viewAttributes() ?>>
<?= $Page->AccreditedVoters->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->invalidvotes->Visible) { // invalidvotes ?>
    <tr id="r_invalidvotes"<?= $Page->invalidvotes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_invalidvotes"><?= $Page->invalidvotes->caption() ?></span></td>
        <td data-name="invalidvotes"<?= $Page->invalidvotes->cellAttributes() ?>>
<span id="el_inputresult_invalidvotes">
<span<?= $Page->invalidvotes->viewAttributes() ?>>
<?= $Page->invalidvotes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
    <tr id="r_State_id"<?= $Page->State_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_State_id"><?= $Page->State_id->caption() ?></span></td>
        <td data-name="State_id"<?= $Page->State_id->cellAttributes() ?>>
<span id="el_inputresult_State_id">
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
    <tr id="r_LGA_id"<?= $Page->LGA_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_LGA_id"><?= $Page->LGA_id->caption() ?></span></td>
        <td data-name="LGA_id"<?= $Page->LGA_id->cellAttributes() ?>>
<span id="el_inputresult_LGA_id">
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
    <tr id="r_Ward_id"<?= $Page->Ward_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_Ward_id"><?= $Page->Ward_id->caption() ?></span></td>
        <td data-name="Ward_id"<?= $Page->Ward_id->cellAttributes() ?>>
<span id="el_inputresult_Ward_id">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
    <tr id="r_Unit_id"<?= $Page->Unit_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_Unit_id"><?= $Page->Unit_id->caption() ?></span></td>
        <td data-name="Unit_id"<?= $Page->Unit_id->cellAttributes() ?>>
<span id="el_inputresult_Unit_id">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->user_id->Visible) { // user_id ?>
    <tr id="r_user_id"<?= $Page->user_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_user_id"><?= $Page->user_id->caption() ?></span></td>
        <td data-name="user_id"<?= $Page->user_id->cellAttributes() ?>>
<span id="el_inputresult_user_id">
<span<?= $Page->user_id->viewAttributes() ?>>
<?= $Page->user_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->resultscreenshot->Visible) { // resultscreenshot ?>
    <tr id="r_resultscreenshot"<?= $Page->resultscreenshot->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_resultscreenshot"><?= $Page->resultscreenshot->caption() ?></span></td>
        <td data-name="resultscreenshot"<?= $Page->resultscreenshot->cellAttributes() ?>>
<span id="el_inputresult_resultscreenshot">
<span>
<?= GetFileViewTag($Page->resultscreenshot, $Page->resultscreenshot->getViewValue(), false) ?>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Date->Visible) { // Date ?>
    <tr id="r_Date"<?= $Page->Date->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_inputresult_Date"><?= $Page->Date->caption() ?></span></td>
        <td data-name="Date"<?= $Page->Date->cellAttributes() ?>>
<span id="el_inputresult_Date">
<span<?= $Page->Date->viewAttributes() ?>>
<?= $Page->Date->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
