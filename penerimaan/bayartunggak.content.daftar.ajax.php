<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/departemen.php');
require_once('../library/msg.php');
require_once('../util/peek.php');
require_once('bayartunggak.content.daftar.func.php');

$op = $_REQUEST["op"];
if ($op == "daftarsiswa")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idpenerimaan = $_REQUEST["idpenerimaan"];
        $idtahunbuku = $_REQUEST["idtahunbuku"];
        $urut = $_REQUEST["urut"];
        $page = $_REQUEST["page"];

        ShowDaftarSiswaTable($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kvmf3");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "daftarcalon")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idpenerimaan = $_REQUEST["idpenerimaan"];
        $idtahunbuku = $_REQUEST["idtahunbuku"];
        $urut = $_REQUEST["urut"];
        $page = $_REQUEST["page"];

        ShowDaftarCalonSiswaTable($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k5qkj");
    }
    finally
    {
        $db->Close();
    }
}
?>