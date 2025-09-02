<?php
/********************************************************************************
 * @File name: np_user.php
 * @Description: User for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_user extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "user";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);

        //Vars
        $this->job = $data["job"];

        //Call Methods
        switch ($this->job) {
            case "edit":
                self::viewInit('edit,editThanx,validationError',$this->prefix.'Edit.html');
                self::edit();
                break;
            case "delete":
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                self::delete();
                break;
            default:
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                self::list();
                break;
        }
        self::output(); //Load Login or Admin UI
    }

    private function viewInit($__parts="" , $__file="" ):void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$__file,
                "outer" => "view",
                "inner" => $__parts
            ]
        ]);
    }

    private function delete():void{
         /**********************
         * Job: Delete row
         **********************/
        //Vars
        $i=0;
        $myCount=0;
        $rowsNum = parent::variable(["name" => "rowsNumUser","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumUser"]);
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :

                //Select database - explorer_files
                $aFileToDelete = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                    "data" => [
                        "select" => " user.id, user.photo ",
                        "from" => "user",
                        "join" => "",
                        "where" => "id='".$oPost."'",
                        "order" => "id DESC",
                        "limit" => 1
                    ]
                ]);
                $sFile=$aFileToDelete[0]["photo"];

                //Delete User Photo
                if(@$sFile!=""){
                    if(@file_exists($this->root."media/picture/".$sFile)){
                        unlink($this->root."media/picture/".$sFile);
                    }
                }

                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "user",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete template
        if($myCount==1){
            $counted=$myCount.' @@Benutzer wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Benutzer wurden gelöscht!';
        }
        $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "deleted",
                "content" => [
                    [
                        "replace" => "counted",
                        "content" => $counted
                    ]
                ]
            ]
        ]);
    }
    private function list():void{
         /**********************
         * Job: Show List
         **********************/
        //Var
        $reset = parent::variable(["name" => "reset","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["reset"]);

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "rowsNumUser","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "userSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            $sSearchRights = parent::variable(["name" => "rightsSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            $sUserGroup = parent::variable(["name" => "user_group","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "rowsNumUser","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumUser"]);
            $sSearchValue = parent::variable(["name" => "userSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["userSearch"]);
            $sSearchRights = parent::variable(["name" => "rightsSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["rightsSearch"]);
            $sUserGroup = parent::variable(["name" => "user_group","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["user_group"]);
        }

        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((user.nickname LIKE '%".$sSearchValue."%') or (user.email LIKE '%".$sSearchValue."%') or (user.firstname LIKE '%".$sSearchValue."%') or (user.lastname LIKE '%".$sSearchValue."%'))";
        if($sSearchRights!="") $where .= " and ((user.rights = '".$sSearchRights."'))";
        if($sUserGroup!="") $where .= " and ((user.user_group = '".$sUserGroup."'))";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => " user.id, user.nickname,user.email,user.rights,rights.value,rights.name,user_group.name AS 'groupname'",
                "from" => "user",
                "join" => "  LEFT JOIN rights ON rights.value = user.rights 
                             LEFT JOIN user_group ON user_group.id = user.user_group",
                "where" => " user.id != 0 ".$where,
                "extraUrlQuery" => "&job=",
                "sessionPrefix" => $this->prefix,
                "object" => $this->prefix."View",
                "outerList" => "outerList",
                "innerList" => "innerList",
                "sliderButton" => "sliderButton",
                "sliderButtonActive" => "sliderButtonActive",
                "sliderBack" => "sliderBack",
                "sliderNext" => "sliderNext",
                "searchForm" => "searchForm",
                "defaultSortDirection" => "down",
                "defaultColNum" => 1,
                "quantityRows" => $rowsNum,
                "quantityPages" => 10,
                "searchContent" => [
                    [
                        "replace" => "value1",
                        "content" => $sSearchValue,
                        "properties" => ["snippetProps" => "","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form","snippetType" => "input","snippetFieldName" => "userSearch"]
                    ],[
                        "replace" => "rights",
                        "content" => $sSearchRights,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "rightsSearch",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "rights",
                            "snippetLanguage" => "name",
                            "snippetKnotName" => "value",
                            "snippetFirstOptionText" => "@@Alle Rechte",
                            "snippetFirstOptionValue" => "",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "user_group",
                        "content" => $sUserGroup,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "user_group",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "user_group",
                            "snippetLanguage" => "name",
                            "snippetKnotName" => "id",
                            "snippetFirstOptionText" => "Alle Benutzergruppen",
                            "snippetFirstOptionValue" => "",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "rows",
                        "content" => $rowsNum,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "rowsNumUser",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "rows_num",
                            "snippetLanguage" => "default",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ],
                "tableContent" => [
                    ["replace" => "td1","databaseField" => "nickname"],
                    ["replace" => "td2","databaseField" => "email"],
                    ["replace" => "td3","databaseField" => "name"],
                    ["replace" => "td4","databaseField" => "groupname"]
                ]
            ]
        ]);
        $this->HTML = parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list","method" => "output"]);
    }

    private function edit():void{
         /**********************
         * Job: Edit Data
         **********************/
        //Vars
        $id = parent::variable(["name" => "id","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["id"],@$_POST["id"]);
        $rights = parent::variable(["name" => "rights","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["rights"],@$_POST["rights"]);
        if($rights=="1"){
            $salt = parent::variable(["name" => "usernickname","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["usernickname"],@$_POST["usernickname"]);
        }else{
            $salt = parent::variable(["name" => "email","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["email"],@$_POST["email"]);
        }

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   user.id, 
                                user.nickname AS 'usernickname',
                                user.email,
                                user.rights,
                                user.academic,
                                user.userlanguage,
                                user.password AS 'userpassword',
                                user.firstname,
                                user.description,
                                user.lastname,
                                user.company,
                                user.url,
                                user.phone,
                                user.street,
                                user.city,
                                user.zip,
                                user.country,
                                user.gender,
                                user.user_group,
                                user.photo",

                "from" => "user",
                "join" => "",
                "where" => " user.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "user",
                        "dbPrimaryKey" => "user.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "nickname",
                        "saveToTable" => "user",
                        "mysqlField" => "usernickname",
                        "tableField" => "nickname",
                        "validate" => "",
                        "properties" => ["snippetFieldName" => "usernickname","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "email",
                        "saveToTable" => "user",
                        "mysqlField" => "email",
                        "validate" => "email",
                        "properties" => ["snippetFieldName" => "email","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "password",
                        "saveToTable" => "user",
                        "mysqlField" => "userpassword",
                        "tableField" => "password",
                        "md5" => true,
                        "md5_salt" => $salt,
                        "properties" => ["snippetFieldName" => "userpassword","snippetType" => "md5password","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "user_group",
                        "saveToTable" => "user",
                        "mysqlField" => "user_group",
                        "validate" => "string",
                        "properties" => [
                            "snippetFirstOptionText" => "@@Bitte wählen",
                            "snippetFirstOptionValue" => "",
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "user_group",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "user_group",
                            "snippetLanguage" => "name",
                            "snippetKnotName" => "id",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "photo",
                        "saveToTable" => "user",
                        "mysqlField" => "photo",
                        "properties" => [
                            "snippetType" => "pictureupload",
                            "snippetFieldName" => "photo",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetWidth" => "250",
                            "snippetCssId"=> "photo"
                        ]
                    ],[
                        "replace" => "rights",
                        "saveToTable" => "user",
                        "mysqlField" => "rights",
                        "validate" => "string",
                        "properties" => [
                            "snippetFirstOptionText" => "@@Bitte wählen",
                            "snippetFirstOptionValue" => "",
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "rights",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "rights",
                            "snippetLanguage" => "name",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "userlanguage",
                        "saveToTable" => "user",
                        "mysqlField" => "userlanguage",
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "userlanguage",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "language",
                            "snippetLanguage" => "en",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "firstname",
                        "saveToTable" => "user",
                        "mysqlField" => "firstname",
                        "properties" => ["snippetFieldName" => "firstname","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "lastname",
                        "saveToTable" => "user",
                        "mysqlField" => "lastname",
                        "properties" => ["snippetFieldName" => "lastname","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "company",
                        "saveToTable" => "user",
                        "mysqlField" => "company",
                        "properties" => ["snippetFieldName" => "company","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "url",
                        "saveToTable" => "user",
                        "mysqlField" => "url",
                        "properties" => ["snippetFieldName" => "url","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "description",
                        "saveToTable" => "user",
                        "mysqlField" => "description",
                        "properties" => [
                            "snippetType" => "wysiwyg",
                            "snippetFieldName" => "description",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetRows" => "7",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "phone",
                        "saveToTable" => "user",
                        "mysqlField" => "phone",
                        "properties" => ["snippetFieldName" => "phone","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "street",
                        "saveToTable" => "user",
                        "mysqlField" => "street",
                        "properties" => ["snippetFieldName" => "street","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "city",
                        "saveToTable" => "user",
                        "mysqlField" => "city",
                        "properties" => ["snippetFieldName" => "city","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "zip",
                        "saveToTable" => "user",
                        "mysqlField" => "zip",
                        "properties" => ["snippetFieldName" => "zip","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "academic",
                        "saveToTable" => "user",
                        "mysqlField" => "academic",
                        "properties" => ["snippetFieldName" => "academic","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "country",
                        "saveToTable" => "user",
                        "mysqlField" => "country",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "country",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Bitte wählen&amp;empty,Austria,Germany,Italy,Slovakia,Slovenia,Czech,Hungary,Belgium,Bulgaria,Denmark,Estonia,Finland,France,Greece,Great Britain,Northern Ireland,Ireland,Latvia,Lithuania,Luxembourg,Malta,Monaco,Netherlands,Poland,Portugal,Romania,Sweden,Spain,Ceuta,Canary Islands,Cyprus,Egypt,Albania,Algeria,Andorra,Armenia,Azerbaijan,Bosnia-Herzegovina,Faroe Islands,Georgia,Gibraltar,Greenland,Guernsey,Israel,Liechtenstein,Croatia,Kosovo,Lebanon,Libya,Morocco,Macedonia,Moldova,Montenegro,Norway,Russian Federation,San Marino,Serbia,Switzerland,Syria,Tunisia,Turkey,Ukraine,Vatican,Belarus,Ethiopia,Bahrain,Benin,Burkina Faso,Cote d Ivoire,Djibouti,Eritrea,Gambia,Ghana,Guinea,Guinea-Bissau,Iraq,Iran,Yemen,Jordan,Cameroon,Canada,Cape Verde,Kazakhstan,Qatar,Kyrgyzstan,Kuwait,Liberia,Mali,Marshall Islands,Mauritania,Micronesia,Niger,Nigeria,Oman,Palau,Saudi Arabia,Senegal,Sierra Leone,Somalia,Sudan,Tajikistan,Togo,Chad,Turkmenistan,Uzbekistan,United Arab Emirates,United States of America,Central African Republic,Afghanistan,Angola,Anguilla,Antigua and Barbuda,Equatorial Guinea,Argentina,Aruba,Ascension Island,Bahamas,Bangladesh,Barbados,Belize,Bermuda,Bhutan,Bolivia,Botswana,Brazil,tables Brit Virgin Islands,Brunei,Burundi,Chile,China,Costa Rica,Dominica,Dominican Republic,Ecuador,El Salvador,Falkland,French Guiana,Gabon,Grenada,Guadeloupe,Guatemala,Guyana,Haiti,Honduras,India,Indonesia,Jamaica,Japan,Cayman Islands,Cambodia,Kenya,Colombia,Comoros,Congo,Democratic Republic of CongoRepublic,Democratic Peoples Republic of Korea,Republic of Korea,Cuba,Laos,Lesotho,Macao,Madagascar,Malawi,Malaysia,Maldives,Martinique,Mauritius,Mayotte,Mexico,Mongolia,Montserrat,Mozambique,Myanmar,Namibia,Nepal,Nicaragua,Netherlands Antilles,Pakistan,Panama,Paraguay,Peru,Philippines,Reunion,Rwanda,Sao Tome and Principe,Seychelles,Zimbabwe,Singapore,Sri Lanka,St. Helena,St. Lucia,St. Pierre and Miquelon,Saint Vincent and the Grenadines,South Africa,Suriname,Swaziland,Taiwan,Tanzania,Thailand,Timor- Leste,Trinidad and Tobago,Tristan da Cunha,Turks andCaicos,Uganda,Uruguay,Venezuela,Vietnam,Australia,Cook Islands,Fiji,French Polynesia,Kiribati,Nauru,New Caledonia,New Zealand,Papua New Guinea,Pitcairn Islands,Solomon Islands,Samoa,Tonga,Tuvalu,Vanuatu,Wallis and Futuna",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "gender",
                        "saveToTable" => "user",
                        "mysqlField" => "gender",
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "gender",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "gender",
                            "snippetLanguage" => "de",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
    }

    private function output($__data="" , $__value="" ):void{
        //Output View Layer
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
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