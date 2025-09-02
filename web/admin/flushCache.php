<?php
/********************************************************************************
 * @File name: flushCache.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (20.09.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load Login Controller
$netpet->mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
$netpet->mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);
$flushCache = $netpet->variable(["name" => "flushCache","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["flushCache"]);
if($flushCache==1){
    //Flush Cache
    $netpet->mvc(["object" => "create_sitemap","class" => "netpet\core\\np_control_sitemap","method" => "create_sitemap"]);
    echo $netpet->mvc(["object" => "Cache","class" => "netpet\core\\np_control_cache","method" => "flush_cache"]);
}else{
    //Count Cache
    echo $netpet->mvc(["object" => "Cache","class" => "netpet\core\\np_control_cache","method" => "count_cache"]);
}
