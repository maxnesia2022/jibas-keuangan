<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../library/rupiah.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../include/errorhandler.php');
require_once('../include/getheader.php');
require_once('transaksi.content.func.php');

$db = new Db();
$db->TryOpenExit();

header('Content-Type: application/vnd.ms-excel'); //IE and Opera
header('Content-Type: application/x-msexcel'); // Other browsers
header('Content-Disposition: attachment; filename=Laporan_Transaksi.xls');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');

$departemen = RequestData("departemen", "");
$idTahunBuku = RequestData("idtahunbuku", 0);
$namaTahunBuku = RequestData("namatahunbuku", "");
$tanggal1 = RequestData("tanggal1", date('Y-m-d'));
$tanggal2 = RequestData("tanggal2", date('Y-m-d'));
$urut = RequestData("urut", "nokas");
$page = 1;

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Laporan Transaksi Keuangan</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body>

<center><font size="4" face="Arial"><strong>LAPORAN TRANSAKSI KEUANGAN</strong></font><br /></center>
<br /><br /><br />

<table border="0">
    <tr>
        <td>Departemen:</td>
        <td><?=$departemen?></td>
    </tr>
    <tr>
        <td>Tahun Buku:</td>
        <td><?=$namaTahunBuku?></td>
    </tr>
    <tr>
        <td>Tanggal:</td>
        <td><?= LongDateFormat($tanggal1) . " s/d " . LongDateFormat($tanggal2) ?></td>
    </tr>
    <tr>
        <td>Tanggal Cetak:</td>
        <td><?= date('d F Y H:i:s') ?></td>
    </tr>
</table>

<?php
ShowTransactionList($db, false);
?>
</body>
</html>