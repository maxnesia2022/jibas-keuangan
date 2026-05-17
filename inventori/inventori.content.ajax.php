<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/msg.php');
require_once('../library/rupiah.php');
require_once('../util/peek.php');
require_once('../include/errorhandler.php');
require_once('inventori.content.func.php');

$op = $_REQUEST["op"];
if ($op == "hapus")
{
    echo HapusBarang();
}
else if ($op == "setaktif")
{
    echo SetAktif();
}
?>