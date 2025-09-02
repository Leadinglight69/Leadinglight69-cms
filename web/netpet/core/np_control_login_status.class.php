<?php
/********************************************************************************
@Software: Netpet MVC Framework 2.7 or higher

Copyright (c) 2021 Wolfgang Mundigler (www.feeel.media)
Permission is hereby granted, free of charge, to any person obtaining a copy of
this software and associated documentation files (the “Software”), to deal in
the Software without restriction, including without limitation the rights to
use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies
of the Software, and to permit persons to whom the Software is furnished to
do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS
FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS
OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR
IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 ********************************************************************************/

namespace netpet\core;
class np_control_login_status extends \netpet\core\np_config
{
	/* Declare variables */

	private $sStatus;
	private $bLogedIn;
	private $sNickname;
	private $sPassword;
	private $sEmail;
	private $sAction;
	private $RightId;
	public $userId;
	private $sPasswordLogin;
	private $UserData;
	private $localFrontendUserSql;
	private $login_mid;
	
	/* Constructor	*/
	public function __construct($data, $__value){

		//Call extended np_config Class to read it�s variables.
		parent::__construct();
			
		//Set Vars
		$__RightId=$data["rightId"];
		if(isset($__RightId)=="0")$__RightId="1";	
		$this->RightId=$__RightId;

		//Vars
        $sLogoutInput = parent::variable(["name" => "logout","default" => "0","integer" => true,"session" => false,"cookie" => false],@$_GET["logout"],@$_POST["logout"]);
        if(@$_POST["myuser".$this->RightId]!=""){ parent::variable(["name" => "myuser".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["myuser".$this->RightId]);}
		$this->sNickname = parent::variable(["name" => "myuser".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false]);
		if(@$_POST["emailLogin".$this->RightId]!=""){ parent::variable(["name" => "emailLogin".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["emailLogin".$this->RightId]);	}
		$this->sEmail= parent::variable(["name" => "emailLogin".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false]);
		if(@$_POST["mypassword".$this->RightId]!=""){ parent::variable(["name" => "mypassword".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false],(@$_POST["mypassword".$this->RightId]));}
		$this->sPassword= parent::variable(["name" => "mypassword".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false]);    

        //Password
        if(@$_POST["passwordLogin".$this->RightId]!=""){	parent::variable(["name" => "passwordLogin".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false],(@$_POST["passwordLogin".$this->RightId]));							}
        $this->sPasswordLogin = parent::variable(["name" => "passwordLogin".$this->RightId,"default" => "","integer" => false,"session" => true,"cookie" => false]);
		$this->sAction= parent::variable(["name" => "action","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);        
		
		//SQL query - Users from DB  
		$sSelect="user.id AS 'userID', user.nickname, user.password, user.email, user.photo, user.userlanguage, user.rights,user.loginfails,user.lastfail,user.rights,user.user_group,user.company,user.url";
		$sFrom="user";
		$sJoin="LEFT JOIN user_group ON user.user_group=user_group.id";

		if($this->RightId=="1"){
			$password = md5( $this->sPassword . "_" . strtolower($this->sNickname) . $this->salt) ;
			$sWhere="user.nickname!='' && user.nickname='".$this->sNickname."' && user.password='".$password."' && user.password != '' && user.rights='1'";
		}

		//globalFrontendUser property
		$this->localFrontendUserSql="";
		/*if($this->globalFrontendUser==false && ($this->RightId=="2")){
			$netpetProject=$data["project"];
			$this->localFrontendUserSql="&& FIND_IN_SET(".$netpetProject.", REPLACE(user.projects, \' \', \',\')) > 0 ";
		}*/
		if($this->RightId=="2"){
			//$netpetProject=$data["project"];
			$password = md5( $this->sPasswordLogin . "_" . strtolower(trim($this->sEmail ?? '')) . $this->salt) ;
			$sWhere="user.email!='' && user.email='".$this->sEmail."' && user.password='".$password."' && user.password != '' && user.rights='2' ".$this->localFrontendUserSql;
		}

		//Fail2ban - Select database. Search banned user
		$unbanTime=strtotime(date("Y-m-d H:i:s")) - ($this->fail2ban_time);
		$sWhere2=" && ( user.loginfails>'".$this->fail2ban."' && user.lastfail<'".date("Y-m-d H:i:s",$unbanTime)."')";
		@$aBanUserUnlock= parent::mvc(array("object" => "myLoginDatabase","class" => "netpet\model\\np_database","method" => "select","data" => array(
			"select" => "user.id,user.loginfails,user.lastfail",
			"from" => "user",
			"join" => "",
			"where" => $sWhere.$sWhere2,
			"order" => "id ASC",
			"limit" => "1"
		)));

		//Fail2ban - Unlock user
		if(@$aBanUserUnlock[0]["id"]){
			parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                "data" => [
                    "to" => "user",
                    "where" => "user.id='".@$aBanUserUnlock[0]["id"]."'",
                    "data" => [
                          [
                            "tableField" => "loginfails",
                            "value" => 0
                          ],[
                            "tableField" => "lastfail",
                            "value" => "2000-00-00 00:00:00"
                          ]
                    ]
                ]
            ]);    
		}
		
		//Select database. Select User		
		$sWhere.=" && ( user.loginfails<'".$this->fail2ban."' )";
		$sOrder="";
		$sLimit="1";
		$aUser= parent::mvc(array("object" => "myLoginDatabase","class" => "netpet\model\\np_database","method" => "select","data" => array(
			"select" => $sSelect,
			"from" => $sFrom,
			"join" => $sJoin,
			"where" => $sWhere,
			"order" => $sOrder,
			"limit" => $sLimit
		)));
		$this->login_mid=@$aUser[0]["login_mid"];

		if( !empty($aUser[0]["userID"]) && $sLogoutInput!= "1" ){
		    $this->UserData=$aUser;
			//Set session vars
			$this->userId=$aUser[0]["userID"];
			$this->bLogedIn=true;
			$this->sNickname=$aUser[0]["nickname"];
			$this->sEmail=$aUser[0]["email"];
			$_SESSION['myuser'.$this->RightId]=$aUser[0]["nickname"];
			$_SESSION['emailLogin'.$this->RightId]=$aUser[0]["email"];
			parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                "data" => [
                    "to" => "user",
                    "where" => "user.id='".$aUser[0]["userID"]."'",
                    "data" => [
                          [
                            "tableField" => "loginfails",
                            "value" => 0
                          ],[
                            "tableField" => "lastfail",
                            "value" => "2000-00-00 00:00:00"
                          ]
                    ]
                ]
            ]);        		
		}else {
			//Login status
			$this->bLogedIn=false;	
			$this->userId=0;
            unset($_SESSION['myuser'.$this->RightId]);
            unset($_SESSION['mypassword'.$this->RightId]);
            unset($_SESSION['emailLogin'.$this->RightId]);
            unset($_SESSION['passwordLogin'.$this->RightId]);
		}
        $this->failToBann();
	}

