<?php 
    require("controller_employee.php");
    if (isset($_GET['updateID'])) {
        $employee_id = $_GET['updateID'];
        $employee = getEmployeeWithIndex($employee_id);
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
                <h1>Update Member</h1>
                <form method="POST" action="controller_employee.php" class="row g-3">
                    <form method="POST" action="controller_employee.php" class="row g-3">
                    <div class="col-12">
                        <label for="inputName" class="form-label">Name</label>
                        <input type="text" class="form-control" name="inputName" placeholder="Enter your name" value="<?=$employee->name?>">
                    </div>
                    <div class="col-12">
                        <label for="inputPosition" class="form-label">Position</label>
                        <input type="text" class="form-control" name="inputPosition" placeholder="Enter your position" value="<?=$employee->position?>">
                    </div>
                    <div class="col-12">
                        <label for="inputAge" class="form-label">Age</label>
                        <input type="number" class="form-control" name="inputAge" placeholder="Enter your age" value="<?=$employee->age?>">
                    </div>
                    <input type="hidden" name="employee_id" value="<?=$employee_id?>">
                    <div class="col-12">
                        <button name="button_update" type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>

</html>