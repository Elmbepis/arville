<?php

$grd=$grd;
$title="Interpreting Simple Maps";
$img1="images/map1.jpg";
$img2="images/map2.jpg";
$img3="images/map3.jpg";
$img4="../images/others/map2.jpg";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:18pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:30pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	}

$article="
A map is a diagram of an area of land or sea showing the places, roads, and physical features found in that area.
<br/><br/>
Maps are used to find the locations of places relative to each other and identify routes or roads that one can use to travel to a place.
<br/><br/>
Maps are also useful for showing landforms, water bodies, and other physical features that could be found in a place.
<br/><br/>
Interpreting a map means trying to understand what the map is showing.
This includes determining what the symbols and labels on the map mean and understanding how they relate to the physical things that they represent.
<br/><br/><br/>
@blue
Map Symbols
@nblue
<br/>
Before you can interpret a map, you must first familiarize yourself with common map symbols, such as the ones shown below.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='1' src='$img1'>
</td></tr></table>
<br/><br/>
Note that the appearances of map symbols are not standard, so they may vary from one map to another.
<br/><br/><br/>
@blue
Map Directions
@nblue
<br/>
Another important part of interpreting maps is knowing the directions on a map in relation to actual directions on Earth.
<br/><br/>
A map often contains an orientation, which is a small diagram that indicates the north, south, east, and west directions of the map.
This orientation corresponds to the actual orientation of Earth's geography, such that the north direction on a map points to Earth's geographic north pole, also called the true north.
<br/><br/>
$vio<u>Relative Locations</u>$black
<br/><br/>
A relative location is the position of a place with respect to a reference place.
This is often stated using both the distance and the direction of a place from the reference place.
<br/><br/>
Let's look at the simple map of Metro Manila below to understand this. 
Given the map's orientation, we can determine the relative location of one city to another.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='1' src='$img2'>
</td></tr></table>
<br/><br/>
For example, using the map above, we can say that Quezon city is north of Makati while Pasig is east of Manila.
This is the same as saying that Makati is south of Quezon City and Manila is west of Pasig.
<br/><br/>
Now, can you come up with other examples of relative locations in Metro Manila using this map?
<br/><br/>
$vio<u>Navigation</u>$black
<br/><br/>
Once you've identified the direction of Earth's true north, you can determine all the other directions.
With a map, you can determine the direction you need to go to in order to reach another place from where you are.
<br/><br/>
Let's use the simple map of Cavite below to illustrate this.
Say that you are on a plane flying over point A in Tanza.
What should you do if you want to go to point B in Silang?
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='1' src='$img3'>
</td></tr></table>
<br/><br/>
The first step is to determine the true north (Earth's geographic north pole) using navigation tools.
We then need to align the north of the map with this true north.
Based on the map, we simply need to take the direction about 125 degrees clockwise from the direction pointing to north to go from point A in Tanza to point B in Silang.
<br/><br/>
@blue
Interpreting Maps
@nblue
<br/>
The true test of whether we can interpreting a map correctly or not is by being able to reach an actual place from where we are by simply using a map.
<br/><br/>
Now, let's try to interpret the map below by following the directions and answering the questions below it.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='1' src='$img4'>
</td></tr></table>
<br/><br/>
$red Exercise # 1$black
<br/><br/>
Start at point A. Walk to the north then turn west on Mangga Street. Continue walking until you cross Buko St. At this point, what would you see on your right?
<br/><br/>
$blue Answer:$black
<br/><br/>
If you follow the directions above, you would end up on Mangga St. facing west, just west of Buko St. Thus, what should be on your right is the blue house.
<br/><br/>
$red Exercise # 2$black
<br/><br/>
2. Start at point B. Walk to the south then turn east on Saging Street. Walk a few steps without reaching Duhat St. What would you see on your left?
<br/><br/>
$blue Answer:$black
<br/><br/>
If you follow the directions above, you would end up on Saging St. facing east, just between Buko St. and Duhat St. Thus, what should be on your left is the school.
";

?>


















