<?php
 ?>
<?php
class QsBuilder
{
    private $lsQs = array();

    public function Add($key, $value)
    {
        $this->lsQs[] = array($key, urlencode($value));
    }

    public function CreateQsFromPageRequest()
    {
        foreach($_REQUEST as $key => $value)
        {
            $this->lsQs[] = array($key, urlencode($value));
        }

        return $this->CreateQs();
    }

    public function CreateQs()
    {
        $qs = "";

        $n = count($this->lsQs);
        for($i = 0; $i < $n; $i++)
        {
            $item = $this->lsQs[$i];
            $key = $item[0];
            $value = $item[1];

            if ($qs != "") $qs .= "&";
            $qs .= "$key=$value";
        }

        return $qs;
    }
}
?>