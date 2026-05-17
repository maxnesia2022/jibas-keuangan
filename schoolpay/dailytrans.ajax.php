<?php
 ?>
<?php
require_once('../include/sessionchecker.php');
require_once('../include/sessioninfo.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../library/msg.php');
require_once('../util/peek.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../include/errorhandler.php');
require_once('dailytrans.func.php');

$op = $_REQUEST["op"];
if ($op == "getvendor")
{
    $db = new Db();
    try
    {
        $db->Open();

        $userId = $_REQUEST["petugas"];
        ShowSelectVendor($db, $userId);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k1pjm");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "8374687234678324")
{
    ShowDailyReport(true);
}
else if ($op == "3459843759834759")
{
    ShowRekapDailyReport(true);
}
?>