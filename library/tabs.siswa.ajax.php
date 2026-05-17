<?php
 ?>
<?php
require_once ("tabs.siswa.func.php");

$op = $_REQUEST["op"];
if ($op == "kelas")
{
    $idTingkat = $_REQUEST["idtingkat"];
    ShowSelectKelasSiswa();
}
else if ($op == "daftar")
{
    $departemen = $_REQUEST["departemen"];
    $idTingkat = $_REQUEST["idtingkat"];
    $tingkat = $_REQUEST["tingkat"];
    $idKelas = $_REQUEST["idkelas"];
    $kelas = $_REQUEST["kelas"];
    $urut = $_REQUEST["urut"];
    ShowDaftarSiswa();
}
else if ($op == "cari")
{
    ShowCariSiswa();
}
?>
