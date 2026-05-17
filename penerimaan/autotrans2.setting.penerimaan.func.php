<?php
 ?>
<?php
function ShowKategoriPenerimaan()
{
    global $kelompok, $idKategori;

    echo "<select name='idKategori' id='idKategori' onChange='changeKategori();'  class='inputbox' style='width:200px'>";
    if ($kelompok == 1)
    {
        $idKategori = "JTT";
        echo "<option value='JTT'>Iuran Wajib Siswa</option>";
        echo "<option value='SKR'>Iuran Sukarela Siswa</option>";
    }
    else
    {
        $idKategori = "CSWJB";
        echo "<option value='CSWJB'>Iuran Wajib Calon Siswa</option>";
        echo "<option value='CSSKR'>Iuran Sukarela Calon Siswa</option>";
    }
    echo "</select>";
}

function ShowPenerimaan($departemen, $idKategori)
{
    $sql = "SELECT replid, nama
              FROM jbsfina.datapenerimaan
             WHERE idkategori = '$idKategori'
               AND departemen = '$departemen'
               AND aktif = 1
             ORDER BY nama";
    $res = QueryDb($sql);
    echo "<select name='idPenerimaan' id='idPenerimaan'  class='inputbox' style='width:200px'>";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>";
    }
    echo "</select>";
}
?>