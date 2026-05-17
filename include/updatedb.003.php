<?php
 ?>
<?php
if (!IsTableExist($db, "jbsfina", "lokasidanamutasi"))
{
    $sql = "CREATE TABLE  `jbsfina`.`lokasidanamutasi` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `tanggal` datetime NOT NULL,
                `petugas` varchar(100) NOT NULL,
                `saldo` decimal(15,0) NOT NULL,
                `idtabungan` int(11) NOT NULL,
                `kelompok` varchar(10) NOT NULL,
                `lokasiasal` varchar(20) DEFAULT NULL,
                `lokasitujuan` varchar(20) NOT NULL,
                `stidlist` text NOT NULL,
                `keterangan` varchar(255) DEFAULT NULL,
                `alasan` varchar(255) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `FK_lokasidanamutasi_lokasi_asal_idx` (`lokasiasal`),
                KEY `FK_lokasidanamutasi_lokasi_tujuan_idx` (`lokasitujuan`),
                CONSTRAINT `FK_lokasidanamutasi_lokasi_asal` FOREIGN KEY (`lokasiasal`) REFERENCES `lokasidana` (`kode`) ON UPDATE CASCADE,
                CONSTRAINT `FK_lokasidanamutasi_lokasi_tujuan` FOREIGN KEY (`lokasitujuan`) REFERENCES `lokasidana` (`kode`) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";
    ExecIgnore($db, $sql);
}
?>