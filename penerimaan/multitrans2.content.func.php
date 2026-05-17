<?php
 ?>
<?php
function ShowInfoSiswa()
{
    global $noid, $nama, $kelompok;
    
    if ($kelompok == "siswa")
    {
        $sql = "SELECT replid FROM jbsakad.siswa WHERE nis = '$noid'";
        $table = "jbsakad.siswa";
    }
    else
    {
        $sql = "SELECT replid FROM jbsakad.calonsiswa WHERE nopendaftaran = '$noid'";
        $table = "jbsakad.calonsiswa";
    }
    $replid = FetchSingle($sql);
    ?>
    
    <center>
    <img src='<?= "../library/gambar.php?replid=$replid&table=$table" ?>' height='80'><br>
    </center>
    
<?php
}

function ShowSelectJenisPayment()
{
    global $jenisp;
    
    echo "<span style='display:inline-block; width: 85px'>Kategori:</span><select name='kate' id='kate' onchange='ChangeKate()' onkeyup='ChangeKate()' class='inputbox' style='width: 180px'>\r\n";
    foreach($jenisp as $key => $value)
    {
        echo "<option value='$key'>$value</option>\r\n";
    }
    echo "</select>\r\n";
}

function ShowSelectPayment($jenis, $dept)
{
    if (!isset($jenis))
    {
        global $jenisp;
        foreach($jenisp as $key => $value)
        {
            $jenis = $key;
            break;
        }
    }
    
    if (!isset($dept))
    {
        global $departemen;
        $dept = $departemen;
    }
    
    $sql = "SELECT replid, nama
              FROM jbsfina.datapenerimaan
             WHERE idkategori = '$jenis'
               AND departemen = '$dept'
               AND aktif = 1
             ORDER BY nama";
    $res = QueryDb($sql);
    
    echo "<span style='display:inline-block; width: 85px'>Pembayaran:</span><select name='payment' id='payment'  class='inputbox' style='width: 250px'  onchange='ChangePayment()' onkeyup='ChangePayment()'>\r\n";
    echo "<option value='0'>--Pilih Pembayaran--</option>\r\n";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>\r\n";
    }
    echo "</select>\r\n";
}
?>