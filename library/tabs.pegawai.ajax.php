<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../include/config.php');
require_once('../library/msg.php');
require_once('../include/db.onfunc.php');
require_once('../util/peek.php');
require_once ("tabs.pegawai.func.php");

$op = $_REQUEST["op"];
if ($op == "daftar")
{
    $bagian = $_REQUEST["bagian"];
    $urut = $_REQUEST["urut"];
    ShowDaftarPegawai();
}
else if ($op == "cari")
{
    ShowCariPegawai();
}
?>
