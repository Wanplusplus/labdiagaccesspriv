<?php
require_once "../controllers/accessprivilege.controller.php";
require_once "../models/accessprivilege.model.php";

$empid = $_POST["empid"];

$answer = (new ControllerAccessPrivilege)->ctrGetAccessPrivilegeByEmpid($empid);

echo json_encode($answer);
?>