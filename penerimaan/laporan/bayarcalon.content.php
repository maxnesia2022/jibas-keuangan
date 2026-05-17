<?php
 ?>
<?php
$departemen = $_REQUEST['departemen'];
$tanggal1 = $_REQUEST['tanggal1'];
$tanggal2 = $_REQUEST['tanggal2'];
?>
<frameset border="0" cols="25%,*" frameborder="1">
    <frame name="calon" src="bayarcalon.userlist.php?departemen=<?=$departemen?>&tanggal1=<?=$tanggal1?>&tanggal2=<?=$tanggal2?>" scrolling="auto" style="border-right: 1px solid #999;"/>
    <frame name="content" src="blank.php" scrolling="auto" />
</frameset><noframes></noframes>