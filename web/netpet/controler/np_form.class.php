<?php
/********************************************************************************
 * @File name: np_form.php
 * @Description: Forms for Website.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (08.02.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_form extends \netpet\core\np_config
{
    // Declare Variables
    private $prefix = "form";
    private $template = "form.html";
    private $HTML;
    private $wait = "-60 minutes";//-60 minutes, -1 second, -10 minutes
    private $trys = 2; // + one first try
    private $spamError = "";

    // Constructor
    public function __construct($data, $__value){

        //Call extended np_config Class.
        parent::__construct();

        //Call Methods
        self::viewInit(); //Load View Layer
        self::templateInit();
        //self::output();
    }

    public function viewInit():void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$this->template,
                "outer" => "index",
                "inner" => "edit,editThanx,validationError,noip,spam"
            ]
        ]);
        //Load Mail View Layers
        parent::mvc(["object" => $this->prefix."Mail", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/form_mail.html",
                "outer" => "view",
                "inner" => "mail"
            ]
        ]);
        parent::mvc(["object" => $this->prefix."UserMail", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/form_user_mail.html",
                "outer" => "view",
                "inner" => "mail"
            ]
        ]);
    }
    public function spamCounter():void{
        //Check if IP Sent a Form the Last 60 Minutes
        $Date = date("Y-m-d H:i:s",time());
        $duration2wait = date('Y-m-d H:i:s', strtotime($Date.' '.$this->wait));
        $ip=$_SERVER["REMOTE_ADDR"];
        $aSpam = parent::mvc(["object" => "formDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "id,ip,keyline,updatetime,count",
                "from" => "spam_protect",
                "join" => "",
                "where" => "updatetime >='".$duration2wait."' AND ip = '".$ip."'",
                "order" => "",
                "limit" => "1"
            ]
        ]);
        if(count($aSpam)>=1){
            parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                "data" => [
                    "to" => "spam_protect",
                    "where" => "id = ".$aSpam[0]["id"],
                    "data" => [
                        ["tableField"=>"count","value" =>($aSpam[0]["count"] + 1)]
                    ]
                ]
            ]);
        }else{
            parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                "data" => [
                    "to" => "spam_protect",
                    "where" => "",
                    "data" => [
                        ["tableField"=>"count","value" => "1" ],
                        ["tableField"=>"ip","value" => $ip ]
                    ]
                ]
            ]);
        }
    }
    public function spamProtect($keyline):bool{
        //Check if IP Sent a Form the Last 60 Minutes
        $Date = date("Y-m-d H:i:s",time());
        $duration2wait = date('Y-m-d H:i:s', strtotime($Date.' '.$this->wait));
        $ip=$_SERVER["REMOTE_ADDR"];
        $aSpam = parent::mvc(["object" => "formDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "id,ip,keyline,updatetime,count",
                "from" => "spam_protect",
                "join" => "",
                "where" => "updatetime >='".$duration2wait."' AND ip = '".$ip."'",
                "order" => "",
                "limit" => "1"
            ]
        ]);
        if($ip==""){
            $this->spamError = "noip";
            return true;
        }else if(count($aSpam)>=1){
            //Spam detected
            if($aSpam[0]["count"] > $this->trys){
                //Maximum Trys reached - Abort Form
                $this->spamError = "spam";
                return true;
            }else{
                //Everything is Okay
                $this->spamError = "";
                return false;
            }
        }else{
            return false;
        }
    }

    public function templateInit():void{
        $action = parent::variable(["name" => "action","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);
        $f = parent::variable(["name" => "f","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["f"]);
        $sendtoMail="";
        if($f==1)$sendtoMail="vertrieb@werkbank.pro";
        $isSpam=false;
        if($action=="edit"){
            $isSpam=self::spamProtect("");
        }
        if($isSpam==true && $this->spamError == "noip"){
            //echo "<br>No IP was detected";
            $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "noip",
                    "content" => ""
                ]
            ]);
        }else if($isSpam==true && $this->spamError == "spam"){
            //echo "<br>Spam was detected";
            $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "spam",
                    "content" => [
                        ["replace"=>"trys","content" => $this->trys]
                    ]
                ]
            ]);
        }else{
            //Load Edit Controller
            parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
                "construct" => [
                    "object" => $this->prefix."View",
                    "select" => "*",
                    "from" => "contact",
                    "join" => "",
                    "where" => "",
                    "edit" => "edit",
                    "thanks" => "editThanx",
                    "involvedTables" => [
                        [
                            "saveToTable" => "contact",
                            "dbPrimaryKey" => "contact.id",
                            "id" => ""
                        ]
                    ],
                    "content" => [
                        [
                            "replace" => "id",
                            "mysqlField" => "id"
                        ],[
                            "replace" => "sendto",
                            "mysqlField" => "sendto",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "defaultValue" => $sendtoMail,
                            "properties" => [
                                "snippetType" => "dropdown",
                                "snippetFieldName" => "sendto",
                                "snippetClass" => "netpet\snippets\\np_snippet_form",
                                "snippetTableName" => "sendto",
                                "snippetLanguage" => "subject",
                                "snippetKnotName" => "value",
                                "snippetCssId" => "",
                                "snippetCssClass" => "dropdown",
                                "snippetProps" => ""
                            ]
                        ],[
                            "replace" => "country",
                            "mysqlField" => "country",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "defaultValue" => $sendtoMail,
                            "properties" => [
                                "snippetType" => "dropdown_inline",
                                "snippetFieldName" => "country",
                                "snippetClass" => "netpet\snippets\\np_snippet_form",
                                "snippetValue" => "@@Bitte Land wählen *&amp;empty,&Ouml;sterreich,Deutschland,Schweiz,Afghanistan,Albania,Algeria,Andorra,Angola,Anguilla,Antigua and Barbuda,Argentina,Armenia,Aruba,Ascension Island,Australia,Azerbaijan,Bahamas,Bahrain,Bangladesh,Barbados,Belarus,Belgium,Belize,Benin,Bermuda,Bhutan,Bolivia,Bosnia-Herzegovina,Botswana,Brazil,Brunei,Bulgaria,Burkina Faso,Burundi,Cambodia,Cameroon,Canada,Canary Islands,Cape Verde,Cayman Islands,Central African Republic,Ceuta,Chad,Chile,China,Colombia,Comoros,Congo,Cook Islands,Costa Rica,Cote d Ivoire,Croatia,Cuba,Cyprus,Czech,Democratic Peoples Republic of Korea,Democratic Republic of CongoRepublic,Denmark,Djibouti,Dominica,Dominican Republic,Ecuador,Egypt,El Salvador,Equatorial Guinea,Eritrea,Estonia,Ethiopia,Falkland,Faroe Islands,Fiji,Finland,France,French Guiana,French Polynesia,Gabon,Gambia,Georgia,Ghana,Gibraltar,Great Britain,Greece,Greenland,Grenada,Guadeloupe,Guatemala,Guernsey,Guinea-Bissau,Guinea,Guyana,Haiti,Honduras,Hungary,India,Indonesia,Iran,Iraq,Ireland,Israel,Italy,Jamaica,Japan,Jordan,Kazakhstan,Kenya,Kiribati,Kosovo,Kuwait,Kyrgyzstan,Laos,Latvia,Lebanon,Lesotho,Liberia,Libya,Liechtenstein,Lithuania,Luxembourg,Macao,Macedonia,Madagascar,Malawi,Malaysia,Maldives,Mali,Malta,Marshall Islands,Martinique,Mauritania,Mauritius,Mayotte,Mexico,Micronesia,Moldova,Monaco,Mongolia,Montenegro,Montserrat,Morocco,Mozambique,Myanmar,Namibia,Nauru,Nepal,Netherlands Antilles,Netherlands,New Caledonia,New Zealand,Nicaragua,Niger,Nigeria,Northern Ireland,Norway,Oman,Pakistan,Palau,Panama,Papua New Guinea,Paraguay,Peru,Philippines,Pitcairn Islands,Poland,Portugal,Qatar,Republic of Korea,Reunion,Romania,Russian Federation,Rwanda,Saint Vincent and the Grenadines,Samoa,San Marino,Sao Tome and Principe,Saudi Arabia,Senegal,Serbia,Seychelles,Sierra Leone,Singapore,Slovakia,Slovenia,Solomon Islands,Somalia,South Africa,Spain,Sri Lanka,St. Helena,St. Lucia,St. Pierre and Miquelon,Sudan,Suriname,Swaziland,Sweden,Syria,tables Brit Virgin Islands,Taiwan,Tajikistan,Tanzania,Thailand,Timor- Leste,Togo,Tonga,Trinidad and Tobago,Tristan da Cunha,Tunisia,Turkey,Turkmenistan,Turks andCaicos,Tuvalu,Uganda,Ukraine,United Arab Emirates,United States of America,Uruguay,Uzbekistan,Vanuatu,Vatican,Venezuela,Vietnam,Wallis and Futuna,Yemen,Zimbabwe",
                                "snippetTableName" => "sendto",
                                "snippetLanguage" => "name",
                                "snippetKnotName" => "value",
                                "snippetCssId" => "",
                                "snippetCssClass" => "dropdown w100",
                                "snippetProps" => ""
                            ]
                        ],[
                            "replace" => "sex",
                            "mysqlField" => "sex",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => [
                                "snippetType" => "dropdown",
                                "snippetFieldName" => "sex",
                                "snippetClass" => "netpet\snippets\\np_snippet_form",
                                "snippetTableName" => "gender",
                                "snippetLanguage" => "de",
                                "snippetKnotName" => "value",
                                "snippetCssId" => "",
                                "snippetCssClass" => "dropdown",
                                "snippetProps" => ""
                            ]
                        ],[
                            "replace" => "firstname",
                            "mysqlField" => "firstname",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => ["snippetFieldName" => "firstname","snippetProps" => "placeholder='Vorname *' title='Vorname *' ","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "lastname",
                            "mysqlField" => "lastname",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => ["snippetFieldName" => "lastname","snippetProps" => "placeholder='Nachname *' title='Nachname *' ","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "company",
                            "mysqlField" => "company",
                            "saveToTable" => "contact",
                            "validate" => "",
                            "properties" => ["snippetFieldName" => "company","snippetProps" => "placeholder='Firma' title='Firma' ","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "zip",
                            "mysqlField" => "zip",
                            "saveToTable" => "contact",
                            "validate" => "float",
                            "properties" => ["snippetFieldName" => "zip","snippetProps" => "placeholder='PLZ *' title='PLZ *' ","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "city",
                            "mysqlField" => "city",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => ["snippetFieldName" => "city","snippetProps" => "placeholder='Ort *' title='Ort *' ","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "email",
                            "mysqlField" => "email",
                            "saveToTable" => "contact",
                            "validate" => "email",
                            "properties" => ["snippetFieldName" => "email","snippetProps" => "placeholder='E-Mail *' title='E-Mail *' ","snippetType" => "email","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "tel",
                            "mysqlField" => "tel",
                            "saveToTable" => "contact",
                            "validate" => "",
                            "properties" => ["snippetFieldName" => "tel","snippetProps" => "placeholder='Telefonnummer' title='Telefonnummer '","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "input","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "message",
                            "mysqlField" => "message",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => ["snippetFieldName" => "message","snippetProps" => "placeholder='Nachricht *' title='Nachricht *' ","snippetType" => "textarea","snippetCssId" => "","snippetCssClass" => "area","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ],[
                            "replace" => "dsgvo",
                            "mysqlField" => "dsgvo",
                            "saveToTable" => "contact",
                            "validate" => "string",
                            "properties" => ["snippetFieldName" => "dsgvo","snippetValue" => "ok", "snippetProps" => "placeholder='AGBs akzeptieren *' title='AGBs akzeptieren *' ","snippetType" => "checkbox","snippetCssId" => "","snippetCssClass" => "checkbox","snippetClass" => "netpet\snippets\\np_snippet_form"]
                        ]
                    ]
                ]
            ]);
            $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
            $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);
            if($saved_now==true){
                $selected_data = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "selected_data"]);
                if(count($selected_data)>=1){
                    $ip=$_SERVER["REMOTE_ADDR"];
                    parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                        "data" => [
                            "to" => "contact",
                            "where" => "id = ".$selected_data["id"],
                            "data" => [
                                ["tableField"=>"ip","value" =>$ip]
                            ]
                        ]
                    ]);

                    self::spamCounter();
                    $aSendTo = parent::mvc(["object" => "sendToDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                        "data" => [
                            "select" => "*",
                            "from" => "sendto",
                            "join" => "",
                            "where" => "value ='".$selected_data["sendto"]."'",
                            "order" => "",
                            "limit" => "1"
                        ]
                    ]);

                    $aAnrede = parent::mvc(["object" => "sendToDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                        "data" => [
                            "select" => "*",
                            "from" => "gender",
                            "join" => "",
                            "where" => "value ='".$selected_data["sex"]."'",
                            "order" => "",
                            "limit" => "1"
                        ]
                    ]);

                    // Load Mail Template
                    $mail = parent::mvc(["object" => $this->prefix."Mail","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "mail",
                            "content" => [
                                ["replace"=>"sendto","content" => $selected_data["sendto"]],
                                ["replace"=>"sex","content" => @$aAnrede[0]["de"]],
                                ["replace"=>"firstname","content" => $selected_data["firstname"]],
                                ["replace"=>"lastname","content" => $selected_data["lastname"]],
                                ["replace"=>"company","content" => $selected_data["company"]],
                                ["replace"=>"zip","content" => $selected_data["zip"]],
                                ["replace"=>"city","content" => $selected_data["city"]],
                                ["replace"=>"email","content" => $selected_data["email"]],
                                ["replace"=>"tel","content" => $selected_data["tel"]],
                                ["replace"=>"country","content" => $selected_data["country"]],
                                ["replace"=>"message","content" => str_replace("\n","<br>",$selected_data["message"] ?? '')]
                            ]
                        ]
                    ]);

                    //Send Admin Mail
                    parent::mvc(["object" => "admin_mail","class" => "netpet\model\\np_mail_smtp","construct" => [
                        "Subject" => "Kontakt über die Webseite - ".@$aSendTo[0]["subject"],
                        "Body" => $mail ,
                        "AddAddress" => @$aSendTo[0]["value"],
                    ]]);
                    parent::mvc(["object" => "admin_mail","class" => "np_mail_smtp","method" => "send","data" => ""]);

                    // Load User Mail Template
                    $userMail = parent::mvc(["object" => $this->prefix."UserMail","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "mail",
                            "content" => ""
                        ]
                    ]);

                    //Send User Mail
                    parent::mvc(["object" => "user_mail","class" => "netpet\model\\np_mail_smtp","construct" => [
                        "Subject" => "Wir haben Ihre Nachricht erhalten - ".$this->email_fromname,
                        "Body" => $userMail ,
                        "AddAddress" => @$selected_data["email"],
                    ]]);
                    parent::mvc(["object" => "user_mail","class" => "np_mail_smtp","method" => "send","data" => ""]);
                }
            }
        }
    }

    public function output($__data="" , $__value="" ):string{
        //Output View Layer
        return parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "return",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ]
                ]
            ]
        ]);
    }

}