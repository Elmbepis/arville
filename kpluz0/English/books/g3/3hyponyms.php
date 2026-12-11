<?php

$grd=$grd;
$title="Hypernyms and<br/>Hyponyms";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:20pt;color:#0000CC'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	$tfont5="<span lang='EN-US' style='font-size:20pt;color:#000000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:32pt;color:#0000CC'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	$tfont5="<span lang='EN-US' style='font-size:32pt;color:#000000'>"; 
	}
$row="<tr><td align='center' width='33%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont5 ";

$trtd="<tr><td width='35%' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4";	
$td="<td width='65%' align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1";

$article="
The hyponyms of a given term are words that are more specific in meaning than the given term.
For example, the words $red <i>dove</i> $black and $red <i>eagle</i> $black are hyponyms of the word $blue <i>bird</i>$black. 
<br/><br/>
A term that has hyponyms is called the hypernym of its hyponyms.
For example, the word $blue <i>utensil</i> $black is the hypernym of the hyponyms $red <i>spoon</i> $black and $red <i>fork</i>$black.
<br/><br/>
Remember, the prefix 'hyper-' means 'over' while the prefix 'hypo-' means 'under'.
Thus, a hypernym is above or broader than its hyponyms while hyponyms are under their hypernym.
<br/><br/>
It is easier to understand what hypernyms and hyponyms are by looking at many examples.
The table below lists more examples of hypernyms and their hyponyms.
<br/><br/><br/>
<table width='80%' align='center'><tr><td align='center'><b>$tfont3 Examples of Hypernyms<br/>and their Hyponyms </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='80%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td width='35%' align='center' style='padding-right:10px; padding-left:10px; padding-top:20px; padding-bottom:20px'>$tfont2 Hypernym
<td width='65%' align='center' style='padding-right:10px; padding-left:10px; padding-top:20px; padding-bottom:20px'>$tfont2 Hyponyms
</tr>
$trtd body part $td head, hand, foot, chest, back, neck, cheek, chin, arm, leg, mouth</tr>
$trtd dinosaur $td T-rex, triceratops, brontosaurus, velociraptor, diplodocus</tr>
$trtd dog $td shih-tzu, dachshund, chihuahua, pug, bulldog, collie, poodle</tr>
$trtd fish $td milkfish, tilapia, carp, salmon, tuna, goldfish, guppy, angelfish</tr>
$trtd flower $td rose, sampaguita, gumamela, bougainvillea, chrysanthemum, lily, daisy</tr>
$trtd food $td hamburger, fried chicken, pizza, steak, salad, grilled fish</tr>
$trtd job $td doctor, lawyer, teacher, dentist, baker, carpenter, plumber, barber</tr>
$trtd musical instrument $td piano, guitar, violin, trumpet, harp, flute</tr>
$trtd sport $td basketball, volleyball, baseball, soccer, swimming, boxing, wrestling</tr>
$trtd tool $td hammer, screwdriver, saw, plane, chisel, wrench, mallet</tr>
$trtd reptile $td snake, turtle, tortoise, iguana, crocodile, alligator</tr>
</table>
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='F6FEFD' bordercolor='#D8ECFF'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Find the hypernym and its hyponyms in the following sentences:<br/><br/>$tfont1
1. If you're planning to buy a car, you might want to consider the Toyota Vios, Toyota Wigo, and Mitsubishi Mirage.<br/><br/>
2. Let's buy a talking bird, like a parrot or a mynah.<br/><br/>
3. Any big cat, whether it's a lion, a tiger, or a leopard, is dangerous and shouldn't be kept as a pet.<br/><br/>
4. My favorite basketball players are Michael Jordan, Lebron James, and Larry Bird.<br/><br/>
5. Scorpions, ticks, and spiders are not insects, but rather arachnids, since they all have 8 legs and only 2 body segments.
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise # 2 </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#E6FEED' bordercolor='#D2FBD8'>
<tr><td align='center' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Identify the hypernym of the following sets of hyponyms:<br/><br/>$tfont1
1. dog, cat, horse, lion, elephant, giraffe, monkey, whale<br/><br/>
2. cobra, anaconda, python, boa constrictor, pit viper, sidewinder<br/><br/>
3. ant, butterfly, dragonfly, housefly, cockroach, firefly<br/><br/>
4. Superman, Mickey Mouse, Spider-man, Bugs Bunny, SpongeBob, Snoopy<br/><br/>
5. Philippines, China, Japan, South Korea, Thailand, Vietnam, Germany, U.S.A.
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to Exercise # 1 </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
The hypernyms are in red while their hyponyms are in blue.
<br/><br/>
1. If you're planning to buy a $red car$black, you might want to consider the $blue Toyota Vios$black, $blue Toyota Wigo$black, and $blue Mitsubishi Mirage$black.<br/><br/>
2. Let's buy a talking $red bird$black, like a $blue parrot$black or a $blue mynah$black.<br/><br/>
3. Any $red big cat$black, whether it's a $blue lion$black, a $blue tiger$black, or a $blue leopard$black, is dangerous and shouldn't be kept as a pet.<br/><br/>
4. My favorite $red basketball players$black are $blue Michael Jordan$black, $blue Lebron James$black, and $blue Larry Bird$black.<br/><br/>
5. $blue Scorpions$black, $blue ticks$black, and $blue spiders$black are not insects, but rather $red arachnids$black, since they all have 8 legs and only 2 body segments.
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to Exercise # 2 </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
1. mammal<br/><br/>
2. snake<br/><br/>
3. insect<br/><br/>
4. cartoon character<br/><br/>
5. country
</td>
</tr></table>
";

?>


















