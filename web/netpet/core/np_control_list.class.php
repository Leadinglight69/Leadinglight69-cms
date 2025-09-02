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
class np_control_list extends \netpet\core\np_config
{
	// Declare variables 
	private $oView;
	private $sOuterList;
	private $sInnerList;
	private $aListContent;
	private $iQuantityOfData;
	private $sSliderButton;
	private $sSliderButtonActive;
	private $sSliderBack;
	private $sSliderNext;
	private $sPage;
	private $sQuantityPages;
	private $sDirectionInput;
	private $sSearchTemplate;
	private $sExtraUrlQuery;
	private $sqllimit;
	private $sSortInput;
	private $sPrefix;
	private $jsonData; //JSON object to convert data.
    private $sQuantityRows;
    private $aTableContent;
	
	// Constructor
	public function __construct($data , $__view){

		//Call extended np_config Class
		parent::__construct();
		
		//Decode JSON formated data to a array.
		$__oView=$__view;	
		$__aTableContent=@$data["tableContent"];
		$__aSearchContent=@$data["searchContent"];
		$__sOuterList=@$data["outerList"];
		$__sInnerList=@$data["innerList"];
		$__sSliderButton=@$data["sliderButton"];
		$__sqllimit=@$data["sqllimit"];
		$__sSliderButtonActive=@$data["sliderButtonActive"];
		$__sSliderBack=@$data["sliderBack"];
		$__sSliderNext=@$data["sliderNext"];
		$__sSearchTemplateName=@$data["searchForm"];
		$__sSelect=@$data["select"];
		$__sFrom=@$data["from"];
		$__sJoin=@$data["join"];
		$__sWhere=@$data["where"];
		$__sOrder=@$data["order"];
		$__sDefaultColNum=@$data["defaultColNum"];
		$__sQuantityRows=@$data["quantityRows"];
		$__sQuantityPages=@$data["quantityPages"];
		$__sExtraUrlQuery=@$data["extraUrlQuery"];
		$__sDefaultSortDirection=@$data["defaultSortDirection"];

		//Private vars.
		$this->oView=$__oView;
		$this->sOuterList=$__sOuterList;
		$this->sInnerList=$__sInnerList;
		$this->sqllimit=$__sInnerList;
		$this->sQuantityRows=$__sQuantityRows;
		$this->aTableContent=$__aTableContent;
		$this->sSliderButton=$__sSliderButton;		
		$this->sSliderButtonActive=$__sSliderButtonActive;
		$this->sSliderBack=$__sSliderBack;
		$this->sSliderNext=$__sSliderNext;
		$this->sQuantityPages=$__sQuantityPages;
		$this->sExtraUrlQuery=$__sExtraUrlQuery;
		$this->sPrefix=$data["sessionPrefix"];
		if(@$this->sPrefix=="")$this->sPrefix="mylist";
		$sOrder=$__sOrder;
		if($__sDefaultColNum=="")$__sDefaultColNum=1;
		
		//Vars
		$sPrevSortInput = parent::variable(["name" => $this->sPrefix."Sort","default" => $__sDefaultColNum,"integer" => true,"session" => true,"cookie" => false]);
        $sSortInput = parent::variable(["name" => $this->sPrefix."Sort","default" => $__sDefaultColNum,"integer" => true,"session" => true,"cookie" => false],@$_GET[$this->sPrefix."Sort"]);
        $this->sDirectionInput = parent::variable(["name" => $this->sPrefix."Direction","default" => "","integer" => false,"session" => true,"cookie" => false],@$_GET[$this->sPrefix."Direction"]);
        $sPageInput = parent::variable(["name" => $this->sPrefix."Page","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_GET[$this->sPrefix."Page"]);
        $sPage = parent::variable(["name" => $this->sPrefix."Page","default" => 0,"integer" => true,"session" => true,"cookie" => false],@$_GET["page"]);
        
		if($sPage!=0)$sPageInput=$sPage;
		$this->sSortInput = $sSortInput;	
		
		if($sSortInput!=$sPrevSortInput ){
			//$this->sDirectionInput="down";
		}
		if($this->sDirectionInput=="" ){
			$this->sDirectionInput=$__sDefaultSortDirection;
		}
		
		// Count data
		$iQuantity = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "COUNT(*)",
                "from" => $__sFrom,
                "join" => $__sJoin,
                "where" => $__sWhere,
                "order" => $sOrder,
                "limit" => 1
            ]
        ]);

		$this->iQuantityOfData=@$iQuantity[0][0];
	
		// Order by users choice 
		if($this->sDirectionInput=="down" || $this->sDirectionInput==""){$this->sDirectionInput="up";}else{$this->sDirectionInput="down";}
		if($sSortInput > 0){		
			for( $i=1 ; $i <= count($this->aTableContent) ; $i++ ){
				if($sSortInput == $i)$sOrder=$this->aTableContent[$i-1]["databaseField"];
			}	
			if($sOrder){
				if($this->sDirectionInput=="down"){$sOrder.=" DESC";}else{$sOrder.=" ASC";}
			}
		}

