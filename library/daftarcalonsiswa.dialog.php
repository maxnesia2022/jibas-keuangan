<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../include/rupiah.php');
require_once('../include/config.php');
require_once('../library/msg.php');
require_once('../include/db.onfunc.php');

$departemen = $_REQUEST["departemen"];

$db = new Db;
$db->TryOpenExit(true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Daftar Calon Siswa</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../script/jquery-ui-1.14.1/jquery-ui.min.css">
    <script language="javascript" src="../script/jquery-3.7.1.min.js"></script>
    <script language="javascript" src="../script/jquery-ui-1.14.1/jquery-ui.min.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/qsbuilder.js"></script>
    <script type="application/javascript">
        $(document).ready(function ()
        {
            $("#tabCalonSiswa").tabs();
            tabcsiswa_setAcceptResult(acceptCalonSiswa);
        });

        function acceptCalonSiswa(kelompok, json64)
        {
            opener.acceptCalonSiswa(kelompok, json64);
            window.close();
        }
    </script>
</head>

<body style="margin: 0" >
<input type="hidden" id="departemen" value="<?=$departemen?>">
<table border="0" width="100%" cellpadding="10">
    <tr>
        <td align="left" valign="top">

            <span style="font-size: 16pt; font-weight: bold">Pilih / Cari Siswa</span><br><br>

            <?php
            require_once ("tabs.calonsiswa.php");
            ?>
        </td>
    </tr>
</table>


</html>
