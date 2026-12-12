<?php

$grd=$grd;
$title="Properties of Matter<br/>at Particle Level";
$img1="images/matter-particles1.jpg";
$img2="images/matter-particles2.jpg";
$img3="images/matter-particles3.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000CC'>";
$red=$font."<font color='#CC0000'>";
$black=$font."<font color='#000000'>";

if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:26pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#800080'>"; 
	}

$article="

We've already learned before that matter may be classified into two types: elements and compounds.
Elements are made up of particles called atoms while compounds are made up of particles called molecules.
Molecules are particles that are made up of atoms.
<br/><br/>
Gases, liquids and solids of the same element or compound are all made up of the same particles, but the behaviors of these particles differ in the three phases.
<br/><br/>
In this lesson, we will learn how particles behave in solid, liquid, and gas phases.
<br/><br/><br/>
@blue
Solids at<br/>Particle Level
@nblue
<br/><br/>
The atoms or molecules in a solid are tightly packed.  They are close to each other and are usually arranged in a regular pattern.  
This tight packing and arrangement prevents the atoms or molecules of the solid from moving out of their position.  
This is why a solid object has a definite shape and volume.
<br/><br/>
The forces between the particles in a solid are strong, preventing the particles from moving freely.
As such, a solid's particles can only vibrate about its fixed position. 
Solids can only change in shape or volume under force, as when they are broken or cut.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
In solids known as crystals, particles are packed in a regularly ordered and repeating pattern. 
There are many different crystal structures, and the same element or compound can have more than one structure in crystal form.
<br/><br/>
For example, iron has a body-centered cubic structure at temperatures below 912&deg;C and a face-centered cubic structure between 912&deg; and 1394&deg;C. 
Ice has fifteen known crystal structures, each of which exists at a different temperature and pressure.
<br/><br/>
A solid can transform into a liquid through melting and a liquid can transform into a solid through freezing. 
A solid can also change directly into a gas through sublimation and a gas can directly transform into solid through deposition.
<br/><br/><br/>
@blue
Liquids at<br/>Particle Level
@nblue
<br/><br/>
The atoms or molecules in a liquid are not as tightly packed as those of a solid.  They are relatively free to slide past each other or move out of place with respect to each other.  
However, they are still confined within a given amount of space. This is why a liquid has no definite shape (it just follows the shape of its container) but has a definite volume for a given temperature and pressure.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
The volume of a liquid may be changed by changing its temperature and pressure. At a higher temperature, the particles of a liquid possess a higher kinetic energy and move faster and farther.
This is the reason why, in general, liquids tend to expand at a higher temperature and contract at a lower temperature.  
<br/><br/>
Unlike gases, liquids are generally considered incompressible by pressure because there isn't enough distance between the closely packed molecules to show a significant reduction in volume when pressure is applied.
If the pressure applied upon a liquid is increased sufficiently, the liquid turns into a solid. If the pressure is decreased sufficiently, the liquid turns into a gas.
<br/><br/>
A liquid can transform into a gas through vaporization and a gas can transform into a liquid through condensation. 
<br/><br/><br/>
@blue
Gases at<br/>Particle Level
@nblue
<br/><br/>
The atoms or molecules in a gas are loose.  They are very energetic, allowing them to fly off in all directions.  
Because of their high mobility, they are not bound to each other, causing them to spread out. This is why a gas has no definite shape and no definite volume.
<br/><br/>
Gas molecules have either very weak bonds or no bonds at all, so they can move freely and quickly. 
Because of this, not only will a gas conform to the shape of its container, it will also expand to completely fill the container. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
Gas atoms and molecules have enough kinetic energy to make the effect of interatomic or intermolecular forces insignificant.
As such, they are spaced very far apart from and move very freely with respect to each other.
<br/><br/>
The typical distance between neighboring atoms or molecules in a gas is much greater than the size of the particles themselves.
The large distances between gas particles makes it easy for us to compress a gas by simply applying pressure on it.
This is why we can change the shape and volume of a balloon simply by squeezing it.
<br/><br/>
The table below shows the differences among solid, liquid, and gas phases resulting from the spacing and behavior of their particles as discussed above.
<br/><br/><br/>
<table width='800' align='center'><tr><td align='center'><b>$tfont3 Properties of Solids,<br/>Liquids, and Gases </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Property</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Solid</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Liquid</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Gas</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 compres-sibility</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can not be com-pressed</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can not be com-pressed</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can be com-pressed</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 viscosity</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can not flow</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can flow</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 can flow</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 shape</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 definite and constant</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 takes the shape of the bottom of its container</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 takes the entire shape of its container</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 volume</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 definite and constant</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 definite and constant</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 indefinite</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 density</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 high density</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 medium density</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 low to very low density</td> 
</tr>
</table>
";
?>




















