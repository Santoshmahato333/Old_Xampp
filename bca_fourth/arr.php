<?php

// $users=['ram','hari','laxmi'];
// foreach($users as $user) { 
//     print('my name is santosh'+$user);
//  }

// $users=[
//     ['ram','sita','gita','hari'],
//     ['laxmi','gopal','madan','kavita']
// ];
// for($i= 0;$i<count($users);$i++){
//     for($j= 0;$j<count($users[$i]);$j++){
//         echo ("my name is " . $users[$i][$j]."<br>");
    
// }}

$users=[
    "name"=> "ram",
    "age"=> "20"
];
// echo $users["name"];
foreach ($users as $key => $user) {
echo $key .  " = "  . $user ."<br>" ;
}

?>