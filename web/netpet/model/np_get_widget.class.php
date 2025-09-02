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
class np_get_widget extends \netpet\core\np_config {

    private $prefix = "widgetHtml";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();
    }

    public function render_html($data):string{
        //Vars
        $id=$data["id"];
        //if(!is_int($id)) exit;

        //Get Data from Widget
        $aWidget = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => " * ",
                "from" => "widget",
                "join" => "",
                "where" => "id=".$id,
                "order" => "",
                "limit" => 1
            ]
        ]);

        //Get Data from Widget Maker
        $aWidgetMaker = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "   widget_maker.id,
                                widget_maker.db_field,
                                widget_maker.position,
                                widget_maker.field_type_frontend,
                                widget_maker.title,
                                widget_maker.shortcode,
                                fields.type,
                                fields.class,
                                fields.value,
                                fields.title AS 'field_title'",
                "from" => "widget_maker",
                "join" => "LEFT JOIN fields ON widget_maker.field_type_frontend = fields.id",
                "where" => "field_type_backend > 0 AND knot=".$id,
                "order" => "position ASC",
                "limit" => ""
            ]
        ]);

        //Load Widget View Layer
        parent::mvc(["object" => $this->prefix."Widget", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "../site/widget/".$aWidget[0]["file"],
                "outer" => "index",
                "inner" => "widget"
            ]
        ]);

        //Create Snippet Data Array for Widget Content
        $widgetRowStructure = array();
        for($i=0;$i < count($aWidgetMaker);$i++){
            $widgetRowStructure[] = [ "replace" => $aWidgetMaker[$i]["shortcode"],
                "content" => $aWidgetMaker[$i]["db_field"],
                "properties" => [
                    "snippetType" => $aWidgetMaker[$i]["type"],
                    "snippetClass" => "netpet\snippets\\".$aWidgetMaker[$i]["class"]
                ]
            ];
        }

        //Get Data from Widget Content
        switch ($aWidget[0]["sort"]) {
            case "pasc":
                $sort="position ASC";
                break;
            case "pdesc":
                $sort="position DESC";
                break;
            case "dasc":
                $sort="time_date ASC";
                break;
            case "ddesc":
                $sort="time_date DESC";
                break;
            default:
                $sort="position ASC";
        }
        $aWidgetContent = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => " * ",
                "from" => "widget_content",
                "join" => "",
                "where" => "knot=".$id." AND hidden!='Ja'",
                "order" => $sort,
                "limit" => ""
            ]
        ]);

        //Create Widget Source
        $widgetOutput = "";
        for($i=0;$i<count($aWidgetContent);$i++){
            $widgetRowStructureTMP = $widgetRowStructure;
            for($i2=0;$i2<count($widgetRowStructureTMP);$i2++){
                $widgetRowStructureTMP[$i2]["content"] = $aWidgetContent[$i][$widgetRowStructureTMP[$i2]["content"]]; //Replace Field Name with real content
            }
            //Insert ID into Widget
            $widgetRowStructureTMP[] = [
                "replace" => "id",
                "content" => $i
            ];
            $widgetOutput .= parent::mvc(["object" => $this->prefix."Widget","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "widget",
                    "content" => $widgetRowStructureTMP
                ]
            ]);
        }
        return $widgetOutput;
    }
}
?>