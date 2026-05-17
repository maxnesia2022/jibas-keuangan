<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/msg.php');
require_once('../library/rupiah.php');
require_once('../util/peek.php');
require_once('../include/errorhandler.php');
require_once('laporankelas.content.func.php');

$op = $_REQUEST["op"];
if ($op == "fetchpage")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idTabungan = RequestData("idtabungan", 0);
        $urut = RequestData("urut", "s.nama");
        $page = RequestData("page", 1);
        $nisList = RequestData("nislist", "");
        $nisList = base64_decode($nisList);

        ShowDaftarTabunganSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "fetchrekap")
{
    $db = new Db();
    try
    {
        $db->Open();

        $idTabungan = RequestData("idtabungan", 0);
        $nisList = RequestData("nislist", "");
        $nisList = base64_decode($nisList);

        ShowRekapTabunganSiswa($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "");
    }
    finally
    {
        $db->Close();
    }
}