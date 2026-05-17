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
require_once('bayartunggak.header.func.php');

$op = $_REQUEST["op"];
if ($op == "tahunbuku")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = $_REQUEST["departemen"];
        ShowPrevAccYear($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kqnm7");
    }
    finally
    {
        $db->Close();
    }
}
else if ($op == "penerimaan")
{
    $db = new Db();
    try
    {
        $db->Open();

        $departemen = $_REQUEST["departemen"];
        $idkategori = $_REQUEST["kategori"];
        ShowSelectJenisPenerimaan($db);
    }
    catch (Exception $ex)
    {
        echo Msg::InfoError($ex->getMessage(), "kb08d");
    }
    finally
    {
        $db->Close();
    }
}
?>