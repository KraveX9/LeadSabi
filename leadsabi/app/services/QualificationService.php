<?php
require_once __DIR__.'/GroqService.php';
class QualificationService {
    private $db; private $ai;
    public function __construct(){ $this->db=Database::getInstance(); $this->ai=new GroqService(); }

    public function processMessage($leadId,$text){
        $lead=$this->db->query("SELECT * FROM leads WHERE id=?",[$leadId])->fetch();
        $ctx=$this->db->query("SELECT sender,message_text FROM messages WHERE conversation_id=(SELECT id FROM conversations WHERE lead_id=? ORDER BY id DESC LIMIT 1)",[$leadId])->fetchAll();

        // ---- AI attempt (real LLM, understands Pidgin/typos) ----
        if($this->ai->hasKey()){
            $sys="You are LEADSABI, a Nigerian real-estate qualification bot. Ask budget, location, type, timeline. Be brief and friendly. End with a line exactly like: SCORE:0-100 STATUS:hot|warm|cold";
            $msgs=[['role'=>'system','content'=>$sys]];
            foreach(array_reverse($ctx) as $m){ $msgs[]=['role'=>($m['sender']==='bot'?'assistant':'user'),'content'=>$m['message_text']]; }
            $msgs[]=['role'=>'user','content'=>$text];
            $r=$this->ai->chat($msgs);
            if($r['ok'] && preg_match('/SCORE:\s*(\d+)\s+STATUS:\s*(hot|warm|cold)/i',$r['text'],$x)){
                $score=(int)$x[1]; $status=strtolower($x[2]);
                $reply=trim(preg_replace('/SCORE:.*$/is','',$r['text']));
                $this->db->query("UPDATE leads SET score=?,status=?,last_message=?,qualification_step='ai' WHERE id=?",[$score,$status,$text,$leadId]);
                return ['reply'=>$reply,'is_hot'=>($status==='hot'&&$score>=80),'completed'=>($status!=='warm')];
            }
        }

        // ---- REGEX fallback (ALWAYS works, no internet) ----
        $m=strtolower(trim($text)); $step=$lead['qualification_step']??'greeting'; $score=(int)$lead['score'];
        $u=[]; $reply=""; $next=$step;
        if(preg_match('/(\d+(?:\.\d+)?)\s*(k|m|million)/i',$m,$mt)){ $amt=(int)($mt[1]*((strtolower($mt[2])==='m'||strtolower($mt[2])==='million')?1000000:1000)); $u['budget_min']=$amt; $score+=($amt>=1000000)?40:10; $reply="Thanks! Which area? e.g Wuse 2, Lekki, Gwarimpa"; $next='location'; }
        elseif($step==='location'||preg_match('/(lekki|wuse|gwarimpa|maitama|abuja|lagos|ikeja)/i',$m)){ $u['location_interest']=ucfirst($m); $score+=20; $reply="Noted. What type? 1bed, 2bed, 3bed, land, shop?"; $next='type'; }
        elseif($step==='type'||preg_match('/(1bed|2bed|3bed|land|shop|duplex|self contain)/i',$m)){ $u['property_type']=ucfirst($m); $score+=10; $reply="Last one, when do you need it? Urgently / This month / Just checking?"; $next='timeline'; }
        elseif($step==='timeline'||preg_match('/(urgent|month|checking)/i',$m)){ $u['timeline']=ucfirst($m); $score+= stripos($m,'urgent')!==false?30:(stripos($m,'month')!==false?15:-50); $next='completed'; $reply=($score>=80)?"Great! 🔥 Flagging this for our senior agent, they'll call shortly.":"Thanks, we'll update you when we have something in range."; }
        else { $reply="Hello! I can help you find a property. Quick one, what's your budget? e.g 500k, 1M yearly"; $next='greeting'; }
        $u['score']=$score; $u['qualification_step']=$next; $u['last_message']=$m;
        $u['status']=($score>=80)?'hot':(($score>=50)?'warm':(($next==='completed')?'cold':'warm'));
        $f=[];$v=[]; foreach($u as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$leadId;
        $this->db->query("UPDATE leads SET ".implode(',',$f)." WHERE id=?",[$v]);
        return ['reply'=>$reply,'is_hot'=>($score>=80&&$next==='completed'),'completed'=>($next==='completed')];
    }
}
