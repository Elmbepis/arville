<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Equivalent Expressions - MathPluz.com</title>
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										EQUIVALENT EXPRESSIONS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											Equivalent expressions</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are expressions with the same value.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											If two expressions are equal to the 
											same number, then they are 
											equivalent.&nbsp; For example, </font>
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											2+3</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											1+4</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are equivalent expressions because 
											they are both equal to </font>
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											5</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											We use the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000"> 
											equals sign</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to show that two expressions are 
											equivalent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											&nbsp;</td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<p align="center" style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	Examples of
																	</font></p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	Equivalent 
																	Expressions</font></p>
													</td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											&nbsp;</td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														4 + 3</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														5 + 2</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														4 + 3 = 7<br>
														5 + 2 = </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></span><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														8 - 4</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														7 - 3</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8 - 4</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"> 
														= 4<br>
														7 - 3 = 4</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														9 - 3</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														4 + 2</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														9 - 3 = 6<br>
														4 + 2 = </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></span><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														6 + 5</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														12 - 1</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														6 + 5 = 11<br>
														12 - 1 = 11</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														7 + 8</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														21 - 6</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"> + 
														8 = 15<br>
														21 - 6 = 15</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														15 + 9</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														19 + 5</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														15 + 9 = 24<br>
														19 + 5 = 24</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														30 - 11</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														3 + 16</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														30 - 11 = 19 </font>
														</span>
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														<br>
														3 + 16 = 19</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														38 - 16</font><font color="#333333" face="Arial" style="font-size: 30pt"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														12 + 10</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														38 - 16 = 22<br>
														</font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														12 + 10 = 22</font></span><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														14 + 10</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														33 - 9</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														14 + 10 = 24</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"><br>
														33 - 9 = 24</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														21 + 17</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														12 + 26</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														21 + 17 = 38<br>
														12 + 26 = 38</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														25 + 14</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														44 - 5</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														25 + 14 = 39</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"><br>
														44 - 5 = 39</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														49 - 12</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000"> 
														52 - 15</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														49 - 12 = 37</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"><br>
														52 - 15 = 37</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<p style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" style="font-size: 30pt" color="#000080">
														13 - 8 + 9</font><font face="Arial" style="font-size: 30pt" color="#333333"> 
														= </font>
														<font face="Arial" style="font-size: 30pt" color="#004000">
														9 - 2 + 7</font></b></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														13 - 8 + 9 = 14</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333"><br>
														9 - 2 + 4 = 14</font><p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
												</table>
											</div>
													<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
												</tr>
												</table>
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
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></font></p>
										</div>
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