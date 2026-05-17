<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.onfunc.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../library/msg.php');
require_once('../library/rupiah.php');
require_once('../include/errorhandler.php');
require_once('autotrans2.payment.func.php');

$op = $_REQUEST["op"];
if ($op == "getselect")
{
    $departemen = $_REQUEST["departemen"];
    $kelompok = $_REQUEST["kelompok"];

    GetSelectPayment($departemen, $kelompok);
}
else if ($op == "getlist")
{
    $idTahunBuku = $_REQUEST["idtahunbuku"];
    $idAutoTrans = $_REQUEST["idautotrans"];
    $kelompok = $_REQUEST["kelompok"];
    $noid = $_REQUEST["noid"];

    GetPaymentList($idAutoTrans, $kelompok, $noid, $idTahunBuku);
}
?>