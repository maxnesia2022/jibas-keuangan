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
require_once('../util/peek.php');
require_once('rekap.trans.func.php');

$op = $_REQUEST["op"];
if ($op == "83482748234")
{
    ShowRekapTransReport(true);
}
?>
