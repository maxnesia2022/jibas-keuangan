<?php
 ?>
<?php
function ShowSelectDepartemenLapBayarSiswa($db)
{
    global $departemen;

    $dep = getDepartemen($db, getAccess());

    echo "<select name='departemen' id='departemen' style='width:180px' class='inputbox' onchange='onChangeDept();'>";
    foreach($dep as $value)
    {
        if ($departemen == "")
            $departemen = $value;
        $sel = $departemen == $value ? "selected" : "";
        echo "<option value='$value' $sel>$value</option>";
    }
    echo "</select>";
}

function ShowSelectTingkatLapBayarSiswa($db)
{
    global $departemen, $idTingkat;

    $sql = "SELECT replid, tingkat 
              FROM jbsakad.tingkat 
             WHERE departemen = '$departemen' 
               AND aktif = 1 
             ORDER BY urutan";
    $res = $db->QueryDb($sql);

    echo "<select id='tingkat' onChange='onTingkatChange()' class='inputbox' style='width:120px'>";
    while($row = mysqli_fetch_row($res))
    {
        if ($idTingkat == "")
            $idTingkat = $row[0];

        $sel = $idTingkat == $row[0] ? "selected" : "";
        echo "<option value='$row[0]' $sel>$row[1]</option>";
    }
    echo "</select>";
}

function ShowSelectKelasLapBayarSiswa($db)
{
    global $idTingkat, $idKelas;

    $sql = "SELECT k.replid, k.kelas 
              FROM jbsakad.kelas k, jbsakad.tahunajaran ta, jbsakad.tingkat ti 
             WHERE k.idtahunajaran = ta.replid 
               AND k.idtingkat = ti.replid 
               AND ti.replid = '$idTingkat' 
               AND k.aktif = 1 
               AND ta.aktif = 1 
             ORDER BY k.kelas";
    $res = $db->QueryDb($sql);

    echo "<select id='kelas' onChange='showBlankPage()' class='inputbox' style='width:200px'>";
    echo "<option value='-1' selected>(Semua Kelas)</option>";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>";
    }
    echo "</select>";
}

function ShowSelectKategoriLapBayarSiswa($db, $kode)
{
    global $idKategori;

    $sql = "SELECT kode, kategori 
              FROM jbsfina.kategoripenerimaan 
             WHERE kode IN ($kode) 
             ORDER BY urutan";
    $res = $db->QueryDb($sql);

    echo "<select id='kategori' onChange='onKategoriChange()' class='inputbox' style='width:160px'>";
    while($row = mysqli_fetch_row($res))
    {
        if ($idKategori == "")
            $idKategori = $row[0];

        $sel = $idKategori == $row[0] ? "selected" : "";
        echo "<option value='$row[0]' $sel>$row[1]</option>";
    }
    echo "</select>";
}

function ShowSelectPenerimaanLapBayarSiswa($db)
{
    global $departemen, $idKategori;

    $sql = "SELECT replid, nama 
              FROM jbsfina.datapenerimaan 
             WHERE aktif = 1 
               AND idkategori = '$idKategori' 
               AND departemen = '$departemen' 
             ORDER BY nama";
    $res = $db->QueryDb($sql);

    echo "<select id='penerimaan' onChange='showBlankPage()' class='inputbox' style='width:400px'>";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>";
    }
    echo "</select>";
}

function ShowSelectStatusLapBayarSiswa()
{
    echo "<select id='status' class='inputbox' style='width: 160px' onchange='showBlankPage()'>";
    echo "<option value='-1'>(Semua)</option>";
    echo "<option value='0'>Belum Lunas</option>";
    echo "<option value='1'>Lunas</option>";
    echo "<option value='2'>Gratis</option>";
    echo "</select>";
}
?>