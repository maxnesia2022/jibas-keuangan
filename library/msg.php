<?php
 ?>
<?php
class Msg
{
    public static function InfoError($message, $code)
    {
        return "ERROR: $message /$code";
    }

    public static function Warning($message, $code)
    {
        return "PERINGATAN: $message /$code";
    }
}
?>