<?php
 ?>
<?php
function GantiPassword()
{
    $db = new Db();
    try
    {
        $db->Open();
        $db->BeginTrans();

        $nip = RequestData("nip", "");
        $login = strtolower(RequestData("login", ""));
        $passwordlama = RequestData("passwordlama", "");
        $passwordbaru = RequestData("passwordbaru", "");
        $konfirmasi = RequestData("konfirmasi", "");

        if ($login == "" || $passwordlama == "" || $passwordbaru == "" || $konfirmasi == "")
            return json_encode([-1, "Invalid Data /kc4m8"]);

        if ($passwordbaru != $konfirmasi)
            return json_encode([-1, "Invalid Data /kaj5m"]);

        if ($login == "landlord")
        {
            $sql = "SELECT COUNT(replid)
                      FROM jbsuser.landlord
                     WHERE password = md5('$passwordlama')";
            $nData = $db->FetchSingle($sql, 0);
            if ($nData == 0)
                return json_encode([-1, "Password lama tidak sesuai"]);

            $sql = "UPDATE jbsuser.landlord 
                       SET password = md5('$passwordbaru')";
            $db->QueryDb($sql);
        }
        else
        {
            $sql = "SELECT COUNT(replid) 
                      FROM jbsuser.login 
                     WHERE password = md5('$passwordlama') 
                       AND login = '$nip'";
            $nData = $db->FetchSingle($sql, 0);
            if ($nData == 0)
                return json_encode([-1, "Password lama tidak sesuai"]);

            $sql = "UPDATE jbsuser.login 
                       SET password = md5('$passwordbaru') 
                     WHERE login = '$nip'";
            $db->QueryDb($sql);
        }

        $db->CommitTrans();

        return json_encode([1, "OK"]);
    }
    catch (Exception $ex)
    {
        $db->RollbackTrans();

        return json_encode([-99, Msg::InfoError($ex->getMessage(), "kfc52")]);
    }
    finally
    {
        $db->Close();
    }
}
?>
