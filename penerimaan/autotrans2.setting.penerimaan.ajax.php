<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.onfunc.php');
require_once('../library/common.func.php');
require_once('../include/rupiah.php');
require_once('../include/config.php');
require_once('../include/db.onpage.php');
require_once('autotrans2.setting.penerimaan.func.php');

$op = $_REQUEST["op"];

if ($op == "getpenerimaan")
{
    $departemen = $_REQUEST["departemen"];
    $idKategori = $_REQUEST["idkategori"];

    OpenDb();
    ShowPenerimaan($departemen, $idKategori);
    CloseDb();
}
?>