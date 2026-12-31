<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$Profile2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fprofile2edit" id="fprofile2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { profile2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fprofile2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fprofile2edit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["FullName", [fields.FullName.visible && fields.FullName.required ? ew.Validators.required(fields.FullName.caption) : null], fields.FullName.isInvalid],
            ["Phone", [fields.Phone.visible && fields.Phone.required ? ew.Validators.required(fields.Phone.caption) : null], fields.Phone.isInvalid],
            ["State_id", [fields.State_id.visible && fields.State_id.required ? ew.Validators.required(fields.State_id.caption) : null], fields.State_id.isInvalid],
            ["LGA_id", [fields.LGA_id.visible && fields.LGA_id.required ? ew.Validators.required(fields.LGA_id.caption) : null], fields.LGA_id.isInvalid],
            ["Ward_id", [fields.Ward_id.visible && fields.Ward_id.required ? ew.Validators.required(fields.Ward_id.caption) : null], fields.Ward_id.isInvalid],
            ["Unit_id", [fields.Unit_id.visible && fields.Unit_id.required ? ew.Validators.required(fields.Unit_id.caption) : null], fields.Unit_id.isInvalid],
            ["_Username", [fields._Username.visible && fields._Username.required ? ew.Validators.required(fields._Username.caption) : null], fields._Username.isInvalid],
            ["_Email", [fields._Email.visible && fields._Email.required ? ew.Validators.required(fields._Email.caption) : null], fields._Email.isInvalid]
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
<input type="hidden" name="t" value="profile2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->FullName->Visible) { // FullName ?>
    <div id="r_FullName"<?= $Page->FullName->rowAttributes() ?>>
        <label id="elh_profile2_FullName" for="x_FullName" class="<?= $Page->LeftColumnClass ?>"><?= $Page->FullName->caption() ?><?= $Page->FullName->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->FullName->cellAttributes() ?>>
<span id="el_profile2_FullName">
<input type="<?= $Page->FullName->getInputTextType() ?>" name="x_FullName" id="x_FullName" data-table="profile2" data-field="x_FullName" value="<?= $Page->FullName->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->FullName->formatPattern()) ?>"<?= $Page->FullName->editAttributes() ?> aria-describedby="x_FullName_help">
<?= $Page->FullName->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->FullName->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Phone->Visible) { // Phone ?>
    <div id="r_Phone"<?= $Page->Phone->rowAttributes() ?>>
        <label id="elh_profile2_Phone" for="x_Phone" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Phone->caption() ?><?= $Page->Phone->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Phone->cellAttributes() ?>>
<span id="el_profile2_Phone">
<input type="<?= $Page->Phone->getInputTextType() ?>" name="x_Phone" id="x_Phone" data-table="profile2" data-field="x_Phone" value="<?= $Page->Phone->EditValue ?>" size="30" maxlength="11" data-format-pattern="<?= HtmlEncode($Page->Phone->formatPattern()) ?>"<?= $Page->Phone->editAttributes() ?> aria-describedby="x_Phone_help">
<?= $Page->Phone->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Phone->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->State_id->Visible) { // State_id ?>
    <div id="r_State_id"<?= $Page->State_id->rowAttributes() ?>>
        <label id="elh_profile2_State_id" for="x_State_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->State_id->caption() ?><?= $Page->State_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->State_id->cellAttributes() ?>>
<span id="el_profile2_State_id">
<span<?= $Page->State_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->State_id->getDisplayValue($Page->State_id->EditValue) ?></span></span>
<input type="hidden" data-table="profile2" data-field="x_State_id" data-hidden="1" name="x_State_id" id="x_State_id" value="<?= HtmlEncode($Page->State_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->LGA_id->Visible) { // LGA_id ?>
    <div id="r_LGA_id"<?= $Page->LGA_id->rowAttributes() ?>>
        <label id="elh_profile2_LGA_id" for="x_LGA_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->LGA_id->caption() ?><?= $Page->LGA_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->LGA_id->cellAttributes() ?>>
<span id="el_profile2_LGA_id">
<span<?= $Page->LGA_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->LGA_id->getDisplayValue($Page->LGA_id->EditValue) ?></span></span>
<input type="hidden" data-table="profile2" data-field="x_LGA_id" data-hidden="1" name="x_LGA_id" id="x_LGA_id" value="<?= HtmlEncode($Page->LGA_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Ward_id->Visible) { // Ward_id ?>
    <div id="r_Ward_id"<?= $Page->Ward_id->rowAttributes() ?>>
        <label id="elh_profile2_Ward_id" for="x_Ward_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Ward_id->caption() ?><?= $Page->Ward_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Ward_id->cellAttributes() ?>>
<span id="el_profile2_Ward_id">
<span<?= $Page->Ward_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Ward_id->getDisplayValue($Page->Ward_id->EditValue) ?></span></span>
<input type="hidden" data-table="profile2" data-field="x_Ward_id" data-hidden="1" name="x_Ward_id" id="x_Ward_id" value="<?= HtmlEncode($Page->Ward_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Unit_id->Visible) { // Unit_id ?>
    <div id="r_Unit_id"<?= $Page->Unit_id->rowAttributes() ?>>
        <label id="elh_profile2_Unit_id" for="x_Unit_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Unit_id->caption() ?><?= $Page->Unit_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Unit_id->cellAttributes() ?>>
<span id="el_profile2_Unit_id">
<span<?= $Page->Unit_id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Unit_id->getDisplayValue($Page->Unit_id->EditValue))) ?>"></span>
<input type="hidden" data-table="profile2" data-field="x_Unit_id" data-hidden="1" name="x_Unit_id" id="x_Unit_id" value="<?= HtmlEncode($Page->Unit_id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
    <div id="r__Username"<?= $Page->_Username->rowAttributes() ?>>
        <label id="elh_profile2__Username" for="x__Username" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Username->caption() ?><?= $Page->_Username->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Username->cellAttributes() ?>>
<span id="el_profile2__Username">
<span<?= $Page->_Username->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->_Username->getDisplayValue($Page->_Username->EditValue))) ?>"></span>
<input type="hidden" data-table="profile2" data-field="x__Username" data-hidden="1" name="x__Username" id="x__Username" value="<?= HtmlEncode($Page->_Username->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_Email->Visible) { // Email ?>
    <div id="r__Email"<?= $Page->_Email->rowAttributes() ?>>
        <label id="elh_profile2__Email" for="x__Email" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_Email->caption() ?><?= $Page->_Email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_Email->cellAttributes() ?>>
<span id="el_profile2__Email">
<input type="<?= $Page->_Email->getInputTextType() ?>" name="x__Email" id="x__Email" data-table="profile2" data-field="x__Email" value="<?= $Page->_Email->EditValue ?>" size="30" maxlength="150" data-format-pattern="<?= HtmlEncode($Page->_Email->formatPattern()) ?>"<?= $Page->_Email->editAttributes() ?> aria-describedby="x__Email_help">
<?= $Page->_Email->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_Email->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="profile2" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fprofile2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fprofile2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("profile2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
