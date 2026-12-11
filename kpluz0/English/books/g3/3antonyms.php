<?php

$grd=$grd;
$title="Antonyms of Words";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:18pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:30pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	}
	
$trtd="<tr><td width='35%' align='center' style='padding-right:25px; padding-left:25px; padding-top:10px; padding-bottom:10px'>$tfont1";	
$td="<td width='65%' align='center' style='padding-right:25px; padding-left:25px; padding-top:10px; padding-bottom:10px'>$tfont1";


$article="
An antonym is a word that is opposite in meaning to another word.
For example, the word 'happy' is an antonym of the word 'sad'.
When two words are antonyms of each other, they are said to be antonymous.
<br/><br/>
The table below lists the antonyms of some common words.
Note that the antonyms of a given word are synonymous with each other.
<br/><br/><br/>
<table width='80%' align='center'><tr><td align='center'><b>$tfont3 Some Common Words<br/>and their Antonyms </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='80%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td width='35%' align='center' style='padding-right:25px; padding-left:10px; padding-top:10px; padding-bottom:25px'>$tfont2 Word 
<td width='65%' align='center' style='padding-right:25px; padding-left:10px; padding-top:10px; padding-bottom:25px'>$tfont2 Antonyms
</tr>

$trtd above$td below</tr>
$trtd absent$td present</tr>
$trtd abundant$td scant, scarce</tr>
$trtd agree$td disagree, oppose</tr>
$trtd all$td none</tr>
$trtd bad$td good, nice</tr>
$trtd before$td after</tr>
$trtd big$td small, tiny</tr>
$trtd best$td worst</tr>
$trtd brother$td sister</tr>
$trtd calm$td nervous, jumpy</tr>
$trtd cheap$td expensive, costly</tr>
$trtd clean$td dirty, impure</tr>
$trtd clever$td foolish, unwise</tr>
$trtd common$td rare, scarce</tr>
$trtd crooked$td straight</tr>
$trtd cruel$td kind, loving</tr>
$trtd dark$td light, bright</tr>
$trtd day$td night</tr>
$trtd dead$td alive, living</tr>
$trtd early$td late, delayed</tr>
$trtd dangerous$td safe, secure</tr>
$trtd easy$td difficult, hard</tr>
$trtd east$td west</tr>
$trtd empty$td full, filled</tr>
$trtd excited$td bored, sleepy</tr>
$trtd exhale$td inhale</tr>
$trtd exit$td entrance</tr>
$trtd fancy$td plain, ordinary</tr>
$trtd fantasy$td reality</tr>
$trtd fast$td slow, sluggish</tr>
$trtd fat$td thin, skinny</tr>
$trtd first$td last</tr>
$trtd foolish$td wise, smart</tr>
$trtd former$td latter</tr>
$trtd float$td sink</tr>
$trtd front$td back</tr>
$trtd girl$td boy</tr>
$trtd give$td receive, get</tr>
$trtd gloomy$td cheerful, happy</tr>
$trtd good$td bad, evil</tr>
$trtd guilty$td innocent, guiltless</tr>
$trtd happy$td sad, lonely</tr>
$trtd hard$td soft</tr>
$trtd healthy$td sick, ill</tr>
$trtd heavy$td light</tr>
$trtd hero$td villain</tr>
$trtd high$td low</tr>
$trtd hungry$td full, satisfied</tr>
$trtd hot$td cold, freezing</tr>
$trtd identical$td different, dissimilar</tr>
$trtd in$td out</tr>
$trtd input$td output</tr>
$trtd inside$td outside</tr>
$trtd interior$td exterior</tr>
$trtd joy$td grief, sadness</tr>
$trtd last$td first</tr>
$trtd laugh$td cry</tr>
$trtd leave$td arrive, enter</tr>
$trtd left$td right</tr>
$trtd life$td death</tr>
$trtd long$td short, brief</tr>
$trtd love$td hate, dislike</tr>
$trtd male$td female</tr>
$trtd man$td woman</tr>
$trtd maximum$td minimum</tr>
$trtd meek$td bold, brave</tr>
$trtd mother$td father</tr>
$trtd natural$td artificial</tr>
$trtd near$td far, distant</tr>
$trtd nice$td mean, unkind</tr>
$trtd north$td south</tr>
$trtd occupied$td vacant, unoccupied</tr>
$trtd off$td on</tr>
$trtd old$td young, juvenile</tr>
$trtd open$td closed</tr>
$trtd pass$td fail</tr>
$trtd positive$td negative</tr>
$trtd pretty$td ugly, bad-looking</tr>
$trtd private$td public</tr>
$trtd question$td answer, reply</tr>
$trtd quiet$td loud, noisy</tr>
$trtd raise$td lower</tr>
$trtd rich$td poor, needy</tr>
$trtd risky$td safe</tr>
$trtd sane$td crazy, insane</tr>
$trtd shallow$td deep</tr>
$trtd sharp$td dull</tr>
$trtd silence$td noise</tr>
$trtd simple$td complex, challenging</tr>
$trtd sink$td float</tr>
$trtd skinny$td fat, plump</tr>
$trtd smart$td dumb, stupid</tr>
$trtd smile$td frown, pout</tr>
$trtd smooth$td rough, coarse</tr>
$trtd soft$td hard, stiff</tr>
$trtd start$td finish, end</tr>
$trtd stop$td go, proceed</tr>
$trtd tall$td short, low</tr>
$trtd tame$td wild, savage</tr>
$trtd top$td bottom</tr>
$trtd true$td false, untrue</tr>
$trtd up$td down</tr>
$trtd victory$td defeat, loss</tr>
$trtd yes$td no</tr>
$trtd war$td peace</tr>
$trtd warm$td cool, cold</tr>
$trtd weak$td strong, powerful</tr>
$trtd win$td lose</tr>
$trtd worried$td calm, relaxed</tr>
$trtd wide$td narrow</tr>
$trtd wet$td dry</tr>

</table>
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#E6FEED' bordercolor='#D2FBD8'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Find the antonymous words in the following sentences:<br/><br/>$tfont1
1. You should replace your old bag with a new one.<br/><br/>
2. My hardworking teacher scolded her students for being lazy.<br/><br/>
3. The sluggish puppy was bullied by the energetic one.<br/><br/>
4. Our basketball team won three games but lost four, so we didn't qualify for the next round.<br/><br/>
5. The young student had a passionate debate with his elderly professor.<br/><br/>
6. The astute trainer slowly transformed the savage lion into a docile cat.<br/><br/>
7. The novice engineer needs to learn the tricks of the trade from his veteran supervisor.<br/><br/>
8. Although you permitted your student to join the trip, he was disallowed by his mother from doing so.
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to the Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
1. You should replace your $red old $black bag with a $red new $black one.<br/><br/>
2. My $red hardworking $black teacher scolded her students for being $red lazy$black.<br/><br/>
3. The $red sluggish $black puppy was bullied by the $red energetic $black one.<br/><br/>
4. Our basketball team $red won $black three games but $red lost $black four, so we didn't qualify for the next round.<br/><br/>
5. The $red young $black student had a passionate debate with his $red elderly $black professor.<br/><br/>
6. The astute trainer slowly transformed the $red savage $black lion into a $red docile $black cat.<br/><br/>
7. The $red novice $black engineer needs to learn the tricks of the trade from his $red veteran $black supervisor.<br/><br/>
8. Although you $red permitted $black your student to join the trip, he was $red disallowed $black by his mother from doing so.
</td>
</tr></table>
";

?>


















