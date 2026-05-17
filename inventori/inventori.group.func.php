<?php
 ?>
<?php
function getNSubDir($db, $idroot)
{
    $sql = "SELECT count(*) 
              FROM jbsfina.kelompokbarang 
             WHERE idgroup = '$idroot'";
    $result = $db->QueryDb($sql);
    $row = mysqli_fetch_row($result);
    return $row[0];
}

function HapusKategori()
{
    $db = new Db();
    try
    {
        $db->Open();

        $id = RequestData("id", 0);

        $sql = "DELETE FROM jbsfina.groupbarang
                 WHERE replid = $id";
        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $lastError = $db->LastError();
        $errNo = $lastError[0];
        if ($errNo == 1451)
        {
            return json_encode([-99, "Tidak dapat menghapus data ini karena sudah digunakan" ]);
        }
        else
        {
            return json_encode([-99, Msg::InfoError($ex->getMessage(), "kr50g")]);
        }
    }
    finally
    {
        $db->Close();
    }
}

function HapusKelompok()
{
    $db = new Db();
    try
    {
        $db->Open();

        $id = RequestData("id", 0);

        $sql = "DELETE FROM jbsfina.kelompokbarang
                 WHERE replid = $id";
        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $lastError = $db->LastError();
        $errNo = $lastError[0];
        if ($errNo == 1451)
        {
            return json_encode([-99, "Tidak dapat menghapus data ini karena sudah digunakan" ]);
        }
        else
        {
            return json_encode([-99, Msg::InfoError($ex->getMessage(), "kfxqz")]);
        }
    }
    finally
    {
        $db->Close();
    }
}
?>