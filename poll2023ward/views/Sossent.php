<?php

namespace PHPMaker2024\pollparrotapp2023ward;

// Page object
$Sossent = &$Page;
?>
<?php
$Page->showMessage();
?>

<div><audio src="audio/sent.wav" id="my_audio" autoplay="autoplay"></audio>
  <script type="text/javascript">
    window.onload=function(){
      document.getElementById("my_audio").play();
    }
  </script></div>


 <body>
    <form class="form-signin">
      <div class="text-center mb-4">
        <img class="mb-4" src="img/check.webp" alt="" width="100" height="100">
        <h1 class="h3 mb-3 font-weight-normal" style="color:green">SOS sent successfully</h1>
        <p> Your message was logged . It wil be attendded to as soon as possible. Thank you</p>
      </div>

 
    </form>
  </body>

<?= GetDebugMessage() ?>
