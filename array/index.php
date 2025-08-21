<?php
// $fruits=['apple','banana','orange'];
// print_r($fruits[0]);
$person=[
    'name'=>'santosh',
    'age'=>'21',
    'occupation'=>'student'
];
foreach($person as $key=> $value){
    echo $key .':'. $value . '<br>';
}
$students = [
    ['name' => 'John', 'age' => 20, 'grade' => 'A'],
    ['name' => 'Jane', 'age' => 19, 'grade' => 'B'],
    ['name' => 'Alex', 'age' => 21, 'grade' => 'A+']
];
foreach ($students as $student){
   echo $student['name'] ;//. ',Age: ' . $student['age'] . ', Grade: ' . $student['grade'] . '<br>';
}
$data = [1, 2, 3, 4, 5,'a','b'];
$checksum = md5(implode('', $data));
print_r($checksum);
class Moblie{
    var $model;
    function Display($number){
        global $model;
        $model=$number;
        echo "model number is: $model "<br>;
    }
}
$iphone=new Moblie;
$iphone->Display('1a2b');
$laptop=new Moblie;
$laptop->Display('asus');
?>
