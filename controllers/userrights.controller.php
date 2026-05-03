<?php
class ControllerUserRights{
	static public function ctrUserLogin(){
		if (isset($_POST["loginUser"])) {
				$encryptpass = $_POST["loginPass"];
				$table = 'userrights';
				$item = 'username';
				$value = $_POST["loginUser"];
				$answer = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);

				if(!empty($answer) && $answer["username"] == $_POST["loginUser"] && $answer["upassword"] == $encryptpass){
							$_SESSION["loggedIn"] = "ok";
							$_SESSION["id"] = $answer["id"];
							
							$_SESSION["empid"] = $answer["empid"];
							$_SESSION["userid"] = $answer["userid"];
							$_SESSION["username"] = $answer["username"];
							$_SESSION["usertype"] = $answer["usertype"];
							$_SESSION["diagnostics"] = $answer["diagnostics"];
							$_SESSION["clinicstaff"] = $answer["clinicstaff"];
							$_SESSION["patientregistry"] = $answer["patientregistry"];
							$_SESSION["laboratoryassays"] = $answer["laboratoryassays"];
							$_SESSION["reports"] = $answer["reports"];
							$_SESSION["accessprivilege"] = $answer["accessprivilege"];
							
							// Get user's full name from clinicstaff
							$db = new Connection();
							$pdo = $db->connect();
							$stmt = $pdo->prepare("SELECT firstname, lastname FROM clinicstaff WHERE empid = :empid");
							$stmt->bindParam(":empid", $answer["empid"], PDO::PARAM_STR);
							$stmt->execute();
							$userInfo = $stmt->fetch(PDO::FETCH_ASSOC);
							if($userInfo){
								$_SESSION["firstname"] = $userInfo["firstname"];
								$_SESSION["lastname"] = $userInfo["lastname"];
							}
							
							$empid = $_SESSION["empid"];
							$answer = (new ModelUserRights)->mdlAddLogin($empid);
						    if ($answer == 'ok') {
                                echo '<script>
										window.location = "home";
									</script>';
						    }
				}else{
					echo '<br><div style="text-align:center;" class="alert alert-danger">User or password incorrect</div>';
				}
			
		}
	}
}