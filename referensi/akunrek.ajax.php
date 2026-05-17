<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/common.func.php');
require_once('../library/msg.php');
require_once('akunrek.func.php');

$op = $_REQUEST["op"];
if ($op == "info")
{
    echo KodeRekInfo();
}
else if ($op == "hapus")
{
    echo HapusRekAkun();
}
?>
