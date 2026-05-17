<?php
 ?>
<?php
function LoadValue($db)
{
    global $vendorReplid;
    global $vendorId, $vendorName, $keterangan, $terimaIuran, $kirimPesan, $valMethod;

    $sql = "SELECT * FROM jbsfina.vendor WHERE replid = $vendorReplid";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_array($res))
    {
        $vendorId = $row["vendorid"];
        $vendorName = $row["nama"];
        $keterangan = $row["keterangan"];
        if ($row["terimaiuran"] == 1)
            $terimaIuran = "checked";
        if ($row["kirimpesan"] == 1)
            $kirimPesan = "checked";

        // 2023-09-25
        $valMethod = $row["valmethod"];
    }
}

function SimpanVendor()
{
    $db = new Db();
    try
    {
        $db->Open();

        $vendorReplid = $_REQUEST["vendorreplid"];
        $vendorId = SafeValue($_REQUEST["vendorid"]);
        $vendorName = SafeValue($_REQUEST["vendorname"]);
        $terimaIuran = $_REQUEST["terimaiuran"];
        $valMethod = $_REQUEST["valmethod"]; // 2023-09-25
        $kirimPesan = $_REQUEST["kirimpesan"];
        $keterangan = SafeValue($_REQUEST["keterangan"]);

        if ($vendorReplid == 0)
        {
            $sql = "SELECT COUNT(replid)
                      FROM jbsfina.vendor 
                     WHERE vendorid = '$vendorId'";
            $nData = $db->FetchSingle($sql, 0);
            if ($nData > 0)
                return json_encode([-1, "Vendor Id $vendorId sudah digunakan. Pilih vendor id yang lain"]);

            $sql = "INSERT INTO jbsfina.vendor 
                       SET vendorid = '$vendorId', nama = '$vendorName', keterangan = '$keterangan', 
                           terimaiuran = $terimaIuran, valmethod = $valMethod, kirimpesan = $kirimPesan, aktif = 1, tanggal = NOW()";
            $db->QueryDb($sql);

            return json_encode([1, "OK"]);
        }

        $sql = "SELECT COUNT(replid)
                  FROM jbsfina.vendor 
                 WHERE vendorid = '$vendorId'
                   AND replid <> $vendorReplid";
        $nData = $db->FetchSingle($sql, 0);
        if ($nData > 0)
            return json_encode([-1, "Vendor Id $vendorId sudah digunakan. Pilih vendor id yang lain"]);

        $sql = "UPDATE jbsfina.vendor
                   SET vendorid = '$vendorId', nama = '$vendorName', keterangan = '$keterangan', 
                       terimaiuran = $terimaIuran, valmethod = $valMethod, kirimpesan = $kirimPesan
                 WHERE replid = $vendorReplid";
        $db->QueryDb($sql);

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $db->LogLastErrorIfExist();

        return json_encode([-99, Msg::InfoError($ex->getMessage(), "k8fyb")]);
    }
    finally
    {
        $db->Close();
    }
}
?>