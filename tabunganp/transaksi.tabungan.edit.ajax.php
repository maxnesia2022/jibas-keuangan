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
require_once('../library/logger.php');
require_once('../util/peek.php');
require_once('transaksi.tabungan.edit.func.php');

$op = $_REQUEST["op"];
if ($op == "simpan")
{
    echo SimpanEditTabungan();
}
else if ($op == "lokasiambil")
{
    $db = new Db();
    try
    {
        $db->Open();

        $nip = $_REQUEST["nip"];
        $idtabungan = $_REQUEST["idtabungan"];
        $deflokasidana = $_REQUEST["deflokasidana"];

        ShowSelectLokasiPengambilanTabunganPegawai($db, $nip, $idtabungan, $deflokasidana);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k7818");
    }
    finally
    {
        $db->Close();
    }   
}
?>