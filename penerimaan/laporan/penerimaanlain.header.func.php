<?php
 ?>
<?php
function ShowSelectDepartemenPenerimaanLain($db)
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

function ShowSelectPenerimaanLain($db)
{
    global $departemen;

    $sql = "SELECT replid, nama 
              FROM jbsfina.datapenerimaan 
             WHERE aktif = 1 
               AND idkategori = 'LNN' 
               AND departemen = '$departemen' 
             ORDER BY nama";
    $res = $db->QueryDb($sql);

    echo "<select id='penerimaan' style='width:180px' class='inputbox' onchange='showBlankPage();'>";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>";
    }
    echo "</select>";
}
?>