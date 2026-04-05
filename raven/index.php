<?php


$botToken = ''; //££ 8521943886:AAH706_FhtVg-7J2woe-Ukg9X7Hh0mFDlnge ///
$website = "https://api.telegram.org/bot" . $botToken;
$update = file_get_contents('php://input');
$update = json_decode($update, true);

$My_ID           = "id"; # id hereee
$chatname        = $update["message"]["chat"]["title"]; 
$newusername     = $update["message"]["new_chat_member"]["username"];
$newgId          = $update["message"]["new_chat_member"]["id"];
$newfirstname    = $update["message"]["new_chat_member"]["first_name"];
$new_chat_member = $update["message"]["new_chat_member"];
$message         = $update["message"]["text"];
$message_id      = $update["message"]["message_id"];
$chatId          = $update["message"]["chat"]["id"];
$username2       = $update["message"]["from"]["username"];
$firstname       = $update["message"]["from"]["first_name"];
$cdata2          = $update["callback_query"]["data"];
$cchatid2        = $update["callback_query"]["message"]["chat"]["id"]; 
$username2       = $update["callback_query"]["from"]["username"];
$firstname2      = $update["callback_query"]["from"]["first_name"];
$userId2         = $update["callback_query"]["from"]["id"];
$cmessage_id2    = $update["callback_query"]["message"]["message_id"]; 
$username3       = ('@'.$username);
// $username3       = '@'.$username2;
 $info            = json_encode($update, JSON_PRETTY_PRINT); 
$emojid = '❌';
$emojil = '✅';
$owner = '<code>@Eleosvanberg</code>';///
$cofuid = '1212';
$cofuid2 = '1212';
$cofuid3 = '1212';
    

$update = json_decode(file_get_contents("php://input"));

$chat_id = $update->message->chat->id;

$userId = $update->message->from->id;

$userIdd = $update->message->reply_to_message->from->id;

$firstnamee = $update->message->reply_to_message->from->first_name;

$firstname = $update->message->from->first_name;

$lastname = $update->message->from->last_name;

$username = $update->message->from->username;

$chattype = $update->message->chat->type;

$replytomessageis = $update->message->reply_to_message->text;

$replytomessagei = $update->message->reply_to_message->from->id;

$replytomessageiss = $update->message->reply_to_message;

$data = $update->callback_query->data;

$callbackfname = $update->callback_query->from->first_name;

$callbacklname = $update->callback_query->from->last_name;

$callbackusername = $update->callback_query->from->username;

$callbackchatid = $update->callback_query->message->chat->id;

$callbackuserid = $update->callback_query->message->reply_to_message->from->id;

$callbackmessageid = $update->callback_query->message->message_id;

$callbackfrom = $update->callback_query->from->id;

$callbackmessage = $update->callback_query->message->text;

$callbackid = $update->callback_query->id;

$text = $update->message->text;
 


//===========START============//
if (strpos($text, "/start") === 0 || strpos($text, "!start") === 0 || strpos($text, ".start") === 0) {


  
bot('sendmessage',[
        'chat_id'=>$chat_id,
       'text'=>"<b>🤖 Bot Status: Active ✅

📢 For announcements and updates, join us 👉 <a href='t.me/Rna_Updates'>here.</a>

💡 Tip: To use Alpha in your group, make sure to set it as an admin.</b>",
   'parse_mode' => 'html',
            'reply_to_message_id' => $message_id,
                'disable_web_page_preview'=>true,
            'reply_markup' => json_encode([
                'inline_keyboard' => [
          [ ['text' => "🔎 Menu", 'callback_data' => "gates"]],
                ],
            ]),
        ]);
    }   


//=========CMDS============//
if (strpos($text, "/cmds") === 0 || strpos($text, "!cmds") === 0 || strpos($text, ".cmds") === 0) {

bot('sendmessage',[
        'chat_id'=>$chat_id,
       'text'=>"<b>🤖 Bot Status: Active ✅

📢 For announcements and updates, join us 👉 <a href='t.me/Rna_Updates'>here.</a>

💡 Tip: To use Alpha in your group, make sure to set it as an admin.</b>",
            'parse_mode' => 'html',
            'reply_to_message_id' => $message_id,
       'disable_web_page_preview'=>true,      	   
            'reply_markup' => json_encode([
                'inline_keyboard' => [
          [ ['text' => "🔎 Menu", 'callback_data' => "gates"]],
                ],
            ]),
        ]);
    }   
//============TOOLS==============//
  if($data == "tools"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
'text'=>"<b>🛠 Other Commands

🔍 Telegram Info:
Get details associated with your Telegram account.
Command: /id or /me

💳 BIN Info:
Retrieve information for a specific Bank Identification Number.
Command: /bin {6-digit bin}
Example: /bin 412236

Weather ☁️:
To Check Weather In Your
City 
Command: /weather [cityname] 
🗝️ Sk Key:
Stripe Key [ Sk] 
Command: /sk or .sk</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"gates"]]
  ],'resize_keyboard'=>true])
  ]);
  }

