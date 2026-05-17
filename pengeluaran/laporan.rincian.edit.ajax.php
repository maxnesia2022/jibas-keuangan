<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../library/logger.php');
require_once('../library/jurnal2.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('multi.pengeluaran.content.func.php');
require_once('laporan.rincian.edit.func.php');

$op = $_REQUEST["op"];
if ($op == "selectpengguna")
{
    ShowSelectPengguna();
}
else if ($op == "selectpenerima")
{
    ShowSelectPenerima();
}
else if ($op == "simpan")
{
    SimpanEdit();
}
?>