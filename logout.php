<?php
 ?>
<?php
require_once ("include/sessioninfo.php");

foreach ($_SESSION as $k => $v)
{
    unset($_SESSION[$k]);
}
echo json_encode([1, "LOGOUT"]);
?>