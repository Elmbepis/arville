<?php
$grd=$grd;
$title="Resistors in Series<br/>and in Parallel";
$img1="images/series-parallel.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000BB'>";
$red=$font."<font color='#BB0000'>";
$black=$font."<font color='#000000'>";
$pink=$font."<font color='#CC0066'>";

$article="

Resistors are common components in electrical circuits used to control the flow of electric current. When multiple resistors are connected in a circuit, they can be arranged in two primary configurations: series and parallel. Each configuration has distinct properties that affect the overall resistance of the circuit. Here's an explanation of resistors in series and in parallel:
<br/><br/><br/>
@blue
Resistors in Series
@nblue
<br/><br/>
In a series circuit, resistors are connected one after the other along a single pathway in the circuit. This arrangement ensures that the same current flows through each resistor, effectively creating a single path for the electrons to follow. 
<br/><br/>
The voltage in a series circuit, on the other hand, is divided among the resistors according to their respective resistance values. This division of voltage can be explained using Ohm's law, 
V = IR, where V represents voltage, I represents current, and R represents resistance. Each resistor in the series circuit experiences a voltage drop according to its resistance.
<br/><br/>
Additionally, the total voltage (VT) across a series circuit is equal to the sum of the voltages across each individual resistor. To find the total voltage, you simply add up the voltages across each resistor. 
This can be expressed as follows for n resistors:
<br/><br/>
$pink V<sub>total</sub> = V<sub>1</sub> + V<sub>2</sub> + V<sub>3</sub> + ... + V<sub>n</sub> $black 
<br/><br/>
The total resistance in a series circuit is the sum of the individual resistances. Mathematically, if you have n resistors connected in series, the total resistance (RT) is calculated as follows:
<br/><br/>
$pink R<sub>total</sub> = R<sub>1</sub> + R<sub>2</sub> + R<sub>3</sub> + ... + R<sub>n</sub> $black 
<br/><br/>
$blue Example 2$black
<br/><br/>
Find the total resistance of a series connection of a 500-ohm resistor, 1-kiloohm resistor, and 22-kiloohm resistor. 
<br/><br/>
$red Solution:$black
<br/><br/>
R<sub>total</sub> = R<sub>1</sub> + R<sub>2</sub> + R<sub>3</sub>
<br/><br/>
= 500 &#8486; + 1000 &#8486; + 22000 &#8486;
<br/><br/>
= 23500 &#8486;
<br/><br/>
= $pink 23.5 k&#8486;$black
<br/><br/>
In a series connection, the total resistance is greater than any of the individual resistances.
<br/><br/><br/>
@blue
Resistors in Parallel
@nblue
<br/><br/>
When resistors are connected in parallel, they are linked to the same two points in the electrical circuit, providing multiple pathways for the electric current to flow. This arrangement allows for individual, parallel routes that the current can take, 
and it contrasts with the series connection where all components are aligned one after the other along a single path. 
<br/><br/>
In a parallel circuit, the current is divided among the resistors according to their individual resistance values. Each resistor allows a fraction of the total current to flow through it.
The voltage across each resistor is the same and is equal to the total voltage supplied by the source. This is because each resistor is connected directly to the source.
<br/><br/>
Parallel circuits are commonly used when you want to maintain a consistent voltage across multiple components. They are employed in most household electrical circuits, including outlets, switches, and appliances, 
to ensure devices operate independently without affecting each other.
<br/><br/>
In a parallel circuit, the total resistance is calculated differently compared to a series circuit. 
To find the total resistance of n resistors in a series connection, the following formula is used:
<br/><br/>
$pink 1/R<sub>total</sub> = 1/R<sub>1</sub> + 1/R<sub>2</sub> + 1/R<sub>3</sub> + ... + 1/R<sub>n</sub> $black 
<br/><br/>
$blue Example 1$black
<br/><br/>
Find the total resistance of a parallel connection of a 100-ohm resistor, 200-ohm resistor, and 500-ohm resistor. 
<br/><br/>
$red Solution:$black
<br/><br/>
1/R<sub>total</sub> = 1/R<sub>1</sub> + 1/R<sub>2</sub> + 1/R<sub>3</sub>
<br/><br/>
= (1/100 + 1/200 + 1/500) / &#8486;
<br/><br/>
= 0.017 / &#8486;
<br/><br/>
C<sub>total</sub> = 1 / (0.017 / &#8486;)
<br/><br/>
= $pink 58.82 &#8486;$black
<br/><br/>
In a parallel connection, the total resistance is less than the smallest individual resistance connected.
<br/><br/>
<table align='left'><tr><td align='left'>
<img border='0' src='$img1'>
</td></tr></table>

"
?>
