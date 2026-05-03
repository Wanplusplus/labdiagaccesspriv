<?php
require_once "../controllers/laboratoryassays.controller.php";
require_once "../models/laboratoryassays.model.php";

class labassaysList{ 
   public function displayLabAssaysList(){
     $answer = (new ControllerLaboratoryAssays)->ctrLabAssaysList();
     echo json_encode($answer);
   }
}

$labassays_info = new labassaysList();
$labassays_info -> displayLabAssaysList();
?>
