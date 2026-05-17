<?php
 ?>
<?php
function NamaJurnal($sumber)
{
    $namaJurnal = "";

    switch($sumber)
    {
        case 'jurnalumum':
            $namaJurnal = "Jurnal Umum"; break;
        case 'penerimaanjtt':
            $namaJurnal = "Penerimaan Iuran Wajib Siswa"; break;
        case 'penerimaaniuran':
            $namaJurnal = "Penerimaan Iuran Sukarela Siswa"; break;
        case 'penerimaanlain':
            $namaJurnal = "Penerimaan Lain-Lain"; break;
        case 'pengeluaran':
            $namaJurnal = "Pengeluaran"; break;
        case 'penerimaanjttcalon':
            $namaJurnal = "Penerimaan Iuran Wajib Calon Siswa"; break;
        case 'penerimaaniurancalon':
            $namaJurnal = "Penerimaan Iuran Sukarela Calon Siswa"; break;
    }

    return $namaJurnal;
}
?>