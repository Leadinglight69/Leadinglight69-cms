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

namespace netpet\model;
class np_database extends \netpet\core\np_config {

	//Declare Variables
	private $sPrintSQL=false;

	public function __construct($__data="" , $__value=""){

			global $dbConnectionTmp;
			parent::__construct();
			
			if(is_object($dbConnectionTmp)){
				$this->dbConnection = $dbConnectionTmp;
			}else{
				$this->dbConnection = mysqli_connect($this->hostName, $this->user, $this->password, $this->dbName)or die("Database error");
				mysqli_set_charset( $this->dbConnection, $this->charSet);
				$dbConnectionTmp = $this->dbConnection;
				//echo "New Connection";
			}
			if ($this->dbConnection === false){
				return false;
			}else{
				return true;
			}
									
	}

	//Select from database. 
	public function select($__data , $__value=""){
		
		//If data is set or not.
		if(isset($__data)!=1){			
		
			//Return false, no data was found.
			return false;
			
		}else {		
		
			//Decode JSON formated data to a array.
			/*if(is_array($__data)){	*/
				$dataArray=$__data;
			/*}else{
				$dataArray=$this->jsonData->decode($__data);
			}*/
			//Declare Variables
			$sSelect=stripslashes($dataArray["select"] ?? '');
			$sFrom=stripslashes($dataArray["from"] ?? '');
			$sJoin=stripslashes($dataArray["join"] ?? '');
			$sWhere=stripslashes($dataArray["where"] ?? '');
			$sOrderBy=stripslashes($dataArray["order"] ?? '');
			$sLimit=stripslashes($dataArray["limit"] ?? '');
			
			$aDataRecords = array();
	
			$sSql = "SELECT $sSelect FROM $sFrom";
			if ($sJoin != ""){
				$sSql .= " $sJoin";
			}
			if ($sWhere != ""){
				$sSql .= " WHERE $sWhere";
			}
			if ($sOrderBy != ""){
				$sSql .= " ORDER BY $sOrderBy";
			}
			if ($sLimit != ""){
				$sSql .= " LIMIT $sLimit";
			}
			if($this->sPrintSQL===true)print($sSql."<br/>");
 			$return = $this->dbConnection->query($sSql) or die($sSql); 
			if ($return === false){
				trigger_error("ALERT: DB SELECT FAILED", E_USER_ERROR);
			}else{
				while($aDataRecord= mysqli_fetch_array($return)){
					array_push($aDataRecords, $aDataRecord);
				}
			}
			
			return $aDataRecords;
		}
	}
	
	//Insert to database.
	public function save($__data , $__value=""){
		
		
		//Decode JSON formated data to a array.
		$dataArray=$__data;

		//Declare Variables
		$sTable=$dataArray["to"];
		$aDatabaseRow=$dataArray["data"];
		$sWhereToSave=$dataArray["where"];	
		
		$sTableFieldNames="";
		$sTableFieldValues="";
		$iIdExisting=0;	
		
		//Check sql�s WHERE statement.
		if($sWhereToSave!=""){
			$aIdExisting=$this->select(array(
				"select"=>" count(*) ",
				"from"=>$sTable,
				"join"=>"",
				"where"=>$sWhereToSave,
				"order"=>"",
				"limit"=>""
			));
			$iIdExisting=$aIdExisting[0]["count(*)"];
		}
		
		//Update or insert.
		if($iIdExisting>=1){
			$sTableFieldValues="";
			for($i=0;$i<count($aDatabaseRow);$i++)
			{
				if(isset($aDatabaseRow[$i]["tableField"])==1){
					$sTableFieldValues .= ", `".$aDatabaseRow[$i]["tableField"]."` = '" .  $this->dbConnection->real_escape_string($aDatabaseRow[$i]["value"]) . "'";
				}
			}
			$sTableFieldValues = substr($sTableFieldValues,2);
			$sSql = "UPDATE $sTable SET $sTableFieldValues WHERE $sWhereToSave";
		}else{
			for($i=0;$i<count($aDatabaseRow);$i++)
			{
				if(isset($aDatabaseRow[$i]["tableField"])==1){
					//Replace placeholder with data from $aData.
					$sTableFieldNames .= ", `".$aDatabaseRow[$i]["tableField"]."`"; 
					
					//Replace placeholder with data from $aData
					$sTableFieldValues .= ", '".$this->dbConnection->real_escape_string ($aDatabaseRow[$i]["value"])."'"; 
				}
			}
			$sTableFieldNames = substr($sTableFieldNames,2);
			$sTableFieldValues = substr($sTableFieldValues,2);
			$sSql = "INSERT INTO `$sTable` ($sTableFieldNames) VALUES ($sTableFieldValues)";
		}

		if($this->sPrintSQL===true)print($sSql."<br/>");
		$return = $this->dbConnection->query($sSql) or die($sSql); 
		return $return;		
		if ($return == false){
			trigger_error("ALERT: DB INSERT FAILED", E_USER_ERROR);
		}	
	} 
	//Delete from database.
	public function delete($__data , $__value="")
	{
	
		//Decode JSON formated data to a array.
		$dataArray=$__data;

		//Declare Variables
		$sFrom=$dataArray["from"];
		$sWhere=$dataArray["where"];	
		
		$sSql = "DELETE FROM $sFrom WHERE $sWhere";
		if($this->sPrintSQL===true)print($sSql."<br/>");		
		$this->dbConnection->select_db($this->dbName);
		$return = $this->dbConnection->query($sSql) or die($sSql); 
			
		if ($return == false)
		{
			trigger_error($lang["lang_db_delete_error"], E_USER_ERROR);
			return false;
		}else{
			return true;
		}
	}
	//Get data row.
	public function count_rows($__data , $__value="")
	{
		//Decode JSON formated data to a array.
		$dataArray=$__data;
		
		$sSelect=$dataArray["select"];
		$sFrom=$dataArray["from"]; 
		$sWhere=$dataArray["where"];

		$sSql = "SELECT count(" . $sSelect . ") as anzahl FROM $sFrom WHERE $sWhere";
		if($this->sPrintSQL===true)print($sSql."<br/>");
		$this->dbConnection->select_db($this->dbName);
		$return = $this->dbConnection->query($sSql) or die($sSql); 	
		if ($_return == false)
		{
			return trigger_error($lang["lang_db_delete_error"], E_USER_ERROR);
		}
		$row = mysql_fetch_array($_return);
		return $row['anzahl'];				
	}
	
	//Delete all data from table.
	public function delete_all_table_content($__data , $__value=""){
		
		//Decode JSON formated data to a array.
		$dataArray=$__data;		
		$sTable=$dataArray["table"];
		
		$sSql = "TRUNCATE TABLE `$sTable`";
		if($this->sPrintSQL===true)print($sSql."<br/>");
		$this->dbConnection->select_db($this->dbName);
		$return = $this->dbConnection->query($sSql) or die($sSql); 	
		if ($return == false){
			trigger_error("ALERT: DELETE FROM DB FAILED", E_USER_ERROR);
			return false;
		}else{
			return true;
		}
	}

	//Last database record.
	public function last_data_Record($__data="" , $__value="")
	{
		return $this->dbConnection->insert_id;
	}
	
	//Return connection id
	public function get_connection($__data="" , $__value=""){		
		return $this->dbConnection;	
	}

} 
?>