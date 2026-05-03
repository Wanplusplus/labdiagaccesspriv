<?php
include_once "../models/laboratoryassays.model.php";
include_once "../controllers/laboratoryassays.controller.php";

$nextCode = ControllerLaboratoryAssays::ctrGetNextCode();
echo $nextCode;
?>