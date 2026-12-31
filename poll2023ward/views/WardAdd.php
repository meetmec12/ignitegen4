<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$WardAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { ward: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fwardadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fwardadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["state_id", [fields.state_id.visible && fields.state_id.required ? ew.Validators.required(fields.state_id.caption) : null], fields.state_id.isInvalid],
            ["lga_id", [fields.lga_id.visible && fields.lga_id.required ? ew.Validators.required(fields.lga_id.caption) : null], fields.lga_id.isInvalid],
            ["wardname", [fields.wardname.visible && fields.wardname.required ? ew.Validators.required(fields.wardname.caption) : null], fields.wardname.isInvalid],
            ["status", [fields.status.visible && fields.status.required ? ew.Validators.required(fields.status.caption) : null], fields.status.isInvalid]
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
            "state_id": <?= $Page->state_id->toClientList($Page) ?>,
            "lga_id": <?= $Page->lga_id->toClientList($Page) ?>,
            "status": <?= $Page->status->toClientList($Page) ?>,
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
<form name="fwardadd" id="fwardadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="ward">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->state_id->Visible) { // state_id ?>
    <div id="r_state_id"<?= $Page->state_id->rowAttributes() ?>>
        <label id="elh_ward_state_id" for="x_state_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->state_id->caption() ?><?= $Page->state_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->state_id->cellAttributes() ?>>
<span id="el_ward_state_id">
    <select
        id="x_state_id"
        name="x_state_id"
        class="form-select ew-select<?= $Page->state_id->isInvalidClass() ?>"
        <?php if (!$Page->state_id->IsNativeSelect) { ?>
        data-select2-id="fwardadd_x_state_id"
        <?php } ?>
        data-table="ward"
        data-field="x_state_id"
        data-value-separator="<?= $Page->state_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->state_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->state_id->editAttributes() ?>>
        <?= $Page->state_id->selectOptionListHtml("x_state_id") ?>
    </select>
    <?= $Page->state_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->state_id->getErrorMessage() ?></div>
<?= $Page->state_id->Lookup->getParamTag($Page, "p_x_state_id") ?>
<?php if (!$Page->state_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fwardadd", function() {
    var options = { name: "x_state_id", selectId: "fwardadd_x_state_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fwardadd.lists.state_id?.lookupOptions.length) {
        options.data = { id: "x_state_id", form: "fwardadd" };
    } else {
        options.ajax = { id: "x_state_id", form: "fwardadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.ward.fields.state_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->lga_id->Visible) { // lga_id ?>
    <div id="r_lga_id"<?= $Page->lga_id->rowAttributes() ?>>
        <label id="elh_ward_lga_id" for="x_lga_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->lga_id->caption() ?><?= $Page->lga_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->lga_id->cellAttributes() ?>>
<span id="el_ward_lga_id">
    <select
        id="x_lga_id"
        name="x_lga_id"
        class="form-select ew-select<?= $Page->lga_id->isInvalidClass() ?>"
        <?php if (!$Page->lga_id->IsNativeSelect) { ?>
        data-select2-id="fwardadd_x_lga_id"
        <?php } ?>
        data-table="ward"
        data-field="x_lga_id"
        data-value-separator="<?= $Page->lga_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->lga_id->getPlaceHolder()) ?>"
        <?= $Page->lga_id->editAttributes() ?>>
        <?= $Page->lga_id->selectOptionListHtml("x_lga_id") ?>
    </select>
    <?= $Page->lga_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->lga_id->getErrorMessage() ?></div>
<?= $Page->lga_id->Lookup->getParamTag($Page, "p_x_lga_id") ?>
<?php if (!$Page->lga_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fwardadd", function() {
    var options = { name: "x_lga_id", selectId: "fwardadd_x_lga_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fwardadd.lists.lga_id?.lookupOptions.length) {
        options.data = { id: "x_lga_id", form: "fwardadd" };
    } else {
        options.ajax = { id: "x_lga_id", form: "fwardadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.ward.fields.lga_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->wardname->Visible) { // wardname ?>
    <div id="r_wardname"<?= $Page->wardname->rowAttributes() ?>>
        <label id="elh_ward_wardname" for="x_wardname" class="<?= $Page->LeftColumnClass ?>"><?= $Page->wardname->caption() ?><?= $Page->wardname->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->wardname->cellAttributes() ?>>
<span id="el_ward_wardname">
<input type="<?= $Page->wardname->getInputTextType() ?>" name="x_wardname" id="x_wardname" data-table="ward" data-field="x_wardname" value="<?= $Page->wardname->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->wardname->formatPattern()) ?>"<?= $Page->wardname->editAttributes() ?> aria-describedby="x_wardname_help">
<?= $Page->wardname->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->wardname->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status"<?= $Page->status->rowAttributes() ?>>
        <label id="elh_ward_status" class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?><?= $Page->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span id="el_ward_status">
<template id="tp_x_status">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="ward" data-field="x_status" name="x_status" id="x_status"<?= $Page->status->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_status" class="ew-item-list"></div>
<selection-list hidden
    id="x_status"
    name="x_status"
    value="<?= HtmlEncode($Page->status->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_status"
    data-target="dsl_x_status"
    data-repeatcolumn="5"
    class="form-control<?= $Page->status->isInvalidClass() ?>"
    data-table="ward"
    data-field="x_status"
    data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
    <?= $Page->status->editAttributes() ?>></selection-list>
<?= $Page->status->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->status->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fwardadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fwardadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("ward");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
