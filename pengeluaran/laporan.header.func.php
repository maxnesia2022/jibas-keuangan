<?php
 ?>
<?php
function ShowSelectDepartemenPengeluaran($db)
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

function ShowSelectTahunBukuPengeluaran($db)
{
    global $departemen;

    $sql = "SELECT replid, tahunbuku, aktif 
              FROM tahunbuku 
             WHERE departemen = '$departemen' 
             ORDER BY replid DESC";
    $res = $db->QueryDb($sql);

    echo "<select id='tahunbuku' onchange='onTahunBukuChange()' class='inputbox' style='width:160px'>";
    while ($row = mysqli_fetch_row($res))
    {
        $A = "";
        if ($row[2] == 1)
            $A = "(A)";

        echo  "<option value='$row[0]'>$row[1] $A</option>";
    }
    echo "</select>";
}
?>