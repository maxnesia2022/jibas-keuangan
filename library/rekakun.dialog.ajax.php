<?php
 ?>
<?php
require_once('../include/sessionchecker.php');
require_once('../include/rupiah.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../include/sessioninfo.php');
require_once('../include/errorhandler.php');
require_once('request.func.php');
require_once('logger.php');
require_once('msg.php');
require_once('rekakun.dialog.func.php');
require_once('rekakun.func.php');

$op = $_REQUEST["op"];
if ($op == "344234234324324")
{
    echo SimpanKodeRek();
}
else if ($op == "874897498237432")
{
    DaftarRekAkun($_REQUEST["kategori"]);
}
else if ($op == "783468764837242")
{
    echo CheckKodeRekUsage();
}
else if ($op == "4678732648732648732")
{
    echo HapusKodeRek();
}
else if ($op == "9845798573948573")
{
    echo KodeRekInfo();
}

?>