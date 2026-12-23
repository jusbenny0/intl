<?php ini_set('memory_limit','6G');
$a=fopen($argv[1],'r');$b=fopen($argv[2],'r');$t=0;$c=[];$loc=[];$ex=[];$all=[];$fdiff=0;
while(($x=fgets($a))!==false){$x=json_decode($x);$y=json_decode(fgets($b));if($x[0]!==$y[0])die('desync');$t++;if($x[1]!==$y[1])$fdiff++;
 [$l,$k,$s,$g,$d,$cu,$n]=explode('|',$x[0]);$all[$l]=1;
 $st=fn($z)=>$z[3]?'ok':($z[2]===false?'false':($z[2]==='EXC'?'EXC':'WRONG'));$tr=$st($x).'->'.$st($y).($x[2]!==false&&$x[2]!==$y[2]?' VALUECHANGED':'');
 $c["$k $s $d"][$tr]=($c["$k $s $d"][$tr]??0)+1;$loc["$k $tr"][$l]=($loc["$k $tr"][$l]??0)+1;$sg=$n[0]=='-'?'neg':'pos';$loc["sum $k $s $sg $tr"][$l]=1;
 if(!$x[3])$loc["BASEFAIL any"][$l]=1;if(!$y[3])$loc["FIXFAIL any"][$l]=1;if($k!='A'){if(!$x[3])$loc["BASEFAIL noA"][$l]=1;if(!$y[3])$loc["FIXFAIL noA"][$l]=1;}
 if(!$y[3])$ex["$l $k $s $d ".($k=='N'?'':$cu)][]=[$n,$x[1],$x[2],$y[2]];}
echo "cases $t locales ",count($all)," formatdiff $fdiff\n";ksort($c);foreach($c as $k=>$v)echo "$k ",json_encode($v),"\n";
ksort($loc);foreach($loc as $k=>$v)if(!str_ends_with($k,'ok->ok'))echo "$k: ",count($v),' ',implode(' ',array_slice(array_keys($v),0,45)),"\n";
echo "STILL FAIL groups ",count($ex),"\n";$i=0;foreach($ex as $k=>$v){if($i++>12)break;echo "$k ",count($v),' ',json_encode($v[0],JSON_UNESCAPED_UNICODE),"\n";}
