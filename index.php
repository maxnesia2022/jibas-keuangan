<?php
 ?>
<?php
require_once("include/sessioninfo.php");
if (isset($_SESSION['namakeuangan']))
    include("main.php");
else
    include("login.php");
?>