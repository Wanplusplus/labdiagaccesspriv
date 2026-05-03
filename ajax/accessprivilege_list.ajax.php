<?php
require_once "../controllers/accessprivilege.controller.php";
require_once "../models/accessprivilege.model.php";

$answer = (new ControllerAccessPrivilege)->ctrAccessPrivilegeList();

echo json_encode($answer);
?>