<?php
$grd=$grd;
$title="Electrical Circuits";
$img1="images/pcb.jpg";
$img2="images/bulb-circuit.jpg";
$img3="images/series-circuit.jpg";
$img4="images/parallel-circuit.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000CC'>";
$red=$font."<font color='#CC0000'>";
$black=$font."<font color='#000000'>";
$article="
An electrical circuit is an electrically powered system that includes a closed path around which electric current can flow so that its electrical energy can perform a certain useful function.  
<br/><br/>
The term 'electronic circuit' is generally applied to an electrical circuit that works with voltages and currents that are much lower than those used in power generation and distribution circuits.  This tutorial will focus on electronic circuits. 
<br/><br/>
An electronic circuit is composed of three major parts: 
<br/><br/>
1) its power supply, which produces the electric current and voltage needed to operate the circuit, 
<br/><br/>
2) its electronic components, which are the electronic devices that perform specific functions for the proper operation of the circuit, and 
<br/><br/>
3) its conductors, which connect the different electronic components to each other as well as to the power supply. 
<br/><br/>
Electronic circuits generally use low-voltage DC power supplies, such as batteries and AC-to-DC power converters, because most electronic components are designed to work from low-voltage DC power. 
Even electronic circuits that are plugged into AC outlets convert the high AC voltage (220 volts in the Philippines) into a lower DC voltage before it is used to power the circuit. 
<br/><br/>
Electronic components used in circuits include resistors, capacitors, inductors, diodes, transistors, integrated circuits (IC's), etc.  By combining these and connecting them in the right manner, one can build a circuit that performs any given set of functions. 
<br/><br/>
The conductors in an electronic circuit may be in the form of wires or a pattern of metal traces etched onto a printed circuit board (PCB). 
PCB's are the boards that one sees inside electronic devices or appliances onto which the various electronic components are soldered. 
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
Here are some examples of what circuits can do: 
<br/><br/>
1)  amplification of current or voltage signals, 
<br/><br/>
2) switching a current or voltage signal on and off, 
<br/><br/>
3) shaping of waves or pulses, 
<br/><br/>
4) digital processing of data and computation, 
<br/><br/>
5) storage of data in digital memory, 
<br/><br/>
6) transmission of data through wires or electromagnetic waves, 
<br/><br/>
7) driving of motors, 
<br/><br/>
8) lighting up bulbs and other light-emitting devices, and 
<br/><br/>
9) conversion of sound waves (or any real-world stimulus) into electrical signals and vice verse. 
<br/><br/><br/>
@blue
Simple Circuits 
@nblue
<br/><br/>
A circuit's simplest definition is that it is a closed path around which electric current can flow.  
The term 'closed path' refers to the fact that the components and the power supply must be connected by conductors such that there is no break in any part of the connection. 
<br/><br/>
$vio<u>Single Bulb Circuit</u>$black
<br/><br/>
The simplest 'useful' circuit consists of one power supply such as a battery, one electronic component such as a bulb, and two wires.  
One of these wires connect one terminal of the bulb to the positive terminal of the battery while the other connects the other terminal of the component to the battery's negative terminal. 
<br/><br/>
The problem with the very simple circuit described above is that one needs to disconnect and reconnect one of the wires to turn the bulb off and on, respectively.
To fix this problem, a switch may be inserted into the circuit, as shown in the diagram below. A switch is just a component that makes or breaks the circuit path to turn the bulb on or off.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/><br/>
@blue
Parallel and<br/>Series Circuits 
@nblue
<br/><br/>
Now, if one wants to connect not just one but two or more components in a circuit, there are two ways by which it can be connected: in series or in parallel. 
<br/><br/>
$vio<u>Series Circuit</u>$black
<br/><br/>
A series circuit is a circuit wherein the components are connected in series.  Here is how a series connection of two resistors looks like: 
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
In a series circuit, the current flowing through all the components is the same, but the individual voltages across each component may differ. 
<br/><br/>
$vio<u>Parallel Circuit</u>$black
<br/><br/>
A parallel circuit is a circuit wherein the components are connected in parallel.  Here is how a parallel connection of two resistors looks like: 
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img4'>
</td></tr></table>
<br/><br/>
In a parallel circuit, the voltages across all the components are equal, but the individual currents flowing through each of them may differ. 
<br/><br/>
The simple series and parallel circuits described above will not be able to achieve much functionality by themselves. 
One must combine many series and parallel connections of components in a larger and more complex circuit to come up with a more sophisticated electronic application. 
<br/><br/><br/>
@blue
Analog, Digital, and<br/>Mixed-Signal Circuits 
@nblue
<br/><br/>
An electronic circuit may also be classified according to the voltage and current values that it uses, i.e., it may be an analog, digital, or mixed-signal circuit. 
<br/><br/>
$vio<u>Analog Circuit</u>$black
<br/><br/>
An analog circuit is one that only uses analog voltages and current. Analog  voltages and currents can have any value from its minimum to its maximum level.  
<br/><br/>
For example, as you turn the volume knob of an ordinary radio from mute to its maximum volume level, you will hear all levels of sound volume in between these mute and maximum levels. 
<br/><br/>
$vio<u>Digital Circuit</u>$black
<br/><br/>
A digital circuit is one that only uses two levels of voltages: a low voltage, usually ranging from 0 volt to 0.4 volt, and a high voltage, which usually ranges from 3.6 volts to 5 volts.  
<br/><br/>
These low and high voltage levels actually represent the '0' and '1' bit values for representing numbers in the binary system used by computers and other digital systems. 
<br/><br/>
$vio<u>Mixed-signal Circuit</u>$black
<br/><br/>
A mixed-signal circuit, as its name implies, has both an analog circuit and a digital circuit in it.  It also often has circuits that convert analog signals into digital signals (called 'analog-to-digital converters') 
and/or circuits that convert digital signals into analog signals (called 'digital-to-analog converters'). 
<br/><br/><br/>
@blue
Other Terms<br/>Related to Circuits 
@nblue
<br/><br/>
Below are other terms with the word 'circuit' in it. 
<br/><br/>
$vio<u>Open Circuit</u>$black
<br/><br/>
An open circuit refers to a circuit in which current can not flow because there is a break or gap in the electrical path. The broken part of the electrical path is then described as being 'open'.  
<br/><br/>
The purpose of a switch in a circuit is to turn the circuit 'on' and 'off'. 
<br/><br/>
To turn on the  circuit, the switch simply connects two ends of a conductor together to complete or 'close' the electrical path and allow current to flow through the circuit.  
<br/><br/>
To turn off the circuit, it disconnects the two ends of the conductor to break or 'open' the electrical path and prevent current from flowing through the circuit. 
<br/><br/>
$vio<u>Short Circuit</u>$black
<br/><br/>
A short circuit refers to a path of low electrical resistance that is accidentally or unintentionally introduced across any part of the circuit.  
<br/><br/>
Since electric current always follows the path of least resistance, it will just flow through the short circuit and bypass the 'useful' part of the circuit across which the short circuit appeared.  A short circuit will therefore cause an electronic circuit to malfunction or even not work at all. 
<br/><br/>
A short circuit is therefore not a 'useful' circuit, but is actually a defect or damage to the circuit.  In fact, short circuits are dangerous because they allow large currents to flow, which can produce heat that can melt electrical wires and even cause fires.  This is why we sometimes hear news reports wherein a house burned down due to a short circuit. 
";
?>
