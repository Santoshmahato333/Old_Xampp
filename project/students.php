<?php

require_once 'header.php';

?>


<div class="row mt-3">
    <div class="col-md-12 mb-3">
        <h1>Manage Students</h1>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <form action="" method="post">
            <div class="form-group mb-3">
                <label for="name">name</label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" class="form-control">
            </div>
            <div class="form-group mb-3">
                <button class="btn btn-success">Add Students</button>
            </div>
        </form>
    </div>
    <div class="col-md-8">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>S.n</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<?php

require_once 'footer.php';

?>