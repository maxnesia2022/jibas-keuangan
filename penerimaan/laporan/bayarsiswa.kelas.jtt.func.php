<?php
 ?>
<?php
$nRowPerPage = 10;

function ColumnColor($urutBy)
{
    global $urut;

    echo ($urut == $urutBy) ? "#fffc00" : "#25f2ff";
}
?>
