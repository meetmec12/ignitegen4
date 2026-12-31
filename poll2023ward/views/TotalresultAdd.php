<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$TotalresultAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { totalresult: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var ftotalresultadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("ftotalresultadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["party_id", [fields.party_id.visible && fields.party_id.required ? ew.Validators.required(fields.party_id.caption) : null], fields.party_id.isInvalid],
            ["candidate_id", [fields.candidate_id.visible && fields.candidate_id.required ? ew.Validators.required(fields.candidate_id.caption) : null], fields.candidate_id.isInvalid],
            ["acronym", [fields.acronym.visible && fields.acronym.required ? ew.Validators.required(fields.acronym.caption) : null], fields.acronym.isInvalid],
            ["dispaystatus", [fields.dispaystatus.visible && fields.dispaystatus.required ? ew.Validators.required(fields.dispaystatus.caption) : null], fields.dispaystatus.isInvalid]
        ])

        // Form_CustomValidate
        .setCustomValidate(
            function (fobj) { // DO NOT CHANGE THIS LINE! (except for adding "async" keyword)!
                    // Your custom validation code in JAVASCRIPT here, return false if invalid.
                    return true;
                }
        )

        // Use JavaScript validation or not
        .setValidateRequired(ew.CLIENT_VALIDATE)

        // Dynamic selection lists
        .setLists({
            "party_id": <?= $Page->party_id->toClientList($Page) ?>,
            "candidate_id": <?= $Page->candidate_id->toClientList($Page) ?>,
            "acronym": <?= $Page->acronym->toClientList($Page) ?>,
            "dispaystatus": <?= $Page->dispaystatus->toClientList($Page) ?>,
        })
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
<form name="ftotalresultadd" id="ftotalresultadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="totalresult">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->party_id->Visible) { // party_id ?>
    <div id="r_party_id"<?= $Page->party_id->rowAttributes() ?>>
        <label id="elh_totalresult_party_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->party_id->caption() ?><?= $Page->party_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->party_id->cellAttributes() ?>>
<span id="el_totalresult_party_id">
<template id="tp_x_party_id">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="totalresult" data-field="x_party_id" name="x_party_id" id="x_party_id"<?= $Page->party_id->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_party_id" class="ew-item-list"></div>
<selection-list hidden
    id="x_party_id"
    name="x_party_id"
    value="<?= HtmlEncode($Page->party_id->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_party_id"
    data-target="dsl_x_party_id"
    data-repeatcolumn="5"
    class="form-control<?= $Page->party_id->isInvalidClass() ?>"
    data-table="totalresult"
    data-field="x_party_id"
    data-value-separator="<?= $Page->party_id->displayValueSeparatorAttribute() ?>"
    data-ew-action="update-options"
    <?= $Page->party_id->editAttributes() ?>></selection-list>
<?= $Page->party_id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->party_id->getErrorMessage() ?></div>
<?= $Page->party_id->Lookup->getParamTag($Page, "p_x_party_id") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->candidate_id->Visible) { // candidate_id ?>
    <div id="r_candidate_id"<?= $Page->candidate_id->rowAttributes() ?>>
        <label id="elh_totalresult_candidate_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->candidate_id->caption() ?><?= $Page->candidate_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->candidate_id->cellAttributes() ?>>
<span id="el_totalresult_candidate_id">
<template id="tp_x_candidate_id">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="totalresult" data-field="x_candidate_id" name="x_candidate_id" id="x_candidate_id"<?= $Page->candidate_id->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_candidate_id" class="ew-item-list"></div>
<selection-list hidden
    id="x_candidate_id"
    name="x_candidate_id"
    value="<?= HtmlEncode($Page->candidate_id->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_candidate_id"
    data-target="dsl_x_candidate_id"
    data-repeatcolumn="5"
    class="form-control<?= $Page->candidate_id->isInvalidClass() ?>"
    data-table="totalresult"
    data-field="x_candidate_id"
    data-value-separator="<?= $Page->candidate_id->displayValueSeparatorAttribute() ?>"
    <?= $Page->candidate_id->editAttributes() ?>></selection-list>
<?= $Page->candidate_id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->candidate_id->getErrorMessage() ?></div>
<?= $Page->candidate_id->Lookup->getParamTag($Page, "p_x_candidate_id") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->acronym->Visible) { // acronym ?>
    <div id="r_acronym"<?= $Page->acronym->rowAttributes() ?>>
        <label id="elh_totalresult_acronym" class="<?= $Page->LeftColumnClass ?>"><?= $Page->acronym->caption() ?><?= $Page->acronym->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->acronym->cellAttributes() ?>>
<span id="el_totalresult_acronym">
<template id="tp_x_acronym">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="totalresult" data-field="x_acronym" name="x_acronym" id="x_acronym"<?= $Page->acronym->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_acronym" class="ew-item-list"></div>
<selection-list hidden
    id="x_acronym"
    name="x_acronym"
    value="<?= HtmlEncode($Page->acronym->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_acronym"
    data-target="dsl_x_acronym"
    data-repeatcolumn="5"
    class="form-control<?= $Page->acronym->isInvalidClass() ?>"
    data-table="totalresult"
    data-field="x_acronym"
    data-value-separator="<?= $Page->acronym->displayValueSeparatorAttribute() ?>"
    <?= $Page->acronym->editAttributes() ?>></selection-list>
<?= $Page->acronym->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->acronym->getErrorMessage() ?></div>
<?= $Page->acronym->Lookup->getParamTag($Page, "p_x_acronym") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->dispaystatus->Visible) { // dispaystatus ?>
    <div id="r_dispaystatus"<?= $Page->dispaystatus->rowAttributes() ?>>
        <label id="elh_totalresult_dispaystatus" class="<?= $Page->LeftColumnClass ?>"><?= $Page->dispaystatus->caption() ?><?= $Page->dispaystatus->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->dispaystatus->cellAttributes() ?>>
<span id="el_totalresult_dispaystatus">
<template id="tp_x_dispaystatus">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="totalresult" data-field="x_dispaystatus" name="x_dispaystatus" id="x_dispaystatus"<?= $Page->dispaystatus->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_dispaystatus" class="ew-item-list"></div>
<selection-list hidden
    id="x_dispaystatus"
    name="x_dispaystatus"
    value="<?= HtmlEncode($Page->dispaystatus->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_dispaystatus"
    data-target="dsl_x_dispaystatus"
    data-repeatcolumn="5"
    class="form-control<?= $Page->dispaystatus->isInvalidClass() ?>"
    data-table="totalresult"
    data-field="x_dispaystatus"
    data-value-separator="<?= $Page->dispaystatus->displayValueSeparatorAttribute() ?>"
    <?= $Page->dispaystatus->editAttributes() ?>></selection-list>
<?= $Page->dispaystatus->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->dispaystatus->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="ftotalresultadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="ftotalresultadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("totalresult");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
