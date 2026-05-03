<?php
require_once "connection.php";
class ModelLaboratoryAssays{
    static public function mdlSaveLabAssays($data){
        $db = new Connection();
        $pdo = $db->connect();

        try{
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->beginTransaction();

            // If code is empty, generate next code
            $code = $data["code"];
            if(empty($code)){
                // Get the highest numeric code that starts with 'A'
                $codeStmt = $pdo->prepare("
                    SELECT code FROM assays 
                    WHERE code REGEXP '^A[0-9]+$'
                    ORDER BY CAST(SUBSTRING(code, 2) AS UNSIGNED) DESC
                    LIMIT 1
                ");
                $codeStmt->execute();
                $codeResult = $codeStmt->fetch(PDO::FETCH_ASSOC);
                
                if($codeResult){
                    $lastNum = intval(substr($codeResult['code'], 1));
                    $nextNum = $lastNum + 1;
                } else {
                    $nextNum = 1;
                }
                
                $code = 'A' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
            }

            // Check if code already exists
            $check = $pdo->prepare("SELECT code FROM assays WHERE code = :code");
            $check->bindParam(":code", $code, PDO::PARAM_STR);
            $check->execute();

            if($check->rowCount() > 0){
                $pdo->rollBack();
                return "existing";
            }

            // Insert
            $stmt = $pdo->prepare("
                INSERT INTO assays(
                    code, abbr, description, category, atype, 
                    result, specimen, unit, price, remarks
                ) VALUES (
                    :code, :abbr, :description, :category, :atype,
                    :result, :specimen, :unit, :price, :remarks
                )
            ");

            $stmt->bindParam(":code", $code, PDO::PARAM_STR);
            $stmt->bindParam(":abbr", $data["abbreviation"], PDO::PARAM_STR);
            $stmt->bindParam(":description", $data["description"], PDO::PARAM_STR);
            $stmt->bindParam(":category", $data["category"], PDO::PARAM_STR);
            $stmt->bindParam(":atype", $data["type"], PDO::PARAM_STR);
            $stmt->bindParam(":result", $data["result"], PDO::PARAM_STR);
            $stmt->bindParam(":specimen", $data["specimen"], PDO::PARAM_STR);
            $stmt->bindParam(":unit", $data["unit"], PDO::PARAM_STR);
            $stmt->bindParam(":price", $data["price"], PDO::PARAM_INT);
            $stmt->bindParam(":remarks", $data["remarks"], PDO::PARAM_STR);

            $stmt->execute();

            $pdo->commit();
            return $code;

        }catch (PDOException $e){
            $pdo->rollBack();
            // If duplicate entry error (MySQL error code 1062)
            if($e->errorInfo[1] == 1062){
                return "existing";
            }
            return "error";
        }
    }

    static public function mdlLabAssaysList(){
		$stmt = (new Connection)->connect()->prepare("SELECT * FROM assays");
        $stmt->execute();
        $results = $stmt->fetchAll();
        $stmt = null; 
        return $results;
	}	

    static public function mdlEditLabAssays($data){
        $db = new Connection();
        $pdo = $db->connect();

        try{
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                UPDATE assays SET
                    abbr = :abbr,
                    description = :description,
                    category = :category,
                    atype = :atype,
                    result = :result,
                    specimen = :specimen,
                    unit = :unit,
                    price = :price,
                    remarks = :remarks
                WHERE code = :code
            ");

            $stmt->bindParam(":code", $data["code"], PDO::PARAM_STR);
            $stmt->bindParam(":abbr", $data["abbreviation"], PDO::PARAM_STR);
            $stmt->bindParam(":description", $data["description"], PDO::PARAM_STR);
            $stmt->bindParam(":category", $data["category"], PDO::PARAM_STR);
            $stmt->bindParam(":atype", $data["type"], PDO::PARAM_STR);
            $stmt->bindParam(":result", $data["result"], PDO::PARAM_STR);
            $stmt->bindParam(":specimen", $data["specimen"], PDO::PARAM_STR);
            $stmt->bindParam(":unit", $data["unit"], PDO::PARAM_STR);
            $price = (int)$data["price"];
            $stmt->bindParam(":price", $price, PDO::PARAM_INT);
            $stmt->bindParam(":remarks", $data["remarks"], PDO::PARAM_STR);

            $stmt->execute();

            $pdo->commit();
            return "ok";

        }catch (PDOException $e){
            $pdo->rollBack();
            if($e->errorInfo[1] == 1062){
                return "existing";
            }
            return "error";
        }
    }

    static public function mdlGetLabAssaysByCode($code){
        $stmt = (new Connection)->connect()->prepare("SELECT * FROM assays WHERE code = :code");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = null;
        return $result;
    }

    static public function mdlGetNextCode(){
        $pdo = (new Connection)->connect();
        
        // Get the highest numeric code that starts with 'A'
        $stmt = $pdo->prepare("
            SELECT code FROM assays 
            WHERE code REGEXP '^A[0-9]+$'
            ORDER BY CAST(SUBSTRING(code, 2) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = null;
        
        if($result){
            $lastNum = intval(substr($result['code'], 1));
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        
        return 'A' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
?>
