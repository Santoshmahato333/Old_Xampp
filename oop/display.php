<?php 
    include('query.php');
    $query= new DBquery();
    if(isset($_GET['id'])){
        $query->delete("users",$_GET['id']);
    }

?>
<table width="100%"  border="1">
    <thead>
        <tr>
            <th>Sn.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Images</th>
            <th>Roles</th>
        </tr>
    </thead>
    <tbody>
        <?php    $users=$query->display("users");
                $counter=0;
                 foreach($users as $user):?>
        <tr>
            <td><?=++$counter?></td>
            <td><?=$user['name']?></td>
            <td><?=$user['email']?></td>
            <td><?=$user['password']?></td>
            <td><?=$user['gender']?></td>
            <td><?=$user['phone']?></td>
            <td>
                <?=$user['images']?>
                <img src="upload/<?= $user['images']?>" width='80' alt="">
            </td>
            <td>
                <a href="update.php?id=<?=$user['uid']?>">Update</a>
                <a href="display.php?id=<?=$user['uid']?>">>Delete</a>
            </td>
        </tr>
        <?php  endforeach ;?>
    </tbody>
</table>

