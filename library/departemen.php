<?php
 ?>
<?php
function getDepartemen($db, $access)
{
    $dep = array();

	if ($access == "ALL")
	{
		$sql = "SELECT departemen 
                  FROM jbsakad.departemen 
                 WHERE aktif = 1 
                 ORDER BY urutan";
		$result = $db->QueryDb($sql);
		$i = 0;
		while($row = mysqli_fetch_row($result))
        {
			$dep[$i] = $row[0];
			$i++;
		}
	}
	else
    {
		$dep[0] = $access;
	}

	return $dep;
}
?>