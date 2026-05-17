<?php
 ?>
<?php
require_once ("tabs.calonsiswa.func.php");

$op = $_REQUEST["op"];
if ($op == "kelompok")
{
    $idProses = $_REQUEST["idproses"];
    ShowSelectKelompokCalonSiswa();
}
else if ($op == "daftar")
{
    $idKelompok = $_REQUEST["idkelompok"];
    $urut = $_REQUEST["urut"];
    ShowDaftarCalonSiswa();
}
else if ($op == "cari")
{
    ShowCariCalonSiswa();
}
?>
