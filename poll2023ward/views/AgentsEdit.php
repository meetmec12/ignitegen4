<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$AgentsEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fagentsedit" id="fagentsedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { agents: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fagentsedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fagentsedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["FullName", [fields.FullName.visible && fields.FullName.required ? ew.Validators.required(fields.FullName.caption) : null], fields.FullName.isInvalid],
            ["State_id", [fields.State_id.visible && fields.State_id.required ? ew.Validators.required(fields.State_id.caption) : null], fields.State_id.isInvalid],
            ["LGA_id", [fields.LGA_id.visible && fields.LGA_id.required ? ew.Validators.required(fields.LGA_id.caption) : null], fields.LGA_id.isInvalid],
            ["Ward_id", [fields.Ward_id.visible && fields.Ward_id.required ? ew.Validators.required(fields.Ward_id.caption) : null], fields.Ward_id.isInvalid],
            ["Unit_id", [fields.Unit_id.visible && fields.Unit_id.required ? ew.Validators.required(fields.Unit_id.caption) : null, ew.Validators.integer], fields.Unit_id.isInvalid],
            ["_Username", [fields._Username.visible && fields._Username.required ? ew.Validators.required(fields._Username.caption) : null], fields._Username.isInvalid],
            ["_Password", [fields._Password.visible && fields._Password.required ? ew.Validators.required(fields._Password.caption) : null], fields._Password.isInvalid],
            ["Phone", [fields.Phone.visible && fields.Phone.required ? ew.Validators.required(fields.Phone.caption) : null], fields.Phone.isInvalid],
            ["_Email", [fields._Email.visible && fields._Email.required ? ew.Validators.required(fields._Email.caption) : null], fields._Email.isInvalid],
            ["Activated", [fields.Activated.visible && fields.Activated.required ? ew.Validators.required(fields.Activated.caption) : null], fields.Activated.isInvalid],
            ["_Userlevel", [fields._Userlevel.visible && fields._Userlevel.required ? ew.Validators.required(fields._Userlevel.caption) : null], fields._Userlevel.isInvalid],
            ["Location", [fields.Location.visible && fields.Location.required ? ew.Validators.required(fields.Location.caption) : null], fields.Location.isInvalid]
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
            "State_id": <?= $Page->State_id->toClientList($Page) ?>,
            "LGA_id": <?= $Page->LGA_id->toClientList($Page) ?>,
            "Ward_id": <?= $Page->Ward_id->toClientList($Page) ?>,
            "Activated": <?= $Page->Activated->toClientList($Page) ?>,
            "_Userlevel": <?= $Page->_Userlevel->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="agents">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->FullName->Visible) { // FullName ?>
    <div id="r_FullName"<?= $Page->FullName->rowAttributes() ?>>
        <label id="elh_agents_FullName" for="x_FullName" class="<?= $Page->LeftColumnClass ?>"><?= $Page->FullName->caption() ?><?= $Page->FullName->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->FullName->cellAttributes() ?>>
<span id="el_agents_FullName">
<input type="<?= $Page->FullName->getInputTextType() ?>" name="x_FullName" id="x_FullName" data-table="agents" data-field="x_FullName" value="<?= $Page->FullName->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->FullName->formatPattern()) ?>"<?= $Page->FullName->editAttributes() ?> aria-describedby="x_FullName_help">
<?= $Page->FullName->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->FullName->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
    <div id="r_State_id"<?= $Page->State_id->rowAttributes() ?>>
        <label id="elh_agents_State_id" for="x_State_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->State_id->caption() ?><?= $Page->State_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->State_id->cellAttributes() ?>>
<span id="el_agents_State_id">
    <select
        id="x_State_id"
        name="x_State_id"
        class="form-select ew-select<?= $Page->State_id->isInvalidClass() ?>"
        <?php if (!$Page->State_id->IsNativeSelect) { ?>
        data-select2-id="fagentsedit_x_State_id"
        <?php } ?>
        data-table="agents"
        data-field="x_State_id"
        data-value-separator="<?= $Page->State_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->State_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->State_id->editAttributes() ?>>
        <?= $Page->State_id->selectOptionListHtml("x_State_id") ?>
    </select>
    <?= $Page->State_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->State_id->getErrorMessage() ?></div>
<?= $Page->State_id->Lookup->getParamTag($Page, "p_x_State_id") ?>
<?php if (!$Page->State_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentsedit", function() {
    var options = { name: "x_State_id", selectId: "fagentsedit_x_State_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentsedit.lists.State_id?.lookupOptions.length) {
        options.data = { id: "x_State_id", form: "fagentsedit" };
    } else {
        options.ajax = { id: "x_State_id", form: "fagentsedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.State_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
    <div id="r_LGA_id"<?= $Page->LGA_id->rowAttributes() ?>>
        <label id="elh_agents_LGA_id" for="x_LGA_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->LGA_id->caption() ?><?= $Page->LGA_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->LGA_id->cellAttributes() ?>>
<span id="el_agents_LGA_id">
    <select
        id="x_LGA_id"
        name="x_LGA_id"
        class="form-select ew-select<?= $Page->LGA_id->isInvalidClass() ?>"
        <?php if (!$Page->LGA_id->IsNativeSelect) { ?>
        data-select2-id="fagentsedit_x_LGA_id"
        <?php } ?>
        data-table="agents"
        data-field="x_LGA_id"
        data-value-separator="<?= $Page->LGA_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->LGA_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->LGA_id->editAttributes() ?>>
        <?= $Page->LGA_id->selectOptionListHtml("x_LGA_id") ?>
    </select>
    <?= $Page->LGA_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->LGA_id->getErrorMessage() ?></div>
<?= $Page->LGA_id->Lookup->getParamTag($Page, "p_x_LGA_id") ?>
<?php if (!$Page->LGA_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentsedit", function() {
    var options = { name: "x_LGA_id", selectId: "fagentsedit_x_LGA_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentsedit.lists.LGA_id?.lookupOptions.length) {
        options.data = { id: "x_LGA_id", form: "fagentsedit" };
    } else {
        options.ajax = { id: "x_LGA_id", form: "fagentsedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.LGA_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
    <div id="r_Ward_id"<?= $Page->Ward_id->rowAttributes() ?>>
        <label id="elh_agents_Ward_id" for="x_Ward_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Ward_id->caption() ?><?= $Page->Ward_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Ward_id->cellAttributes() ?>>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn() && !$Page->userIDAllow("edit")) { // Non system admin ?>
<span<?= $Page->Ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Ward_id->getDisplayValue($Page->Ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="agents" data-field="x_Ward_id" data-hidden="1" name="x_Ward_id" id="x_Ward_id" value="<?= HtmlEncode($Page->Ward_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el_agents_Ward_id">
    <select
        id="x_Ward_id"
        name="x_Ward_id"
        class="form-select ew-select<?= $Page->Ward_id->isInvalidClass() ?>"
        <?php if (!$Page->Ward_id->IsNativeSelect) { ?>
        data-select2-id="fagentsedit_x_Ward_id"
        <?php } ?>
        data-table="agents"
        data-field="x_Ward_id"
        data-value-separator="<?= $Page->Ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Ward_id->getPlaceHolder()) ?>"
        <?= $Page->Ward_id->editAttributes() ?>>
        <?= $Page->Ward_id->selectOptionListHtml("x_Ward_id") ?>
    </select>
    <?= $Page->Ward_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Ward_id->getErrorMessage() ?></div>
<?= $Page->Ward_id->Lookup->getParamTag($Page, "p_x_Ward_id") ?>
<?php if (!$Page->Ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentsedit", function() {
    var options = { name: "x_Ward_id", selectId: "fagentsedit_x_Ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentsedit.lists.Ward_id?.lookupOptions.length) {
        options.data = { id: "x_Ward_id", form: "fagentsedit" };
    } else {
        options.ajax = { id: "x_Ward_id", form: "fagentsedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.Ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
    <div id="r_Unit_id"<?= $Page->Unit_id->rowAttributes() ?>>
        <label id="elh_agents_Unit_id" for="x_Unit_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Unit_id->caption() ?><?= $Page->Unit_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Unit_id->cellAttributes() ?>>
<span id="el_agents_Unit_id">
<input type="<?= $Page->Unit_id->getInputTextType() ?>" name="x_Unit_id" id="x_Unit_id" data-table="agents" data-field="x_Unit_id" value="<?= $Page->Unit_id->EditValue ?>" size="30" data-format-pattern="<?= HtmlEncode($Page->Unit_id->formatPattern()) ?>"<?= $Page->Unit_id->editAttributes() ?> aria-describedby="x_Unit_id_help">
<?= $Page->Unit_id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Unit_id->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
    <div id="r__Username"<?= $Page->_Username->rowAttributes() ?>>
        <label id="elh_agents__Username" for="x__Username" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Username->caption() ?><?= $Page->_Username->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Username->cellAttributes() ?>>
<span id="el_agents__Username">
<input type="<?= $Page->_Username->getInputTextType() ?>" name="x__Username" id="x__Username" data-table="agents" data-field="x__Username" value="<?= $Page->_Username->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Username->formatPattern()) ?>"<?= $Page->_Username->editAttributes() ?> aria-describedby="x__Username_help">
<?= $Page->_Username->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_Username->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Password->Visible) { // Password ?>
    <div id="r__Password"<?= $Page->_Password->rowAttributes() ?>>
        <label id="elh_agents__Password" for="x__Password" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Password->caption() ?><?= $Page->_Password->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Password->cellAttributes() ?>>
<span id="el_agents__Password">
<div class="input-group">
    <input type="password" name="x__Password" id="x__Password" autocomplete="new-password" data-table="agents" data-field="x__Password" value="<?= $Page->_Password->EditValue ?>" size="30" maxlength="150"<?= $Page->_Password->editAttributes() ?> aria-describedby="x__Password_help">
    <button type="button" class="btn btn-default ew-toggle-password rounded-end" data-ew-action="password"><i class="fa-solid fa-eye"></i></button>
</div>
<?= $Page->_Password->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_Password->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
    <div id="r_Phone"<?= $Page->Phone->rowAttributes() ?>>
        <label id="elh_agents_Phone" for="x_Phone" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Phone->caption() ?><?= $Page->Phone->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Phone->cellAttributes() ?>>
<span id="el_agents_Phone">
<input type="<?= $Page->Phone->getInputTextType() ?>" name="x_Phone" id="x_Phone" data-table="agents" data-field="x_Phone" value="<?= $Page->Phone->EditValue ?>" size="30" maxlength="11" data-format-pattern="<?= HtmlEncode($Page->Phone->formatPattern()) ?>"<?= $Page->Phone->editAttributes() ?> aria-describedby="x_Phone_help">
<?= $Page->Phone->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Phone->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
    <div id="r__Email"<?= $Page->_Email->rowAttributes() ?>>
        <label id="elh_agents__Email" for="x__Email" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Email->caption() ?><?= $Page->_Email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Email->cellAttributes() ?>>
<span id="el_agents__Email">
<input type="<?= $Page->_Email->getInputTextType() ?>" name="x__Email" id="x__Email" data-table="agents" data-field="x__Email" value="<?= $Page->_Email->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Email->formatPattern()) ?>"<?= $Page->_Email->editAttributes() ?> aria-describedby="x__Email_help">
<?= $Page->_Email->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_Email->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
    <div id="r_Activated"<?= $Page->Activated->rowAttributes() ?>>
        <label id="elh_agents_Activated" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Activated->caption() ?><?= $Page->Activated->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Activated->cellAttributes() ?>>
<span id="el_agents_Activated">
<template id="tp_x_Activated">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="agents" data-field="x_Activated" name="x_Activated" id="x_Activated"<?= $Page->Activated->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_Activated" class="ew-item-list"></div>
<selection-list hidden
    id="x_Activated"
    name="x_Activated"
    value="<?= HtmlEncode($Page->Activated->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_Activated"
    data-target="dsl_x_Activated"
    data-repeatcolumn="5"
    class="form-control<?= $Page->Activated->isInvalidClass() ?>"
    data-table="agents"
    data-field="x_Activated"
    data-value-separator="<?= $Page->Activated->displayValueSeparatorAttribute() ?>"
    <?= $Page->Activated->editAttributes() ?>></selection-list>
<?= $Page->Activated->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Activated->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
    <div id="r__Userlevel"<?= $Page->_Userlevel->rowAttributes() ?>>
        <label id="elh_agents__Userlevel" for="x__Userlevel" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Userlevel->caption() ?><?= $Page->_Userlevel->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Userlevel->cellAttributes() ?>>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn()) { // Non system admin ?>
<span id="el_agents__Userlevel">
<span class="form-control-plaintext"><?= $Page->_Userlevel->getDisplayValue($Page->_Userlevel->EditValue) ?></span>
</span>
<?php } else { ?>
<span id="el_agents__Userlevel">
    <select
        id="x__Userlevel"
        name="x__Userlevel"
        class="form-select ew-select<?= $Page->_Userlevel->isInvalidClass() ?>"
        <?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
        data-select2-id="fagentsedit_x__Userlevel"
        <?php } ?>
        data-table="agents"
        data-field="x__Userlevel"
        data-value-separator="<?= $Page->_Userlevel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->_Userlevel->getPlaceHolder()) ?>"
        <?= $Page->_Userlevel->editAttributes() ?>>
        <?= $Page->_Userlevel->selectOptionListHtml("x__Userlevel") ?>
    </select>
    <?= $Page->_Userlevel->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->_Userlevel->getErrorMessage() ?></div>
<?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentsedit", function() {
    var options = { name: "x__Userlevel", selectId: "fagentsedit_x__Userlevel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentsedit.lists._Userlevel?.lookupOptions.length) {
        options.data = { id: "x__Userlevel", form: "fagentsedit" };
    } else {
        options.ajax = { id: "x__Userlevel", form: "fagentsedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields._Userlevel.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
    <div id="r_Location"<?= $Page->Location->rowAttributes() ?>>
        <label id="elh_agents_Location" for="x_Location" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Location->caption() ?><?= $Page->Location->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Location->cellAttributes() ?>>
<span id="el_agents_Location">
<input type="<?= $Page->Location->getInputTextType() ?>" name="x_Location" id="x_Location" data-table="agents" data-field="x_Location" value="<?= $Page->Location->EditValue ?>" size="30" maxlength="255" data-format-pattern="<?= HtmlEncode($Page->Location->formatPattern()) ?>"<?= $Page->Location->editAttributes() ?> aria-describedby="x_Location_help">
<?= $Page->Location->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Location->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="agents" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fagentsedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fagentsedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("agents");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
