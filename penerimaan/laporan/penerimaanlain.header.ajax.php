<?php
 ?>
<?php
require_once('../../include/sessioninfo.php');
require_once('../../include/sessionchecker.onfunc.php');
require_once('../../library/common.func.php');
require_once('../../include/config.php');
require_once('../../include/db.onfunc.php');
require_once('../../library/departemen.php');
require_once('../../library/msg.php');
require_once('../../util/peek.php');
require_once('../../include/errorhandler.php');
require_once('penerimaanlain.header.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchpenerimaan")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectPenerimaanLain($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kugq3");
    }
    finally
    {
        $db->Close();
    }
}

?>