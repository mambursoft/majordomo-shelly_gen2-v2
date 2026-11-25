<?php
$dictionary=array(
'SHELLY_GEN2_ENDPOINT'=>'API endpoint',
'SHELLY_GEN2_METHOD'=>'HTTP method',
'SHELLY_GEN2_TOKEN'=>'Access token',
'SHELLY_GEN2_REGION'=>'Region / route',
'SHELLY_GEN2_TRACKING'=>'Tracking number',
'SHELLY_GEN2_PAYLOAD'=>'POST payload template',
'SHELLY_GEN2_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'SHELLY_GEN2_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}