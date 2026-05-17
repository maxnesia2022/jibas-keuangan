<?php
 ?>
<?php
$idtahunbuku = $_REQUEST['idtahunbuku'];
$idkategori = $_REQUEST['idkategori'];
$idpenerimaan = $_REQUEST['idpenerimaan'];
$departemen = $_REQUEST['departemen'];
?>
<frameset border="0" cols="25%,*" frameborder="1">
    <frame name="siswa" src="pembayaran.userlist.php?idtahunbuku=<?=$idtahunbuku?>&idkategori=<?=$idkategori?>&idpenerimaan=<?=$idpenerimaan?>&departemen=<?=$departemen?>" scrolling="auto" style="border-right: 1px solid #999;"/>
    <frame name="content" src="blank.php" scrolling="auto" />
</frameset><noframes></noframes>