<?php
 ?>
<?php
require_once('../include/sessionchecker.php');
require_once('../include/sessioninfo.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../library/stringbuilder.php');
require_once('../include/errorhandler.php');
require_once('maxtrans.siswa.func.php');

$op = $_REQUEST["op"];
if ($op == "gettingkat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = $_REQUEST["departemen"];
        ShowCbTingkat($db, $departemen);
    }
    catch (Exception $ex)
    {
        Msg::InfoError($ex->getMessage(), "kvhua");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "getkelas")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = $_REQUEST["departemen"];
        $idTingkat = $_REQUEST["idtingkat"];
        ShowCbKelas($db, $departemen, $idTingkat);
    }
    catch (Exception $ex)
    {
        Msg::InfoError($ex->getMessage(), "k2kqr");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "showdaftar")
{
    $db = new Db();
    try
    {
        $db->Open();

        ShowDaftarBatasan($db, true);
    }
    catch (Exception $ex)
    {
        Msg::InfoError($ex->getMessage(), "ksz14");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "savemaxvalue")
{
    $sel = $_REQUEST["sel"];
    $val = $_REQUEST["val"];
    $nis = $_REQUEST["nis"];

    echo SaveMaxValue($sel, $val, $nis);
}
?>