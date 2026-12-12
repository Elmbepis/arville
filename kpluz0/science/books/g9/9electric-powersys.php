<?php
$grd=$grd;
$title="Electric Power Systems";
$img1="images/energy-trans1.jpg";
$img2="images/energy-trans2.jpg";
$img3="images/elecpowersys1.jpg";
$vio=$font."<font color='#800080'>";
$red=$font."<font color='#BB0000'>";
$blue=$font."<font color='#0000BB'>";
$black=$font."<font color='#000000'>";

//https://www.electricaltechnology.org/2013/05/typical-ac-power-supply-system-scheme.html

$article="

An electric power system is defined as a network of electrical components used to supply, transfer, and consume electric power.
The main objective of an electric power system is to produce electrical energy and make it accessible to consumers of electricity in a safe and convenient manner. 
This is done in three stages: generation, transmission, and distribution.
<br/><br/><br/>
@blue
Generation
@nblue
<br/><br/>
Generation refers to the process of producing electricity by converting nonelectrical energy into electrical energy. 
For example, hydroelectric generation systems convert the mechanical energy of moving water into electrical energy using water turbines.
<br/><br/>
The place where electric power is produced is called a generating station or power plant.
A typical generating station produces three-phase alternating current (AC) electric power wherein power is obtained from three different points or phases, the voltages and currents from which are 120&deg; out of phase from each other.
Since it produces power at three different points, it uses 3 or 4 wires depending on its configuration. 
<br/><br/>
A three-wire three-phase generating system is usually more economical than an equivalent two-wire single-phase circuit because it uses less conductor material to transmit the same amount of electrical power.
Three-phase power may be directly used by large three-phase loads (motors and equipment), or it may be used by smaller single-phase loads by tapping only one of the three phases available.
<br/><br/>
In a typical power plant, electrical power is generated at medium voltage level that ranges from 11 kV to 25 kV. The unit 'kV' stands for kilovolt, which is equivalent to 1000 volts.
This generated power is then sent to a step-up transformer to make the voltage level higher prior to transmission.
<br/><br/>
Generating stations all over the world produce electricity in a variety of ways, but they typically fall under any of the following power plant classifications.
<br/><br/>
$vio<u>
1. Fossil Fuel Power Plant
</u>$black 
<br/><br/>
A fossil fuel power plant converts the chemical energy of fossil fuels such as coal and natural gas into thermal energy through combustion.
The thermal energy is then converted into mechanical energy by an engine that rotates the alternator of a generator.
The mechanical energy is finally converted into electrical energy by the alternator of the generator.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
$vio<u>
2. Geothermal Power Plant
</u>$black 
<br/><br/>
A geothermal power plant converts the heat or thermal energy under the surface of the Earth into thermal energy, which is then converted into mechanical energy, which is finally converted into electrical energy.
<br/><br/>
$vio<u>
3. Hydroelectric Power Plant
</u>$black 
<br/><br/>
A hydroelectric power plant converts the mechanical energy of moving or falling water into electrical energy using a turbine that rotates a generator.
<br/><br/>
$vio<u>
4. Solar Power Plant
</u>$black 
<br/><br/>
A solar power plant converts the sun's electromagnetic energy (light) into electrical energy through the use of solar panels.
<br/><br/>
$vio<u>
5. Wind Power Plant
</u>$black 
<br/><br/>
A wind power plant converts the mechanical energy of moving air (wind) into electrical energy using a turbine that rotates a generator.
<br/><br/>
$vio<u>
6. Nuclear Power Plant
</u>$black 
<br/><br/>
A nuclear power plant employs nuclear fission or nuclear fusion to convert the energy held by the nuclei of atoms (nuclear energy) into thermal energy, which is heat resulting from the chain reactions.
This thermal energy is converted into mechanical energy by using it to heat up liquid water to produce pressurized steam, which is then used to drive a turbine that's attached to a generator.
Finally, the mechanical energy of the turbine is converted into electrical energy by the alternator of the generator.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
$vio<u>
7. Tidal Power Plant
</u>$black 
<br/><br/>
A tidal power plant converts the mechanical energy of ocean tides into electrical energy using a turbine that rotates a generator.
<br/><br/>
The base and peak loads of an electric power system are the minimum and maximum levels of power that consumers draw from it, respectively.
<br/><br/>
Since the base load is continuously present, power plants that carry the base load should be running all the time. 
Base load power plants typically have a high capacity and are reliable, such as large-scale hydroelectric, coal, natural gas, and nuclear power plants.
However, they are not expected to be able to quickly adapt to sudden changes in demand.
<br/><br/>
Peak load power plants, on the other hand, are those that should be able to ramp up quickly to augment the base load power plants in delivering electricity during hours of peak demand.
<br/><br/><br/>
@blue
Transmission
@nblue
<br/><br/>
Transmission is the process of carrying the generated electricity, usually over long distances, to the distribution grids that deliver the transmitted power to consumers of electricity.
It typically consists of two stages: primary transmission and secondary transmission.
<br/><br/>
$vio<u>
Primary Transmission
</u>$black
<br/><br/>
As mentioned earlier, electrical power that comes out of a power plant is typically between 11 kV and 25 kV. 
Before this generated power is sent to distribution centers via transmission lines, its voltage level must first be brought up to a much higher level, say between 100kV and 700kV, using a step-up transformer. 
In general, the greater the distance between the power plant and the distribution grid is, the higher the transmission voltage level should be.
<br/><br/>
The reason why electrical power needs to be stepped up to these high voltage levels is to reduce power losses due to the resistance of the transmission lines.
The power lost due to transmission line resistance equals I<sup>2</sup>R, where I is the current and R is the resistance.
Thus, in order to minimize resistive power losses, the transmission current should be made as low as possible. 
<br/><br/>
Recall that power is just the product of voltage and current.  Thus, to deliver the same amount of power using lesser current, the voltage must be increased.
In other words, stepping up the transmission voltage decreases the transmission current for delivering the same amount of power.
This, in turn, reduces the power losses due to transmission line resistance, making the transmission more efficient.
<br/><br/>
This initial transmission of power coming out of the generating station done at a voltage of at least 100 kV is called primary transmission.
Its purpose is to transfer a large amount of electrical power over a great distance from the generating station to a receiving station where the secondary transmission is to be initiated.
<br/><br/>
$vio<u>
Secondary Transmission
</u>$black
<br/><br/>
The destination of power from the generating station via primary transmission is not yet the distribution grid, but a receiving station where the power will be stepped down to a level between 33 kV to 66 kV prior to secondary transmission.
<br/><br/>
Once the power has been brought down to 33 kV - 66 kV, it is transmitted to a substation of the distribution grid.
This transmission at a lower voltage range of 33 kV - 66 kV is called secondary transmission. 
<br/><br/>
@blue
Distribution
@nblue
<br/><br/>
Distribution refers to the delivery of electric power from the transmission system to individual consumers. 
<br/><br/>
Like transmission, it typically consists of two stages: primary distribution and secondary distribution.
<br/><br/>
$vio<u>
Primary Distribution
</u>$black
<br/><br/>
The power delivered via secondary transmission is received by a substation of the distibution grid.
<br/><br/>
The receiving substation then uses a step-down transformer to lower the voltage from 33 kV - 66 kV to a value between 2 kV and 35 kV, such as 11 kV.
<br/><br/>
This medium voltage power is then carried to a secondary distribution substation located near the customers.
This delivery of medium voltage power to a secondary distribution substation is called primary distribution. 
<br/><br/>
$vio<u>
Secondary Distribution
</u>$black
<br/><br/>
Once the secondary distribution substation receives the medium voltage power via primary distribution, it uses a stepdown distribution transformer to reduce the voltage to about 440 V.
Recall that the transmitted power is three-phase, so this voltage (440 V) is the voltage across each of the phases.
<br/><br/>
Homes use single-phase power, so the power delivered to homes is taken from across one of the three phases and a neutral wire.
The voltage across this phase and the neutral wire is just 230 V, which is what many homes around the world get from their power outlets.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
";
?>
