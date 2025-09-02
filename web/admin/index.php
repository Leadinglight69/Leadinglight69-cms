<?php
 /********************************************************************************
 * @File name: index.php
 * @Description: This File is the base for W-MM Admin.
 * 
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (08.06.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Set Language
$netpet->variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

//Load View Layer
$netpet->mvc(["object" => "Admin","class" => "netpet\controler\\np_admin",
    "construct" => ""
]);