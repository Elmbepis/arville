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
								<table border="0" width="92%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Inferring Tone, Mood,<br>
										and Purpose</font></span>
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
																	Every writer 
																	has a 
																	purpose when 
																	writing 
																	something. 
																	To achieve 
																	this 
																	purpose, the 
																	writer must 
																	be able to 
																	make an 
																	emotional 
																	connection 
																	with the 
																	reader.<br>
																	<br>
																	Tone and 
																	mood are 
																	literary 
																	elements 
																	that writers 
																	use to get 
																	their 
																	readers 
																	emotionally 
																	attached to 
																	their 
																	writings. 
																	Writers 
																	manipulate 
																	these 
																	elements by 
																	choosing 
																	their words 
																	carefully 
																	and applying 
																	the 
																	appropriate 
																	writing 
																	style.<br>
																	<br>
																	Writers in 
																	general 
																	don't tell 
																	their 
																	readers what 
																	to think of 
																	nor feel 
																	about their 
																	writing. 
																	Thus, it is 
																	up to the 
																	readers to 
																	discern the 
																	meaning of, 
																	and react 
																	to, what the 
																	writer is 
																	trying to 
																	say.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	another 
																	skill in 
																	reading and 
																	comprehension: 
																	inferring 
																	the tone, 
																	mood, and 
																	purpose of 
																	written 
																	works.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	&nbsp; 
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<b style="color: rgb(0, 0, 204); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 255)">
																	Inferring 
																	Tone</b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Tone is the 
																	attitude of 
																	the writer 
																	toward the 
																	subject that 
																	he or she is 
																	writing 
																	about. While 
																	writing, the 
																	writer 
																	chooses 
																	words and 
																	constructs 
																	sentences 
																	that reflect 
																	this 
																	attitude. As 
																	a result, 
																	the written 
																	piece itself 
																	also exudes 
																	this 
																	attitude.<br>
																	<br>
																	Proper 
																	setting of 
																	the tone 
																	deepens the 
																	emotional 
																	connection 
																	between the 
																	reader and 
																	the written 
																	piece. The 
																	tone of a 
																	story, for 
																	example, 
																	helps 
																	establish 
																	the setting 
																	and provides 
																	a clearer 
																	picture of 
																	the 
																	unfolding 
																	events. It 
																	also helps 
																	reveal the 
																	traits and 
																	personalities 
																	of the 
																	characters.<br>
																	<br>
																	There are 
																	three basic 
																	types of 
																	tones: 
																	positive, 
																	negative, 
																	and neutral.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<u style="color: rgb(128, 0, 128); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; background-color: rgb(255, 255, 255)">
																	Positive 
																	Tone</u></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	A positive 
																	tone is one 
																	that is 
																	amiable or 
																	friendly. It 
																	uses 
																	heartfelt 
																	language 
																	aimed at 
																	making the 
																	reader feel 
																	'positive' 
																	while 
																	reading. 
																	This tone 
																	uses words 
																	that make 
																	the reader 
																	feel better.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	sentences 
																	with a 
																	positive 
																	tone:<br>
																	<br>
																	1. The sweet 
																	smell of 
																	pinipig 
																	filled his 
																	heart with 
																	nostalgic 
																	joy.
																	<br>
																	<br>
																	2. The 
																	children 
																	laughed as 
																	he made 
																	funny faces, 
																	reminding 
																	him once 
																	more that 
																	the simple 
																	joys in life 
																	are free.<br>
																	<br>
																	3. Mike and 
																	Myka are 
																	finally back 
																	in each 
																	other's 
																	arms, 
																	proving the 
																	cliche that 
																	love 
																	conquers 
																	all.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<u style="color: rgb(128, 0, 128); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; background-color: rgb(255, 255, 255)">
																	Negative 
																	Tone</u></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	A negative 
																	tone is one 
																	that makes 
																	the reader 
																	feel 
																	negative 
																	emotions 
																	such as 
																	sadness, 
																	anger, 
																	guilt, and 
																	hopelessness. 
																	Here are 
																	some 
																	examples of 
																	sentences 
																	with a 
																	negative 
																	tone:<br>
																	<br>
																	1. The harsh 
																	gusts of 
																	cruel cold 
																	wind 
																	pummeled 
																	Harold's 
																	emaciated 
																	body.<br>
																	<br>
																	2. His 
																	sister was 
																	sobbing when 
																	she held the 
																	hand of 
																	their ailing 
																	father.<br>
																	<br>
																	3. Even the 
																	soldiers 
																	were too 
																	terrified to 
																	enter the 
																	gory war 
																	zone.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<u style="color: rgb(128, 0, 128); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; background-color: rgb(255, 255, 255)">
																	Neutral Tone</u></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	A neutral 
																	tone is 
																	neither 
																	positive nor 
																	negative, so 
																	it is simply 
																	presenting 
																	ideas or 
																	information 
																	without 
																	involving 
																	emotions. 
																	Here are 
																	some 
																	examples of 
																	sentences 
																	with a 
																	neutral 
																	tone:<br>
																	<br>
																	1. Earth's 
																	diameter is 
																	about 3.7 
																	times the 
																	moon's 
																	diameter.<br>
																	<br>
																	2. Celsius, 
																	Fahrenheit, 
																	and Kelvin 
																	are 
																	measurement 
																	units of 
																	temperature.<br>
																	<br>
																	3. Socrates 
																	was a Greek 
																	philosopher 
																	and is 
																	considered 
																	the father 
																	of western 
																	philosophy.<br>
																	<br>
																	As we can 
																	see from the 
																	examples 
																	above, 
																	inferring 
																	the tone of 
																	a written 
																	piece 
																	largely 
																	entails 
																	looking at 
																	the words 
																	and writing 
																	style of the 
																	writer and 
																	discerning 
																	his or her 
																	attitude 
																	toward the 
																	subject.<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	examples of 
																	words used 
																	to describe 
																	the tone of 
																	a 
																	composition.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																	Words that 
																	Describe 
																	Tone</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table border="1" width="74%">
												<tr>
													<td>
													<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0000">
													Positive Tones</font></td>
												</tr>
												<tr>
													<td>
													<p align="justify">&nbsp;</p>
													<p align="justify">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													admiring adoring 
													affectionate appreciative 
													approving calm casual 
													celebratory cheerful 
													comforting comic 
													compassionate complimentary 
													conciliatory confident 
													contented delightful 
													ecstatic elated empathetic 
													encouraging euphoric 
													exciting exhilarated 
													friendly funny gleeful gushy 
													happy hilarious hopeful 
													humorous interested jovial 
													joyful light lively modest 
													nice nostalgic optimistic 
													passionate playful 
													reassuring relaxed 
													respectful reverent sanguine 
													self-assured sentimental 
													serene silly straightforward 
													sympathetic tender tranquil 
													whimsical wistful worshipful 
													zealous</font></p>
													<p align="justify">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													<br>
