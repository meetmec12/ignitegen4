<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$ReportissuesView = &$Page;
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
<form name="freportissuesview" id="freportissuesview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { reportissues: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var freportissuesview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("freportissuesview")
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
<input type="hidden" name="t" value="reportissues">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->State_id->Visible) { // State_id ?>
    <tr id="r_State_id"<?= $Page->State_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reportissues_State_id"><?= $Page->State_id->caption() ?></span></td>
        <td data-name="State_id"<?= $Page->State_id->cellAttributes() ?>>
<span id="el_reportissues_State_id">
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->user_id->Visible) { // user_id ?>
    <tr id="r_user_id"<?= $Page->user_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reportissues_user_id"><?= $Page->user_id->caption() ?></span></td>
        <td data-name="user_id"<?= $Page->user_id->cellAttributes() ?>>
<span id="el_reportissues_user_id">
<span<?= $Page->user_id->viewAttributes() ?>>
<?= $Page->user_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
    <tr id="r_Location"<?= $Page->Location->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reportissues_Location"><?= $Page->Location->caption() ?></span></td>
        <td data-name="Location"<?= $Page->Location->cellAttributes() ?>>
<span id="el_reportissues_Location">
<span<?= $Page->Location->viewAttributes() ?>>
<?= $Page->Location->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->report->Visible) { // report ?>
    <tr id="r_report"<?= $Page->report->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reportissues_report"><?= $Page->report->caption() ?></span></td>
        <td data-name="report"<?= $Page->report->cellAttributes() ?>>
<span id="el_reportissues_report">
<span<?= $Page->report->viewAttributes() ?>>
<?= $Page->report->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Created_on->Visible) { // Created_on ?>
    <tr id="r_Created_on"<?= $Page->Created_on->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reportissues_Created_on"><?= $Page->Created_on->caption() ?></span></td>
        <td data-name="Created_on"<?= $Page->Created_on->cellAttributes() ?>>
<span id="el_reportissues_Created_on">
<span<?= $Page->Created_on->viewAttributes() ?>>
<?= $Page->Created_on->getViewValue() ?></span>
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
