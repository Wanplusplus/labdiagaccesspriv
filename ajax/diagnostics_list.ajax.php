<?php
require_once "../controllers/diagnostics.controller.php";

// Placeholder - to be implemented
$answer = (new ControllerDiagnostics)->ctrDiagnosticsList();

echo json_encode($answer);
?>