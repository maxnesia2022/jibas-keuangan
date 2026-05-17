<?php
 ?>
<?php
require_once('../include/sessioninfo.php');
require_once('../include/sessionchecker.php');
require_once('../library/qsbuilder.php');

$qsb = new QsBuilder();
?>
<frameset border="0" cols="31%,*" frameborder="1">
    <frame name="siswa" src="bayartunggak.content.daftar.php?<?=$qsb->CreateQsFromPageRequest()?>" scrolling="auto"
           style="border:1px; border-right-color:#ddd; border-right-style:solid"/>
    <frame name="bayar" src="blank.php" scrolling="auto" />
</frameset><noframes></noframes>