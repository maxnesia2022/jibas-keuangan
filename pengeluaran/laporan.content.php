<?php
 ?>
<?php
require_once ("../library/qsbuilder.php");

$qsb = new QsBuilder();
$qs = $qsb->CreateQsFromPageRequest();
?>
<frameset cols="30%,*" frameborder="yes" border="0" framespacing="0" frameborder="0">
    <frame name="pilih" src="laporan.rekap.php?<?=$qs?>" scrolling="auto" noresize="noresize" style="border-right:1px solid #999;" />
    <frame name="content" src="blank.php" scrolling="auto" />
</frameset>