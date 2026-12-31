<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$UnitList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { unit: currentTable } });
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
<form name="funitsrch" id="funitsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="funitsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { unit: currentTable } });
var currentForm;
var funitsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("funitsrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

        // Add fields
        .addFields([
            ["state_id", [], fields.state_id.isInvalid],
            ["lga_id", [], fields.lga_id.isInvalid],
            ["ward_id", [], fields.ward_id.isInvalid]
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
            "state_id": <?= $Page->state_id->toClientList($Page) ?>,
            "lga_id": <?= $Page->lga_id->toClientList($Page) ?>,
            "ward_id": <?= $Page->ward_id->toClientList($Page) ?>,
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
<?php if ($Page->state_id->Visible) { // state_id ?>
<?php
if (!$Page->state_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_state_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->state_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_state_id" class="ew-search-caption ew-label"><?= $Page->state_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_state_id" id="z_state_id" value="=">
</div>
        </div>
        <div id="el_unit_state_id" class="ew-search-field">
    <select
        id="x_state_id"
        name="x_state_id"
        class="form-select ew-select<?= $Page->state_id->isInvalidClass() ?>"
        <?php if (!$Page->state_id->IsNativeSelect) { ?>
        data-select2-id="funitsrch_x_state_id"
        <?php } ?>
        data-table="unit"
        data-field="x_state_id"
        data-value-separator="<?= $Page->state_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->state_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->state_id->editAttributes() ?>>
        <?= $Page->state_id->selectOptionListHtml("x_state_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->state_id->getErrorMessage(false) ?></div>
<?= $Page->state_id->Lookup->getParamTag($Page, "p_x_state_id") ?>
<?php if (!$Page->state_id->IsNativeSelect) { ?>
<script>
loadjs.ready("funitsrch", function() {
    var options = { name: "x_state_id", selectId: "funitsrch_x_state_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitsrch.lists.state_id?.lookupOptions.length) {
        options.data = { id: "x_state_id", form: "funitsrch" };
    } else {
        options.ajax = { id: "x_state_id", form: "funitsrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.state_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->lga_id->Visible) { // lga_id ?>
<?php
if (!$Page->lga_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_lga_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->lga_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_lga_id" class="ew-search-caption ew-label"><?= $Page->lga_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_lga_id" id="z_lga_id" value="=">
</div>
        </div>
        <div id="el_unit_lga_id" class="ew-search-field">
    <select
        id="x_lga_id"
        name="x_lga_id"
        class="form-select ew-select<?= $Page->lga_id->isInvalidClass() ?>"
        <?php if (!$Page->lga_id->IsNativeSelect) { ?>
        data-select2-id="funitsrch_x_lga_id"
        <?php } ?>
        data-table="unit"
        data-field="x_lga_id"
        data-value-separator="<?= $Page->lga_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->lga_id->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->lga_id->editAttributes() ?>>
        <?= $Page->lga_id->selectOptionListHtml("x_lga_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->lga_id->getErrorMessage(false) ?></div>
<?= $Page->lga_id->Lookup->getParamTag($Page, "p_x_lga_id") ?>
<?php if (!$Page->lga_id->IsNativeSelect) { ?>
<script>
loadjs.ready("funitsrch", function() {
    var options = { name: "x_lga_id", selectId: "funitsrch_x_lga_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitsrch.lists.lga_id?.lookupOptions.length) {
        options.data = { id: "x_lga_id", form: "funitsrch" };
    } else {
        options.ajax = { id: "x_lga_id", form: "funitsrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.lga_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->ward_id->Visible) { // ward_id ?>
<?php
if (!$Page->ward_id->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_ward_id" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->ward_id->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_ward_id" class="ew-search-caption ew-label"><?= $Page->ward_id->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_ward_id" id="z_ward_id" value="=">
</div>
        </div>
        <div id="el_unit_ward_id" class="ew-search-field">
    <select
        id="x_ward_id"
        name="x_ward_id"
        class="form-select ew-select<?= $Page->ward_id->isInvalidClass() ?>"
        <?php if (!$Page->ward_id->IsNativeSelect) { ?>
        data-select2-id="funitsrch_x_ward_id"
        <?php } ?>
        data-table="unit"
        data-field="x_ward_id"
        data-value-separator="<?= $Page->ward_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->ward_id->getPlaceHolder()) ?>"
        <?= $Page->ward_id->editAttributes() ?>>
        <?= $Page->ward_id->selectOptionListHtml("x_ward_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->ward_id->getErrorMessage(false) ?></div>
<?= $Page->ward_id->Lookup->getParamTag($Page, "p_x_ward_id") ?>
<?php if (!$Page->ward_id->IsNativeSelect) { ?>
<script>
loadjs.ready("funitsrch", function() {
    var options = { name: "x_ward_id", selectId: "funitsrch_x_ward_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (funitsrch.lists.ward_id?.lookupOptions.length) {
        options.data = { id: "x_ward_id", form: "funitsrch" };
    } else {
        options.ajax = { id: "x_ward_id", form: "funitsrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.unit.fields.ward_id.selectOptions);
    ew.createSelect(options);
});
</script>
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
<input type="hidden" name="t" value="unit">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_unit" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_unitlist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->state_id->Visible) { // state_id ?>
        <th data-name="state_id" class="<?= $Page->state_id->headerCellClass() ?>"><div id="elh_unit_state_id" class="unit_state_id"><?= $Page->renderFieldHeader($Page->state_id) ?></div></th>
<?php } ?>
<?php if ($Page->lga_id->Visible) { // lga_id ?>
        <th data-name="lga_id" class="<?= $Page->lga_id->headerCellClass() ?>"><div id="elh_unit_lga_id" class="unit_lga_id"><?= $Page->renderFieldHeader($Page->lga_id) ?></div></th>
<?php } ?>
<?php if ($Page->ward_id->Visible) { // ward_id ?>
        <th data-name="ward_id" class="<?= $Page->ward_id->headerCellClass() ?>"><div id="elh_unit_ward_id" class="unit_ward_id"><?= $Page->renderFieldHeader($Page->ward_id) ?></div></th>
<?php } ?>
<?php if ($Page->Pullingunitmane->Visible) { // Pullingunitmane ?>
        <th data-name="Pullingunitmane" class="<?= $Page->Pullingunitmane->headerCellClass() ?>"><div id="elh_unit_Pullingunitmane" class="unit_Pullingunitmane"><?= $Page->renderFieldHeader($Page->Pullingunitmane) ?></div></th>
<?php } ?>
<?php if ($Page->unitcode->Visible) { // unitcode ?>
        <th data-name="unitcode" class="<?= $Page->unitcode->headerCellClass() ?>"><div id="elh_unit_unitcode" class="unit_unitcode"><?= $Page->renderFieldHeader($Page->unitcode) ?></div></th>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
        <th data-name="status" class="<?= $Page->status->headerCellClass() ?>"><div id="elh_unit_status" class="unit_status"><?= $Page->renderFieldHeader($Page->status) ?></div></th>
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
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->state_id->Visible) { // state_id ?>
        <td data-name="state_id"<?= $Page->state_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_state_id" class="el_unit_state_id">
<span<?= $Page->state_id->viewAttributes() ?>>
<?= $Page->state_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lga_id->Visible) { // lga_id ?>
        <td data-name="lga_id"<?= $Page->lga_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_lga_id" class="el_unit_lga_id">
<span<?= $Page->lga_id->viewAttributes() ?>>
<?= $Page->lga_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ward_id->Visible) { // ward_id ?>
        <td data-name="ward_id"<?= $Page->ward_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_ward_id" class="el_unit_ward_id">
<span<?= $Page->ward_id->viewAttributes() ?>>
<?= $Page->ward_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Pullingunitmane->Visible) { // Pullingunitmane ?>
        <td data-name="Pullingunitmane"<?= $Page->Pullingunitmane->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_Pullingunitmane" class="el_unit_Pullingunitmane">
<span<?= $Page->Pullingunitmane->viewAttributes() ?>>
<?= $Page->Pullingunitmane->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->unitcode->Visible) { // unitcode ?>
        <td data-name="unitcode"<?= $Page->unitcode->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_unitcode" class="el_unit_unitcode">
<span<?= $Page->unitcode->viewAttributes() ?>>
<?= $Page->unitcode->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->status->Visible) { // status ?>
        <td data-name="status"<?= $Page->status->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_unit_status" class="el_unit_status">
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    }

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
    ew.addEventHandlers("unit");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
