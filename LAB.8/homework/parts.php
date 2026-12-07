<?php
// prices live on the server, the total is never taken from the browser
define("PARTS", array(
    "tires"      => array("label" => "Tires",            "price" => 350, "max" => 8),
    "oil"        => array("label" => "Engine oil (4L)",  "price" => 120, "max" => 10),
    "sparkplugs" => array("label" => "Spark plugs",      "price" => 25,  "max" => 12),
    "brakepads"  => array("label" => "Brake pads (set)", "price" => 180, "max" => 4),
    "battery"    => array("label" => "Battery",          "price" => 400, "max" => 2)
));

define("CITIES", array("jeddah" => "Jeddah", "makkah" => "Makkah", "riyadh" => "Riyadh", "dammam" => "Dammam"));
define("MAKES", array("toyota" => "Toyota", "hyundai" => "Hyundai", "nissan" => "Nissan", "ford" => "Ford", "other" => "Other"));
define("PAYMENTS", array("cash" => "Cash on delivery", "mada" => "Mada", "applepay" => "Apple Pay"));
define("DELIVERY_FEE", 30);
