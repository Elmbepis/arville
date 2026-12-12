<?php

$grd=$grd;
$title="Plane and<br/>Spherical Mirrors";
$img1="images/mirrors1.jpg";
$img2="images/mirrors2.jpg";
$img3="images/mirrors3.jpg";
$img4="images/mirrors4.jpg";
$vio=$font."<font color='#800080'>";
$orange=$font."<font color='#fe4f02'>";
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

A mirror is any surface that is smooth enough to reflect light incident upon it, thereby producing an image. 
<br/><br/>
The mirrors that we are most familiar with are flat, and are therefore called plane mirrors. 
These mirrors are made by putting a thin layer of silver nitrate or aluminium behind a flat piece of glass.
<br/><br/>
Some mirrors are not flat, having a reflective surface that follows the curve of a sphere.
These are called spherical mirrors, and may either be convex or concave.
<br/><br/>
Whenever we place an object in front of a mirror, we see its image in the mirror. 
This image is formed when the light rays coming from the object are reflected by the mirror.
<br/><br/><br/>
@blue
Real and Virtual Images
@nblue
<br/>
An image formed by a mirror's reflection of light may either be real or virtual. 
<br/><br/>
@vio<u>Real Images</u>@nvio
<br/><br/>
The image produced by a mirror is said to be real if it is formed by light rays reflected from the object in such a way that they intersect at the image itself, and consequently become inverted, or turned upside down. 
<br/><br/>
A real image is basically the collection of focus points actually made by rays that are converging, and its location is in their plane of convergence. 
<br/><br/>
Examples of real images include images produced by a projector on a cinema screen, images produced on a detector in the rear of a camera, and images produced on an eyeball retina.
<br/><br/>
Real images can only be produced by concave mirrors and converging lenses, and only if the object is placed further away from the mirror or lens than the focal point. 
<br/><br/>
Note in the ray diagram shown below that the object is placed closer to the focal point than the mirror, and that the real image occurs inverted in front of the mirror where the reflected rays converge.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/>
Below is a summary of properties of a real image:
<br/><br/>
1. formed by the actual intersection of light rays after encountering the mirror
<br/><br/>
2. formed in front of the mirror
<br/><br/>
3. can be projected on a screen
<br/><br/>
4. always inverted
<br/><br/>
@vio<u>Virtual Images</u>@nvio
<br/><br/>
The image produced by a mirror is said to be virtual if the reflected light rays do not actually reach the image. 
Instead they can only be 'traced back' to a point behind the lens or mirror.
<br/><br/>
A virtual image is basically the collection of focus points made by extensions of diverging light rays from the object. 
The apparent location of the image is found by extending the reflected rays until they intersect. 
<br/><br/>
Note in the ray diagram shown below that the virtual image occurs upright behind the mirror where the extensions of the reflected rays intersect.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
Below is a summary of properties of a virtual image:
<br/><br/>
1. no light actually reaches the apparent location of the image
<br/><br/>
2. formed at the back of the mirror
<br/><br/>
3. can not be projected on a screen
<br/><br/>
4. always upright
<br/><br/><br/>
@blue
Plane Mirrors
@nblue
<br/>
In flat or plane mirrors, the image formed is virtual. It is the same distance behind the mirror as the object is in front of the mirror. 
The image is also the same size as the object. These images are also parity inverted, which means they have a left-right inversion.
<br/><br/><br/>
@blue
Concave Mirrors
@nblue
<br/>
A concave mirror is a spherical mirror whose reflective surface curves inward in the direction of incident rays.
<br/><br/>
The image formed by a concave mirror depends on where the object is placed relative to the mirror.
The table below summarizes all possibilities of image formation by a concave mirror.
<br/><br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 Concave Mirror Image<br/>Formation Possibilities </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 #</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Object Placement</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Position</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Size</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Type</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 1</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at infinity</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at focus F</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 point-sized</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 2</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 beyond the center of cur- vature C</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between F and C</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 diminished</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 3</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at the center of curvature C</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at C</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 the same</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 4</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between C and F</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 beyond C</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 enlarged</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 5</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at focus F</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at infinity</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 highly enlarged</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 6</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between P and F	</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 behind the mirror</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 enlarged</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 virtual and erect</td> 
</tr>
</table>
<br/><br/>
The ray diagrams below illustrate the concave mirror image formation possibilities enumerated in the table above.
The numbers used to identify the possibilities in the table correspond to those used in the ray diagrams.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
Here's a summary of the properties of concave mirrors:
<br/><br/>
1. converges light to a focal point
<br/><br/>
2. produces a real image
<br/><br/>
3. produces an inverted image
<br/><br/>
4. produces an image that's in front of the mirror
<br/><br/>
@vio<u>Applications of Concave Mirrors</u>@nvio
<br/><br/>
Since concave mirrors converge light, they are often used in applications wherein light needs to be focused or concentrated upon a small area.
Below are some common applications of concave mirrors.
<br/><br/>
1. in torches, vehicle headlights, flashlights, and searchlights
<br/><br/>
2. in shaving mirrors to see the fine details of the face
<br/><br/>
3. in dental mirrors to see the fine details of the patient's teeth
<br/><br/>
4. in solar furnaces to concentrate sunlight
<br/><br/><br/>
@blue
Convex Mirrors
@nblue
<br/>
A convex mirror is a spherical mirror whose reflective surface bulges outward to the incident rays.
<br/><br/>
In convex mirrors, the focal point and the object are on opposite sides of the mirror. 
For this reason, the focal length is assigned a negative number.
<br/><br/>
The image formed by a convex mirror depends on where the object is placed relative to the mirror.
The table below summarizes all possibilities of image formation by a convex mirror.
<br/><br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 Convex Mirror Image<br/>Formation Possibilities </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 #</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Object Placement</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Position</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Size</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 Image Type</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 1</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at infinity</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at focus F behind the mirror</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 highly diminished</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 virtual and erect</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 2</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between infinity and the pole P</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between P and F behind the mirror </td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 diminished</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 virtual and erect</td> 
</tr>
</table>
<br/><br/>
The ray diagrams below illustrate the concave mirror image formation possibilities enumerated in the table above.
The numbers used to identify the possibilities in the table correspond to those used in the ray diagrams.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img4'>
</td></tr></table>
<br/><br/>
Here's a summary of the properties of convex mirrors:
<br/><br/>
1. diverges light rays
<br/><br/>
2. produces a virtual image
<br/><br/>
3. produces an upright image
<br/><br/>
4. produces an image that's behind mirror
<br/><br/>
@vio<u>Applications of Convex Mirrors</u>@nvio
<br/><br/>
Since concave mirrors diverge light, they are often used in applications that let people see a larger area.
Below are some common applications of concave mirrors.
<br/><br/>
1. in rear-view mirrors of vehicles
<br/><br/>
2. in side-view mirrors of vehicles
<br/><br/>
3. in hallways to let people see around a corner
<br/><br/>
4. in ATM's to let people see who's behind them
"
;
?>




















