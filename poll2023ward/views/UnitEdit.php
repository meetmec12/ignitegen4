<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$UnitEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="funitedit" id="funitedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { unit: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var funitedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("funitedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["state_id", [fields.state_id.visible && fields.state_id.required ? ew.Validators.required(fields.state_id.caption) : null], fields.state_id.isInvalid],
            ["lga_id", [fields.lga_id.visible && fields.lga_id.required ? ew.Validators.required(fields.lga_id.caption) : null], fields.lga_id.isInvalid],
            ["ward_id", [fields.ward_id.visible && fields.ward_id.required ? ew.Validators.required(fields.ward_id.caption) : null], fields.ward_id.isInvalid],
            ["Pullingunitmane", [fields.Pullingunitmane.visible && fields.Pullingunitmane.required ? ew.Validators.required(fields.Pullingunitmane.caption) : null], fields.Pullingunitmane.isInvalid],
            ["unitcode", [fields.unitcode.visible && fields.unitcode.required ? ew.Validators.required(fields.unitcode.caption) : null], fields.unitcode.isInvalid],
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
            "ward_id": <?= $Page->ward_id->toClientList($Page) ?>,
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
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="unit">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_unit_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_unit_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="unit" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->state_id->Visible) { // state_id ?>
    <div id="r_state_id"<?= $Page->state_id->rowAttributes() ?>>
        <label id="elh_unit_state_id" for="x_state_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->state_id->caption() ?><?= $Page->state_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->state_id->cellAttributes() ?>>
<span id="el_unit_state_id">
    <select
        id="x_state_id"
        name="x_state_id"
        class="form-select ew-select<?= $Page->state_id->isInvalidClass() ?>"
        <?php if (!$Page->state_id->IsNativeSelect) { ?>
        data-select2-id="funitedit_x_state_id"
        <?php } ?>
        data-table="unit"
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
loadjs.ready("funitedit", function() {
    var options = { name: "x_state_id", selectId: "funitedit_x_state_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitedit.lists.state_id?.lookupOptions.length) {
        options.data = { id: "x_state_id", form: "funitedit" };
    } else {
        options.ajax = { id: "x_state_id", form: "funitedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.state_id.selectOptions);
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
        <label id="elh_unit_lga_id" for="x_lga_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->lga_id->caption() ?><?= $Page->lga_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->lga_id->cellAttributes() ?>>
<span id="el_unit_lga_id">
    <select
        id="x_lga_id"
        name="x_lga_id"
        class="form-select ew-select<?= $Page->lga_id->isInvalidClass() ?>"
        <?php if (!$Page->lga_id->IsNativeSelect) { ?>
        data-select2-id="funitedit_x_lga_id"
        <?php } ?>
        data-table="unit"
        data-field="x_lga_id"
        data-value-separator="<?= $Page->lga_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->lga_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->lga_id->editAttributes() ?>>
        <?= $Page->lga_id->selectOptionListHtml("x_lga_id") ?>
    </select>
    <?= $Page->lga_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->lga_id->getErrorMessage() ?></div>
<?= $Page->lga_id->Lookup->getParamTag($Page, "p_x_lga_id") ?>
<?php if (!$Page->lga_id->IsNativeSelect) { ?>
<script>
loadjs.ready("funitedit", function() {
    var options = { name: "x_lga_id", selectId: "funitedit_x_lga_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitedit.lists.lga_id?.lookupOptions.length) {
        options.data = { id: "x_lga_id", form: "funitedit" };
    } else {
        options.ajax = { id: "x_lga_id", form: "funitedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.lga_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->ward_id->Visible) { // ward_id ?>
    <div id="r_ward_id"<?= $Page->ward_id->rowAttributes() ?>>
        <label id="elh_unit_ward_id" for="x_ward_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->ward_id->caption() ?><?= $Page->ward_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->ward_id->cellAttributes() ?>>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn() && !$Page->userIDAllow("edit")) { // Non system admin ?>
<span<?= $Page->ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->ward_id->getDisplayValue($Page->ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="unit" data-field="x_ward_id" data-hidden="1" name="x_ward_id" id="x_ward_id" value="<?= HtmlEncode($Page->ward_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el_unit_ward_id">
    <select
        id="x_ward_id"
        name="x_ward_id"
        class="form-select ew-select<?= $Page->ward_id->isInvalidClass() ?>"
        <?php if (!$Page->ward_id->IsNativeSelect) { ?>
        data-select2-id="funitedit_x_ward_id"
        <?php } ?>
        data-table="unit"
        data-field="x_ward_id"
        data-value-separator="<?= $Page->ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->ward_id->getPlaceHolder()) ?>"
        <?= $Page->ward_id->editAttributes() ?>>
        <?= $Page->ward_id->selectOptionListHtml("x_ward_id") ?>
    </select>
    <?= $Page->ward_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->ward_id->getErrorMessage() ?></div>
<?= $Page->ward_id->Lookup->getParamTag($Page, "p_x_ward_id") ?>
<?php if (!$Page->ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("funitedit", function() {
    var options = { name: "x_ward_id", selectId: "funitedit_x_ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitedit.lists.ward_id?.lookupOptions.length) {
        options.data = { id: "x_ward_id", form: "funitedit" };
    } else {
        options.ajax = { id: "x_ward_id", form: "funitedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Pullingunitmane->Visible) { // Pullingunitmane ?>
    <div id="r_Pullingunitmane"<?= $Page->Pullingunitmane->rowAttributes() ?>>
        <label id="elh_unit_Pullingunitmane" for="x_Pullingunitmane" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Pullingunitmane->caption() ?><?= $Page->Pullingunitmane->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Pullingunitmane->cellAttributes() ?>>
<span id="el_unit_Pullingunitmane">
<input type="<?= $Page->Pullingunitmane->getInputTextType() ?>" name="x_Pullingunitmane" id="x_Pullingunitmane" data-table="unit" data-field="x_Pullingunitmane" value="<?= $Page->Pullingunitmane->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->Pullingunitmane->formatPattern()) ?>"<?= $Page->Pullingunitmane->editAttributes() ?> aria-describedby="x_Pullingunitmane_help">
<?= $Page->Pullingunitmane->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Pullingunitmane->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->unitcode->Visible) { // unitcode ?>
    <div id="r_unitcode"<?= $Page->unitcode->rowAttributes() ?>>
        <label id="elh_unit_unitcode" for="x_unitcode" class="<?= $Page->LeftColumnClass ?>"><?= $Page->unitcode->caption() ?><?= $Page->unitcode->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->unitcode->cellAttributes() ?>>
<span id="el_unit_unitcode">
<input type="<?= $Page->unitcode->getInputTextType() ?>" name="x_unitcode" id="x_unitcode" data-table="unit" data-field="x_unitcode" value="<?= $Page->unitcode->EditValue ?>" size="30" maxlength="50" data-format-pattern="<?= HtmlEncode($Page->unitcode->formatPattern()) ?>"<?= $Page->unitcode->editAttributes() ?> aria-describedby="x_unitcode_help">
<?= $Page->unitcode->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->unitcode->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status"<?= $Page->status->rowAttributes() ?>>
        <label id="elh_unit_status" class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?><?= $Page->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span id="el_unit_status">
<template id="tp_x_status">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="unit" data-field="x_status" name="x_status" id="x_status"<?= $Page->status->editAttributes() ?>>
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
    data-table="unit"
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
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="funitedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="funitedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("unit");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
