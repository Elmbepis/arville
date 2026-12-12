<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Solving Single-Variable Linear Equations - MathPluz.com</title>
<script language="JavaScript">
<!--
function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
}

function FP_getObjectByID(id,o) {//v1.0
 var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id);
 else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el;
 if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c)
 for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; }
 f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements;
 for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } }
 return null;
}
// -->
</script>
</head>

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/math-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900"cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table32">
					<tr>
						<td>
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table51">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
								<p align="center" style="margin-top: 40px; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Solving Single-Variable</font></span></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Linear Equations</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											linear equation</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is an equation that has the basic 
											form </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											ax + b = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or its equivalent, where a and b are 
											real numbers and a is not equal to 
											zero.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Many practical problems in algebra 
											involve linear equations, so it is 
											important to know how to solve 
											linear equations. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In an algebraic problem, the 
											relationships between the known and 
											unknown values, or constants and 
											variables, are given. Equations are 
											then written based on these given 
											parameters.&nbsp; These equations 
											are solved to unravel their roots, 
											so that the values of the unknown 
											variables will be determined.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This tutorial discusses the process 
											of solving linear equations with 
											just a single variable.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To determine the root of a 
											single-variable linear equation, the 
											goal is to bring the variable to the 
											left side of the equation and to 
											bring all the constants to the right 
											side.&nbsp; The algebraic expression 
											consisting only of constants on the 
											right side is then simplified to 
											determine the root of the equation.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let apply this process to the basic 
											form </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ax + b = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 1:</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											Add -b to both sides to get this new 
											form: </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ax = -b</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 2: </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;Divide 
											both sides by a to get this new 
											form: </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x = -b/a</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The statement x = -b/a is saying 
											that the value of x (or the root of 
											the equation) is -b/a.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As one can see from the example 
											above, solving an equation is 
											nothing more than a series of 
											performing identical mathematical 
											operations on both sides of the 
											equation and/or simplifying 
											algebraic expressions on either 
											side.&nbsp; The final form of the 
											equation must equate the variable to 
											its root.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's look at another example by 
											solving the roots of:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3(4y+9) = 2(5-3y) + 8y - 3</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 1.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Simplify both sides:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12y + 27 = 10 - 6y + 8y -3</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 2.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Simplify further:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12y + 27 = 7 + 2y</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 3.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Add -27 to both sides:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12y = -20 + 2y </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 4.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Add -2y to both sides:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											10y = -20</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 5.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Divide both sides by 10:&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											y=-2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the root of the equation above 
											is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-2</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To check if the root we got is 
											correct, we simply substitute it 
											into the variable 'y' in the 
											original equation, like this: </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3(4(-2)+9) = 2(5-3(-2)) + 8(-2) -3,
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											or 3(1) = 2(11) -16 -3, or 3 = 22 - 
											19, or 3 = 3.&nbsp; Since we ended 
											up with a true statement, i.e., 3=3, 
											we indeed got the correct root.&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that you can just directly 
											transfer a term to the other side of 
											the equation to speed up your 
											problem-solving, but you MUST change 
											its sign when you do so.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, the variables and 
											constants in the equation </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5x - 4 = -7x + 8</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											can be separated easily by just 
											transferring</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											-4</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to the right side and</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											-7x</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to the left side, and then changing 
											their respective signs, or:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5x + 7x = 8 + 4</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See how the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'-4'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											became </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'+4'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'-7x' </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											became </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'+7x' </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											when they were transferred to the 
											opposite sides?</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Simplifying it further, we get:&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12 x = 12</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x = 1</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The root of the equation </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5x - 4 = -7x + 8 </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is therefore </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											1</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Check if it's correct by 
											substituting '1' into the variable x 
											in the original equation. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are more examples of solving 
											single-variable linear equations:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Example # 1:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											14x -9 + 6x + 3 = 18 - 3x + 12 + 5x
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Transfer all the variables to the 
											left side and all the constants to 
											the right side, changing the sign of 
											each transferred term:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											14x + 6x + 3x - 5x = 18 + 12 + 9 - 3</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											18x =&nbsp; 36</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x=2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Example # 2:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3(5x + 2) = 5(6 - 4x) - 4 </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											15x + 6 = 30 - 20x - 4</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Transfer all the variables to the 
											left side and all the constants to 
											the right side, changing the sign of 
											each transferred term:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											15x + 20x =&nbsp; 30 - 4 - 6</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											35x = 20</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x = 20/35 = 4/7</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-algebra.php">Back to 
											Algebra Tutorials</a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></font></p></font></p></a></font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900"></td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td bgcolor="#0086CE">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#FFFFFF">
            Copyright&nbsp; 2010
        </font><b><font face="Arial" color="#365669">
        	<a href="../modules/math-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>