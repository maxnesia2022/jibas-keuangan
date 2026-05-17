<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../include/config.php');
require_once('../include/db.onfunc.php');
require_once('../library/common.func.php');
require_once('../library/msg.php');
require_once('../library/jurnal2.func.php');
require_once('tutupbuku2.func.php');

$op = $_REQUEST["op"];
if ($op == "tutupbuku1")
{
    echo ProsesTutupBuku1();
}
else if ($op == "tutupbuku2")
{
    echo ProsesTutupBuku2();
}

?>
