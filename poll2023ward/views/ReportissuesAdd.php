<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$ReportissuesAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { reportissues: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var freportissuesadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("freportissuesadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["user_id", [fields.user_id.visible && fields.user_id.required ? ew.Validators.required(fields.user_id.caption) : null], fields.user_id.isInvalid],
            ["Location", [fields.Location.visible && fields.Location.required ? ew.Validators.required(fields.Location.caption) : null], fields.Location.isInvalid],
            ["report", [fields.report.visible && fields.report.required ? ew.Validators.required(fields.report.caption) : null], fields.report.isInvalid],
            ["upload", [fields.upload.visible && fields.upload.required ? ew.Validators.fileRequired(fields.upload.caption) : null], fields.upload.isInvalid]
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
            "user_id": <?= $Page->user_id->toClientList($Page) ?>,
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
<form name="freportissuesadd" id="freportissuesadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="reportissues">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Location->Visible) { // Location ?>
    <div id="r_Location"<?= $Page->Location->rowAttributes() ?>>
        <label id="elh_reportissues_Location" for="x_Location" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Location->caption() ?><?= $Page->Location->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Location->cellAttributes() ?>>
<span id="el_reportissues_Location">
<input type="<?= $Page->Location->getInputTextType() ?>" name="x_Location" id="x_Location" data-table="reportissues" data-field="x_Location" value="<?= $Page->Location->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->Location->formatPattern()) ?>"<?= $Page->Location->editAttributes() ?> aria-describedby="x_Location_help">
<?= $Page->Location->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Location->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->report->Visible) { // report ?>
    <div id="r_report"<?= $Page->report->rowAttributes() ?>>
        <label id="elh_reportissues_report" for="x_report" class="<?= $Page->LeftColumnClass ?>"><?= $Page->report->caption() ?><?= $Page->report->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->report->cellAttributes() ?>>
<span id="el_reportissues_report">
<textarea data-table="reportissues" data-field="x_report" name="x_report" id="x_report" cols="35" rows="4"<?= $Page->report->editAttributes() ?> aria-describedby="x_report_help"><?= $Page->report->EditValue ?></textarea>
<?= $Page->report->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->report->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->upload->Visible) { // upload ?>
    <div id="r_upload"<?= $Page->upload->rowAttributes() ?>>
        <label id="elh_reportissues_upload" class="<?= $Page->LeftColumnClass ?>"><?= $Page->upload->caption() ?><?= $Page->upload->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->upload->cellAttributes() ?>>
<span id="el_reportissues_upload">
<div id="fd_x_upload" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_upload"
        name="x_upload"
        class="form-control ew-file-input"
        title="<?= $Page->upload->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="reportissues"
        data-field="x_upload"
        data-size="255"
        data-accept-file-types="<?= $Page->upload->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->upload->UploadMaxFileSize ?>"
        data-max-number-of-files="<?= $Page->upload->UploadMaxFileCount ?>"
        data-disable-image-crop="<?= $Page->upload->ImageCropper ? 0 : 1 ?>"
        multiple
        aria-describedby="x_upload_help"
        <?= ($Page->upload->ReadOnly || $Page->upload->Disabled) ? " disabled" : "" ?>
        <?= $Page->upload->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFiles") ?></div>
    <?= $Page->upload->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->upload->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_upload" id= "fn_x_upload" value="<?= $Page->upload->Upload->FileName ?>">
<input type="hidden" name="fa_x_upload" id= "fa_x_upload" value="0">
<table id="ft_x_upload" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="freportissuesadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="freportissuesadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("reportissues");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
