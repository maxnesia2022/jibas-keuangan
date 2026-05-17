<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.onfunc.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/rupiah.php');
require_once('../library/logger.php');
require_once('../library/msg.php');
require_once('../library/jurnal2.func.php');
require_once('../library/smsmanager2.func.php');
require_once('../include/db.onfunc.php');
require_once('bayartunggak.content.calon.bayar.func.php');

$op = $_REQUEST["op"];
if ($op == "simpan")
{
    $idPembayaran = $_REQUEST["idpembayaran"];

    if ($idPembayaran == 0)
        echo SimpanBaruCsWjbTunggak();
    else
        echo SimpanEditCsWjbTunggak();
}
?>