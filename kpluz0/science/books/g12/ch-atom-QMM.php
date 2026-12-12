<?php
$grd=$grd;
$title="The Quantum Mechanical<br/>Model of the Atom";
$img0="images/atom0.jpg";
$img1="images/atom1.jpg";
$img2="images/atom2.jpg";
$img3="images/atom3.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000BB'>";
$red=$font."<font color='#BB0000'>";
$black=$font."<font color='#000000'>";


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

The atomic model that people are most familiar with is the one wherein electrons orbit the nucleus in define elliptical paths like planets revolving around the sun.
This is an outdated model that has long been replaced by the quantum mechanical model (QMM) of the atom.
<br/><br/>
The QMM also consists of a central nucleus surrounded by electrons.
However, in the QMM, the electrons don't travel in elliptical orbits, but instead occupy a particular region around the nucleus.
<br/><br/>
The QMM is harder to visualize as an atomic model because the exact position and momentum (velocity and direction) of an electron can not be known at the same time in the said model.
Instead, the QMM simply gives the probability of finding an electron at a certain location.
<br/><br/>
Since both the location and movement of an electron can not predicted in the QMM, an electron could be anywhere in the region it occupies.
Thus, the QMM is best visualized as an electron cloud surrounding the nucleus, wherein each electron in the cloud behaves both as a particle and as a wave.
Hence, the QMM is also called the Electron Cloud Model.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img0'>
</td></tr></table>
<br/><br/>
@blue
The Schrodinger Equation
@nblue
<br/><br/>
In 1925, Erwin Schrodinger developed an equation that describes the wave motion of the electron, which is now known as the $vio Schrodinger Equation$black. 
<br/><br/>
The general solution of the Schrodinger equation for a particle in a potential field typically involves a wave function that can be described by three numbers. 
These numbers correspond to the three quantum numbers that characterize the state of the particle as follows:
<br/><br/>$vio<u>
1. Principal Quantum Number (n)
</u>$black<br/><br/>
This quantum number determines the energy level of the particle and its overall size. It can take on positive integer values (1, 2, 3, ...) where higher values correspond to higher energy levels and larger spatial extent.
<br/><br/>$vio<u>
2. Angular Momentum Quantum Number (&#8467)
</u>$black<br/><br/>
This quantum number relates to the orbital angular momentum of the particle and determines its shape. It can take on values ranging from 0 to (n - 1) where n is the principal quantum number. 
The allowed values of &#8467; range from 0 to (n - 1) and dictate the shape of the orbital (e.g., s, p, d, f orbitals).
<br/><br/>$vio<u>
3. Magnetic Quantum Number (m&#8467;)
</u>$black<br/><br/>
This quantum number is associated with the projection of the angular momentum along a particular axis (usually the z-axis). It can take on integer values from -&#8467; to +&#8467;, including zero. 
The magnetic quantum number specifies the orientation of the orbital in space.
<br/><br/><br/>
@blue
Pauli's Exclusion Principle
@nblue
<br/><br/>
However, Wolfgang Pauli later showed that a fourth quantum number, the spin number, is required to fully describe an electron. 
This is the most widely accepted view on electron behavior today - that it takes four (4) quantum numbers to completely describe the state and motion of any electron orbiting an atom's nucleus.
<br/><br/>
Pauli's Exclusion Principle states that no two electrons in an atom can occupy the same quantum state.
This means that no two electrons in an atom can have the same four quantum numbers.
<br/><br/>
In Bohr's atomic model, the electrons are arranged around the nucleus of the atom at certain levels of 'allowed' orbit. 
Schrodinger and Pauli's works further refined our understanding of this model. 
<br/><br/>
We shall henceforth call the different levels of orbit of electrons around the nucleus as 'subshells'. 
The farther away a subshell is from the nucleus, the higher is the energy content of its electrons.
<br/><br/><br/>
@blue
The Four Quantum Numbers 
@nblue
<br/><br/>
Each of the four quantum numbers needed to fully describe the state and motion of an electron is discussed below.
<br/><br/>$vio<u>
The Principal Quantum Number 'n'
</u>$black<br/><br/>
The principal quantum number, $vio n$black, pertains to the main energy level occupied by the electron. 
It describes not just the energy of the electron, but also its most probable distance from the nucleus.
<br/><br/>
Thus, an electron whose $vio n$black=1 is closer to the nucleus and has a lower energy than an electron whose $vio n$black=2.
A higher value of $vio n$black also means a larger orbital for the electron, which is the region of space around the nucleus wherein the electron is likely to be found.
<br/><br/>
Every subshell in an atom is referred to by a code that consists of an integer and a letter, e.g., 1s, 2s, 2p, etc. The integer in this code is actually the principal quantum number $vio n$black of the electron, 
which can assume any integer value equal to or greater than 1.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>$vio<u>
The Orbital Angular Number '&ell;'
</u>$black<br/><br/>
An electron that orbits an atomic nucleus would most likely be found in a certain region in space called its orbital or electron cloud. 
The shape of this orbital depends on the energy level of the electron.
<br/><br/>
The letter in the subshell's code (s, p, d, or f) denotes the orbital angular momentum number $vio &ell;$black of the electron. 
This quantum number, $vio &ell;$black, is what describes the orbital shape of an electron, or the general shape of the region that an electron occupies.
<br/><br/>
The angular momentum quantum number can only assume integer values from 0 to n-1, using the following convention: 
<br/><br/>
$vio &ell; = 0$black for the 's' subshell,<br/> 
$vio &ell; = 1$black for the 'p' subshell,<br/>
$vio &ell; = 2$black for the 'd' subshell, and<br/> 
$vio &ell; = 3$black for the 'f' subshell.  
<br/><br/>
Thus, the subshell '1s' has an $vio n $black value of 1 and an $vio &ell;$black value of 0.
<br/><br/>
The words 'sphere', 'dumbbell', 'double-dumbbell', and 'multilobed' are commonly used to refer to the orbital shapes of the 's', 'p', 'd', and 'f' subshells, respectively.
These shapes are all illustrated below.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>$vio<u>
The Magnetic Number 'm&ell;'
</u>$black<br/><br/>
The magnetic number $vio m&ell; $black specifies the orientation of the orbital angular momentum of the electron, representing the projection of the orbital angular momentum along a specified axis, usually the z-axis.
<br/><br/>
This quantum number can only assume integer values from $vio -&ell;$black to $vio +&ell;$black . 
Thus, for $vio &ell; = 1 $black (corresponding to the p-orbital), $vio m&ell; $black can only have three possible values: -1, 0, and +1. 
<br/><br/>
Each value of $vio m&ell; $black can accommodate a maximum of two electrons, so a 'p' orbital can have a total of 6 electrons. 
In a similar manner, an 's' orbital can only have a maximum of 2 electrons while a 'd' orbital can have 10.
<br/><br/>$vio<u>
The Magnetic Number 'm&sscr;'
</u>$black<br/><br/>
The two electrons that can occupy every $vio m&ell; $black value in an orbital can be further distinguished from each other using the fourth quantum number, $vio m&sscr;$black, which represents 
the spin number of the electron. This spin number specifies the direction in which the electron is spinning on its axis. This spin number can only have a value of either -1/2 or +1/2. 
<br/><br/>
The maximum of two electrons in the same orbital must have opposite spins.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>

"
?>
