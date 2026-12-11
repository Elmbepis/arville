<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
 	require '../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	if ($pass==$validpass0){$grd=0;}			
	if ($pass==$validpass1){$grd=1;}			
	if ($pass==$validpass2){$grd=2;}			
	if ($pass==$validpass3){$grd=3;}			
	if ($pass==$validpass4){$grd=4;}			
	if ($pass==$validpass5){$grd=5;}			
	if ($pass==$validpass6){$grd=6;}			
	if ($pass==$validpass7){$grd=7;}			
	if ($pass==$validpass8){$grd=8;}			
	if ($pass==$validpass9){$grd=9;}			
	if ($pass==$validpass10){$grd=10;}			
	
	if (
		$pass != $validpass0 and $pass != $validpass1 and $pass != $validpass2 and $pass != $validpass3 and $pass != $validpass4 and $pass != $validpass5 
		and $pass != $validpass6 and $pass != $validpass7 and $pass != $validpass8 and $pass != $validpass9 and $pass != $validpass10
		) 
		
	{
	header("Location: /logout.php"); 
	}
	
	
}
//if there is no cookie, require a log-in
else
	{
	header("Location: /login.php"); 
	}
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Nouns - EnglishPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="/home-english.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<div align="center">
										<div align="center">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Word Analogies</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	An analogy 
																	is a 
																	comparison 
																	of two 
																	unlike 
																	things based 
																	on a certain 
																	similarity. 
																	It therefore 
																	shows a 
																	connection 
																	between two 
																	different 
																	things.<br>
																	<br>
																	Using a 
																	simile is a 
																	common way 
																	to make an 
																	analogy. 
																	Here's an 
																	example of a 
																	simile:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	This phone
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	is as light 
																	as</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	a feather.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	simile 
																	above, a 
																	phone was 
																	compared to 
																	a feather to 
																	show that it 
																	is very 
																	light. 
																	Similes use 
																	words such 
																	as 'as' and 
																	'like'.<br>
																	<br>
																	Writers 
																	often use 
																	analogies to 
																	describe or 
																	explain an 
																	unfamiliar 
																	thing by 
																	comparing it 
																	with 
																	something 
																	that we are 
																	already 
																	familiar 
																	with.<br>
																	<br>
																	A word 
																	analogy 
																	(also called 
																	verbal 
																	analogy) is 
																	a type of 
																	analogy that 
																	involves 
																	words, not 
																	things. It 
																	shows the 
																	relationship 
																	between two 
																	words by 
																	comparing 
																	their 
																	relationship 
																	to that of 
																	another pair 
																	of words.<br>
																	<br>
																	Let's look 
																	at an 
																	example of a 
																	word 
																	analogy:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'Aphid'</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	is to
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'insect'</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'eagle'</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	is to
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bird</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	The example 
																	above lets 
																	us know that 
																	an aphid is 
																	a kind of 
																	insect 
																	because an 
																	eagle is a 
																	kind of 
																	bird. The 
																	word analogy 
																	above may be 
																	written in 
																	these 
																	shortcut 
																	forms:<br>
																	<br>
																	aphid:insect
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	eagle:bird<br>
																	<br>
																	aphid:insect 
																	:: 
																	eagle:bird<br>
																	<br>
																	The example 
																	above is a 
																	type of 
																	analogy that 
																	shows that 
																	the first 
																	word is a 
																	kind of the 
																	second word. 
																	There are 
																	other ways 
																	to make word 
																	analogies. 
																	The table 
																	below shows 
																	some common 
																	types of 
																	word 
																	analogies.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Common 
																	Types of 
																	Word 
																	Analogies</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Type</b></span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Relationship</b></span></td>
													<td align="center" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Example</b></span></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													a kind of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<p align="center">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is a kind of 
													the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													daisy:flower&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;banana:fruit</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													a part of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is a part of 
													the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													feet:animals&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;roots:plants</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													a cause of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is a cause of 
													the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">not 
													eating:hunger&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;not 
													drinking:thirst</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													synonym of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is a synonym 
													of the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													happy:joyful&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;sad:lonely</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													antonym of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is an antonym 
													of the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													large:small&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;rough:smooth</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													found in</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word is found in 
													the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													Manila:Philippines&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;Tokyo:Japan</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													a value of</span></td>
													<td align="center" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word represents 
													the value of the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													one:penny&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;five:nickel</font></span></font></td>
												</tr>
												<tr>
													<td align="center" width="12%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													a degree of</span></td>
													<td align="left" width="19%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the first word represents a 
													degree of the second word</span></td>
													<td align="left" width="48%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">
													gray:black&nbsp;</font><font color="#CC0000">as</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333">&nbsp;pink:red</font></span></font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The list in 
																	the table 
																	above is far 
																	from 
																	complete. 
																	You may even 
																	form your 
																	own types of 
																	analogies 
																	based on 
																	certain 
																	similarities 
																	that you see 
																	between 
																	pairs of 
																	words.<br>
																	<br>
																	You'd 
																	encounter 
																	word 
																	analogies in 
																	many English 
																	tests, so 
																	you need to 
																	be very 
																	comfortable 
																	with them. 
																	To achieve 
																	this, you 
																	need to 
																	continuously 
																	expand your 
																	vocabulary 
																	and practice 
																	identifying 
																	relationships 
																	between 
																	words.<br>
																	<br>
																	Below are 
																	other 
																	examples of 
																	word 
																	analogies.<br>
																	<br>
																	1. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	hot </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	oven </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	cold </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	freezer</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ring </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	rang </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	weep </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	wept</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	3. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	gas </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	car </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	electricity
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	toaster</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	4. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ski </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	snow </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	skate </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	street</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	5. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	turtle
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	reptile
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	frog </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	amphibian</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	6. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	pencil
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	write </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	scissors
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	cut</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	7. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sound </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	ear </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	odor </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	nose</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	8. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	nun </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	female
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	priest
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	male</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	9. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bicycle
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	road </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	boat </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	river</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	10. </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bow </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	arrow </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	::</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	gun </font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	:</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	bullet</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
										</div>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">
											</a></font></p>
										</div>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font>
										</div>
										</td>
									</tr>
								</table>
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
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
        	<a href="/home-english.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>