<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/imageresizer.php');
require_once('../library/msg.php');
require_once('../library/logger.php');
require_once('../util/peek.php');
require_once('barang.dialog.func.php');

$op = $_REQUEST["op"];
if ($op == "simpanbarang")
{
    $id = $_REQUEST["id"];
    if ($id == 0)
        echo SimpanBarangBaru();
    else
        echo SimpanBarangEdit();
}
?>