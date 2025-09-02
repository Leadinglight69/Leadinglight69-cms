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
class np_control_edit extends \netpet\core\np_config
{
	//Vars
	private $oView;
	private $sEditMaskName;
	private $aEditContent=array();
	private $aEditSelect;
	private $sThanxMaskName;
	private $sTemplateName;
	private $KnotId;
	private $sEditId;
	private $jsonData; //JSON object to convert data.
	private $iValidateErrors=0;
	private $savedNow=false;
	
	//Constructor
	public function __construct($data , $__view){
		
		//Call extended np_config Class to read it�s variables.
		parent::__construct();
		
		//Decode JSON formated data to a array.
		$__aEditContent=@$data["content"];
		$__aSaveToTables=@$data["involvedTables"];
		$__sEditMaskName=@$data["edit"];
		$__sThanxMaskName=@$data["thanks"];
		$__sSelect=@$data["select"];
		$__sFrom=@$data["from"];
		$__sJoin=@$data["join"];
		$__sWhere=@$data["where"];	
		$__sAction=@$data["action"];
		if($__sAction=="")$__sAction="edit";
		$__oView=$__view;
		
		// Set variables 
		$this->oView=$__oView;
		$this->sEditMaskName=$__sEditMaskName;
		$this->sThanxMaskName=$__sThanxMaskName;
		$sOrder="";
		$sLimit="";
		$iKnotId="";
		$iRootId=0;
		$this->iValidateErrors=0;
		
		//Vars
		$sAction = parent::variable(["name" => "action","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);
        
		//Template name 
		$this->sTemplateName=$this->sEditMaskName; /* Content for output */
		$newId=0;
		
		// Select from database 
		if($__sWhere!=""){
			 $this->aEditSelect =  parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => $__sSelect,
                    "from" => $__sFrom,
                    "join" => $__sJoin,
                    "where" => $__sWhere,
                    "order" => $sOrder,
                    "limit" => $sLimit
                ]
            ]);
		}
		
		//Create new content from $__aEditContent to replace with database values .  
		for( $t=0 ; $t < count($__aEditContent) ; $t++ ){
            
			$fieldName=$__aEditContent[$t]["replace"];
			$fieledContent=@$__aEditContent[$t]["mysqlField"];				
			$aProperties=@$__aEditContent[$t]["properties"];		
			$takeValue="";
			$defaultValue="";
			if(isset($__aEditContent[$t]["takeValue"])==1)$takeValue=$__aEditContent[$t]["takeValue"];
			if(isset($__aEditContent[$t]["defaultValue"])==1)$defaultValue=$__aEditContent[$t]["defaultValue"];

            if($takeValue!=""){
                $this->aEditContent[] = array("replace"=>$fieldName,"content" => $takeValue,"properties" => $aProperties);
            }else if(($defaultValue!="")&&(@$this->aEditSelect[0][$fieledContent]=="")){
                $this->aEditContent[] = array("replace"=>$fieldName,"content" => $defaultValue,"properties" => $aProperties);
            }else{
                $this->aEditContent[] = array("replace"=>$fieldName,"content" => @$this->aEditSelect[0][$fieledContent],"properties" => $aProperties);
            }
		}
		
