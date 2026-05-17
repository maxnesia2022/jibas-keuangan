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
require_once('../include/errorhandler.php');
require_once('autotrans2.setting.func.php');

$op = $_REQUEST["op"];
if ($op == "setaktif")
{
    $idAutoTrans = $_REQUEST["idautotrans"];
    $newAktif = $_REQUEST["newaktif"];
    SetAktif($idAutoTrans, $newAktif);
}
else if ($op == "getdaftar")
{
    $dept = $_REQUEST["dept"];

    $db = new Db();
    try
    {
        $db->Open();
        ShowDaftar($db, $dept);
    }
    catch (Exception $ex)
    {
        $db->LogLastErrorIfExist();
        echo Msg::InfoError($ex->getMessage(), "kh44x");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "hapus")
{
    $idAutoTrans = $_REQUEST["idautotrans"];
    HapusAutoTrans($idAutoTrans);
}
?>