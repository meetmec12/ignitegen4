<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$CandidatesEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fcandidatesedit" id="fcandidatesedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { candidates: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fcandidatesedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fcandidatesedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["Name", [fields.Name.visible && fields.Name.required ? ew.Validators.required(fields.Name.caption) : null], fields.Name.isInvalid],
            ["picture", [fields.picture.visible && fields.picture.required ? ew.Validators.fileRequired(fields.picture.caption) : null], fields.picture.isInvalid],
            ["party_id", [fields.party_id.visible && fields.party_id.required ? ew.Validators.required(fields.party_id.caption) : null], fields.party_id.isInvalid]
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
<input type="hidden" name="t" value="candidates">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_candidates_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_candidates_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="candidates" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Name->Visible) { // Name ?>
    <div id="r_Name"<?= $Page->Name->rowAttributes() ?>>
        <label id="elh_candidates_Name" for="x_Name" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Name->caption() ?><?= $Page->Name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Name->cellAttributes() ?>>
<span id="el_candidates_Name">
<input type="<?= $Page->Name->getInputTextType() ?>" name="x_Name" id="x_Name" data-table="candidates" data-field="x_Name" value="<?= $Page->Name->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->Name->formatPattern()) ?>"<?= $Page->Name->editAttributes() ?> aria-describedby="x_Name_help">
<?= $Page->Name->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Name->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->picture->Visible) { // picture ?>
    <div id="r_picture"<?= $Page->picture->rowAttributes() ?>>
        <label id="elh_candidates_picture" class="<?= $Page->LeftColumnClass ?>"><?= $Page->picture->caption() ?><?= $Page->picture->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->picture->cellAttributes() ?>>
<span id="el_candidates_picture">
<div id="fd_x_picture" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_picture"
        name="x_picture"
        class="form-control ew-file-input"
        title="<?= $Page->picture->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="candidates"
        data-field="x_picture"
        data-size="255"
        data-accept-file-types="<?= $Page->picture->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->picture->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->picture->ImageCropper ? 0 : 1 ?>"
        aria-describedby="x_picture_help"
        <?= ($Page->picture->ReadOnly || $Page->picture->Disabled) ? " disabled" : "" ?>
        <?= $Page->picture->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->picture->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->picture->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_picture" id= "fn_x_picture" value="<?= $Page->picture->Upload->FileName ?>">
<input type="hidden" name="fa_x_picture" id= "fa_x_picture" value="<?= (Post("fa_x_picture") == "0") ? "0" : "1" ?>">
<table id="ft_x_picture" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->party_id->Visible) { // party_id ?>
    <div id="r_party_id"<?= $Page->party_id->rowAttributes() ?>>
        <label id="elh_candidates_party_id" for="x_party_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->party_id->caption() ?><?= $Page->party_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->party_id->cellAttributes() ?>>
<span id="el_candidates_party_id">
    <select
        id="x_party_id"
        name="x_party_id"
        class="form-select ew-select<?= $Page->party_id->isInvalidClass() ?>"
        <?php if (!$Page->party_id->IsNativeSelect) { ?>
        data-select2-id="fcandidatesedit_x_party_id"
        <?php } ?>
        data-table="candidates"
        data-field="x_party_id"
        data-value-separator="<?= $Page->party_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->party_id->getPlaceHolder()) ?>"
        <?= $Page->party_id->editAttributes() ?>>
        <?= $Page->party_id->selectOptionListHtml("x_party_id") ?>
    </select>
    <?= $Page->party_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->party_id->getErrorMessage() ?></div>
<?= $Page->party_id->Lookup->getParamTag($Page, "p_x_party_id") ?>
<?php if (!$Page->party_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fcandidatesedit", function() {
    var options = { name: "x_party_id", selectId: "fcandidatesedit_x_party_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fcandidatesedit.lists.party_id?.lookupOptions.length) {
        options.data = { id: "x_party_id", form: "fcandidatesedit" };
    } else {
        options.ajax = { id: "x_party_id", form: "fcandidatesedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.candidates.fields.party_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fcandidatesedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fcandidatesedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("candidates");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
