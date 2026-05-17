<?php
 ?>
<?php
function ShowSelectPetugas($db)
{
    $sql = "SELECT p.nip, p.nama
              FROM jbsuser.hakakses h, jbssdm.pegawai p, jbsuser.login l
             WHERE h.modul = 'KEUANGAN'
               AND h.login = l.login
               AND l.login = p.nip
             ORDER BY p.nama";
    $res = $db->QueryDb($sql);

    echo "<select name='petugas' id='petugas' class='inputbox' style='width:160px;' onchange='change_sel()' >";
    echo "<option value='ALL'>(Semua Petugas)</option>";
    echo "<option value='landlord'>Administrator JIBAS</option>";
    while($row = mysqli_fetch_row($res))
    {
        echo "<option value='$row[0]'>$row[1]</option>";
    }
    echo "</select>";
}
?>