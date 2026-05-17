<?php
 ?>
<?php
require_once ("../library/qsbuilder.php");

$qsb = new QsBuilder();
?>
<frameset rows="80,*" frameborder="yes" border="0" framespacing="0" frameborder="0">
    <frame name="header" src="laporanlokasi.header.php?<?= $qsb->CreateQsFromPageRequest() ?>" scrolling="no" noresize="noresize"  style="border-bottom:1px solid #999;"/>
    <frame name="content" src="blank.php" scrolling="yes" />
</frameset><noframes></noframes>
