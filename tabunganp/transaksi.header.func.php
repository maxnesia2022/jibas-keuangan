<?php
 ?>
<?php
function ShowSelectDepartemenTabunganPegawai($db)
{
    global $departemen;

    try
    {
        echo "<select name='departemen' id='departemen' onChange='onChangeDept()' class='inputbox' style='width:200px'>";
        $dep = getDepartemen($db, getAccess());
        foreach($dep as $value)
        {
            if ($departemen == "") $departemen = $value;
            $sel = $departemen == $value ? "selected" : "";
            echo "<option value='$value' $sel>$value</option>";
        }
        echo "</select>";
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kncy0");
    }
}

function ShowTahunBukuTabunganPegawai($db)
{
    global $departemen;

    $idTahunBuku = 0;
    $tahunBuku = "";
    $sql = "SELECT replid, tahunbuku 
              FROM tahunbuku 
             WHERE departemen = '$departemen'
               AND aktif = 1";
    $res = $db->QueryDb($sql);
    if ($row = mysqli_fetch_row($res))
    {
        $idTahunBuku = $row[0];
        $tahunBuku = $row[1];
    }
    echo "<input type='text' id='tahunbuku' class='inputbox' style='width: 180px; background-color: #ededed' readonly value='$tahunBuku'>";
    echo "<input type='hidden' id='idtahunbuku' value='$idTahunBuku'>";
}

function ShowSelectTabunganPegawai($db)
{
    global $departemen;

    $sql = "SELECT replid, nama, info2
              FROM jbsfina.datatabunganp
             WHERE departemen = '$departemen'
               AND aktif = 1
             ORDER BY nama";
    $res = $db->QueryDb($sql);
    echo "<select name='tabungan' id='tabungan' onChange='showBlankPage()' class='inputbox' style='width:490px'>";
    while($row = mysqli_fetch_row($res))
    {
        $ls = [ $row[0], $row[1], $row[2] ];
        $base64 = base64_encode(json_encode($ls));
        echo "<option value='$base64'>$row[1]</option>";
    }
    echo "</select>";
}

?>