		// Posted Content 
		if($sAction==$__sAction){
			
			//Vars
			$this->aEditContent=array();
			$aProperties=array();
			
			//Validate form			
			for( $i=0 ; $i < count($__aEditContent) ; $i++ ){
				
				//Var
                if(isset($__aEditContent[$i]["mysqlField"])){
                   $sValPost = parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST[$__aEditContent[$i]["mysqlField"]]);
                }else{
                   $sValPost = ""; 
                }
				
				// Check for multiple select 
				if(@is_array($sValPost)==1){
						$optionValue = "";
						for ($zi = 0;$zi < count($sValPost); $zi++){ 
						  	//Vars
						   	if(@is_array($__aEditContent[$i]["mysqlField".$zi])==1)$optionValue = $optionValue.parent::variable(["name" => $__aEditContent[$i]["mysqlField".$zi],"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST[$__aEditContent[$i]["mysqlField"]][$zi])." ";
						} 
						$sValPost= $optionValue;
				}
				

				//Valliadtion failure - add class errorRed
				$sValEmail=explode("@",$sValPost ?? '');
				$sValEmail=explode(".",$sValEmail[1] ?? '');
				$sValEmail=@$sValEmail[1];
	
				// Picture validation
				$sValPicture=false;
				if(@$_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name']!="" && @$_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name']!="default.jpg"){
					$tmpPictureName=@$_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name'];						
					$aTmpPictureName=explode(".",$tmpPictureName ?? '');
					$tmpMime=$aTmpPictureName[count($aTmpPictureName)-1];
					if(strtolower($tmpMime)=="jpg" || strtolower($tmpMime)=="jpeg" || strtolower($tmpMime)=="png" || strtolower($tmpMime)=="gif")$sValPicture=true;
				}

                // File validation
				$sValFile=false;
				if(@$_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name']!="" ){
					$tmpFileName=@$_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name'];
					$aTmpFileName=explode(".",$tmpFileName ?? '');
                    $extension=$aTmpFileName[count($aTmpFileName)-1];
                    if (
                        ($extension == "csv") ||
                        ($extension == "pdf") ||
                        ($extension == "docx") ||
                        ($extension == "rtf") ||
                        ($extension == "txt") ||
                        ($extension == "xml") ||
                        ($extension == "doc") ||
                        ($extension == "xlsx") ||
                        ($extension == "xlt") ||
                        ($extension == "webp") ||
                        ($extension == "xls") ||
                        ($extension == "psd") ||
                        ($extension == "eps") ||
                        ($extension == "tiff") ||
                        ($extension == "raw") ||
                        ($extension == "zip") ||
                        ($extension == "bmp") ||
                        ($extension == "jpg") ||
                        ($extension == "jpeg") ||
                        ($extension == "png") ||
                        ($extension == "svg") ||
                        ($extension == "gif")
                    ){$sValFile=true;}
				}



				if(
					(@$__aEditContent[$i]["validate"]=="string" && $sValPost=="" && @$_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name']=="" )||			
					(@$__aEditContent[$i]["validate"]=="picture" && ($sValPost=="" || $sValPost=="default.jpg") && $sValPicture==false )||
                    (@$__aEditContent[$i]["validate"]=="file" && ($sValPost=="") && $sValFile==false )||
                    (@$__aEditContent[$i]["validate"]=="float" && !is_numeric($sValPost) )||
					(@$__aEditContent[$i]["validate"]=="email" && $sValEmail=="")
				){
					  $this->iValidateErrors++;					
					  @$__aEditContent[$i]["properties"]["snippetCssClass"]=@$__aEditContent[$i]["properties"]["snippetCssClass"]." errorRed";
				}

				//Properties				
				$aProperties=@$__aEditContent[$i]["properties"];

				//Create edit data.	
			    $this->aEditContent[] = array("replace"=>$__aEditContent[$i]["replace"],"content" => $sValPost,"properties" => $aProperties); 
                
			}			

			// MULTIBLE SAVE 
			if($this->iValidateErrors==0){				
				for( $t=0 ; $t < count($__aSaveToTables) ; $t++ ){
					if(isset($__aSaveToTables[$t]["dbKnot"])==1){
						$dbKnot=$__aSaveToTables[$t]["dbKnot"];
					}else{
						$dbKnot=""; 
					}
                    $aPostedContents=array();
					$tmpWhere="";
					$bExcludeInsert=false;
				 	$date = date("Y-m-d H:i:s");
 					$nowTime=time();
					$firstPost=0;
					for( $i=0 ; $i < count($__aEditContent) ; $i++ ){		
                        
						//Default settings
						if(isset($__aEditContent[$i]["tableField"])==0)$__aEditContent[$i]["tableField"]=@$__aEditContent[$i]["mysqlField"];
			            
                        if(isset($__aEditContent[$i]["tableField"])==1 && isset($__aEditContent[$i]["mysqlField"])==1){

                            //Var
                            $sPost = parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST[$__aEditContent[$i]["mysqlField"]]);
                            $sNonMd5Post = parent::variable(["name" => $__aEditContent[$i]["mysqlField"]."_nonMd5","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST[$__aEditContent[$i]["mysqlField"]."_nonMd5"]);

                            // Check for fileupload 
                            if(@$_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name']!=""){							
                                //Var
                                $sPost = parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],$nowTime."_".str_replace("%","",str_replace("+","",urlencode($_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name']))));

                                //Save file
                                $sImage=parent::mvc(["object" => "myUpload","class" => "netpet\model\\np_upload","method" => "save_file",
                                    "data" => [
                                        "newName" => $nowTime."_".str_replace("%","",str_replace("+","",urlencode($_FILES[$__aEditContent[$i]["mysqlField"]."_file"]['name'] ?? ''))),
                                        "fieldName" => $__aEditContent[$i]["mysqlField"]."_file",
                                        "fileType" => "file"
                                    ]
                                ]);


                            }

                            // Check for pictureupload 
                            if(@$_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name']!=""){
                                //Var
                                $sPost = parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],$nowTime."_".str_replace("%","",str_replace("+","",($_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name']))));

                                //Save file
                                $sImage=parent::mvc(["object" => "myUpload","class" => "netpet\model\\np_upload","method" => "save_file",
                                    "data" => [
                                        "newName" => $nowTime."_".str_replace("%","",str_replace("+","",($_FILES[$__aEditContent[$i]["mysqlField"]."_picture"]['name'] ?? ''))),
                                        "fieldName" => $__aEditContent[$i]["mysqlField"]."_picture",
                                        "fileType" => "picture"
                                    ]
                                ]);

                            }

                            // Check for multiple select 
                            if(@is_array($_POST[$__aEditContent[$i]["mysqlField"]])==1){
                                    $optionValue = "";
                                    for ($zi = 0;$zi < count($_POST[$__aEditContent[$i]["mysqlField"]]); $zi++){ 
                                        //Var
                                        $optionValue = $optionValue.parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST[$__aEditContent[$i]["mysqlField"]][$zi])." ";
                                    }  							  
                                    //Var
                                    $sPost = parent::variable(["name" => $__aEditContent[$i]["mysqlField"],"default" => "","integer" => false,"session" => false,"cookie" => false],$optionValue);
                            }

                            //Create data to save.
                            if(isset($__aEditContent[$i]["saveToTable"])==1){
                              if($__aSaveToTables[$t]["saveToTable"]==$__aEditContent[$i]["saveToTable"]){
                                 //Posted content to save in database.	
                                 if($sPost=="" and @$__aEditContent[$i]["md5"]=="true"){

                                 }else{
                                      $sPostTmp=$sPost;

                                      if(@$__aEditContent[$i]["md5"]=="true" && @$__aEditContent[$i]["md5_salt"]!=""){
                                          $sPostTmp = md5( $sPost . "_" . strtolower(@$__aEditContent[$i]["md5_salt"]) . $this->salt) ;
                                      }		

                                      $sPostTmp=str_replace('\n',"",$sPostTmp ?? '');
                                      $sPostTmp=str_replace('\r',"",$sPostTmp ?? '');
                                      $sPostTmp=stripslashes($sPostTmp ?? '');

                                      $newRow=array("tableField"=>$__aEditContent[$i]["tableField"],"value" => $sPostTmp);
                                      $aPostedContents[]=$newRow; 

                                 }
                                  $firstPost++;
                              }
                            }

                            if(($dbKnot==$__aEditContent[$i]["mysqlField"]) && $sPost!=""){
                              $bExcludeInsert=true;
                              $iKnotId=$sPost;											  											  
                            }else{
                              $bExcludeInsert=false;
                              $iKnotId="";
                            }
                        
                        }
					}
	
					if(@$__aSaveToTables[$t]["id"]!=""){
						$tmpWhere=$__aSaveToTables[$t]["dbPrimaryKey"]."=".$__aSaveToTables[$t]["id"];
					}else if(@$__aSaveToTables[$t]["dbJoinValue"]!="" && $__aSaveToTables[$t]["dbJoinTarget"]!=""){
						$tmpWhere=$__aSaveToTables[$t]["saveToTable"].".".$__aSaveToTables[$t]["dbJoinTarget"]."=".@$__aSaveToTables[$t]["dbJoinValue"];
					}else if(@$this->aEditSelect[0][$dbKnot]!=""){
						$tmpWhere=$__aSaveToTables[$t]["dbPrimaryKey"]."=".@$this->aEditSelect[0][$dbKnot];
					}else{
						$tmpWhere="";
					};
					//Save to database.
					if($sAction==$__sAction){
                        parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                            "data" => [
                                "to" => $__aSaveToTables[$t]["saveToTable"],
                                "where" => $tmpWhere,
                                "data" => $aPostedContents
                            ]
                        ]);
						$newId=parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database","method" => "last_data_Record"]);
						$this->savedNow=true;
					}
					
					if(($newId>0)&&$t==0){$iRootId=$newId;}
					if($newId>0 && $t==0){
						$this->sEditId=$newId;
					}else if($t==0){
						$this->sEditId=@$__aSaveToTables[$t]["id"];
					}
					
					/***********************/
					/* Save knot */
					/***********************/
					if(($iRootId>0)&&($t>0)&&($bExcludeInsert==false)){
						$iIdContent="";
					
						
						if(@$__aSaveToTables[$t]["dbJoinValue"]!="" && $__aSaveToTables[$t]["dbJoinTarget"]!=""){
							$tmpWhereJoinSave=$__aSaveToTables[$t]["dbJoinTarget"]."=".$__aSaveToTables[$t]["dbJoinValue"];
							parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                                "data" => [
                                    "to" => $__aSaveToTables[$t]["saveToTable"],
                                    "where" => $tmpWhereJoinSave,
                                    "data" => [
                                        ["tableField" => $__aSaveToTables[$t]["dbJoinTarget"],"value" => $__aSaveToTables[$t]["dbJoinValue"]]
                                    ]
                                ]
                            ]); 
						}else{
							$tmpWhereJoinSave=$__aSaveToTables[0]["dbPrimaryKey"]."=".$iRootId;
							parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                                "data" => [
                                    "to" => $__aSaveToTables[0]["saveToTable"],
                                    "where" => $tmpWhereJoinSave,
                                    "data" => [
                                        ["tableField" => $dbKnot,"value" => $newId]
                                    ]
                                ]
                            ]);
						}
						$this->savedNow=true;
					}			
					$this->sTemplateName=$this->sThanxMaskName;
				}
			}
			//Create content for view layer.
			$newWhere="";
			if($iRootId>0){
				$newWhere=$__aSaveToTables[0]["dbPrimaryKey"]."=".$iRootId;
			}else if($__sWhere!=""){
				$newWhere=$__sWhere;
			}
			if(($newWhere!="")&&($this->iValidateErrors==0)){
				$this->aEditSelect="";
				$this->aEditContent=array();
                
				$tableField="";
				
				// Select from database
				$this->aEditSelect = parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database","method" => "select",
                    "data" => [
                        "select" => $__sSelect,
                        "from" => $__sFrom,
                        "join" => $__sJoin,
                        "where" => $newWhere,
                        "order" => "",
                        "limit" => ""
                    ]
                ]);

				// Create new content from $__aEditContent to replace with database values .  
				for( $t=0 ; $t < count($__aEditContent) ; $t++ ){
                 
					$fieldName=$__aEditContent[$t]["replace"];
                    $fieledContent="";
                    if(isset($__aEditContent[$t]["mysqlField"])==1)$fieledContent=$__aEditContent[$t]["mysqlField"];
                    $aProperties=@$__aEditContent[$t]["properties"];
					$takeValue="";
					if(isset($__aEditContent[$t]["takeValue"])==1)$takeValue=$__aEditContent[$t]["takeValue"];

					if($takeValue==""){
                        $this->aEditContent[] = array("replace"=>$fieldName,"content" => @$this->aEditSelect[0][$fieledContent],"properties" => $aProperties); 
					}
					if($takeValue!=""){
                        $this->aEditContent[] = array("replace"=>$fieldName,"content" => $takeValue,"properties" => $aProperties);
					}
				}
			}
		}
         
	}

	public function output($__data="" , $__view=""):string{
	
		//Load validation error template
		if($this->iValidateErrors==0){
			$error="";
		}else{
			$error=$this->oView->template([
                "inner" => "validationError",
                "content" => ""
            ]);
		}
		
		//Load edit template
        $this->aEditContent[] = array("replace"=>"error","content" => $error);
        $sEdit=$this->oView->template([
            "inner" => $this->sTemplateName,
            "content" => $this->aEditContent  
        ]);
		return $sEdit;
	}
	
	public function edit_id($__data="" , $__view=""):int{
		return $this->sEditId;
	}	
	public function saved_now($__data="" , $__view=""):bool{
		return $this->savedNow;
	}
	public function selected_data($__data="" , $__view=""):array{
        if(@is_array($this->aEditSelect[0])){
            return $this->aEditSelect[0];
        }else{
            return array();
        }

	}
}
?>