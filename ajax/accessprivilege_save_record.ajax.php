<?php
require_once "../controllers/accessprivilege.controller.php";
require_once "../models/accessprivilege.model.php";

class accessprivilegeSave{
  public $trans_type;
  public $empid;
  public $usertype;
  public $diagnostics;
  public $clinicstaff;
  public $patientregistry;
  public $laboratoryassays;
  public $reports;
  public $accessprivilege;

  public function saveAccessPrivilege(){
    $trans_type = $this->trans_type;
    $empid = $this->empid;
    $usertype = $this->usertype;
    $diagnostics = $this->diagnostics;
    $clinicstaff = $this->clinicstaff;
    $patientregistry = $this->patientregistry;
    $laboratoryassays = $this->laboratoryassays;
    $reports = $this->reports;
    $accessprivilege = $this->accessprivilege;

    $data = array(
      "empid" => $empid,
      "usertype" => $usertype,
      "diagnostics" => $diagnostics,
      "clinicstaff" => $clinicstaff,
      "patientregistry" => $patientregistry,
      "laboratoryassays" => $laboratoryassays,
      "reports" => $reports,
      "accessprivilege" => $accessprivilege
    );

    if ($trans_type == 'New'){
      // Check if empid already has access privileges
      $check = (new ControllerAccessPrivilege)->ctrGetAccessPrivilegeByEmpid($empid);
      if($check){
        echo 'existing';
      }else{
        $answer = (new ControllerAccessPrivilege)->ctrSaveAccessPrivilege($data);
        if(is_array($answer)){
          echo json_encode($answer);
        } else {
          echo $answer;
        }
      }
    } else if ($trans_type == 'Edit'){
      $answer = (new ControllerAccessPrivilege)->ctrEditAccessPrivilege($data);
      echo $answer;
    }
  }
}

$accessPriv = new accessprivilegeSave();
$accessPriv->trans_type = $_POST["trans_type"];
$accessPriv->empid = $_POST["empid"];
$accessPriv->usertype = $_POST["usertype"];
$accessPriv->diagnostics = $_POST["diagnostics"];
$accessPriv->clinicstaff = $_POST["clinicstaff"];
$accessPriv->patientregistry = $_POST["patientregistry"];
$accessPriv->laboratoryassays = $_POST["laboratoryassays"];
$accessPriv->reports = $_POST["reports"];
$accessPriv->accessprivilege = $_POST["accessprivilege"];

$accessPriv->saveAccessPrivilege();
?>