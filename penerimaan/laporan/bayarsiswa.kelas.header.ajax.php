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
require_once('bayarsiswa.kelas.header.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchtingkat")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        ShowSelectTingkatLapBayarSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "k53wd");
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
        ShowSelectKelasLapBayarSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "krjnp");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "fetchpenerimaan")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = RequestData("departemen", "");
        $idKategori = RequestData("idkategori", "");
        ShowSelectPenerimaanLapBayarSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kzgmz");
    }
    finally
    {
        $db->Close();
    }
}
?>