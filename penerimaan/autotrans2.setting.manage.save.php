<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onpage.php');
require_once('../library/departemen.php');
require_once('../library/msg.php');
require_once('../library/rupiah.php');
require_once('../include/errorhandler.php');

function SafeText($text)
{
    $text = str_replace("'", "`", $text);
    $text = str_replace("<", "&lt;", $text);
    $text = str_replace(">", "&gt;", $text);

    return $text;
}

$idAutoTrans = $_REQUEST["idautotrans"];
$departemen = $_REQUEST["departemen"];
$judul = SafeText($_REQUEST["judul"]);
$kelompok = $_REQUEST["kelompok"];
$urutan = $_REQUEST["urutan"];
$keterangan = SafeText($_REQUEST["keterangan"]);
$smsinfo = isset($_REQUEST["smsinfo"]) ? 1 : 0;

$temp = str_replace("`", "\"", $_REQUEST["lsPenerimaan"]);
$lsPenerimaan = json_decode($temp);

OpenDb();

$success = true;
BeginTrans();

if ($idAutoTrans != 0)
{
    $sql = "UPDATE jbsfina.autotrans 
               SET judul = '$judul', aktif = 1, kelompok = $kelompok,
                   urutan = $urutan, keterangan = '$keterangan', smsinfo = $smsinfo 
             WHERE replid = $idAutoTrans";
    QueryDbTrans($sql, $success);
}
else
{
    $sql = "INSERT INTO jbsfina.autotrans 
               SET judul = '$judul', aktif = 1, kelompok = $kelompok, smsinfo = $smsinfo,  
                   urutan = $urutan, keterangan = '$keterangan', departemen = '$departemen'";
    QueryDbTrans($sql, $success);

    if ($success)
    {
        $sql = "SELECT LAST_INSERT_ID()";
        $res = QueryDbTrans($sql, $success);
        $row = mysqli_fetch_row($res);
        $idAutoTrans = $row[0];
    }
}

for($i = 0; $success && $i < count($lsPenerimaan); $i++)
{
    $info = $lsPenerimaan[$i];
    $keterangan = SafeText($info->Keterangan);

    if ($info->Hapus == 1 && $info->IdData != 0)
    {
        $sql = "DELETE FROM jbsfina.autotransdata 
                 WHERE replid = $info->IdData";
        QueryDbTrans($sql, $success);
    }
    else if ($info->Hapus == 0)
    {
        if ($info->IdData == 0)
        {
            $sql = "INSERT INTO jbsfina.autotransdata 
                       SET idautotrans = $idAutoTrans, idpenerimaan = $info->IdPenerimaan, 
                           besar = $info->Besar, aktif = $info->Aktif, urutan = $info->Urutan, 
                           keterangan = '$keterangan'";
            QueryDbTrans($sql, $success);
        }
        else
        {
            $sql = "UPDATE jbsfina.autotransdata
                       SET besar = $info->Besar, aktif = $info->Aktif, 
                           urutan = $info->Urutan, keterangan = '$keterangan'
                     WHERE replid = $info->IdData";
            QueryDbTrans($sql, $success);
        }
    }

}

if ($success)
{
    CommitTrans();
    echo "<script>";
    echo "window.opener.refreshPage();";
    echo "window.close();";
    echo "</script>";
}
else
{
    echo "Gagal menyimpan data: ROLLBACK";
    RollbackTrans();
}

CloseDb();
?>