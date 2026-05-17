<?php
 ?>
<?php
function IsColumnExist($db, $dbName, $tableName, $columnName)
{
    try
    {
        $sql = "SELECT COUNT(*) 
                  FROM information_schema.COLUMNS 
                 WHERE TABLE_SCHEMA = '$dbName' 
                   AND TABLE_NAME = '$tableName'
                   AND COLUMN_NAME = '$columnName'";
        $nData = $db->FetchSingle($sql, 0);
        //Peek::Show($sql, $nData);
        return $nData > 0;
    }
    catch (Exception $ex)
    {
        //Peek::Show($ex->getMessage());
        return false;
    }
}

function IsTableExist($db, $dbName, $tableName)
{
    try
    {
        $sql = "SELECT COUNT(*) 
                  FROM information_schema.TABLES 
                 WHERE TABLE_SCHEMA = '$dbName' 
                   AND TABLE_NAME = '$tableName'";
        $nData = $db->FetchSingle($sql, 0);
        //Peek::Show($sql, $nData);
        return $nData > 0;
    }
    catch (Exception $ex)
    {
        //Peek::Show($ex->getMessage());
        return false;
    }
}

function IsTriggerExist($db, $dbName, $tableName, $triggerName)
{
    try
    {
        $sql = "SELECT COUNT(trigger_name)
                  FROM information_schema.triggers
                 WHERE trigger_schema = '$dbName'
                   AND trigger_name = '$triggerName'
                   AND event_object_table = '$tableName'";
        $nData = $db->FetchSingle($sql, 0);
        //Peek::Show($sql, $nData);
        return $nData > 0;
    }
    catch (Exception $ex)
    {
        //Peek::Show($ex->getMessage());
        return false;
    }
}

function IsIndexExist($db, $dbName, $tableName, $indexName)
{
    try
    {
        $sql = "SELECT COUNT(index_name)
                  FROM information_schema.statistics
                 WHERE table_schema = '$dbName'
                   AND table_name = '$tableName'
                   AND index_name = '$indexName'";
        $nData = $db->FetchSingle($sql, 0);
        //Peek::Show($sql, $nData);
        return $nData > 0;
    }
    catch (Exception $ex)
    {
        //Peek::Show($ex->getMessage());
        return false;
    }
}

function ExecIgnore($db, $sql)
{
    try
    {
        $res = $db->QueryDb($sql);
        //Peek::Show("DONE", $sql);
        return $res;
    }
    catch (Exception $ex)
    {
        //Peek::Show("ERROR", $sql);
        //Peek::Show($ex->getMessage());
        return null;
    }
}
?>
