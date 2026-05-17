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
require_once('audit.laporan.tabunganp.func.php');

$op = $_REQUEST["op"];
if ($op == "daftar")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        $idTahunBuku = RequestData("idtahunbuku", 0);
        $namaTahunBuku = RequestData("namatahunbuku", "");
        $tanggal1 = RequestData("tanggal1", date('Y-m-d'));
        $tanggal2 = RequestData("tanggal2", date('Y-m-d'));
        $lap = RequestData("lap", "");
        $page = RequestData("page", 1);

        ShowLaporanAuditTabunganPegawai($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kw46k");
    }
    finally
    {
        $db->Close();
    }
}