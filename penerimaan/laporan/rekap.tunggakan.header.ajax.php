<?php
 ?>
<?php
require_once('../../include/sessioninfo.php');
require_once('../../include/sessionchecker.onfunc.php');
require_once('../../library/common.func.php');
require_once('../../include/config.php');
require_once('../../include/db.onfunc.php');
require_once('../../library/departemen.php');
require_once('../../library/msg.php');
require_once('../../util/peek.php');
require_once('../../include/errorhandler.php');
require_once('rekap.tunggakan.header.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchtingkat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectTingkatRekapTunggakan($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kxu22");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "fetchkelas")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idTingkat = RequestData("idtingkat", "");
        $idKelas = "";
        ShowSelectKelasRekapTunggakan($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k2c53");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "fetchtahunbuku")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectTahunBukuRekapTunggakan($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "keknz");
    }
    finally
    {
        $db->Close();
    }
}
?>