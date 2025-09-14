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
                        <a class="nav-link" href="view_office_employees.php">Office-Employees</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <h1>New Office Employees</h1>
                <form method="POST" action="controller_officeemployee.php" class="row g-3">
                    <div class="col-12">
                        <label class="visually-hidden" for="autoSizingSelect">Preference</label>
                        <select class="form-select" name="employee_id" id="autoSizingSelect">
                            <?php
                            $counter = 0;
                            $allEmployees = getAllEmployees();
                            foreach ($allEmployees as $index => $employee) {
                            ?>
                                <option value="<?=$index?>"><?=$employee->name?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="visually-hidden" for="autoSizingSelect">Preference</label>
                        <select class="form-select" name="office_id" id="autoSizingSelect">
                            <?php
                            $counter = 0;
                            $allOffices = getAllOffices();
                            foreach ($allOffices as $index => $office) {
                            ?>
                                <option value="<?=$index?>"><?=$office->name?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <button name="button_add" type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>

</html>