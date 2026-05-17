<?php
 ?>
<?php
//require_once('../include/config.php');
//require_once("../include/db.onfunc.php");
//require_once("../util/peek.php");
require_once("updatedb.func.php");

if (!isset($_SESSION["updatedb"]))
{
    echo "<br><br>";
    echo "<center>checking for update ..</center>";

    $db = new Db();
    $db->TryOpenExit();

    require_once("updatedb.001.php");
    require_once("updatedb.002.php");
    require_once("updatedb.003.php");
    require_once("updatedb.004.php");
}

$_SESSION["updatedb"] = 1;
?>
