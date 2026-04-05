<?php

if (strpos($text, "/fake") === 0) {
  
$countryCode = trim(substr($text, 6)); 
        
            if (!empty($countryCode)) {
                
                $response = file_get_contents("https://randomuser.me/api/?nat={$countryCode}&inc=location");
        
                if ($response) {
                    $data = json_decode($response, true);
        
                    if (isset($data['results'][0]['location'])) {
                        $location = $data['results'][0]['location'];
        
                        $address = [
                            'country' => $location['country'],
                            'state' => isset($location['state']) ? $location['state'] : 'Sin estado',
                            'city' => $location['city'],
                            'postcode' => $location['postcode'],
                            'street' => $location['street']['name'],
                            'number' => !empty($location['street']['number']) ? $location['street']['number'] : 'Sin número',
                        ];
        
                        $message = "<b>Random Adress Generator
━━━━━━━━━━━━━━━
{$address['country']}
{$address['state']}
{$address['city']}
{$address['street']}
{$address['postcode']}
{$address['number']}
━━━━━━━━━━━━━━━</b>";
       
                        $messageidtoedit1 = bot('sendMessage', [
'chat_id' => $chat_id,
'text' => $message,
'parse_mode' => 'html',
'reply_to_message_id' => $message_id
]);
                    } else {
                        bot('sendMessage', [
                            'chat_id' => $chat_id,
                            'text' => "<i>No se pudo obtener la dirección para el país {$countryCode}.</i>",
                            'reply_to_message_id' => $message_id,
                            'parse_mode' => 'html'
                        ]);
                    }
                } else {
                    bot('sendMessage', [
                        'chat_id' => $chat_id,
                        'text' => "<i>Error en la solicitud para el país {$countryCode}.</i>",
                        'reply_to_message_id' => $message_id,
                        'parse_mode' => 'html'
                    ]);
                }
            } else {
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text' => '<i>País no especificado. Debe ser "/rand <país>".</i>',
                    'reply_to_message_id' => $message_id,
                    'parse_mode' => 'html'
                ]);
            }}

    