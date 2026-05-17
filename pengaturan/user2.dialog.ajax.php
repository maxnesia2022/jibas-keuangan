<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../library/msg.php');
require_once('../library/logger.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('user2.dialog.func.php');

$op = $_REQUEST["op"];
if ($op == "checklogin")
{
    echo CheckUserHasLogin();
}
else if ($op == "departemen")
{
    $db = new Db();
    try
    {
        $db->Open();

        $status_user = RequestData("status_user", "");
        $orig_departemen = RequestData("orig_departemen", "");

        ShowSelectDepartemenDaftarPengguna($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "simpan")
{
    $iduser = RequestData("iduser", 0);
    if ($iduser == 0)
        echo SimpanBaru();
    else
        echo SimpanEdit();
}