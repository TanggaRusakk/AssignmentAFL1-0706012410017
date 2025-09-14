<?php 
    require("controller_office.php");
    if (isset($_GET['updateID'])) {
        $office_id = $_GET['updateID'];
        $office = getOfficeWithIndex($office_id);
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Membership</title>
</head>

<body>
    <div class="container p-3">
        <div class="card text-center">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="true" href="view_employee.php">Employee</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_office.php">Office</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_office_employees.php">Office-Employees</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <h1>Update Office</h1>
                <form method="POST" action="controller_office.php" class="row g-3">
                    <div class="col-12">
                        <label for="inputName" class="form-label">Name</label>
                        <input type="text" class="form-control" name="inputName" placeholder="Enter office name" value="<?=$office->name?>">
                    </div>
                    <div class="col-12">
                        <label for="inputAddress" class="form-label">Address</label>
                        <input type="text" class="form-control" name="inputAddress" placeholder="Enter office address" value="<?=$office->address?>">
                    </div>
                    <div class="col-12">
                        <label for="inputCity" class="form-label">City</label>
                        <input type="text" class="form-control" name="inputCity" placeholder="Enter office city" value="<?=$office->city?>">
                    </div>
                    <div class="col-12">
                        <label for="inputPhone" class="form-label">Phone</label>
                        <input type="text" class="form-control" name="inputPhone" placeholder="Enter office phone" value="<?=$office->phone?>">
                    </div>
                    <input type="hidden" name="office_id" value="<?=$office_id?>">
                    </div>
                    <input type="hidden" name="office_id" value="<?=$office_id?>">
                    <div class="col-12">
                        <button name="button_update" type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>

</html>