&nbsp;</font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
&nbsp;</font></p>
											<table border="1" width="74%">
												<tr>
													<td>
													<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0000">
													Negative Tones</font></td>
												</tr>
												<tr>
													<td>
													<p align="justify">&nbsp;</p>
													<p align="justify">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													<br>
													abhorring acerbic ambiguous 
													angry annoying antagonistic 
													anxious apathetic 
													apprehensive belligerent 
													bewildering biting bitter 
													blunt bossy cold combative 
													conceited condescending 
													confusing contemptuous curt 
													cynical demanding depressing 
													derisive derogatory desolate 
													desperate detached diabolic 
													disappointing disgusting 
													disparaging disrespectful 
													doubtful embarrassing 
													enraging evasive fatalistic 
													fearful forceful frightening 
													frustrating furious gloomy 
													grave greedy grim harsh 
													haughty holier-than-thou 
													hopeless hostile impatient 
													incredulous indifferent 
													indignant inflammatory 
													insecure irreverent 
													lethargic melancholy 
													mischievous miserable 
													mocking mournful nervous 
													ominous outraged paranoid 
													pathetic pessimistic 
													pretentious psychotic 
													resigned sarcastic sardonic 
													scornful selfish sinister 
													skeptical sly solemn somber 
													stern stolid stressful 
													strident suspicious tense 
													threatening tragic uncertain 
													uneasy unfriendly 
													unsympathetic upset violent 
													wry</font></p>
													<p align="justify">&nbsp;</td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
