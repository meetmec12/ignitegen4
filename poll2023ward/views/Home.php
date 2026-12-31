<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$Home = &$Page;
?>
<?php
$Page->showMessage();
?>


<?php include_once './models/otherincludes/forceprofile.php'; ?>
<style>.center {
    margin: auto;
    width: 60%;
    background:#3c8dbc;
    padding: 10px;
    }
    @media (max-width: 767px) {
    .center{
        width: 100%;
        margin-left:-2px;;
    }
    }

    .title{

       color:#3c8dbc;
       text-align: center; 
       font-size: bold;
       
    }
 .gotoform{

    float: right;
    
 }
    
    </style>
    <div class="container-xxl  center">


<div class="card text-center">
  <div class="card-header">
   <h1> POLL PARROT  <?php //echo $staffusername;?> </h1>
  </div>

  
  <?php
    $userlv= CurrentUserlevel();
    

    //field agent

    if($userlv ==0 )
    
    {
 include_once 'hmfleldagent.php';


    }

    elseif($userlv ==2 ||  $userlv==1){

//inhouse
        include_once 'hmnonfleldagent.php';   
    }

    else{

//admin
include_once 'hmadmin.php';  

    }
    ?>
  <div class="card-footer text-muted">
   <?php
 date_default_timezone_set('Africa/Lagos');
    echo date("l jS \of F Y h:i:s A");




   ?>
<?= GetDebugMessage() ?>