//=============GATES===============//
 if($data == "gates"){
bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
    'text'=>"<b>❓ How can I assist you today?

🌟 Stay updated for the latest features and improvements!

💎 Upgrade to Premium for exclusive benefits.</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard' => [
        [
          ['text'=>'🔐Auth Gates', 'callback_data'=>"auth"],                                    ['text'=> '⚡Charge Gates', 'callback_data'=>"charge"]],
          [['text'=>'💳CC Killer [Coming Soon]', 'callback_data'=>"ki"],
          ['text' => "⚒️Other Commands", 'callback_data' => "tools"],
         ],
[                   ['text'=> '🛒 Buy Premium', 'url'=>"t.me/b3owner"],   
                  ]
                  
        ], 'resize_keyboard' => true])
  ]);
  }
  
//==============BACK=============//
//==========BACK 2===========//
  
  //gates////
 if($data == "pp"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
'text'=>"<b>PayPal Gates
    
 PayPal Auth 
/pay ✅ Active | 09/08/2024

[+] Adding more...</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"auth"]]
  ],'resize_keyboard'=>true])
  ]);
  } 
  
  if($data == "auth"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
    'text'=>"<b>Braintree Gates
    
Braintree Auth 1
/chk ✅ Active | 06/08/24

Braintree Auth 2
/cvv ✅ Active | 06/08/24

Braintree Auth 3 
/sex ✅ Active | 11/08/24

Braintree Auth 4
/btr ✅ Active | 11/08/24

[+] Adding more...</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"gates"]]
  ],'resize_keyboard'=>true])
  ]);
  }
  
  
  if($data == "stchg"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
    'text'=>"<b>Stripe Gates
    
  Stripe 10$
/str ✅ Active | 09/08/2024

  Stripe 1$
/stp ✅ Active | 09/08/2024
[+] Adding more...</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"charge"]]
  ],'resize_keyboard'=>true])
  ]);
  }
  if($data == "ppchg"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
    'text'=>"<b>PayPal Gates
    
  PayPal 0.01$
/ppa ✅ Active | 09/08/2024

[+] Adding more...</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"charge"]]
  ],'resize_keyboard'=>true])
  ]);
  }
  if($data == "b3chg"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
    'text'=>"<b>Braintree Gates
    
  Braintree 16$
/chg ✅ Active | 09/08/2024

[+] Adding more...</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
  [['text'=>"↩️",'callback_data'=>"charge"]]
  ],'resize_keyboard'=>true])
  ]);
  }

//=============CHARGE===============//
  if($data == "charge"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
'text'=>"<b>⚡ Charge Gates
Initiates a charge on the card by deducting the specified amount from the cardholder's account.

🔧 Usage
Format: [command] CC|MM|YYYY|CVV
Example: /at 4833160215879047|07|2026|819</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
        [['text'=>"Braintree", 'callback_data'=>"b3chg"],
                ['text'=>"PayPal Pro", 'callback_data'=>"ppchg"]],
                
  [['text'=>"Stripe",'callback_data'=>"stchg"],
      
      ['text'=>"↩️",'callback_data'=>"gates"]]
  ],'resize_keyboard'=>true])
  ]);
  } 
  






//=============AUTH================//
  if($data == "authh"){
    bot('editMessageText',[
    'chat_id'=>$callbackchatid,
    'message_id'=>$callbackmessageid,
'text'=>"<b>🔐 Auth Gates
Verifies the card's validity and ensures that the data matches the information on file with the issuing bank for that card.

🔧 Usage
Format: [command] CC|MM|YYYY|CVV
Example: /chk 4833160215879047|07|2026|819</b>",
    'parse_mode'=>'html',
    'disable_web_page_preview'=>true,
    'reply_markup'=>json_encode(['inline_keyboard'=>[
        [['text'=>"Braintree", 'callback_data'=>"b3"],
                ['text'=>"PayPal Pro", 'callback_data'=>"pp"]],
  [['text'=>"↩️",'callback_data'=>"gates"]]
  ],'resize_keyboard'=>true])
  ]);
  }
  
  
  



//=============FUNCTIONS==============//
function clean($string) {
  $text = preg_replace("/\r|\n/", " ", $string);
     $str1 = preg_replace('/\s+/', ' ', $text);
$str = preg_replace("/[^0-9]/", " ", $str1);
$string = trim($str, " ");
$lista = preg_replace('/\s+/', ' ', $string);
   return $lista; 
}


