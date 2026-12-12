<?php

$grd=$grd;
$title="Earthquakes";
$img1="images/tectonic-plates.jpg";
$img2="images/earthquakes1.jpg";
$img3="images/earthquakes2.jpg";
$img4="images/earthquakes3.jpg";
$img5="images/earthquakes4.jpg";
$img6="images/earthquakes5.jpg";
$img7="images/earthquakes6.jpg";
$img8="images/earthquakes7.jpg";

if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	}

$article="
Every once in a long while, we feel the ground and our surroundings shake for a few seconds. 
We know that such events are called earthquakes.
But do you know why earthquakes occur?
<br/><br/>
In this lesson, we will learn what earthquakes are and what often cause them.
We will also learn how to respond when an earthquake happens.
<br/><br/><br/>
@blue
What are Earthquakes?
@nblue
<br/>
The outer shell of Earth, which includes its crust and the upper layer of its mantle, is called the lithosphere. 
<br/><br/>
The lithosphere is made up of several large pieces of rock that can move.
These moving pieces of rock are called tectonic plates.
<br/><br/>
Tectonic plates are semirigid and come in irregular shapes and sizes.
They are pushed and pulled in different directions from time to time. 
<br/><br/>
There are seven major tectonic plates, which cover 95% of Earth's surface: the African plate, Antarctic plate, Eurasian plate, Indo-Australian plate, 
North American plate, Pacific plate, and South American plate.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/>
When tectonic plates move too much, a part of Earth's crust breaks and causes the ground to shake. 
This shaking of the ground is called an earthquake.
<br/><br/>
Earthquakes caused by tectonic plate movements are called tectonic earthquakes.
They occur at tectonic plate boundaries. 
<br/><br/>
A crack in the earth's crust is called a fault.
Tectonic plate boundaries are basically very large cracks in the earth's crust, so they are all faults.
<br/><br/>
However, not all faults are tectonic plate boundaries.
Many faults smaller than plate boundaries exist.
Rocks on opposite sides of such faults may also move with respect to each other and cause tectonic earthquakes.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/>
Faults may be a few millimeters to thousands of kilometers long. 
Traces of a fault that can be seen on Earth's surface are called fault lines.
<br/><br/>
The Marikina Valley Fault System in Luzon is an example of a fault system in the Philippines.
This fault system  extends from Bulacan in the north to Canlubang, Laguna in the south.
<br/><br/>
It runs through the province of Rizal, Metro Manila, and the provinces of Cavite and Laguna.
In Metro Manila, it passes through the cities of Quezon, Marikina, Pasig, Makati, Taguig and Muntinlupa.
<br/><br/>
Its west segment, known as the West Valley Fault, poses a serious threat of a powerful earthquake
in Metro Manila and nearby provinces.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/>
Not all earthquakes are tectonic. 
Some earthquakes are caused by magma, the molten rock under volcanoes. 
<br/><br/>
Moving magma sometimes tries to squeeze through rocks, causing them to break. 
When a rock breaks due to magma movement, an earthquake happens.
Earthquakes due to magma or volcanic activity are called volcanic earthquakes.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img4'>
</td></tr></table>
<br/>
Man-made explosions, whether on Earth's surface or underground, may also cause earthquakes.
<br/><br/>
The point of origin of an earthquake is called its focus or hypocenter.
The point on the earth's surface directly above the focus is called the earthquake's epicenter.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img5'>
</td></tr></table>
<br/>
When a large rock movement happens under the ocean, an underwater earthquake arises. 
The rock movement also causes the ocean water to move. This creates a large ocean wave at the surface called a tsunami. 
Large tsunamis can be very harmful and destructive.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img6'>
</td></tr></table>
<br/>
The Richter scale is the first widely used method for measuring the magnitude of an earthquake.
Magnitude is a measure of how powerful an earthquake is.
<br/><br/>
The Richter scale expresses the magnitude of an earthquake as a number.
To better understand how it works, below are some descriptions of earthquakes of different magnitudes as measured by the Richter scale.
<br/><br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 The Richter Scale </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>&nbsp;Magnitude&nbsp;</b></td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>Description</b></td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 2</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 smallest quake that we can feel</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 3</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 felt by people near the epicenter</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 4</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 may cause light damage around the epicenter</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 5</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 may damage weak buildings near the epicenter</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 6</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 causes significant damage near the epicenter</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 7</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 felt around the world and causes serious damage</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 8-9</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 causes very massive destruction over a wide area</td>
</tr></table>
<br/><br/>
Loss of human life becomes a major concern for earthquakes of magnitude 6 and above.
<br/><br/>
In the Richter scale, each level is 10 times greater than the level below it.
Thus, a magnitude 7 earthquake is ten times stronger than a magnitude 6 earthquake!
<br/><br/>
Unfortunately, the Richter scale is not so accurate when measuring very powerful earthquakes. 
Presently, scientists prefer to use the moment magnitude scale to measure the energy released by earthquakes. 
This scale works over a wider range of earthquake magnitudes.
<br/><br/><br/>
@blue
Preparing for an Earthquake
@nblue
<br/>
People may get severely injured or even die during an earthquake. 
As such, everyone must be prepared for the occurrence of an earthquake.
<br/><br/>
Nobody can predict exactly when an earthquake will happen.
However, you can do some things to make you ready for an earthquake before it even happens.
<br/><br/>
@vio<u>Things to Do Before an Earthquake</u>@nvio
<br/><br/>
Secure all things in your house that may fall or topple if an earthquake happens, including small appliances, shelves, and hanging objects. 
Store heavy and breakable objects on low shelves.
<br/><br/>
Practice the 'Drop, Cover, and Hold' routine with your family.
This is a set of actions you need to do if you're indoors during an earthquake.
First, drop to the ground. Next, take cover by getting under a sturdy piece of furniture like a table. Lastly, hold onto the furniture until the shaking stops. 
<br/><br/>
Have a way to communicate with your family if an earthquake happens.
<br/><br/>
Prepare an emergency supply kit that includes a flashlight, a whistle, power banks, medicines, and enough food and water for at least three days.
<br/><br/>
@vio<u>What to Do During an Earthquake</u>@nvio
<br/><br/>
If you are indoors during an earthquake, immediately do the 'Drop, Cover, and Hold' routine like you practiced.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img7'>
</td></tr></table>
<br/>
Do not use elevators nor attempt to go outside while there is an earthquake. 
Passing through doorways while the ground is shaking is not safe.
<br/><br/>
If there are no tables or desks near you, stay crouched in a sturdy corner while covering your face and head with your arms.
Stay away from glass windows and things that could fall, such as lighting fixtures.
<br/><br/>
If you are outdoors during an earthquake, move away from buildings, posts, and utility wires.
Stay in the open until the shaking stops. 
<br/><br/>
@vio<u>What to Do After an Earthquake</u>@nvio
<br/><br/>
After an earthquake, be alert and expect aftershocks to follow.
Check yourself for any injuries. 
Provide assistance to others if you have training.
<br/><br/>
If you're in a damaged building, go outside and move away from the building.
Never enter damaged buildings.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img8'>
</td></tr></table>
<br/>
If you are near a sea or an ocean, go to a higher ground immediately after the shaking stops.
<br/><br/>
If you are trapped under debris after an earthquake, do not make movements that might disturb your surroundings or kick up dust.
<br/><br/>
Cover your mouth with a handkerchief or piece of clothing. Do not light a match.
<br/><br/>
If you have your phone with you, send a text for help. 
Tap on a pipe or wall so rescuers can find you. 
Use your whistle if you have one. 
So as not to inhale too much dust, shout only as a last resort.
<br/><br/>
Once safe, monitor local news reports for emergency information and instructions.
";
?>




















