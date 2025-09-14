<?php
    require("controller_officeemployee.php");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Company</title>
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
                        <a class="nav-link active" href="view_officeemployees.php">Office-Employees</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <h1>Office Employees List</h1>
                <a href="view_addofficeemployee.php">
                    <button class="btn btn-primary my-3">Add Office Employees</button>
                </a>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Employee</th>
                            <th scope="col">Office</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 0;
                        $allemployee = getAllEmployees();
                        foreach ($allemployee as $index => $employee) {
                            $office = getOfficeWithID($employee->office_id);
                            if ($office != null) {
                                $counter++;
                        ?>
                        <tr>
                            <th scope="row"><?=$counter?></th>
                            <td><?=$employee->name?></td>
                            <td><?=$office->name?></td>
                            <td>
                                <a href="controller_officeemployee.php?deleteID=<?=$index?>">
                                    <button class="btn btn-danger">Delete</button>
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>