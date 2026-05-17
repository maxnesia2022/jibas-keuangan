<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.onfunc.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onpage.php');
require_once('../library/departemen.php');
require_once('../library/msg.php');
require_once('../util/peek.php');
require_once('../include/errorhandler.php');
require_once('multitrans2.content.paymentinfo.func.php');

OpenDb();
try
{
    $jenis = $_REQUEST['jenis'];
    $departemen = $_REQUEST['departemen'];
    $noid = $_REQUEST['noid'];
    $idtahunbuku = $_REQUEST['idtahunbuku'];
    $kelompok = $_REQUEST['kelompok'];
    $idpayment = $_REQUEST['idpayment'];
    
    if ($jenis == "JTT")
        InfoWjbSiswa();
    elseif ($jenis == "SKR")
        InfoSkrSiswa();
    elseif ($jenis == "CSWJB")
        InfoWjbCalonSiswa();
    elseif ($jenis == "CSSKR")
        InfoSkrCalonSiswa();
    
    CloseDb();
    http_response_code(200);
}
catch(DbException $dbe)
{
    CloseDb();
    
    http_response_code(500);
    echo $dbe->getMessage();
}
catch(Exception $e)
{
    CloseDb();
    
    http_response_code(500);
    echo $e->getMessage();
}
?>