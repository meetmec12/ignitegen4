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
 * Table class for inputresult
 */
class Inputresult extends DbTable
{
    protected $SqlFrom = "";
    protected $SqlSelect = null;
    protected $SqlSelectList = null;
    protected $SqlWhere = "";
    protected $SqlGroupBy = "";
    protected $SqlHaving = "";
    protected $SqlOrderBy = "";
    public $DbErrorMessage = "";
    public $UseSessionForListSql = true;

    // Column CSS classes
    public $LeftColumnClass = "col-sm-2 col-form-label ew-label";
    public $RightColumnClass = "col-sm-10";
    public $OffsetColumnClass = "col-sm-10 offset-sm-2";
    public $TableLeftColumnClass = "w-col-2";

    // Ajax / Modal
    public $UseAjaxActions = false;
    public $ModalSearch = false;
    public $ModalView = false;
    public $ModalAdd = false;
    public $ModalEdit = false;
    public $ModalUpdate = false;
    public $InlineDelete = false;
    public $ModalGridAdd = false;
    public $ModalGridEdit = false;
    public $ModalMultiEdit = false;

    // Fields
    public $id;
    public $verified;
    public $AccreditedVoters;
    public $invalidvotes;
    public $State_id;
    public $LGA_id;
    public $Ward_id;
    public $Unit_id;
    public $user_id;
    public $ISsubmited;
    public $resultscreenshot;
    public $Date;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "inputresult";
        $this->TableName = 'inputresult';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "inputresult";
        $this->Dbid = 'DB';
        $this->ExportAll = true;
        $this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)

        // PDF
        $this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
        $this->ExportPageSize = "a4"; // Page size (PDF only)

        // PhpSpreadsheet
        $this->ExportExcelPageOrientation = null; // Page orientation (PhpSpreadsheet only)
        $this->ExportExcelPageSize = null; // Page size (PhpSpreadsheet only)

        // PHPWord
        $this->ExportWordPageOrientation = ""; // Page orientation (PHPWord only)
        $this->ExportWordPageSize = ""; // Page orientation (PHPWord only)
        $this->ExportWordColumnWidth = null; // Cell width (PHPWord only)
        $this->DetailAdd = false; // Allow detail add
        $this->DetailEdit = false; // Allow detail edit
        $this->DetailView = false; // Allow detail view
        $this->ShowMultipleDetails = false; // Show multiple details
        $this->GridAddRowCount = 5;
        $this->AllowAddDeleteRow = true; // Allow add/delete row
        $this->UseAjaxActions = $this->UseAjaxActions || Config("USE_AJAX_ACTIONS");
        $this->BasicSearch = new BasicSearch($this);

        // id
        $this->id = new DbField(
            $this, // Table
            'x_id', // Variable name
            'id', // Name
            '`id`', // Expression
            '`id`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'NO' // Edit Tag
        );
        $this->id->InputTextType = "text";
        $this->id->Raw = true;
        $this->id->IsAutoIncrement = true; // Autoincrement field
        $this->id->IsPrimaryKey = true; // Primary key field
        $this->id->Nullable = false; // NOT NULL field
        $this->id->Sortable = false; // Allow sort
        $this->id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->id->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['id'] = &$this->id;

        // verified
        $this->verified = new DbField(
            $this, // Table
            'x_verified', // Variable name
            'verified', // Name
            '`verified`', // Expression
            '`verified`', // Basic search expression
            16, // Type
            4, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`verified`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'RADIO' // Edit Tag
        );
        $this->verified->addMethod("getDefault", fn() => 0);
        $this->verified->addMethod("getHiddenValue", fn() => 0);
        $this->verified->InputTextType = "text";
        $this->verified->Raw = true;
        $this->verified->Nullable = false; // NOT NULL field
        global $CurrentLanguage;
        switch ($CurrentLanguage) {
            case "en-US":
                $this->verified->Lookup = new Lookup($this->verified, 'inputresult', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
                break;
            default:
                $this->verified->Lookup = new Lookup($this->verified, 'inputresult', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
                break;
        }
        $this->verified->OptionCount = 2;
        $this->verified->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->verified->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['verified'] = &$this->verified;

        // AccreditedVoters
        $this->AccreditedVoters = new DbField(
            $this, // Table
            'x_AccreditedVoters', // Variable name
            'AccreditedVoters', // Name
            '`AccreditedVoters`', // Expression
            '`AccreditedVoters`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`AccreditedVoters`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->AccreditedVoters->addMethod("getDefault", fn() => 0);
        $this->AccreditedVoters->InputTextType = "number";
        $this->AccreditedVoters->Raw = true;
        $this->AccreditedVoters->Nullable = false; // NOT NULL field
        $this->AccreditedVoters->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->AccreditedVoters->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['AccreditedVoters'] = &$this->AccreditedVoters;

        // invalidvotes
        $this->invalidvotes = new DbField(
            $this, // Table
            'x_invalidvotes', // Variable name
            'invalidvotes', // Name
            '`invalidvotes`', // Expression
            '`invalidvotes`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`invalidvotes`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->invalidvotes->addMethod("getDefault", fn() => 0);
        $this->invalidvotes->InputTextType = "number";
        $this->invalidvotes->Raw = true;
        $this->invalidvotes->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->invalidvotes->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['invalidvotes'] = &$this->invalidvotes;

        // State_id
        $this->State_id = new DbField(
            $this, // Table
            'x_State_id', // Variable name
            'State_id', // Name
            '`State_id`', // Expression
            '`State_id`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`State_id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->State_id->addMethod("getSelectFilter", fn() => "`status`=1");
        $this->State_id->InputTextType = "text";
        $this->State_id->Raw = true;
        $this->State_id->Nullable = false; // NOT NULL field
        $this->State_id->Required = true; // Required field
        $this->State_id->setSelectMultiple(false); // Select one
        $this->State_id->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->State_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        global $CurrentLanguage;
        switch ($CurrentLanguage) {
            case "en-US":
                $this->State_id->Lookup = new Lookup($this->State_id, 'statestbl', true, 'stateid', ["State","","",""], '', '', [], [], [], [], [], [], false, '`State`', '', "`State`");
                break;
            default:
                $this->State_id->Lookup = new Lookup($this->State_id, 'statestbl', true, 'stateid', ["State","","",""], '', '', [], [], [], [], [], [], false, '`State`', '', "`State`");
                break;
        }
        $this->State_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->State_id->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['State_id'] = &$this->State_id;

        // LGA_id
        $this->LGA_id = new DbField(
            $this, // Table
            'x_LGA_id', // Variable name
            'LGA_id', // Name
            '`LGA_id`', // Expression
            '`LGA_id`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`LGA_id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->LGA_id->addMethod("getSelectFilter", fn() => "`status`=1");
        $this->LGA_id->InputTextType = "text";
        $this->LGA_id->Raw = true;
        $this->LGA_id->Nullable = false; // NOT NULL field
        $this->LGA_id->Required = true; // Required field
        $this->LGA_id->setSelectMultiple(false); // Select one
        $this->LGA_id->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->LGA_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        global $CurrentLanguage;
        switch ($CurrentLanguage) {
            case "en-US":
                $this->LGA_id->Lookup = new Lookup($this->LGA_id, 'local_governments', true, 'id', ["name","","",""], '', '', [], [], [], [], [], [], false, '`name`', '', "`name`");
                break;
            default:
                $this->LGA_id->Lookup = new Lookup($this->LGA_id, 'local_governments', true, 'id', ["name","","",""], '', '', [], [], [], [], [], [], false, '`name`', '', "`name`");
                break;
        }
        $this->LGA_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->LGA_id->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['LGA_id'] = &$this->LGA_id;

        // Ward_id
        $this->Ward_id = new DbField(
            $this, // Table
            'x_Ward_id', // Variable name
            'Ward_id', // Name
            '`Ward_id`', // Expression
            '`Ward_id`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Ward_id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Ward_id->addMethod("getSelectFilter", fn() => "`status`=1");
        $this->Ward_id->InputTextType = "text";
        $this->Ward_id->Raw = true;
        $this->Ward_id->Nullable = false; // NOT NULL field
        $this->Ward_id->Required = true; // Required field
        $this->Ward_id->setSelectMultiple(false); // Select one
        $this->Ward_id->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Ward_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        global $CurrentLanguage;
        switch ($CurrentLanguage) {
            case "en-US":
                $this->Ward_id->Lookup = new Lookup($this->Ward_id, 'ward', true, 'id', ["wardname","","",""], '', '', [], ["x_Unit_id"], [], [], [], [], false, '`wardname`', '', "`wardname`");
                break;
            default:
                $this->Ward_id->Lookup = new Lookup($this->Ward_id, 'ward', true, 'id', ["wardname","","",""], '', '', [], ["x_Unit_id"], [], [], [], [], false, '`wardname`', '', "`wardname`");
                break;
        }
        $this->Ward_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Ward_id->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Ward_id'] = &$this->Ward_id;

        // Unit_id
        $this->Unit_id = new DbField(
            $this, // Table
            'x_Unit_id', // Variable name
            'Unit_id', // Name
            '`Unit_id`', // Expression
            '`Unit_id`', // Basic search expression
            21, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Unit_id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Unit_id->addMethod("getSelectFilter", fn() => "`status`=1");
        $this->Unit_id->InputTextType = "text";
        $this->Unit_id->Raw = true;
        $this->Unit_id->Nullable = false; // NOT NULL field
        $this->Unit_id->Required = true; // Required field
        $this->Unit_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Unit_id->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Unit_id'] = &$this->Unit_id;

        // user_id
        $this->user_id = new DbField(
            $this, // Table
            'x_user_id', // Variable name
            'user_id', // Name
            '`user_id`', // Expression
            '`user_id`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`user_id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->user_id->InputTextType = "text";
        $this->user_id->Raw = true;
        $this->user_id->Nullable = false; // NOT NULL field
        $this->user_id->Required = true; // Required field
        $this->user_id->setSelectMultiple(false); // Select one
        $this->user_id->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->user_id->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        global $CurrentLanguage;
        switch ($CurrentLanguage) {
            case "en-US":
                $this->user_id->Lookup = new Lookup($this->user_id, 'agents', false, 'id', ["Username","FullName","",""], '', '', [], [], [], [], [], [], false, '', '', "CONCAT(COALESCE(`Username`, ''),'" . ValueSeparator(1, $this->user_id) . "',COALESCE(`FullName`,''))");
                break;
            default:
                $this->user_id->Lookup = new Lookup($this->user_id, 'agents', false, 'id', ["Username","FullName","",""], '', '', [], [], [], [], [], [], false, '', '', "CONCAT(COALESCE(`Username`, ''),'" . ValueSeparator(1, $this->user_id) . "',COALESCE(`FullName`,''))");
                break;
        }
        $this->user_id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->user_id->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['user_id'] = &$this->user_id;

        // ISsubmited
        $this->ISsubmited = new DbField(
            $this, // Table
            'x_ISsubmited', // Variable name
            'ISsubmited', // Name
            '`ISsubmited`', // Expression
            '`ISsubmited`', // Basic search expression
            16, // Type
            4, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`ISsubmited`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'HIDDEN' // Edit Tag
        );
        $this->ISsubmited->addMethod("getDefault", fn() => 0);
        $this->ISsubmited->addMethod("getHiddenValue", fn() => 0);
        $this->ISsubmited->InputTextType = "text";
        $this->ISsubmited->Raw = true;
        $this->ISsubmited->Nullable = false; // NOT NULL field
        $this->ISsubmited->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->ISsubmited->SearchOperators = ["=", "<>"];
        $this->Fields['ISsubmited'] = &$this->ISsubmited;

        // resultscreenshot
        $this->resultscreenshot = new DbField(
            $this, // Table
            'x_resultscreenshot', // Variable name
            'resultscreenshot', // Name
            '`resultscreenshot`', // Expression
            '`resultscreenshot`', // Basic search expression
            200, // Type
            255, // Size
            -1, // Date/Time format
            true, // Is upload field
            '`resultscreenshot`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'IMAGE', // View Tag
            'FILE' // Edit Tag
        );
        $this->resultscreenshot->addMethod("getUploadPath", fn() => 'screenshot');
        $this->resultscreenshot->InputTextType = "text";
        $this->resultscreenshot->UploadAllowedFileExt = "jpeg,jpg,png,pdf";
        $this->resultscreenshot->UploadMaxFileSize = 3000000;
        $this->resultscreenshot->SearchOperators = ["=", "<>", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['resultscreenshot'] = &$this->resultscreenshot;

        // Date
        $this->Date = new DbField(
            $this, // Table
            'x_Date', // Variable name
            'Date', // Name
            '`Date`', // Expression
            CastDateFieldForLike("`Date`", 7, "DB"), // Basic search expression
            135, // Type
            19, // Size
            7, // Date/Time format
            false, // Is upload field
            '`Date`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Date->InputTextType = "text";
        $this->Date->Raw = true;
        $this->Date->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Date->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Date'] = &$this->Date;

        // Add Doctrine Cache
        $this->Cache = new \Symfony\Component\Cache\Adapter\ArrayAdapter();
        $this->CacheProfile = new \Doctrine\DBAL\Cache\QueryCacheProfile(0, $this->TableVar);

        // Call Table Load event
        $this->tableLoad();
    }

    // Field Visibility
    public function getFieldVisibility($fldParm)
    {
        global $Security;
        return $this->$fldParm->Visible; // Returns original value
    }

    // Set left column class (must be predefined col-*-* classes of Bootstrap grid system)
    public function setLeftColumnClass($class)
    {
        if (preg_match('/^col\-(\w+)\-(\d+)$/', $class, $match)) {
            $this->LeftColumnClass = $class . " col-form-label ew-label";
            $this->RightColumnClass = "col-" . $match[1] . "-" . strval(12 - (int)$match[2]);
            $this->OffsetColumnClass = $this->RightColumnClass . " " . str_replace("col-", "offset-", $class);
            $this->TableLeftColumnClass = preg_replace('/^col-\w+-(\d+)$/', "w-col-$1", $class); // Change to w-col-*
        }
    }

    // Single column sort
    public function updateSort(&$fld)
    {
        if ($this->CurrentOrder == $fld->Name) {
            $sortField = $fld->Expression;
            $lastSort = $fld->getSort();
            if (in_array($this->CurrentOrderType, ["ASC", "DESC", "NO"])) {
                $curSort = $this->CurrentOrderType;
            } else {
                $curSort = $lastSort;
            }
            $orderBy = in_array($curSort, ["ASC", "DESC"]) ? $sortField . " " . $curSort : "";
            $this->setSessionOrderBy($orderBy); // Save to Session
        }
    }

    // Update field sort
    public function updateFieldSort()
    {
        $orderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
        $flds = GetSortFields($orderBy);
        foreach ($this->Fields as $field) {
            $fldSort = "";
            foreach ($flds as $fld) {
                if ($fld[0] == $field->Expression || $fld[0] == $field->VirtualExpression) {
                    $fldSort = $fld[1];
                }
            }
            $field->setSort($fldSort);
        }
    }

    // Render X Axis for chart
    public function renderChartXAxis($chartVar, $chartRow)
    {
        return $chartRow;
    }

    // Get FROM clause
    public function getSqlFrom()
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "inputresult";
    }

    // Get FROM clause (for backward compatibility)
    public function sqlFrom()
    {
        return $this->getSqlFrom();
    }

    // Set FROM clause
    public function setSqlFrom($v)
    {
        $this->SqlFrom = $v;
    }

    // Get SELECT clause
    public function getSqlSelect() // Select
    {
        return $this->SqlSelect ?? $this->getQueryBuilder()->select($this->sqlSelectFields());
    }

    // Get list of fields
    private function sqlSelectFields()
    {
        $useFieldNames = false;
        $fieldNames = [];
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($this->Fields as $field) {
            $expr = $field->Expression;
            $customExpr = $field->CustomDataType?->convertToPHPValueSQL($expr, $platform) ?? $expr;
            if ($customExpr != $expr) {
                $fieldNames[] = $customExpr . " AS " . QuotedName($field->Name, $this->Dbid);
                $useFieldNames = true;
            } else {
                $fieldNames[] = $expr;
            }
        }
        return $useFieldNames ? implode(", ", $fieldNames) : "*";
    }

    // Get SELECT clause (for backward compatibility)
    public function sqlSelect()
    {
        return $this->getSqlSelect();
    }

    // Set SELECT clause
    public function setSqlSelect($v)
    {
        $this->SqlSelect = $v;
    }

    // Get WHERE clause
    public function getSqlWhere()
    {
        $where = ($this->SqlWhere != "") ? $this->SqlWhere : "";
        $this->DefaultFilter = "";
        AddFilter($where, $this->DefaultFilter);
        return $where;
    }

    // Get WHERE clause (for backward compatibility)
    public function sqlWhere()
    {
        return $this->getSqlWhere();
    }

    // Set WHERE clause
    public function setSqlWhere($v)
    {
        $this->SqlWhere = $v;
    }

    // Get GROUP BY clause
    public function getSqlGroupBy()
    {
        return $this->SqlGroupBy != "" ? $this->SqlGroupBy : "";
    }

    // Get GROUP BY clause (for backward compatibility)
    public function sqlGroupBy()
    {
        return $this->getSqlGroupBy();
    }

    // set GROUP BY clause
    public function setSqlGroupBy($v)
    {
        $this->SqlGroupBy = $v;
    }

    // Get HAVING clause
    public function getSqlHaving() // Having
    {
        return ($this->SqlHaving != "") ? $this->SqlHaving : "";
    }

    // Get HAVING clause (for backward compatibility)
    public function sqlHaving()
    {
        return $this->getSqlHaving();
    }

    // Set HAVING clause
    public function setSqlHaving($v)
    {
        $this->SqlHaving = $v;
    }

    // Get ORDER BY clause
    public function getSqlOrderBy()
    {
        return ($this->SqlOrderBy != "") ? $this->SqlOrderBy : "";
    }

    // Get ORDER BY clause (for backward compatibility)
    public function sqlOrderBy()
    {
        return $this->getSqlOrderBy();
    }

    // set ORDER BY clause
    public function setSqlOrderBy($v)
    {
        $this->SqlOrderBy = $v;
    }

    // Apply User ID filters
    public function applyUserIDFilters($filter, $id = "")
    {
        global $Security;
        // Add User ID filter
        if ($Security->currentUserID() != "" && !$Security->isAdmin()) { // Non system admin
            $filter = $this->addUserIDFilter($filter, $id);
        }
        return $filter;
    }

    // Check if User ID security allows view all
    public function userIDAllow($id = "")
    {
        $allow = $this->UserIDAllowSecurity;
        switch ($id) {
            case "add":
            case "copy":
            case "gridadd":
            case "register":
            case "addopt":
                return ($allow & Allow::ADD->value) == Allow::ADD->value;
            case "edit":
            case "gridedit":
            case "update":
            case "changepassword":
            case "resetpassword":
                return ($allow & Allow::EDIT->value) == Allow::EDIT->value;
            case "delete":
                return ($allow & Allow::DELETE->value) == Allow::DELETE->value;
            case "view":
                return ($allow & Allow::VIEW->value) == Allow::VIEW->value;
            case "search":
                return ($allow & Allow::SEARCH->value) == Allow::SEARCH->value;
            case "lookup":
                return ($allow & Allow::LOOKUP->value) == Allow::LOOKUP->value;
            default:
                return ($allow & Allow::LIST->value) == Allow::LIST->value;
        }
    }

    /**
     * Get record count
     *
     * @param string|QueryBuilder $sql SQL or QueryBuilder
     * @param mixed $c Connection
     * @return int
     */
    public function getRecordCount($sql, $c = null)
    {
        $cnt = -1;
        $sqlwrk = $sql instanceof QueryBuilder // Query builder
            ? (clone $sql)->resetQueryPart("orderBy")->getSQL()
            : $sql;
        $pattern = '/^SELECT\s([\s\S]+?)\sFROM\s/i';
        // Skip Custom View / SubQuery / SELECT DISTINCT / ORDER BY
        if (
            in_array($this->TableType, ["TABLE", "VIEW", "LINKTABLE"]) &&
            preg_match($pattern, $sqlwrk) &&
            !preg_match('/\(\s*(SELECT[^)]+)\)/i', $sqlwrk) &&
            !preg_match('/^\s*SELECT\s+DISTINCT\s+/i', $sqlwrk) &&
            !preg_match('/\s+ORDER\s+BY\s+/i', $sqlwrk)
        ) {
            $sqlcnt = "SELECT COUNT(*) FROM " . preg_replace($pattern, "", $sqlwrk);
        } else {
            $sqlcnt = "SELECT COUNT(*) FROM (" . $sqlwrk . ") COUNT_TABLE";
        }
        $conn = $c ?? $this->getConnection();
        $cnt = $conn->fetchOne($sqlcnt);
        if ($cnt !== false) {
            return (int)$cnt;
        }
        // Unable to get count by SELECT COUNT(*), execute the SQL to get record count directly
        $result = $conn->executeQuery($sqlwrk);
        $cnt = $result->rowCount();
        if ($cnt == 0) { // Unable to get record count, count directly
            while ($result->fetch()) {
                $cnt++;
            }
        }
        return $cnt;
    }

    // Get SQL
    public function getSql($where, $orderBy = "")
    {
        return $this->getSqlAsQueryBuilder($where, $orderBy)->getSQL();
    }

    // Get QueryBuilder
    public function getSqlAsQueryBuilder($where, $orderBy = "")
    {
        return $this->buildSelectSql(
            $this->getSqlSelect(),
            $this->getSqlFrom(),
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $where,
            $orderBy
        );
    }

    // Table SQL
    public function getCurrentSql()
    {
        $filter = $this->CurrentFilter;
        $filter = $this->applyUserIDFilters($filter);
        $sort = $this->getSessionOrderBy();
        return $this->getSql($filter, $sort);
    }

    /**
     * Table SQL with List page filter
     *
     * @return QueryBuilder
     */
    public function getListSql()
    {
        $filter = $this->UseSessionForListSql ? $this->getSessionWhere() : "";
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $select = $this->getSqlSelect();
        $from = $this->getSqlFrom();
        $sort = $this->UseSessionForListSql ? $this->getSessionOrderBy() : "";
        $this->Sort = $sort;
        return $this->buildSelectSql(
            $select,
            $from,
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $filter,
            $sort
        );
    }

    // Get ORDER BY clause
    public function getOrderBy()
    {
        $orderBy = $this->getSqlOrderBy();
        $sort = $this->getSessionOrderBy();
        if ($orderBy != "" && $sort != "") {
            $orderBy .= ", " . $sort;
        } elseif ($sort != "") {
            $orderBy = $sort;
        }
        return $orderBy;
    }

    // Get record count based on filter (for detail record count in master table pages)
    public function loadRecordCount($filter)
    {
        $origFilter = $this->CurrentFilter;
        $this->CurrentFilter = $filter;
        $this->recordsetSelecting($this->CurrentFilter);
        $isCustomView = $this->TableType == "CUSTOMVIEW";
        $select = $isCustomView ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $isCustomView ? $this->getSqlGroupBy() : "";
        $having = $isCustomView ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $this->CurrentFilter, "");
        $cnt = $this->getRecordCount($sql);
        $this->CurrentFilter = $origFilter;
        return $cnt;
    }

    // Get record count (for current List page)
    public function listRecordCount()
    {
        $filter = $this->getSessionWhere();
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $isCustomView = $this->TableType == "CUSTOMVIEW";
        $select = $isCustomView ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $isCustomView ? $this->getSqlGroupBy() : "";
        $having = $isCustomView ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $filter, "");
        $cnt = $this->getRecordCount($sql);
        return $cnt;
    }

    /**
     * INSERT statement
     *
     * @param mixed $rs
     * @return QueryBuilder
     */
    public function insertSql(&$rs)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->insert($this->UpdateTable);
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom) {
                continue;
            }
            $field = $this->Fields[$name];
            $parm = $queryBuilder->createPositionalParameter($value, $field->getParameterType());
            $parm = $field->CustomDataType?->convertToDatabaseValueSQL($parm, $platform) ?? $parm; // Convert database SQL
            $queryBuilder->setValue($field->Expression, $parm);
        }
        return $queryBuilder;
    }

    // Insert
    public function insert(&$rs)
    {
        $conn = $this->getConnection();
        try {
            $queryBuilder = $this->insertSql($rs);
            $result = $queryBuilder->executeStatement();
            $this->DbErrorMessage = "";
        } catch (\Exception $e) {
            $result = false;
            $this->DbErrorMessage = $e->getMessage();
        }
        if ($result) {
            $this->id->setDbValue($conn->lastInsertId());
            $rs['id'] = $this->id->DbValue;
        }
        return $result;
    }

    /**
     * UPDATE statement
     *
     * @param array $rs Data to be updated
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function updateSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->update($this->UpdateTable);
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom || $this->Fields[$name]->IsAutoIncrement) {
                continue;
            }
            $field = $this->Fields[$name];
            $parm = $queryBuilder->createPositionalParameter($value, $field->getParameterType());
            $parm = $field->CustomDataType?->convertToDatabaseValueSQL($parm, $platform) ?? $parm; // Convert database SQL
            $queryBuilder->set($field->Expression, $parm);
        }
        $filter = $curfilter ? $this->CurrentFilter : "";
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        AddFilter($filter, $where);
        if ($filter != "") {
            $queryBuilder->where($filter);
        }
        return $queryBuilder;
    }

    // Update
    public function update(&$rs, $where = "", $rsold = null, $curfilter = true)
    {
        // If no field is updated, execute may return 0. Treat as success
        try {
            $success = $this->updateSql($rs, $where, $curfilter)->executeStatement();
            $success = $success > 0 ? $success : true;
            $this->DbErrorMessage = "";
        } catch (\Exception $e) {
            $success = false;
            $this->DbErrorMessage = $e->getMessage();
        }

        // Return auto increment field
        if ($success) {
            if (!isset($rs['id']) && !EmptyValue($this->id->CurrentValue)) {
                $rs['id'] = $this->id->CurrentValue;
            }
        }
        return $success;
    }

    /**
     * DELETE statement
     *
     * @param array $rs Key values
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function deleteSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->delete($this->UpdateTable);
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        if ($rs) {
            if (array_key_exists('id', $rs)) {
                AddFilter($where, QuotedName('id', $this->Dbid) . '=' . QuotedValue($rs['id'], $this->id->DataType, $this->Dbid));
            }
        }
        $filter = $curfilter ? $this->CurrentFilter : "";
        AddFilter($filter, $where);
        return $queryBuilder->where($filter != "" ? $filter : "0=1");
    }

    // Delete
    public function delete(&$rs, $where = "", $curfilter = false)
    {
        $success = true;
        if ($success) {
            try {
                $success = $this->deleteSql($rs, $where, $curfilter)->executeStatement();
                $this->DbErrorMessage = "";
            } catch (\Exception $e) {
                $success = false;
                $this->DbErrorMessage = $e->getMessage();
            }
        }
        return $success;
    }

    // Load DbValue from result set or array
    protected function loadDbValues($row)
    {
        if (!is_array($row)) {
            return;
        }
        $this->id->DbValue = $row['id'];
        $this->verified->DbValue = $row['verified'];
        $this->AccreditedVoters->DbValue = $row['AccreditedVoters'];
        $this->invalidvotes->DbValue = $row['invalidvotes'];
        $this->State_id->DbValue = $row['State_id'];
        $this->LGA_id->DbValue = $row['LGA_id'];
        $this->Ward_id->DbValue = $row['Ward_id'];
        $this->Unit_id->DbValue = $row['Unit_id'];
        $this->user_id->DbValue = $row['user_id'];
        $this->ISsubmited->DbValue = $row['ISsubmited'];
        $this->resultscreenshot->Upload->DbValue = $row['resultscreenshot'];
        $this->Date->DbValue = $row['Date'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
        $this->resultscreenshot->OldUploadPath = $this->resultscreenshot->getUploadPath(); // PHP
        $oldFiles = EmptyValue($row['resultscreenshot']) ? [] : [$row['resultscreenshot']];
        foreach ($oldFiles as $oldFile) {
            if (file_exists($this->resultscreenshot->oldPhysicalUploadPath() . $oldFile)) {
                @unlink($this->resultscreenshot->oldPhysicalUploadPath() . $oldFile);
            }
        }
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`id` = @id@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->id->CurrentValue : $this->id->OldValue;
        if (EmptyValue($val)) {
            return "";
        } else {
            $keys[] = $val;
        }
        $keySeparator ??= Config("COMPOSITE_KEY_SEPARATOR");
        return implode($keySeparator, $keys);
    }

    // Set Key
    public function setKey($key, $current = false, $keySeparator = null)
    {
        $keySeparator ??= Config("COMPOSITE_KEY_SEPARATOR");
        $this->OldKey = strval($key);
        $keys = explode($keySeparator, $this->OldKey);
        if (count($keys) == 1) {
            if ($current) {
                $this->id->CurrentValue = $keys[0];
            } else {
                $this->id->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('id', $row) ? $row['id'] : null;
        } else {
            $val = !EmptyValue($this->id->OldValue) && !$current ? $this->id->OldValue : $this->id->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@id@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
        }
        return $keyFilter;
    }

    // Return page URL
    public function getReturnUrl()
    {
        $referUrl = ReferUrl();
        $referPageName = ReferPageName();
        $name = PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL");
        // Get referer URL automatically
        if ($referUrl != "" && $referPageName != CurrentPageName() && $referPageName != "login") { // Referer not same page or login page
            $_SESSION[$name] = $referUrl; // Save to Session
        }
        return $_SESSION[$name] ?? GetUrl("inputresultlist");
    }

    // Set return page URL
    public function setReturnUrl($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL")] = $v;
    }

    // Get modal caption
    public function getModalCaption($pageName)
    {
        global $Language;
        return match ($pageName) {
            "inputresultview" => $Language->phrase("View"),
            "inputresultedit" => $Language->phrase("Edit"),
            "inputresultadd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "inputresultlist";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "InputresultView",
            Config("API_ADD_ACTION") => "InputresultAdd",
            Config("API_EDIT_ACTION") => "InputresultEdit",
            Config("API_DELETE_ACTION") => "InputresultDelete",
            Config("API_LIST_ACTION") => "InputresultList",
            default => ""
        };
    }

    // Current URL
    public function getCurrentUrl($parm = "")
    {
        $url = CurrentPageUrl(false);
        if ($parm != "") {
            $url = $this->keyUrl($url, $parm);
        } else {
            $url = $this->keyUrl($url, Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // List URL
    public function getListUrl()
    {
        return "inputresultlist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("inputresultview", $parm);
        } else {
            $url = $this->keyUrl("inputresultview", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "inputresultadd?" . $parm;
        } else {
            $url = "inputresultadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("inputresultedit", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("inputresultlist", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("inputresultadd", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("inputresultlist", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("inputresultdelete", $parm);
        }
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"id\":" . VarToJson($this->id->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->id->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->id->CurrentValue);
        } else {
            return "javascript:ew.alert(ew.language.phrase('InvalidRecord'));";
        }
        if ($parm != "") {
            $url .= "?" . $parm;
        }
        return $url;
    }

    // Render sort
    public function renderFieldHeader($fld)
    {
        global $Security, $Language;
        $sortUrl = "";
        $attrs = "";
        if ($this->PageID != "grid" && $fld->Sortable) {
            $sortUrl = $this->sortUrl($fld);
            $attrs = ' role="button" data-ew-action="sort" data-ajax="' . ($this->UseAjaxActions ? "true" : "false") . '" data-sort-url="' . $sortUrl . '" data-sort-type="1"';
            if ($this->ContextClass) { // Add context
                $attrs .= ' data-context="' . HtmlEncode($this->ContextClass) . '"';
            }
        }
        $html = '<div class="ew-table-header-caption"' . $attrs . '>' . $fld->caption() . '</div>';
        if ($sortUrl) {
            $html .= '<div class="ew-table-header-sort">' . $fld->getSortIcon() . '</div>';
        }
        if ($this->PageID != "grid" && !$this->isExport() && $fld->UseFilter && $Security->canSearch()) {
            $html .= '<div class="ew-filter-dropdown-btn" data-ew-action="filter" data-table="' . $fld->TableVar . '" data-field="' . $fld->FieldVar .
                '"><div class="ew-table-header-filter" role="button" aria-haspopup="true">' . $Language->phrase("Filter") .
                (is_array($fld->EditValue) ? str_replace("%c", count($fld->EditValue), $Language->phrase("FilterCount")) : '') .
                '</div></div>';
        }
        $html = '<div class="ew-table-header-btn">' . $html . '</div>';
        if ($this->UseCustomTemplate) {
            $scriptId = str_replace("{id}", $fld->TableVar . "_" . $fld->Param, "tpc_{id}");
            $html = '<template id="' . $scriptId . '">' . $html . '</template>';
        }
        return $html;
    }

    // Sort URL
    public function sortUrl($fld)
    {
        global $DashboardReport;
        if (
            $this->CurrentAction || $this->isExport() ||
            in_array($fld->Type, [128, 204, 205])
        ) { // Unsortable data type
                return "";
        } elseif ($fld->Sortable) {
            $urlParm = "order=" . urlencode($fld->Name) . "&amp;ordertype=" . $fld->getNextSort();
            if ($DashboardReport) {
                $urlParm .= "&amp;" . Config("PAGE_DASHBOARD") . "=" . $DashboardReport;
            }
            return $this->addMasterUrl($this->CurrentPageName . "?" . $urlParm);
        } else {
            return "";
        }
    }

    // Get record keys from Post/Get/Session
    public function getRecordKeys()
    {
        $arKeys = [];
        $arKey = [];
        if (Param("key_m") !== null) {
            $arKeys = Param("key_m");
            $cnt = count($arKeys);
        } else {
            $isApi = IsApi();
            $keyValues = $isApi
                ? (Route(0) == "export"
                    ? array_map(fn ($i) => Route($i + 3), range(0, 0))  // Export API
                    : array_map(fn ($i) => Route($i + 2), range(0, 0))) // Other API
                : []; // Non-API
            if (($keyValue = Param("id") ?? Route("id")) !== null) {
                $arKeys[] = $keyValue;
            } elseif ($isApi && (($keyValue = Key(0) ?? $keyValues[0] ?? null) !== null)) {
                $arKeys[] = $keyValue;
            } else {
                $arKeys = null; // Do not setup
            }
        }
        // Check keys
        $ar = [];
        if (is_array($arKeys)) {
            foreach ($arKeys as $key) {
                if (!is_numeric($key)) {
                    continue;
                }
                $ar[] = $key;
            }
        }
        return $ar;
    }

    // Get filter from records
    public function getFilterFromRecords($rows)
    {
        return implode(" OR ", array_map(fn($row) => "(" . $this->getRecordFilter($row) . ")", $rows));
    }

    // Get filter from record keys
    public function getFilterFromRecordKeys($setCurrent = true)
    {
        $arKeys = $this->getRecordKeys();
        $keyFilter = "";
        foreach ($arKeys as $key) {
            if ($keyFilter != "") {
                $keyFilter .= " OR ";
            }
            if ($setCurrent) {
                $this->id->CurrentValue = $key;
            } else {
                $this->id->OldValue = $key;
            }
            $keyFilter .= "(" . $this->getRecordFilter() . ")";
        }
        return $keyFilter;
    }

    // Load result set based on filter/sort
    public function loadRs($filter, $sort = "")
    {
        $sql = $this->getSql($filter, $sort); // Set up filter (WHERE Clause) / sort (ORDER BY Clause)
        $conn = $this->getConnection();
        return $conn->executeQuery($sql);
    }

    // Load row values from record
    public function loadListRowValues(&$rs)
    {
        if (is_array($rs)) {
            $row = $rs;
        } elseif ($rs && property_exists($rs, "fields")) { // Recordset
            $row = $rs->fields;
        } else {
            return;
        }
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
        $this->Date->setDbValue($row['Date']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "InputresultList";
        $listClass = PROJECT_NAMESPACE . $listPage;
        $page = new $listClass();
        $page->loadRecordsetFromFilter($filter);
        $view = Container("app.view");
        $template = $listPage . ".php"; // View
        $GLOBALS["Title"] ??= $page->Title; // Title
        try {
            $Response = $view->render($Response, $template, $GLOBALS);
        } finally {
            $page->terminate(); // Terminate page and clean up
        }
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // id

        // verified

        // AccreditedVoters

        // invalidvotes

        // State_id

        // LGA_id

        // Ward_id

        // Unit_id

        // user_id

        // ISsubmited

        // resultscreenshot

        // Date

        // id
        $this->id->ViewValue = $this->id->CurrentValue;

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

        // id
        $this->id->HrefValue = "";
        $this->id->TooltipValue = "";

        // verified
        $this->verified->HrefValue = "";
        $this->verified->TooltipValue = "";

        // AccreditedVoters
        $this->AccreditedVoters->HrefValue = "";
        $this->AccreditedVoters->TooltipValue = "";

        // invalidvotes
        $this->invalidvotes->HrefValue = "";
        $this->invalidvotes->TooltipValue = "";

        // State_id
        $this->State_id->HrefValue = "";
        $this->State_id->TooltipValue = "";

        // LGA_id
        $this->LGA_id->HrefValue = "";
        $this->LGA_id->TooltipValue = "";

        // Ward_id
        $this->Ward_id->HrefValue = "";
        $this->Ward_id->TooltipValue = "";

        // Unit_id
        $this->Unit_id->HrefValue = "";
        $this->Unit_id->TooltipValue = "";

        // user_id
        $this->user_id->HrefValue = "";
        $this->user_id->TooltipValue = "";

        // ISsubmited
        $this->ISsubmited->HrefValue = "";
        $this->ISsubmited->TooltipValue = "";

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
        $this->resultscreenshot->TooltipValue = "";
        if ($this->resultscreenshot->UseColorbox) {
            if (EmptyValue($this->resultscreenshot->TooltipValue)) {
                $this->resultscreenshot->LinkAttrs["title"] = $Language->phrase("ViewImageGallery");
            }
            $this->resultscreenshot->LinkAttrs["data-rel"] = "inputresult_x_resultscreenshot";
            $this->resultscreenshot->LinkAttrs->appendClass("ew-lightbox");
        }

        // Date
        $this->Date->HrefValue = "";
        $this->Date->TooltipValue = "";

        // Call Row Rendered event
        $this->rowRendered();

        // Save data for Custom Template
        $this->Rows[] = $this->customTemplateFieldValues();
    }

    // Render edit row values
    public function renderEditRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // id
        $this->id->setupEditAttributes();
        $this->id->EditValue = $this->id->CurrentValue;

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

        // State_id
        $this->State_id->setupEditAttributes();
        $curVal = strval($this->State_id->CurrentValue);
        if ($curVal != "") {
            $this->State_id->EditValue = $this->State_id->lookupCacheOption($curVal);
            if ($this->State_id->EditValue === null) { // Lookup from database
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
                    $this->State_id->EditValue = $this->State_id->displayValue($arwrk);
                } else {
                    $this->State_id->EditValue = FormatNumber($this->State_id->CurrentValue, $this->State_id->formatPattern());
                }
            }
        } else {
            $this->State_id->EditValue = null;
        }

        // LGA_id
        $this->LGA_id->setupEditAttributes();
        $curVal = strval($this->LGA_id->CurrentValue);
        if ($curVal != "") {
            $this->LGA_id->EditValue = $this->LGA_id->lookupCacheOption($curVal);
            if ($this->LGA_id->EditValue === null) { // Lookup from database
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
                    $this->LGA_id->EditValue = $this->LGA_id->displayValue($arwrk);
                } else {
                    $this->LGA_id->EditValue = FormatNumber($this->LGA_id->CurrentValue, $this->LGA_id->formatPattern());
                }
            }
        } else {
            $this->LGA_id->EditValue = null;
        }

        // Ward_id
        $this->Ward_id->setupEditAttributes();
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

        // Unit_id
        $this->Unit_id->setupEditAttributes();
        $this->Unit_id->EditValue = $this->Unit_id->CurrentValue;
        $this->Unit_id->EditValue = FormatNumber($this->Unit_id->EditValue, $this->Unit_id->formatPattern());

        // user_id
        $this->user_id->setupEditAttributes();

        // ISsubmited
        $this->ISsubmited->setupEditAttributes();
        $this->ISsubmited->CurrentValue = FormatNumber($this->ISsubmited->getHiddenValue(), $this->ISsubmited->formatPattern());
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

        // Date
        $this->Date->setupEditAttributes();
        $this->Date->EditValue = FormatDateTime($this->Date->CurrentValue, $this->Date->formatPattern());

        // Call Row Rendered event
        $this->rowRendered();
    }

    // Aggregate list row values
    public function aggregateListRowValues()
    {
            if (is_numeric($this->AccreditedVoters->CurrentValue)) {
                $this->AccreditedVoters->Total += $this->AccreditedVoters->CurrentValue; // Accumulate total
            }
            if (is_numeric($this->invalidvotes->CurrentValue)) {
                $this->invalidvotes->Total += $this->invalidvotes->CurrentValue; // Accumulate total
            }
    }

    // Aggregate list row (for rendering)
    public function aggregateListRow()
    {
            $this->AccreditedVoters->CurrentValue = $this->AccreditedVoters->Total;
            $this->AccreditedVoters->ViewValue = $this->AccreditedVoters->CurrentValue;
            $this->AccreditedVoters->HrefValue = ""; // Clear href value
            $this->invalidvotes->CurrentValue = $this->invalidvotes->Total;
            $this->invalidvotes->ViewValue = $this->invalidvotes->CurrentValue;
            $this->invalidvotes->ViewValue = FormatNumber($this->invalidvotes->ViewValue, $this->invalidvotes->formatPattern());
            $this->invalidvotes->HrefValue = ""; // Clear href value

        // Call Row Rendered event
        $this->rowRendered();
    }

    // Export data in HTML/CSV/Word/Excel/Email/PDF format
    public function exportDocument($doc, $result, $startRec = 1, $stopRec = 1, $exportPageType = "")
    {
        if (!$result || !$doc) {
            return;
        }
        if (!$doc->ExportCustom) {
            // Write header
            $doc->exportTableHeader();
            if ($doc->Horizontal) { // Horizontal format, write header
                $doc->beginExportRow();
                if ($exportPageType == "view") {
                    $doc->exportCaption($this->AccreditedVoters);
                    $doc->exportCaption($this->invalidvotes);
                    $doc->exportCaption($this->State_id);
                    $doc->exportCaption($this->LGA_id);
                    $doc->exportCaption($this->Ward_id);
                    $doc->exportCaption($this->Unit_id);
                    $doc->exportCaption($this->user_id);
                    $doc->exportCaption($this->resultscreenshot);
                    $doc->exportCaption($this->Date);
                } else {
                    $doc->exportCaption($this->verified);
                    $doc->exportCaption($this->AccreditedVoters);
                    $doc->exportCaption($this->invalidvotes);
                    $doc->exportCaption($this->State_id);
                    $doc->exportCaption($this->LGA_id);
                    $doc->exportCaption($this->Ward_id);
                    $doc->exportCaption($this->Unit_id);
                    $doc->exportCaption($this->user_id);
                    $doc->exportCaption($this->ISsubmited);
                    $doc->exportCaption($this->Date);
                }
                $doc->endExportRow();
            }
        }
        $recCnt = $startRec - 1;
        $stopRec = $stopRec > 0 ? $stopRec : PHP_INT_MAX;
        while (($row = $result->fetch()) && $recCnt < $stopRec) {
            $recCnt++;
            if ($recCnt >= $startRec) {
                $rowCnt = $recCnt - $startRec + 1;

                // Page break
                if ($this->ExportPageBreakCount > 0) {
                    if ($rowCnt > 1 && ($rowCnt - 1) % $this->ExportPageBreakCount == 0) {
                        $doc->exportPageBreak();
                    }
                }
                $this->loadListRowValues($row);

                // Render row
                $this->RowType = RowType::VIEW; // Render view
                $this->resetAttributes();
                $this->renderListRow();
                if (!$doc->ExportCustom) {
                    $doc->beginExportRow($rowCnt); // Allow CSS styles if enabled
                    if ($exportPageType == "view") {
                        $doc->exportField($this->AccreditedVoters);
                        $doc->exportField($this->invalidvotes);
                        $doc->exportField($this->State_id);
                        $doc->exportField($this->LGA_id);
                        $doc->exportField($this->Ward_id);
                        $doc->exportField($this->Unit_id);
                        $doc->exportField($this->user_id);
                        $doc->exportField($this->resultscreenshot);
                        $doc->exportField($this->Date);
                    } else {
                        $doc->exportField($this->verified);
                        $doc->exportField($this->AccreditedVoters);
                        $doc->exportField($this->invalidvotes);
                        $doc->exportField($this->State_id);
                        $doc->exportField($this->LGA_id);
                        $doc->exportField($this->Ward_id);
                        $doc->exportField($this->Unit_id);
                        $doc->exportField($this->user_id);
                        $doc->exportField($this->ISsubmited);
                        $doc->exportField($this->Date);
                    }
                    $doc->endExportRow($rowCnt);
                }
            }

            // Call Row Export server event
            if ($doc->ExportCustom) {
                $this->rowExport($doc, $row);
            }
        }
        if (!$doc->ExportCustom) {
            $doc->exportTableFooter();
        }
    }

    // Add User ID filter
    public function addUserIDFilter($filter = "", $id = "")
    {
        global $Security;
        $filterWrk = "";
        if ($id == "") {
            $id = CurrentPageID() == "list" ? $this->CurrentAction : CurrentPageID();
        }
        if (!$this->userIDAllow($id) && !$Security->isAdmin()) {
            $filterWrk = $Security->userIdList();
            if ($filterWrk != "") {
                $filterWrk = '`Ward_id` IN (' . $filterWrk . ')';
            }
        }

        // Call User ID Filtering event
        $this->userIdFiltering($filterWrk);
        AddFilter($filter, $filterWrk);
        return $filter;
    }

    // User ID subquery
    public function getUserIDSubquery(&$fld, &$masterfld)
    {
        $wrk = "";
        $sql = "SELECT " . $masterfld->Expression . " FROM inputresult";
        $filter = $this->addUserIDFilter("");
        if ($filter != "") {
            $sql .= " WHERE " . $filter;
        }

        // List all values
        $conn = Conn($this->Dbid);
        $config = $conn->getConfiguration();
        $config->setResultCache($this->Cache);
        if ($rows = $conn->executeCacheQuery($sql, [], [], $this->CacheProfile)->fetchAllNumeric()) {
            $wrk = implode(",", array_map(fn($row) => QuotedValue($row[0], $masterfld->DataType, $this->Dbid), $rows));
        }
        if ($wrk != "") {
            $wrk = $fld->Expression . " IN (" . $wrk . ")";
        } else { // No User ID value found
            $wrk = "0=1";
        }
        return $wrk;
    }

    // Get file data
    public function getFileData($fldparm, $key, $resize, $width = 0, $height = 0, $plugins = [])
    {
        global $DownloadFileName;
        $width = ($width > 0) ? $width : Config("THUMBNAIL_DEFAULT_WIDTH");
        $height = ($height > 0) ? $height : Config("THUMBNAIL_DEFAULT_HEIGHT");

        // Set up field name / file name field / file type field
        $fldName = "";
        $fileNameFld = "";
        $fileTypeFld = "";
        if ($fldparm == 'resultscreenshot') {
            $fldName = "resultscreenshot";
            $fileNameFld = "resultscreenshot";
        } else {
            return false; // Incorrect field
        }

        // Set up key values
        $ar = explode(Config("COMPOSITE_KEY_SEPARATOR"), $key);
        if (count($ar) == 1) {
            $this->id->CurrentValue = $ar[0];
        } else {
            return false; // Incorrect key
        }

        // Set up filter (WHERE Clause)
        $filter = $this->getRecordFilter();
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $dbtype = GetConnectionType($this->Dbid);
        if ($row = $conn->fetchAssociative($sql)) {
            $val = $row[$fldName];
            if (!EmptyValue($val)) {
                $fld = $this->Fields[$fldName];

                // Binary data
                if ($fld->DataType == DataType::BLOB) {
                    if ($dbtype != "MYSQL") {
                        if (is_resource($val) && get_resource_type($val) == "stream") { // Byte array
                            $val = stream_get_contents($val);
                        }
                    }
                    if ($resize) {
                        ResizeBinary($val, $width, $height, $plugins);
                    }

                    // Write file type
                    if ($fileTypeFld != "" && !EmptyValue($row[$fileTypeFld])) {
                        AddHeader("Content-type", $row[$fileTypeFld]);
                    } else {
                        AddHeader("Content-type", ContentType($val));
                    }

                    // Write file name
                    $downloadPdf = !Config("EMBED_PDF") && Config("DOWNLOAD_PDF_FILE");
                    if ($fileNameFld != "" && !EmptyValue($row[$fileNameFld])) {
                        $fileName = $row[$fileNameFld];
                        $pathinfo = pathinfo($fileName);
                        $ext = strtolower($pathinfo["extension"] ?? "");
                        $isPdf = SameText($ext, "pdf");
                        if ($downloadPdf || !$isPdf) { // Skip header if not download PDF
                            AddHeader("Content-Disposition", "attachment; filename=\"" . $fileName . "\"");
                        }
                    } else {
                        $ext = ContentExtension($val);
                        $isPdf = SameText($ext, ".pdf");
                        if ($isPdf && $downloadPdf) { // Add header if download PDF
                            AddHeader("Content-Disposition", "attachment" . ($DownloadFileName ? "; filename=\"" . $DownloadFileName . "\"" : ""));
                        }
                    }

                    // Write file data
                    if (
                        StartsString("PK", $val) &&
                        ContainsString($val, "[Content_Types].xml") &&
                        ContainsString($val, "_rels") &&
                        ContainsString($val, "docProps")
                    ) { // Fix Office 2007 documents
                        if (!EndsString("\0\0\0", $val)) { // Not ends with 3 or 4 \0
                            $val .= "\0\0\0\0";
                        }
                    }

                    // Clear any debug message
                    if (ob_get_length()) {
                        ob_end_clean();
                    }

                    // Write binary data
                    Write($val);

                // Upload to folder
                } else {
                    if ($fld->UploadMultiple) {
                        $files = explode(Config("MULTIPLE_UPLOAD_SEPARATOR"), $val);
                    } else {
                        $files = [$val];
                    }
                    $data = [];
                    $ar = [];
                    if ($fld->hasMethod("getUploadPath")) { // Check field level upload path
                        $fld->UploadPath = $fld->getUploadPath();
                    }
                    foreach ($files as $file) {
                        if (!EmptyValue($file)) {
                            if (Config("ENCRYPT_FILE_PATH")) {
                                $ar[$file] = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $this->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $file)));
                            } else {
                                $ar[$file] = FullUrl($fld->hrefPath() . $file);
                            }
                        }
                    }
                    $data[$fld->Param] = $ar;
                    WriteJson($data);
                }
            }
            return true;
        }
        return false;
    }

    // Table level events

    // Table Load event
    public function tableLoad()
    {
        // Enter your code here
    }

    // Recordset Selecting event
    public function recordsetSelecting(&$filter)
    {
        // Enter your code here
    }

    // Recordset Selected event
    public function recordsetSelected($rs)
    {
        //Log("Recordset Selected");
    }

    // Recordset Search Validated event
    public function recordsetSearchValidated()
    {
        // Example:
        //$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value
    }

    // Recordset Searching event
    public function recordsetSearching(&$filter)
    {
        // Enter your code here
    }

    // Row_Selecting event
    public function rowSelecting(&$filter)
    {
        // Enter your code here
    }

    // Row Selected event
    public function rowSelected(&$rs)
    {
        //Log("Row Selected");
    }

    // Row Inserting event
    public function rowInserting($rsold, &$rsnew)
    {
    //include_once './models/otherincludes/preventdoubleinsert.php';

       //prevent sum of all parties results from being higher than total accredited
       include_once './models/otherincludes/acrreditedvote.php';

    // Populate all resultstbl we use this tbl for loop on VIP Dashboard
    include_once './models/otherincludes/populateallresulttbl.php';

    // 
    $USERLEVEL=CurrentUserLevel();
        if ($USERLEVEL ==0){
    $rsnew["State_id"]= CurrentUserInfo("State_id");
    $rsnew["LGA_id"]=CurrentUserInfo("LGA_id");
    $rsnew["Ward_id"]=CurrentUserInfo("Ward_id");
    $rsnew["Unit_id"]=CurrentUserInfo("Unit_id");
    $rsnew["verified"]=0;
        }
           return true;
    }

    // Row Inserted event
    public function rowInserted($rsold, $rsnew)
    {
      $unit =$rsnew["Unit_id"];

        // SET UNIT TO INPUTED TO PREVENT DOUBLE INSERTION
       $settosubmitted = ExecuteStatement("UPDATE  inputresult SET
       	ISsubmited ='1' WHERE Unit_id='$unit'");

        // set sum result of parties

    //include_once './models/otherincludes/sumpartyverifiedscores.php';

       // if isadmin or user with verify reult permission use update totareusl status and input veriied status

       // done go to result sent
     //  $pref='http://localhost/poll2023';
    echo "<script type='text/javascript'> document.location = 'resultsent'; </script>";
    exit;
    }

    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        return true;
    }

    // Row Updated event
    public function rowUpdated($rsold, $rsnew)
    {
        //Log("Row Updated");
    }

    // Row Update Conflict event
    public function rowUpdateConflict($rsold, &$rsnew)
    {
        // Enter your code here
        // To ignore conflict, set return value to false
        return true;
    }

    // Grid Inserting event
    public function gridInserting()
    {
        // Enter your code here
        // To reject grid insert, set return value to false
        return true;
    }

    // Grid Inserted event
    public function gridInserted($rsnew)
    {
        //Log("Grid Inserted");
    }

    // Grid Updating event
    public function gridUpdating($rsold)
    {
        // Enter your code here
        // To reject grid update, set return value to false
        return true;
    }

    // Grid Updated event
    public function gridUpdated($rsold, $rsnew)
    {
        //Log("Grid Updated");
    }

    // Row Deleting event
    public function rowDeleting(&$rs)
    {
        // Enter your code here
        // To cancel, set return value to False
        return true;
    }

    // Row Deleted event
    public function rowDeleted($rs)
    {
        //Log("Row Deleted");
    }

    // Email Sending event
    public function emailSending($email, $args)
    {
        //var_dump($email, $args); exit();
        return true;
    }

    // Lookup Selecting event
    public function lookupSelecting($fld, &$filter)
    {
    // get userlevel
     $userlevel=CurrentUserlevel();

     //get usertbl fields
     $vurstate = CurrentUserInfo("State_id");
     $vurlga = CurrentUserInfo("LGA_id");
     $vurward = CurrentUserInfo("Ward_id");
     $vurunit = CurrentUserInfo("Unit_id");

             // for field agents
     /*
             if($userlevel==0){
                  ($fld->Name == "State_id")
                 {$fld->Lookup->UserFilter = "stateid  = '$vurstate'";}
                 if ($fld->Name == "LGA_id")
                 {$fld->Lookup->UserFilter = "id  = '$vurlga'";}
                 if ($fld->Name == "Ward_id")
                 {$fld->Lookup->UserFilter = "id  = '$vurward'";}
                 if ($fld->Name == "Unit_id")
                 {$fld->Lookup->UserFilter = "id  = '$vurunit'";}
             }

              // for in house agents 
              if($userlevel==1 ){
                 if ($fld->Name == "State_id")
                 {$fld->Lookup->UserFilter = "stateid  = '$vurstate'";}

                 /* if ($fld->Name == "LGA_id")
                  {  $fld->Lookup->UserFilter = "id  = '$vurlga'";}
                if ($fld->Name == "Ward_id")
                 {$fld->Lookup->UserFilter = "id  = '1'";}
                 if ($fld->Name == "Unit_id")
                 {$fld->Lookup->UserFilter = "id  = '2'";} 
             }
    */
    }

    // Row Rendering event
    public function rowRendering()
    {
        // Enter your code here
    }

    // Row Rendered event
    public function rowRendered()
    {
      /*  // To view properties of field class, use:
        //var_dump($this-><FieldName>);
    $USERLEVEL=CurrentUserLevel();
        if ($USERLEVEL > -1){
    $this->verified->Visible = false;
        }

         // agent dont need to pick state---unit
        if ($USERLEVEL == 0){
    $this->State_id->Visible = false;
    $this->LGA_id->Visible = false;
    $this->Ward_id->Visible = false;
    $this->Unit_id->Visible = false;
    }*/
        $USERLEVEL=CurrentUserLevel();
            if ($USERLEVEL > -1){
        $this->verified->Visible = false;
            }
        /*   if (CurrentPageID() == "add")
        {
            if ($USERLEVEL == 0){
            $this->State_id->Visible = false;
            $this->LGA_id->Visible = false;
            $this->Ward_id->Visible = false;
            $this->Unit_id->Visible = false;
            }
             }*/
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