function multiexplode($delimiters, $string){
$one = str_replace($delimiters, $delimiters[0], $string);
$two = explode($delimiters[0], $one);
return $two;
}


function SetAdmin($data)
{
        $file = fopen("admins.txt", "a+");
        fwrite($file, $data . PHP_EOL);
        fclose($file);
$link = mysqli_connect("localhost", "u330734560_azuna", "Sifat@2000", "u330734560_azuna");
$sql = "INSERT INTO PERSONS (userid, role, username, credits) VALUES( '$data', '[ADMIN]', '$username', '99999999') ";
$result = mysqli_query($link, $sql);
mysqli_close($link);
        
    }    

function SetPremium($data)
{
        $file = fopen("premiums.txt", "a+");
        fwrite($file, $data . PHP_EOL);
        fclose($file);
    }    
    
    function SetPremiuma($data)
{
        $file = fopen("premiumsa.txt", "a+");
        fwrite($file, $data . PHP_EOL);
        fclose($file);
    }    
function sendMessage1($message) {
       $message = urlencode($message);
        $url = $GLOBALS[website]."/sendMessage?chat_id=".$chat_id."&text=".$message."&parse_mode=HTML";
        file_get_contents($url);
        
}
function SetSeller($data)
{
        $file = fopen("sellers.txt", "a+");
        fwrite($file, $data . PHP_EOL);
        fclose($file);
    }  

function AddGroup($data)
{
        $file = fopen("groups.txt", "a+");
        fwrite($file, $data . PHP_EOL);
        fclose($file);
    }


function gibarray($message){
    // $cuted = substr($message, 6);
    return explode("\n", $message);
}

function time1($val)
{
    $endtime = microtime(true);
    $time = $endtime - $val;
    $time = substr($time, 0, 4);
    return $time;
    }



function replyMessage($chat_id, $text, $reply_to_message_id, $reply_markup = null) {
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => $text,
        'reply_to_message_id' => $reply_to_message_id,
        'reply_markup' => $reply_markup
    ]);
}




//HORAS COMPLETAS
ini_set('date.timezone', 'America/Bogota');
$horac = date("h:i:s A");
$hora = date("hA");
$horario = '';

//Buenos D铆as
if ($hora == '06AM') {
    $horario = 'Good morning馃彊';
}if ($hora == '07AM') {
    $horario = 'Good morning馃彊';
}if ($hora == '08AM') {
    $horario = 'Good morning馃彊';
}if ($hora == '09AM') {
    $horario = 'Good morning馃彊';
}if ($hora == '10AM') {
    $horario = 'Good mornings馃彊';
}if ($hora == '11AM') {
    $horario = 'Good morning馃彊';
}if ($hora == '11:59:59 AM') {
    $horario = 'Good morning馃彊';
}

//Buenas Tardes
if ($hora == '12PM') {
    $horario = 'Good afternoon馃寗';
}if ($hora == '01PM') {
    $horario = 'Good afternoon馃寗';
}if ($hora == '02PM') {
    $horario = 'Good afternoon馃寗';
}if ($hora == '03PM') {
    $horario = 'Good afternoon馃寗';
}if ($hora == '04PM') {
    $horario = 'Good afternoon馃寗';
}if ($hora == '05PM') {
    $horario = 'Good afternoon馃寗';
}if ($horac == '05:59:59 PM') {
    $horario = 'Good afternoon馃寗';
}

//Buenas Noches
if ($hora == '06PM') {
    $horario = 'good evening馃寖';
}if ($hora == '07PM') {
    $horario = 'good evening馃寖';
}if ($hora == '08PM') {
    $horario = 'Good evening馃寖';
}if ($hora == '09PM') {
    $horario = 'Good evening馃寖';
}if ($hora == '10PM') {
    $horario = 'Good evening馃寖';
}if ($hora == '11PM') {
    $horario = 'Good evening馃寖';
}if ($horac == '11:59:59 PM') {
    $horario = 'Good evening馃寖';
}

//Vez a mimir, ya es tarde, naa es broma.
if($hora == '12AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($hora == '01AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($hora == '02AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($hora == '03AM') {
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($hora == '04AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($hora == '05AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}if($horac == '05:59:59 AM'){
  $horario = 'Vez a mimir, ya es tarde, naa es broma.';
}



ignore_user_abort(true);
set_time_limit(0);
function bot($method, $datas = [])
{
    global $botToken;
    $url = "https://api.telegram.org/bot" . $botToken . "/" . $method;

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($datas),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        // Manejar el error de cURL
        return false;
    } else {
        // Decodificar la respuesta
        $result = json_decode($response, true);

        if ($result['ok']) {
            // La solicitud fue exitosa
            return $result['result'];
        } else {
            // Manejar el error de la API de Telegram
            return false;
        }
    }
}


function capture($string, $start, $end)
{
  $str = explode($start, $string);
  $str = explode($end, $str[1]);
  return $str[0];
}


function logsummary($summary){
    global $config;
    bot('sendmessage',[
        'chat_id'=>$config['logsID'],
        'text'=>$summary,
        'parse_mode'=>'html'
        
    ]);
}
function sendMessage2($chatId, $message, $message_id)
{
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.telegram.org:443/bot'.$GLOBALS['botToken'].'/sendMessage');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'HTTP/1.1 200 OK'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{"chat_id":"'.$chatId.'","text":"'.$message.'","reply_to_message_id":"'.$message_id.'","parse_mode":"HTML"}');
        $result = curl_exec($ch);
    }

