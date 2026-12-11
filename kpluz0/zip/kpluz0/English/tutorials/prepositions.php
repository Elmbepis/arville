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
<title>Using Prepositions - EnglishPluz.com</title>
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Using Prepositions</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Prepositions 
																	are words 
																	that show 
																	how a noun 
																	or pronoun 
																	is related 
																	to other 
																	words in a 
																	sentence. 
																	The words 
																	'in', 'on', 
																	'at', 'to', 
																	and 'from' 
																	are examples 
																	of 
																	prepositions.<br>
																	<br>
																	There are 
																	three major 
																	types of 
																	prepositions: 
																	prepositions 
																	of place, 
																	prepositions 
																	of time, and 
																	prepositions 
																	of movement. 
																	Let's take a 
																	look at each 
																	of them.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Prepositions 
																	of Place<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Prepositions 
																	of place are 
																	used to show 
																	where 
																	something is 
																	located. 
																	These 
																	include the 
																	words 'at', 
																	'in', and 
																	'on'. The 
																	table below 
																	shows 
																	examples of 
																	how 
																	prepositions 
																	of place are 
																	used in 
																	sentences.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of 
																	Prepositions 
																	of Place in 
																	Sentences</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="left" style="padding: 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1. Jonathan lived&nbsp;</font><font color="#CC0000">in</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">Taiwan 
													for three years.<br>
													<br>
													2. Please meet me&nbsp;</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">at<font color="#333333">&nbsp;the 
													entrance of the store.<br>
													<br>
													3. The children arranged the 
													toys&nbsp;</font>on<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													floor.<br>
													<br>
													4. The girls are watching a 
													movie&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">in<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">Gretchen's 
													room.<br>
													<br>
													5. Peter was&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">at<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">work 
													when the earthquake 
													happened.</font></font></font></font></font></font></font></span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Prepositions 
																	of Time<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Prepositions 
																	of time are 
																	used to 
																	indicate a 
																	point in 
																	time. These 
																	include the 
																	words 'at', 
																	'in', and 
																	'on'. The 
																	table below 
																	shows 
																	examples of 
																	how 
																	prepositions 
																	of time are 
																	used in 
																	sentences.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of 
																	Prepositions 
																	of Time in 
																	Sentences</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="90%" align="left" style="padding: 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1. Our business meeting is&nbsp;</font><font color="#CC0000">at</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">10 
													a.m.<br>
													<br>
													2. That movie came out&nbsp;</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">in<font color="#333333">&nbsp;2017.<br>
													<br>
													3. Gabe was born&nbsp;</font>on<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">March 
													18, 2010.<br>
													<br>
													4. The soldiers must leave&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">at<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">sunrise.<br>
													<br>
													5. We will visit our 
													grandmother&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">on<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">Christmas 
													day.</font></font></font></font></font></font></font></span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Prepositions 
																	of Movement<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Prepositions 
																	of movement 
																	are used to 
																	indicate 
																	where or how 
																	something is 
																	moving. 
																	Examples of 
																	prepositions 
																	of movement 
																	include the 
																	words 'to', 
																	'towards', 
																	'through', 
																	'into', 
																	'across', 
																	'over', and 
																	'along'. The 
																	table below 
																	shows 
																	examples of 
																	how 
																	prepositions 
																	of movement 
																	are used in 
																	sentences.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of 
																	Prepositions 
																	of Movement 
																	in Sentences</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="90%" align="left" style="padding: 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1. My cousins will fly&nbsp;</font><font color="#CC0000">to</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">Davao 
													tomorrow.<br>
													<br>
													2. The crocodile swam&nbsp;</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">towards<font color="#333333">&nbsp;the 
													riverbank.<br>
													<br>
													3. He made the drone fly&nbsp;</font>over<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													mango tree.<br>
													<br>
													4. The cars went&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">through<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#CC0000"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													long tunnel.<br>
													<br>
													5. The hikers walked&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">across<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">the 
													bamboo bridge.</font></font></font></font></font></font></font></span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The table 
																	below shows 
																	some common 
																	prepositions.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>List of 
																	Common 
																	Prepositions</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="90%" align="left" style="padding: 25px;">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													aboard &nbsp;&nbsp;&nbsp;&nbsp; about&nbsp;&nbsp;&nbsp;&nbsp; 
													above&nbsp;&nbsp;&nbsp;&nbsp; across&nbsp;&nbsp;&nbsp;&nbsp; 
													after&nbsp;&nbsp;&nbsp;&nbsp; against&nbsp;&nbsp;&nbsp;&nbsp; 
													along&nbsp;&nbsp;&nbsp;&nbsp; amid&nbsp;&nbsp;&nbsp;&nbsp; among&nbsp;&nbsp;&nbsp;&nbsp; 
													anti&nbsp;&nbsp;&nbsp;&nbsp; around&nbsp;&nbsp;&nbsp;&nbsp; as&nbsp;&nbsp;&nbsp;&nbsp; 
													at&nbsp;&nbsp;&nbsp;&nbsp; atop&nbsp;&nbsp;&nbsp;&nbsp; before&nbsp;&nbsp;&nbsp;&nbsp; 
													behind&nbsp;&nbsp;&nbsp;&nbsp; below&nbsp;&nbsp;&nbsp;&nbsp; 
													beneath&nbsp;&nbsp;&nbsp;&nbsp; beside&nbsp;&nbsp;&nbsp;&nbsp; 
													besides&nbsp;&nbsp;&nbsp;&nbsp; between&nbsp;&nbsp;&nbsp;&nbsp; 
													beyond&nbsp;&nbsp;&nbsp;&nbsp; but&nbsp;&nbsp;&nbsp;&nbsp; by&nbsp;&nbsp;&nbsp;&nbsp; 
													concerning&nbsp;&nbsp;&nbsp;&nbsp; 
													considering&nbsp;&nbsp;&nbsp;&nbsp; despite&nbsp;&nbsp;&nbsp;&nbsp; 
													down&nbsp;&nbsp;&nbsp;&nbsp; during&nbsp;&nbsp;&nbsp;&nbsp; 
													except&nbsp;&nbsp;&nbsp;&nbsp; excepting&nbsp;&nbsp;&nbsp;&nbsp; 
													excluding&nbsp;&nbsp;&nbsp;&nbsp; following&nbsp;&nbsp;&nbsp;&nbsp; 
													for&nbsp;&nbsp;&nbsp;&nbsp; from&nbsp;&nbsp;&nbsp;&nbsp; in&nbsp;&nbsp;&nbsp;&nbsp; 
													including&nbsp;&nbsp;&nbsp;&nbsp; inside&nbsp;&nbsp;&nbsp;&nbsp; 
													into&nbsp;&nbsp;&nbsp;&nbsp; like&nbsp;&nbsp;&nbsp;&nbsp; minus&nbsp;&nbsp;&nbsp;&nbsp; 
													near&nbsp;&nbsp;&nbsp;&nbsp; of&nbsp;&nbsp;&nbsp;&nbsp; off&nbsp;&nbsp;&nbsp;&nbsp; 
													on&nbsp;&nbsp;&nbsp;&nbsp; onto&nbsp;&nbsp;&nbsp;&nbsp; opposite&nbsp;&nbsp;&nbsp;&nbsp; 
													outside&nbsp;&nbsp;&nbsp;&nbsp; over&nbsp;&nbsp;&nbsp;&nbsp; 
													past&nbsp;&nbsp;&nbsp;&nbsp; per&nbsp;&nbsp;&nbsp;&nbsp; plus&nbsp;&nbsp;&nbsp;&nbsp; 
													regarding&nbsp;&nbsp;&nbsp;&nbsp; round&nbsp;&nbsp;&nbsp;&nbsp; 
													save&nbsp;&nbsp;&nbsp;&nbsp; since&nbsp;&nbsp;&nbsp;&nbsp; than&nbsp;&nbsp;&nbsp;&nbsp; 
													through&nbsp;&nbsp;&nbsp;&nbsp; to&nbsp;&nbsp;&nbsp;&nbsp; 
													toward&nbsp;&nbsp;&nbsp;&nbsp; towards&nbsp;&nbsp;&nbsp;&nbsp; 
													under&nbsp;&nbsp;&nbsp;&nbsp; underneath&nbsp;&nbsp;&nbsp;&nbsp; 
													unlike&nbsp;&nbsp;&nbsp;&nbsp; until&nbsp;&nbsp;&nbsp;&nbsp; up&nbsp;&nbsp;&nbsp;&nbsp; 
													upon&nbsp;&nbsp;&nbsp;&nbsp; versus&nbsp;&nbsp;&nbsp;&nbsp; via&nbsp;&nbsp;&nbsp;&nbsp; 
													with&nbsp;&nbsp;&nbsp;&nbsp; within&nbsp;&nbsp;&nbsp;&nbsp; without</span></td>
												</tr>
											</table>
												<p style="margin: 0 80px" align="justify">
												&nbsp;</p>
											<p style="margin: 0 80px" align="justify">
												<font face="Arial" style="font-size: 16pt" color="#333333">
												Certain groups of words also act 
												like single-word prepositions. 
												These are called complex 
												prepositions. The table below 
												shows some common complex 
												prepositions.<br>
												<br>
												<br>
												</font>
												<font face="Arial" style="font-size: 16pt" color="#800080">
												<b>List of Common Complex 
												Prepositions</b></font></p>
											<p style="margin: 0 80px" align="justify">
												&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="90%" align="left" style="padding: 25px;">
													<p align="justify">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													according to &nbsp;&nbsp;&nbsp;&nbsp; ahead of 
													&nbsp;&nbsp;&nbsp;&nbsp; along with &nbsp;&nbsp;&nbsp;&nbsp; apart 
													from &nbsp;&nbsp;&nbsp;&nbsp; aside from &nbsp;&nbsp;&nbsp;&nbsp; as 
													to &nbsp;&nbsp;&nbsp;&nbsp; away from &nbsp;&nbsp;&nbsp;&nbsp; 
													because of &nbsp;&nbsp;&nbsp;&nbsp; but for &nbsp;&nbsp;&nbsp;&nbsp; 
													by means of &nbsp;&nbsp;&nbsp;&nbsp; close to 
													contrary to &nbsp;&nbsp;&nbsp;&nbsp; depending 
													on &nbsp;&nbsp;&nbsp;&nbsp; due to &nbsp;&nbsp;&nbsp;&nbsp; except 
													for &nbsp;&nbsp;&nbsp;&nbsp; far from</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													in addition to &nbsp;&nbsp;&nbsp;&nbsp; in 
													between &nbsp;&nbsp;&nbsp;&nbsp; in favor of 
													&nbsp;&nbsp;&nbsp;&nbsp; in front of &nbsp;&nbsp;&nbsp;&nbsp; in 
													line with &nbsp;&nbsp;&nbsp;&nbsp; in need of 
													&nbsp;&nbsp;&nbsp;&nbsp; in place of &nbsp;&nbsp;&nbsp;&nbsp; in 
													relation to &nbsp;&nbsp;&nbsp;&nbsp; in spite of 
													&nbsp;&nbsp;&nbsp;&nbsp; inside of &nbsp;&nbsp;&nbsp;&nbsp; instead 
													of &nbsp;&nbsp;&nbsp;&nbsp; irrespective of &nbsp;&nbsp;&nbsp;&nbsp; 
													next to &nbsp;&nbsp;&nbsp;&nbsp; on behalf of 
													&nbsp;&nbsp;&nbsp;&nbsp; on top of &nbsp;&nbsp;&nbsp;&nbsp; opposite 
													to &nbsp;&nbsp;&nbsp;&nbsp; out of &nbsp;&nbsp;&nbsp;&nbsp; outside 
													of &nbsp;&nbsp;&nbsp;&nbsp; owing to &nbsp;&nbsp;&nbsp;&nbsp; prior 
													to &nbsp;&nbsp;&nbsp;&nbsp; <br>
													regardless of &nbsp;&nbsp;&nbsp;&nbsp; 
													subsequent to &nbsp;&nbsp;&nbsp;&nbsp; together 
													with &nbsp;&nbsp;&nbsp;&nbsp; up against &nbsp;&nbsp;&nbsp;&nbsp;
													<br>
													up to &nbsp;&nbsp;&nbsp;&nbsp; with respect to</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">&nbsp;</p>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The table below shows more examples 
											of how common prepositions are used 
											in sentences.<br>
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
											<b>Examples of Prepositions in 
											Sentences</b></font></p>
											<p style="margin: 0 80px" align="justify">&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="90%" align="left" style="padding: 25px;">
													<font color="#333333">
													<span style="font-size: 16pt">
													1. Mildred is interested
													</font>
													<font color="#CC0000">in</font><font color="#333333"> 
													astronomy.<br>
													<br>
													2. Are you really afraid
													</font>
													<font color="#CC0000">of</font><font color="#333333"> 
													spiders?<br>
													<br>
													3. My mother is happy </font>
													<font color="#CC0000">with</font><font color="#333333"> 
													this flower arrangement.<br>
													<br>
													4. I was surprised </font>
													<font color="#CC0000">by</font><font color="#333333"> 
													what she told me.<br>
													<br>
													5. Laura was delighted
													</font>
													<font color="#CC0000">to</font><font color="#333333"> 
													see Jay again.<br>
													<br>
													6. Delilah is known </font>
													<font color="#CC0000">for</font><font color="#333333"> 
													her sweet voice.<br>
													<br>
													7. My best friend is 
													excellent </font>
													<font color="#CC0000">at</font><font color="#333333"> 
													solving math problems.<br>
													<br>
													8. Gina's doctor is 
													concerned </font>
													<font color="#CC0000">about</font><font color="#333333"> 
													her health.<br>
													<br>
													9. The crook is not ashamed
													</font>
													<font color="#CC0000">of</font><font color="#333333"> 
													his evil deeds.<br>
													<br>
													10. Gabriel is awful </font>
													<font color="#CC0000">at</font><font color="#333333"> 
													keeping secrets.<br>
													<br>
													11. The students are busy
													</font>
													<font color="#CC0000">with</font><font color="#333333"> 
													their science projects.<br>
													<br>
													12. Why is it difficult
													</font>
													<font color="#CC0000">for</font><font color="#333333"> 
													Paul to apologize?<br>
													<br>
													13. Some scientists are 
													worried </font>
													<font color="#CC0000">about</font><font color="#333333"> 
													our planet's future.<br>
													<br>
													14. We all rode </font>
													<font color="#CC0000">in</font><font color="#333333"> 
													a car then flew </font>
													<font color="#CC0000">on</font><font color="#333333"> 
													a plane.<br>
													<br>
													15. The shipment travelled
													</font>
													<font color="#CC0000">from</font><font color="#333333"> 
													Japan </font>
													<font color="#CC0000">to</font><font color="#333333"> 
													China.<br>
													<br>
													16. Our house is </font>
													<font color="#CC0000">far 
													from</font><font color="#333333"> 
													the church.<br>
													<br>
													17. The mango tree is </font>
													<font color="#CC0000">in 
													front of</font><font color="#333333"> 
													our bakery.<br>
													<br>
													18. Our neighbors bought a 
													van </font>
													<font color="#CC0000">
													instead of</font><font color="#333333"> 
													a car.<br>
													<br>
													19. We were able to buy all 
													our needs </font>
													<font color="#CC0000">except 
													for</font><font color="#333333"> 
													cooking oil.<br>
													<br>
													20. The volunteers are
													</font>
													<font color="#CC0000">in 
													need of</font><font color="#333333"> 
													blankets and medicines
													</font>
													<font color="#CC0000">for</font><font color="#333333"> 
													the refugees.</font></span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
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