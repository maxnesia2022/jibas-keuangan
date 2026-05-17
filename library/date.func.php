<?php
 ?>
<?php
function GetMaxDay($year, $month)
{
    switch ($month)
    {
        case 1:
        case 3:
        case 5:
        case 7:
        case 8:
        case 10:
        case 12:
            $nday = 31;
            break;
        case 2:
            $nday = $year % 4 == 0 ? 29 : 28;
            break;
        default:
            $nday = 30;
            break;
    }

    return $nday;
}

function InaMonthName($month)
{
    switch ($month)
    {
        case 1:
            return "Januari";
        case 2:
            return "Februari";
        case 3:
            return "Maret";
        case 4:
            return "April";
        case 5:
            return "Mei";
        case 6:
            return "Juni";
        case 7:
            return "Juli";
        case 8:
            return "Agustus";
        case 9:
            return "September";
        case 10:
            return "Oktober";
        case 11:
            return "Nopember";
        case 12:
            return "Desember";
        default:
            return "";
    }
}

function LongDateInaFormat($tahun, $bulan, $tanggal)
{
    $result = str_pad($tanggal, 2, "0", STR_PAD_LEFT);
    $result = $result . " " . InaMonthName($bulan);
    $result = $result . " " . $tahun;

    return $result;
}

function FormatMySqlDate($date)
{
    $temp = explode("-", $date);
    if (count($temp) != 3)
        return $date;

    $result = str_pad($temp[2], 2, "0", STR_PAD_LEFT);
    $result = $result . " " . InaMonthName($temp[1]);
    $result = $result . " " . $temp[0];

    return $result;

}
?>
