<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../library/logger.php');
require_once('../library/msg.php');
require_once('../library/jurnal2.func.php');
require_once('../library/smsmanager2.func.php');
require_once('../include/db.onfunc.php');
require_once('pembayaran.csskr.func.php');

$op = $_REQUEST["op"];
if ($op == "riwayatskr")
{
    $db = new Db();
    try
    {
        $db->Open();

        $nis = RequestData("nis", "");
        $idCalonSiswa = RequestData("idcalonsiswa", 0);
        $idPenerimaan = RequestData("idpenerimaan", "");
        $idTahunBuku = RequestData("idtahunbuku", "");

        ShowRiwayatPembayaranCsSkr($db, $idCalonSiswa, $idPenerimaan, $idTahunBuku);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kmju4");
    }
    finally
    {
        $db->Close();
    }
}
?>