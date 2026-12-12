<?php
$grd=$grd;
$title="Understanding the<br/>Solar System";
$img1="images/hb2.jpg";
$img2="images/solar-system1.jpg";
$img3="images/mercury.jpg";
$img4="images/venus.jpg";
$img5="images/earth.jpg";
$img6="images/mars.jpg";
$img7="images/jupiter.jpg";
$img8="images/saturn.jpg";
$img9="images/uranus.jpg";
$img10="images/neptune.jpg";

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

The solar system is composed of the sun and all the objects that revolve around it.
<br/><br/>
Thus, the solar system includes all the eight planets that orbit the sun, as well as all the moons that revolve around these planets. 
The solar system also includes smaller heavenly bodies, such as the dwarf planets, comets, and asteroids. 
<br/><br/>
The eight planets in our solar system (arranged in order of increasing distance from the sun) are Mercury, Venus, Earth, Mars, Jupiter, Saturn, Uranus and Neptune. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/>
The solar system was formed about 4.6 billion years ago when an enormous molecular cloud collapsed due to its own gravity. 
The sun's mass makes up more than 99% of the solar system's mass. 
<br/><br/>
The four smaller inner planets, Mercury, Venus, Earth, and Mars, are also called the 'terrestrial planets'. 
They are composed primarily of rock and metal. 
<br/><br/>
The four outer planets, Jupiter, Saturn, Uranus, and Neptune, are called the 'gas giants' because they are composed mainly of gases.
They are much more massive than the terrestrial planets. 
<br/><br/>
The asteroid belt lies between the inner planets and the outer planets. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/>
Mercury and Venus, the two planets whose orbits are closer to the sun than Earth's, are called 'inferior planets'. 
<br/><br/>
The five planets whose orbits are farther from the sun than Earth's orbit (Mars to Neptune) are called the 'superior planets'. 
<br/><br/>
All planets have almost circular orbits that more or less lie within the same plane called the 'ecliptic plane'. 
<br/><br/>
Since Neptune is very, very far from the sun, it is difficult to show all the planets' relative distances from the sun in one picture.
<br/><br/>
The distance between Earth and the sun is equal to one astronomical unit (AU). 
The table below shows the absolute distances of the planets from the sun in AU's.
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Distances of the Planets<br/>from the Sun </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr><td align='center' width = '50%' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>&nbspPlanet&nbsp;</b></td><td align='center' width = '50%' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont2 <b>Distance (AU)</b></td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Mercury</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 0.4</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Venus</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 0.7</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Earth</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 1</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Mars</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 1.5</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Jupiter</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 5.2</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Saturn</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 9.6</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Uranus</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 19.2</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 Neptune</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 30</td>
</tr></table>
<br/><br/>
The figures in the second column of the table above are also the planets' relative distances from the sun (using Earth's distance as basis).
Thus, Mars and Neptune are 1.5 and 30 times farther from the sun than Earth, respectively. 
<br/><br/><br/>
@blue
Mercury
@nblue
<br/> <br/>
Mercury is the closest planet to the sun. 
Named after the fast messenger of the Roman gods, Mercury, it is the smallest planet in the solar system. 
<br/><br/>
Mercury is a rocky planet that looks very much like the moon. 
Its gray surface is covered with craters, jagged mountains, and flat plains. 
<br/><br/>
@vio<u>More Facts About Mercury</u>@nvio 
<br/><br/>
1. Mercury does not have a moon or natural satellite. 
<br/><br/>
2. Mercury's year, or the time it takes to make one complete revolution around the sun, is only 88 days long. 
<br/><br/>
3. Mercury is the second densest planet. 
<br/><br/>
4.  Mercury has a molten core. 
<br/><br/>
5.  Mercury is the second hottest planet. 
<br/><br/>
6.  Mercury has the most number of craters among the planets in the solar system. 
<br/><br/>
7. The Caloris Basin is an enormous crater on Mercury, formed when a large meteorite impacted Mercury during the early stages of the solar system's existence.  
<br/><br/>
8. The Caloris Montes are a range of mountains on Mercury that make up the rim of the Caloris Basin. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
@blue
Venus
@nblue
<br/> <br/>
Venus is the second closest planet to the sun. 
It was named after the Roman goddess of love and beauty. 
<br/><br/>
Venus is the third smallest planet in the solar system, larger only in size than the two smallest planets, Mercury and Mars. 
<br/><br/>
Venus is a terrestrial planet, so it is made up mostly of rock. 
Like Earth, it has a core, a molten mantle, and a crust. 
Its atmosphere is much denser than that of Earth though. 
<br/><br/>
Venus is sometimes called the 'sister planet' of Earth because it is the closest planet to Earth and they are very similar in size. 
<br/><br/>
@vio<u>More Facts About Venus</u>@nvio 
<br/><br/>
1. Like Mercury, Venus does not have a moon or natural satellite. 
<br/><br/>
2. After the moon, it is the brightest object in the night sky. 
<br/><br/>
3. A day in Venus is equivalent to 243 Earth days while its year is equivalent to 225 Earth days. 
Thus, its day is longer than its year. 
In fact, it is the longest day in the solar system. 
<br/><br/>
4. Venus' mass is 81.5% the mass of Earth. 
Earth's diameter exceeds that of Venus by only 638 kilometers. 
<br/><br/>
5. Unlike all the other planets, Venus rotates clockwise. 
This is known as 'retrograde rotation'. 
<br/><br/>
6. It has the densest atmosphere among the inner or terrestrial planets. 
Its atmosphere consists of more than 96% carbon dioxide. 
The atmospheric pressure at Venus' surface is 92 times that of Earth. 
<br/><br/>
7. Venus has a mean surface temperature of 735&deg;K (462&deg;C or 863&deg;F), making it the hottest planet in the Solar System. 
<br/><br/>
8.  Venus is covered by an opaque layer of highly reflective clouds of sulfuric acid. 
Venus is very hot because these thick yellow clouds trap the heat of the sun inside. 
<br/><br/>
9. Venus has several times as many volcanoes as Earth. 
It has 167 large volcanoes that are over 100 km across. 
<br/><br/>
10. Venus is also known as the 'morning star' or the 'evening star'. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img4'>
</td></tr></table>
<br/><br/>
@blue
Earth
@nblue
<br/> <br/>
Earth is the third closest planet to the sun. 
It is the fourth smallest planet in the solar system, being bigger than the three other terrestrial planets, Mercury, Venus, and Mars. 
<br/><br/>
@vio<u>More Facts About Earth</u>@nvio 
<br/><br/>
1. Unlike the other planets, Earth was not named after any classic deity. 
Earth's name came from  the Anglo-Saxon word 'erda', which means ground or soil. 
<br/><br/>
2. Earth was formed about 4.54 billion years ago. 
It is the only known planet to support life. 
<br/><br/>
3. Earth's diameter is 12,742 kilometers. 
Earth's mass is 5.97219e24 kilograms. 
<br/><br/>
4.  Earth was once believed to be the center of the universe. 
Nicolaus Copernicus was the first person to assert that Earth revolves around the sun, and not the other way around. 
<br/><br/>
5.  Earth is the densest planet in the solar system. 
It has a density of about 5.5 grams per cubic centimeter. 
<br/><br/>
6.  Earth has a magnetic field, which is also known as the geomagnetic field. 
It extends from Earth's interior to where it meets the solar wind, a stream of charged particles emitted by the sun. 
<br/><br/>
@vio<u>The Moon</u>@nvio 
<br/><br/>
Earth has only one natural satellite, the Moon. 
The Moon was formed about 4.6 billion years ago. 
The diameter of the Moon is 3475 kilometers, which is just 27% the diameter of Earth. 
<br/><br/>
The Moon's terrain is like a desert, consisting of plains, mountains, and valleys. 
Its surface has many craters, created by space debris that hit it from time to time. 
The Moon has no atmosphere, so there is no air to breathe on its surface. 
<br/><br/>
The same side of the Moon always faces Earth. 
This happens because it takes the same amount of time, 27.3 days, for the Moon to rotate on its axis and to revolve around Earth. 
<br/><br/>
The gravity on the Moon is weaker because the Moon has less mass than Earth. 
An object's weight on the Moon is only 1/6 its weight here on Earth. 
<br/><br/>
The sea experiences two high tides every day.
The first high tide happens when the sea is facing the Moon.
It is caused by the Moon's gravitational attraction pulling on the sea.
<br/><br/>
The second high tide happens when the sea is farthest from the Moon.
It is caused by the centrifugal force created by Earth's rotation, which pulls the sea in a direction away from the Moon.
<br/><br/>
Neil Armstrong was the first man to set foot on the Moon, which happened on July 20, 1969 during the Apollo 11 mission. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img5'>
</td></tr></table>
<br/><br/>
@blue
Mars
@nblue
<br/> <br/>
Mars is the fourth closest planet to the sun. 
It was named after the Roman god of war. 
<br/><br/>
It is the second smallest planet in the solar system, being larger only than the smallest planet, Mercury. 
Mars has many craters and volcanoes on its surface. 
<br/><br/>
Mars looks reddish orange when observed from afar, which is why it is sometimes called the 'Red Planet'. 
<br/><br/>
@vio<u>More Facts About Mars</u>@nvio
<br/><br/>
1. Mars has two natural satellites, Phobos and Deimos. 
Phobos is the inner and larger moon of Mars while Deimos is the outer and smaller moon. 
These two moons were discovered in August of 1877 by American astronomer Asaph Hall. 
<br/><br/>
2.  Mars rotates on its axis at almost the same rate as Earth. 
Its day is equivalent to 1 Earth day and 40 Earth minutes. 
<br/><br/>
3.  Mars takes about 687 days to complete one orbit around the sun. 
<br/><br/>
4. Mars is a terrestrial planet with a thin atmosphere composed primarily of carbon dioxide. 
<br/><br/>
5. Olympus Mons, the tallest mountain and the largest volcano in the solar system, is found on Mars. 
<br/><br/>
6.  Mars exhibits the largest dust storms in the solar system. 
<br/><br/>
7. The reddish appearance of Mars come from the large proportion of iron oxide on its surface. 
Iron oxide is what we commonly know as rust. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img6'>
</td></tr></table>
<br/><br/>
@blue
Jupiter
@nblue
<br/> <br/>
Jupiter is the fifth planet from the sun. 
It was named after the chief god of the Romans. 
<br/><br/>
Jupiter is the largest and most massive planet in the solar system. 
In fact, its mass is more than twice the total mass of all the other seven planets combined together. 
<br/><br/>
Jupiter has no solid surface because it is just made up of light gases that surround a core. 
This is why it is called a 'gas giant'. 
<br/><br/>
@vio<u>More Facts About Jupiter</u>@nvio 
<br/><br/>
1. Jupiter's has an interesting feature called the 'Great Red Spot'. 
It is actually just a giant storm that has been occurring for centuries there on Jupiter's surface. 
<br/><br/>
2. Jupiter's diameter is 139,822 kilometers, or about 11 times the diameter of Earth. 
Jupiter's mass is 1.898e27 kilograms, or almost 318 times Earth's mass. 
<br/><br/>
3.  Jupiter's day, or the length of time it needs to rotate completely on its axis, is equivalent to 9 Earth hours and 56 Earth minutes. 
<br/><br/>
4.  Jupiter takes about 11.86 Earth years to complete one orbit around the sun. 
<br/><br/>
5. Jupiter has more than 70 moons.
<br/><br/>
6.  Four of Jupiter's moons were discovered by Galileo Galilei in 1610. 
Now known as the Galilean moons, they are Ganymede, Io, Europa, and Callisto. 
<br/><br/>
7. Ganymede, Jupiter's biggest moon, is also the biggest moon in the solar system. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img7'>
</td></tr></table>
<br/><br/>
@blue
Saturn
@nblue
<br/> <br/>
Saturn is the sixth planet from the sun. 
It was named after the Roman god of agriculture. 
<br/><br/>
It is the second largest planet in the solar system. 
Only Jupiter is bigger than Saturn. 
Saturn is nine times larger than Earth. 
<br/><br/>
Like Jupiter, Saturn is also a 'gas giant', i.e., it doesn't have a solid surface because it is composed of gases on the outside. 
Saturn has a light yellow color with beautiful rings around it. 
<br/><br/>
@vio<u>More Facts About Saturn</u>@nvio 
<br/><br/>
1. Saturn's diameter is 116,464 kilometers, or about 9 times the diameter of Earth. 
Saturn's mass is 5.683e26 kilograms, or about 95 times Earth's mass. 
<br/><br/>
2.  Saturn's day, or the length of time it needs to rotate completely on its axis, is equivalent to 10 Earth hours and 39 Earth minutes. 
<br/><br/>
3.  Saturn takes more than 29 Earth years to complete one orbit around the sun. 
<br/><br/>
4. Saturn has 62 moons as of 2012. 
<br/><br/>
5. Titan, discovered by Christian Huygens in 1655, is Saturn's largest moon. 
It is also the second largest moon in the solar system. 
Titan is the only moon in the solar system with an atmosphere. 
<br/><br/>
6. The rings of Saturn are the most extensive planetary ring system of any planet in the solar system. 
They consist of countless small particles that orbit about Saturn. 
These particles are made almost entirely of ice, with traces of rocky material. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img8'>
</td></tr></table>
<br/><br/>
@blue
Uranus
@nblue
<br/> <br/>
Uranus is the seventh planet from the sun. 
Discovered in 1781, it was named after the Greek god of the sky. 
<br/><br/>
Uranus is the third largest planet in the solar system. 
It is larger but lighter than Neptune. 
<br/><br/>
Like Jupiter and Saturn, Uranus is a 'gas giant', i.e., it doesn't have a solid surface because it is made up of gases on the outside. 
<br/><br/>
Uranus also has rings around it like Saturn, but these rings are not so easy to see. 
<br/><br/>
@vio<u>More Facts About Uranus</u>@nvio 
<br/><br/>
1. Uranus' diameter is 50,724 kilometers, or about 4 times the diameter of Earth. 
Uranus' mass is 8.681e25 kilograms, or about 14.5 times Earth's mass. 
<br/><br/>
2.  Uranus' day, or the length of time it needs to rotate completely on its axis, is equivalent to 17 Earth hours and 14 Earth minutes. 
<br/><br/>
3.  Uranus takes 84 Earth years to complete one orbit around the sun. 
<br/><br/>
4. Uranus has an axial tilt of 97.77 degrees, so its axis of rotation is approximately parallel to the plane of the Solar System. 
<br/><br/>
5. Uranus is pale blue in color because of the methane in its atmosphere, which filters out red light. 
<br/><br/>
6. Uranus has 27 known moons. Its five largest moons are known as its major moons. 
<br/><br/>
7. Titania is the largest moon of Uranus and the eighth largest moon in the solar system. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img9'>
</td></tr></table>
<br/><br/>
@blue
Neptune
@nblue
<br/> <br/>
Neptune is the eighth planet from the sun. 
It was named after the Roman god of the sea. 
<br/><br/>
Neptune is the smallest outer planet but it is still the fourth largest planet in the solar system. 
<br/><br/>
Neptune is denser than Uranus, which is why it is heavier than Uranus even if it's smaller than the latter. 
Like the other outer planets, Neptune is a 'gas giant' with a solid core. 
<br/><br/>
Neptune has a ring system that has five primary rings. 
<br/><br/>
@vio<u>More Facts About Neptune</u>@nvio 
<br/><br/>
1. Neptune's diameter is 49,244 kilometers, or about 3.9 times the diameter of Earth. 
Neptune's mass is 1.024e26 kilograms, or more than 17 times Earth's mass. 
<br/><br/>
2.  Neptune's day, or the length of time it needs to rotate completely on its axis, is equivalent to 16 Earth hours and 6 Earth minutes. 
<br/><br/>
3.  Neptune takes 165 Earth years to complete one orbit around the sun. 
<br/><br/>
4. The strongest winds in the solar system have been recorded on Neptune. 
<br/><br/>
5. Neptune has 14 moons. 
<br/><br/>
6. Neptune's largest moon is Triton, which is also the seventh largest moon in the solar system. 
Triton orbits Neptune in a direction opposite to the planet's rotation. 
It is the only large moon in the solar system that does this. 
<br/><br/>
7. The methane in Neptune's upper atmosphere gives Neptune its blue color.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img10'>
</td></tr></table>
<br/><br/>
@blue
Nonplanets
@nblue
<br/> <br/>
Nonplanets refer to objects that are large enough for self-gravity to make them round, but do not meet the definition of the International Astronomical Union (IAU) for a planet. 
<br/><br/>
According to the IAU's definition, a planet must meet the following three criteria.
<br/><br/>
1. It must orbit the Sun.
<br/><br/>
2. It must be spherical in shape due to its own gravity.
<br/><br/>
3. It must have cleared its orbit of other debris.
<br/><br/>
Pluto, although meeting the first two criteria, failed to meet the third criterion. Its orbit is influenced by other objects in the Kuiper Belt, a region beyond Neptune that contains numerous small icy bodies. 
This is why the IAU reclassified Pluto, which used to be considered a planet, as a \"dwarf planet\" rather than a full-fledged planet.
<br/><br/>
Since then, other objects in our solar system, such as Eris, Haumea, Makemake, and Ceres, have also been classified as dwarf planets. These objects are similar to Pluto in terms of their size, shape, and orbital characteristics.
<br/><br/>
This could include other celestial bodies such as moons, asteroids, comets, or even exoplanets outside of our solar system.


"
?>
