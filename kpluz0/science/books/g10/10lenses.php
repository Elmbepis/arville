<?php

$grd=$grd;
$title="Plane and<br/>Spherical Lenses";
$img1="images/lenses1.jpg";
$img2="images/lenses2.jpg";
$img3="images/lenses3.jpg";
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

A lens is a transparent curved piece of glass or plastic which focuses or disperses a light beam by means of refraction. 
They can therefore form differently sized images of objects placed in front of them, allowing a better view of the objects.
<br/><br/>
Lenses are found in a huge array of optical instruments, including magnifying glasses, microscopes, telescopes, and cameras.
<br/><br/>
In this lesson, we will focus on spherical lenses, or lenses that consist of a piece of clear material that has at least one spherical surface.
There are two types of spherical lenses: concave and convex lenses.
<br/><br/>
$vio<u>Definition of Terms</u>$black
<br/><br/>
The principal focus of a spherical lens is the point at which parallel rays of light converge to or diverge from after refraction.
<br/><br/>
The optical center of a spherical lens is the point through which light rays that pass are not bent or refracted.
It is commonly denoted as $vio <i>P</i> $black.
<br/><br/>
The line joining the optical center and principal focus of a spherical lens is called the principal axis.
<br/><br/>
The focal length $vio <i>f</i> $black is the distance between the optical center and principal focus of the lens.
<br/><br/>
The centers of curvature $vio C<sub>1</sub> $black and $vio C<sub>2</sub> $black are the centers of the arcs formed by the sides of the lens.
Their distances from the sides of the lens are called the radii of curvature  $vio R<sub>1</sub> $black and $vio R<sub>2</sub>$black.
<br/><br/><br/>
@blue
Concave Lenses
@nblue
<br/>
A concave lens is a spherical lens that is thicker at the edges than at the middle.
Concave lenses are diverging, which means that they cause parallel light rays to spread out after refraction.
Concave lenses are used to correct nearsightedness.
<br/><br/>
When a beam of light hits a concave lens, the rays are refracted in such a way that they diverge away from each other.
However, when extended, the refracted rays will appear to come from a point of focus in front of the lens called the principal focus F<sub>1</sub>.
<br/><br/>
The image formed by a concave lens does not depend on the position of the object relative to it.
For any object, regardless of its position, the image formed by a concave lens is virtual, upright, and smaller than the object.
It is also always located on the same side of the lens as the object. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
$vio<u>Applications of Concave Lenses</u>$black
<br/><br/>
As mentioned earlier, concave lenses are used to correct nearsightedness or myopia.
The eyeball of a myopic person is too long, such that the images of faraway objects are not able to reach the retina. 
Concave lenses correct this problem by dispersing the light rays before they reach the eyeball, bringing the rays into focus at the retina.
<br/><br/>
Lasers are sometimes too focused or too thin for a certain purpose.
Concave lenses are used to disperse laser rays in equipment such as scanners and CD and DVD players, just to the point that the laser beam is wide enough make the equipment work. 
<br/><br/>
Concave lenses are also used to improve the quality of photographs. 
When only a convex lens is used as the primary lens of a camera, it causes distortions (called chromatic aberrations) in the photos. 
Combining a concave lens with the convex lens corrects this problem.
<br/><br/>
Concave lenses are also used in flashlights to make the light beam produced by the source wider. 
<br/><br/>
Peepholes or door viewers are security devices that give a panoramic view of objects outside the door. 
Concave lenses are used to for this purpose.
<br/><br/><br/>
@blue
Convex Lenses
@nblue
<br/>
A convex lens is a spherical lens that is thicker at the middle than at the edges.
Convex lenses are converging, which means that they cause parallel light rays to meet at a point of focus after refraction.
Convex lenses are used to correct farsightedness.
<br/><br/>
When a beam of light hits a convex lens, they are refracted in such a way that they converge at a point called the principal focus F<sub>2</sub>.
<br/><br/>
Unlike a concave lens, the image formed by a convex lens depends on where the object is placed relative to the mirror.
The table below summarizes all possibilities of image formation by a convex lens.
<br/><br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 Convex Lens Image<br/>Formation Possibilities </b></td></tr><tr><td>&nbsp;</td></tr></table>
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
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at F<sub>2</sub></td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 point-sized</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 2</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 beyond 2F<sub>1</sub></td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between F<sub>1</sub> and F<sub>2</sub></td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 diminished</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 3</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at 2F<sub>1</sub></td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 at 2F<sub>2</sub></td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 the same</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont3 4</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 between F<sub>1</sub> and F<sub>2</sub></td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 beyond 2F<sub>2</sub></td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 enlarged</td> 
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 real and inverted</td> 
</tr>
</table>
<br/><br/>
The ray diagrams below illustrate the convex lens image formation possibilities enumerated in the table above.
The numbers used to identify the possibilities in the table correspond to those used in the ray diagrams.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
$vio<u>Applications of Convex Lenses</u>$black
<br/><br/>
As mentioned earlier, convex lenses are used to correct farsightedness or hyperopia.
The eyeball of a farsighted person is too short, causing images to form behind, instead of on, the retina. 
Convex lenses correct this problem by making the light rays converge on the retina itself.
<br/><br/>
One of the most direct and simplest uses of a convex lens is in a magnifying glass. 
Light rays from the object enter the magnifying glass in parallel but are refracted by the lens in a way that the image formed on the retina subtends a larger angle, and therefore occupies a larger area, of the retina.
This 'tricks' the eye into seeing a bigger object.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
Convex lenses are used widely in cameras, not only to focus on an image but also to magnify it. 
Almost all lenses of cameras consist of a convex lens followed by a concave lens, followed by a second convex lens. 
<br/><br/>
Microscopes use convex lenses to generate extremely magnified images of very small objects. 
Most simple microscopes consist of at least three lenses. 
The lens at the end of the simple microscope produces an inverted and magnified image.
"
;
?>




















