<?php $a=file($argv[1]);$b=file($argv[2]);$c=[];$ex=[];
foreach($a as $i=>$x){$x=json_decode($x);$y=json_decode($b[$i]);foreach([2,3,4] as $k){$p=$x[$k];$q=$y[$k];
 $err=fn($z)=>is_string($z)&&str_contains($z,':')?'EXC':($z===false?'false':'num');
 $t=$err($p).'->'.$err($q).($p===$q?' same':' DIFF');$c[$t]=($c[$t]??0)+1;if($p!==$q){$h=hex2bin($x[1]);
  // equal to stripping the four characters before calling base?
  if($t!='false->num DIFF'||$i%20040<350)$ex[$t][]="$x[0] ".json_encode($h,JSON_INVALID_UTF8_SUBSTITUTE).' '.json_encode([$p,$q]);}}}
print_r($c);foreach($ex as $t=>$l){echo "== $t ",count($l),"\n",implode("\n",array_slice($l,0,$t=='false->num DIFF'?75:25)),"\n";}
