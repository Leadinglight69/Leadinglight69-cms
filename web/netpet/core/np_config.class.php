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
class np_config
{
	//Declare Variables
    public $domain;
	public $user;
	public $password;
	public $dbName;
	public $hostName;
	public $root;
	public $defaultLanguage;
	public $defaultRootDir;
	public $sessionMinutes;
	public $objectArray =array(); //Contains all object.
	public $aVar= array(); //This array contains all data
	public $dbConnection;
    public $charSet;
	public $fail2ban ;
	public $fail2ban_time;	
	public $globalFrontendUser;	
    public $session_secure;	
    public $session_httponly;	
    public $session_samesite;
    public $webpMode;
    public $cacheHtml;
    public $developerModus;
    public $jpgQuality;
    public $webpQuality;
    public $jpgQualityHiRes;
    public $webpQualityHiRes;
    public $email_host;
    public $email_sender;
    public $email_fromname;
    public $email_username;
    public $email_password;
    public $email_port;
    public $uploadLimitInKb;
    public $errorLog;
    public $salt;
    public $gitMode;
    public $pseudoMinJs;

	//Constructor
	public function __construct($__data="" , $__value=""){

		//Call setConfigInformation method.
		$this->setConfigInformation();
	}

	//Netpet Version
	public function version():string{
		return "Netpet MVC 2.7";
	}

	//Set default values
	private function default_values($__dataArray):array{
		if( isset($__dataArray["class"] ) == 0 )				$__dataArray["class"]="";
		if( isset($__dataArray["method"] ) == 0 )				$__dataArray["method"]="";
		if( isset($__dataArray["prefix"] ) == 0)				$__dataArray["prefix"]="";
		if( isset($__dataArray["data"] ) == 0 )					$__dataArray["data"]="";
		if( isset($__dataArray["construct"]) == 0  )			$__dataArray["construct"]="";
	
		//Return array
		return $__dataArray; 
	}
	
