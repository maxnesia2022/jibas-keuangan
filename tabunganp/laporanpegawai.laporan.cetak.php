<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onpage.php');
require_once('../library/departemen.php');
require_once('../include/errorhandler.php');
require_once('../include/getheader.php');

OpenDb();

$departemen = $_REQUEST["departemen"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Laporan Tabungan Pegawai</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <script language="javascript" src="../script/jquery-3.7.1.min.js"></script>
    <script type="application/javascript">
        $(document).ready(function ()
        {
            let tmp = window.opener.getPageContent("pegawai");
            $("#dvPegawai").html(tmp);
            $("#dvPegawai .hide-in-report").remove();

            tmp = window.opener.getPageContent("report");
            $("#dvReport").html(tmp);
            $("#dvReport .hide-in-report").remove();

            window.print();
        });
    </script>
</head>

<body>
<table border="0" cellpadding="10" cellpadding="5" width="780" align="left">
<tr>
    <td align="left" valign="top">

<?php   if ($departemen == "ALL")
            getHeader('yayasan');
        else
            getHeader($departemen); ?>

        <center><font size="4"><strong>LAPORAN TABUNGAN PEGAWAI</strong></font><br /> </center><br /><br />
    </td>
</tr>
<tr>
    <td align="left" valign="top">
        <div id="dvPegawai"></div>
        <div id="dvReport" style="margin-top: 10px"></div>
    </td>
</tr>
</table>

</body>
</html>
<?php
CloseDb();
?>