<?php
$grd=$grd;
$title="Lewis Structures of<br/>Covalent Compounds";
$img1="images/lewis-struc2.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000BB'>";
$red=$font."<font color='#BB0000'>";
$black=$font."<font color='#000000'>";
$pink=$font."<font color='#CC0066'>";

if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:19pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:23pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:19pt;color:#0000BB'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:32pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:34pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:32pt;color:#0000BB'>"; 
	}

$article="

Lewis structures, often referred to as Lewis dot structures, serve as graphical depictions illustrating the layout of atoms and the allocation of valence electrons within covalent compounds. 
Covalent compounds are established by atoms participating in the sharing of electrons, a process employed to achieve a balanced and energetically stable electron arrangement. 
<br/><br/>
By outlining the arrangement of atoms and the associated sharing of electrons, Lewis structures visually convey the manner in which atoms are interconnected within these compounds.
<br/><br/>
More broadly, they aid in illustrating the molecular architecture of covalent compounds, offering insights into the ways in which atoms are connected and the manner in which their valence electrons are distributed to achieve a state of greater stability. 
<br/><br/>
These structures not only provide a tangible representation of the molecular makeup of a compound but also facilitate predictions regarding its properties, behavior, and reactivity based on its electron configuration and bonding pattern.
<br/><br/><br/>
@blue
How to Draw Lewis Structures<br/>for Covalent Compounds
@nblue
<br/><br/>
Below are the steps used in drawing Lewis structures for covalent compounds.
<br/><br/>$vio<u>
1. Count the total valence electrons.
</u>$black<br/><br/>
Determine the total number of valence electrons in all the atoms involved. Valence electrons are the outermost electrons of an atom and are involved in bonding.
<br/><br/>$vio<u>
2. Determine the central atom.
</u>$black<br/><br/>
Identify the central atom in the compound. This is usually the least electronegative atom and is typically the one with the lowest number of available valence electrons.
<br/><br/>$vio<u>
3. Connect the atoms.
</u>$black<br/><br/>
Draw a single bond (represented as a line) between the central atom and each surrounding atom. Each bond represents two electrons being shared between the atoms.
<br/><br/>$vio<u>
4. Place lone pairs.
</u>$black<br/><br/>
Distribute the remaining valence electrons as lone pairs around each atom. Each lone pair consists of two electrons that are not involved in bonding, and is depicted in the Lewis structure as two adjacent dots. 
Place these lone pairs around the atoms to satisfy the octet rule (except for hydrogen, which can have a duet).
<br/><br/>$vio<u>
5. Check for the octet rule.
</u>$black<br/><br/>
Aim to give each atom (except hydrogen) a complete octet of valence electrons, which is 8 electrons, in the Lewis structure. This is achieved through the sharing of electrons in covalent bonds and the presence of lone pairs.
<br/><br/>$vio<u>
6. Form multiple bonds if needed. 
</u>$black<br/><br/>
If the central atom does not have an octet after forming single bonds and adding lone pairs, you can form multiple bonds (double or triple bonds) between the central atom and surrounding atoms. A double bond involves sharing four electrons (two pairs), 
and a triple bond involves sharing six electrons (three pairs).
<br/><br/>$vio<u>
7. Check formal charges. 
</u>$black<br/><br/>
In some cases, you might need to check for formal charges to ensure the most stable Lewis structure. Formal charge is the difference between the number of valence electrons an atom has in the Lewis structure and its normal valence electron count.
<br/><br/>$vio<u>
8. Draw the final structure. 
</u>$black<br/><br/>
Once you have placed all the valence electrons, formed bonds, and satisfied the octet rule, you have drawn the Lewis structure of the covalent compound.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>

"
?>
