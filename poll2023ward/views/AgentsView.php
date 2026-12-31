<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$AgentsView = &$Page;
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
<form name="fagentsview" id="fagentsview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { agents: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fagentsview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fagentsview")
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
<input type="hidden" name="t" value="agents">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->FullName->Visible) { // FullName ?>
    <tr id="r_FullName"<?= $Page->FullName->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_FullName"><?= $Page->FullName->caption() ?></span></td>
        <td data-name="FullName"<?= $Page->FullName->cellAttributes() ?>>
<span id="el_agents_FullName">
<span<?= $Page->FullName->viewAttributes() ?>>
<?= $Page->FullName->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
    <tr id="r_State_id"<?= $Page->State_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_State_id"><?= $Page->State_id->caption() ?></span></td>
        <td data-name="State_id"<?= $Page->State_id->cellAttributes() ?>>
<span id="el_agents_State_id">
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
    <tr id="r_LGA_id"<?= $Page->LGA_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_LGA_id"><?= $Page->LGA_id->caption() ?></span></td>
        <td data-name="LGA_id"<?= $Page->LGA_id->cellAttributes() ?>>
<span id="el_agents_LGA_id">
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
    <tr id="r_Ward_id"<?= $Page->Ward_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Ward_id"><?= $Page->Ward_id->caption() ?></span></td>
        <td data-name="Ward_id"<?= $Page->Ward_id->cellAttributes() ?>>
<span id="el_agents_Ward_id">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
    <tr id="r_Unit_id"<?= $Page->Unit_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Unit_id"><?= $Page->Unit_id->caption() ?></span></td>
        <td data-name="Unit_id"<?= $Page->Unit_id->cellAttributes() ?>>
<span id="el_agents_Unit_id">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
    <tr id="r__Username"<?= $Page->_Username->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents__Username"><?= $Page->_Username->caption() ?></span></td>
        <td data-name="_Username"<?= $Page->_Username->cellAttributes() ?>>
<span id="el_agents__Username">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Password->Visible) { // Password ?>
    <tr id="r__Password"<?= $Page->_Password->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents__Password"><?= $Page->_Password->caption() ?></span></td>
        <td data-name="_Password"<?= $Page->_Password->cellAttributes() ?>>
<span id="el_agents__Password">
<span<?= $Page->_Password->viewAttributes() ?>>
<?= $Page->_Password->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
    <tr id="r_Phone"<?= $Page->Phone->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Phone"><?= $Page->Phone->caption() ?></span></td>
        <td data-name="Phone"<?= $Page->Phone->cellAttributes() ?>>
<span id="el_agents_Phone">
<span<?= $Page->Phone->viewAttributes() ?>>
<?= $Page->Phone->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
    <tr id="r__Email"<?= $Page->_Email->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents__Email"><?= $Page->_Email->caption() ?></span></td>
        <td data-name="_Email"<?= $Page->_Email->cellAttributes() ?>>
<span id="el_agents__Email">
<span<?= $Page->_Email->viewAttributes() ?>>
<?= $Page->_Email->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
    <tr id="r_Activated"<?= $Page->Activated->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Activated"><?= $Page->Activated->caption() ?></span></td>
        <td data-name="Activated"<?= $Page->Activated->cellAttributes() ?>>
<span id="el_agents_Activated">
<span<?= $Page->Activated->viewAttributes() ?>>
<?= $Page->Activated->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
    <tr id="r__Userlevel"<?= $Page->_Userlevel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents__Userlevel"><?= $Page->_Userlevel->caption() ?></span></td>
        <td data-name="_Userlevel"<?= $Page->_Userlevel->cellAttributes() ?>>
<span id="el_agents__Userlevel">
<span<?= $Page->_Userlevel->viewAttributes() ?>>
<?= $Page->_Userlevel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Created_on->Visible) { // Created_on ?>
    <tr id="r_Created_on"<?= $Page->Created_on->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Created_on"><?= $Page->Created_on->caption() ?></span></td>
        <td data-name="Created_on"<?= $Page->Created_on->cellAttributes() ?>>
<span id="el_agents_Created_on">
<span<?= $Page->Created_on->viewAttributes() ?>>
<?= $Page->Created_on->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
    <tr id="r_Location"<?= $Page->Location->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_agents_Location"><?= $Page->Location->caption() ?></span></td>
        <td data-name="Location"<?= $Page->Location->cellAttributes() ?>>
<span id="el_agents_Location">
<span<?= $Page->Location->viewAttributes() ?>>
<?= $Page->Location->getViewValue() ?></span>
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
