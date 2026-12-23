<?php // scan of invisible/space characters in the data
spl_autoload_register(fn($c)=>require $GLOBALS['argv'][1].'/src/'.strtr(substr($c,18),'\\','/').'.php');
$r=new CommerceGuys\Intl\NumberFormat\NumberFormatRepository; $m=new ReflectionMethod($r,'getDefinitions');$d=$m->invoke($r);
echo count($d)," number formats\n";$o=[];
foreach($d as $l=>$x)foreach($x as $k=>$v){preg_match_all('/[\p{Cf}\p{Z}\p{Cc}]/u',(string)$v,$mm);foreach(array_unique($mm[0]) as $c)$o[sprintf('%04X',mb_ord($c)).' '.$k][]=$l;}
ksort($o);foreach($o as $k=>$l)echo $k,' ',count($l),' ',implode(' ',array_slice($l,0,30)),"\n";
$o=[];foreach(glob($argv[1].'/resources/currency/*.json') as $f){foreach(json_decode(file_get_contents($f),true) as $c=>$v){$s=is_array($v)?($v['symbol']??''):'';preg_match_all('/[\p{Cf}\p{Z}\p{Cc}]/u',$s,$mm);foreach(array_unique($mm[0]) as $ch)$o[sprintf('%04X',mb_ord($ch))][]=basename($f,'.json').":$c";}}
foreach($o as $k=>$l)echo 'SYM ',$k,' ',count($l),' ',implode(' ',array_slice($l,0,25)),"\n";
