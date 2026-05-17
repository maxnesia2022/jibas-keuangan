<?php
 ?>
<?php
if (!IsColumnExist($db, "jbsfina", "paymenttrans", "lokasidana"))
{
    $sql = "ALTER TABLE `jbsfina`.`paymenttrans`
              ADD COLUMN `lokasidana` VARCHAR(20) CHARACTER SET 'utf8' COLLATE 'utf8_general_ci' NULL AFTER `idtabunganp`";
    ExecIgnore($db, $sql);

    $sql = "ALTER TABLE `jbsfina`.`paymenttrans`
              ADD INDEX `IX_paymenttrans_lokasidana` (`lokasidana` ASC)";
    ExecIgnore($db, $sql);

    $sql = "ALTER TABLE `jbsfina`.`paymenttrans`
              ADD CONSTRAINT `FK_paymenttrans_lokasidana`
                  FOREIGN KEY (`lokasidana`)
                  REFERENCES `jbsfina`.`lokasidana` (`kode`)
                  ON DELETE RESTRICT
                  ON UPDATE CASCADE";
    ExecIgnore($db, $sql);
}
?>