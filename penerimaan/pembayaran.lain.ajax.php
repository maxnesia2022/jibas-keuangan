<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.onfunc.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../library/logger.php');
require_once('../library/msg.php');
require_once('../library/jurnal2.func.php');
require_once('../library/smsmanager2.func.php');
require_once('../include/db.onfunc.php');
require_once('pembayaran.lain.func.php');

$op = $_REQUEST["op"];
if ($op == "riwayatlain")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idPenerimaan = RequestData("idpenerimaan", "");
        $idTahunBuku = RequestData("idtahunbuku", "");

        ShowRiwayatPembayaranLain($db, $idPenerimaan, $idTahunBuku);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k72ms");
    }
    finally
    {
        $db->Close();
    }
}
?>