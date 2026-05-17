<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/msg.php');
require_once('../library/logger.php');
require_once('../library/common.func.php');
require_once('lokasidana.func.php');

$op = $_REQUEST["op"];
if ($op == "setaktif")
{
    echo SimpanSetAktif();
}
else if ($op == "hapus")
{
    echo HapusLokasiDana();
}
?>
