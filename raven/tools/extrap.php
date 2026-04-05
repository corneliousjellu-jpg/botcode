<?php

if(strpos($message, '.ex') === 0 or strpos($message, '/ex') === 0 or strpos($message, '.ex') === 0){


//==========MAIN FUNC============//
function random_strings($length_of_string) 
{$str_result = '0123456789'; 
    return substr(str_shuffle($str_result),   0, $length_of_string); 
}
function mes_strings($length_of_string) 
{$str_result = '123456789'; 
return substr(str_shuffle($str_result),   0, $length_of_string); 
}
function ano_strings($length_of_string) 
{$str_result = '23456789'; 
return substr(str_shuffle($str_result),   0, $length_of_string); 
}

$test = ''.random_strings(6).'';
$binlista = substr($message, 4);
$bincut = substr("$binlista", 0, 6);
$ccextrap = ''.random_strings(6).'xxxx';
$extra = 'xxxx';
$binexcc = "$bincut".$ccextrap;
$binexmes = '0'.mes_strings(1).'';
$binexano = mt_rand(2024, 2033);
error_reporting(0);


  $messageidtoedit3 = bot('sendmessage',[
          'chat_id'=>$chat_id,
          'text'=>"<b>Processing...</b>",
          'parse_mode'=>'html',
          'reply_to_message_id'=> $message_id,

        ]);
        $messageidtoextra = capture(json_encode($messageidtoedit3), '"message_id":', ',');


$binmsg = ("<b>Card Extrap 📂
━━━━━━━━━━━━━━
<code>$binlista</code>
<code>$binexcc|$binexmes|$binexano</code></b>");

              bot('editMessageText',[
                'chat_id'=>$chat_id,
                'message_id'=>$messageidtoextra,
                'text'=>"$binmsg",
                'parse_mode'=>'html',
                'disable_web_page_preview'=>'true'
                
            ]);}
      
        


  







  