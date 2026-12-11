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
<title>Adverbs of Frequency - EnglishPluz.com</title>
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
										Adverbs of Frequency</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In the last 
																	lesson, we 
																	learned what 
																	adverbs of 
																	time are. In 
																	this lesson, 
																	we will take 
																	a look at 
																	adverbs of 
																	frequency.<br>
																	<br>
																	Adverbs of 
																	frequency 
																	are adverbs 
																	that tell us 
																	how often an 
																	action 
																	happens. 
																	They can be 
																	further 
																	categorized 
																	into adverbs 
																	of definite 
																	frequency 
																	and adverbs 
																	of 
																	indefinite 
																	frequency.<br>
																	<br>
																	Adverbs of 
																	Definite 
																	Frequency<br>
																	<br>
																	Adverbs of 
																	definite 
																	frequency 
																	specify the 
																	exact 
																	frequency at 
																	which an 
																	action 
																	happens.<br>
																	<br>
																	Ronnie goes 
																	to church 
																	every day.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 
																	'every day' 
																	is the 
																	adverb. It 
																	is an adverb 
																	of definite 
																	frequency 
																	because it 
																	specifies 
																	the exact 
																	frequency at 
																	which the 
																	action of 
																	the verb 
																	'goes' 
																	happens 
																	(every day).<br>
																	<br>
																	Examples of 
																	adverbs of 
																	definite 
																	frequency 
																	are: 
																	'hourly', 
																	'daily', 
																	'weekly', 
																	'monthly', 
																	'yearly', 
																	'every 
																	minute', 
																	'once a 
																	day', 
																	'once', and 
																	'twice'.<br>
																	<br>
																	Let's now 
																	look at more 
																	sentences 
																	with adverbs 
																	of definite 
																	frequency to 
																	understand 
																	how they are 
																	used.<br>
																	<br>
																	1. Mrs. Luna 
																	buys a new 
																	car every 
																	four years.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 
																	'every four 
																	years' 
																	indicates 
																	exactly how 
																	often Mrs. 
																	Luna buys a 
																	new car.<br>
																	<br>
																	2. Mr. 
																	Robles needs 
																	to take his 
																	medication 
																	daily.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'daily' 
																	specifically 
																	says that 
																	Mr. Luna 
																	must take 
																	his medicine 
																	every day.<br>
																	<br>
																	3. Ivan took 
																	the same 
																	exam thrice 
																	before 
																	finally 
																	passing it.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'thrice' 
																	tells us the 
																	exact number 
																	of times 
																	Ivan took 
																	the test 
																	before 
																	passing it.<br>
																	<br>
																	Adverbs of 
																	Indefinite 
																	Frequency<br>
																	<br>
																	Adverbs of 
																	indefinite 
																	frequency 
																	only 
																	indicate the 
																	relative 
																	frequency at 
																	which an 
																	action 
																	happens.<br>
																	<br>
																	Dennis 
																	rarely uses 
																	the new 
																	computer 
																	that he 
																	bought.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 
																	'rarely' is 
																	the adverb. 
																	It is an 
																	adverb of 
																	indefinite 
																	frequency 
																	because it 
																	only 
																	describes 
																	the relative 
																	frequency at 
																	which the 
																	action of 
																	the verb 
																	'goes' 
																	happens.<br>
																	<br>
																	Examples of 
																	adverbs of 
																	indefinite 
																	frequency 
																	are: 
																	'always', 
																	'sometimes', 
																	'seldom', 
																	'often', 
																	'rarely', 
																	and 'never'.<br>
																	<br>
																	Let's now 
																	look at more 
																	sentences 
																	with adverbs 
																	of 
																	indefinite 
																	frequency to 
																	understand 
																	how they are 
																	used.<br>
																	<br>
																	1. Diana 
																	sometimes 
																	goes to the 
																	beach to 
																	cool off.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'sometimes' 
																	gives us an 
																	idea that 
																	Diana goes 
																	to the beach 
																	once in a 
																	while. 
																	However, it 
																	does not 
																	tell us 
																	exactly how 
																	often she 
																	makes such 
																	trips.<br>
																	<br>
																	2. Mr. 
																	Paciano 
																	takes his 
																	grandsons to 
																	the movies 
																	often.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'often' 
																	tells us 
																	that Mr. 
																	Paciano 
																	frequently 
																	takes his 
																	grandsons to 
																	the movies, 
																	but not how 
																	frequently.<br>
																	<br>
																	3. Gabby 
																	plays golf 
																	once in a 
																	while to 
																	meet new 
																	friends.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 'once 
																	in a while' 
																	indicates 
																	that Gabby 
																	plays golf 
																	from time to 
																	time, but it 
																	does not 
																	tell us 
																	exactly how 
																	often he 
																	does it.<br>
																	<br>
																	Below is a 
																	list of some 
																	common 
																	adverbs of 
																	frequency. 
																	Can you 
																	distinguish 
																	the definite 
																	adverbs of 
																	frequency 
																	from the 
																	indefinite 
																	ones?</font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>List of 
																	Common 
																	Adverbs of 
																	Intensity</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<style='text-align: justify'="">
											<span lang="EN-US" style="font-size: 36pt;">
											<font color="#000000" style="color: rgb(0, 0, 0); font-family: Arial; font-size: 48px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; background-color: rgb(255, 255, 255); text-decoration-style: initial; text-decoration-color: initial;">
											<span lang="EN-US" style="font-size: 31pt; color: rgb(0, 0, 0);">
											<div align="left">
											<table width="684" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="margin-left: 80">
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													daily</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hourly</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													monthly</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													nightly</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													weekly</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													yearly</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													annually</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													once a week</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													twice a year</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													twice</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thrice</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													four times</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													every second</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													each minute</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													every hour</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													each day</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													every week</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													each month</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													every year</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													biweekly</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bimonthly</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													always</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													never</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													often</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sometimes</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rarely</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													seldom</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hardly</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ever</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													frequently</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													regularly</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													usually</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													occasionally</span></td>
												</tr>
												<tr>
													<td align="left" width="209">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													periodically</span></td>
													<td align="left" width="230">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													at times</span></td>
													<td align="left" width="237">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													once in a while</span></td>
												</tr>
											</table>
											</div>
											</span></font></span></style='text-align:>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
										<div align="center">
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