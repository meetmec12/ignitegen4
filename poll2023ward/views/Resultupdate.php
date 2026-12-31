<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$Resultupdate = &$Page;
?>
<?php
$Page->showMessage();
?>

<div><audio src="audio/sentreult.wav" id="my_audio" autoplay="autoplay"></audio>
  <script type="text/javascript">
    window.onload=function(){
      document.getElementById("my_audio").play();
    }
  </script></div>
 <body>
    <form class="form-signin">
      <div class="text-center mb-4">
        <img class="mb-4" src="img/check.webp" alt="" width="100" height="100">
        <h1 class="h3 mb-3 font-weight-normal">Result Updated ! </h1>
        <p>Thank you we have received your Update.</p>
      </div>

 
    </form>
  </body>

<?= GetDebugMessage() ?>
