<?php
 /********************************************************************************
 * @Class name: Class np_upload
 * @Description: Upload a file. This Class is in use of np_control_edit Class.
 * 
 * @Software: Netpet MVC Framework 2.1 or higher
 * @Version of this Class: 1.1 (20.09.2011)
 * @Author: Wolfgang Mundigler <www.netpetcms.com>
 * @Copyright 2020: Wolfgang Mundigler

 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation.
 * 
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 * 
 * You should have received a copy of the GNU Affero General Public License along with
 * this program; if not, see http://www.gnu.org/licenses or write to the Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 USA.
 * 
 * You can contact Wolfgang Mundigler at www.netpetcms.com#contact.
 * 
 * The interactive user interfaces in modified source and object code versions
 * of this program must display Appropriate Legal Notices, as required under
 * Section 5 of the GNU Affero General Public License version 3.
 * 
 * In accordance with Section 7(b) of the GNU Affero General Public License version 3,
 * these Appropriate Legal Notices must retain the display of the "Powered by
 * Netpet.at" logo. If the display of the logo is not reasonably feasible for
 * technical reasons, the Appropriate Legal Notices must display the words
 * "Powered by Netpet.at".
 ********************************************************************************/

namespace netpet\model;
class np_upload extends \netpet\core\np_config {
	//Vars
	public $netpetRoot;
		
	//Constructor	
	public function __construct($__data="" , $__value=""){
		//Call extended np_config Class.
		parent::__construct();
				
	}

	 private function getExtension($str):string {
		 $i = strrpos($str,".");         
		 if (!$i) { return ""; }         
		 $l = strlen($str) - $i;         
		 $ext = substr($str,$i+1,$l);         
		 return $ext; 
	 }

	public function save_file($data , $__value=""):string{
		
		//Set Vars
		$newname=$data["newName"];
		$fieldName=$data["fieldName"];
		$fileType=$data["fileType"];
        //$snippetMediaDir=$data["snippetMediaDir"];
        $snippetMediaDir=$this->defaultRootDir."/media";
		if($fileType=="")$fileType="picture";

		@define ("MAX_SIZE",$this->uploadLimitInKb); 
		$errors=0;
		if(isset($_FILES[$fieldName]['name'])) 
		{
			$image=$_FILES[$fieldName]['name'];
			if ($image) 
				{
				$filename = stripslashes($_FILES[$fieldName]['name'] ?? '');
				$extension = $this->getExtension($filename);
				$extension = strtolower($extension);
				if($fileType=="picture"){
					if (($extension != "jpg") && ($extension != "jpeg") && ($extension != "png") && ($extension != "gif") && ($extension != "svg"))
					{
						$errors=1;
					}else{
						$size=filesize($_FILES[$fieldName]['tmp_name']);
						if ($size > MAX_SIZE*1024){
							$errors=1;
						}
	
						$newname=$this->root."media/picture/".$newname;
						$copied = copy($_FILES[$fieldName]['tmp_name'], $newname);
                        if($errors!=1) chmod($newname, 0644);
                        unlink($_FILES[$fieldName]['tmp_name']);
						if (!$copied){
							$errors=1;
						}
					}
				}
				if($fileType=="file"){
			      if (
                            ($extension != "csv") && 
                            ($extension != "pdf") && 
                            ($extension != "docx") && 
                            ($extension != "rtf") && 
                            ($extension != "txt") && 
                            ($extension != "xml") && 
                            ($extension != "doc") && 
                            ($extension != "xlsx") && 
                            ($extension != "xlt") && 
                            ($extension != "webp") &&
                            ($extension != "xls") && 
                            ($extension != "psd") && 
                            ($extension != "eps") && 
                            ($extension != "tiff") && 
                            ($extension != "raw") && 
                            ($extension != "zip") && 
                            ($extension != "bmp") && 
                            ($extension != "jpg") && 
                            ($extension != "jpeg") &&
                            ($extension != "png") &&
                            ($extension != "svg") &&
                            ($extension != "gif")
                        ){
						$errors=1;
					}else{
                      
                        $size=filesize($_FILES[$fieldName]['tmp_name']);
                        if ($size > MAX_SIZE*1024){
                            $errors=1;
                        }

                        $newname=$this->root."media/document/".$newname;
                        $copied = copy($_FILES[$fieldName]['tmp_name'], $newname);
                        if($errors!=1) chmod($newname, 0644);
                        unlink($_FILES[$fieldName]['tmp_name']);
                        if (!$copied){
                            $errors=1;
                        }
                  }
				}
				return $newname.".".$extension;
			}
		}
	}
} 
?>