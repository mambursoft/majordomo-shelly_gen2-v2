<?php
$dictionary=array(
'SHELLY_GEN2_ENDPOINT'=>'Адрес API',
'SHELLY_GEN2_METHOD'=>'HTTP-метод',
'SHELLY_GEN2_TOKEN'=>'Токен доступа',
'SHELLY_GEN2_REGION'=>'Регион / маршрут',
'SHELLY_GEN2_TRACKING'=>'Номер отправления',
'SHELLY_GEN2_PAYLOAD'=>'Шаблон POST-запроса',
'SHELLY_GEN2_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'SHELLY_GEN2_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}