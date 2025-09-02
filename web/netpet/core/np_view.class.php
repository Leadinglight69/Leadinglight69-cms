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
class np_view extends \netpet\core\np_config
{

	//Defining variables.
	public $aView = array(); //Loaded template
	public $snippetObjectArray = array(); //Save snippet objects to this array.
	
	//Constructor
	public function __construct($data , $__value=""){
		//Call extended np_config Class to read it�s variables.
		parent::__construct();
		
		//Vars
		$sFile=stripslashes($data["file"] ?? '');
		$sOuterName=$data["outer"];
		$sInnerNames=$data["inner"];

		//Outer content of the loaded document. 
		$filePointer = fopen($sFile, "r"); //Open template 
		$iSize=filesize ($sFile); //Evaluate filesize of template 
		$sOuterContent = fread($filePointer,$iSize); ///Read template 
		fclose ($filePointer); // Close template 
		$aPart1=explode("<!--start ".$sOuterName."//-->",$sOuterContent); //Split template content (array).
		$aPart2=explode("<!--end ".$sOuterName."//-->",$aPart1[1]); //Split template content (array).
		$sOuterContent=$aPart2[0];//Create string of outer content 
        
        if(isset($data["directory"])){
            $sDirectory=stripslashes($data["directory"] ?? '');
            $sOuterContent=str_replace ("files/", $sDirectory, $sOuterContent ?? ''); //Replace the directory of "files/"
        }

		//Inner contents of the loaded document. 
		$aInnerNames=explode(",",$sInnerNames); // Split inner names (array) 
		$iCountNames=count($aInnerNames); // Count inner names 
		for($i=0;$i<$iCountNames;$i++)
		{
			$aPart1=explode("<!--start ".$aInnerNames[$i]."//-->",$sOuterContent); // Split inner content (array)
			$aPart2=explode("<!--end ".$aInnerNames[$i]."//-->",$aPart1[1] ?? ''); // Split inner content (array)
			$sOuterContent=$aPart1[0].@$aPart2[1]; // New outer content without this inner content 
			$aInnerContent[$aInnerNames[$i]]=$aPart2[0]; // Push this inner content into the "$aInnerContent" array 
		}
		$aTemplate = array( "outer" => $sOuterContent, "inner" => $aInnerContent ); // The contents as array 
		$this->aView=$aTemplate; // Save template to $aView 
		
	}

	public function template($data , $__value=""):string{
	
		//Vars
		$aData=$data["content"];
		$sInnerName=$data["inner"];
		if($sInnerName!="" && isset($this->aView["inner"][$sInnerName])){
			if(is_array($aData)!=1)$aData=array(); // Declare array 
			$iCount=count($aData); //Count inner $aData 
			$sTemplate=$this->aView["inner"][$sInnerName]; // Get the variable inner content 
	
			for($i=0;$i<$iCount;$i++)
			{
				$deleteString="";
				if(isset($aData[$i]["properties"]["snippetClass"])==1){
					$snippetClassName=$aData[$i]["properties"]["snippetClass"];
		
					//Save Snippet Object to array.
					if(isset($this->snippetObjectArray[$snippetClassName])==0){					
						                   
                        $this->snippetObjectArray[$snippetClassName] = new $snippetClassName(); 
					}
                    
                    //Temporary object.
					$tmpClass=$this->snippetObjectArray[$snippetClassName];
					$myProperties=$aData[$i]["properties"];
                    
					//Search for width and height inside the template.
					$searchWidthAndHeight=explode("{".$aData[$i]["replace"]."}[",$sTemplate);
					
					if(@$searchWidthAndHeight[1]!=""){
						$searchWidthAndHeight=explode("]",$searchWidthAndHeight[1]);
						$searchWidthAndHeight=$searchWidthAndHeight[0];

                        //WebP Start
                        $searchWebp=explode(".web",$searchWidthAndHeight);
                        $webp="";
                        $myProperties["snippetWebP"]="";
                        if(@$searchWebp[1]=="p"){
                            $webp=".webp";
                            $myProperties["snippetWebP"]=$webp;
                            $searchWidthAndHeight = str_replace(".webp","",$searchWidthAndHeight ?? '');
                        }
                        //WebP End

						$TMPsearchWidthAndHeight=explode(":",$searchWidthAndHeight);
						
						if( @$TMPsearchWidthAndHeight[1] != ""){
							$myProperties["snippetWidth"]=@$TMPsearchWidthAndHeight[0];
							$myProperties["snippetHeight"]=@$TMPsearchWidthAndHeight[1];
							$deleteString="[".$myProperties["snippetWidth"].":".$myProperties["snippetHeight"].$webp."]";
                            //$deleteString="[".$myProperties["snippetWidth"].":".$myProperties["snippetHeight"]."]";
						}else if($searchWidthAndHeight != ""){
							$myProperties["snippetWidth"]=@$searchWidthAndHeight;
							$deleteString="[".$myProperties["snippetWidth"].$webp."]";
                            //$deleteString="[".$myProperties["snippetWidth"]."]";
						}
					}else{							
                            if(!isset($myProperties["snippetWidth"])){
                                $myProperties["snippetWidth"]="300";
                            }                        
							//$myProperties["snippetHeight"]="226"; 
					}
					$searchWidthAndHeight="";
					$TMPsearchWidthAndHeight="";
					
					//Create array structure.
					$myContent=$aData[$i]["content"];					
					$aContent=array();
					$aContent["content"]=@$myContent;
					$aContent["properties"]=@$myProperties;
					$aContent["self_id"]=@$aData[$i]["self_id"];
					$sContent=$tmpClass->snippet($aContent);
												
				}else{
					$sContent=stripslashes($aData[$i]["content"] ?? '');
				}
				$sTemplate=str_replace ("{".$aData[$i]["replace"]."}".$deleteString, $sContent, $sTemplate ?? ''); // Replace placeholder with data from $aData
				$deleteString="";
			}
			return $sTemplate; // Return the inner content 
		}else{
			return ""; 
		}
		
		
	}

