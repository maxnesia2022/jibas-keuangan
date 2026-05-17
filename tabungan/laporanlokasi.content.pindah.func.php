<?php
 ?>
<?php
function ShowSelectLokasiDanaTabunganPindah($db)
{
    global $kodeLokasi;

    try
    {
        $sql = "SELECT kode, nama
                  FROM jbsfina.lokasidana
                 WHERE aktif = 1
                   AND kode <> '$kodeLokasi'
                 ORDER BY urutan";
        $res = $db->QueryDb($sql);

        echo "<select id='lokasitujuan' class='inputbox' style='width:210px'>";
        while($row = mysqli_fetch_row($res))
        {
            echo "<option value='$row[0]'>$row[0] - $row[1]</option>";
        }
        echo "</select>";
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k3ka1");
    }
}

function SimpanPindahLokasiDana()
{
    $db = new Db();
    try
    {
        $db->Open();

        $db->BeginTrans();

        $stIdList64 = RequestData("stidlist64", "");
        $stIdList = base64_decode($stIdList64);
        
        $kelompok = RequestData("kelompok", "");
        $lokasiAsal = RequestData("kodelokasi", "");
        $lokasiTujuan = RequestData("lokasitujuan", "");
        $keterangan = RequestData("keterangan", "");
        $alasan = RequestData("alasan", "");
        $saldo = RequestData("saldo", 0);
        $idTabungan = RequestData("idtabungan", "");

        $table = $kelompok == "siswa" ? "jbsfina.tabungan" : "jbsfina.tabunganp";
        if ($lokasiAsal == "***")
            $lokasiAsal = "NULL";
        else
            $lokasiAsal = "'$lokasiAsal'";

        $sql = "UPDATE $table
                   SET lokasidana = '$lokasiTujuan', alasan = '$alasan'
                 WHERE replid IN ($stIdList)";
        $db->QueryDb($sql);

        $petugas = getUserName();
        $sql = "INSERT INTO jbsfina.lokasidanamutasi
                   SET tanggal = NOW(),
                       petugas = '$petugas',
                       saldo = $saldo,
                       idtabungan = $idTabungan,
                       kelompok = '$kelompok',
                       lokasiasal = $lokasiAsal,
                       lokasitujuan = '$lokasiTujuan',
                       stidlist = '$stIdList',
                       keterangan = '$keterangan',
                       alasan = '$alasan'";
        $db->QueryDb($sql);

        $db->CommitTrans();

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $db->RollbackTrans();

        return json_encode([-1, Msg::InfoError($ex->getMessage(), "kxv8h")]);
    }
    finally
    {
        $db->Close();
    }
}
?>