<?php
/********************************************************************************
 * @File name: password.php
 * @Description: Login for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (09.02.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2023: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load Settings Controller.
$output = $netpet->mvc(["object" => "Password","class" => "netpet\core\\np_control_password", "construct" => ""]);