	public function output($data , $__value=""):string{

		//Vars
        if(is_array($data)==1){
            $aData=@$data["content"];
            $sType=@$data["type"];
            $sUserlanguage=@$data["userlanguage"];
            $sTranslationtable=@$data["translationtable"];
        }else{
            $aData=array(); // Declare array
            $sType="";
            $sUserlanguage="";
            $sTranslationtable="";
        }


		if(isset($sType)==0)$sType="echo";
		if(isset($sUserlanguage)==0)$sUserlanguage="en";
		//if(is_array($aData)!=1)$aData=array(); // Declare array
			 	
		$iCount=count($aData); // Count array 
		$sTemplate=$this->aView["outer"]; // Get the outer content

		if($iCount>0) {
			for($i=0;$i<$iCount;$i++)
			{ /*echo $aData[$i]["replace"]." / ";*/
                $deleteString="";
				if(isset($aData[$i]["properties"]["snippetClass"])==1){
					$snippetClassName=$aData[$i]["properties"]["snippetClass"];

					//Save Snippet Object to array.
					if(isset($this->snippetObjectArray[$snippetClassName])==0){					
                        $this->snippetObjectArray[$snippetClassName] = new $snippetClassName(); 
					}
					
					//Temporary object.
					$tmpClass=$this->snippetObjectArray[$snippetClassName];
					
					//Create array structure.
					$myProperties=$aData[$i]["properties"];		

                    //Search for width and height inside the template.
					$searchWidthAndHeight=explode("{".$aData[$i]["replace"]."}[",$sTemplate);
					
					if(@$searchWidthAndHeight[1]!=""){
						$searchWidthAndHeight=explode("]",$searchWidthAndHeight[1]);
						$searchWidthAndHeight=$searchWidthAndHeight[0];

                        //WebP Start
                        $searchWebp=explode(".web",$searchWidthAndHeight);
                        $webp="";
                        $myProperties["snippetWebP"]="";
                        if(@$searchWebp[1]=="p"){
                            $webp=".webp";
                            $myProperties["snippetWebP"]=$webp;
                            $searchWidthAndHeight = str_replace(".webp","",$searchWidthAndHeight) ?? '';
                        }
                        //WebP End

						$TMPsearchWidthAndHeight=explode(":",$searchWidthAndHeight);
						
						if( @$TMPsearchWidthAndHeight[1] != ""){
							$myProperties["snippetWidth"]=@$TMPsearchWidthAndHeight[0];
							$myProperties["snippetHeight"]=@$TMPsearchWidthAndHeight[1];
							$deleteString="[".$myProperties["snippetWidth"].":".$myProperties["snippetHeight"].$webp."]";
                            //$deleteString="[".$myProperties["snippetWidth"].":".$myProperties["snippetHeight"]."]";
						}else if($searchWidthAndHeight != ""){
							$myProperties["snippetWidth"]=@$searchWidthAndHeight;
							$deleteString="[".$myProperties["snippetWidth"].$webp."]";
                            //$deleteString="[".$myProperties["snippetWidth"]."]";
						}
					}else{
							if(!isset($myProperties["snippetWidth"])){
                                $myProperties["snippetWidth"]="300";
                            }                        
							//$myProperties["snippetHeight"]="226";
					}
					$searchWidthAndHeight="";
					$TMPsearchWidthAndHeight="";

					$aContent=array();	
					$aContent["content"]=$aData[$i]["content"];
					$aContent["properties"]=$myProperties;
					
					$aContent["self_id"]=@$aData[$i]["self_id"];
					$sContent=$tmpClass->snippet($aContent);
									
				}else{
					$sContent=stripslashes($aData[$i]["content"] ?? '');
				}
				$sTemplate=str_replace ("{".$aData[$i]["replace"]."}".$deleteString, $sContent, $sTemplate ?? ''); // Replace placeholder with data from $aData

			}
		}
		
		//Language Support
		if($sTranslationtable!=""){
			//Select database.
			$aTranslationTable= parent::mvc(array("object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select","data" => array(
				"select" => "translation_table.searchtext,translation_table.replacetext",
				"from" => "translation_table",
				"join" => "LEFT JOIN translation ON translation.id=translation_table.id_translation",
				"where" => "translation.prefix=\'".$sTranslationtable."\' and translation_table.language=\'".$sUserlanguage."\'",
				"order" => "LENGTH(searchtext) DESC",
				"limit" => ""
			)));

			for($i=0;$i<count($aTranslationTable);$i++){
				$sTemplate=str_replace ("@@".$aTranslationTable[$i]["searchtext"], htmlspecialchars_decode($aTranslationTable[$i]["replacetext"] ?? ''), $sTemplate ?? ''); // Replace placeholder with data from $aData
			}
		}
		$sTemplate=str_replace ("@@", "", $sTemplate ?? ''); // Replace placeholder with data from $aData

		if($sType=="echo"){echo $sTemplate; return "";} // Echo view
		if($sType=="return")return $sTemplate; // Return view

	}

}
?>