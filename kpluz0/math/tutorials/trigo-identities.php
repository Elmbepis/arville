<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Fundamental Trigonometric Identities</title>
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
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:20px" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Fundamental Trigonometric Identities</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In this tutorial, we will learn 
											about the most basic identities in 
											trigonometry.&nbsp;&nbsp; Most of 
											these identities have already been 
											discussed in these earlier 
											tutorials:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="trigo-functions.php">
											Trigonometric Functions</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="trigo-circular-functions.php">
											The Unit Circle and Circular 
											Functions</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We can group these fundamental 
											trigonometric identities into:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Reciprocal Identities</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which involve trigonometric 
											functions that are reciprocals of 
											each other</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" align="center">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p style="margin-left: 35px; margin-right: 35px; margin-top:0; margin-bottom:8px" align="center">
											<font face="Arial" style="font-size: 15pt; font-weight:700" color="#800080">
													Reciprocal Identities</font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											&nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											csc &#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; 
											=&nbsp; 1 /
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											sin &#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">
											<br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											sec &#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; 
											=&nbsp; 1 /
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											cos &#952;
											</font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											<br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											cot &#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; 
											=&nbsp; 1 /
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											tan &#952;</font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											
											</p>
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Quotient Identities</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which pertain to trigonometric 
											functions that are quotients of 
											other trigonometric functions;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt">
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" align="center">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p style="margin-left: 35px; margin-right: 35px; margin-top:0; margin-bottom:8px" align="center">
											<font face="Arial" style="font-size: 15pt; font-weight:700" color="#800080">
													Quotient Identities</font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											&nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											tan &#952;&nbsp;
											</font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; 
											sin &#952;
											</font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											/</font><font face="Arial" style="font-size: 15pt" color="#990000"> 
											cos &#952;<br>
											cot &#952;&nbsp;
											</font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; 
											cos &#952;
											</font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											/</font><font face="Arial" style="font-size: 15pt" color="#990000"> 
											sin
											</font><font color="#990000">
											<span style="font-size: 15pt">&#952;</span></font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;
											
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3)&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Pythagorean Identities</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which involve squares of 
											trigonometric functions that follow 
											the Pythagorean Theorem; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt">
											
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" align="center">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p style="margin-left: 35px; margin-right: 35px; margin-top:0; margin-bottom:8px" align="center">
											<font color="#800080">
											<span style="font-weight: 700; font-size: 15pt">
											Pythagorean Identitie</span></font><font face="Arial" style="font-size: 15pt; font-weight:700" color="#800080">s</font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											&nbsp;<br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											sin<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; +&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											cos<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; =&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											1</font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											tan<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; +&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											1</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; =&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											sec<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											1</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; +&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											cot<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 15pt" color="#333333">&nbsp; =&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											csc<sup>2</sup></font><font color="#990000"><span style="font-size: 15pt">&#952;</span></font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;
											
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Negative Angle Identities</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which relate the trigonometric 
											functions of a positive angle with 
											the same functions of its negative.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt">
											
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" align="center">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p style="margin-left: 35px; margin-right: 35px; margin-top:0; margin-bottom:8px" align="center">
											<font face="Arial" style="font-size: 15pt" color="#800080"> 
											<span style="font-weight: 700">
											Negative Angle Identities</span></font><font face="Arial" style="font-size: 15pt" color="#333333"><br>
											&nbsp;<br>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											sin (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; 
											-sin &#952;<br>
											cos (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; cos &#952;<br>
											tan (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; -tan &#952;<br>
											csc (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; 
											-csc &#952;<br>
											sec (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; sec &#952;<br>
											cot (-&#952;)&nbsp; </font>
											<font face="Arial" style="font-size: 15pt" color="#333333"> 
											=</font><font face="Arial" style="font-size: 15pt" color="#990000">&nbsp; -cot &#952;</font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-trigo.php">Back to 
											Trigonometry Tutorials</a></font></p>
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
											</font></font></a></font></font>
											</font></font></font></font></font></p></a></font></p>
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