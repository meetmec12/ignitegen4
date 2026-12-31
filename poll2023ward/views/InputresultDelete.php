<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$InputresultDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { inputresult: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var finputresultdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("finputresultdelete")
        .setPageId("delete")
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="finputresultdelete" id="finputresultdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="inputresult">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid <?= $Page->TableGridClass ?>">
<div class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<table class="<?= $Page->TableClass ?>">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->State_id->Visible) { // State_id ?>
        <th class="<?= $Page->State_id->headerCellClass() ?>"><span id="elh_inputresult_State_id" class="inputresult_State_id"><?= $Page->State_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <th class="<?= $Page->LGA_id->headerCellClass() ?>"><span id="elh_inputresult_LGA_id" class="inputresult_LGA_id"><?= $Page->LGA_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <th class="<?= $Page->Ward_id->headerCellClass() ?>"><span id="elh_inputresult_Ward_id" class="inputresult_Ward_id"><?= $Page->Ward_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <th class="<?= $Page->Unit_id->headerCellClass() ?>"><span id="elh_inputresult_Unit_id" class="inputresult_Unit_id"><?= $Page->Unit_id->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while ($Page->fetch()) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = RowType::VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->CurrentRow);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->State_id->Visible) { // State_id ?>
        <td<?= $Page->State_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <td<?= $Page->LGA_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <td<?= $Page->Ward_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <td<?= $Page->Unit_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
}
$Page->Recordset?->free();
?>
</tbody>
</table>
</div>
</div>
<div class="ew-buttons ew-desktop-buttons">
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
