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
require_once('../../library/logger.php');
require_once('../../library/rupiah.php');
require_once('../../library/smsmanager2.func.php');
require_once('../../util/peek.php');
require_once('../../include/errorhandler.php');
require_once('bayarsiswa.kelas.jtt.func.php');
require_once('bayarsiswa.tunggak.laporan.jtt.func.php');

$op = $_REQUEST["op"];
if ($op == "sendnotif")
{
    echo SendNotif();
}
?>