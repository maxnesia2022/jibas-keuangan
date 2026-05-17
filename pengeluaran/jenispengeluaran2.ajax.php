<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/common.func.php');
require_once('../include/config.php');
require_once('../library/logger.php');
require_once('../include/db.onfunc.php');
require_once('jenispengeluaran2.func.php');

$op = $_REQUEST["op"];
if ($op == "changeaktif")
{
    echo ChangeAktif();
}
else if ($op == "hapus")
{
    echo HapusJenisPengeluaran();
}

?>