<?php
$dictionary=array(
'SHELLY_GEN2_ENDPOINT'=>'Адреса API',
'SHELLY_GEN2_METHOD'=>'HTTP-метод',
'SHELLY_GEN2_TOKEN'=>'Токен доступу',
'SHELLY_GEN2_REGION'=>'Регіон / маршрут',
'SHELLY_GEN2_TRACKING'=>'Номер відправлення',
'SHELLY_GEN2_PAYLOAD'=>'Шаблон POST-запиту',
'SHELLY_GEN2_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'SHELLY_GEN2_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}