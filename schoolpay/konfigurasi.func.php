<?
 ?>
<?php
function HapusKonfigurasi()
{
    $db = new Db();
    try
    {
        $db->Open();

        $idPt = $_REQUEST["idpt"];

        $sql = "DELETE FROM jbsfina.paymenttabungan WHERE replid = $idPt";
        $db->QueryDb($sql);

        echo json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        echo json_encode([-99, Msg::InfoError($ex->getMessage(), "kb4kf")]);
    }
    finally
    {
        $db->Close();
    }
}

function HapusKonfigurasiPegawai()
{
    $db = new Db();
    try
    {
        $db->Open();

        $idPt = $_REQUEST["idpt"];

        $sql = "DELETE FROM jbsfina.paymenttabungan WHERE replid = $idPt";
        $db->QueryDb($sql);

        echo json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        echo json_encode([-99, Msg::InfoError($ex->getMessage(), "kzbrq")]);
    }
    finally
    {
        $db->Close();
    }
}
?>