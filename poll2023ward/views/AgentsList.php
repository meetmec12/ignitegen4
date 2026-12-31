<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$AgentsList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { agents: currentTable } });
var currentPageID = ew.PAGE_ID = "list";
var currentForm;
var <?= $Page->FormName ?>;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("<?= $Page->FormName ?>")
        .setPageId("list")
        .setSubmitWithFetch(<?= $Page->UseAjaxActions ? "true" : "false" ?>)
        .setFormKeyCountName("<?= $Page->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["FullName", [fields.FullName.visible && fields.FullName.required ? ew.Validators.required(fields.FullName.caption) : null], fields.FullName.isInvalid],
            ["State_id", [fields.State_id.visible && fields.State_id.required ? ew.Validators.required(fields.State_id.caption) : null], fields.State_id.isInvalid],
            ["LGA_id", [fields.LGA_id.visible && fields.LGA_id.required ? ew.Validators.required(fields.LGA_id.caption) : null], fields.LGA_id.isInvalid],
            ["Ward_id", [fields.Ward_id.visible && fields.Ward_id.required ? ew.Validators.required(fields.Ward_id.caption) : null], fields.Ward_id.isInvalid],
            ["Unit_id", [fields.Unit_id.visible && fields.Unit_id.required ? ew.Validators.required(fields.Unit_id.caption) : null, ew.Validators.integer], fields.Unit_id.isInvalid],
            ["_Username", [fields._Username.visible && fields._Username.required ? ew.Validators.required(fields._Username.caption) : null], fields._Username.isInvalid],
            ["Phone", [fields.Phone.visible && fields.Phone.required ? ew.Validators.required(fields.Phone.caption) : null], fields.Phone.isInvalid],
            ["_Email", [fields._Email.visible && fields._Email.required ? ew.Validators.required(fields._Email.caption) : null], fields._Email.isInvalid],
            ["Activated", [fields.Activated.visible && fields.Activated.required ? ew.Validators.required(fields.Activated.caption) : null], fields.Activated.isInvalid],
            ["_Userlevel", [fields._Userlevel.visible && fields._Userlevel.required ? ew.Validators.required(fields._Userlevel.caption) : null], fields._Userlevel.isInvalid],
            ["Location", [fields.Location.visible && fields.Location.required ? ew.Validators.required(fields.Location.caption) : null], fields.Location.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["FullName",false],["State_id",false],["LGA_id",false],["Ward_id",false],["Unit_id",false],["_Username",false],["Phone",false],["_Email",false],["Activated",false],["_Userlevel",false],["Location",false]];
                if (fields.some(field => ew.valueChanged(fobj, rowIndex, ...field)))
                    return false;
                return true;
            }
        )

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
window.Tabulator || loadjs([
    ew.PATH_BASE + "js/tabulator.min.js?v=24.16.8",
    ew.PATH_BASE + "css/<?= CssFile("tabulator_bootstrap5.css", false) ?>?v=24.16.8"
], "import");
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($Page->TotalRecords > 0 && $Page->ExportOptions->visible()) { ?>
<?php $Page->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->ImportOptions->visible()) { ?>
<?php $Page->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->SearchOptions->visible()) { ?>
<?php $Page->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($Page->FilterOptions->visible()) { ?>
<?php $Page->FilterOptions->render("body") ?>
<?php } ?>
</div>
<?php } ?>
<?php if ($Page->ShowCurrentFilter) { ?>
<?php $Page->showFilterList() ?>
<?php } ?>
<?php if (!$Page->IsModal) { ?>
<form name="fagentssrch" id="fagentssrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fagentssrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { agents: currentTable } });
var currentForm;
var fagentssrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fagentssrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

        // Add fields
        .addFields([
            ["State_id", [], fields.State_id.isInvalid],
            ["LGA_id", [], fields.LGA_id.isInvalid],
            ["Ward_id", [], fields.Ward_id.isInvalid],
            ["Unit_id", [ew.Validators.integer], fields.Unit_id.isInvalid],
            ["Phone", [], fields.Phone.isInvalid],
            ["Activated", [], fields.Activated.isInvalid],
            ["_Userlevel", [], fields._Userlevel.isInvalid]
        ])
        // Validate form
        .setValidate(
            async function () {
                if (!this.validateRequired)
                    return true; // Ignore validation
                let fobj = this.getForm();

                // Validate fields
                if (!this.validateFields())
                    return false;

                // Call Form_CustomValidate event
                if (!(await this.customValidate?.(fobj) ?? true)) {
                    this.focus();
                    return false;
                }
                return true;
            }
        )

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

        // Filters
        .setFilterList(<?= $Page->getFilterList() ?>)
        .build();
    window[form.id] = form;
    currentSearchForm = form;
    loadjs.done(form.id);
});
</script>
<input type="hidden" name="cmd" value="search">
<?php if ($Security->canSearch()) { ?>
<?php if (!$Page->isExport() && !($Page->CurrentAction && $Page->CurrentAction != "search") && $Page->hasSearchFields()) { ?>
<div class="ew-extended-search container-fluid ps-2">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = RowType::SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->State_id->Visible) { // State_id ?>
<?php
if (!$Page->State_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_State_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->State_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_State_id" class="ew-search-caption ew-label"><?= $Page->State_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_State_id" id="z_State_id" value="=">
</div>
        </div>
        <div id="el_agents_State_id" class="ew-search-field">
    <select
        id="x_State_id"
        name="x_State_id"
        class="form-select ew-select<?= $Page->State_id->isInvalidClass() ?>"
        <?php if (!$Page->State_id->IsNativeSelect) { ?>
        data-select2-id="fagentssrch_x_State_id"
        <?php } ?>
        data-table="agents"
        data-field="x_State_id"
        data-value-separator="<?= $Page->State_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->State_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->State_id->editAttributes() ?>>
        <?= $Page->State_id->selectOptionListHtml("x_State_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->State_id->getErrorMessage(false) ?></div>
<?= $Page->State_id->Lookup->getParamTag($Page, "p_x_State_id") ?>
<?php if (!$Page->State_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentssrch", function() {
    var options = { name: "x_State_id", selectId: "fagentssrch_x_State_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentssrch.lists.State_id?.lookupOptions.length) {
        options.data = { id: "x_State_id", form: "fagentssrch" };
    } else {
        options.ajax = { id: "x_State_id", form: "fagentssrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.State_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
<?php
if (!$Page->LGA_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_LGA_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->LGA_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_LGA_id" class="ew-search-caption ew-label"><?= $Page->LGA_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_LGA_id" id="z_LGA_id" value="=">
</div>
        </div>
        <div id="el_agents_LGA_id" class="ew-search-field">
    <select
        id="x_LGA_id"
        name="x_LGA_id"
        class="form-select ew-select<?= $Page->LGA_id->isInvalidClass() ?>"
        <?php if (!$Page->LGA_id->IsNativeSelect) { ?>
        data-select2-id="fagentssrch_x_LGA_id"
        <?php } ?>
        data-table="agents"
        data-field="x_LGA_id"
        data-value-separator="<?= $Page->LGA_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->LGA_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->LGA_id->editAttributes() ?>>
        <?= $Page->LGA_id->selectOptionListHtml("x_LGA_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->LGA_id->getErrorMessage(false) ?></div>
<?= $Page->LGA_id->Lookup->getParamTag($Page, "p_x_LGA_id") ?>
<?php if (!$Page->LGA_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentssrch", function() {
    var options = { name: "x_LGA_id", selectId: "fagentssrch_x_LGA_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentssrch.lists.LGA_id?.lookupOptions.length) {
        options.data = { id: "x_LGA_id", form: "fagentssrch" };
    } else {
        options.ajax = { id: "x_LGA_id", form: "fagentssrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.LGA_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
<?php
if (!$Page->Ward_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Ward_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Ward_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Ward_id" class="ew-search-caption ew-label"><?= $Page->Ward_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Ward_id" id="z_Ward_id" value="=">
</div>
        </div>
        <div id="el_agents_Ward_id" class="ew-search-field">
    <select
        id="x_Ward_id"
        name="x_Ward_id"
        class="form-select ew-select<?= $Page->Ward_id->isInvalidClass() ?>"
        <?php if (!$Page->Ward_id->IsNativeSelect) { ?>
        data-select2-id="fagentssrch_x_Ward_id"
        <?php } ?>
        data-table="agents"
        data-field="x_Ward_id"
        data-value-separator="<?= $Page->Ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Ward_id->getPlaceHolder()) ?>"
        <?= $Page->Ward_id->editAttributes() ?>>
        <?= $Page->Ward_id->selectOptionListHtml("x_Ward_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->Ward_id->getErrorMessage(false) ?></div>
<?= $Page->Ward_id->Lookup->getParamTag($Page, "p_x_Ward_id") ?>
<?php if (!$Page->Ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentssrch", function() {
    var options = { name: "x_Ward_id", selectId: "fagentssrch_x_Ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentssrch.lists.Ward_id?.lookupOptions.length) {
        options.data = { id: "x_Ward_id", form: "fagentssrch" };
    } else {
        options.ajax = { id: "x_Ward_id", form: "fagentssrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.Ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
<?php
if (!$Page->Unit_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Unit_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Unit_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Unit_id" class="ew-search-caption ew-label"><?= $Page->Unit_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Unit_id" id="z_Unit_id" value="=">
</div>
        </div>
        <div id="el_agents_Unit_id" class="ew-search-field">
<input type="<?= $Page->Unit_id->getInputTextType() ?>" name="x_Unit_id" id="x_Unit_id" data-table="agents" data-field="x_Unit_id" value="<?= $Page->Unit_id->EditValue ?>" size="30" data-format-pattern="<?= HtmlEncode($Page->Unit_id->formatPattern()) ?>"<?= $Page->Unit_id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Unit_id->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
<?php
if (!$Page->Phone->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Phone" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Phone->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Phone" class="ew-search-caption ew-label"><?= $Page->Phone->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_Phone" id="z_Phone" value="LIKE">
</div>
        </div>
        <div id="el_agents_Phone" class="ew-search-field">
<input type="<?= $Page->Phone->getInputTextType() ?>" name="x_Phone" id="x_Phone" data-table="agents" data-field="x_Phone" value="<?= $Page->Phone->EditValue ?>" size="30" maxlength="11" data-format-pattern="<?= HtmlEncode($Page->Phone->formatPattern()) ?>"<?= $Page->Phone->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Phone->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
<?php
if (!$Page->Activated->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Activated" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Activated->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->Activated->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Activated" id="z_Activated" value="=">
</div>
        </div>
        <div id="el_agents_Activated" class="ew-search-field">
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
    value="<?= HtmlEncode($Page->Activated->AdvancedSearch->SearchValue) ?>"
    data-type="select-one"
    data-template="tp_x_Activated"
    data-target="dsl_x_Activated"
    data-repeatcolumn="5"
    class="form-control<?= $Page->Activated->isInvalidClass() ?>"
    data-table="agents"
    data-field="x_Activated"
    data-value-separator="<?= $Page->Activated->displayValueSeparatorAttribute() ?>"
    <?= $Page->Activated->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->Activated->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
<?php
if (!$Page->_Userlevel->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs__Userlevel" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->_Userlevel->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x__Userlevel" class="ew-search-caption ew-label"><?= $Page->_Userlevel->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z__Userlevel" id="z__Userlevel" value="=">
</div>
        </div>
        <div id="el_agents__Userlevel" class="ew-search-field">
<?php if (!$Security->isAdmin() && $Security->isLoggedIn()) { // Non system admin ?>
<span class="form-control-plaintext"><?= $Page->_Userlevel->getDisplayValue($Page->_Userlevel->EditValue) ?></span>
<?php } else { ?>
    <select
        id="x__Userlevel"
        name="x__Userlevel"
        class="form-select ew-select<?= $Page->_Userlevel->isInvalidClass() ?>"
        <?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
        data-select2-id="fagentssrch_x__Userlevel"
        <?php } ?>
        data-table="agents"
        data-field="x__Userlevel"
        data-value-separator="<?= $Page->_Userlevel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->_Userlevel->getPlaceHolder()) ?>"
        <?= $Page->_Userlevel->editAttributes() ?>>
        <?= $Page->_Userlevel->selectOptionListHtml("x__Userlevel") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->_Userlevel->getErrorMessage(false) ?></div>
<?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
<script>
loadjs.ready("fagentssrch", function() {
    var options = { name: "x__Userlevel", selectId: "fagentssrch_x__Userlevel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fagentssrch.lists._Userlevel?.lookupOptions.length) {
        options.data = { id: "x__Userlevel", form: "fagentssrch" };
    } else {
        options.ajax = { id: "x__Userlevel", form: "fagentssrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields._Userlevel.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->SearchColumnCount > 0) { ?>
   <div class="col-sm-auto mb-3">
       <button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?= $Language->phrase("SearchBtn") ?></button>
   </div>
<?php } ?>
</div><!-- /.row -->
</div><!-- /.ew-extended-search -->
<?php } ?>
<?php } ?>
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="list<?= ($Page->TotalRecords == 0 && !$Page->isAdd()) ? " ew-no-record" : "" ?>">
<div id="ew-header-options">
<?php $Page->HeaderOptions?->render("body") ?>
</div>
<div id="ew-list">
<?php if ($Page->TotalRecords > 0 || $Page->CurrentAction) { ?>
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="agents">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_agents" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_agentslist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Page->RowType = RowType::HEADER;

// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->FullName->Visible) { // FullName ?>
        <th data-name="FullName" class="<?= $Page->FullName->headerCellClass() ?>"><div id="elh_agents_FullName" class="agents_FullName"><?= $Page->renderFieldHeader($Page->FullName) ?></div></th>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
        <th data-name="State_id" class="<?= $Page->State_id->headerCellClass() ?>"><div id="elh_agents_State_id" class="agents_State_id"><?= $Page->renderFieldHeader($Page->State_id) ?></div></th>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <th data-name="LGA_id" class="<?= $Page->LGA_id->headerCellClass() ?>"><div id="elh_agents_LGA_id" class="agents_LGA_id"><?= $Page->renderFieldHeader($Page->LGA_id) ?></div></th>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <th data-name="Ward_id" class="<?= $Page->Ward_id->headerCellClass() ?>"><div id="elh_agents_Ward_id" class="agents_Ward_id"><?= $Page->renderFieldHeader($Page->Ward_id) ?></div></th>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <th data-name="Unit_id" class="<?= $Page->Unit_id->headerCellClass() ?>"><div id="elh_agents_Unit_id" class="agents_Unit_id"><?= $Page->renderFieldHeader($Page->Unit_id) ?></div></th>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
        <th data-name="_Username" class="<?= $Page->_Username->headerCellClass() ?>"><div id="elh_agents__Username" class="agents__Username"><?= $Page->renderFieldHeader($Page->_Username) ?></div></th>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
        <th data-name="Phone" class="<?= $Page->Phone->headerCellClass() ?>"><div id="elh_agents_Phone" class="agents_Phone"><?= $Page->renderFieldHeader($Page->Phone) ?></div></th>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
        <th data-name="_Email" class="<?= $Page->_Email->headerCellClass() ?>"><div id="elh_agents__Email" class="agents__Email"><?= $Page->renderFieldHeader($Page->_Email) ?></div></th>
<?php } ?>
<?php if ($Page->Activated->Visible) { // Activated ?>
        <th data-name="Activated" class="<?= $Page->Activated->headerCellClass() ?>"><div id="elh_agents_Activated" class="agents_Activated"><?= $Page->renderFieldHeader($Page->Activated) ?></div></th>
<?php } ?>
<?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
        <th data-name="_Userlevel" class="<?= $Page->_Userlevel->headerCellClass() ?>"><div id="elh_agents__Userlevel" class="agents__Userlevel"><?= $Page->renderFieldHeader($Page->_Userlevel) ?></div></th>
<?php } ?>
<?php if ($Page->Location->Visible) { // Location ?>
        <th data-name="Location" class="<?= $Page->Location->headerCellClass() ?>"><div id="elh_agents_Location" class="agents_Location"><?= $Page->renderFieldHeader($Page->Location) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody data-page="<?= $Page->getPageNumber() ?>">
<?php
$Page->setupGrid();
$isInlineAddOrCopy = ($Page->isCopy() || $Page->isAdd());
while ($Page->RecordCount < $Page->StopRecord || $Page->RowIndex === '$rowindex$' || $isInlineAddOrCopy && $Page->RowIndex == 0) {
    if (
        $Page->CurrentRow !== false &&
        $Page->RowIndex !== '$rowindex$' &&
        (!$Page->isGridAdd() || $Page->CurrentMode == "copy") &&
        !($isInlineAddOrCopy && $Page->RowIndex == 0)
    ) {
        $Page->fetch();
    }
    $Page->RecordCount++;
    if ($Page->RecordCount >= $Page->StartRecord) {
        $Page->setupRow();

        // Skip 1) delete row / empty row for confirm page, 2) hidden row
        if (
            $Page->RowAction != "delete" &&
            $Page->RowAction != "insertdelete" &&
            !($Page->RowAction == "insert" && $Page->isConfirm() && $Page->emptyRow()) &&
            $Page->RowAction != "hide"
        ) {
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->FullName->Visible) { // FullName ?>
        <td data-name="FullName"<?= $Page->FullName->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_FullName" class="el_agents_FullName">
<input type="<?= $Page->FullName->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_FullName" id="x<?= $Page->RowIndex ?>_FullName" data-table="agents" data-field="x_FullName" value="<?= $Page->FullName->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->FullName->formatPattern()) ?>"<?= $Page->FullName->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->FullName->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x_FullName" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_FullName" id="o<?= $Page->RowIndex ?>_FullName" value="<?= HtmlEncode($Page->FullName->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_FullName" class="el_agents_FullName">
<input type="<?= $Page->FullName->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_FullName" id="x<?= $Page->RowIndex ?>_FullName" data-table="agents" data-field="x_FullName" value="<?= $Page->FullName->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->FullName->formatPattern()) ?>"<?= $Page->FullName->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->FullName->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_FullName" class="el_agents_FullName">
<span<?= $Page->FullName->viewAttributes() ?>>
<?= $Page->FullName->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->State_id->Visible) { // State_id ?>
        <td data-name="State_id"<?= $Page->State_id->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_State_id" class="el_agents_State_id">
    <select
        id="x<?= $Page->RowIndex ?>_State_id"
        name="x<?= $Page->RowIndex ?>_State_id"
        class="form-select ew-select<?= $Page->State_id->isInvalidClass() ?>"
        <?php if (!$Page->State_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_State_id"
        <?php } ?>
        data-table="agents"
        data-field="x_State_id"
        data-value-separator="<?= $Page->State_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->State_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->State_id->editAttributes() ?>>
        <?= $Page->State_id->selectOptionListHtml("x{$Page->RowIndex}_State_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->State_id->getErrorMessage() ?></div>
<?= $Page->State_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_State_id") ?>
<?php if (!$Page->State_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_State_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_State_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.State_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_State_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_State_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.State_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="agents" data-field="x_State_id" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_State_id" id="o<?= $Page->RowIndex ?>_State_id" value="<?= HtmlEncode($Page->State_id->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_State_id" class="el_agents_State_id">
    <select
        id="x<?= $Page->RowIndex ?>_State_id"
        name="x<?= $Page->RowIndex ?>_State_id"
        class="form-select ew-select<?= $Page->State_id->isInvalidClass() ?>"
        <?php if (!$Page->State_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_State_id"
        <?php } ?>
        data-table="agents"
        data-field="x_State_id"
        data-value-separator="<?= $Page->State_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->State_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->State_id->editAttributes() ?>>
        <?= $Page->State_id->selectOptionListHtml("x{$Page->RowIndex}_State_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->State_id->getErrorMessage() ?></div>
<?= $Page->State_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_State_id") ?>
<?php if (!$Page->State_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_State_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_State_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.State_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_State_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_State_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.State_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_State_id" class="el_agents_State_id">
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <td data-name="LGA_id"<?= $Page->LGA_id->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_LGA_id" class="el_agents_LGA_id">
    <select
        id="x<?= $Page->RowIndex ?>_LGA_id"
        name="x<?= $Page->RowIndex ?>_LGA_id"
        class="form-select ew-select<?= $Page->LGA_id->isInvalidClass() ?>"
        <?php if (!$Page->LGA_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_LGA_id"
        <?php } ?>
        data-table="agents"
        data-field="x_LGA_id"
        data-value-separator="<?= $Page->LGA_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->LGA_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->LGA_id->editAttributes() ?>>
        <?= $Page->LGA_id->selectOptionListHtml("x{$Page->RowIndex}_LGA_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->LGA_id->getErrorMessage() ?></div>
<?= $Page->LGA_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_LGA_id") ?>
<?php if (!$Page->LGA_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_LGA_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_LGA_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.LGA_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_LGA_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_LGA_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.LGA_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="agents" data-field="x_LGA_id" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_LGA_id" id="o<?= $Page->RowIndex ?>_LGA_id" value="<?= HtmlEncode($Page->LGA_id->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_LGA_id" class="el_agents_LGA_id">
    <select
        id="x<?= $Page->RowIndex ?>_LGA_id"
        name="x<?= $Page->RowIndex ?>_LGA_id"
        class="form-select ew-select<?= $Page->LGA_id->isInvalidClass() ?>"
        <?php if (!$Page->LGA_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_LGA_id"
        <?php } ?>
        data-table="agents"
        data-field="x_LGA_id"
        data-value-separator="<?= $Page->LGA_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->LGA_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->LGA_id->editAttributes() ?>>
        <?= $Page->LGA_id->selectOptionListHtml("x{$Page->RowIndex}_LGA_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->LGA_id->getErrorMessage() ?></div>
<?= $Page->LGA_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_LGA_id") ?>
<?php if (!$Page->LGA_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_LGA_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_LGA_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.LGA_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_LGA_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_LGA_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.LGA_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_LGA_id" class="el_agents_LGA_id">
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <td data-name="Ward_id"<?= $Page->Ward_id->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn() && !$Page->userIDAllow($Page->CurrentAction)) { // Non system admin ?>
<span<?= $Page->Ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Ward_id->getDisplayValue($Page->Ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="agents" data-field="x_Ward_id" data-hidden="1" name="x<?= $Page->RowIndex ?>_Ward_id" id="x<?= $Page->RowIndex ?>_Ward_id" value="<?= HtmlEncode($Page->Ward_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Ward_id" class="el_agents_Ward_id">
    <select
        id="x<?= $Page->RowIndex ?>_Ward_id"
        name="x<?= $Page->RowIndex ?>_Ward_id"
        class="form-select ew-select<?= $Page->Ward_id->isInvalidClass() ?>"
        <?php if (!$Page->Ward_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Ward_id"
        <?php } ?>
        data-table="agents"
        data-field="x_Ward_id"
        data-value-separator="<?= $Page->Ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Ward_id->getPlaceHolder()) ?>"
        <?= $Page->Ward_id->editAttributes() ?>>
        <?= $Page->Ward_id->selectOptionListHtml("x{$Page->RowIndex}_Ward_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->Ward_id->getErrorMessage() ?></div>
<?= $Page->Ward_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_Ward_id") ?>
<?php if (!$Page->Ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_Ward_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.Ward_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_Ward_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_Ward_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.Ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<input type="hidden" data-table="agents" data-field="x_Ward_id" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Ward_id" id="o<?= $Page->RowIndex ?>_Ward_id" value="<?= HtmlEncode($Page->Ward_id->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn() && !$Page->userIDAllow($Page->CurrentAction)) { // Non system admin ?>
<span<?= $Page->Ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Ward_id->getDisplayValue($Page->Ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="agents" data-field="x_Ward_id" data-hidden="1" name="x<?= $Page->RowIndex ?>_Ward_id" id="x<?= $Page->RowIndex ?>_Ward_id" value="<?= HtmlEncode($Page->Ward_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Ward_id" class="el_agents_Ward_id">
    <select
        id="x<?= $Page->RowIndex ?>_Ward_id"
        name="x<?= $Page->RowIndex ?>_Ward_id"
        class="form-select ew-select<?= $Page->Ward_id->isInvalidClass() ?>"
        <?php if (!$Page->Ward_id->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Ward_id"
        <?php } ?>
        data-table="agents"
        data-field="x_Ward_id"
        data-value-separator="<?= $Page->Ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Ward_id->getPlaceHolder()) ?>"
        <?= $Page->Ward_id->editAttributes() ?>>
        <?= $Page->Ward_id->selectOptionListHtml("x{$Page->RowIndex}_Ward_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->Ward_id->getErrorMessage() ?></div>
<?= $Page->Ward_id->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_Ward_id") ?>
<?php if (!$Page->Ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_Ward_id", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists.Ward_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_Ward_id", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_Ward_id", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields.Ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Ward_id" class="el_agents_Ward_id">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <td data-name="Unit_id"<?= $Page->Unit_id->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Unit_id" class="el_agents_Unit_id">
<input type="<?= $Page->Unit_id->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Unit_id" id="x<?= $Page->RowIndex ?>_Unit_id" data-table="agents" data-field="x_Unit_id" value="<?= $Page->Unit_id->EditValue ?>" size="30" data-format-pattern="<?= HtmlEncode($Page->Unit_id->formatPattern()) ?>"<?= $Page->Unit_id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Unit_id->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x_Unit_id" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Unit_id" id="o<?= $Page->RowIndex ?>_Unit_id" value="<?= HtmlEncode($Page->Unit_id->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Unit_id" class="el_agents_Unit_id">
<input type="<?= $Page->Unit_id->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Unit_id" id="x<?= $Page->RowIndex ?>_Unit_id" data-table="agents" data-field="x_Unit_id" value="<?= $Page->Unit_id->EditValue ?>" size="30" data-format-pattern="<?= HtmlEncode($Page->Unit_id->formatPattern()) ?>"<?= $Page->Unit_id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Unit_id->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Unit_id" class="el_agents_Unit_id">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->_Username->Visible) { // Username ?>
        <td data-name="_Username"<?= $Page->_Username->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Username" class="el_agents__Username">
<input type="<?= $Page->_Username->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>__Username" id="x<?= $Page->RowIndex ?>__Username" data-table="agents" data-field="x__Username" value="<?= $Page->_Username->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Username->formatPattern()) ?>"<?= $Page->_Username->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->_Username->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x__Username" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>__Username" id="o<?= $Page->RowIndex ?>__Username" value="<?= HtmlEncode($Page->_Username->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Username" class="el_agents__Username">
<input type="<?= $Page->_Username->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>__Username" id="x<?= $Page->RowIndex ?>__Username" data-table="agents" data-field="x__Username" value="<?= $Page->_Username->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Username->formatPattern()) ?>"<?= $Page->_Username->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->_Username->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Username" class="el_agents__Username">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Phone->Visible) { // Phone ?>
        <td data-name="Phone"<?= $Page->Phone->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Phone" class="el_agents_Phone">
<input type="<?= $Page->Phone->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Phone" id="x<?= $Page->RowIndex ?>_Phone" data-table="agents" data-field="x_Phone" value="<?= $Page->Phone->EditValue ?>" size="30" maxlength="11" data-format-pattern="<?= HtmlEncode($Page->Phone->formatPattern()) ?>"<?= $Page->Phone->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Phone->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x_Phone" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Phone" id="o<?= $Page->RowIndex ?>_Phone" value="<?= HtmlEncode($Page->Phone->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Phone" class="el_agents_Phone">
<input type="<?= $Page->Phone->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Phone" id="x<?= $Page->RowIndex ?>_Phone" data-table="agents" data-field="x_Phone" value="<?= $Page->Phone->EditValue ?>" size="30" maxlength="11" data-format-pattern="<?= HtmlEncode($Page->Phone->formatPattern()) ?>"<?= $Page->Phone->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Phone->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Phone" class="el_agents_Phone">
<span<?= $Page->Phone->viewAttributes() ?>>
<?= $Page->Phone->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->_Email->Visible) { // Email ?>
        <td data-name="_Email"<?= $Page->_Email->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Email" class="el_agents__Email">
<input type="<?= $Page->_Email->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>__Email" id="x<?= $Page->RowIndex ?>__Email" data-table="agents" data-field="x__Email" value="<?= $Page->_Email->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Email->formatPattern()) ?>"<?= $Page->_Email->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->_Email->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x__Email" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>__Email" id="o<?= $Page->RowIndex ?>__Email" value="<?= HtmlEncode($Page->_Email->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Email" class="el_agents__Email">
<input type="<?= $Page->_Email->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>__Email" id="x<?= $Page->RowIndex ?>__Email" data-table="agents" data-field="x__Email" value="<?= $Page->_Email->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Email->formatPattern()) ?>"<?= $Page->_Email->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->_Email->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Email" class="el_agents__Email">
<span<?= $Page->_Email->viewAttributes() ?>>
<?= $Page->_Email->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Activated->Visible) { // Activated ?>
        <td data-name="Activated"<?= $Page->Activated->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Activated" class="el_agents_Activated">
<template id="tp_x<?= $Page->RowIndex ?>_Activated">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="agents" data-field="x_Activated" name="x<?= $Page->RowIndex ?>_Activated" id="x<?= $Page->RowIndex ?>_Activated"<?= $Page->Activated->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_Activated" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_Activated"
    name="x<?= $Page->RowIndex ?>_Activated"
    value="<?= HtmlEncode($Page->Activated->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_Activated"
    data-target="dsl_x<?= $Page->RowIndex ?>_Activated"
    data-repeatcolumn="5"
    class="form-control<?= $Page->Activated->isInvalidClass() ?>"
    data-table="agents"
    data-field="x_Activated"
    data-value-separator="<?= $Page->Activated->displayValueSeparatorAttribute() ?>"
    <?= $Page->Activated->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->Activated->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x_Activated" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Activated" id="o<?= $Page->RowIndex ?>_Activated" value="<?= HtmlEncode($Page->Activated->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Activated" class="el_agents_Activated">
<template id="tp_x<?= $Page->RowIndex ?>_Activated">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="agents" data-field="x_Activated" name="x<?= $Page->RowIndex ?>_Activated" id="x<?= $Page->RowIndex ?>_Activated"<?= $Page->Activated->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_Activated" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_Activated"
    name="x<?= $Page->RowIndex ?>_Activated"
    value="<?= HtmlEncode($Page->Activated->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_Activated"
    data-target="dsl_x<?= $Page->RowIndex ?>_Activated"
    data-repeatcolumn="5"
    class="form-control<?= $Page->Activated->isInvalidClass() ?>"
    data-table="agents"
    data-field="x_Activated"
    data-value-separator="<?= $Page->Activated->displayValueSeparatorAttribute() ?>"
    <?= $Page->Activated->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->Activated->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Activated" class="el_agents_Activated">
<span<?= $Page->Activated->viewAttributes() ?>>
<?= $Page->Activated->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->_Userlevel->Visible) { // Userlevel ?>
        <td data-name="_Userlevel"<?= $Page->_Userlevel->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn()) { // Non system admin ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Userlevel" class="el_agents__Userlevel">
<span class="form-control-plaintext"><?= $Page->_Userlevel->getDisplayValue($Page->_Userlevel->EditValue) ?></span>
</span>
<?php } else { ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Userlevel" class="el_agents__Userlevel">
    <select
        id="x<?= $Page->RowIndex ?>__Userlevel"
        name="x<?= $Page->RowIndex ?>__Userlevel"
        class="form-select ew-select<?= $Page->_Userlevel->isInvalidClass() ?>"
        <?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>__Userlevel"
        <?php } ?>
        data-table="agents"
        data-field="x__Userlevel"
        data-value-separator="<?= $Page->_Userlevel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->_Userlevel->getPlaceHolder()) ?>"
        <?= $Page->_Userlevel->editAttributes() ?>>
        <?= $Page->_Userlevel->selectOptionListHtml("x{$Page->RowIndex}__Userlevel") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->_Userlevel->getErrorMessage() ?></div>
<?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>__Userlevel", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>__Userlevel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists._Userlevel?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>__Userlevel", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>__Userlevel", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields._Userlevel.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<input type="hidden" data-table="agents" data-field="x__Userlevel" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>__Userlevel" id="o<?= $Page->RowIndex ?>__Userlevel" value="<?= HtmlEncode($Page->_Userlevel->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn()) { // Non system admin ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Userlevel" class="el_agents__Userlevel">
<span class="form-control-plaintext"><?= $Page->_Userlevel->getDisplayValue($Page->_Userlevel->EditValue) ?></span>
</span>
<?php } else { ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Userlevel" class="el_agents__Userlevel">
    <select
        id="x<?= $Page->RowIndex ?>__Userlevel"
        name="x<?= $Page->RowIndex ?>__Userlevel"
        class="form-select ew-select<?= $Page->_Userlevel->isInvalidClass() ?>"
        <?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>__Userlevel"
        <?php } ?>
        data-table="agents"
        data-field="x__Userlevel"
        data-value-separator="<?= $Page->_Userlevel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->_Userlevel->getPlaceHolder()) ?>"
        <?= $Page->_Userlevel->editAttributes() ?>>
        <?= $Page->_Userlevel->selectOptionListHtml("x{$Page->RowIndex}__Userlevel") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->_Userlevel->getErrorMessage() ?></div>
<?php if (!$Page->_Userlevel->IsNativeSelect) { ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>__Userlevel", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>__Userlevel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (<?= $Page->FormName ?>.lists._Userlevel?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>__Userlevel", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>__Userlevel", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.agents.fields._Userlevel.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents__Userlevel" class="el_agents__Userlevel">
<span<?= $Page->_Userlevel->viewAttributes() ?>>
<?= $Page->_Userlevel->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Location->Visible) { // Location ?>
        <td data-name="Location"<?= $Page->Location->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Location" class="el_agents_Location">
<input type="<?= $Page->Location->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Location" id="x<?= $Page->RowIndex ?>_Location" data-table="agents" data-field="x_Location" value="<?= $Page->Location->EditValue ?>" size="30" maxlength="255" data-format-pattern="<?= HtmlEncode($Page->Location->formatPattern()) ?>"<?= $Page->Location->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Location->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="agents" data-field="x_Location" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Location" id="o<?= $Page->RowIndex ?>_Location" value="<?= HtmlEncode($Page->Location->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Location" class="el_agents_Location">
<input type="<?= $Page->Location->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Location" id="x<?= $Page->RowIndex ?>_Location" data-table="agents" data-field="x_Location" value="<?= $Page->Location->EditValue ?>" size="30" maxlength="255" data-format-pattern="<?= HtmlEncode($Page->Location->formatPattern()) ?>"<?= $Page->Location->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Location->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_agents_Location" class="el_agents_Location">
<span<?= $Page->Location->viewAttributes() ?>>
<?= $Page->Location->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php if ($Page->RowType == RowType::ADD || $Page->RowType == RowType::EDIT) { ?>
<script data-rowindex="<?= $Page->RowIndex ?>">
loadjs.ready(["<?= $Page->FormName ?>","load"], () => <?= $Page->FormName ?>.updateLists(<?= $Page->RowIndex ?><?= $Page->isAdd() || $Page->isEdit() || $Page->isCopy() || $Page->RowIndex === '$rowindex$' ? ", true" : "" ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking

    // Reset for template row
    if ($Page->RowIndex === '$rowindex$') {
        $Page->RowIndex = 0;
    }
    // Reset inline add/copy row
    if (($Page->isCopy() || $Page->isAdd()) && $Page->RowIndex == 0) {
        $Page->RowIndex = 1;
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
<?php if ($Page->isGridAdd()) { ?>
<input type="hidden" name="action" id="action" value="gridinsert">
<input type="hidden" name="<?= $Page->FormKeyCountName ?>" id="<?= $Page->FormKeyCountName ?>" value="<?= $Page->KeyCount ?>">
<?= $Page->MultiSelectKey ?>
<?php } ?>
<?php if ($Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<?php if ($Page->isGridEdit()) { ?>
<input type="hidden" name="action" id="action" value="gridupdate">
<?php } elseif ($Page->isMultiEdit()) { ?>
<input type="hidden" name="action" id="action" value="multiupdate">
<?php } ?>
<input type="hidden" name="<?= $Page->FormKeyCountName ?>" id="<?= $Page->FormKeyCountName ?>" value="<?= $Page->KeyCount ?>">
<?= $Page->MultiSelectKey ?>
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$Page->CurrentAction && !$Page->UseAjaxActions) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close result set
$Page->Recordset?->free();
?>
<?php if (!$Page->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
</div>
<div id="ew-footer-options">
<?php $Page->FooterOptions?->render("body") ?>
</div>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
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
<?php } ?>
