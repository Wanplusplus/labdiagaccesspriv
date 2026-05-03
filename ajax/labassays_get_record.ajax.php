<?php
require_once "../controllers/laboratoryassays.controller.php";
require_once "../models/laboratoryassays.model.php";

if (isset($_POST["code"])) {
    $code = $_POST["code"];
    $answer = (new ControllerLaboratoryAssays)->ctrGetLabAssaysByCode($code);
    echo json_encode($answer);
}
?>
