<?php

$grd=$grd;
$title="Words with<br/>Vowel Digraphs";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:26pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	}

$article="
If you join two vowels and they produce a single sound when read together, 
what you have is a vowel digraph. 
For example, the words 'moon' and 'heat' contain the vowel digraphs 'oo' and 'ea', respectively.
<br/><br/>
The sound of a vowel digraph is distinct or different from the sound of at least one of its vowels. 
The table below lists some common vowel digraphs. 
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Common Vowel Digraphs </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='850' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ai' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
ail, aim, bait, brain, chain, chair, claim, daisy, fair, faith, frail, gain, grain, hair, jail, laid, mail, main, nail, pail, pain, 
paint, praise, raid, rail, rain, raise, saint, snail, stain, tail, trail, train, trait, vain, wail
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ea' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
beach, bead, beak, beam, bean, beast, beat, bleak, cheat, clean, creak, dream, each, ear, easel, east, eat, fear, feast, flea, heal, leak, 
leash, leave, meal, mean, meat, please, reach, real, rear, sea, seal, seam, sneak, speak, steam, tea, team, tease, treat, weave, year, yeast
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ee' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
agree, bee, cheek, cheer, creek, creep, deep, deer, eel, eerie, feed, feel, flee, free, greed, greet, heed, heel, keep, knee, need, 
peek, see, seed, seem, sheep, sheet, sleep, speed, steel, steep, sweet, teeth, three, tree, week, weep, wheel
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ei' (long 'a') 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
eight, freight, heir, neigh, neighbor, rein, reign, sleigh, their, veil, vein, weigh, weight
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ei' (long 'e') 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
ceiling, conceit, deceive, either, forfeit, leisure, protein, receive, receipt, seize, weird
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ie' (long 'e') 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
achieve, brief, belief, believe, chief, cookie, field, fierce, grieve, movie, niece, piece, priest, relief, series, shield, shriek, thief, wield
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ie' (long 'i') 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
cried, dies, dries, flies, fries, fried, lie, pie, pliers, replied, skies, spied, tie, tried
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'oa' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
boast, boat, cloak, coach, coal, coat, coast, croak, float, foam, goal, goat, groan, load, loaf, loan, moan, moat,
oak, oath, oats, roach, road, roam, roar, roast, soak, soap, toad, throat, toast
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'oi' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
avoid, boil, broil, coil, coin, foil, join, joint, loin, oil, oink, moist, noise, point, poise, soil, spoil, toil, voice
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'oo' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
book, boots, broom, choose, cook, cool, droop, food, good, goose, hoof, hook, igloo, mood, moon, nook, noon, 
ooze, proof, roof, room, school, spook, spoon, stood, stool, soon, too, took, tool, troop, wool, zoo
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ou' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bound, bout, cloud, couch, count, crouch, doubt, foul, loud, lousy, mouth, mount, mouse, noun, ouch, ounce, oust, out, pouch, 
pound, pout, proud, round, scout, shout, snout, sound, south, spout, stout, 
</tr>
<tr>
<td width='180' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ue' 
<td width='670' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
blue, clue, glue, sue, true 
</tr>
</table>
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='F6FEFD' bordercolor='#D8ECFF'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Identify all the words (4 letters and above) with vowel digraphs in the following sentences:<br/><br/>$tfont1
1. The large toads in the pond croak loudly every night.<br/><br/> 
2. The bears in that forest hunt moose, elks, and deer.<br/><br/> 
3. Emily found her missing pair of blue gloves inside her room.<br/><br/> 
4. My cousin couldn't stand that movie's eerie sound effects.<br/><br/> 
5. What did your neighbor speak about during your meeting last week?
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to the Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont2
1. The large t<u>oa</u>ds in the pond cr<u>oa</u>k l<u>ou</u>dly every night.<br/><br/> 
2. The b<u>ea</u>rs in that forest hunt m<u>oo</u>se, elks, and d<u>ee</u>r.<br/><br/> 
3. Emily f<u>ou</u>nd her missing p<u>ai</u>r of bl<u>ue</u> gloves inside her r<u>oo</u>m.<br/><br/> 
4. My c<u>ou</u>sin c<u>ou</u>ldn't stand that mov<u>ie</u>'s <u>ee</u>r<u>ie</u> s<u>ou</u>nd effects.<br/><br/> 
5. What did y<u>ou</u>r n<u>ei</u>ghbor sp<u>ea</u>k ab<u>ou</u>t during your m<u>ee</u>ting last w<u>ee</u>k?
</td>
</tr></table>
";

?>


















