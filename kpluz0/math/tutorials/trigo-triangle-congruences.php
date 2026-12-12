<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Triangle Congruences</title>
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
											<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Triangle Congruences</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two triangles are congruent, then 
											all their corresponding sides and 
											all their corresponding angles are 
											also congruent. Thus, triangles ABC 
											and DEF below are congruent if and 
											only if:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											All their corresponding angles are 
											congruent:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">D&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">E</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">F</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and all their corresponding sides 
											are congruent:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											a
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											d</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											b
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											e</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											c
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											f</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-cong-1.jpg"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											You don't need to confirm that all 
											the corresponding parts of two 
											triangles are congruent to say that 
											both triangles are congruent.&nbsp; 
											You can use the rules on triangle 
											congruences to confirm the 
											congruence between them with minimum 
											information about their 
											corresponding parts.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Two triangles are congruent if they 
											satisfy any of these: </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) SSS congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) SAS congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) AAS or SAA congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) ASA congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											SSS Triangle Congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Two triangles are congruent if all 
											their three sides are congruent.&nbsp; 
											Thus, in the example above, you can 
											say that both 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC and 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">DEF are congruent if 
											you can confirm that: </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											d </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											e </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											f</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											SAS Triangle Congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Two triangles are congruent if two 
											of 
											their corresponding sides and their 
											included angle are congruent.&nbsp; 
											Thus, in the example above, you can 
											say that both 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC and 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">DEF are congruent if 
											you can confirm any one of these:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											d</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											e </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">2.</font> <font color="#990000">b</font></font><font face="Arial" style="font-size: 13pt" color="#990000">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											e</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											f </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">A
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">D</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">3.</font> </font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											d</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											c
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											f </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">B
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">E</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											AAS or SAA Triangle Congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Two triangles are congruent if two 
											of 
											their corresponding angles and a 
											non-included side are congruent.&nbsp; 
											Thus, in the example above, you can 
											say that both 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC and 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">DEF are congruent if 
											you can confirm any one of these:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#990000">a</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											d</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											e</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">A</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">D</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">B</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">E</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#990000">a</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											d</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<font color="#990000">f</font></font></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">A</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">D</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">3. (</font></font></font><font face="Arial" style="font-size: 13pt" color="#990000">b</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											e</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											f</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">B</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">E</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											ASA Triangle Congruence</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Two triangles are congruent if two 
											of 
											their corresponding angles and their included side are congruent.&nbsp; 
											Thus, in the example above, you can 
											say that both 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC and 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">DEF are congruent if 
											you can confirm any one of these:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#990000">c</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											f</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">A</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">D</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">B</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">E</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#990000">b</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<font color="#990000">e</font></font></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">A</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">D</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font><font face="Arial" style="font-size: 13pt" color="#333333">; 
											or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">3. (</font></font></font><font face="Arial" style="font-size: 13pt" color="#990000">a</font><font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font color="#990000">d</font></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">B</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">E</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that there is NO AAA congruence 
											rule, since two triangles can have 
											congruent corresponding angles and 
											yet have corresponding sides that 
											are of different lengths, as shown 
											below.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/tri-cong-2.jpg" width="532" height="165"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There is also NO SSA congruence rule 
											since two non-congruent triangles 
											can have two congruent corresponding 
											sides and a congruent non-included 
											angle, as shown below.&nbsp; Here, </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											d</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											f</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">C</font><font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#990000">F</font><font face="Arial" style="font-size: 13pt" color="#333333">
											yet the two triangles are 
											non-congruent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											<br>
											<img border="0" src="images/trigo/tri-cong-3.jpg" width="449" height="151"></font><br>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											Hypotenuse-Leg Congruence<br>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											<br>
											A special case of SSA congruence is 
											known as the Hypotenuse-Leg 
											congruence.&nbsp; If the hypotenuse 
											and one leg of a right triangle are 
											congruent to their corresponding 
											parts in a second right triangle, 
											then the two right triangles are 
											congruent.<br>
											</font></p>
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
											</font></font></a></font></p>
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