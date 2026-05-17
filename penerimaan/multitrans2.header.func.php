<?php
 ?>
<?php
function ShowSelectDept($db)
{
    global $departemen;
    
    $dep = getDepartemen($db, getAccess());
    
    echo "<select name='departemen' id='departemen' style='width:180px' class='inputbox' onchange='change_dep();'>";
    foreach($dep as $value)
    {
        if ($departemen == "")
            $departemen = $value; 
        echo "<option value='$value' " . StringIsSelected($value, $departemen) . ">$value</option>";
    }
    echo "</select>";
}

function ShowAccYear($db)
{
    global $departemen;
    
    $sql = "SELECT replid AS id, tahunbuku
              FROM jbsfina.tahunbuku
             WHERE aktif = 1
               AND departemen='$departemen'";
    $result = $db->QueryDb($sql);
    if (mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_array($result);	
        echo "<input type='text' name='tahunbuku' id='tahunbuku' readonly class='inputbox' style='background-color:#dedede; width: 150px;' value='$row[tahunbuku]'>";
        echo "<input type='hidden' name='idtahunbuku' id='idtahunbuku' value='$row[id]'>";
    }
    else
    {
        echo "<input type='text' name='tahunbuku' id='tahunbuku' readonly class='inputbox' style='background-color:#dedede; width: 150px;' value=''>";
        echo "<input type='hidden' name='idtahunbuku' id='idtahunbuku' value='0'>";
    }
}
?>