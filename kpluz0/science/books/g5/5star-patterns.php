<?php

$grd=$grd;
$title="Asterisms and<br/>Constellations";
$img1="images/constellations1.jpg";
$img2="images/constellations2.jpg";
$img3="images/constellations3.jpg";

if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:28pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:28pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:30pt;color:#800080'>"; 
	}

$article="
If you look up at the night sky, you'd notice that stars are not all equal in brightness nor evenly distributed.
<br/><br/>
As a result, people have found certain groups of stars to form recognizable shapes or patterns.
We use the terms 'constellations' and 'asterisms' to refer to these groups of stars.
<br/><br/>
In the old days, constellations and asterisms are often regarded as one and the same.  
This changed in 1930 when the International Astronomical Union (IAU) divided the celestial sphere into 88 constellations.
<br/><br/>
Today, a constellation is defined as one of the 88 regions of stars identified by the IAU.
<br/><br/>
The term 'celestial sphere' refers to an imaginary sphere with Earth as its center, and on which all heavenly bodies lie.
We are therefore looking up at the celestial sphere whenever we gaze at the night sky.
<br/><br/>
The picture below shows a flattened image of the celestial sphere containing its 88 constellations.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/>
Asterisms are the groups of stars that form recognizable shapes or patterns in the sky but are not included in the official list of 88 constellations. 
The Big Dipper, for example, is an asterism of the constellation Ursa Major (the great bear).
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/>
The stars that form asterisms don't need to belong to the same constellation. 
They may come from one or more constellations. 
In fact, the stars in an asterism could be located anywhere, as long as it has a signature shape or pattern that's generally recognized by people.
<br/><br/><br/>
@blue
Well-known Constellations
@nblue
<br/>
We have 88 constellations, but not all of them are famous or known to people.
The picture below shows some of the more famous constellations. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/>
Constellations depict people, animals, and objects.
Look at the star patterns above again and try to relate them with what they represent.
<br/><br/><br/>
@blue
Visibility of<br/>Constellations
@nblue
<br/>
The constellations appear to shift gradually to the west in the night sky because of Earth's eastward rotation. 
We also see different constellations during different periods of the year due to Earth's orbiting of the Sun.
<br/><br/>
Many constellations are unique to each of the two hemispheres.
However, some prominent constellations such as Orion may be seen in both hemispheres, depending on your location and the time of year.
<br/><br/>
The table below shows some of the constellations you'd see in the sky of the Northern Hemisphere for each quarter of the year. 
<br/><br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 Visible Constellations by Quarter </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr><td align='center' width = '32%' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>&nbsp;Months&nbsp;</b></td>
<td align='center' width = '68%' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>Constellations</b></td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Jan-Mar</td>
<td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Canis Major, Cetus, Eridanus, Gemini, Orion, Perseus, Taurus</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Apr-Jun</td>
<td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Bootes, Cancer, Crater, Hydra, Leo, Virgo</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Jul-Sep</td>
<td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Aquila, Cygnus, Hercules, Lyra, Ophiuchus, Sagittarius, Scorpius</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Oct-Nov</td>
<td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Andromeda, Aquarius, Capricornus, Pegasus, Pisces</td>
</table>
";
?>




















