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
require_once('../include/errorhandler.php');
require_once('laporankelas.header.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchtingkat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectTingkatTabunganSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k79yc");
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
        ShowSelectKelasTabunganSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k1b8h");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "fetchtabungan")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectJenisTabunganSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k1b8x");
    }
    finally
    {
        $db->Close();
    }
}
?>