	public function failToBann($__data="" , $__value="" ){
		$aLoginContent="";
		if($this->RightId=="1")$sMyUser=@$this->sNickname;
		if($this->RightId=="2")$sMyUser=@$this->sEmail;
	    $SCRIPT_NAME = parent::variable(["name" => "SCRIPT_NAME","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['SCRIPT_NAME']);

		if($this->sAction=="login"){

			//Save fail2ban values
			if($this->RightId=="1"){
				$banSelect="user.nickname!='' && user.nickname='".$this->sNickname."' ";
			}else{
				$banSelect="user.email!='' && user.email='".$this->sEmail."' && (rights ='2' || rights ='3') ".$this->localFrontendUserSql ;
			}
			
			//Fail2ban - Select database.
			@$aBanUser= parent::mvc(array("object" => "myLoginDatabase","class" => "netpet\model\\np_database","method" => "select","data" => array(
				"select" => "user.id,user.loginfails,user.lastfail",
				"from" => "user",
				"join" => "",
				"where" => $banSelect,
				"order" => "id ASC",
				"limit" => 1
			)));

		    //Fail2ban - Save to database.
			if(@$aBanUser[0]["id"]>0){
			
				parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                    "data" => [
                        "to" => "user",
                        "where" => "user.id='".@$aBanUser[0]["id"]."'",
                        "data" => [
                              [
                                "tableField" => "loginfails",
                                "value" => (@$aBanUser[0]["loginfails"] + 1)
                              ],[
                                "tableField" => "lastfail",
                                "value" => date("Y-m-d H:i:s")
                              ]
                        ]
                    ]
                ]);
			}
		}
	}
    public function killIfDeny($__data="" , $__value="" ){
        if($this->bLogedIn==false){
            http_response_code(404);
            header("HTTP/1.1 404 Not Found");
            echo "Error 404 - Page Not Found";
            exit;
        }
    }
	public function status($__data="" , $__value="" ){	
		return $this->bLogedIn; 
	}
	public function userData($__data="" , $__value="" ){	
		return $this->UserData;
	}
}
?>