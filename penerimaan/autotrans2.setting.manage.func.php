<?php
 ?>
<?php
class AutoTransData
{
    public $IdData = 0;
    public $IdPenerimaan = 0;
    public $Aktif = 0;
    public $Hapus = 0;
    public $Besar = 0;
    public $Urutan = 0;
    public $Keterangan = "";
}

$lsAutoTransData = array();

function AddAutoTransData($idData, $idPenerimaan, $aktif, $besar, $urutan, $keterangan)
{
    global $lsAutoTransData;

    $data = new AutoTransData();
    $data->IdData = $idData;
    $data->IdPenerimaan = $idPenerimaan;
    $data->Aktif = $aktif;
    $data->Hapus = 0;
    $data->Besar = $besar;
    $data->Urutan = $urutan;
    $data->Keterangan = $keterangan;

    $lsAutoTransData[] = $data;
}
?>