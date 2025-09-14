<?php
    include("model_employee.php");
    session_start();

    // create session employeelist if not exists
    if(!isset($_SESSION['employeelist'])) {
        $_SESSION['employeelist'] = array();
    }

    function createEmployee() {
        $employee = new model_employee();
        $employee->name = $_POST["inputName"];
        $employee->position = $_POST["inputPosition"];
        $employee->age = $_POST["inputAge"];
        $employee->office_id = null;
        array_push($_SESSION['employeelist'], $employee);
    }

    function getAllEmployees() {
        return $_SESSION['employeelist'];
    }

    function deleteEmployee($employeeIndex) {
        unset($_SESSION['employeelist'][$employeeIndex]);
    }

    function getEmployeeWithIndex($employeeIndex) {
        return $_SESSION['employeelist'][$employeeIndex];
    }

    function updateEmployee($employeeID) {
        $employee = $_SESSION['employeelist'][$employeeID];
        $employee->name = $_POST["inputName"];
        $employee->position = $_POST["inputPosition"];
        $employee->age = $_POST["inputAge"];
        $employee->office_id = null;
    }

    if(isset($_POST["button_register"])) {
        createEmployee();
        header("Location: view_employee.php");
    }

    if(isset($_GET["deleteID"])) {
        deleteEmployee($_GET["deleteID"]);
        header("Location: view_employee.php");
    }

    if(isset($_POST["button_update"])) {
        updateEmployee($_POST["employee_id"]);
        header("Location: view_employee.php");
    }
?>