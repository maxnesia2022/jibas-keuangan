<?php
 ?>
<?php
require_once('../include/sessionchecker.php');
require_once('../include/sessioninfo.php');
require_once('../include/config.php');
require_once('../library/common.func.php');
require_once('../library/msg.php');
require_once('../include/db.onfunc.php');
require_once('../include/errorhandler.php');
require_once('konfigurasi.func.php');

$op = $_REQUEST['op'];
if ($op == "9872894789324")
{
    HapusKonfigurasi();
}
else if ($op == "894753948579435")
{
    HapusKonfigurasiPegawai();
}
?>