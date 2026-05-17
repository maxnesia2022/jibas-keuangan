<?php
 ?>
<?php
$kategori = isset($_REQUEST["kategori"]) ? $_REQUEST["kategori"] : "ALL";
$subKategori = isset($_REQUEST["subkategori"]) ? $_REQUEST["subkategori"] : "ALL";
?>
<script language="JavaScript">
    function acceptRekAkunDialog(kategori, subKategori, kodeRek, namaRek)
    {
        opener.acceptRekAkunDialog(kategori, subKategori, kodeRek, namaRek);
        window.close();
    }
</script>
<frameset rows="50,*" border="0">
    <frame name="header" src="select.rekakun.dialog.header.php?kategori=<?=$kategori?>&subkategori=<?=$subKategori?>" scrolling="no" noresize="noresize"  style="border:1px; border-bottom-color:#000000; border-bottom-style:solid"/>
    <frame name="content" src="blank.php" scrolling="yes" />
</frameset><noframes></noframes>
