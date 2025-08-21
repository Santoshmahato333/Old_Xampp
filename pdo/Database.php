<?php 

class Database{
    private $_conn=null;
    private static $_instance=null;

    private function __construct(){
        $this->Connection();
    }

    private function Connection(){
        try{
            $this->_conn = new PDO("mysql:host=localhost;dbname=crud1", "root", "");
            $this->_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            echo "Connection failed: " . $e->getMessage();
        }    

    }

    public static function Instance(){
        if(!isset(self::$_instance)){
          return self::$_instance = new Database();
        }else{
            return self::$_instance;
        }

    }

    public function Insert($tableName,$data){
        $columns =implode(',',array_keys($data));
        $value =implode(',',array_values($data));
        $setKey='';
        $increment=1;
        foreach($data as $key=>$value){
            $setKey.="?";
            if($increment<count($data)){
                $setKey.=",";
            }
            $increment++;

        }     
        $sql="INSERT INTO $tableName($columns)VALUES($setKey)";
        $stmt=$this->_conn->prepare($sql);
        try{
            $stmt->execute(array_values($data));
           return $this->_conn->lastInsertId();
        }catch(PDOException $e){
            echo "Connection failed: " . $e->getMessage();
        }

    }

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $obj = Database::Instance();

    $data = array(
        'name' => isset($_POST['name']) ? $_POST['name'] : '',
        'email' => isset($_POST['email']) ? $_POST['email'] : '',
        'address' => isset($_POST['address']) ? $_POST['address'] : '',
        'phone' => isset($_POST['phone']) ? $_POST['phone'] : ''
    );

    $res = $obj->Insert("users", $data);
    echo "Last inserted ID: " . $res;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>users list</h1>
<form action=""method="post">
    <label for="name">Name:</label>
    <input type="name" name="name" id="name"><br> <br>
    <label for="email">Email</label>
    <input type="email" name="email" id="email"><br> <br>
    <label for="address">Address:</label>
    <input type="text" name="address" id="address"><br></br>
    <label for="phone">Phone:</label>
    <input type="number" name="number" id="number"><br> <br>

<button>Add data</button>
</form>
</body>
</html>
