<?php
require_once "../controllers/diagnostics.controller.php";

class diagnosticsSave{
  public $trans_type; 

  public function saveDiagnostics(){
    $trans_type = $this->trans_type;

    // Placeholder - to be implemented
    if ($trans_type == 'New'){
      // $answer = (new ControllerDiagnostics)->ctrSaveDiagnostics($data);
      echo 'placeholder';
    } else if ($trans_type == 'Edit'){
      // $answer = (new ControllerDiagnostics)->ctrEditDiagnostics($data);
      echo 'placeholder';
    }
  }
}

$diagnostics = new diagnosticsSave();
$diagnostics->trans_type = $_POST["trans_type"];

$diagnostics->saveDiagnostics();
?>