<?php
 ?>
<?php
$idkategori = $_REQUEST['idkategori'];
$idpenerimaan = $_REQUEST['idpenerimaan'];
$idtahunbuku = $_REQUEST['idtahunbuku'];
$departemen = $_REQUEST['departemen'];
$userId = $_REQUEST["userid"];
$userName = $_REQUEST["username"];
$userGroup = $_REQUEST["usergroup"];

if ($idkategori == "JTT")
{
    require_once ("pembayaran.jtt.php");
}
else if ($idkategori == "CSWJB")
{
    require_once ("pembayaran.cswjb.php");
}
else if ($idkategori == "SKR")
{
    require_once ("pembayaran.skr.php");
}
else if ($idkategori == "CSSKR")
{
    require_once ("pembayaran.csskr.php");
}
?>
