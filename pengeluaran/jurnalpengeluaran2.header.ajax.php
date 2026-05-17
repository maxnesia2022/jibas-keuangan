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
require_once('../util/peek.php');
require_once('../include/errorhandler.php');
require_once('laporan.header.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchtahunbuku")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectTahunBukuPengeluaran($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "khfv8");
    }
    finally
    {
        $db->Close();
    }
}
?>
