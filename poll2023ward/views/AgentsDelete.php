<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$AgentsDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { agents: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fagentsdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fagentsdelete")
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
<form name="fagentsdelete" id="fagentsdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="agents">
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
<?php if ($Page->FullName->Visible) { // FullName ?>
        <th class="<?= $Page->FullName->headerCellClass() ?>"><span id="elh_agents_FullName" class="agents_FullName"><?= $Page->FullName->caption() ?></span></th>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
        <th class="<?= $Page->State_id->headerCellClass() ?>"><span id="elh_agents_State_id" class="agents_State_id"><?= $Page->State_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <th class="<?= $Page->LGA_id->headerCellClass() ?>"><span id="elh_agents_LGA_id" class="agents_LGA_id"><?= $Page->LGA_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <th class="<?= $Page->Ward_id->headerCellClass() ?>"><span id="elh_agents_Ward_id" class="agents_Ward_id"><?= $Page->Ward_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <th class="<?= $Page->Unit_id->headerCellClass() ?>"><span id="elh_agents_Unit_id" class="agents_Unit_id"><?= $Page->Unit_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
        <th class="<?= $Page->_Username->headerCellClass() ?>"><span id="elh_agents__Username" class="agents__Username"><?= $Page->_Username->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
        <th class="<?= $Page->Phone->headerCellClass() ?>"><span id="elh_agents_Phone" class="agents_Phone"><?= $Page->Phone->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
        <th class="<?= $Page->_Email->headerCellClass() ?>"><span id="elh_agents__Email" class="agents__Email"><?= $Page->_Email->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
        <th class="<?= $Page->Activated->headerCellClass() ?>"><span id="elh_agents_Activated" class="agents_Activated"><?= $Page->Activated->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
        <th class="<?= $Page->_Userlevel->headerCellClass() ?>"><span id="elh_agents__Userlevel" class="agents__Userlevel"><?= $Page->_Userlevel->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
        <th class="<?= $Page->Location->headerCellClass() ?>"><span id="elh_agents_Location" class="agents_Location"><?= $Page->Location->caption() ?></span></th>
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
<?php if ($Page->FullName->Visible) { // FullName ?>
        <td<?= $Page->FullName->cellAttributes() ?>>
<span id="">
<span<?= $Page->FullName->viewAttributes() ?>>
<?= $Page->FullName->getViewValue() ?></span>
</span>
</td>
<?php } ?>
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
<?php if ($Page->_Username->Visible) { // Username ?>
        <td<?= $Page->_Username->cellAttributes() ?>>
<span id="">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
        <td<?= $Page->Phone->cellAttributes() ?>>
<span id="">
<span<?= $Page->Phone->viewAttributes() ?>>
<?= $Page->Phone->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
        <td<?= $Page->_Email->cellAttributes() ?>>
<span id="">
<span<?= $Page->_Email->viewAttributes() ?>>
<?= $Page->_Email->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
        <td<?= $Page->Activated->cellAttributes() ?>>
<span id="">
<span<?= $Page->Activated->viewAttributes() ?>>
<?= $Page->Activated->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
        <td<?= $Page->_Userlevel->cellAttributes() ?>>
<span id="">
<span<?= $Page->_Userlevel->viewAttributes() ?>>
<?= $Page->_Userlevel->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
        <td<?= $Page->Location->cellAttributes() ?>>
<span id="">
<span<?= $Page->Location->viewAttributes() ?>>
<?= $Page->Location->getViewValue() ?></span>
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