&nbsp;</font></p>
											<table border="1" width="74%" height="61">
												<tr>
													<td>
													<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0000">
													Neutral Tones</font></td>
												</tr>
												<tr>
													<td>&nbsp;<p>
													<font face="Arial" style="font-size: 16pt" color="#333333">
													commanding direct impartial 
													indirect meditative 
													objective proud questioning 
													reflective scholarly serious 
													speculative unambiguous 
													unconcerned understated
													</font></p>
													<p>&nbsp;</td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#0000CC">
																	Inferring 
																	Mood</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Mood refers 
																	to the 
																	atmosphere 
																	or overall 
																	feeling that 
																	the author 
																	creates for 
																	the reader. 
																	Thus, it is 
																	also what 
																	the reader 
																	feels while 
																	reading the 
																	written 
																	piece.<br>
																	<br>
																	The mood 
																	sets up the 
																	prevailing 
																	emotions or 
																	frame of 
																	mind of the 
																	reader. This 
																	gives the 
																	reader a 
																	sense of 
																	expectation 
																	of what's 
																	coming up.<br>
																	<br>
																	Mood is 
																	often 
																	confused 
																	with tone 
																	but they are 
																	not the 
																	same. Tone 
																	pertains to 
																	the writer's 
																	attitude 
																	while mood 
																	is what the 
																	readers 
																	feel.<br>
																	<br>
																	However, 
																	mood is 
																	affected by 
																	tone. 
																	Positive 
																	tones result 
																	in positive 
																	moods while 
																	negative 
																	tones 
																	produce 
																	negative 
																	moods.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Example</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	The door 
																	shut behind 
																	him as soon 
																	as he 
																	entered the 
																	abandoned 
																	mansion. At 
																	the far end 
																	of the eerie 
																	room was a 
																	floating 
																	coffin. He 
																	gasped and 
																	held his 
																	breath when 
																	it started 
																	drifting 
																	toward him.<br>
																	<br>
																	The scary or 
																	frightening 
																	tone of the 
																	sentences 
																	above puts 
																	the reader 
																	in a scared 
																	or 
																	frightened 
																	mood.<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	examples of 
																	words used 
																	to describe 
																	the mood of 
																	a 
																	composition.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	<br>
																	Words that 
																	Describe 
																	Mood</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
&nbsp;</font></p>
											<table border="1" width="632">
												<tr>
													<td>
													<font face="Arial" style="font-size: 16pt; font-weight:700" color="#CC0000">
													Positive Moods</font></td>
												</tr>
												<tr>
													<td>
													<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
													<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	amused awed 
																	calm 
																	cheerful 
																	confident 
																	contented 
																	determined 
																	dignified 
																	dreamy 
																	ecstatic 
																	empowered 
																	energetic 
																	enlightened 
																	enthralled 
																	excited 
																	exhilarated 
																	grateful 
																	harmonious 
																	hopeful 
																	joyous 
																	jubilant 
																	light-hearted 
																	nostalgic 
																	optimistic 
																	passionate 
																	peaceful 
																	playful 
																	pleased 
																	refreshed 
																	rejuvenated 
																	relaxed 
																	relieved 
																	satiated 
																	satisfied 
																	sentimental 
																	surprised 
																	sympathetic 
																	thankful 
																	thoughtful 
																	touched 
																	trustful 
																	vivacious 
																	warm 
																	welcoming</font></p>
													<p>&nbsp;</td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
