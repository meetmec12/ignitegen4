<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$PartiesEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fpartiesedit" id="fpartiesedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { parties: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fpartiesedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fpartiesedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["partylogo", [fields.partylogo.visible && fields.partylogo.required ? ew.Validators.fileRequired(fields.partylogo.caption) : null], fields.partylogo.isInvalid],
            ["partyname", [fields.partyname.visible && fields.partyname.required ? ew.Validators.required(fields.partyname.caption) : null], fields.partyname.isInvalid],
            ["acronym", [fields.acronym.visible && fields.acronym.required ? ew.Validators.required(fields.acronym.caption) : null], fields.acronym.isInvalid],
            ["status", [fields.status.visible && fields.status.required ? ew.Validators.required(fields.status.caption) : null], fields.status.isInvalid],
            ["is_main", [fields.is_main.visible && fields.is_main.required ? ew.Validators.required(fields.is_main.caption) : null], fields.is_main.isInvalid]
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
            "status": <?= $Page->status->toClientList($Page) ?>,
            "is_main": <?= $Page->is_main->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="parties">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->partylogo->Visible) { // partylogo ?>
    <div id="r_partylogo"<?= $Page->partylogo->rowAttributes() ?>>
        <label id="elh_parties_partylogo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->partylogo->caption() ?><?= $Page->partylogo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->partylogo->cellAttributes() ?>>
<span id="el_parties_partylogo">
<div id="fd_x_partylogo" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_partylogo"
        name="x_partylogo"
        class="form-control ew-file-input"
        title="<?= $Page->partylogo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="parties"
        data-field="x_partylogo"
        data-size="255"
        data-accept-file-types="<?= $Page->partylogo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->partylogo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->partylogo->ImageCropper ? 0 : 1 ?>"
        aria-describedby="x_partylogo_help"
        <?= ($Page->partylogo->ReadOnly || $Page->partylogo->Disabled) ? " disabled" : "" ?>
        <?= $Page->partylogo->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->partylogo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->partylogo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_partylogo" id= "fn_x_partylogo" value="<?= $Page->partylogo->Upload->FileName ?>">
<input type="hidden" name="fa_x_partylogo" id= "fa_x_partylogo" value="<?= (Post("fa_x_partylogo") == "0") ? "0" : "1" ?>">
<table id="ft_x_partylogo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->partyname->Visible) { // partyname ?>
    <div id="r_partyname"<?= $Page->partyname->rowAttributes() ?>>
        <label id="elh_parties_partyname" for="x_partyname" class="<?= $Page->LeftColumnClass ?>"><?= $Page->partyname->caption() ?><?= $Page->partyname->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->partyname->cellAttributes() ?>>
<span id="el_parties_partyname">
<input type="<?= $Page->partyname->getInputTextType() ?>" name="x_partyname" id="x_partyname" data-table="parties" data-field="x_partyname" value="<?= $Page->partyname->EditValue ?>" size="30" maxlength="255" data-format-pattern="<?= HtmlEncode($Page->partyname->formatPattern()) ?>"<?= $Page->partyname->editAttributes() ?> aria-describedby="x_partyname_help">
<?= $Page->partyname->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->partyname->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->acronym->Visible) { // acronym ?>
    <div id="r_acronym"<?= $Page->acronym->rowAttributes() ?>>
        <label id="elh_parties_acronym" for="x_acronym" class="<?= $Page->LeftColumnClass ?>"><?= $Page->acronym->caption() ?><?= $Page->acronym->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->acronym->cellAttributes() ?>>
<span id="el_parties_acronym">
<input type="<?= $Page->acronym->getInputTextType() ?>" name="x_acronym" id="x_acronym" data-table="parties" data-field="x_acronym" value="<?= $Page->acronym->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->acronym->formatPattern()) ?>"<?= $Page->acronym->editAttributes() ?> aria-describedby="x_acronym_help">
<?= $Page->acronym->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->acronym->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status"<?= $Page->status->rowAttributes() ?>>
        <label id="elh_parties_status" class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?><?= $Page->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span id="el_parties_status">
<template id="tp_x_status">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="parties" data-field="x_status" name="x_status" id="x_status"<?= $Page->status->editAttributes() ?>>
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
    data-table="parties"
    data-field="x_status"
    data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
    <?= $Page->status->editAttributes() ?>></selection-list>
<?= $Page->status->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->status->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_main->Visible) { // is_main ?>
    <div id="r_is_main"<?= $Page->is_main->rowAttributes() ?>>
        <label id="elh_parties_is_main" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_main->caption() ?><?= $Page->is_main->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_main->cellAttributes() ?>>
<span id="el_parties_is_main">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->is_main->isInvalidClass() ?>" data-table="parties" data-field="x_is_main" data-boolean name="x_is_main" id="x_is_main" value="1"<?= ConvertToBool($Page->is_main->CurrentValue) ? " checked" : "" ?><?= $Page->is_main->editAttributes() ?> aria-describedby="x_is_main_help">
    <div class="invalid-feedback"><?= $Page->is_main->getErrorMessage() ?></div>
</div>
<?= $Page->is_main->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="parties" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fpartiesedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fpartiesedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("parties");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
