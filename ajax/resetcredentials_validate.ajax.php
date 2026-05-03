<?php
require_once "../controllers/userrights.controller.php";
require_once "../models/userrights.model.php";

class ResetCredentials {
    public function validateUser() {
        // CHANGED: Match the 'name' attributes from your HTML
        $username = $_POST["currentuser"] ?? ""; 
        $password = $_POST["currentpass"] ?? ""; 
        
        if(empty($username) || empty($password)) {
            echo json_encode(["success" => false, "message" => "All fields are required"]);
            return;
        }
        
        $answer = (new ModelUserRights)->mdlValidateUser($username, $password);
        if($answer) {
            echo json_encode(["success" => true, "message" => "User validated"]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid login credentials"]);
        }
    }
    
    public function resetCredentials() {
        // CHANGED: 'oldUsername' usually comes from the first validation field 
        // 'newUsername' and 'newPassword' match the names in your second section
        $oldUsername = $_POST["currentuser"]; 
        $newUsername = $_POST["newuser"];
        $newPassword = $_POST["newpass"];
        
        $answer = (new ModelUserRights)->mdlResetCredentials($newUsername, $newPassword, $oldUsername);
        echo $answer ? "ok" : "error";
    }
}

$reset = new ResetCredentials();

// The "action" key should be sent by your JavaScript data object
if(isset($_POST["action"])) {
    if($_POST["action"] == "validate") {
        $reset->validateUser();
    } elseif($_POST["action"] == "reset") {
        $reset->resetCredentials();
    }
}
?>