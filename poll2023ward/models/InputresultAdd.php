<?php

namespace PHPMaker2024\pollparrotapp2023ward;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Container\ContainerInterface;
use Slim\Routing\RouteCollectorProxy;
use Slim\App;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Closure;

/**
 * Page class
 */
class InputresultAdd extends Inputresult
{
    use MessagesTrait;

    // Page ID
    public $PageID = "add";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "InputresultAdd";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "inputresultadd";

    // Page headings
    public $Heading = "";
    public $Subheading = "";
    public $PageHeader;
    public $PageFooter;

    // Page layout
    public $UseLayout = true;

    // Page terminated
    private $terminated = false;

    // Page heading
    public function pageHeading()
    {
        global $Language;
        if ($this->Heading != "") {
            return $this->Heading;
        }
        if (method_exists($this, "tableCaption")) {
            return $this->tableCaption();
        }
        return "";
    }

    // Page subheading
    public function pageSubheading()
    {
        global $Language;
        if ($this->Subheading != "") {
            return $this->Subheading;
        }
        if ($this->TableName) {
            return $Language->phrase($this->PageID);
        }
        return "";
    }

    // Page name
    public function pageName()
    {
        return CurrentPageName();
    }

    // Page URL
    public function pageUrl($withArgs = true)
    {
        $route = GetRoute();
        $args = RemoveXss($route->getArguments());
        if (!$withArgs) {
            foreach ($args as $key => &$val) {
                $val = "";
            }
            unset($val);
        }
        return rtrim(UrlFor($route->getName(), $args), "/") . "?";
    }

    // Show Page Header
    public function showPageHeader()
    {
        $header = $this->PageHeader;
        $this->pageDataRendering($header);
        if ($header != "") { // Header exists, display
            echo '<div id="ew-page-header">' . $header . '</div>';
        }
    }

    // Show Page Footer
    public function showPageFooter()
    {
        $footer = $this->PageFooter;
        $this->pageDataRendered($footer);
        if ($footer != "") { // Footer exists, display
            echo '<div id="ew-page-footer">' . $footer . '</div>';
        }
    }

    // Set field visibility
    public function setVisibility()
    {
        $this->id->Visible = false;
        $this->verified->setVisibility();
        $this->AccreditedVoters->setVisibility();
        $this->invalidvotes->setVisibility();
        $this->State_id->Visible = false;
        $this->LGA_id->Visible = false;
        $this->Ward_id->setVisibility();
        $this->Unit_id->setVisibility();
        $this->user_id->setVisibility();
        $this->ISsubmited->setVisibility();
        $this->resultscreenshot->setVisibility();
        $this->Date->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'inputresult';
        $this->TableName = 'inputresult';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-add-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (inputresult)
        if (!isset($GLOBALS["inputresult"]) || $GLOBALS["inputresult"]::class == PROJECT_NAMESPACE . "inputresult") {
            $GLOBALS["inputresult"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'inputresult');
        }

        // Start timer
        $DebugTimer = Container("debug.timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] ??= $this->getConnection();

        // User table object
        $UserTable = Container("usertable");
    }

    // Get content from stream
    public function getContents(): string
    {
        global $Response;
        return $Response?->getBody() ?? ob_get_clean();
    }

    // Is lookup
    public function isLookup()
    {
        return SameText(Route(0), Config("API_LOOKUP_ACTION"));
    }

    // Is AutoFill
    public function isAutoFill()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autofill");
    }

