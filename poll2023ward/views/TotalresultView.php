<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$TotalresultView = &$Page;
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
<form name="ftotalresultview" id="ftotalresultview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { totalresult: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var ftotalresultview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("ftotalresultview")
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
<input type="hidden" name="t" value="totalresult">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->party_id->Visible) { // party_id ?>
    <tr id="r_party_id"<?= $Page->party_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_totalresult_party_id"><?= $Page->party_id->caption() ?></span></td>
        <td data-name="party_id"<?= $Page->party_id->cellAttributes() ?>>
<span id="el_totalresult_party_id">
<span<?= $Page->party_id->viewAttributes() ?>>
<?= $Page->party_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->candidate_id->Visible) { // candidate_id ?>
    <tr id="r_candidate_id"<?= $Page->candidate_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_totalresult_candidate_id"><?= $Page->candidate_id->caption() ?></span></td>
        <td data-name="candidate_id"<?= $Page->candidate_id->cellAttributes() ?>>
<span id="el_totalresult_candidate_id">
<span<?= $Page->candidate_id->viewAttributes() ?>>
<?= $Page->candidate_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->acronym->Visible) { // acronym ?>
    <tr id="r_acronym"<?= $Page->acronym->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_totalresult_acronym"><?= $Page->acronym->caption() ?></span></td>
        <td data-name="acronym"<?= $Page->acronym->cellAttributes() ?>>
<span id="el_totalresult_acronym">
<span<?= $Page->acronym->viewAttributes() ?>>
<?= $Page->acronym->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->totalscore->Visible) { // totalscore ?>
    <tr id="r_totalscore"<?= $Page->totalscore->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_totalresult_totalscore"><?= $Page->totalscore->caption() ?></span></td>
        <td data-name="totalscore"<?= $Page->totalscore->cellAttributes() ?>>
<span id="el_totalresult_totalscore">
<span<?= $Page->totalscore->viewAttributes() ?>>
<?= $Page->totalscore->getViewValue() ?></span>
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
