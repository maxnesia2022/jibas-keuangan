<?php
 ?>
<?php
require_once('../include/sessionchecker.php');
require_once('../include/sessioninfo.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../library/msg.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../include/errorhandler.php');
require_once('../library/date.func.php');
require_once('client.trans.func.php');

$op = $_REQUEST["op"];
if ($op == "2987429834783294")
{
    ShowClientTransReport(true);
}
else if ($op == "9860945869056")
{
    ShowRekapClientTransReport(true);
}
?>
