<?php
 ?>
<?php
function GetVendorName2($db, $vendorId)
{
    $sql = "SELECT nama FROM jbsfina.vendor WHERE vendorid = '$vendorId'";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_row($res))
        return $row[0];

    return "";
}

function GetVendorUserName2($db, $userId)
{
    $sql = "SELECT nama FROM jbsfina.userpos WHERE userid = '$userId'";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_row($res))
        return $row[0];

    return "";
}

function GetTahunBukuName2($db, $idTahunBuku)
{
    $sql = "SELECT tahunbuku FROM jbsfina.tahunbuku WHERE replid = $idTahunBuku";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_row($res))
        return $row[0];

    return "";
}

function GetKelasName2($db, $idKelas)
{
    $sql = "SELECT kelas FROM jbsakad.kelas WHERE replid = $idKelas";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_row($res))
        return $row[0];

    return "";
}
?>
