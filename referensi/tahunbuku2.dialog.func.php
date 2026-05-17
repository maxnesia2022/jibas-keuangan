<?php
 ?>
<?php
require_once ("../library/msg.php");

function LoadValues($db)
{
    global $idTahunBuku;
    global $departemen, $tahunBuku, $tglMulai, $awalan, $keterangan;

    try
    {
        $sql = "SELECT * 
                  FROM jbsfina.tahunbuku
                 WHERE replid = $idTahunBuku";
        $res = $db->QueryDb($sql);
        if ($row = mysqli_fetch_array($res))
        {
            $departemen = $row["departemen"];
            $tahunBuku = $row["tahunbuku"];
            $tglMulai = $row["tanggalmulai"];
            $awalan = $row["awalan"];
            $keterangan = $row["keterangan"];
        }
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k8et5");
    }
}

function SimpanTahunBuku()
{
    $db = new Db();
    try
    {
        $db->Open();

        $idTahunBuku = $_REQUEST["idtahunbuku"];
        $departemen = $_REQUEST["departemen"];
        $tahunBuku = SafeInput($_REQUEST["tahunbuku"]);
        $tglMulai = $_REQUEST["tglmulai"];
        $awalan = SafeInput($_REQUEST["awalan"]);
        $keterangan = SafeInput($_REQUEST["keterangan"]);

        $sql = "SELECT COUNT(replid)
                  FROM jbsfina.tahunbuku
                 WHERE tahunbuku = '$tahunBuku'
                   AND departemen = '$departemen'
                   AND replid <> $idTahunBuku";
        $nData = $db->ExecuteScalar($sql, 0);
        if ($nData > 0)
            return json_encode([-1, "Tahun buku $tahunBuku sudah digunakan"]);

        $sql = "SELECT COUNT(replid)
                  FROM jbsfina.tahunbuku
                 WHERE awalan = '$awalan'
                   AND departemen = '$departemen'
                   AND replid <> $idTahunBuku";
        $nData = $db->ExecuteScalar($sql, 0);
        if ($nData > 0)
            return json_encode([-1, "Awalan $awalan sudah digunakan"]);

        if ($idTahunBuku == 0)
        {
            $sql = "INSERT INTO jbsfina.tahunbuku 
                       SET tahunbuku = '$tahunBuku', tanggalmulai = '$tglMulai', awalan = '$awalan', 
                           aktif = 1, keterangan = '$keterangan', departemen = '$departemen'";
        }
        else
        {
            $sql = "UPDATE jbsfina.tahunbuku
                       SET tahunbuku = '$tahunBuku', tanggalmulai = '$tglMulai',
                           awalan = '$awalan', keterangan = '$keterangan'
                     WHERE replid = $idTahunBuku";
        }
        //Logger::LogOnce($sql);
        $db->ExecuteNonQuery($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $db->LogLastErrorIfExist();

        return json_encode([-99, Msg::InfoError($ex->getMessage(), "")]);
    }
    finally
    {
        $db->Close();
    }
}
?>