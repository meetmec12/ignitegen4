<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$InputresultEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="finputresultedit" id="finputresultedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { inputresult: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var finputresultedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("finputresultedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["AccreditedVoters", [fields.AccreditedVoters.visible && fields.AccreditedVoters.required ? ew.Validators.required(fields.AccreditedVoters.caption) : null, ew.Validators.integer], fields.AccreditedVoters.isInvalid],
            ["invalidvotes", [fields.invalidvotes.visible && fields.invalidvotes.required ? ew.Validators.required(fields.invalidvotes.caption) : null, ew.Validators.integer], fields.invalidvotes.isInvalid],
            ["Ward_id", [fields.Ward_id.visible && fields.Ward_id.required ? ew.Validators.required(fields.Ward_id.caption) : null], fields.Ward_id.isInvalid],
            ["Unit_id", [fields.Unit_id.visible && fields.Unit_id.required ? ew.Validators.required(fields.Unit_id.caption) : null], fields.Unit_id.isInvalid],
            ["resultscreenshot", [fields.resultscreenshot.visible && fields.resultscreenshot.required ? ew.Validators.fileRequired(fields.resultscreenshot.caption) : null], fields.resultscreenshot.isInvalid]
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

        // Multi-Page
        .setMultiPage(true)

        // Dynamic selection lists
        .setLists({
        })
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Client script
    // Write your table-specific client script here, no need to add script tags.
    /*currentForm.multiPage.set({
        lastPageSubmit: true, // Enable submit button for the last page only
        hideDisabledButton: true, // Hide disabled submit button
        hideInactivePages: true, // Hide inactive pages
        hideTabs: true, // Hide all tabs
        showPagerBottom: true, // Show pager at bottom
        //pagerTemplate: '<nav><ul class="pager"><li class="previous ew-prev"><a href="#"><span class="icon-prev"></span> {Prev}</a></li><li class="next ew-next"><a href="#">{Next} <span class="icon-next"></span></a></li></ul></nav>', // Pager template
        lockTabs: true,// Set inactive tabs as disabled
        showPagerTop: true // Show pager at top
    });*/
});
</script>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="inputresult">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-multi-page"><!-- multi-page -->
<div class="accordion ew-accordion" id="accordion_InputresultEdit"><!-- multi-page accordion -->
    <div class="accordion-item ew-accordion-item"><!-- multi-page .accordion-item -->
        <h4 class="accordion-header">
            <button class="accordion-button<?php if (!$Page->MultiPages->isActive(1)) { ?> collapsed<?php } ?>" type="button" aria-expanded="<?= JsonEncode($Page->MultiPages->isActive(1)) ?>" data-bs-toggle="collapse" data-bs-target="#tab_inputresult1"><?= $Page->pageCaption(1) ?></button>
        </h4>
        <div class="accordion-collapse collapse<?php if ($Page->MultiPages->isActive(1)) { ?> show<?php } ?>" data-bs-parent="<?= $Page->MultiPages->Parent ?>" id="tab_inputresult1"><!-- multi-page accordion .collapse -->
            <div class="accordion-body"><!-- multi-page .accordion-body -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->AccreditedVoters->Visible) { // AccreditedVoters ?>
    <div id="r_AccreditedVoters"<?= $Page->AccreditedVoters->rowAttributes() ?>>
        <label id="elh_inputresult_AccreditedVoters" for="x_AccreditedVoters" class="<?= $Page->LeftColumnClass ?>"><?= $Page->AccreditedVoters->caption() ?><?= $Page->AccreditedVoters->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->AccreditedVoters->cellAttributes() ?>>
<span id="el_inputresult_AccreditedVoters">
<input type="<?= $Page->AccreditedVoters->getInputTextType() ?>" name="x_AccreditedVoters" id="x_AccreditedVoters" data-table="inputresult" data-field="x_AccreditedVoters" value="<?= $Page->AccreditedVoters->EditValue ?>" data-page="1" size="30" data-format-pattern="<?= HtmlEncode($Page->AccreditedVoters->formatPattern()) ?>"<?= $Page->AccreditedVoters->editAttributes() ?> aria-describedby="x_AccreditedVoters_help">
<?= $Page->AccreditedVoters->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->AccreditedVoters->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->invalidvotes->Visible) { // invalidvotes ?>
    <div id="r_invalidvotes"<?= $Page->invalidvotes->rowAttributes() ?>>
        <label id="elh_inputresult_invalidvotes" for="x_invalidvotes" class="<?= $Page->LeftColumnClass ?>"><?= $Page->invalidvotes->caption() ?><?= $Page->invalidvotes->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->invalidvotes->cellAttributes() ?>>
<span id="el_inputresult_invalidvotes">
<input type="<?= $Page->invalidvotes->getInputTextType() ?>" name="x_invalidvotes" id="x_invalidvotes" data-table="inputresult" data-field="x_invalidvotes" value="<?= $Page->invalidvotes->EditValue ?>" data-page="1" size="30" data-format-pattern="<?= HtmlEncode($Page->invalidvotes->formatPattern()) ?>"<?= $Page->invalidvotes->editAttributes() ?> aria-describedby="x_invalidvotes_help">
<?= $Page->invalidvotes->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->invalidvotes->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
            </div><!-- /multi-page .accordion-body -->
        </div><!-- /multi-page accordion .collapse -->
    </div><!-- /multi-page .accordion-item -->
    <div class="accordion-item ew-accordion-item"><!-- multi-page .accordion-item -->
        <h4 class="accordion-header">
            <button class="accordion-button<?php if (!$Page->MultiPages->isActive(2)) { ?> collapsed<?php } ?>" type="button" aria-expanded="<?= JsonEncode($Page->MultiPages->isActive(2)) ?>" data-bs-toggle="collapse" data-bs-target="#tab_inputresult2"><?= $Page->pageCaption(2) ?></button>
        </h4>
        <div class="accordion-collapse collapse<?php if ($Page->MultiPages->isActive(2)) { ?> show<?php } ?>" data-bs-parent="<?= $Page->MultiPages->Parent ?>" id="tab_inputresult2"><!-- multi-page accordion .collapse -->
            <div class="accordion-body"><!-- multi-page .accordion-body -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
    <div id="r_Ward_id"<?= $Page->Ward_id->rowAttributes() ?>>
        <label id="elh_inputresult_Ward_id" for="x_Ward_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Ward_id->caption() ?><?= $Page->Ward_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Ward_id->cellAttributes() ?>>
<span id="el_inputresult_Ward_id">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Ward_id->getDisplayValue($Page->Ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="inputresult" data-field="x_Ward_id" data-hidden="1" data-page="2" name="x_Ward_id" id="x_Ward_id" value="<?= HtmlEncode($Page->Ward_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
    <div id="r_Unit_id"<?= $Page->Unit_id->rowAttributes() ?>>
        <label id="elh_inputresult_Unit_id" for="x_Unit_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Unit_id->caption() ?><?= $Page->Unit_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Unit_id->cellAttributes() ?>>
<span id="el_inputresult_Unit_id">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Unit_id->getDisplayValue($Page->Unit_id->EditValue))) ?>"></span>
<input type="hidden" data-table="inputresult" data-field="x_Unit_id" data-hidden="1" data-page="2" name="x_Unit_id" id="x_Unit_id" value="<?= HtmlEncode($Page->Unit_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
            </div><!-- /multi-page .accordion-body -->
        </div><!-- /multi-page accordion .collapse -->
    </div><!-- /multi-page .accordion-item -->
    <div class="accordion-item ew-accordion-item"><!-- multi-page .accordion-item -->
        <h4 class="accordion-header">
            <button class="accordion-button<?php if (!$Page->MultiPages->isActive(3)) { ?> collapsed<?php } ?>" type="button" aria-expanded="<?= JsonEncode($Page->MultiPages->isActive(3)) ?>" data-bs-toggle="collapse" data-bs-target="#tab_inputresult3"><?= $Page->pageCaption(3) ?></button>
        </h4>
        <div class="accordion-collapse collapse<?php if ($Page->MultiPages->isActive(3)) { ?> show<?php } ?>" data-bs-parent="<?= $Page->MultiPages->Parent ?>" id="tab_inputresult3"><!-- multi-page accordion .collapse -->
            <div class="accordion-body"><!-- multi-page .accordion-body -->
            </div><!-- /multi-page .accordion-body -->
        </div><!-- /multi-page accordion .collapse -->
    </div><!-- /multi-page .accordion-item -->
    <div class="accordion-item ew-accordion-item"><!-- multi-page .accordion-item -->
        <h4 class="accordion-header">
            <button class="accordion-button<?php if (!$Page->MultiPages->isActive(4)) { ?> collapsed<?php } ?>" type="button" aria-expanded="<?= JsonEncode($Page->MultiPages->isActive(4)) ?>" data-bs-toggle="collapse" data-bs-target="#tab_inputresult4"><?= $Page->pageCaption(4) ?></button>
        </h4>
        <div class="accordion-collapse collapse<?php if ($Page->MultiPages->isActive(4)) { ?> show<?php } ?>" data-bs-parent="<?= $Page->MultiPages->Parent ?>" id="tab_inputresult4"><!-- multi-page accordion .collapse -->
            <div class="accordion-body"><!-- multi-page .accordion-body -->
            </div><!-- /multi-page .accordion-body -->
        </div><!-- /multi-page accordion .collapse -->
    </div><!-- /multi-page .accordion-item -->
    <div class="accordion-item ew-accordion-item"><!-- multi-page .accordion-item -->
        <h4 class="accordion-header">
            <button class="accordion-button<?php if (!$Page->MultiPages->isActive(5)) { ?> collapsed<?php } ?>" type="button" aria-expanded="<?= JsonEncode($Page->MultiPages->isActive(5)) ?>" data-bs-toggle="collapse" data-bs-target="#tab_inputresult5"><?= $Page->pageCaption(5) ?></button>
        </h4>
        <div class="accordion-collapse collapse<?php if ($Page->MultiPages->isActive(5)) { ?> show<?php } ?>" data-bs-parent="<?= $Page->MultiPages->Parent ?>" id="tab_inputresult5"><!-- multi-page accordion .collapse -->
            <div class="accordion-body"><!-- multi-page .accordion-body -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->resultscreenshot->Visible) { // resultscreenshot ?>
    <div id="r_resultscreenshot"<?= $Page->resultscreenshot->rowAttributes() ?>>
        <label id="elh_inputresult_resultscreenshot" class="<?= $Page->LeftColumnClass ?>"><?= $Page->resultscreenshot->caption() ?><?= $Page->resultscreenshot->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->resultscreenshot->cellAttributes() ?>>
<span id="el_inputresult_resultscreenshot">
<div id="fd_x_resultscreenshot" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_resultscreenshot"
        name="x_resultscreenshot"
        class="form-control ew-file-input"
        title="<?= $Page->resultscreenshot->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="inputresult"
        data-field="x_resultscreenshot"
        data-size="255"
        data-accept-file-types="<?= $Page->resultscreenshot->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->resultscreenshot->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->resultscreenshot->ImageCropper ? 0 : 1 ?>"
        data-page="5"
        aria-describedby="x_resultscreenshot_help"
        <?= ($Page->resultscreenshot->ReadOnly || $Page->resultscreenshot->Disabled) ? " disabled" : "" ?>
        <?= $Page->resultscreenshot->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->resultscreenshot->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->resultscreenshot->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_resultscreenshot" id= "fn_x_resultscreenshot" value="<?= $Page->resultscreenshot->Upload->FileName ?>">
<input type="hidden" name="fa_x_resultscreenshot" id= "fa_x_resultscreenshot" value="<?= (Post("fa_x_resultscreenshot") == "0") ? "0" : "1" ?>">
<table id="ft_x_resultscreenshot" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
            </div><!-- /multi-page .accordion-body -->
        </div><!-- /multi-page accordion .collapse -->
    </div><!-- /multi-page .accordion-item -->
</div><!-- /multi-page accordion -->
</div><!-- /multi-page -->
    <input type="hidden" data-table="inputresult" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="finputresultedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="finputresultedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("inputresult");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
