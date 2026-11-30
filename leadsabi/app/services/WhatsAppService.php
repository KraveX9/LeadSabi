<?php
class WhatsAppService {
    public function sendMessage($jid,$text){
        $ch=curl_init("http://localhost:3000/send");
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
            CURLOPT_POSTFIELDS=>json_encode(["jid"=>$jid,"message"=>$text]),
            CURLOPT_HTTPHEADER=>["Content-Type: application/json"],CURLOPT_TIMEOUT=>8]);
        $r=curl_exec($ch); $code=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
        return $code===200 && strpos($r,'"success":true')!==false;
    }
}
