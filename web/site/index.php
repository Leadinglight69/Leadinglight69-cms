<?php
/********************************************************************************
 * @File name: index.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (16.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/
//Start Microtime
$time_start = microtime(true);

//Load Netpet MVC Framework
$cache=true;
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load Website
$output = $netpet->mvc(["object" => "Index","class" => "netpet\controler\\np_index", "method" =>  "initWebsite"]);
$cache_status = $netpet->mvc(["object" => "Index","class" => "netpet\controler\\np_index", "method" =>  "cache_status"]);
if($output=="" || $netpet->cacheHtml == false || $cache_status == 'no'){
    $netpet->mvc(["object" => "Index","class" => "netpet\controler\\np_index", "method" =>  "viewInit"]);
    $netpet->mvc(["object" => "Index","class" => "netpet\controler\\np_index", "method" =>  "metaInit"]);
    $output = $netpet->mvc(["object" => "Index","class" => "netpet\controler\\np_index",
        "method" => "output"
    ]);
}

//End Microtime
$time_end = microtime(true);
$execution_time = ($time_end - $time_start);
$memory=memory_get_usage()/1000000;
echo str_replace(array("{mb}","{seconds}"),array($memory,$execution_time),$output ?? '');