		// Limiting input value of page. 
		$this->sPage=$sPageInput;
		$iCountPages = ceil($this->iQuantityOfData / $this->sQuantityRows);
		if($this->sPage > $iCountPages)$this->sPage=$iCountPages;
		
		// Limit 
		$iStartLimit=($this->sQuantityRows)*(($this->sPage-1));
		if(($iStartLimit*1) < 0)$iStartLimit=0;
		
		$sLimit=$iStartLimit.",".$this->sQuantityRows;
		
		// Select from database 
		 $this->aListContent = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => $__sSelect,
                "from" => $__sFrom,
                "join" => $__sJoin,
                "where" => $__sWhere,
                "order" => $sOrder,
                "limit" => $sLimit
            ]
        ]);
		
		//Search form 
		$aSearchContent="";
       // $formData="";
		$aFormData=array();
        
		for( $i=0 ; $i < count($__aSearchContent) ; $i++ ){
			
			//Vars
			$filedName=@$__aSearchContent[$i]["replace"];
			$filedContent=@$__aSearchContent[$i]["content"];
			$filledProperties=@$__aSearchContent[$i]["properties"];
			
			//Encode JSON formated data.	
			if($filedName!==""){
                $aFormData[]=[
                    "replace" => $filedName,
                    "content" => $filedContent,                
                    "properties" => @$__aSearchContent[$i]["properties"]
                ];
			}
		}

		//Create search form template.
		$REQUESTURI = $this->variable(["name" => "REQUEST_URI","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['REQUEST_URI']);
        $SCRIPT_NAME = $this->variable(["name" => "SCRIPT_NAME","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['SCRIPT_NAME']);
        
        $aFormData[]=[
            "replace" => "formLink",
            "content" => $SCRIPT_NAME
        ];
        $aFormData[]=[
            "replace" => "seoFormLink",
             "content" => $REQUESTURI
        ];
        $this->sSearchTemplate = $this->oView->template([
            "inner" => $__sSearchTemplateName,
            "content" => $aFormData
        ]);
	}
	
	private function pageslider():mixed {
		$iCountPages = ceil($this->iQuantityOfData / $this->sQuantityRows);
		$sButtons=NULL;
		$REQUESTURI = $this->variable(["name" => "REQUEST_URI","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['REQUEST_URI']);
        $SCRIPT_NAME = $this->variable(["name" => "SCRIPT_NAME","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['SCRIPT_NAME']);
        
		//Back button 
		$iBackPage=$this->sPage-1;
		if($iBackPage<=0)$iBackPage=1;
		$aBackContent="";
		
		if($this->sPage > 1){
			$sButtons = $this->oView->template([
                "inner" => $this->sSliderBack,
                "content" => [
                    [
                        "replace" => "link",
                        "content" => $SCRIPT_NAME."?".$this->sPrefix."Page=".$iBackPage.$this->sExtraUrlQuery
                    ],[
                        "replace" => "seoLink",
                        "content" => $REQUESTURI."/?".$this->sPrefix."Page=".$iBackPage.$this->sExtraUrlQuery
                    ],[
                        "replace" => "first",
                        "content" => $SCRIPT_NAME."?".$this->sPrefix."Page=1".$this->sExtraUrlQuery
                    ],[
                        "replace" => "seoFirst",
                        "content" => $REQUESTURI."/?".$this->sPrefix."Page=1".$this->sExtraUrlQuery
                    ]        
                ]
            ]);
		}

		//Page links 
		if($iCountPages>=2){
			
			for( $i=0 ; $i < $iCountPages ; $i++ ){
				
				//Content of buttons
                $iPlus=$i+1;
                $aButtonContent=[[
                    "replace" => "number",
                    "content" => $iPlus
                ],[
                    "replace" => "link",
                    "content" => $SCRIPT_NAME."?".$this->sPrefix."Page=".$iPlus.$this->sExtraUrlQuery
                ],[
                    "replace" => "seoLink",
                    "content" => $REQUESTURI."/?".$this->sPrefix."Page=".$iPlus.$this->sExtraUrlQuery
                ]];

				//Button
				if(($i >= $this->sPage - $this->sQuantityPages )&&(($i+1) < $this->sPage + $this->sQuantityPages )){
					if($this->sPage== $i+1){						
						//Active button
						$sButtons .= $this->oView->template([
                            "inner" => $this->sSliderButtonActive,
                            "content" => $aButtonContent
                        ]);
					}else{						
						//Standard button
						$sButtons .= $this->oView->template([
                            "inner" => $this->sSliderButton,
                            "content" => $aButtonContent
                        ]);
					}
				}				
			}
		}
		
		// Next button 
		$iNextPage=$this->sPage+1;
		if($iNextPage>$iCountPages)$iNextPage=$iCountPages;
		
		if((($this->sPage) < $iCountPages)&&($iCountPages>1)){
			$sButtons .= $this->oView->template([
                "inner" => $this->sSliderNext,
                "content" => [
                    [
                        "replace" => "link",
                        "content" => $SCRIPT_NAME."?".$this->sPrefix."Page=".$iNextPage.$this->sExtraUrlQuery
                    ],[
                        "replace" => "seoLink",
                        "content" => $REQUESTURI."/?".$this->sPrefix."Page=".$iNextPage.$this->sExtraUrlQuery
                    ],[
                        "replace" => "last",
                        "content" => $SCRIPT_NAME."?".$this->sPrefix."Page=".$iCountPages.$this->sExtraUrlQuery
                    ],[
                        "replace" => "seoLast",
                        "content" => $REQUESTURI."/?".$this->sPrefix."Page=".$iCountPages.$this->sExtraUrlQuery
                    ]
                ]
            ]);
		}
			
		return $sButtons;
	}
	
	public function listContent($__data="" , $__view=""):array{
		return $this->aListContent;
	}
	public function quantityOfData($__data="" , $__view=""):int{
		return $this->iQuantityOfData;
	}
	public function output($__data="" , $__view=""):string{
		$sInner=NULL;
		for( $i=0 ; $i < count($this->aListContent) ; $i++ ){
			$aInnerContent=array();
			for( $t=0 ; $t < count($this->aTableContent) ; $t++ ){
                
                if(isset($this->aTableContent[$t]["databaseField"])==1){
                    
                    //Vars
                    $filedName=$this->aTableContent[$t]["replace"];                
                    $filedContent=$this->aTableContent[$t]["databaseField"];
                    $filledProperties=@$this->aTableContent[$t]["properties"];

                    //Create inner content.
                    $aInnerContent[]=[
                        "replace" => $filedName, 
                        "content" => @$this->aListContent[$i][$filedContent],
                        "self_id" => @$this->aListContent[$i]["id"],    
                        "properties" => $filledProperties
                    ];
                }
			
			}
			
			//Inner content
            $aInnerContent[]=[
                "replace" => "id",
                "content" => $this->aListContent[$i]["id"]            
            ];
            $aInnerContent[]=[
                "replace" => "number",
                "content" => $i            
            ];
			$sInner .= $this->oView->template([
                "inner" => $this->sInnerList,
                "content" => $aInnerContent
            ]);
			
		}
			
		// Slider 
		$sSlider = $this->pageslider();

		// Search 
		$sSearch = $this->sSearchTemplate;
		
		// Content for output 
		$aOuterContent=array();
		
		// Create link for sorting table 
		$REQUESTURI = $this->variable(["name" => "REQUEST_URI","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['REQUEST_URI']);
        $SCRIPT_NAME = $this->variable(["name" => "SCRIPT_NAME","default" => "","integer" => false,"session" => false,"cookie" => false,"urlSecure" => true],$_SERVER['SCRIPT_NAME']);
        
		for( $i=1 ; $i <= count($this->aTableContent) ; $i++ ){
            
            $aOuterContent[]=[
                "replace" => "sortLink".$i,
                "content" => $SCRIPT_NAME."?".$this->sPrefix."Sort=".$i."&".$this->sPrefix."Direction=".$this->sDirectionInput.$this->sExtraUrlQuery            
            ];
            $aOuterContent[]=[
                "replace" => "sortSeoLink".$i,
                "content" => $REQUESTURI."/?".$this->sPrefix."Sort=".$i."&".$this->sPrefix."Direction=".$this->sDirectionInput.$this->sExtraUrlQuery            
            ];

            $takeValue=@$this->aTableContent[$i]["takeValue"];
            if($takeValue!=""){
                $aOuterContent[]=[
                    "replace" => $this->aTableContent[$i]["replace"],
                    "content" => $takeValue            
                ];
            }
            
			if(($this->sSortInput==$i)&&($this->sDirectionInput=="up")){
                $aOuterContent[]=[
                    "replace" => "active".$i,
                    "content" => "activeSortUp"             
                ];
                                  
			}else if(($this->sSortInput==$i)&&($this->sDirectionInput=="down")){
                $aOuterContent[]=[
                    "replace" => "active".$i,
                    "content" => "activeSortDown"             
                ];
			}else{
                $aOuterContent[]=[
                    "replace" => "active".$i,
                    "content" => ""             
                ];
			}
			
		}	
		if(count($this->aListContent)==0){
            $aOuterContent[]=[
                "replace" => "tr",
                "content" => "<tr><td colspan='8'>@@Keine Daten gefunden!</td></tr>"
            ];
		}else{
             $aOuterContent[]=[
                "replace" => "tr",
                "content" => $sInner
            ];
		}
		
		//Load Template
        $aOuterContent[]=[
            "replace" => "slider",
            "content" => $sSlider                
        ];
        $aOuterContent[]=[
            "replace" => "search",
            "content" => $sSearch            
        ];
		$sOuter = $this->oView->template([
            "inner" => $this->sOuterList,
            "content" => $aOuterContent
        ]);

		return $sOuter;
	}
}
?>