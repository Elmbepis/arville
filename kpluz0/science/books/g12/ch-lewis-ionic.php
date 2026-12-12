<?php
$grd=$grd;
$title="Lewis Structures of<br/>Ionic Compounds";
$img1="images/lewis-struc3.jpg";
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

Lewis structures, also known as Lewis dot structures, are diagrams used to represent the arrangement of atoms and the distribution of valence electrons in molecules or ions. 
These structures provide a visual way to depict how atoms are bonded together through the sharing or transfer of electrons, helping to illustrate the chemical bonding and electron distribution within a compound.
<br/><br/>
In Lewis structures, dots are used to represent valence electrons around atoms, and lines are used to symbolize covalent bonds formed when atoms share electrons.
Note that in the context of ionic bonding, some ions may contain covalent bonds inside their own structures.
<br/><br/>
Drawing Lewis structures for ionic compounds involves representing the arrangement of ions and the distribution of valence electrons. While Lewis structures are more commonly used for covalent compounds, one can still apply a 
simplified version of the approach to ionic compounds, as explained below. 
<br/><br/><br/>
@blue
How to Draw Lewis Structures<br/>for Ionic Compounds
@nblue
<br/><br/>
Drawing Lewis structures for ionic compounds involves representing the arrangement of ions and the distribution of valence electrons. While Lewis structures are more commonly used for covalent compounds, you can still apply a simplified version 
of the approach to ionic compounds. 
<br/><br/>
Below are the steps used in drawing Lewis structures for ionic compounds.
<br/><br/>$vio<u>
1. Identify the ions.
</u>$black<br/><br/>
Determine the ions present in the ionic compound. One ion will be positively charged (cation), and the other will be negatively charged (anion).
<br/><br/>$vio<u>
2. Determine the total valence electrons.
</u>$black<br/><br/>
Count the total number of valence electrons in both ions. Valence electrons are the outermost electrons of an atom, typically determined by its group number in the periodic table.
<br/><br/>$vio<u>
3. Write the Lewis symbols for the ions.
</u>$black<br/><br/>
For each ion, write its Lewis symbol (element symbol with dots representing valence electrons) by placing the appropriate number of dots around the symbol. For cations, remove electrons from the highest energy level (valence shell) first. 
For anions, add extra electrons to achieve a stable electron configuration.
<br/><br/>$vio<u>
4. Form an ionic bond.
</u>$black<br/><br/>
Place the cation and anion symbols next to each other to indicate the formation of an ionic bond. Parentheses or brackets are typically used to enclose the ions inorder to distinguish them. The cation should be on the left and the anion on the right.
<br/><br/>$vio<u>
5. Distribute the electrons.
</u>$black<br/><br/>
Distribute the electrons from the anion(s) to the cation(s) to form complete electron shells for both ions. Electron transfer occurs to achieve noble gas electron configurations.
<br/><br/>$vio<u>
6. Check for charge balance.
</u>$black<br/><br/>
Write the charge of each ion beside it. Make sure that the charges of the cations and anions balance each other out to create a neutral ionic compound. The total positive charge should equal the total negative charge. 
<br/><br/>$vio<u>
7. Finalize the structure.
</u>$black<br/><br/>
Finalize the Lewis structure for the ionic compound by ensuring the proper arrangement and labelling of the ions (including the charges) and showing the correct distribution of valence electrons.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>

"
?>
