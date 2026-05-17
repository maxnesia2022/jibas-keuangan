<?php
 ?>
<?php
function ShowSelectDepartemenJurnalPenerimaan($db)
{
    global $departemen;

    $dep = getDepartemen($db, getAccess());

    echo "<select name='departemen' id='departemen' style='width:180px' class='inputbox' onchange='onChangeDept();'>";
    foreach($dep as $value)
    {
        if ($departemen == "")
            $departemen = $value;
        $sel = $departemen == $value ? "selected" : "";
        echo "<option value='$value' $sel>$value</option>";
    }
    echo "</select>";
}

function ShowSelectTahunBukuJurnalPenerimaan($db)
{
    global $departemen;

    $sql = "SELECT replid, tahunbuku, aktif 
              FROM jbsfina.tahunbuku 
             WHERE departemen = '$departemen' 
             ORDER BY replid DESC";
    $res = $db->QueryDb($sql);

    echo "<select id='tahunbuku' onChange='showBlankPage()' class='inputbox' style='width:200px'>";
    while($row = mysqli_fetch_row($res))
    {
        $A = "";
        if ($row[2] == 1)
            $A = "(A)";

        echo "<option value='$row[0]'>$row[1] $A</option>";
    }
    echo "</select>";
}

function ShowSelectKategoriJurnalPenerimaan($db)
{
    try
    {
        $sql = "SELECT kode, kategori 
                  FROM jbsfina.kategoripenerimaan 
                 ORDER BY urutan";
        $res = $db->QueryDb($sql);

        echo "<select name='kategori' id='kategori' onChange='showBlankPage()' class='inputbox' style='width:200px'>";
        echo "<option value='ALL'>(Semua Penerimaan)</option>";
        while($row = mysqli_fetch_row($res))
        {
            echo "<option value='$row[0]'>$row[1]</option>";
        }
        echo "</select>";
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kmnhj");
    }
}
?>