	//Set Configuration 
	private function setConfigInformation(){
        
        //Include Config File
        include( realpath(dirname(__FILE__))."/../../config.php");

		// Root Settings
        $DOCUMENT_ROOT = $this->variable(["name" => "DOCUMENT_ROOT","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['DOCUMENT_ROOT']);
        if($this->defaultRootDir==""){
			$this->root = $DOCUMENT_ROOT . "/";
            $this->defaultRootDir="";
		}else{
			$this->root = $DOCUMENT_ROOT. "/".$this->defaultRootDir . "/";	
			$this->defaultRootDir="/".$this->defaultRootDir;
		}

	}
	
	//Netpet Variables
	public function variable($data , $__value1="###notSet###", $__value2="###notSet###"):mixed{

        global $dbConnectionTmp;

		//DB connection
        if(is_object($dbConnectionTmp)){
            $this->dbConnection = $dbConnectionTmp;
        }else{
		  $this->dbConnection = mysqli_connect($this->hostName, $this->user, $this->password, $this->dbName)or die("Database error"); 
          mysqli_set_charset( $this->dbConnection, $this->charSet);
          $dbConnectionTmp = $this->dbConnection;
        }
        
	    //Var fix
        if($data["session"]==="true")		$data["session"]=true;
        if($data["session"]==="false")		$data["session"]=false;
        if($data["cookie"]==="true")		$data["cookie"]=true;
        if($data["cookie"]==="false")		$data["cookie"]=false;
        if($data["integer"]==="true")		$data["integer"]=true;
        if($data["integer"]==="false")		$data["integer"]=false;
        if(@$data["urlSecure"]==="true")	$data["urlSecure"]=true;
        if(@$data["urlSecure"]==="false")   $data["urlSecure"]=false;

		//Set default values
		if(isset($data["name"])==0)				$data["name"]="noname";
		if(isset($data["session"])==0)			$data["session"]=false;
		if(isset($data["cookie"])==0)			$data["cookie"]=false;
		if(isset($data["default"])==0)			$data["default"]="";
		if(isset($data["integer"])==0)			$data["integer"]=false;
		if(isset($data["urlSecure"])==0)		$data["urlSecure"]=false;

		//Call security functions.
		$value1= $this->security_functions($__value1,$data["urlSecure"]);
		$value2= $this->security_functions($__value2,$data["urlSecure"]);
		 
		//Read Cookie
		if($data["cookie"]==true && isset($_COOKIE[$data["name"]])==1 && ((isset($__value1)==0 || $__value1=="###notSet###") && (isset($__value2)==0 || $__value2=="###notSet###"))){
			$value1=$this->security_functions($_COOKIE[$data["name"]]);
		}
		
		//Integer required.
		if($data["integer"]==true)$value1 = intval($value1);
		if($data["integer"]==true)$value2 = intval($value2);
		
		//Write content into array.
		if((isset($__value1)==1)&&($__value1!="###notSet###")){
			$this->aVar[$data["name"]]=$value1;
		}else if(( isset($__value2) == 1 )&&($__value2!="###notSet###")){
			$this->aVar[$data["name"]]=$value2;
		}else if($data["cookie"]==true){
			$this->aVar[$data["name"]]=$value1;
		}
		
		//If session is true, write content into session.
		if(($data["session"]==true)&&((isset($__value1)==1 && $__value1!="###notSet###")||(isset($__value2)==1 && $__value2!="###notSet###"))){
			$_SESSION[$data["name"]] = $this->aVar[$data["name"]];
		}
		
		//If session is false, delete session.
		if($data["session"]==false && isset($_SESSION[$data["name"]])==1){
			$_SESSION[$data["name"]]="";
		}
		
		//If session is set and $varValue is empty, save content to $aVar.
		if(isset($_SESSION[$data["name"]]) == 1 && ($data["session"]==true)){
			$this->aVar[$data["name"]] = $_SESSION[$data["name"]];
		}
		
		//Default
		if($data["default"]!="" && @$this->aVar[$data["name"]]=="")$this->aVar[$data["name"]] = $data["default"];
		
		//Set Cookie
		if(($data["cookie"]==true)&&((isset($__value1)==1 && $__value1!="###notSet###")||(isset($__value2)==1 && $__value2!="###notSet###"))){
			setcookie($data["name"], $this->aVar[$data["name"]], time()+(3600*24*30*6), "/");
		}
		
		//Return
		if(isset($this->aVar[$data["name"]])==1)return $this->aVar[$data["name"]];	
		if(isset($this->aVar[$data["name"]])==0)return "";	
		
	}
	
	// Security functions
	private function security_functions($__varValue,$urlSecure):mixed{
		if( is_array($__varValue) == 0){			
			if($urlSecure==true){
				$__varValue=explode("/%",(string)$__varValue) ;
				$__varValue=$__varValue[0];
				$__varValue=explode("/'",(string)$__varValue) ;
				$__varValue=$__varValue[0];
				$__varValue=explode("/?",(string)$__varValue) ;
				$__varValue=$__varValue[0];
				$__varValue=explode("?",(string)$__varValue) ;
				$__varValue=$__varValue[0];
				$__varValue=explode("../",(string)$__varValue) ;
				$__varValue=$__varValue[0];
				$__varValue=explode("./",(string)$__varValue) ;
				$__varValue=$__varValue[0];
			}
			$__varValue=str_replace("\\","",(string)$__varValue) ;

            $__varValue=str_replace("\r","{{rBreak}}",(string)$__varValue) ;
            $__varValue=str_replace("\n","{{nBreak}}",(string)$__varValue) ;

			$__varValue=htmlspecialchars($__varValue);
			$__varValue=strip_tags($__varValue) ;
			$__varValue=str_replace("'","&#039;",(string)$__varValue) ;
			$__varValue=str_replace("\"","&quot;",(string)$__varValue) ;
			$__varValue=str_replace(''," ",(string)$__varValue) ;
			$__varValue=str_replace(''," ",(string)$__varValue) ;
			$__varValue=$this->dbConnection->real_escape_string($__varValue);

            $__varValue=str_replace("{{rBreak}}","\r",(string)$__varValue) ;
            $__varValue=str_replace("{{nBreak}}","\n",(string)$__varValue) ;

			return $__varValue;
		}
	}
	
	public function mvc( $data , $__value=""):mixed{

		//Vars
		$myReturn="";

		if(isset($__value)!=1){
			$__value="###notSet###";
		}

		//if(!is_array($__data))$data=$this->jsonData->decode($__data);

		//Set default values
		$data=$this->default_values($data);
		$objName=$data["object"];	
		$myClass=$data["class"];
		$myMethod=$data["method"];	
		$myData=$data["data"];     
		$myConstruct=$data["construct"];

        if($myClass!=""){

            //Eval object.
            if(isset($this->objectArray[$objName])==0){

                    //Value from $__value or object from objectArray.
                    if( isset($data["construct"]["object"]) == 0){
                        $value=$__value;
                    }else{
                        $value=$this->objectArray[$data["construct"]["object"]];
                    }

                    //Create Object
                    if( is_array($data["construct"]) == 0){
                        $$objName = new $myClass('',$value);
                    }else{
                        $$objName = new $myClass($myConstruct,$value);
                    }
                    $this->objectArray[$objName]=$$objName;
            }
            $tempklasse = $this->objectArray[$objName];

            //Eval method.
            if($myMethod!=""){

                //Value from $__value or object from objectArray.
                if( isset($data["data"]["object"]) == 0){
                    $value=$__value;
                }else{
                    $value=$this->objectArray[$data["data"]["object"]];
                }

                //Call Method
                if( is_array($data["data"]) == 0){
                    $myReturn =$tempklasse->{$myMethod}('',$value);
                }else{
                    $myReturn = $tempklasse->{$myMethod}($myData,$value);
                }
            }
        }else{
            $myReturn="Array notation error!";
        }

		return $myReturn;
	}
}