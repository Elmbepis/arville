<?php
$grd=$grd;
$title="The Electronic<br/>Configuration of Atoms";
$img1="images/molec-geom1.jpg";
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

The electronic configuration of atoms refers to the arrangement of electrons within an atom's various energy levels, or electron shells. Electrons are subatomic particles that carry a negative charge and orbit around the nucleus of an atom, 
which contains positively charged protons and usually neutral neutrons.
<br/><br/>
The electronic configuration provides important information about an atom's chemical behavior, reactivity, and its position in the periodic table. It follows a set of principles and rules, primarily based on the quantum mechanical model of the atom. 
<br/><br/><br/>
@blue
Rules for Determining<br/>Electronic Configuration
@nblue
<br/><br/>
The key concepts and rules for determining electronic configurations are given below.
<br/><br/>$vio<u>
1. Principal energy levels (shells): 
</u>$black<br/><br/>
Principal energy levels, often referred to simply as \"shells,\" are the main regions of space around the atomic nucleus where electrons are likely to be found. Electrons are organized into these shells according to their energy levels. 
<br/><br/>
The shells are designated by the letters K, L, M, N, and so on, with K being the innermost shell closest to the nucleus. As you move further from the nucleus, the energy levels increase, and thus electrons in outer shells have higher energy.
<br/><br/>
Each shell can hold a specific maximum number of electrons, given by the formula 2n<sup>2</sup> where \"n\" is the principal quantum number of the shell, as shown below.
<br/><br/>
1.1. The K shell (n=1) can hold 2 electrons (2 &times; 1<sup>2</sup> = 2)
<br/><br/>
1.2. The L shell (n=2) can hold 8 electrons (2 &times; 2<sup>2</sup> = 8)
<br/><br/>
1.3. The M shell (n=3) can hold 18 electrons (2 &times; 3<sup>2</sup> = 18)
<br/><br/>
1.4. The N shell (n=4) can hold 32 electrons (2 &times; 4<sup>2</sup> = 32)
<br/><br/>$vio<u>
2. Sublevels (subshells)
</u>$black<br/><br/>
Each principal energy level is further divided into sublevels or subshells. These sublevels are labeled using the letters s, p, d, and f. The number of subshells within a principal energy level corresponds to the value of the principal quantum number \"n.\"
<br/><br/>
$pink s Sublevel:$black This is the simplest sublevel and can hold a maximum of 2 electrons. It is spherical in shape and is found in all energy levels.
<br/><br/>
$pink p Sublevel:$black This sublevel has a dumbbell shape and consists of three orbitals. Each p sublevel can hold a maximum of 6 electrons (2 electrons in each orbital).
<br/><br/>
$pink d Sublevel:$black The d sublevel has five different orbitals, and each can hold 2 electrons, allowing a maximum of 10 electrons in the d sublevel.
<br/><br/>
$pink f Sublevel:$black The f sublevel is more complex and consists of seven orbitals, with each orbital capable of holding 2 electrons. This gives a maximum capacity of 14 electrons in the f sublevel.
<br/><br/>
The sublevels are filled in a specific order, following the Aufbau principle, which states that electrons fill the lowest energy orbitals first before moving to higher energy orbitals. 
The order of filling is: 1s, 2s, 2p, 3s, 3p, 4s, 3d, 4p, and so on.
<br/><br/>$vio<u>
3. Pauli's Exclusion Principle
</u>$black<br/><br/>
Pauli's Exclusion Principle states that no two electrons within an atom can have the same set of quantum numbers. Quantum numbers describe the unique properties and characteristics of each electron within an atom, including its energy level, 
orbital shape, orientation, and spin. This principle enforces the idea that electrons must have distinct quantum states and cannot occupy the same quantum state simultaneously.
<br/><br/>
In other words, within a given orbital, only two electrons are allowed, and these electrons must have opposite spins (one spin up and one spin down). This is often represented as \"spin pairing,\" where electrons with opposite spins occupy the same orbital. 
Pauli's Exclusion Principle plays a crucial role in determining the arrangement of electrons within an atom's energy levels and sublevels.
<br/><br/>$vio<u>
4. Hund's Rule
</u>$black<br/><br/>
Hund's Rule deals with the arrangement of electrons within degenerate (equal energy) orbitals of a subshell. According to Hund's Rule, electrons will occupy degenerate orbitals one by one before pairing up in the same orbital.
<br/><br/>
This means that if there are multiple orbitals of the same energy level available (e.g., the three p orbitals in a p subshell), each orbital will receive one electron before any of them receive a second electron. 
Electrons in singly occupied orbitals have the same spin direction (often referred to as \"parallel spins\").
<br/><br/>
By distributing electrons this way, electron-electron repulsion is minimized, resulting in greater stability for the atom. This arrangement leads to a lower energy state, which is more favorable from an energetic standpoint.
<br/><br/>$vio<u>
5. Aufbau Principle
</u>$black<br/><br/>
The Aufbau Principle, often referred to as the \"building up\" principle, guides the order in which electrons fill the available energy levels and sublevels in an atom. According to this principle, electrons will fill the lowest energy 
orbitals available before moving to higher energy orbitals. In other words, electrons progressively fill the subshells in a specific order that corresponds to increasing energy levels.
<br/><br/>
For example, the 1s subshell (lowest energy) is filled before the 2s and 2p subshells, which are higher in energy. This step-by-step filling of orbitals according to their energy levels results in the electron configuration of an atom. 
The Aufbau Principle is a fundamental concept in understanding the electronic structure of elements and their chemical behavior.
<br/><br/>
Together, Pauli's Exclusion Principle, Hund's Rule, and the Aufbau Principle provide a framework for understanding how electrons are arranged within an atom's energy levels and sublevels, influencing the atom's overall stability and reactivity.
<br/><br/>$vio<u>
6. Representation format
</u>$black<br/><br/>
The format for representing electronic configurations follows the pattern of indicating the principal energy level and the subshell(s) along with the number of electrons in each subshell. 
For example, the electronic configuration of carbon (atomic number 6) is 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>2</sup>. This means that carbon has two electrons in the 1s orbital, two electrons in the 2s orbital, and two electrons in the 2p orbital.
<br/><br/><br/>
@blue
Electronic Configuration<br/>of Elements
@nblue
<br/><br/>
The electronic configurations of the first 60 elements are given below.
<br/><br/>
$vio 1. Hydrogen (H):$black 1s<sup>2</sup>
<br/><br/>
$vio 2. Helium (He):$black 1s<sup>2</sup>
<br/><br/>
$vio 3. Lithium (Li):$black 1s<sup>2</sup> 2s<sup>1</sup>
<br/><br/>
$vio 4. Beryllium (Be):$black 1s<sup>2</sup> 2s<sup>2</sup>
<br/><br/>
$vio 5. Boron (B):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>1</sup>
<br/><br/>
$vio 6. Carbon (C):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>2</sup>
<br/><br/>
$vio 7. Nitrogen (N):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>3</sup>
<br/><br/>
$vio 8. Oxygen (O):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>4</sup>
<br/><br/>
$vio 9. Fluorine (F):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>5</sup>
<br/><br/>
$vio 10. Neon (Ne):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup>
<br/><br/>
$vio 11. Sodium (Na):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>1</sup>
<br/><br/>
$vio 12. Magnesium (Mg):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup>
<br/><br/>
$vio 13. Aluminum (Al):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>1</sup>
<br/><br/>
$vio 14. Silicon (Si):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>2</sup>
<br/><br/>
$vio 15. Phosphorus (P):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>3</sup>
<br/><br/>
$vio 16. Sulfur (S):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>4</sup>
<br/><br/>
$vio 17. Chlorine (Cl):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>5</sup>
<br/><br/>
$vio 18. Argon (Ar):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup>
<br/><br/>
$vio 19. Potassium (K):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>1</sup>
<br/><br/>
$vio 20. Calcium (Ca):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup>
<br/><br/>
$vio 21. Scandium (Sc):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>1</sup>
<br/><br/>
$vio 22. Titanium (Ti):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>2</sup>
<br/><br/>
$vio 23. Vanadium (V):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>3</sup>
<br/><br/>
$vio 24. Chromium (Cr):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>1</sup> 3d<sup>5</sup>
<br/><br/>
$vio 25. Manganese (Mn):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>5</sup>
<br/><br/>
$vio 26. Iron (Fe):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>6</sup>
<br/><br/>
$vio 27. Cobalt (Co):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>7</sup>
<br/><br/>
$vio 28. Nickel (Ni):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>8</sup>
<br/><br/>
$vio 29. Copper (Cu):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>1</sup> 3d<sup>10</sup>
<br/><br/>
$vio 30. Zinc (Zn):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup>
<br/><br/>
$vio 31. Gallium (Ga):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>1</sup>
<br/><br/>
$vio 32. Germanium (Ge):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>2</sup>
<br/><br/>
$vio 33. Arsenic (As):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>3</sup>
<br/><br/>
$vio 34. Selenium (Se):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>4</sup>
<br/><br/>
$vio 35. Bromine (Br):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>5</sup>
<br/><br/>
$vio 36. Krypton (Kr):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup>
<br/><br/>
$vio 37. Rubidium (Rb):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>1</sup>
<br/><br/>
$vio 38. Strontium (Sr):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup>
<br/><br/>
$vio 39. Yttrium (Y):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>1</sup>
<br/><br/>
$vio 40. Zirconium (Zr):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>2</sup>
<br/><br/>
$vio 41. Niobium (Nb):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>4</sup>
<br/><br/>
$vio 42. Molybdenum (Mo):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>5</sup>
<br/><br/>
$vio 43. Technetium (Tc):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>5</sup>
<br/><br/>
$vio 44. Ruthenium (Ru):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>7</sup>
<br/><br/>
$vio 45. Rhodium (Rh):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>8</sup>
<br/><br/>
$vio 46. Palladium (Pd):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup>
<br/><br/>
$vio 47. Silver (Ag):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>1</sup>
<br/><br/>
$vio 48. Cadmium (Cd):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>2</sup>
<br/><br/>
$vio 49. Indium (In):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>3</sup>
<br/><br/>
$vio 50. Tin (Sn):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>4</sup>
<br/><br/>
$vio 51. Antimony (Sb):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>5</sup>
<br/><br/>
$vio 52. Tellurium (Te):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup>
<br/><br/>
$vio 53. Iodine (I):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>1</sup><sup>4</sup> 5d<sup>10</sup> 6p<sup>5</sup>
<br/><br/>
$vio 54. Xenon (Xe):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>1</sup><sup>4</sup> 5d<sup>10</sup> 6p<sup>6</sup>
<br/><br/>
$vio 55. Cesium (Cs):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>1</sup><sup>4</sup> 5d<sup>10</sup> 6p<sup>6</sup> 7s<sup>1</sup>
<br/><br/>
$vio 56. Barium (Ba):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>1</sup><sup>4</sup> 5d<sup>10</sup> 6p<sup>6</sup> 7s<sup>2</sup>
<br/><br/>
$vio 57. Lanthanum (La):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>1</sup> 5d<sup>1</sup> 6p<sup>6</sup> 7s<sup>2</sup>
<br/><br/>
$vio 58. Cerium (Ce):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>2</sup> 5d<sup>10</sup> 6p<sup>6</sup> 7s<sup>2</sup>
<br/><br/>
$vio 59. Praseodymium (Pr):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>3</sup> 5d<sup>10</sup> 6p<sup>6</sup> 7s<sup>2</sup>
<br/><br/>
$vio 60. Neodymium (Nd):$black 1s<sup>2</sup> 2s<sup>2</sup> 2p<sup>6</sup> 3s<sup>2</sup> 3p<sup>6</sup> 4s<sup>2</sup> 3d<sup>10</sup> 4p<sup>6</sup> 5s<sup>2</sup> 4d<sup>10</sup> 5p<sup>6</sup> 6s<sup>2</sup> 4f<sup>4</sup> 5d<sup>10</sup> 6p<sup>6</sup> 7s<sup>2</sup>

";
?>
