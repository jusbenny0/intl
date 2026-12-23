<?php // php matrix.php <srcroot> <out.jsonl>
use CommerceGuys\Intl\Calculator;
$root=$argv[1];
spl_autoload_register(fn($c)=>is_file($f="$root/src/".strtr(substr($c,18),'\\','/').'.php')&&require $f);
$nr=new CommerceGuys\Intl\NumberFormat\NumberFormatRepository;$cr=new CommerceGuys\Intl\Currency\CurrencyRepository;
$m=new ReflectionMethod($nr,'getDefinitions');$m->setAccessible(true);
$nl=array_keys($m->invoke($nr));
$cl=array_map(fn($f)=>basename($f,'.json'),glob("$root/resources/currency/*.json"));
$locales=array_values(array_unique(array_merge($nl,$cl)));sort($locales);
$out=fopen($argv[2],'w');
$N=new CommerceGuys\Intl\Formatter\NumberFormatter($nr);$C=new CommerceGuys\Intl\Formatter\CurrencyFormatter($nr,$cr);
$nums=['0','1','-1','1230.99','-1230.99','0.05','-0.05','1234567.891','-1234567.891','1000','-1000'];
$cur=['USD','EUR','JPY','KRW','KWD','TND','EGP','IRR','ILS','XOF','CHF','ZZZ'];
$P=function($o,...$a){try{return $o->parse(...$a);}catch(\Throwable $e){return 'EXC';}};
$w=function($key,$f,$p,$exp)use($out){fwrite($out,json_encode([$key,$f,$p,$p!==false&&$p!=='EXC'&&bccomp($p,$exp,12)===0],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE)."\n");};
foreach($locales as $l){
 foreach(['decimal','percent'] as $s)foreach([true,false] as $g)foreach($nums as $n){$o=['locale'=>$l,'style'=>$s,'use_grouping'=>$g];
  $f=$N->format($n,$o);$e=$s=='decimal'?Calculator::round($n,3):Calculator::divide(Calculator::round(Calculator::multiply($n,'100'),3),'100');
  $w("$l|N|$s|".(int)$g."|-|-|$n",$f,$P($N,$f,$o),$e);}
 foreach(['standard','accounting'] as $s)foreach(['symbol','code','none'] as $d){
  foreach($cur as $c){if($c!=="ZZZ"&&!array_key_exists($c,$all=$all_[$l]??=$cr->getAll($l))){continue;}$dg=$cr->get($c==='ZZZ'?'USD':$c,$l)->getDisplayFractionDigits();
   foreach($nums as $n){$o=['locale'=>$l,'style'=>$s,'currency_display'=>$d];$f=$C->format($n,$c,$o);$w("$l|C|$s|1|$d|$c|$n",$f,$P($C,$f,$c,$o),Calculator::round($n,$dg));}}
  }
 foreach($cr->getAll($l) as $c=>$x)foreach(['standard','accounting'] as $s)foreach(['1230.99','-1230.99'] as $n){$o=['locale'=>$l,'style'=>$s];$f=$C->format($n,$c,$o);$w("$l|A|$s|1|symbol|$c|$n",$f,$P($C,$f,$c,$o),Calculator::round($n,$x->getDisplayFractionDigits()));}
}
