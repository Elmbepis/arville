<?php
$grd=$grd;
$title="The Component<br/>Form of a Vector";
$img1="images/vector-comp1.jpg";
$img2="images/vector-comp2.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000BB'>";
$red=$font."<font color='#BB0000'>";
$black=$font."<font color='#000000'>";

$article="

The component form of a vector is a way to represent a vector in terms of its components along the coordinate axes. 
<br/><br/><br/>
@blue
Definition and<br/>Representation
@nblue
<br/><br/>
The component form of a vector breaks down the vector into its components along the coordinate axes of a chosen reference frame. 
In a two-dimensional Cartesian coordinate system, the axes are typically labeled x and y. For three dimensions, the axes are labeled x, y, and z. Each component represents the projection of the vector onto the corresponding axis.
<br/><br/>
The component form of a vector is usually represented using angle brackets or parentheses, with the components listed in a specific order. 
For example, in two dimensions, a vector V can be represented as $vio V = &lt;Vx, Vy&gt;$black, where Vx is the x-component and Vy is the y-component. In three dimensions, the vector V would be represented as$vio V = &lt;Vx, Vy, Vz&gt;$black.
<br/><br/><br/>
@blue
Magnitude and<br/>Direction of a Vector
@nblue
<br/><br/>
In the last lesson, we learned that vectors are used to represent quantities that have both magnitude and direction. Let us now look at the concepts of mafnitude and direction more closely.
<br/><br/>$vio<u> 
Vector Magnitude
</u>$black<br/><br/>
The magnitude of a vector represents its size or length and is always a non-negative value. It describes the scalar quantity associated with the vector. 
In mathematical notation, the magnitude of a vector V is denoted as |V|. 
<br/><br/>
The magnitude is calculated using various formulas, depending on the type of vector and the coordinate system being used.
<br/><br/>
For a two-dimensional vector V = &lt;Vx, Vy&gt;, the magnitude is calculated using the Pythagorean theorem: 
<br/><br/>
$vio |V| = sqrt(Vx<sup>2</sup> + Vy<sup>2</sup>).$black
<br/><br/>
This formula represents the length of the vector as the square root of the sum of the squares of its components.
<br/><br/>$vio<u> 
Vector Direction
</u>$black<br/><br/>
The direction of a vector represents its orientation in space. It is often described using angles relative to a reference axis, which is typically the x-axis. 
The direction provides information about where the vector is pointing or heading.
<br/><br/>
In two dimensions, the direction of a vector can be specified using the angle it makes with the positive x-axis. This angle is usually measured counterclockwise from the positive x-axis and is denoted as &theta;. 
The arctan function can be used to calculate the angle based on the vector's components: 
<br/><br/>
$vio &theta; = arctan(Vy/Vx)$black.
<br/><br/>
These angles can be calculated using trigonometric functions based on the vector's components.
<br/><br/><br/>
@blue
Calculating<br/>the Components
@nblue
<br/><br/>
We can use the concept of vector resolution to determine the components of a vector, which is based on trigonometry. 
For a vector V with a magnitude (V) and an angle &theta; relative to a reference axis (usually the x-axis), the x-component (Vx) can be found using 
<br/><br/>$vio
Vx = Vcos(&theta;), 
<br/><br/>$black
and the y-component (Vy) can be found using 
<br/><br/>$vio
Vy = Vsin(&theta;). 
<br/><br/>$black
By calculating the components, we can represent the vector in terms of its influence along each axis. This representation simplifies vector operations and allows for easier mathematical manipulation.
<br/><br/>
$red<b>Example # 1</b>$black
<br/><br/>
Consider the vector V with a magnitude of 5 units and an angle of 30 degrees with respect to the positive x-axis. 
The component form of this vector in two dimensions would be:<br/>V = <5cos(30), 5sin(30)> or<br/>$vio V = <4.33, 2.5>.$black
<br/><br/>
Below is a graphical representation of this vector and its components:
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
$red<b>Example # 2</b>$black
<br/><br/>
Consider the vector V with a magnitude of 6 units and an angle of -45 degrees with respect to the positive x-axis. 
The component form of this vector in two dimensions would be:<br/>V = <6cos(-45), 6sin(-45)> or<br/>$vio V = <4.24, -4.24>.$black
<br/><br/>
Below is a graphical representation of this vector and its components:
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>

"
?>
