<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../library/rupiah.php');
require_once('../library/msg.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../include/errorhandler.php');
require_once('konfigurasi.pegawai.dialog.func.php');

$op = $_REQUEST['op'];
if ($op == "654736547624")
{
    $db = new Db();
    try
    {
        $db->Open();

        $dept = $_REQUEST["dept"];
        $isReadOnly = false;
        $idTabungan = 0;

        ShowSelectTabunganPegawai($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k129q");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "435353456346346")
{
    SimpanKonfigurasiPegawai();
}
?>