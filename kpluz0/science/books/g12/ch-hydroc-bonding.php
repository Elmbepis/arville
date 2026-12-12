<?php
$grd=$grd;
$title="Bonding Patterns<br/>in Hydrocarbons";
$img1="images/periodic-table3.jpg";
$img2="images/periodic-table2.jpg";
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

Hydrocarbons are organic compounds composed of carbon and hydrogen atoms. They are the simplest class of organic molecules and serve as the building blocks for more complex organic compounds. 
The bonding patterns in hydrocarbons are determined by the way carbon atoms form covalent bonds with each other and with hydrogen atoms. There are two main types of hydrocarbons: aliphatic hydrocarbons and aromatic hydrocarbons.
<br/><br/><br/>
@blue
Aliphatic Hydrocarbons
@nblue
<br/><br/>
Aliphatic hydrocarbons are a class of organic compounds that consist solely of carbon and hydrogen atoms and are characterized by the absence of aromatic rings. These hydrocarbons are divided into two main categories: alkanes and alkenes/alkynes.
<br/><br/>$vio<u>
1. Alkanes
</u>$black<br/><br/>
Alkanes are a class of aliphatic hydrocarbons that are often referred to as \"saturated hydrocarbons\" because they are fully saturated with hydrogen atoms. This means that each carbon atom in an alkane forms single covalent bonds with four other atoms, 
which can be either hydrogen atoms or other carbon atoms. 
<br/><br/>
The general formula for alkanes is C<sub>n</sub>H<sub>2n+2</sub>, where \"n\" represents the number of carbon atoms in the molecule. For example, methane (CH<sub>4</sub>), ethane (C<sub>2</sub>H<sub>6</sub>), propane (C<sub>3</sub>H<sub>8</sub>), 
and so on, are all alkanes.
<br/><br/>
One of the significant characteristics of alkanes is that they exhibit a tetrahedral geometry around each carbon atom. This geometry arises due to the arrangement of four pairs of bonding electrons around the carbon atom, 
resulting in a three-dimensional structure. Alkanes are relatively unreactive compared to other types of hydrocarbons because the single bonds between carbon atoms are strong and stable.
<br/><br/>$vio<u>
2. Alkenes
</u>$black<br/><br/>
Alkenes are another class of aliphatic hydrocarbons that are unsaturated because they contain at least one carbon-carbon double bond (C=C). The general formula for alkenes is C<sub>n</sub>H<sub>2n</sub>. 
The presence of a double bond introduces a degree of reactivity and versatility not observed in alkanes. 
Examples of alkenes include ethene (C<sub>2</sub>H<sub>4</sub>), propene (C<sub>3</sub>H<sub>6</sub>), and butene (C<sub>4</sub>H<sub>8</sub>).
<br/><br/>
The carbon-carbon double bond consists of one sigma bond (&sigma;) and one pi bond (&pi;), resulting in a planar geometry around the double-bonded carbon atoms.
<br/><br/>
Due to the restricted rotation around the carbon-carbon double bond, alkenes exhibit geometric isomerism. Geometric isomers have the same molecular formula but differ in the spatial arrangement of atoms. 
The most common type of geometric isomerism in alkenes is cis-trans isomerism, where substituent groups are either on the same side (cis) or opposite sides (trans) of the double bond.
<br/><br/>$vio<u>
3. Alkynes
</u>$black<br/><br/>
Alkynes are unsaturated hydrocarbons that contain at least one carbon-carbon triple bond (C&#8801;C). The general formula for alkynes is C<sub>n</sub>H<sub>2n-2</sub>. Similar to alkenes, alkynes have restricted rotation around the carbon-carbon triple bond, 
leading to a linear geometry around the triple-bonded carbon atoms. Examples of alkynes include ethyne (C<sub>2</sub>H<sub>2</sub>), propyne (C<sub>3</sub>H<sub>4</sub>), and butyne (C<sub>4</sub>H<sub>6</sub>).
<br/><br/>
Alkynes have higher reactivity compared to alkanes and alkenes due to the presence of the triple bond, which contains one sigma bond (&#963;) and two pi bonds (&#960;). Alkynes are used in various chemical reactions to synthesize complex organic molecules. 
Like alkenes, alkynes also exhibit geometric isomerism, which is particularly evident when there are substituent groups around the triple bond.<br/><br/><br/>
@blue
Aromatic Hydrocarbons
@nblue
<br/><br/>
Aromatic hydrocarbons are a special class of compounds that contain a specific ring structure known as a benzene ring. The benzene ring consists of six carbon atoms and six hydrogen atoms, with alternating single and double bonds. 
The electrons in the double bonds are delocalized, creating a stable and resonant structure. Aromatic hydrocarbons have unique chemical properties due to the stability of the benzene ring.
<br/><br/>
The key feature of the benzene ring is the alternating arrangement of single and double carbon-carbon bonds. This bonding pattern contributes to the unique stability and reactivity of aromatic compounds.
<br/><br/>
In a benzene ring, each carbon atom forms three sigma (&sigma;) bonds with its adjacent carbon atoms and one sigma bond with a hydrogen atom. The remaining two electrons in each carbon atom are involved in the formation of a delocalized pi (&pi;) electron 
cloud above and below the plane of the ring. 
<br/><br/>
These &pi; electrons are not localized between specific carbon atoms but are shared across the entire ring structure. 
This electron cloud is often represented using resonance structures, indicating that the electrons are distributed evenly among all six carbon atoms.
<br/><br/>
The concept of resonance in aromatic compounds is crucial to understanding their stability. The delocalized &pi; electron cloud creates a phenomenon where the double bonds in the benzene ring shift rapidly between different positions, 
resulting in a stabilized, more evenly distributed electron density. 
<br/><br/>
This resonance stabilization significantly reduces the reactivity of aromatic compounds compared to what would be expected if the electrons were localized within individual bonds.
<br/><br/>
The unique stability arising from the delocalized &pi; electron system makes aromatic hydrocarbons less prone to undergoing addition reactions that commonly occur with alkenes or alkynes. Instead, aromatic compounds often engage in substitution reactions, 
where one atom or group is replaced by another without disrupting the overall stability of the ring.

";
?>
