<?php

class Database
{

    private $_conn;

    public function connection()
    {
        return $this->_conn = new PDO("mysql:host=localhost;dbname=pdo", "root", "");
    }

    public function insert($tableName, $data = array())
    {
        $columns = implode(',', array_keys($data));
        $setQm = "";
        $i = 1;
        foreach ($data as $key => $value) {
            $setQm .= "?";
            if ($i < count($data)) {
                $setQm .= ",";
            }
            $i++;
        }
        $sql = "INSERT INTO {$tableName}($columns)VALUES($setQm)";
        $stmt = $this->_conn->prepare($sql);
        try {
            $stmt->execute(array_values($data));
            return $this->_conn->lastInsertId();
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }
}
$obj = new Database();
$obj->connection();

if (!empty($_POST)) {
    $obj->insert('news', $_POST);
}

?>

<form action="" method="post">
    Title: <input type="text" name="title"> <br><br>
    Desc <input type="text" name="description"> <br><br>
    <button>Add</button>
</form>