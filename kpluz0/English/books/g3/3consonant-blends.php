<?php

$grd=$grd;
$title="Words with<br/>Consonant Blends";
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
If you join two consonants and still hear the sound of each consonant when reading them together, 
what you have is a consonant blend.
<br/><br/>
For example, the word 'bread' starts with the consonants 'b' and 'r'.
If you read 'br' together, you'd still hear the sound of 'b' and the sound of 'r'.
Thus, 'br' is a consonant blend.
<br/><br/>
On the other hand, you won't hear the original sounds of 'c' and 'h' when you read them together as 'ch'.
What you'd hear is just one new sound.
As such, 'c' and 'h' do not form a consonant blend.
<br/><br/>
The table below lists some common consonant blends found at the beginning of words. 
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Common Initial Consonant Blends </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'bl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
black, bland, blanket, blast, bleach, bleak, bleed, blend, bless, bliss, blood, bloom, blue
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'br' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
brag, brand, brass, break, breeze, brick, bride, bright, bring, brook, broom
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'cl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
clam, clap, claw, clay, clean, clear, click, clip, cloak, clone, close, cloud, club 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'cr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
crab, crate, crawl, creek, creep, crib, crow, crown, crush, crust, cry
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'dr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
drag, drain, drake, dream, drill, drip, drive, droop, drop, drown, drum, dry
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'fl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
flag, flame, flan, flap, flash, flaw, flea, flee, fleece, flight, flood, flow, flower, fly
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'fr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
free, freeze, fresh, fringe, fried, fright, frog, from, front, frown, fry
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'gl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
glad, glare, glaze, gleam, glee, glib, glide, gloat, globe, glove, glow, glum
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'gr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
grab, grail, grain, grand, grant, grate, gray, graze, grease, grief, grill, grind, grip, grow, grub, gruel
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'pl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
plain, plan, plane, plant, plate, plead, please, plot, plow, pluck, plum, plume, plump, plus, plush, ply
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'pr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
pray, preen, price, pride, prime, prod, prop, prune, pry
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'sl' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
slam, slay, sleep, sleet, sleigh, slice, slide, slim, slime, slip, slot, sloth, slow, slug
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'sm' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
small, smear, smell, smile, smirk, smog, smoke, smug
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'sn' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
snack, snail, snake, snare, sneak, sneeze, snip, snoop, snow, snug
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'sp' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
spade, span, spank, spar, spare, spark, speak, spend, spill, spin, spoil, spool, spoon, sport, spot, spur   
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'st' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
stage, stain, stair, stalk, stall, stand, star, stare, start, steep, steer, stick, stink, stir, stone, stop, stun, style
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'tr' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
track, trail, train, trap, tray, treat, tree, trick, trip, trot, truck, trust 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'str' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
straight, strange, strap, straw, stream, street, stride, string, strip, stroll, stroke, strong, strum, strut
</tr>
</table>
<br/><br/>
The table below lists some common consonant blends found at the end of words. 
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Common Final Consonant Blends </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'ld' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bald, bold, cold, field, fold, mold, scald, shield, sold, told, weld
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'lt' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
belt, bolt, colt, felt, halt, malt, melt, molt, salt, silt, tilt, 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'mp' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bump, camp, dump, hemp, hump, lamp, limp, lump, pump, ramp,   
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'nd' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bend, bind, find, fond, kind, lend, pond, round, sand, send, sound, tend, wand
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'nt' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bent, gaunt, hint, hunt, lent, mint, pint, rent, sent, taunt, tent, tint, vent, want, went
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'rk' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bark, cork, dark, fork, lurk, mark, park, perk, pork, work
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'rd' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
award, beard, bird, card, cord, curd, hard, herd, lard, word, yard
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'sk' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
bask, desk, disk, dusk, husk, mask, musk, risk, task, tusk
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 'st' 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
best, cast, dust, feast, list, mast, must, nest, pest, rest, rust, test, toast, west
</tr>
</table>
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='F6FEFD' bordercolor='#D8ECFF'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Identify all the words (4 letters and above) with initial or final consonant blends in the following sentences:<br/><br/>$tfont1
1. The driver cleaned the blue car this morning.<br/><br/> 
2. My brother cried when his best friend went away.<br/><br/> 
3. Our clever puppy found a way to get his treat.<br/><br/> 
4. The bald man ordered a plate of steak and fries.<br/><br/> 
5. The brave preacher went to the east to spread hope. 
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to the Exercises </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont2
1. The <u>dr</u>iver <u>cl</u>eaned the <u>bl</u>ue car this morning.<br/><br/> 
2. My <u>br</u>other <u>cr</u>ied when his be<u>st</u> <u>fr</u>ie<u>nd</u> we<u>nt</u> away.<br/><br/> 
3. Our <u>cl</u>ever puppy fou<u>nd</u> a way to get his <u>tr</u>eat.<br/><br/> 
4. The ba<u>ld</u> man ordered a <u>pl</u>ate of <u>st</u>eak and <u>fr</u>ies.<br/><br/> 
5. The <u>br</u>ave <u>pr</u>eacher we<u>nt</u> to the ea<u>st</u> to <u>spr</u>ead hope. 
</td>
</tr></table>
";

?>


