&nbsp;</font></p>
											<table border="1" width="628">
												<tr>
													<td>
													<font face="Arial" style="font-size: 16pt; font-weight:700" color="#CC0000">
													Negative Moods</font></td>
												</tr>
												<tr>
													<td>&nbsp;<p align="justify">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													anxious apathetic 
													apprehensive cold confused 
													cranky crushed cynical 
													depressed desolate 
													disappointed discontented 
													distressed drained dreary 
													embarrassed enraged envious 
													exhausted frightened 
													frustrated gloomy grumpy 
													haunted heartbroken hopeless 
													hostile indifferent 
													infuriated intimidated irate 
													irritated jealous lethargic 
													lonely melancholic merciless 
													moody morose nauseated 
													nervous numb overwhelmed 
													painful pensive pessimistic 
													rejected restless scared 
													serious sick somber stressed 
													suspenseful tense terrified 
													threatened uncomfortable 
													vengeful violent worried</font></p>
													<p>&nbsp;</td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	The tone 
																	that the 
																	writer uses 
																	is often 
																	enough to 
																	let you 
																	infer the 
																	mood of a 
																	story. By 
																	looking at 
																	the words 
																	and writing 
																	style used 
																	by the 
																	author, you 
																	can tell if 
																	a story is 
																	sad, 
																	heart-warming, 
																	comical, 
																	scary, or 
																	romantic.<br>
																	<br>
																	You may also 
																	look at the 
																	setting of 
																	the story to 
																	infer its 
																	mood. 
																	Setting 
																	refers to 
																	the place 
																	where the 
																	story takes 
																	place. A 
																	scary story 
																	often has a 
																	dark and 
																	eerie 
																	setting 
																	while a 
																	happy one 
																	typically 
																	has a 
																	bright, 
																	colorful, 
																	and 
																	fun-filled 
																	setting.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#0000CC">
																	Inferring 
																	Purpose</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	A good 
																	writer 
																	always has a 
																	good answer 
																	to the 
																	question, 
																	&quot;What is my 
																	goal or 
																	purpose for 
																	writing?&quot;<br>
																	<br>
																	In 
																	composition, 
																	the term 
																	'purpose' 
																	refers to 
																	the writer's 
																	aim or 
																	reason for 
																	writing. The 
																	general 
																	purpose for 
																	writing is 
																	to 
																	communicate 
																	with other 
																	people. 
																	However, we 
																	can further 
																	break this 
																	down into 
																	more 
																	specific 
																	purposes, 
																	such as to 
																	inform or to 
																	entertain.<br>
																	<br>
																	Having a 
																	clear sense 
																	of one's 
																	purpose for 
																	writing is 
																	important. 
																	It allows 
																	the writer 
																	to identify 
																	the target 
																	audience, 
																	plan and 
																	organize the 
																	writing, 
																	choose the 
																	best tone 
																	and mood, 
																	and apply 
																	the 
																	appropriate 
																	writing 
																	style.<br>
																	<br>
																	We can infer 
																	the purpose 
																	of a writer 
																	by 
																	identifying 
																	the theme or 
																	general idea 
																	of the 
																	written 
																	piece and 
																	then 
																	analyzing 
																	what the 
																	writer wants 
																	to say in 
																	his 
																	sentences. 
																	Aside from 
																	these, we 
																	may also 
																	need to look 
																	at the tone 
																	and mood of 
																	the writing 
																	as well as 
																	the writer's 
																	choice of 
																	words and 
																	writing 
																	style.<br>
																	<br>
																	It is 
																	important to 
																	remember 
																	that a 
																	writer may 
																	have more 
																	than one 
																	purpose when 
																	writing. Let 
																	us now 
																	explore 
																	three of the 
																	most common 
																	purposes for 
																	writing.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	To Inform</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	A common 
																	purpose for 
																	writing is 
																	to inform 
																	other 
																	people. In 
																	this digital 
																	age, 
																	everyone 
																	wants and 
																	expects to 
																	get instant 
																	information 
																	on 
																	practically 
																	anything. 
																	Thanks to 
																	the 
																	internet, 
																	anybody can 
																	now share 
																	his or her 
																	expertise 
																	with people 
																	who need it, 
																	wherever 
																	they are.<br>
																	<br>
																	In almost 
																	any field, 
																	we may 
																	encounter 
																	people whose 
																	purpose for 
																	writing is 
																	to inform. 
																	However, 
																	writing to 
																	inform is 
																	more widely 
																	practiced in 
																	certain 
																	fields such 
																	as 
																	education, 
																	mass media 
																	communication, 
																	science and 
																	technology, 
																	medicine, 
																	and finance.<br>
																	<br>
																	People who 
																	write to 
																	inform must 
																	not only 
																	have the 
																	information 
																	that their 
																	target 
																	audience 
																	need, but 
																	also the 
																	writing 
																	skills 
																	necessary to 
																	make the 
																	sharing of 
																	information 
																	effective.<br>
																	<br>
																	Writers 
																	often use a 
																	neutral tone 
																	if their 
																	primary 
																	purpose for 
																	writing is 
																	to inform.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Entertain</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Writing to 
																	entertain 
																	other people 
																	is another 
																	common 
																	purpose for 
																	writing. 
																	This is 
																	often done 
																	through 
																	narrative 
																	writing or 
																	story 
																	telling.<br>
																	<br>
																	Writers 
																	entertain 
																	people from 
																	all walks of 
																	life with 
																	stories in 
																	various 
																	ways, from 
																	heart-wrenching 
																	novels to 
																	fun-filled 
																	comics. Even 
																	our favorite 
																	movies need 
																	scripts 
																	written by 
																	scriptwriters 
																	in order to 
																	be produced.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Persuade</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Some writers 
																	write in 
																	order to 
																	convince or 
																	persuade 
																	other people 
																	to think or 
																	behave in a 
																	certain way. 
																	Persuasive 
																	writing is 
																	often used 
																	in 
																	advertisements, 
																	political 
																	campaigns, 
																	newspaper 
																	editorials, 
																	or even love 
																	letters.<br>
																	<br>
																	People who 
																	write to 
																	persuade 
																	show bias in 
																	their 
																	writing, not 
																	objectivity. 
																	As readers, 
																	we must 
																	learn to 
																	recognize 
																	persuasive 
																	writing so 
																	we can avoid 
																	being unduly 
																	influenced 
																	by the 
																	writer's 
																	opinion.</font></p>
												<p style="margin: 0 80px">
												<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
												</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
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