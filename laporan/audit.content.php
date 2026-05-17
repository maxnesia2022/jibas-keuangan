<?php
 ?>
<?php
require_once ("../library/qsbuilder.php");

$qsb = new QsBuilder();
?>
<frameset border="0" cols="25%,*" frameborder="1">
    <frame name="siswa" src="audit.jenis.php?<?=$qsb->CreateQsFromPageRequest()?>" scrolling="auto" style="border-right: 1px solid #999;"/>
    <frame name="content" src="blank.php" scrolling="auto" />
</frameset><noframes></noframes>