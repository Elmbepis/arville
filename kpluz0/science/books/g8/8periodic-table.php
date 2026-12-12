<?php

$grd=$grd;
$title="The Periodic Table<br/>of Elements";
$img1="images/periodic-table1.jpg";
$img2="images/periodic-table2.jpg";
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

The Periodic Table of Elements, or simply periodic table, is a table of all elements arranged according to their atomic numbers. 
The modern periodic table is based on the one developed and published by a Russian schoolteacher named Dmitri Mendeleev in 1869.
<br/><br/>
The periodic table consists of rows and columns.  The rows of the periodic table are called 'periods' while the columns are called 'groups'.
<br/><br/>
The periodic table is very useful in the study of elements (and all of matter in general) because it can predict certain properties of an element based on its position in the table.  
In fact, it is called a periodic table because it shows a regular pattern of behavior among elements, including those that have yet to be discovered.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
$vio<u>The Atomic Number</u>$black
<br/><br/>
The atomic number of an element refers to the number of protons in its atom.  Each element has its own unique atomic number.  For example, hydrogen's atomic number is '1' because its atom has one electron.
<br/><br/>
The periodic table lists all the elements in order of increasing atomic numbers.  The first element entered in the periodic table is therefore hydrogen, since its atomic number is '1'.
<br/><br/>
$vio<u>The Mass Number</u>$black
<br/><br/>
All atoms of the same element have the same number of protons.  However, some atoms of the same element may have different numbers of neutrons.   The different forms of the same element, which are distinguished from each other by the number of neutrons in their atoms' nuclei, are called isotopes of that element.
<br/><br/>
For example, hydrogen has three natural isotopes.  All of the atoms of these three isotopes have one proton and one electron.  However, hydrogen's ordinary isotope, called protium, doesn't have a neutron.  The second isotope, called deuterium, has one neutron.  The third isotope, called tritium, has three neutrons.
<br/><br/>
The mass number of an element is the sum of the number of protons and the number of neutrons in the atom of that element.
<br/><br/>
$vio<u>The Atomic Mass</u>$black
<br/><br/>
The atomic mass of an element is the total mass of the protons, neutrons, and electrons in a single atom of that element.   
Since the mass of an electron is very small compared to the mass of a proton and neutron, the atomic mass depends mainly on how many protons and neutrons an atom has. 
The mass of a proton is practically equal to (but actually less than) that of a neutron.
<br/><br/>
Atomic mass is usually expressed in atomic mass units (amu).  One amu is defined to be 1/12 the mass of carbon 12, the most common type or isotope of carbon. Carbon 12, therefore, has an atomic mass of 12 amu.
<br/><br/>
If expressed in amu, the atomic mass of an element is basically the sum of the number of protons and number of neutrons in the atom's nucleus.   For example, an oxygen atom has 8 protons and 8 neutrons in its nucleus, so its atomic mass is 16 amu.
<br/><br/>
The atomic mass of each element is also listed in a standard periodic table.  Its listed value, however, is the average mass of all atoms of the element, calculated based on the relative abundances of its isotopes.
<br/><br/>
The periodic table also lists the atomic number, symbol, and atomic mass of each element.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
@blue
Groupings of<br/>
Similar Elements
@nblue
<br/><br/>
Various elements may be grouped together based on their common characteristics.  The common groupings of elements are presented below.
<br/><br/>
$vio<u>Alkali Metals</u>$black
<br/><br/>
The alkali metals, found in Group 1 of the periodic table, consist of the elements lithium (Li), sodium (Na), potassium (K), rubidium (Rb), cesium (Cs), and francium (Fr).
<br/><br/>
Alkali metals, like other metals, are soft, malleable, ductile, and good conductors of heat and electricity.  With only one electron in their outer shell, they are very reactive.  
They form ionic bonds with other elements, an example of which is the reaction of sodium with chlorine to form sodium chloride, or table salt.
<br/><br/>
$vio<u>Alkaline Earth Metals</u>$black
<br/><br/>
The alkaline earth metals, found in Group 2 of the periodic table, consist of beryllium (Be), magnesium (Mg), calcium (Ca), strontium (Sr), barium (Ba), and radium (Ra). They are shiny, silvery-white, and reactive metals.
<br/><br/>
$vio<u>Transition Metals</u>$black
<br/><br/>
Transition metals consist of 38 metals from groups 3 to 12 of the periodic table. Like all metals, they are ductile, malleable, and good conductors of heat and electricity.
<br/><br/>
An interesting thing about transition metals is that their valence electrons are present in more than one shell. This allows them to exhibit several common oxidation states.
<br/><br/>
Some transition metals are very familiar to people, but some are very rare. Well-known transition metals include iron (Fe), cobalt (Co), nickel (Ni), copper (Cu), zinc (Zn), silver (Ag), cadmium (Cd), tungsten (W), platinum (Pt), gold (Au), and mercury (Hg).
<br/><br/>
The only known elements to produce a magnetic field, iron, nickel, and cobalt, are all transition metals.
<br/><br/>
$vio<u>Poor metals</u>$black
<br/><br/>
The poor metals are certain elements found in groups 13, 14, 15, and 16 of the periodic table. They include Aluminum (Al), gallium (Ga), indium (In), thalium (Tl), tin (Sn), lead (Pb), bismuth (Bi), and polonium (Po).
<br/><br/>
These elements are ductile and malleable like other metals. Unlike the transition elements, however, their valence electrons are only present in their outer shell.
<br/><br/>
$vio<u>Metalloids</u>$black
<br/><br/>
In the periodic table, metalloids are the elements found along the stair-step line that separates metals from non-metals. They include the elements boron, silicon, germanium, arsenic, antimony, tellurium, and polonium. Note that polonium may also be considered as a 'poor metal'.
<br/><br/>
Metalloids are elements that have properties of both metals and nonmetals. As such, they are difficult to classify absolutely as either a metal or a nonmetal.
<br/><br/>
Some metalloids, like silicon and germanium, are semiconductors.  This means that they are normally in between being a conductor and an insulator. Under certain conditions, however, they can be turned into good conductors (or insulators) of electricity.
<br/><br/>
$vio<u>Non-metals</u>$black
<br/><br/>
The non-metals (excluding the halogens and noble gases), are the elements in groups 14 to 16 of the periodic table. They consist of hydrogen, carbon, nitrogen, oxygen, phosphorus, sulfur, and selenium. 
<br/><br/>
At room temperatures, some non-metals are gases while some are solids. Non-metals are the opposites of metals: they are brittle, dull, and poor conductors of heat and electricity.
<br/><br/>
$vio<u>Halogens</u>$black
<br/><br/>
The halogens are the five non-metallic elements found in group 17 of the periodic table.  They are fluorine (F), chlorine (Cl), bromine (Br), iodine (I), and astatine (At).
<br/><br/>
$vio<u>Noble Gases</u>$black
<br/><br/>
The noble gases are the 6 elements of group 18 of the periodic table. They are all odorless, colorless, monatomic gases with very low chemical reactivity. 
The noble gases are helium (He), neon (Ne), argon (Ar), krypton (Kr), xenon (Xe), and the radioactive radon (Rn).
<br/><br/><br/>
@blue
Periodicity of Properties<br/>
of Elements
@nblue
<br/><br/>
As early as the 19th century, scientists have already noticed the periodicity of properties of elements.
This means that certain properties of elements form a trending pattern that can be used to predict the properties of elements that are yet unknown.
<br/><br/>
It was Dmitri Mendeleev (1834-1907), however, who formulated the Periodic Law and successfully created a practical version of the periodic table of elements. 
A Russian-born chemist, Mendeleev's modern periodic table ordered the elements by atomic weights (molar masses), creating an arrangement of elements that could predict the existence of elements that were not even known to him at the time.
<br/><br/>
The periodic table that we use today arrange elements in order of atomic number.
Like any table, the periodic table consists of rows called periods and columns called groups.
<br/><br/>
It is laid out such that elements with similar properties are found under the same column.
For example, in the periodic table shown above, elements found under Group 18 (He, Ne, Ar, Kr, Xe, Rn, and Og) are all noble gases, which are odorless, colorless, monatomic gases with very low chemical reactivity.
<br/><br/>
Each new period represents another full shell of electrons.
Elements in each group, on the other hand, have the same number of electrons in their outer shell.  Outer shell electrons determine how an element reacts with other elements.
<br/><br/>
Specific patterns that relate to certain characteristics of a certain element and can be seen in the periodic table are called periodic trends.
Major periodic trends include those that ivolve electronegativity, ionization energy, electron affinity, atomic radius, melting point, and metallic character.
<br/><br/>
$vio<u>Atomic Radius</u>$black
<br/><br/>
In general, atomic radius decreases across a period from left to right and increases down a group.
<br/><br/>
Within a period from left to right, electrons are added to the same shell while protons are added to the nucleus, making the nucleus more positively charged. 
As the nucleus becomes more positive, it attracts the electrons more strongly, pulling the atom's shell closer to the nucleus. This, in effect, decreases the atomic radius.
<br/><br/>
Down a group, the valence electrons occupy higher energy levels, making them farther away from the nucleus. 
Electron shielding also prevents these outer electrons from being attracted strongly to the nucleus.
<br/><br/>
The weaker attraction of the electrons to the nucleus and the additional valence shell increases the atomic radius as elements go down the same group.
<br/><br/>
$vio<u>Electronegativity</u>$black
<br/><br/>
Electronegativity is defined as the tendency of an atom participating in a covalent bond to attract the bonding electrons.
In other words, electronegativity measures an atom's tendency to attract and form bonds with electrons. 
<br/><br/>
The tendency of an atom to lose or gain electrons depends on the number of its valence electrons.
A valence electron is an electron in the outer shell of an atom that are free to form a chemical bond.
<br/><br/>
Atoms whose outermost shell are almost empty of valence electrons would tend to simply lose these electrons than gain new ones to fill the shell.
On the other, those whose outermost shell is almost full of valence electrons already tend to accept new electrons than lose them.
<br/><br/>
Because elements on the left side of the periodic table have valence shells that are less than half-full, they tend to lose electrons. 
In contrast, elements on the right side of the periodic table have almost completely filled valence shells, so they tend to accept electrons. 
<br/><br/>
Thus, from left to right across a period of elements, electronegativity increases.
From top to bottom down a group, however, electronegativity decreases because of the relatively greater distance between the valence electrons and the nucleus due to the larger atomic radius. 
or a greater atomic radius.
<br/><br/>
$vio<u>Electron Affinity</u>$black
<br/><br/>
Electron affinity is defined as the amount of energy released when an electron is added to a neutral atom or molecule to form a negative ion.
It is basically a measure of an element's tendency to accept or gain electrons.
<br/><br/>
Electron affinity increases (becomes more negative) across a period from left to right because the attraction between electrons and the nucleus becomes stronger from left to right.
As an element moves to the right of the table, the number of protons in its nucleus increases, resulting in a more positive nucleus.    
The more positive nucleus attracts the electrons stronger.
<br/><br/>
The higher tendency of an element on the right side of the periodic table to get its valence shell completely filled is also a factor. 
When the gain of an electron completely fills a valence shell, the atom releases more energy as it becomes more stable, which means a higher electron affinity.
<br/><br/>
Thus, generally, electronegativity and electron affinity exhibits the same trend in the periodic table.
<br/><br/>
$vio<u>Ionization Energy</u>$black
<br/><br/>
Ionization energy is commonly defined as the energy required to remove an electron from a gaseous atom.
<br/><br/>
Ionization energy generally increases across a period from left to right, which is similar to the trend exhibited by electronegativity and electron affinity in the periodic table. 
As the atomic radius decreases from left to right across a period, the attractive force between the electrons and the nucleus increases.
The greater attraction requires more energy to remove a valence electron from its shell, which means a higher ionization energy.
<br/><br/>
Down the same group, the attraction between the electrons and the nucleus is weaker, so the ionization energy is reduced 
<br/><br/>
$vio<u>Metallic Character</u>$black
<br/><br/>
The metallic character of an element can be defined as the tendency of its atom to lose an electron. 
As we've discussed above, the tendency to lose an electron decreases from left to right across a period because the attractive force between the electrons and the nucleus increases. 
Thus, metallic character decreases from left to right across a period.
<br/><br/>
Metallic character increases as elements move down a group because of the weaker attraction between the electrons and the nucleus, increasing the tendency to lose an electron. 
";
?>




















