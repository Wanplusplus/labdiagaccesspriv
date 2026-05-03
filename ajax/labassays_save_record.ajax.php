<?php
require_once "../controllers/laboratoryassays.controller.php";
require_once "../models/laboratoryassays.model.php";

class labassaysClinic{
  public $trans_type; 
  public $code;
  public $abbreviation;
  public $description;
  public $category;
  public $type;
  public $result;
  public $specimen;
  public $unit;
  public $price;
  public $remarks;

  public function saveLabAssays(){
    $trans_type = $this->trans_type;
    $code = $this->code;
    $abbreviation = $this->abbreviation;
    $description = $this->description;
    $category = $this->category;
    $type = $this->type;
    $result = $this->result;
    $specimen = $this->specimen;
    $unit = $this->unit;
    $price = $this->price;
    $remarks = $this->remarks;

    $data = array("code"=>$code,
                  "abbreviation"=>$abbreviation,
                  "description"=>$description,
                  "category"=>$category,
                  "type"=>$type,
                  "result"=>$result,
                  "specimen"=>$specimen,
                  "unit"=>$unit,
                  "price"=>$price,
                  "remarks"=>$remarks);

    if ($trans_type == 'New'){
      $answer = (new ControllerLaboratoryAssays)->ctrSaveLabAssays($data);
      echo $answer;
    } else if ($trans_type == 'Edit'){
      $answer = (new ControllerLaboratoryAssays)->ctrEditLabAssays($data);
      echo $answer;
    }
  }
}

$labassay = new labassaysClinic();
$labassay->trans_type = $_POST["trans_type"];
$labassay->code = $_POST["code"];
$labassay->abbreviation = $_POST["abbreviation"];
$labassay->description = $_POST["description"];
$labassay->category = $_POST["category"];
$labassay->type = $_POST["type"];
$labassay->result = $_POST["result"];
$labassay->specimen = $_POST["specimen"];
$labassay->unit = $_POST["unit"];
$labassay->price = (int)$_POST["price"];
$labassay->remarks = $_POST["remarks"];

$labassay->saveLabAssays();
?>
