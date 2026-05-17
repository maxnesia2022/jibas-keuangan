<?php
 ?>
<?php
function LoadValues($db, $idJenis)
{
    global $nama, $rekKas, $namaRekKas, $rekUtang, $namaRekUtang, $keterangan;

    try
    {
        $sql = "SELECT nama, rekdebet, rekkredit, keterangan
                  FROM jbsfina.datapengeluaran
                 WHERE replid = $idJenis";

        $res = $db->QueryDb($sql);
        if ($row = mysqli_fetch_array($res))
        {
            $nama = $row["nama"];
            $rekKas = $row["rekkredit"];
            $rekUtang = $row["rekdebet"];
            $keterangan = $row["keterangan"];

            $sql = "SELECT nama FROM rekakun WHERE kode = '$rekKas'";
            $result = $db->QueryDb($sql);
            $row2 = mysqli_fetch_row($result);
            $namaRekKas = $row2[0];

            $sql = "SELECT nama FROM rekakun WHERE kode = '$rekUtang'";
            $result = $db->QueryDb($sql);
            $row2 = mysqli_fetch_row($result);
            $namaRekUtang = $row2[0];
        }
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "ks6et");
        exit();
    }
}

function SimpanJenisPengeluaran()
{
    $db = new Db();
    try
    {
        $db->Open();

        $idJenis = $_REQUEST["idjenis"];
        $departemen = $_REQUEST["departemen"];
        $nama = SafeInput($_REQUEST["nama"]);

        if ($idJenis == 0)
        {
            $sql = "SELECT COUNT(replid)
                      FROM jbsfina.datapengeluaran
                     WHERE nama = '$nama'
                       AND departemen = '$departemen'";
        }
        else
        {
            $sql = "SELECT COUNT(replid)
                      FROM jbsfina.datapengeluaran
                     WHERE nama = '$nama'
                       AND departemen = '$departemen'
                       AND replid <> $idJenis";
        }

        $nData = $db->ExecuteScalar($sql, 0);
        if ($nData != 0)
        {
            return json_encode([-1, "Nama $nama sudah digunakan"]);
        }

        $rekKas = $_REQUEST["rekkas"];
        $rekBeban = $_REQUEST["rekbeban"];
        $keterangan = SafeInput($_REQUEST["keterangan"]);

        if ($idJenis == 0)
        {
            $sql = "INSERT INTO jbsfina.datapengeluaran
                       SET nama = '$nama', departemen = '$departemen', aktif = 1,
                           rekkredit = '$rekKas', rekdebet = '$rekBeban', 
                           keterangan = '$keterangan'";
        }
        else
        {
            $sql = "UPDATE jbsfina.datapengeluaran
                       SET nama = '$nama', rekkredit = '$rekKas', rekdebet = '$rekBeban',  
                           keterangan = '$keterangan'
                     WHERE replid = $idJenis";
        }

        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        return json_encode([-99, Msg::InfoError($ex->getMessage(), "ky163")]);
    }
    finally
    {
        $db->Close();
    }
}
?>
