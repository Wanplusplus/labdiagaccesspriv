<?php
class ControllerAccessPrivilege{
	static public function ctrSaveAccessPrivilege($data){
	   	$answer = (new ModelAccessPrivilege)->mdlSaveAccessPrivilege($data);
		return $answer;
	}

	static public function ctrEditAccessPrivilege($data){
	   	$answer = (new ModelAccessPrivilege)->mdlEditAccessPrivilege($data);
		return $answer;
	}

    static public function ctrAccessPrivilegeList(){
		$answer = (new ModelAccessPrivilege)->mdlAccessPrivilegeList();
		return $answer;
	}	

	static public function ctrGetAccessPrivilegeByEmpid($empid){
		$answer = (new ModelAccessPrivilege)->mdlGetAccessPrivilegeByEmpid($empid);
		return $answer;
	}

	static public function ctrGetStaffList(){
		$answer = (new ModelAccessPrivilege)->mdlGetStaffList();
		return $answer;
	}
}