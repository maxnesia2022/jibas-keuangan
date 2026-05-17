<?php
 ?>
<?php
$nRowPerPage = 10;

function DefaultFormatNotif($db)
{
    global $departemen;

    $defFormat = "Kami informasikan {NAMA} masih memiliki tunggakan sebesar {TUNGGAKAN} untuk {PEMBAYARAN} - Bag. Keuangan";

    $sql = "SELECT COUNT(replid)
              FROM jbsfina.formatsms
             WHERE departemen = '$departemen'
               AND jenis = 'SISTUNG'";
    $ndata = $db->FetchSingle($sql, 0);
    if ($ndata == 0)
    {
        $sql = "INSERT INTO jbsfina.formatsms
                   SET jenis = 'SISTUNG', departemen = '$departemen', format = '$defFormat'";
        $db->QueryDb($sql);
    }

    $sql = "SELECT format
              FROM jbsfina.formatsms
             WHERE departemen = '$departemen'
               AND jenis = 'SISTUNG'";
    $format = $db->FetchSingle($sql, $defFormat);

    return $format;
}