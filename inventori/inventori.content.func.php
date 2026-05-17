<?php
 ?>
<?php
function HapusBarang()
{
    $db = new Db();
    try
    {
        $db->Open();

        $id = $_REQUEST["id"];

        $sql = "DELETE FROM jbsfina.barang WHERE replid = $id";
        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        return json_encode([-99, Msg::InfoError($ex->getMessage(), "k53du")]);
    }
    finally
    {
        $db->Close();
    }
}

function SetAktif()
{
    $db = new Db();
    try
    {
        $db->Open();

        $id = $_REQUEST["id"];
        $newaktif = $_REQUEST["newaktif"];

        $sql = "UPDATE jbsfina.barang SET aktif = $newaktif WHERE replid = $id";
        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        return json_encode([-99, Msg::InfoError($ex->getMessage(), "k53du")]);
    }
    finally
    {
        $db->Close();
    }
}
?>