<?php
namespace PHPMaker2024\pollparrotapp2023ward;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { profile2: currentTable } });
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
<?php } ?>
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form ew-multi-column-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="profile2">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div class="<?= $Page->getMultiColumnRowClass() ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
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
<?php
$Page->RowAttrs->appendClass($Page->getMultiColumnColClass());
?>
<div <?= $Page->rowAttributes() ?>>
<div class="<?= $Page->MultiColumnCardClass ?>">
    <?php if (StartsText("top", $Page->MultiColumnListOptionsPosition)) { ?>
    <div class="card-header">
        <div class="ew-multi-column-list-option ew-<?= $Page->MultiColumnListOptionsPosition ?>">
<?php
// Render list options (body, bottom)
$Page->ListOptions->Tag = "div";
$Page->ListOptions->render("body", $Page->MultiColumnListOptionsPosition, $Page->RowCount);
?>
        </div><!-- /.ew-multi-column-list-option -->
    </div>
    <?php } ?>
    <div class="card-body">
    <?php if ($Page->FullName->Visible) { // FullName ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_FullName">
            <div class="col col-sm-4 profile2_FullName"><?= $Page->renderFieldHeader($Page->FullName) ?></div>
            <div class="col col-sm-8"><div<?= $Page->FullName->cellAttributes() ?>>
<span<?= $Page->FullName->viewAttributes() ?>>
<?= $Page->FullName->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_FullName">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->FullName->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->FullName->cellAttributes() ?>>
<span<?= $Page->FullName->viewAttributes() ?>>
<?= $Page->FullName->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->Phone->Visible) { // Phone ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_Phone">
            <div class="col col-sm-4 profile2_Phone"><?= $Page->renderFieldHeader($Page->Phone) ?></div>
            <div class="col col-sm-8"><div<?= $Page->Phone->cellAttributes() ?>>
<span<?= $Page->Phone->viewAttributes() ?>>
<?= $Page->Phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_Phone">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->Phone->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Phone->cellAttributes() ?>>
<span<?= $Page->Phone->viewAttributes() ?>>
<?= $Page->Phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->State_id->Visible) { // State_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_State_id">
            <div class="col col-sm-4 profile2_State_id"><?= $Page->renderFieldHeader($Page->State_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->State_id->cellAttributes() ?>>
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_State_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->State_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->State_id->cellAttributes() ?>>
<span<?= $Page->State_id->viewAttributes() ?>>
<?= $Page->State_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->LGA_id->Visible) { // LGA_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_LGA_id">
            <div class="col col-sm-4 profile2_LGA_id"><?= $Page->renderFieldHeader($Page->LGA_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->LGA_id->cellAttributes() ?>>
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_LGA_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->LGA_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->LGA_id->cellAttributes() ?>>
<span<?= $Page->LGA_id->viewAttributes() ?>>
<?= $Page->LGA_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->Ward_id->Visible) { // Ward_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_Ward_id">
            <div class="col col-sm-4 profile2_Ward_id"><?= $Page->renderFieldHeader($Page->Ward_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->Ward_id->cellAttributes() ?>>
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_Ward_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->Ward_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Ward_id->cellAttributes() ?>>
<span<?= $Page->Ward_id->viewAttributes() ?>>
<?= $Page->Ward_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->Unit_id->Visible) { // Unit_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2_Unit_id">
            <div class="col col-sm-4 profile2_Unit_id"><?= $Page->renderFieldHeader($Page->Unit_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->Unit_id->cellAttributes() ?>>
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2_Unit_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->Unit_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Unit_id->cellAttributes() ?>>
<span<?= $Page->Unit_id->viewAttributes() ?>>
<?= $Page->Unit_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->_Username->Visible) { // Username ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2__Username">
            <div class="col col-sm-4 profile2__Username"><?= $Page->renderFieldHeader($Page->_Username) ?></div>
            <div class="col col-sm-8"><div<?= $Page->_Username->cellAttributes() ?>>
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2__Username">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Username->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Username->cellAttributes() ?>>
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->_Email->Visible) { // Email ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row profile2__Email">
            <div class="col col-sm-4 profile2__Email"><?= $Page->renderFieldHeader($Page->_Email) ?></div>
            <div class="col col-sm-8"><div<?= $Page->_Email->cellAttributes() ?>>
<span<?= $Page->_Email->viewAttributes() ?>>
<?= $Page->_Email->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row profile2__Email">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Email->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Email->cellAttributes() ?>>
<span<?= $Page->_Email->viewAttributes() ?>>
<?= $Page->_Email->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    </div><!-- /.card-body -->
<?php if (!$Page->isExport()) { ?>
    <?php if (StartsText("bottom", $Page->MultiColumnListOptionsPosition)) { ?>
    <div class="card-footer">
        <div class="ew-multi-column-list-option ew-<?= $Page->MultiColumnListOptionsPosition ?>">
<?php
// Render list options (body, bottom)
$Page->ListOptions->Tag = "div";
$Page->ListOptions->render("body", $Page->MultiColumnListOptionsPosition, $Page->RowCount);
?>
        </div><!-- /.ew-multi-column-list-option -->
    </div><!-- /.card-footer -->
    <?php } ?>
<?php } ?>
</div><!-- /.card -->
</div><!-- /.col-* -->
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
<?php } ?>
</div><!-- /.ew-multi-column-row -->
<?php if (!$Page->CurrentAction && !$Page->UseAjaxActions) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close result set
$Page->Recordset?->free();
?>
<?php if (!$Page->isExport()) { ?>
<div>
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
