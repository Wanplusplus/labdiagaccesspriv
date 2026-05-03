<?php
require_once "connection.php";

class ModelAccessPrivilege{

	static public function mdlGetNextUserid(){
		$pdo = (new Connection())->connect();
		$stmt = $pdo->prepare("SELECT userid FROM userrights ORDER BY userid DESC LIMIT 1");
		$stmt->execute();
		$last = $stmt->fetch(PDO::FETCH_ASSOC);
		
		if($last){
			$num = (int)substr($last['userid'], 1);
			$nextNum = $num + 1;
			return 'U' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
		}
		return 'U0001';
	}

	static public function mdlGeneratePassword($length = 8){
		$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		$password = '';
		for($i = 0; $i < $length; $i++) {
			$password .= $chars[random_int(0, strlen($chars) - 1)];
		}
		return $password;
	}

	/*=============================================
	=            Save Access Privilege            =
	=============================================*/
	
	static public function mdlSaveAccessPrivilege($data){
		$pdo = (new Connection())->connect();
		
		// Generate userid, username and password
		$userid = self::mdlGetNextUserid();
		$username = self::mdlGenerateUsername();
		$password = self::mdlGeneratePassword();
		
		$stmt = $pdo->prepare("INSERT INTO userrights (userid, username, upassword, empid, usertype, diagnostics, clinicstaff, patientregistry, laboratoryassays, reports, accessprivilege) VALUES (:userid, :username, :upassword, :empid, :usertype, :diagnostics, :clinicstaff, :patientregistry, :laboratoryassays, :reports, :accessprivilege)");

		$stmt->bindParam(":userid", $userid, PDO::PARAM_STR);
		$stmt->bindParam(":username", $username, PDO::PARAM_STR);
		$stmt->bindParam(":upassword", $password, PDO::PARAM_STR);
		$stmt->bindParam(":empid", $data["empid"], PDO::PARAM_STR);
		$stmt->bindParam(":usertype", $data["usertype"], PDO::PARAM_STR);
		$stmt->bindParam(":diagnostics", $data["diagnostics"], PDO::PARAM_STR);
		$stmt->bindParam(":clinicstaff", $data["clinicstaff"], PDO::PARAM_STR);
		$stmt->bindParam(":patientregistry", $data["patientregistry"], PDO::PARAM_STR);
		$stmt->bindParam(":laboratoryassays", $data["laboratoryassays"], PDO::PARAM_STR);
		$stmt->bindParam(":reports", $data["reports"], PDO::PARAM_STR);
		$stmt->bindParam(":accessprivilege", $data["accessprivilege"], PDO::PARAM_STR);

		if($stmt->execute()){
			return array("userid" => $userid, "username" => $username, "password" => $password);
		}else{
			return "error";
		}

		$stmt->close();
		$stmt = null;
	}

	static public function mdlGenerateUsername($length = 8){
		$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		$username = '';
		for($i = 0; $i < $length; $i++) {
			$username .= $chars[random_int(0, strlen($chars) - 1)];
		}
		return $username;
	}

	/*=============================================
	=            Edit Access Privilege            =
	=============================================*/
	
	static public function mdlEditAccessPrivilege($data){
		$pdo = (new Connection())->connect();
		$stmt = $pdo->prepare("UPDATE userrights SET usertype = :usertype, diagnostics = :diagnostics, clinicstaff = :clinicstaff, patientregistry = :patientregistry, laboratoryassays = :laboratoryassays, reports = :reports, accessprivilege = :accessprivilege WHERE empid = :empid");

		$stmt->bindParam(":empid", $data["empid"], PDO::PARAM_STR);
		$stmt->bindParam(":usertype", $data["usertype"], PDO::PARAM_STR);
		$stmt->bindParam(":diagnostics", $data["diagnostics"], PDO::PARAM_STR);
		$stmt->bindParam(":clinicstaff", $data["clinicstaff"], PDO::PARAM_STR);
		$stmt->bindParam(":patientregistry", $data["patientregistry"], PDO::PARAM_STR);
		$stmt->bindParam(":laboratoryassays", $data["laboratoryassays"], PDO::PARAM_STR);
		$stmt->bindParam(":reports", $data["reports"], PDO::PARAM_STR);
		$stmt->bindParam(":accessprivilege", $data["accessprivilege"], PDO::PARAM_STR);

		if($stmt->execute()){
			return "ok";
		}else{
			return "error";
		}

		$stmt->close();
		$stmt = null;
	}

	/*=============================================
	=            List Access Privilege            =
	=============================================*/
	
	static public function mdlAccessPrivilegeList(){
		$stmt = (new Connection())->connect()->prepare("SELECT u.userid, u.username, u.empid, c.firstname, c.lastname, u.usertype, u.diagnostics, u.clinicstaff, u.patientregistry, u.laboratoryassays, u.reports, u.accessprivilege FROM userrights u LEFT JOIN clinicstaff c ON u.empid = c.empid ORDER BY u.empid");

		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_ASSOC);

		$stmt->close();
		$stmt = null;
	}

	/*=============================================
	=    Get Access Privilege By Employee ID      =
	=============================================*/
	
	static public function mdlGetAccessPrivilegeByEmpid($empid){
		$stmt = (new Connection())->connect()->prepare("SELECT * FROM userrights WHERE empid = :empid");

		$stmt->bindParam(":empid", $empid, PDO::PARAM_STR);

		$stmt->execute();

		return $stmt->fetch(PDO::FETCH_ASSOC);

		$stmt->close();
		$stmt = null;
	}

	/*=============================================
	=            Get Staff List                   =
	=============================================*/
	
	static public function mdlGetStaffList(){
		$stmt = (new Connection())->connect()->prepare("SELECT empid, firstname, lastname FROM clinicstaff ORDER BY firstname, lastname");

		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_ASSOC);

		$stmt->close();
		$stmt = null;
	}
}