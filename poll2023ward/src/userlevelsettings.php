<?php
/**
 * PHPMaker 2024 User Level Settings
 */
namespace PHPMaker2024\pollparrotapp2023ward;

/**
 * User levels
 *
 * @var array<int, string>
 * [0] int User level ID
 * [1] string User level name
 */
$USER_LEVELS = [["-2","Anonymous"],
    ["0","Default"],
    ["1","Inhouse Agents"]];

/**
 * User level permissions
 *
 * @var array<string, int, int>
 * [0] string Project ID + Table name
 * [1] int User level ID
 * [2] int Permissions
 */
$USER_LEVEL_PRIVS = [["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}parties","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}parties","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}parties","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}candidates","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}candidates","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}candidates","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sos","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sos","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sos","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}totalresult","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}totalresult","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}totalresult","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}agents","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}agents","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}agents","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}local_governments","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}local_governments","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}local_governments","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}statestbl","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}statestbl","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}statestbl","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}units","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}units","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}units","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}ward","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}ward","0","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}ward","1","320"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inhousehome","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inhousehome","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inhousehome","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inputresult","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inputresult","0","365"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inputresult","1","301"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultsent.php","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultsent.php","0","367"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultsent.php","1","367"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}reportissues","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}reportissues","0","301"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}reportissues","1","301"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sossent.php","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sossent.php","0","367"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sossent.php","1","367"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}allresults","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}allresults","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}allresults","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}portalfootertext","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}portalfootertext","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}portalfootertext","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}subscriptions","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}subscriptions","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}subscriptions","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}Home.php","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}Home.php","0","495"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}Home.php","1","271"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}profile","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}profile","0","268"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}profile","1","268"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stateadmin","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stateadmin","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stateadmin","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stopfagentedit","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stopfagentedit","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}stopfagentedit","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}homemsg","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}homemsg","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}homemsg","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}not.php","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}not.php","0","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}not.php","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sms","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sms","0","365"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}sms","1","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultupdate.php","-2","0"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultupdate.php","0","495"],
    ["{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}resultupdate.php","1","0"]];

/**
 * Tables
 *
 * @var array<string, string, string, bool, string>
 * [0] string Table name
 * [1] string Table variable name
 * [2] string Table caption
 * [3] bool Allowed for update (for userpriv.php)
 * [4] string Project ID
 * [5] string URL (for OthersController::index)
 */
$USER_LEVEL_TABLES = [["parties","parties","parties",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","partieslist"],
    ["candidates","candidates","candidates",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","candidateslist"],
    ["sos","sos","sos",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["totalresult","totalresult","totalresult",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","totalresultlist"],
    ["agents","agents","agents",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","agentslist"],
    ["local_governments","local_governments","local governments",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","localgovernmentslist"],
    ["statestbl","statestbl","statestbl",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","statestbllist"],
    ["units","units","unit",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["ward","ward","ward",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","wardlist"],
    ["inhousehome","inhousehome","inhousehome",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["inputresult","inputresult","inputresult",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","inputresultlist"],
    ["resultsent.php","resultsent","sent",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","resultsent"],
    ["reportissues","reportissues","reportissues",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","reportissueslist"],
    ["sossent.php","sossent","sos",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","sossent"],
    ["allresults","allresults","allresults",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["portalfootertext","portalfootertext","portalfootertext",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["subscriptions","subscriptions","subscriptions",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["Home.php","Home","home",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","home"],
    ["profile","profile2","Profile",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","profile2list"],
    ["stateadmin","stateadmin","stateadmin",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["stopfagentedit","stopfagentedit","stopfagentedit",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["homemsg","homemsg","homemsg",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["not.php","not","not",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["sms","sms2","sms",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}",""],
    ["resultupdate.php","resultupdate","resultupdate",true,"{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}","resultupdate"]];
