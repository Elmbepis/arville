<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Subtracting Fractions - MathPluz.com</title>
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
								<td height="149" valign="bottom">
								<div align="center">
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table88">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Subtracting FRACTIONS</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Subtracting a fraction from another 
										fraction follows the same rules as 
										adding two fractions together.&nbsp; The 
										important thing to remember about 
										subtracting fractions is this:&nbsp; 
										both fractions must have </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										the same denominator </font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										before they can be subtracted.&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Let's take a look at the different cases 
										we will encounter in the subtraction of 
										fractions.&nbsp; The easiest case is 
										when both fractions already have the 
										same denominator. This is Case 1.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="left">
										<font face="Arial" style="font-size: 15pt" color="#CC0000">
										<b>Case 1.</b>&nbsp; The denominators of 
										both fractions are equal.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										If the denominators of the two fractions 
										are the same, just get the difference 
										between the two numerators to get the 
										numerator of the answer.&nbsp; The 
										denominator remains the same.&nbsp; 
										Example # 1 shows this.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt" color="#800080">
										Example # 1:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<img border="0" src="images/frac-subt-1.jpg" width="272" height="90"></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										That was easy, right? But what if the 
										denominators are not the same?&nbsp; 
										Well, unfortunately, you need to make 
										the denominators of the fractions the 
										same before you can subtract them.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The first thing to check is if you can 
										reduce one or both fractions in </font>
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										<?php $tutorials = "../tutorials/elem-tutor-frac-lowest.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										lower terms</font></a> </font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										to make both denominators equal.&nbsp; 
										For example, if one fraction is 6/9 and 
										the other fraction is 1/3, you can 
										reduce 6/9 to 2/3 so both of them will 
										have the same denominator, 3.&nbsp; You 
										can then proceed with the subtraction. </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										As another example, if one fraction is 
										15/6 and the other fraction is 12/8, you 
										can reduce 15/6 to 5/2 and 12/8 to 3/2. 
										This will make their denominators equal 
										so you can subtract them.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										If reducing one or both fractions in 
										lower terms will not make the 
										denominators equal, you need to
										<font color="#CC0000">'</font></font><font face="Arial" style="font-size: 13pt" color="#CC0000">find 
										the least common denominator'</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE"> 
										</font>
										<font face="Arial" style="font-size: 13pt" color="#333333"> 
										for both fractions.&nbsp; The least 
										common denominator is the</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE"> 
										<?php $tutorials = "../tutorials/elem-tutor-lcm.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										<font color="#CCFFFF">least common 
										multiple (LCM)</font></a> </font>
										<font face="Arial" style="font-size: 13pt" color="#333333"> 
										of the denominators.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="left">
										<font face="Arial" style="font-size: 15pt" color="#CC0000">
										<b>Case 2.</b>&nbsp; One denominator is 
										a multiple of the other denominator.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Finding the least common denominator is 
										easy if the larger denominator is a 
										multiple of the other denominator.&nbsp;&nbsp; 
										Just multiply the smaller denominator by 
										another number to make it equal to the 
										larger denominator.&nbsp;&nbsp; For 
										example, if one denominator is 8 and the 
										other is 2, you can multiply the 
										denominator '2' by 4 to make it 8.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now here's a very important rule:&nbsp; 
										whenever you multiply the denominator by 
										a number, you</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										</font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										MUST ALSO</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										</font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										multiply the numerator by the same 
										number so that the value of the fraction 
										will not change. Thus, if you multiply 
										the denominator by 4, you also need to 
										multiply the numerator by 4, as shown in 
										example # 2.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#800080">
										Example # 2:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<img border="0" src="images/frac-subt-2.jpg" width="484" height="91"></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In the example above, the denominator 
										'2' of 3/2 was multiplied by 4 to make 
										it 8.&nbsp; The numerator '3' was also 
										multiplied by 4, so the new fraction is 
										12/8 (shown in purple), which is still 
										equal to 3/2.&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now that both denominators are '8', 
										subtraction was easily done by getting 
										the difference between the numerators 
										(12 - 7 = 5) and using the same 
										denominator of 8.&nbsp; The answer is 
										therefore 5/8.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="left">
										<font face="Arial" style="font-size: 15pt" color="#CC0000">
										<b>Case 3.</b>&nbsp; The denominators 
										are not multiples of each other.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now, for our third case - what if none 
										of the denominators is a multiple of the 
										other?&nbsp; Well, you can do what is 
										known as</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										</font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										'cross multiplication</font><font face="Arial" style="font-size: 13pt" color="#333333"><font color="#CC0000">'</font>. 
										How?&nbsp; Just follow these steps:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										1) multiply both denominators to get the 
										new denominator of both fractions,</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										2) multiply the numerator of the first 
										fraction by the old denominator of the 
										second fraction to get the new numerator 
										of the first fraction,</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										3) multiply the numerator of the second 
										fraction by the old denominator of the 
										first fraction to get the new numerator 
										of the second fraction.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										You can then subtract the second 
										fraction from the first one after doing 
										these steps.&nbsp; Example # 3 
										illustrates this.&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt" color="#800080">
										Example # 3:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<img border="0" src="images/frac-subt-3.jpg" width="504" height="94"></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In example # 3 above, the new 
										denominator is 35, which is simply the 
										product of the old denominators, 5 and 
										7.&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The new numerator of 4/5 is 28, which is 
										the product of its old numerator (4) and 
										the old denominator of the second 
										fraction (7).&nbsp; Thus, the first 
										fraction, 4/5, has become 28/35.&nbsp; 
										Note that both the old numerator and old 
										denominator were actually just 
										multiplied by the same number, 7.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The new numerator of 3/7 is 15, which is 
										the product of its old numerator (3) and 
										the old denominator of the second 
										fraction (5).&nbsp; Thus, the second 
										fraction, 3/7, has become 15/35.&nbsp; 
										Again, note that both the old numerator 
										and old denominator were just actually 
										multiplied by the same number, 5.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Finally, subtract 15/35 from 28/35 to 
										get 13/35.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;</font></p></font></p>
								</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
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