<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../library/msg.php');
require_once('../library/rupiah.php');
require_once('../library/jurnal2.func.php');
require_once('../library/smsmanager2.func.php');
require_once('../util/peek.php');
require_once('../library/userinfo.php');
require_once('../include/errorhandler.php');
require_once('transaksi.tabungan.func.php');

$op = $_REQUEST["op"];
if ($op == "riwayat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $nip = $_REQUEST["nip"];
        $idtahunbuku = $_REQUEST["idtahunbuku"];
        $idtabungan = $_REQUEST["idtabungan"];
        $page = $_REQUEST["page"];

        ShowTransaksiTabunganPegawai($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kz817");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "info")
{
    $db = new Db();
    try
    {
        $db->Open();

        $nip = $_REQUEST["nip"];
        $idtabungan = $_REQUEST["idtabungan"];

        ShowInfoTabunganPegawai($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "krzsr");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "setoran")
{
    echo SimpanSetoranPegawai();
}
else if ($op == "tarikan")
{
    echo SimpanTarikanPegawai();
}
else if ($op == "pagecontrol")
{
    $nData = RequestData("ndata", 0);
    $totalPage = RequestData("totalpage", 0);
    $page = 1;

    ShowPageControl();
}
else if ($op == "lokasiambil")
{
    ShowSelectLokasiPengambilanTabungan();
}
?>
