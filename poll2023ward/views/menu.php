<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Navbar menu
$topMenu = new Menu("navbar", true, true);
$topMenu->addMenuItem(48, "mi_Home", $Language->menuPhrase("48", "MenuText"), "home", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}Home.php'), false, false, "fa-home", "", true, false);
$topMenu->addMenuItem(7, "mi_inputresult", $Language->menuPhrase("7", "MenuText"), "inputresultlist", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inputresult'), false, false, "fa-edit", "", true, false);
$topMenu->addMenuItem(6, "mi_totalresult", $Language->menuPhrase("6", "MenuText"), "totalresultlist", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}totalresult'), false, false, "fa-check", "", true, false);
$topMenu->addMenuItem(26, "mci_Report_Incidence", $Language->menuPhrase("26", "MenuText"), "reportissuesadd", -1, "", IsLoggedIn(), false, true, "fa-info", "", true, false);
$topMenu->addMenuItem(3, "mci_Settings", $Language->menuPhrase("3", "MenuText"), "", -1, "", true, false, true, "fa-cog", "", true, false);
$topMenu->addMenuItem(5, "mi_agents", $Language->menuPhrase("5", "MenuText"), "agentslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}agents'), false, false, "fa-user", "", true, false);
$topMenu->addMenuItem(12, "mi_candidates", $Language->menuPhrase("12", "MenuText"), "candidateslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}candidates'), false, false, "fa-check", "", true, false);
$topMenu->addMenuItem(1, "mi_parties", $Language->menuPhrase("1", "MenuText"), "partieslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}parties'), false, false, "fa-check", "", true, false);
$topMenu->addMenuItem(8, "mi_statestbl", $Language->menuPhrase("8", "MenuText"), "statestbllist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}statestbl'), false, false, "fa-check", "", true, false);
$topMenu->addMenuItem(9, "mi_local_governments", $Language->menuPhrase("9", "MenuText"), "localgovernmentslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}local_governments'), false, false, "fa-check", "", true, false);
$topMenu->addMenuItem(11, "mi_ward", $Language->menuPhrase("11", "MenuText"), "wardlist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}ward'), false, false, "fa-check", "", true, false);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", true, false);
$sideMenu->addMenuItem(48, "mi_Home", $Language->menuPhrase("48", "MenuText"), "home", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}Home.php'), false, false, "fa-home", "", false, true);
$sideMenu->addMenuItem(7, "mi_inputresult", $Language->menuPhrase("7", "MenuText"), "inputresultlist", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}inputresult'), false, false, "fa-edit", "", false, true);
$sideMenu->addMenuItem(6, "mi_totalresult", $Language->menuPhrase("6", "MenuText"), "totalresultlist", -1, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}totalresult'), false, false, "fa-check", "", false, true);
$sideMenu->addMenuItem(26, "mci_Report_Incidence", $Language->menuPhrase("26", "MenuText"), "reportissuesadd", -1, "", IsLoggedIn(), false, true, "fa-info", "", false, true);
$sideMenu->addMenuItem(3, "mci_Settings", $Language->menuPhrase("3", "MenuText"), "", -1, "", true, false, true, "fa-cog", "", false, true);
$sideMenu->addMenuItem(5, "mi_agents", $Language->menuPhrase("5", "MenuText"), "agentslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}agents'), false, false, "fa-user", "", false, true);
$sideMenu->addMenuItem(12, "mi_candidates", $Language->menuPhrase("12", "MenuText"), "candidateslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}candidates'), false, false, "fa-check", "", false, true);
$sideMenu->addMenuItem(1, "mi_parties", $Language->menuPhrase("1", "MenuText"), "partieslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}parties'), false, false, "fa-check", "", false, true);
$sideMenu->addMenuItem(8, "mi_statestbl", $Language->menuPhrase("8", "MenuText"), "statestbllist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}statestbl'), false, false, "fa-check", "", false, true);
$sideMenu->addMenuItem(9, "mi_local_governments", $Language->menuPhrase("9", "MenuText"), "localgovernmentslist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}local_governments'), false, false, "fa-check", "", false, true);
$sideMenu->addMenuItem(11, "mi_ward", $Language->menuPhrase("11", "MenuText"), "wardlist", 3, "", AllowListMenu('{EF182FD0-7AF3-4B1E-B02D-F588D41B4E7A}ward'), false, false, "fa-check", "", false, true);
echo $sideMenu->toScript();
