<?php
class ControllerLaboratoryAssays{
	static public function ctrSaveLabAssays($data){
	   	$answer = (new ModelLaboratoryAssays)->mdlSaveLabAssays($data);
		return $answer;
	}

	static public function ctrEditLabAssays($data){
	   	$answer = (new ModelLaboratoryAssays)->mdlEditLabAssays($data);
		return $answer;
	}

    static public function ctrLabAssaysList(){
		$answer = (new ModelLaboratoryAssays)->mdlLabAssaysList();
		return $answer;
	}	

	static public function ctrGetLabAssaysByCode($code){
		$answer = (new ModelLaboratoryAssays)->mdlGetLabAssaysByCode($code);
		return $answer;
	}

	static public function ctrGetNextCode(){
		$answer = (new ModelLaboratoryAssays)->mdlGetNextCode();
		return $answer;
	}
}
