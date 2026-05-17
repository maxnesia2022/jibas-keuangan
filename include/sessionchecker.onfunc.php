<?php
 ?>
<?php
session_name("jbskeu");
session_start();

if (!isset($_SESSION['namakeuangan']))
{
    header('HTTP/1.1 500 Internal Server Error');
    echo "Sesi telah berakhir. Silahkan login kembali";
    exit();
}
?>