function add_days($timestamp,$days){
    $future = $timestamp + (60*60*24*str_replace('d','',$days));
    return $future;
}

function add_minutes($timestamp,$minutes){
    $future = $timestamp + (60*str_replace('m','',$minutes));
    return $future;
}



function array_in_string($str, array $arr) {
    foreach($arr as $arr_value) { 
        if (stripos($str,$arr_value) !== false) return true; 
    }
    return false;
}
function editMessage($chat_id,$message_id,$text,$reply_markup){
	bot('editMessageText',[
	'chat_id'=>$chat_id,
	'message_id'=>$message_id,
	'text'=>$text,
	'reply_markup'=>$reply_markup]);
}

function forwardMessage($chatid,$from_chat_id,$message_id){
	bot('forwardMessage',[
	'chat_id'=>$chatid,
	'from_chat_id'=>$from_chat_id,
	'message_id'=>$message_id]);
}

function copyMessage($chatid,$from_chat_id,$message_id){
	bot('copyMessage',[
	'chat_id'=>$chatid,
	'from_chat_id'=>$from_chat_id,
	'message_id'=>$message_id]);
}

function sendPhoto($chat_id,$photo,$keyboard){
	bot('sendPhoto',[
	'chat_id'=>$chat_id,
	'photo'=>$photo,
	'reply_markup'=>$keyboard]);
}



function send_reply($chatId, $message_id, $keyboard, $message) {
    global $website;
    $url = $website . "/sendMessage?chat_id=" . $chatId . "&text=" . urlencode($message) . "&reply_to_message_id=" . $message_id . "&parse_mode=HTML&reply_markup=" . $keyboard;
    $response = file_get_contents($url);
    
    if ($response === FALSE) {
        error_log("Failed to send message: " . $url);
    }
    
    return json_decode($response, TRUE)['result']['message_id'];
}


function edit_sent_message($chatId, $message_id, $message) {
    global $website;
    $url = $website . "/editMessageText?chat_id=" . $chatId . "&message_id=" . $message_id . "&text=" . urlencode($message) . "&parse_mode=HTML";
    $response = file_get_contents($url);

    if ($response === FALSE) {
        error_log("Failed to edit message: " . $url);
    }
    return $response;
}


function sendVideox($chatId, $videoURL, $caption, $keyboard) {
    global $botToken;
    $url = "https://api.telegram.org/bot$botToken/sendVideo?chat_id=$chatId&video=$videoURL&caption=" . urlencode($caption) . "&parse_mode=HTML&reply_markup=$keyboard";
    file_get_contents($url);
}



function reply_tox($chatId,$message_id,$keyboard,$message) {
    global $website;
    $url = $website."/sendMessage?chat_id=".$chatId."&text=".$message."&reply_to_message_id=".$message_id."&parse_mode=HTML&reply_markup=".$keyboard."";
    return file_get_contents($url);
}

function deleteM($chatId,$message_id){
    global $website;
    $url = $website."/deleteMessage?chat_id=".$chatId."&message_id=".$message_id."";
    file_get_contents($url);
}


function edit_message($chatId,$message,$message_id_1) {
  sendChatAction($chatId,"type");
   $url = $GLOBALS['website']."/editMessageText?chat_id=".$chatId."&text=".$message."&message_id=".$message_id."&parse_mode=HTML&disable_web_page_preview=True";
	file_get_contents($url);
}



//============FOR EACH==============//
foreach (glob("functions/*.php") as $filename) {
    require_once $filename;
}

foreach (glob("tools/*.php") as $filename) {
    require_once $filename;
}

foreach (glob("gates/*.php") as $filename) {
    require_once $filename;
}

foreach (glob("class/*.php") as $filename) {
    require_once $filename;
}

foreach (glob("database/*.txt") as $filename) {
    require_once $filename;
}

foreach (glob("admin/*.php") as $filename) {
    require_once $filename;
}

foreach (glob("bincache/*.txt") as $filename) {
    require_once $filename;
}



?>