    // Is AutoSuggest
    public function isAutoSuggest()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autosuggest");
    }

    // Is modal lookup
    public function isModalLookup()
    {
        return $this->isLookup() && SameText(Post("ajax"), "modal");
    }

    // Is terminated
    public function isTerminated()
    {
        return $this->terminated;
    }

    /**
     * Terminate page
     *
     * @param string $url URL for direction
     * @return void
     */
    public function terminate($url = "")
    {
        if ($this->terminated) {
            return;
        }
        global $TempImages, $DashboardReport, $Response;

        // Page is terminated
        $this->terminated = true;

        // Page Unload event
        if (method_exists($this, "pageUnload")) {
            $this->pageUnload();
        }
        DispatchEvent(new PageUnloadedEvent($this), PageUnloadedEvent::NAME);
        if (!IsApi() && method_exists($this, "pageRedirecting")) {
            $this->pageRedirecting($url);
        }

        // Close connection
        CloseConnections();

        // Return for API
        if (IsApi()) {
            $res = $url === true;
            if (!$res) { // Show response for API
                $ar = array_merge($this->getMessages(), $url ? ["url" => GetUrl($url)] : []);
                WriteJson($ar);
            }
            $this->clearMessages(); // Clear messages for API request
            return;
        } else { // Check if response is JSON
            if (WithJsonResponse()) { // With JSON response
                $this->clearMessages();
                return;
            }
        }

        // Go to URL if specified
        if ($url != "") {
            if (!Config("DEBUG") && ob_get_length()) {
                ob_end_clean();
            }

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $pageName = GetPageName($url);
                $result = ["url" => GetUrl($url), "modal" => "1"];  // Assume return to modal for simplicity
                if (
                    SameString($pageName, GetPageName($this->getListUrl())) ||
                    SameString($pageName, GetPageName($this->getViewUrl())) ||
                    SameString($pageName, GetPageName(CurrentMasterTable()?->getViewUrl() ?? ""))
                ) { // List / View / Master View page
                    if (!SameString($pageName, GetPageName($this->getListUrl()))) { // Not List page
                        $result["caption"] = $this->getModalCaption($pageName);
                        $result["view"] = SameString($pageName, "inputresultview"); // If View page, no primary button
                    } else { // List page
                        $result["error"] = $this->getFailureMessage(); // List page should not be shown as modal => error
                        $this->clearFailureMessage();
                    }
                } else { // Other pages (add messages and then clear messages)
                    $result = array_merge($this->getMessages(), ["modal" => "1"]);
                    $this->clearMessages();
                }
                WriteJson($result);
            } else {
                SaveDebugMessage();
                Redirect(GetUrl($url));
            }
        }
        return; // Return to controller
    }

    // Get records from result set
    protected function getRecordsFromRecordset($rs, $current = false)
    {
        $rows = [];
        if (is_object($rs)) { // Result set
            while ($row = $rs->fetch()) {
                $this->loadRowValues($row); // Set up DbValue/CurrentValue
                $this->resultscreenshot->OldUploadPath = $this->resultscreenshot->getUploadPath(); // PHP
                $this->resultscreenshot->UploadPath = $this->resultscreenshot->OldUploadPath;
                $row = $this->getRecordFromArray($row);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
            }
        } elseif (is_array($rs)) {
            foreach ($rs as $ar) {
                $row = $this->getRecordFromArray($ar);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
            }
        }
        return $rows;
    }

    // Get record from array
    protected function getRecordFromArray($ar)
    {
        $row = [];
        if (is_array($ar)) {
            foreach ($ar as $fldname => $val) {
                if (array_key_exists($fldname, $this->Fields) && ($this->Fields[$fldname]->Visible || $this->Fields[$fldname]->IsPrimaryKey)) { // Primary key or Visible
                    $fld = &$this->Fields[$fldname];
                    if ($fld->HtmlTag == "FILE") { // Upload field
                        if (EmptyValue($val)) {
                            $row[$fldname] = null;
                        } else {
                            if ($fld->DataType == DataType::BLOB) {
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . $fld->Param . "/" . rawurlencode($this->getRecordKeyValue($ar))));
                                $row[$fldname] = ["type" => ContentType($val), "url" => $url, "name" => $fld->Param . ContentExtension($val)];
                            } elseif (!$fld->UploadMultiple || !ContainsString($val, Config("MULTIPLE_UPLOAD_SEPARATOR"))) { // Single file
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $val)));
                                $row[$fldname] = ["type" => MimeContentType($val), "url" => $url, "name" => $val];
                            } else { // Multiple files
                                $files = explode(Config("MULTIPLE_UPLOAD_SEPARATOR"), $val);
                                $ar = [];
                                foreach ($files as $file) {
                                    $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                        "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $file)));
                                    if (!EmptyValue($file)) {
                                        $ar[] = ["type" => MimeContentType($file), "url" => $url, "name" => $file];
                                    }
                                }
                                $row[$fldname] = $ar;
                            }
                        }
                    } else {
                        $row[$fldname] = $val;
                    }
                }
            }
        }
        return $row;
    }

    // Get record key value from array
    protected function getRecordKeyValue($ar)
    {
        $key = "";
        if (is_array($ar)) {
            $key .= @$ar['id'];
        }
        return $key;
    }

    /**
     * Hide fields for add/edit
     *
     * @return void
     */
    protected function hideFieldsForAddEdit()
    {
        if ($this->isAdd() || $this->isCopy() || $this->isGridAdd()) {
            $this->id->Visible = false;
        }
    }

    // Lookup data
    public function lookup(array $req = [], bool $response = true)
    {
        global $Language, $Security;

        // Get lookup object
        $fieldName = $req["field"] ?? null;
        if (!$fieldName) {
            return [];
        }
        $fld = $this->Fields[$fieldName];
        $lookup = $fld->Lookup;
        $name = $req["name"] ?? "";
        if (ContainsString($name, "query_builder_rule")) {
            $lookup->FilterFields = []; // Skip parent fields if any
        }

        // Get lookup parameters
        $lookupType = $req["ajax"] ?? "unknown";
        $pageSize = -1;
        $offset = -1;
        $searchValue = "";
        if (SameText($lookupType, "modal") || SameText($lookupType, "filter")) {
            $searchValue = $req["q"] ?? $req["sv"] ?? "";
            $pageSize = $req["n"] ?? $req["recperpage"] ?? 10;
        } elseif (SameText($lookupType, "autosuggest")) {
            $searchValue = $req["q"] ?? "";
            $pageSize = $req["n"] ?? -1;
            $pageSize = is_numeric($pageSize) ? (int)$pageSize : -1;
            if ($pageSize <= 0) {
                $pageSize = Config("AUTO_SUGGEST_MAX_ENTRIES");
            }
        }
        $start = $req["start"] ?? -1;
        $start = is_numeric($start) ? (int)$start : -1;
        $page = $req["page"] ?? -1;
        $page = is_numeric($page) ? (int)$page : -1;
        $offset = $start >= 0 ? $start : ($page > 0 && $pageSize > 0 ? ($page - 1) * $pageSize : 0);
        $userSelect = Decrypt($req["s"] ?? "");
        $userFilter = Decrypt($req["f"] ?? "");
        $userOrderBy = Decrypt($req["o"] ?? "");
        $keys = $req["keys"] ?? null;
        $lookup->LookupType = $lookupType; // Lookup type
        $lookup->FilterValues = []; // Clear filter values first
        if ($keys !== null) { // Selected records from modal
            if (is_array($keys)) {
                $keys = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $keys);
            }
            $lookup->FilterFields = []; // Skip parent fields if any
            $lookup->FilterValues[] = $keys; // Lookup values
            $pageSize = -1; // Show all records
        } else { // Lookup values
            $lookup->FilterValues[] = $req["v0"] ?? $req["lookupValue"] ?? "";
        }
        $cnt = is_array($lookup->FilterFields) ? count($lookup->FilterFields) : 0;
        for ($i = 1; $i <= $cnt; $i++) {
            $lookup->FilterValues[] = $req["v" . $i] ?? "";
        }
        $lookup->SearchValue = $searchValue;
        $lookup->PageSize = $pageSize;
        $lookup->Offset = $offset;
        if ($userSelect != "") {
            $lookup->UserSelect = $userSelect;
        }
        if ($userFilter != "") {
            $lookup->UserFilter = $userFilter;
        }
        if ($userOrderBy != "") {
            $lookup->UserOrderBy = $userOrderBy;
        }
        return $lookup->toJson($this, $response); // Use settings from current page
    }
    public $FormClassName = "ew-form ew-add-form";
    public $IsModal = false;
    public $IsMobileOrModal = false;
    public $DbMasterFilter = "";
    public $DbDetailFilter = "";
    public $StartRecord;
    public $Priv = 0;
    public $CopyRecord;
    public $MultiPages; // Multi pages object

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $Language, $Security, $CurrentForm, $SkipHeaderFooter;

        // Is modal
        $this->IsModal = ConvertToBool(Param("modal"));
        $this->UseLayout = $this->UseLayout && !$this->IsModal;

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param(Config("PAGE_LAYOUT"), true));

        // View
        $this->View = Get(Config("VIEW"));

        // Load user profile
        if (IsLoggedIn()) {
            Profile()->setUserName(CurrentUserName())->loadFromStorage();
        }

        // Create form object
        $CurrentForm = new HttpForm();
        $this->CurrentAction = Param("action"); // Set up current action
        $this->setVisibility();

        // Set lookup cache
        if (!in_array($this->PageID, Config("LOOKUP_CACHE_PAGE_IDS"))) {
            $this->setUseLookupCache(false);
        }

        // Set up multi page object
        $this->setupMultiPages();

        // Global Page Loading event (in userfn*.php)
        DispatchEvent(new PageLoadingEvent($this), PageLoadingEvent::NAME);

        // Page Load event
        if (method_exists($this, "pageLoad")) {
            $this->pageLoad();
        }

        // Hide fields for add/edit
        if (!$this->UseAjaxActions) {
            $this->hideFieldsForAddEdit();
        }
        // Use inline delete
        if ($this->UseAjaxActions) {
            $this->InlineDelete = true;
        }

        // Set up lookup cache
        $this->setupLookupOptions($this->verified);
        $this->setupLookupOptions($this->State_id);
        $this->setupLookupOptions($this->LGA_id);
        $this->setupLookupOptions($this->Ward_id);
        $this->setupLookupOptions($this->user_id);

        // Load default values for add
        $this->loadDefaultValues();

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        $postBack = false;

        // Set up current action
        if (IsApi()) {
            $this->CurrentAction = "insert"; // Add record directly
            $postBack = true;
        } elseif (Post("action", "") !== "") {
            $this->CurrentAction = Post("action"); // Get form action
            $this->setKey(Post($this->OldKeyName));
            $postBack = true;
        } else {
            // Load key values from QueryString
            if (($keyValue = Get("id") ?? Route("id")) !== null) {
                $this->id->setQueryStringValue($keyValue);
            }
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
            $this->CopyRecord = !EmptyValue($this->OldKey);
            if ($this->CopyRecord) {
                $this->CurrentAction = "copy"; // Copy record
                $this->setKey($this->OldKey); // Set up record key
            } else {
                $this->CurrentAction = "show"; // Display blank record
            }
        }

        // Load old record or default values
        $rsold = $this->loadOldRecord();

        // Load form values
        if ($postBack) {
            $this->loadFormValues(); // Load form values
        }

        // Validate form if post back
        if ($postBack) {
            if (!$this->validateForm()) {
                $this->EventCancelled = true; // Event cancelled
                $this->restoreFormValues(); // Restore form values
                if (IsApi()) {
                    $this->terminate();
                    return;
                } else {
                    $this->CurrentAction = "show"; // Form error, reset action
                }
            }
        }

        // Perform current action
        switch ($this->CurrentAction) {
            case "copy": // Copy an existing record
                if (!$rsold) { // Record not loaded
                    if ($this->getFailureMessage() == "") {
                        $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
                    }
                    $this->terminate("inputresultlist"); // No matching record, return to list
                    return;
                }
                break;
            case "insert": // Add new record
                $this->SendEmail = true; // Send email on add success
                if ($this->addRow($rsold)) { // Add successful
                    if ($this->getSuccessMessage() == "" && Post("addopt") != "1") { // Skip success message for addopt (done in JavaScript)
                        $this->setSuccessMessage($Language->phrase("AddSuccess")); // Set up success message
                    }
                    $returnUrl = $this->getReturnUrl();
                    if (GetPageName($returnUrl) == "inputresultlist") {
                        $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                    } elseif (GetPageName($returnUrl) == "inputresultview") {
                        $returnUrl = $this->getViewUrl(); // View page, return to View page with keyurl directly
                    }

                    // Handle UseAjaxActions with return page
                    if ($this->IsModal && $this->UseAjaxActions) {
                        $this->IsModal = false;
                        if (GetPageName($returnUrl) != "inputresultlist") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "inputresultlist"; // Return list page content
                        }
                    }
                    if (IsJsonResponse()) { // Return to caller
                        $this->terminate(true);
                        return;
                    } else {
                        $this->terminate($returnUrl);
                        return;
                    }
                } elseif (IsApi()) { // API request, return
                    $this->terminate();
                    return;
                } elseif ($this->IsModal && $this->UseAjaxActions) { // Return JSON error message
                    WriteJson(["success" => false, "validation" => $this->getValidationErrors(), "error" => $this->getFailureMessage()]);
                    $this->clearFailureMessage();
                    $this->terminate();
                    return;
                } else {
                    $this->EventCancelled = true; // Event cancelled
                    $this->restoreFormValues(); // Add failed, restore form values
                }
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Render row based on row type
        if ($this->isConfirm()) { // Confirm page
            $this->RowType = RowType::VIEW; // Render view type
        } else {
            $this->RowType = RowType::ADD; // Render add type
        }

        // Render row
        $this->resetAttributes();
        $this->renderRow();

        // Set LoginStatus / Page_Rendering / Page_Render
        if (!IsApi() && !$this->isTerminated()) {
            // Setup login status
            SetupLoginStatus();

            // Pass login status to client side
            SetClientVar("login", LoginStatus());

            // Global Page Rendering event (in userfn*.php)
            DispatchEvent(new PageRenderingEvent($this), PageRenderingEvent::NAME);

            // Page Render event
            if (method_exists($this, "pageRender")) {
                $this->pageRender();
            }

            // Render search option
            if (method_exists($this, "renderSearchOptions")) {
                $this->renderSearchOptions();
            }
        }
    }

    // Get upload files
    protected function getUploadFiles()
    {
        global $CurrentForm, $Language;
        $this->resultscreenshot->Upload->Index = $CurrentForm->Index;
        $this->resultscreenshot->Upload->uploadFile();
        $this->resultscreenshot->CurrentValue = $this->resultscreenshot->Upload->FileName;
    }

    // Load default values
    protected function loadDefaultValues()
    {
        $this->verified->DefaultValue = $this->verified->getDefault(); // PHP
        $this->verified->OldValue = $this->verified->DefaultValue;
        $this->AccreditedVoters->DefaultValue = $this->AccreditedVoters->getDefault(); // PHP
        $this->AccreditedVoters->OldValue = $this->AccreditedVoters->DefaultValue;
        $this->invalidvotes->DefaultValue = $this->invalidvotes->getDefault(); // PHP
        $this->invalidvotes->OldValue = $this->invalidvotes->DefaultValue;
        $this->ISsubmited->DefaultValue = $this->ISsubmited->getDefault(); // PHP
        $this->ISsubmited->OldValue = $this->ISsubmited->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'verified' first before field var 'x_verified'
        $val = $CurrentForm->hasValue("verified") ? $CurrentForm->getValue("verified") : $CurrentForm->getValue("x_verified");
        if (!$this->verified->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->verified->Visible = false; // Disable update for API request
            } else {
                $this->verified->setFormValue($val);
            }
        }

        // Check field name 'AccreditedVoters' first before field var 'x_AccreditedVoters'
        $val = $CurrentForm->hasValue("AccreditedVoters") ? $CurrentForm->getValue("AccreditedVoters") : $CurrentForm->getValue("x_AccreditedVoters");
        if (!$this->AccreditedVoters->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->AccreditedVoters->Visible = false; // Disable update for API request
            } else {
                $this->AccreditedVoters->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'invalidvotes' first before field var 'x_invalidvotes'
        $val = $CurrentForm->hasValue("invalidvotes") ? $CurrentForm->getValue("invalidvotes") : $CurrentForm->getValue("x_invalidvotes");
        if (!$this->invalidvotes->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->invalidvotes->Visible = false; // Disable update for API request
            } else {
                $this->invalidvotes->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Ward_id' first before field var 'x_Ward_id'
        $val = $CurrentForm->hasValue("Ward_id") ? $CurrentForm->getValue("Ward_id") : $CurrentForm->getValue("x_Ward_id");
        if (!$this->Ward_id->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Ward_id->Visible = false; // Disable update for API request
            } else {
                $this->Ward_id->setFormValue($val);
            }
        }

        // Check field name 'Unit_id' first before field var 'x_Unit_id'
        $val = $CurrentForm->hasValue("Unit_id") ? $CurrentForm->getValue("Unit_id") : $CurrentForm->getValue("x_Unit_id");
        if (!$this->Unit_id->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Unit_id->Visible = false; // Disable update for API request
            } else {
                $this->Unit_id->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'user_id' first before field var 'x_user_id'
        $val = $CurrentForm->hasValue("user_id") ? $CurrentForm->getValue("user_id") : $CurrentForm->getValue("x_user_id");
        if (!$this->user_id->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->user_id->Visible = false; // Disable update for API request
            } else {
                $this->user_id->setFormValue($val);
            }
        }

        // Check field name 'ISsubmited' first before field var 'x_ISsubmited'
        $val = $CurrentForm->hasValue("ISsubmited") ? $CurrentForm->getValue("ISsubmited") : $CurrentForm->getValue("x_ISsubmited");
        if (!$this->ISsubmited->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->ISsubmited->Visible = false; // Disable update for API request
            } else {
                $this->ISsubmited->setFormValue($val);
            }
        }

        // Check field name 'id' first before field var 'x_id'
        $val = $CurrentForm->hasValue("id") ? $CurrentForm->getValue("id") : $CurrentForm->getValue("x_id");
		$this->resultscreenshot->OldUploadPath = $this->resultscreenshot->getUploadPath(); // PHP
		$this->resultscreenshot->UploadPath = $this->resultscreenshot->OldUploadPath;
        $this->getUploadFiles(); // Get upload files
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->verified->CurrentValue = $this->verified->FormValue;
        $this->AccreditedVoters->CurrentValue = $this->AccreditedVoters->FormValue;
        $this->invalidvotes->CurrentValue = $this->invalidvotes->FormValue;
        $this->Ward_id->CurrentValue = $this->Ward_id->FormValue;
        $this->Unit_id->CurrentValue = $this->Unit_id->FormValue;
        $this->user_id->CurrentValue = $this->user_id->FormValue;
        $this->ISsubmited->CurrentValue = $this->ISsubmited->FormValue;
    }

    /**
     * Load row based on key values
     *
     * @return void
     */
    public function loadRow()
    {
        global $Security, $Language;
        $filter = $this->getRecordFilter();

        // Call Row Selecting event
        $this->rowSelecting($filter);

        // Load SQL based on filter
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $res = false;
        $row = $conn->fetchAssociative($sql);
        if ($row) {
            $res = true;
            $this->loadRowValues($row); // Load row values
        }

        // Check if valid User ID
        if ($res) {
            $res = $this->showOptionLink("add");
            if (!$res) {
                $userIdMsg = DeniedMessage();
                $this->setFailureMessage($userIdMsg);
            }
        }
        return $res;
    }

    /**
     * Load row values from result set or record
     *
     * @param array $row Record
     * @return void
     */
    public function loadRowValues($row = null)
    {
        $row = is_array($row) ? $row : $this->newRow();

        // Call Row Selected event
        $this->rowSelected($row);
        $this->id->setDbValue($row['id']);
        $this->verified->setDbValue($row['verified']);
        $this->AccreditedVoters->setDbValue($row['AccreditedVoters']);
        $this->invalidvotes->setDbValue($row['invalidvotes']);
        $this->State_id->setDbValue($row['State_id']);
        $this->LGA_id->setDbValue($row['LGA_id']);
        $this->Ward_id->setDbValue($row['Ward_id']);
        $this->Unit_id->setDbValue($row['Unit_id']);
        $this->user_id->setDbValue($row['user_id']);
        $this->ISsubmited->setDbValue($row['ISsubmited']);
        $this->resultscreenshot->Upload->DbValue = $row['resultscreenshot'];
        $this->resultscreenshot->setDbValue($this->resultscreenshot->Upload->DbValue);
        $this->Date->setDbValue($row['Date']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['id'] = $this->id->DefaultValue;
        $row['verified'] = $this->verified->DefaultValue;
        $row['AccreditedVoters'] = $this->AccreditedVoters->DefaultValue;
        $row['invalidvotes'] = $this->invalidvotes->DefaultValue;
        $row['State_id'] = $this->State_id->DefaultValue;
        $row['LGA_id'] = $this->LGA_id->DefaultValue;
        $row['Ward_id'] = $this->Ward_id->DefaultValue;
        $row['Unit_id'] = $this->Unit_id->DefaultValue;
        $row['user_id'] = $this->user_id->DefaultValue;
        $row['ISsubmited'] = $this->ISsubmited->DefaultValue;
        $row['resultscreenshot'] = $this->resultscreenshot->DefaultValue;
        $row['Date'] = $this->Date->DefaultValue;
        return $row;
    }

    // Load old record
    protected function loadOldRecord()
    {
        // Load old record
        if ($this->OldKey != "") {
            $this->setKey($this->OldKey);
            $this->CurrentFilter = $this->getRecordFilter();
            $sql = $this->getCurrentSql();
            $conn = $this->getConnection();
            $rs = ExecuteQuery($sql, $conn);
            if ($row = $rs->fetch()) {
                $this->loadRowValues($row); // Load row values
                return $row;
            }
        }
        $this->loadRowValues(); // Load default row values
        return null;
    }

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // id
        $this->id->RowCssClass = "row";

        // verified
        $this->verified->RowCssClass = "row";

        // AccreditedVoters
        $this->AccreditedVoters->RowCssClass = "row";

        // invalidvotes
        $this->invalidvotes->RowCssClass = "row";

        // State_id
        $this->State_id->RowCssClass = "row";

        // LGA_id
        $this->LGA_id->RowCssClass = "row";

        // Ward_id
        $this->Ward_id->RowCssClass = "row";

        // Unit_id
        $this->Unit_id->RowCssClass = "row";

        // user_id
        $this->user_id->RowCssClass = "row";

        // ISsubmited
        $this->ISsubmited->RowCssClass = "row";

        // resultscreenshot
        $this->resultscreenshot->RowCssClass = "row";

        // Date
        $this->Date->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // verified
            if (strval($this->verified->CurrentValue) != "") {
                $this->verified->ViewValue = $this->verified->optionCaption($this->verified->CurrentValue);
            } else {
                $this->verified->ViewValue = null;
            }

            // AccreditedVoters
            $this->AccreditedVoters->ViewValue = $this->AccreditedVoters->CurrentValue;

            // invalidvotes
            $this->invalidvotes->ViewValue = $this->invalidvotes->CurrentValue;
            $this->invalidvotes->ViewValue = FormatNumber($this->invalidvotes->ViewValue, $this->invalidvotes->formatPattern());

            // State_id
            $curVal = strval($this->State_id->CurrentValue);
            if ($curVal != "") {
                $this->State_id->ViewValue = $this->State_id->lookupCacheOption($curVal);
                if ($this->State_id->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->State_id->Lookup->getTable()->Fields["stateid"]->searchExpression(), "=", $curVal, $this->State_id->Lookup->getTable()->Fields["stateid"]->searchDataType(), "");
                    $lookupFilter = $this->State_id->getSelectFilter($this); // PHP
                    $sqlWrk = $this->State_id->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->State_id->Lookup->renderViewRow($rswrk[0]);
                        $this->State_id->ViewValue = $this->State_id->displayValue($arwrk);
                    } else {
                        $this->State_id->ViewValue = FormatNumber($this->State_id->CurrentValue, $this->State_id->formatPattern());
                    }
                }
            } else {
                $this->State_id->ViewValue = null;
            }

            // LGA_id
            $curVal = strval($this->LGA_id->CurrentValue);
            if ($curVal != "") {
                $this->LGA_id->ViewValue = $this->LGA_id->lookupCacheOption($curVal);
                if ($this->LGA_id->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->LGA_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $curVal, $this->LGA_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                    $lookupFilter = $this->LGA_id->getSelectFilter($this); // PHP
                    $sqlWrk = $this->LGA_id->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->LGA_id->Lookup->renderViewRow($rswrk[0]);
                        $this->LGA_id->ViewValue = $this->LGA_id->displayValue($arwrk);
                    } else {
                        $this->LGA_id->ViewValue = FormatNumber($this->LGA_id->CurrentValue, $this->LGA_id->formatPattern());
                    }
                }
            } else {
                $this->LGA_id->ViewValue = null;
            }

            // Ward_id
            $curVal = strval($this->Ward_id->CurrentValue);
            if ($curVal != "") {
                $this->Ward_id->ViewValue = $this->Ward_id->lookupCacheOption($curVal);
                if ($this->Ward_id->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Ward_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $curVal, $this->Ward_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                    $lookupFilter = $this->Ward_id->getSelectFilter($this); // PHP
                    $sqlWrk = $this->Ward_id->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Ward_id->Lookup->renderViewRow($rswrk[0]);
                        $this->Ward_id->ViewValue = $this->Ward_id->displayValue($arwrk);
                    } else {
                        $this->Ward_id->ViewValue = FormatNumber($this->Ward_id->CurrentValue, $this->Ward_id->formatPattern());
                    }
                }
            } else {
                $this->Ward_id->ViewValue = null;
            }

            // Unit_id
            $this->Unit_id->ViewValue = $this->Unit_id->CurrentValue;
            $this->Unit_id->ViewValue = FormatNumber($this->Unit_id->ViewValue, $this->Unit_id->formatPattern());

            // user_id
            $curVal = strval($this->user_id->CurrentValue);
            if ($curVal != "") {
                $this->user_id->ViewValue = $this->user_id->lookupCacheOption($curVal);
                if ($this->user_id->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->user_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $curVal, $this->user_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                    $sqlWrk = $this->user_id->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->user_id->Lookup->renderViewRow($rswrk[0]);
                        $this->user_id->ViewValue = $this->user_id->displayValue($arwrk);
                    } else {
                        $this->user_id->ViewValue = FormatNumber($this->user_id->CurrentValue, $this->user_id->formatPattern());
                    }
                }
            } else {
                $this->user_id->ViewValue = null;
            }

            // ISsubmited
            $this->ISsubmited->ViewValue = $this->ISsubmited->CurrentValue;
            $this->ISsubmited->ViewValue = FormatNumber($this->ISsubmited->ViewValue, $this->ISsubmited->formatPattern());

            // resultscreenshot
            $this->resultscreenshot->UploadPath = $this->resultscreenshot->getUploadPath(); // PHP
            if (!EmptyValue($this->resultscreenshot->Upload->DbValue)) {
                $this->resultscreenshot->ImageWidth = 100;
                $this->resultscreenshot->ImageHeight = 100;
                $this->resultscreenshot->ImageAlt = $this->resultscreenshot->alt();
                $this->resultscreenshot->ImageCssClass = "ew-image";
                $this->resultscreenshot->ViewValue = $this->resultscreenshot->Upload->DbValue;
            } else {
                $this->resultscreenshot->ViewValue = "";
            }

            // Date
            $this->Date->ViewValue = $this->Date->CurrentValue;
            $this->Date->ViewValue = FormatDateTime($this->Date->ViewValue, $this->Date->formatPattern());

            // verified
            $this->verified->HrefValue = "";

            // AccreditedVoters
            $this->AccreditedVoters->HrefValue = "";

            // invalidvotes
            $this->invalidvotes->HrefValue = "";

            // Ward_id
            $this->Ward_id->HrefValue = "";
            $this->Ward_id->TooltipValue = "";

            // Unit_id
            $this->Unit_id->HrefValue = "";
            $this->Unit_id->TooltipValue = "";

            // user_id
            $this->user_id->HrefValue = "";

            // ISsubmited
            $this->ISsubmited->HrefValue = "";

            // resultscreenshot
            $this->resultscreenshot->UploadPath = $this->resultscreenshot->getUploadPath(); // PHP
            if (!EmptyValue($this->resultscreenshot->Upload->DbValue)) {
                $this->resultscreenshot->HrefValue = GetFileUploadUrl($this->resultscreenshot, $this->resultscreenshot->htmlDecode($this->resultscreenshot->Upload->DbValue)); // Add prefix/suffix
                $this->resultscreenshot->LinkAttrs["target"] = ""; // Add target
                if ($this->isExport()) {
                    $this->resultscreenshot->HrefValue = FullUrl($this->resultscreenshot->HrefValue, "href");
                }
            } else {
                $this->resultscreenshot->HrefValue = "";
            }
            $this->resultscreenshot->ExportHrefValue = $this->resultscreenshot->UploadPath . $this->resultscreenshot->Upload->DbValue;
        } elseif ($this->RowType == RowType::ADD) {
            // verified
            $this->verified->EditValue = $this->verified->options(false);

            // AccreditedVoters
            $this->AccreditedVoters->setupEditAttributes();
            $this->AccreditedVoters->EditValue = $this->AccreditedVoters->CurrentValue;
            if (strval($this->AccreditedVoters->EditValue) != "" && is_numeric($this->AccreditedVoters->EditValue)) {
                $this->AccreditedVoters->EditValue = $this->AccreditedVoters->EditValue;
            }

            // invalidvotes
            $this->invalidvotes->setupEditAttributes();
            $this->invalidvotes->EditValue = $this->invalidvotes->CurrentValue;
            if (strval($this->invalidvotes->EditValue) != "" && is_numeric($this->invalidvotes->EditValue)) {
                $this->invalidvotes->EditValue = FormatNumber($this->invalidvotes->EditValue, null);
            }

            // Ward_id
            $this->Ward_id->setupEditAttributes();
            if (!$Security->isAdmin() && $Security->isLoggedIn() && !$this->userIDAllow("add")) { // Non system admin
                $this->Ward_id->CurrentValue = CurrentUserID();
                $curVal = strval($this->Ward_id->CurrentValue);
                if ($curVal != "") {
                    $this->Ward_id->EditValue = $this->Ward_id->lookupCacheOption($curVal);
                    if ($this->Ward_id->EditValue === null) { // Lookup from database
                        $filterWrk = SearchFilter($this->Ward_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $curVal, $this->Ward_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                        $lookupFilter = $this->Ward_id->getSelectFilter($this); // PHP
                        $sqlWrk = $this->Ward_id->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                        $conn = Conn();
                        $config = $conn->getConfiguration();
                        $config->setResultCache($this->Cache);
                        $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                        $ari = count($rswrk);
                        if ($ari > 0) { // Lookup values found
                            $arwrk = $this->Ward_id->Lookup->renderViewRow($rswrk[0]);
                            $this->Ward_id->EditValue = $this->Ward_id->displayValue($arwrk);
                        } else {
                            $this->Ward_id->EditValue = FormatNumber($this->Ward_id->CurrentValue, $this->Ward_id->formatPattern());
                        }
                    }
                } else {
                    $this->Ward_id->EditValue = null;
                }
            } else {
                $curVal = trim(strval($this->Ward_id->CurrentValue));
                if ($curVal != "") {
                    $this->Ward_id->ViewValue = $this->Ward_id->lookupCacheOption($curVal);
                } else {
                    $this->Ward_id->ViewValue = $this->Ward_id->Lookup !== null && is_array($this->Ward_id->lookupOptions()) && count($this->Ward_id->lookupOptions()) > 0 ? $curVal : null;
                }
                if ($this->Ward_id->ViewValue !== null) { // Load from cache
                    $this->Ward_id->EditValue = array_values($this->Ward_id->lookupOptions());
                } else { // Lookup from database
                    if ($curVal == "") {
                        $filterWrk = "0=1";
                    } else {
                        $filterWrk = SearchFilter($this->Ward_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $this->Ward_id->CurrentValue, $this->Ward_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                    }
                    $lookupFilter = $this->Ward_id->getSelectFilter($this); // PHP
                    $sqlWrk = $this->Ward_id->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    $arwrk = $rswrk;
                    $this->Ward_id->EditValue = $arwrk;
                }
            }

            // Unit_id
            $this->Unit_id->setupEditAttributes();
            $this->Unit_id->EditValue = $this->Unit_id->CurrentValue;
            if (strval($this->Unit_id->EditValue) != "" && is_numeric($this->Unit_id->EditValue)) {
                $this->Unit_id->EditValue = FormatNumber($this->Unit_id->EditValue, null);
            }

            // user_id
            $this->user_id->setupEditAttributes();
            $curVal = trim(strval($this->user_id->CurrentValue));
            if ($curVal != "") {
                $this->user_id->ViewValue = $this->user_id->lookupCacheOption($curVal);
            } else {
                $this->user_id->ViewValue = $this->user_id->Lookup !== null && is_array($this->user_id->lookupOptions()) && count($this->user_id->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->user_id->ViewValue !== null) { // Load from cache
                $this->user_id->EditValue = array_values($this->user_id->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->user_id->Lookup->getTable()->Fields["id"]->searchExpression(), "=", $this->user_id->CurrentValue, $this->user_id->Lookup->getTable()->Fields["id"]->searchDataType(), "");
                }
                $sqlWrk = $this->user_id->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->user_id->EditValue = $arwrk;
            }

            // ISsubmited
            $this->ISsubmited->setupEditAttributes();
            $this->ISsubmited->CurrentValue = FormatNumber($this->ISsubmited->getDefault(), $this->ISsubmited->formatPattern());
            if (strval($this->ISsubmited->EditValue) != "" && is_numeric($this->ISsubmited->EditValue)) {
                $this->ISsubmited->EditValue = FormatNumber($this->ISsubmited->EditValue, null);
            }

            // resultscreenshot
            $this->resultscreenshot->setupEditAttributes();
            $this->resultscreenshot->EditAttrs["capture"] = "user";
            $this->resultscreenshot->UploadPath = $this->resultscreenshot->getUploadPath(); // PHP
            if (!EmptyValue($this->resultscreenshot->Upload->DbValue)) {
                $this->resultscreenshot->ImageWidth = 100;
                $this->resultscreenshot->ImageHeight = 100;
                $this->resultscreenshot->ImageAlt = $this->resultscreenshot->alt();
                $this->resultscreenshot->ImageCssClass = "ew-image";
                $this->resultscreenshot->EditValue = $this->resultscreenshot->Upload->DbValue;
            } else {
                $this->resultscreenshot->EditValue = "";
            }
            if (!EmptyValue($this->resultscreenshot->CurrentValue)) {
                $this->resultscreenshot->Upload->FileName = $this->resultscreenshot->CurrentValue;
            }
            if (!Config("CREATE_UPLOAD_FILE_ON_COPY")) {
                $this->resultscreenshot->Upload->DbValue = null;
            }
            if ($this->isShow() || $this->isCopy()) {
                RenderUploadField($this->resultscreenshot);
            }

            // Add refer script

            // verified
            $this->verified->HrefValue = "";

            // AccreditedVoters
            $this->AccreditedVoters->HrefValue = "";

            // invalidvotes
            $this->invalidvotes->HrefValue = "";

            // Ward_id
            $this->Ward_id->HrefValue = "";

            // Unit_id
            $this->Unit_id->HrefValue = "";

            // user_id
            $this->user_id->HrefValue = "";

            // ISsubmited
            $this->ISsubmited->HrefValue = "";

            // resultscreenshot
            $this->resultscreenshot->UploadPath = $this->resultscreenshot->getUploadPath(); // PHP
            if (!EmptyValue($this->resultscreenshot->Upload->DbValue)) {
                $this->resultscreenshot->HrefValue = GetFileUploadUrl($this->resultscreenshot, $this->resultscreenshot->htmlDecode($this->resultscreenshot->Upload->DbValue)); // Add prefix/suffix
                $this->resultscreenshot->LinkAttrs["target"] = ""; // Add target
                if ($this->isExport()) {
                    $this->resultscreenshot->HrefValue = FullUrl($this->resultscreenshot->HrefValue, "href");
                }
            } else {
                $this->resultscreenshot->HrefValue = "";
            }
            $this->resultscreenshot->ExportHrefValue = $this->resultscreenshot->UploadPath . $this->resultscreenshot->Upload->DbValue;
        }
        if ($this->RowType == RowType::ADD || $this->RowType == RowType::EDIT || $this->RowType == RowType::SEARCH) { // Add/Edit/Search row
            $this->setupFieldTitles();
        }

        // Call Row Rendered event
        if ($this->RowType != RowType::AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Validate form
    protected function validateForm()
    {
        global $Language, $Security;

        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }
        $validateForm = true;
            if ($this->verified->Visible && $this->verified->Required) {
                if ($this->verified->FormValue == "") {
                    $this->verified->addErrorMessage(str_replace("%s", $this->verified->caption(), $this->verified->RequiredErrorMessage));
                }
            }
            if ($this->AccreditedVoters->Visible && $this->AccreditedVoters->Required) {
                if (!$this->AccreditedVoters->IsDetailKey && EmptyValue($this->AccreditedVoters->FormValue)) {
                    $this->AccreditedVoters->addErrorMessage(str_replace("%s", $this->AccreditedVoters->caption(), $this->AccreditedVoters->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->AccreditedVoters->FormValue)) {
                $this->AccreditedVoters->addErrorMessage($this->AccreditedVoters->getErrorMessage(false));
            }
            if ($this->invalidvotes->Visible && $this->invalidvotes->Required) {
                if (!$this->invalidvotes->IsDetailKey && EmptyValue($this->invalidvotes->FormValue)) {
                    $this->invalidvotes->addErrorMessage(str_replace("%s", $this->invalidvotes->caption(), $this->invalidvotes->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->invalidvotes->FormValue)) {
                $this->invalidvotes->addErrorMessage($this->invalidvotes->getErrorMessage(false));
            }
            if ($this->Ward_id->Visible && $this->Ward_id->Required) {
                if (!$this->Ward_id->IsDetailKey && EmptyValue($this->Ward_id->FormValue)) {
                    $this->Ward_id->addErrorMessage(str_replace("%s", $this->Ward_id->caption(), $this->Ward_id->RequiredErrorMessage));
                }
            }
            if ($this->Unit_id->Visible && $this->Unit_id->Required) {
                if (!$this->Unit_id->IsDetailKey && EmptyValue($this->Unit_id->FormValue)) {
                    $this->Unit_id->addErrorMessage(str_replace("%s", $this->Unit_id->caption(), $this->Unit_id->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Unit_id->FormValue)) {
                $this->Unit_id->addErrorMessage($this->Unit_id->getErrorMessage(false));
            }
            if ($this->user_id->Visible && $this->user_id->Required) {
                if (!$this->user_id->IsDetailKey && EmptyValue($this->user_id->FormValue)) {
                    $this->user_id->addErrorMessage(str_replace("%s", $this->user_id->caption(), $this->user_id->RequiredErrorMessage));
                }
            }
            if ($this->ISsubmited->Visible && $this->ISsubmited->Required) {
                if (!$this->ISsubmited->IsDetailKey && EmptyValue($this->ISsubmited->FormValue)) {
                    $this->ISsubmited->addErrorMessage(str_replace("%s", $this->ISsubmited->caption(), $this->ISsubmited->RequiredErrorMessage));
                }
            }
            if ($this->resultscreenshot->Visible && $this->resultscreenshot->Required) {
                if ($this->resultscreenshot->Upload->FileName == "" && !$this->resultscreenshot->Upload->KeepFile) {
                    $this->resultscreenshot->addErrorMessage(str_replace("%s", $this->resultscreenshot->caption(), $this->resultscreenshot->RequiredErrorMessage));
                }
            }

        // Return validate result
        $validateForm = $validateForm && !$this->hasInvalidFields();

        // Call Form_CustomValidate event
        $formCustomError = "";
        $validateForm = $validateForm && $this->formCustomValidate($formCustomError);
        if ($formCustomError != "") {
            $this->setFailureMessage($formCustomError);
        }
        return $validateForm;
    }

    // Add record
    protected function addRow($rsold = null)
    {
        global $Language, $Security;

        // Get new row
        $rsnew = $this->getAddRow();
        if ($this->resultscreenshot->Visible && !$this->resultscreenshot->Upload->KeepFile) {
            $this->resultscreenshot->UploadPath = $this->resultscreenshot->getUploadPath();
            if (!EmptyValue($this->resultscreenshot->Upload->FileName)) {
                $this->resultscreenshot->Upload->DbValue = null;
                FixUploadFileNames($this->resultscreenshot);
                $this->resultscreenshot->setDbValueDef($rsnew, $this->resultscreenshot->Upload->FileName, false);
            }
        }

        // Update current values
        $this->setCurrentValues($rsnew);

        // Check if valid User ID
        if (
            !EmptyValue($Security->currentUserID()) &&
            !$Security->isAdmin() && // Non system admin
            !$Security->isValidUserID($this->Ward_id->CurrentValue)
        ) {
            $userIdMsg = str_replace("%c", CurrentUserID(), $Language->phrase("UnAuthorizedUserID"));
            $userIdMsg = str_replace("%u", strval($this->Ward_id->CurrentValue), $userIdMsg);
            $this->setFailureMessage($userIdMsg);
            return false;
        }
        if ($this->Unit_id->CurrentValue != "") { // Check field with unique index
            $filter = "(`Unit_id` = " . AdjustSql($this->Unit_id->CurrentValue, $this->Dbid) . ")";
            $rsChk = $this->loadRs($filter)->fetch();
            if ($rsChk !== false) {
                $idxErrMsg = str_replace("%f", $this->Unit_id->caption(), $Language->phrase("DupIndex"));
                $idxErrMsg = str_replace("%v", $this->Unit_id->CurrentValue, $idxErrMsg);
                $this->setFailureMessage($idxErrMsg);
                return false;
            }
        }
        $conn = $this->getConnection();

        // Load db values from old row
        $this->loadDbValues($rsold);
        $this->resultscreenshot->OldUploadPath = $this->resultscreenshot->getUploadPath(); // PHP
        $this->resultscreenshot->UploadPath = $this->resultscreenshot->OldUploadPath;

        // Call Row Inserting event
        $insertRow = $this->rowInserting($rsold, $rsnew);
        if ($insertRow) {
            $addRow = $this->insert($rsnew);
            if ($addRow) {
                if ($this->resultscreenshot->Visible && !$this->resultscreenshot->Upload->KeepFile) {
                    $this->resultscreenshot->Upload->DbValue = null;
                    if (!SaveUploadFiles($this->resultscreenshot, $rsnew['resultscreenshot'], false)) {
                        $this->setFailureMessage($Language->phrase("UploadError7"));
                        return false;
                    }
                }
            } elseif (!EmptyValue($this->DbErrorMessage)) { // Show database error
                $this->setFailureMessage($this->DbErrorMessage);
            }
        } else {
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("InsertCancelled"));
            }
            $addRow = false;
        }
        if ($addRow) {
            // Call Row Inserted event
            $this->rowInserted($rsold, $rsnew);
        }

        // Write JSON response
        if (IsJsonResponse() && $addRow) {
            $row = $this->getRecordsFromRecordset([$rsnew], true);
            $table = $this->TableVar;
            WriteJson(["success" => true, "action" => Config("API_ADD_ACTION"), $table => $row]);
        }
        return $addRow;
    }

    /**
     * Get add row
     *
     * @return array
     */
    protected function getAddRow()
    {
        global $Security;
        $rsnew = [];

        // verified
        $this->verified->setDbValueDef($rsnew, $this->verified->CurrentValue, strval($this->verified->CurrentValue) == "");

        // AccreditedVoters
        $this->AccreditedVoters->setDbValueDef($rsnew, $this->AccreditedVoters->CurrentValue, strval($this->AccreditedVoters->CurrentValue) == "");

        // invalidvotes
        $this->invalidvotes->setDbValueDef($rsnew, $this->invalidvotes->CurrentValue, strval($this->invalidvotes->CurrentValue) == "");

        // Ward_id
        $this->Ward_id->setDbValueDef($rsnew, $this->Ward_id->CurrentValue, false);

        // Unit_id
        $this->Unit_id->setDbValueDef($rsnew, $this->Unit_id->CurrentValue, false);

        // user_id
        $this->user_id->setDbValueDef($rsnew, $this->user_id->CurrentValue, false);

        // ISsubmited
        $this->ISsubmited->setDbValueDef($rsnew, $this->ISsubmited->CurrentValue, strval($this->ISsubmited->CurrentValue) == "");

        // resultscreenshot
        if ($this->resultscreenshot->Visible && !$this->resultscreenshot->Upload->KeepFile) {
            if ($this->resultscreenshot->Upload->FileName == "") {
                $rsnew['resultscreenshot'] = null;
            } else {
                FixUploadTempFileNames($this->resultscreenshot);
                $rsnew['resultscreenshot'] = $this->resultscreenshot->Upload->FileName;
            }
        }
        return $rsnew;
    }

    /**
     * Restore add form from row
     * @param array $row Row
     */
    protected function restoreAddFormFromRow($row)
    {
        if (isset($row['verified'])) { // verified
            $this->verified->setFormValue($row['verified']);
        }
        if (isset($row['AccreditedVoters'])) { // AccreditedVoters
            $this->AccreditedVoters->setFormValue($row['AccreditedVoters']);
        }
        if (isset($row['invalidvotes'])) { // invalidvotes
            $this->invalidvotes->setFormValue($row['invalidvotes']);
        }
        if (isset($row['Ward_id'])) { // Ward_id
            $this->Ward_id->setFormValue($row['Ward_id']);
        }
        if (isset($row['Unit_id'])) { // Unit_id
            $this->Unit_id->setFormValue($row['Unit_id']);
        }
        if (isset($row['user_id'])) { // user_id
            $this->user_id->setFormValue($row['user_id']);
        }
        if (isset($row['ISsubmited'])) { // ISsubmited
            $this->ISsubmited->setFormValue($row['ISsubmited']);
        }
        if (isset($row['resultscreenshot'])) { // resultscreenshot
            $this->resultscreenshot->setFormValue($row['resultscreenshot']);
        }
    }

    // Show link optionally based on User ID
    protected function showOptionLink($id = "")
    {
        global $Security;
        if ($Security->isLoggedIn() && !$Security->isAdmin() && !$this->userIDAllow($id)) {
            return $Security->isValidUserID($this->Ward_id->CurrentValue);
        }
        return true;
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("inputresultlist"), "", $this->TableVar, true);
        $pageId = ($this->isCopy()) ? "Copy" : "Add";
        $Breadcrumb->add("add", $pageId, $url);
    }

    // Set up multi pages
    protected function setupMultiPages()
    {
        $pages = new SubPages();
        $pages->Style = "accordion";
        if ($pages->isAccordion()) {
            $pages->Parent = "#accordion_" . $this->PageObjName;
        }
        $pages->add(0);
        $pages->add(1);
        $pages->add(2);
        $pages->add(3);
        $pages->add(4);
        $pages->add(5);
        $this->MultiPages = $pages;
    }

    // Setup lookup options
    public function setupLookupOptions($fld)
    {
        if ($fld->Lookup && $fld->Lookup->Options === null) {
            // Get default connection and filter
            $conn = $this->getConnection();
            $lookupFilter = "";

            // No need to check any more
            $fld->Lookup->Options = [];

            // Set up lookup SQL and connection
            switch ($fld->FieldVar) {
                case "x_verified":
                    break;
                case "x_State_id":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_LGA_id":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_Ward_id":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_user_id":
                    break;
                default:
                    $lookupFilter = "";
                    break;
            }

            // Always call to Lookup->getSql so that user can setup Lookup->Options in Lookup_Selecting server event
            $sql = $fld->Lookup->getSql(false, "", $lookupFilter, $this);

            // Set up lookup cache
            if (!$fld->hasLookupOptions() && $fld->UseLookupCache && $sql != "" && count($fld->Lookup->Options) == 0 && count($fld->Lookup->FilterFields) == 0) {
                $totalCnt = $this->getRecordCount($sql, $conn);
                if ($totalCnt > $fld->LookupCacheCount) { // Total count > cache count, do not cache
                    return;
                }
                $rows = $conn->executeQuery($sql)->fetchAll();
                $ar = [];
                foreach ($rows as $row) {
                    $row = $fld->Lookup->renderViewRow($row, Container($fld->Lookup->LinkTable));
                    $key = $row["lf"];
                    if (IsFloatType($fld->Type)) { // Handle float field
                        $key = (float)$key;
                    }
                    $ar[strval($key)] = $row;
                }
                $fld->Lookup->Options = $ar;
            }
        }
    }

    // Page Load event
    public function pageLoad()
    {
       Language()->setPhrase("DupIndex", " Unit Result was already submitted !");

       //include_once './models/otherincludes/forceprofile.php';
       include_once './models/otherincludes/partytouse.php';
    }

    // Page Unload event
    public function pageUnload()
    {
        //Log("Page Unload");
    }

    // Page Redirecting event
    public function pageRedirecting(&$url)
    {
        /*
      //use only for field agents
    $userlv= CurrentUserlevel();
    if($userlv == 0){
    // get issubmitted status for current agent
    $unitid = CurrentUserInfo("Unit_id");
    $submitedstatus = ExecuteScalar("SELECT `ISsubmited` FROM inputresult WHERE Unit_id='$unitid ' ");

    // use this for non admins 
    if($submitedstatus == 1){ // unit result was submited already
     //include_once './models/otherincludes/pref.php';
    $url = "home";
    }
    }
      */
    }

    // Message Showing event
    // $type = ''|'success'|'failure'|'warning'
    public function messageShowing(&$msg, $type)
    {
        if ($type == "success") {
            //$msg = "your success message";
        } elseif ($type == "failure") {
            //$msg = "your failure message";
        } elseif ($type == "warning") {
            //$msg = "your warning message";
        } else {
            //$msg = "your message";
        }
    }

    // Page Render event
    public function pageRender()
    {
        //Log("Page Render");
    }

    // Page Data Rendering event
    public function pageDataRendering(&$header)
    {
        $userlv= CurrentUserlevel();

        // display unit info for field agents
        if($userlv==0)
        {
        $userid= CurrentUserID();
        // get assigned state,lga,ward and unit IDs
        $stateid =CurrentUserInfo("State_id");
        $lgaid = CurrentUserInfo("LGA_id");
        $wardid = CurrentUserInfo("Ward_id");
        $unitid = CurrentUserInfo("Unit_id");

        // convert to actual text
        $state =ExecuteScalar("SELECT `State` FROM `statestbl` WHERE stateid= '$stateid'");
        $lga = ExecuteScalar("SELECT `name` FROM `local_governments` WHERE id= '$lgaid'");
        $ward =ExecuteScalar("SELECT `wardname` FROM `ward` WHERE id= '$wardid'");
        $unit = ExecuteScalar("SELECT `Pullingunitmane` FROM `unit` WHERE id= '$unitid'");
        $header = '
        <style>.center2 {
        margin: auto;
        width: 100%;
        padding: 10px;
        }
        @media (max-width: 767px) {
        .center{
            width: 107%;
            margin-left:-10px;;
        }
        }
        </style>
        <div class="container-xxl  center2">
        <div class="alert alert-light" role="alert">
        <i>Click  the section header to display the form. <strong style="color:red;">Total Accredited Voters :</strong> This is required to prevent
        figure error. You must input the accurate total accredited votes for your unit</i> <strong>A preview will be loaded when you submit.
        You must click <span style="color:red;">confirm button</span> to send inputed data to server </strong><span><button type="button" disabled = true class="btn btn-primary btn-sm">Result For : '.$state.' | '.$lga.' | '.$ward.' | '.$unit.'</button></span> .
        </div>
        </div>
        ';
        }
           else{
        $header = '
        <style>.center3 {
        margin: auto;
        width: 70%;
        padding: 10px;
        }
        @media (max-width: 767px) {
        .center{
            width: 107%;
            margin-left:-10px;;
        }
        }
        </style>
        <div class="container-xxl  center3">
        <div class="alert alert-light" role="alert">
          <i>Click  the section header to display the form. <strong style="color:red;">Total Accredited Voters :</strong> This is required to prevent
           figure error. You must input the accurate total accredited votes for your unit</i> <strong>A preview will be loaded when you submit.
          You must click <span style="color:red;">confirm button</span> to send inputed data to server </strong> .
        </div></div>';
           }
    }

    // Page Data Rendered event
    public function pageDataRendered(&$footer)
    {
        // Example:
        //$footer = "your footer";
    }

    // Page Breaking event
    public function pageBreaking(&$break, &$content)
    {
        // Example:
        //$break = false; // Skip page break, or
        //$content = "<div style=\"break-after:page;\"></div>"; // Modify page break content
    }

    // Form Custom Validate event
    public function formCustomValidate(&$customError)
    {
        // Return error message in $customError
        return true;
    }
}
