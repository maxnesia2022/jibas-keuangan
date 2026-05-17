<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/msg.php');
require_once('../library/logger.php');
require_once('../library/rupiah.php');
require_once('../util/peek.php');
require_once('laporanlokasi.content.pindah.func.php');

$op = $_REQUEST["op"];
if ($op == "pindah")
{
    echo SimpanPindahLokasiDana();
}
?>