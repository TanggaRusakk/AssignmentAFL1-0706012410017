<?php
    include("model_office.php");
    include("model_employee.php");
    session_start();

    // create session officelist if not exists
    if(!isset($_SESSION['officelist'])) {
        $_SESSION['officelist'] = array();
    }

    // create session employeelist if not exists
    if(!isset($_SESSION['employeelist'])) {
        $_SESSION['employeelist'] = array();
    }
    
    function getAllOffices() {
        return $_SESSION['officelist'];
    }

    function getAllEmployees() {
        return $_SESSION['employeelist'];
    }

    function getOfficeWithIndex($officeIndex) {
        return $_SESSION['officelist'][$officeIndex];
    }

    function getEmployeeWithIndex($employeeIndex) {
        return $_SESSION['employeelist'][$employeeIndex];
    }
    
    function deleteOfficeEmployee($employeeIndex) {
        $employee = $_SESSION['employeelist'][$employeeIndex];
        $employee->office_id = null;
    }

    function addOfficeEmployee($employeeIndex, $officeIndex) {
        $employee = $_SESSION['employeelist'][$employeeIndex];
        $office = $_SESSION['officelist'][$officeIndex];
        $employee->office_id = $office->id;
    }

    function getOfficeWithID($officeID) {
        foreach($_SESSION['officelist'] as $office) {
            if($office->id == $officeID) {
                return $office;
            }
        }
        return null;
    }

    if(isset($_POST["button_add"])) {
        addOfficeEmployee($_POST["employee_id"], $_POST["office_id"]);
        header("Location: view_officeemployee.php");
    }

    if(isset($_GET["deleteID"])) {
        deleteOfficeEmployee($_GET["deleteID"]);
        header("Location: view_officeemployee.php");
    }
?>