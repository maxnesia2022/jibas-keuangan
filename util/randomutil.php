<?php
 ?>
<?php
class RandomUtil
{
    public static function RandStr($length)
    {
        $dict = "abcdefghijklmnopqrstuvwxyz0123456789";
        return RandomUtil::Generate($dict, $length);
    }

    public static function RandInt($length)
    {
        $dict = "0123456789";
        return RandomUtil::Generate($dict, $length);
    }

    private static function Generate($dict, $length)
    {
        $dictLen = strlen($dict);

        $result = "";
        for($i = 0; $i < $length; $i++)
        {
            $result .= $dict[rand(0, $dictLen - 1)];
        }

        return $result;
    }
}
?>