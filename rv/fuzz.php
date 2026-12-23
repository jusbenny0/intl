<?php // same inputs into base and fix, in separate processes: php fuzz.php <root> <out>
$root=$argv[1];spl_autoload_register(fn($c)=>is_file($f="$root/src/".strtr(substr($c,18),'\\','/').'.php')&&require $f);
$nr=new CommerceGuys\Intl\NumberFormat\NumberFormatRepository;$cr=new CommerceGuys\Intl\Currency\CurrencyRepository;
$N=new CommerceGuys\Intl\Formatter\NumberFormatter($nr);$C=new CommerceGuys\Intl\Formatter\CurrencyFormatter($nr,$cr);
$out=fopen($argv[2],'w');$marks=["\u{202f}","\u{200e}","\u{200f}","\u{61c}","\u{200b}","\u{2009}","\u{feff}","\u{2067}"," ","\u{a0}"];
$in=[''];foreach($marks as $x){array_push($in,$x,$x.$x,"1{$x}2","1{$x}234.5","1,2{$x}34.5","-{$x}5","{$x}-5","5{$x}-","5-{$x}","({$x}5)","{$x}(5){$x}","(5{$x})","5{$x}%","{$x}%","%{$x}","-{$x}%","1.{$x}5","1{$x}.5","1e{$x}3","0x{$x}1","5{$x}5%","-{$x}","({$x})","+{$x}5","{$x}abc","1.5{$x}1.5","U{$x}S\$5","US{$x}D 5","5\${$x}");}
foreach(["\xff","\xe2\x80","\xe2\x80\x31","5\xe2\x80","\xe25","5\xe2\x80\xaf\xe2","\x80\xaf5","\xe2\xe2\x80\x8e\x80\x8e5","\xd8\xd8\x9c\x9c5","\xc2\xe2\x80\x8e\xa05","5\0"] as $x)$in[]=$x;
$sym=["1","2","0",".",",","-","+","%","(",")","٫","٬","١","۲","’","e",...$marks,"\xe2\x80","\xe2","€","$"];
mt_srand(7);for($i=0;$i<20000;$i++){$s='';for($j=mt_rand(1,8);$j--;)$s.=$sym[mt_rand(0,count($sym)-1)];$in[]=$s;}
$r=function($f){try{return $f();}catch(\Throwable $e){return get_class($e).': '.$e->getMessage();}};
foreach(['en','fr','ar','ar-EG','fa','he','ckb','vec','oc','sv','de-CH','bn'] as $l)foreach($in as $s){$o=['locale'=>$l];
 fwrite($out,json_encode([$l,bin2hex($s),$r(fn()=>$N->parse($s,$o)),$r(fn()=>$C->parse($s,'USD',$o)),$r(fn()=>$C->parse($s,'EUR',$o))],JSON_INVALID_UTF8_SUBSTITUTE)."\n");}
