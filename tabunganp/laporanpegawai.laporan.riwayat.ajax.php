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
require_once('transaksi.tabungan.func.php');

$op = $_REQUEST["op"];
if ($op == "riwayat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $nip = RequestData("nip", "");
        $departemen = RequestData("departemen", "");
        $idtabungan = RequestData("idtabungan", "");
        $idtahunbuku = RequestData("idtahunbuku", "");
        $page = RequestData("page", 1);

        ShowTransaksiTabunganPegawai($db, false);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k2uby");
    }
    finally
    {
        $db->Close();
    }
}
?>