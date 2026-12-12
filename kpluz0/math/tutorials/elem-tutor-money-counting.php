<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Counting Money - MathPluz.com</title>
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 60px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										COUNTING MONEY</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
																	<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	It is very 
																	important 
																	for us to 
																	know how to 
																	count money.&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
																	<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	Counting 
																	money just 
																	means 
																	getting the 
																	total value 
																	of the bills 
																	and coins 
																	that make it 
																	up.&nbsp; To 
																	do this, you 
																	just have to 
																	add the 
																	values of 
																	those bills 
																	and coins.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	For example, 
																	if you have 
																	a </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	10-centavo</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	coin&nbsp; 
																	and a </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	5-centavo</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	coin, their 
																	total value 
																	is:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="0" width="50%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td>
														<p align="center">
														<img border="0" src="../images/objects/money25.jpg"><img border="0" src="../images/objects/money5.jpg" width="94" height="101"></td>
													</tr>
												</table>
											</div>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left: 0px; margin-right: 20px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	25</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	+</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	5</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	=</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	30</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	If you have 
																	a </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	200-peso</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	bill and a
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	50-peso
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	bill, their 
																	total value 
																	is: </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-left: 0; margin-bottom: 5">
													<tr>
														<td>
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0" style="text-align: center">
																<tr>
																	<td align="center">
																	<p style="margin-top: 3px">
																	<img border="0" src="../images/objects/money20000s.jpg" width="183" height="80"></td>
																	<td align="center">
																	<p style="margin-top: 3px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money5000s.jpg" width="183" height="80"></font></td>
																</tr>
															</table>
														</div>
														</td>
													</tr>
												</table>
											</div>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left: 0px; margin-right: 20px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	200</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	pesos </font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	+</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	50</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	pesos </font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	=</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#CC0066">
																	250</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	pesos</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	If you have 
																	a </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	1-peso</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	coin and a
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	25-centavo
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	coin, you 
																	can not just 
																	add 1 and 25 
																	together to 
																	get their 
																	total value.&nbsp; 
																	Remember, 
																	you can only 
																	add numbers 
																	with the 
																	same units.&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	We've 
																	learned that 
																	1 peso is 
																	equal to 100 
																	centavos.&nbsp; 
																	So the total 
																	value of a
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	1-peso</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	coin and a
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	25-centavo
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	coin is:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 11pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="0" width="50%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td>
														<p align="center">
														<img border="0" src="../images/objects/money100.jpg"><img border="0" src="../images/objects/money25.jpg"></td>
													</tr>
												</table>
											</div>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left: 0px; margin-right: 20px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	100</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	+</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	25</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	=</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	125</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	We often 
																	count our 
																	money in 
																	pesos.&nbsp; 
																	So how can 
																	we turn an 
																	amount in 
																	centavos 
																	into an 
																	amount in 
																	pesos?&nbsp; 
																	You just 
																	need to put 
																	a decimal 
																	point two 
																	places from 
																	the right of 
																	the amount 
																	in centavos.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	In our 
																	example 
																	above, the 
																	total value 
																	that we got 
																	is 125 
																	centavos.&nbsp; 
																	If we put a 
																	decimal 
																	point two 
																	places from 
																	the right of
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	125 centavos</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
																	we will get 
																	its 
																	equivalent 
																	value in 
																	pesos:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left: 0px; margin-right: 20px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	125</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#333333">
																	=</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	1.25</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	pesos = </font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 18pt" color="#0033CC">
																	&#8369; 1.25</font></span><font face="Arial" style="font-size: 18pt; font-weight: 700" color="#0033CC">
																	</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	We can turn 
																	any amount 
																	in centavos 
																	into its 
																	equivalent 
																	amount in 
																	pesos.&nbsp; 
																	Here are 
																	some 
																	examples:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	1</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavo =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.01</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	5</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.05</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	10</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.10</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	15</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.15</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	20</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.20</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066">
																	25</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.25</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	50</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 0.50</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	100</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 1.00</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	2</font><span style="font-weight: 700"><font face="Arial" style="font-size: 17pt" color="#CC0066">50</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 2.50</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#CC0066">
																	500</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 5.00</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	1000</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 10.00</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	2000</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 20.00</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p>
											<p style="margin:2px 20px; " align="center">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#CC0066"> 
																	10000</font><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#800080"> 
																	centavos =
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#0033CC">
																	&#8369; 100.00</font></span><font face="Arial" style="font-size: 17pt; font-weight: 700" color="#0033CC">
																	</font></p></td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 20px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											More
											Examples of Counting Money</font></span></p>
											</div>
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="border: 2px solid #C0C0C0; margin-left: 0">
													<tr>
														<td align="center">
											<div align="center">
												<table border="0" width="500" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px">
														<img border="0" src="../images/objects/money5.jpg"><img border="0" src="../images/objects/money1.jpg"><img border="0" src="../images/objects/money1.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														5 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														1 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														1 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt"> 
														7 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> </font></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px; margin-top:8px">
														<img border="0" src="../images/objects/money25.jpg"><img border="0" src="../images/objects/money5.jpg"><img border="0" src="../images/objects/money5.jpg"><img border="0" src="../images/objects/money1.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														5 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														5 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														1 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt"> 
														36 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> </font></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px">
														<img border="0" src="../images/objects/money100.jpg"><img border="0" src="../images/objects/money25.jpg"><img border="0" src="../images/objects/money5.jpg"><img border="0" src="../images/objects/money1.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														100 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														5 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 22pt" color="#000080">
														1 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt"> 
														131 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> </font></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px">
														<img border="0" src="../images/objects/money1000.jpg"><img border="0" src="../images/objects/money500.jpg"><img border="0" src="../images/objects/money100.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">10.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">5.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">1.00</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">16.00</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px">
														<img border="0" src="../images/objects/money500.jpg"><img border="0" src="../images/objects/money100.jpg"><img border="0" src="../images/objects/money25.jpg" width="102" height="101"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">5.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">1.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.25</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">6.25</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px; margin-top:5px">
														<img border="0" src="../images/objects/money100.jpg"><img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money5.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">1.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.25</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.05</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">1.30</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-bottom: 5px">
														<img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money5.jpg"></td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														25 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														5 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"></font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 22pt">
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt"> 
														105 </font></span>
														<font face="Arial" style="font-size: 22pt">
														<img border="0" src="../images/objects/centavo-sign.jpg"></font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt"> </font></span>
														<font face="Arial" style="font-size: 22pt">
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">1.05</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money5000s.jpg" width="183" height="80"></font></td>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money2000s.jpg" width="183" height="80"></font></td>
																</tr>
															</table>
														</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">50.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">20.00</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">70.00</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="680">
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<img border="0" src="../images/objects/money10000s.jpg" width="183" height="80"></td>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money2000s.jpg" width="183" height="80"></font></td>
																</tr>
																<tr>
																	<td align="center">
																	<p style="margin-top: 3px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money5000s.jpg" width="183" height="80"></font></td>
																	<td align="center">
																	<p style="margin-top: 3px">
																	<img border="0" src="../images/objects/money20000s.jpg" width="183" height="80"></td>
																</tr>
															</table>
														</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">100.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">20.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">50.00</font></span><font face="Arial" style="font-size: 22pt"> </font>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 22pt">
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">200.00</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">370.00</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="680">
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<img border="0" src="../images/objects/money10000s.jpg" width="183" height="80"></td>
																	<td align="center">
																	<p style="margin-top: 5px">
																	<font face="Arial" style="font-size: 16pt">
																	<img border="0" src="../images/objects/money5000s.jpg" width="183" height="80"></font></td>
																</tr>
																<tr>
																	<td align="center" colspan="2">
																	<img border="0" src="../images/objects/money25.jpg" width="102" height="101"><img border="0" src="../images/objects/money5.jpg" width="94" height="101"><img border="0" src="../images/objects/money1.jpg"></td>
																</tr>
															</table>
														</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="680">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">100.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">50.00</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.25</font></span><font face="Arial" style="font-size: 22pt"> </font>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 22pt">
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.05</font></span><font face="Arial" style="font-size: 22pt"> 
														+ </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">0.01</font></span><font face="Arial" style="font-size: 22pt"> 
														=</font><span style="font-weight: 700"><font face="Arial" color="#000080" style="font-size: 22pt">
														<img border="0" src="../images/objects/peso-sign.jpg" width="28" height="20">150.31</font></span></td>
														</tr>
													<tr>
														<td align="center" width="680">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="680">&nbsp;</td>
														</tr>
													</table>
											</div>
														</td>
													</tr>
												</table>
											</div>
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