<?php 
    include('database.php');
    class DBquery extends Database{
        function insert($table,$tableData){
            $tableData['password']= md5($tableData['password']) ;
            $key = implode(',',array_keys($tableData));
            $key = $key . ',images';
        
            $values = implode("','",array_values($tableData));
            
            
            $imagename='';
            if (!empty($_FILES['images']['name'])) {   
                $imagename=$_FILES['images']['name'];
                $tmp=$_FILES['images']['tmp_name'];
                $path="upload/";
                move_uploaded_file($tmp,$path.$imagename);
            }
            $values = $values. "','".$imagename;
            
            $sql = "INSERT INTO $table ($key)  VALUES ('$values') ";
            
            $result = $this->connection->query($sql);
            if($result){
                echo "Inserted successfully";
                header("Location:display.php");
            }
        }

        function imageUpload($image){
            
        }

        function display($usertable){
            $displayQuery="SELECT * FROM $usertable";
            $result=$this->connection->query($displayQuery);
            if($result->num_rows>0){
                while($row = $result->fetch_assoc()){
                    $data[]=$row;
                }
                return $data;
            
            }else{
                "No data found";
            }
        }
        function delete($usertable,$id){
            $deleteQuery="DELETE FROM $usertable  WHERE uid=$id";
            $result=$this->connection->query($deleteQuery);
            if($result){
               echo "Deleted Successfully";
               
            }else{
                echo "Error deleting";
            }
        }
        function update($table,$tableData,$id){
            $keys = array_keys($tableData);
            $values = array_values($tableData);
            $uid = $id;
            for ($i=0; $i < count($keys) ; $i++) { 
                $data[]="$keys[$i]='$values[$i]'";
                
            }
            $string = implode(",",$data);
            
            //name='name',email='email',phone='phone',gender='gender'
            $sql = "UPDATE $table SET $string WHERE uid=$uid ";
            // echo $sql;
            $result = $this->connection->query($sql);
            if($result){
                echo "Updated data successfully";
                header("Location:display.php");
            }else{
                echo "error";
            }
        }

    }
?>