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
require_once('userpos.func.php');

$op = $_REQUEST["op"];
if ($op == "895723984732984732")
{
    echo SetUserAktif();
}
else if ($op == "847293847324")
{
    echo HapusUser();
}
?>