<?php
include 'class/antispam.php';

if(strpos($message, '!weather') === 0 or strpos($message, '/weather') === 0 or strpos($message, '.weather') === 0){


$spamResult = isSpamming($userId);
if ($spamResult !== false) {
bot('sendMessage', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "<b>Antispam! 
Wait $spamResult More Seconds To Use Me Again.</b>",
    'reply_to_message_id' => $message_id,
    'parse_mode' => 'html'
]);
return;
}  

//============MAIN CODE=============//
  
$location = substr($message, 9);
if(empty($location)){

  bot('sendMessage', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "<b>Give me a city Name!</b>",
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'html'
    ]);
} else {

$weatherToken = "89ef8a05b6c964f4cab9e2f97f696c81"; 

   $curl = curl_init();
   curl_setopt_array($curl, [
CURLOPT_URL => "http://api.openweathermap.org/data/2.5/weather?q=$location&appid=$weatherToken",
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_ENCODING => "",
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 50,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => "GET",
	CURLOPT_HTTPHEADER => [
		"Accept: */*",
        "Accept-Language: en-GB,en-US;q=0.9,en;q=0.8,hi;q=0.7",
        "Host: api.openweathermap.org",
        "sec-fetch-dest: empty",
		"sec-fetch-site: same-site"
  ],
]);


$content = curl_exec($curl);
curl_close($curl);
$resp = json_decode($content, true);

$weather = $resp['weather'][0]['main'];
$description = $resp['weather'][0]['description'];
$temp = $resp['main']['temp'];
$humidity = $resp['main']['humidity'];
$feels_like = $resp['main']['feels_like'];
$country = $resp['sys']['country'];
$name = $resp['name'];
$kelvin = 273;
$celcius = $temp - $kelvin;
$feels = $feels_like - $kelvin;
$weatherresult = ("<b>Weather Tool 🌩
━━━━━━━━━━━━━━━
<code>$location</code>
<code>$weather</code>
<code>$celcius °C</code>
<code>$feels °C</code>
<code>$humidity</code>
<code>$country</code>
━━━━━━━━━━━━━━━</b>");

bot('sendMessage', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "$weatherresult",
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'html'
    ]);
}
}


