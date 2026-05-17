<?php
 ?>
<?php
require_once('include/sessioninfo.php');
require_once('include/sessionchecker.php');
require_once('include/config.php');
require_once('include/appversion.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Multiple Transactions</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="style/style.css?<?=filemtime('style/style.css')?>">
    <link rel="stylesheet" type="text/css" href="main.footer.css?<?=filemtime('main.footer.css')?>">
</head>

<body>
<div class="container">
&nbsp;&nbsp;Basis data: <?= $db_host ?>&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;Versi: <?= "$VERSION - $BUILDDATE" ?>
</div>
</body>
</html>