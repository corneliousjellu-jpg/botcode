<?php

if (preg_match_all('/\bapprove\b/', $message)) {
if ($userId == '5579729798'){
$uid = substr($message, 8);
  fwrite(fopen('Database/pm.txt', 'a'), $uid."\r\n");
sendMessage($chatId, "<b>✅ Success%0AChatID : $uid ahora se le permite usarme.</b>", $message_id);
}
}
elseif (preg_match_all('/\bauthorize\b/', $message)) {
if ($userId == '5579729798'){
$uid = $chatId;
  fwrite(fopen('Database/pm.txt', 'a'), $uid."\r\n");
sendMessage($chatId, "<b>✅ Success%0AChatID : $uid ahora se le permite usarme.</b>", $message_id);
}
}
  ?>