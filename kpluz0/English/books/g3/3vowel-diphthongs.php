<?php

$grd=$grd;
$title="Words with<br/>Vowel Diphthongs";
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
If you join two vowels and they produce two vowel sounds that go from one to the other within the same syllable, then what you have is a vowel diphthong. 
For example, the 'oy' sound made by the vowels 'o' and 'i' in the word 'oil' is a diphthong.
<br/><br/>
Because the combined vowel sound of a diphthong 'glides' from one vowel to another, diphthongs are also called 'gliding vowels'. 
Sometimes, a diphtong is made up of a vowel and a consonant. An example of this is the diphthong 'ow', such as the one found in the word 'now'.
The table below lists some common diphthongs.  
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Common Diphthongs </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='850' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /e&#618;/<br/>like 'ay' in 'may'  
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bake, break, day, eight, hay, lake, lay, make, pay, rain, say, take, tray
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /a&#618;/<br/>like 'eye'  
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bite, buy, cry, like, lime, my, sky, tie
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /&#596;&#618;/<br/>like 'oy' 
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
boil, boy, coil, coin, coy, foil, joy, soil, soya, toy
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /&#618;&#601;/<br/>like 'ear' 
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
beer, clear, deer, fear, hear, near, pier, year
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /e&#601;/<br/>like 'air'  
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bare, bear, care, dare, hair, lair, mare, pair, rare, stair, stare
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /&#650;&#601;/<br/>like 'ure' in 'cure' or 'oor' in 'poor'  
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
lure, moor, mute, pure, sure, tour, contour, figure, future, injure, insure, mature, nature, occur, secure, tourist, unsure
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /&#601;&#650;/<br/>like 'ow' in 'grow' 
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
blow, flow, glow, go, grow, know, loan, no, oh, slow, so, tow, though
</tr>
<tr>
<td width='350' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 /a&#650;/<br/>like 'ow' in 'now'  
<td width='500' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bow, brown, cloud, clown, cow, hound, house, how, loud, round, sound
</tr>
</table>
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='F6FEFD' bordercolor='#D8ECFF'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Find all the words with a vowel diphthong in the following groups of words:<br/><br/>$tfont1
1. drop, mule, plan, spell, bounce<br/><br/> 
2. banana, plow, gray, trap, ground<br/><br/> 
3. pink, tall, glare, plant, spoil, <br/><br/> 
4. grant, broil, windy, pluck, steak<br/><br/> 
5. flat, dark, stop, groan, stick<br/><br/> 
6. bring, gear, hidden, trick, stow<br/><br/> 
7. grip, hunter, pasture, chant, stir<br/><br/> 
8. throw, stilt, knit, spear, rocks<br/><br/> 
9. tomb, road, howled, stars, clocks<br/><br/> 
10. thunder, bricks, crown, trail, split 
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to the Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont2
1. drop, $red mule$black, plan, spell, $red bounce$black<br/><br/> 
2. banana, $red plow$black, $red gray$black, trap, $red ground$black<br/><br/> 
3. pink, tall, $red glare$black, plant, $red spoil$black, <br/><br/> 
4. grant, $red broil$black, windy, pluck, $red steak$black<br/><br/> 
5. flat, dark, stop, $red groan$black, stick<br/><br/> 
6. bring, $red gear$black, hidden, trick, $red stow$black<br/><br/> 
7. grip, hunter, $red pasture$black, chant, stir<br/><br/> 
8. $red throw$black, stilt, knit, $red spear$black, rocks<br/><br/> 
9. tomb, $red road$black, $red howled$black, stars, clocks<br/><br/> 
10. thunder, bricks, $red crown$black, $red frail$black, split 

</td>
</tr></table>
";

?>


















