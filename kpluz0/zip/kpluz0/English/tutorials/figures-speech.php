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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Figures of Speech</font></span>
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
																	Figures of 
																	speech are 
																	words or 
																	phrases that 
																	are not 
																	intended to 
																	be taken 
																	literally, 
																	but to 
																	create more 
																	interest or 
																	produce a 
																	certain 
																	effect on 
																	the 
																	receiver. We 
																	use them all 
																	the time, 
																	even in our 
																	day-to-day 
																	conversations.<br>
																	<br>
																	It's 
																	important 
																	for students 
																	to become 
																	familiar 
																	with 
																	commonly 
																	used figures 
																	of speech in 
																	English. In 
																	this lesson 
																	we will 
																	learn how to 
																	recognize 
																	and use 
																	seven common 
																	types of 
																	figures of 
																	speech:<br>
																	1. simile<br>
																	2. metaphor<br>
																	3. 
																	personification<br>
																	4. hyperbole<br>
																	5. irony<br>
																	6. euphemism<br>
																	7. oxymoron
																	</font>
																	<br class="Apple-interchange-newline">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Simile
																	<br>
																	</font>
																	</b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A simile is 
																	a figure of 
																	speech that 
																	compares two 
																	different 
																	things using 
																	an 
																	interesting 
																	connection 
																	between 
																	them. It is 
																	easy to 
																	recognize 
																	because it 
																	uses either 
																	'like a' or 
																	'as 
																	[adjective] 
																	as' to make 
																	its 
																	comparison.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The boxer 
																	floats</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	like a 
																	butterfly</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	and stings</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	like a bee</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	The 
																	well-known 
																	quote from 
																	Muhammad Ali 
																	above 
																	consists of 
																	two similes, 
																	which 
																	express the 
																	boxer's 
																	great boxing 
																	skills by 
																	comparing 
																	him to a 
																	butterfly 
																	and a bee.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	They won the 
																	battle 
																	because his 
																	soldiers 
																	were</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as tough as 
																	nails</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	The simile 
																	in the 
																	sentence 
																	above 
																	expresses 
																	the 
																	toughness of 
																	the soldiers 
																	by comparing 
																	them to 
																	nails.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	similes:<br>
																	<br>
																	1. Debbie is 
																	slim because 
																	she </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	eats like a 
																	bird</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	2. We want a 
																	reliable car 
																	so we bought 
																	one that's
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	built like a 
																	rock</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	3. The 
																	boxing 
																	champion's 
																	punches are 
																	as </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	quick as 
																	lightning</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	some 
																	well-known 
																	similes in 
																	English.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	List of Some 
																	Similes</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="center">
												<table width="75%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial">
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as big as an elephant</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as black as coal</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as blind as a bat</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as boring as watching 
														paint dry</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as brave as a lion</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as busy as a bee</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as cheap as dirt</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as clean as a whistle</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as clear as mud</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as clear as crystal</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as cold as ice</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as common as dirt</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as cool as a cucumber</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as cunning as a fox</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as cute as a kitten</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as dry as a bone</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as easy as 'ABC'</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as fit as a fiddle</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as flat as a pancake</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as free as a bird</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as fresh as a daisy</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as gentle as a lamb</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as good as gold</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as happy as a clam</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as hard as nails</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as heavy as lead</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as helpless as a baby</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as hungry as a bear</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as innocent as a lamb</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as large as life</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as light as a feather</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as playful as a kitten</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as proud as a peacock</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as quiet as a church 
														mouse</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as regular as clockwork</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as sharp as a razor</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as sick as a dog</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as silent as the grave</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as slippery as an eel</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as sour as vinegar</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as stiff as a board</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as straight as an arrow</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as strong as an ox</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as stubborn as a mule</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as sturdy as an oak</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as sweet as sugar</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as tall as a giraffe</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as warm as toast</span></td>
													</tr>
													<tr>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as white as snow</span></td>
														<td align="center" width="50%" style="padding: 25px;">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														as wise as an owl</span></td>
													</tr>
												</table>
											</div>
											<p style="margin: 0 80px" align="left">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt">
																	<b>
											<font color="#0000CC">Metaphor<br>
											</font></b><br>
											<font color="#333333">A metaphor is 
											a figure of speech that refers to 
											one thing by calling it another 
											thing.<br>
											<br>
											We use a metaphor not because the 
											two things are actually the same, 
											but to suggest similarity between 
											them or show one's symbolism of the 
											other.</font><br>
											<br>
											<font color="#800080">Devin is the</font>
											<font color="#CC0000">black sheep</font>
											<font color="#800080">of their 
											family</font>.<br>
											<br>
											<font color="#333333">The metaphor 
											in the sentence above is 'black 
											sheep', which is used to refer to an 
											odd or dishonorable member of a 
											group.<br>
											<br>
											Similes and metaphors are often 
											confused with one another. They 
											differ in the sense that a simile 
											uses 'like a' or 'as [adjective] as' 
											to make a connection between two 
											things while a metaphor simply 
											refers to a thing using another 
											thing's name.<br>
											<br>
											To understand what this means, 
											here's a simile and it's 
											corresponding metaphor:<br>
											<br>
											<u>Simile:</u><br>
											Deborah is as fierce as a tiger when 
											she's angry.<br>
											<br>
											<u>Metaphor:<br>
											</u>Deborah is a tiger when she's 
											angry.<br>
											<br>
											Here are more examples of sentences 
											that use metaphors:<br>
											<br>
											1. Our computers at home are old 
											dinosaurs.<br>
											<br>
											2. Mr. Doria's temper was an active 
											volcano that could erupt anytime.<br>
											<br>
											3. Her room was an oven when the air 
											conditioner conked out.</font></font></p>
											<p style="margin: 0 80px" align="left">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Personification<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											Personification is a figure of 
											speech in which something that's not 
											human is given human attributes. 
											Here, the personified thing or 
											object is portrayed to act or behave 
											like a human being.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	merciless</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	fire
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	swallowed</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	the entire 
											forest</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											The sentence above uses the 
											adjective 'merciless' and the verb 
											'swallowed' to give human attributes 
											to the fire. This personification of 
											the fire gives us an impression that 
											the fire was really destructive.<br>
											<br>
											Here are more examples of sentences 
											that contain personifications:<br>
											<br>
											1. Our old truck
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	chokes and 
											coughs</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	before 
											starting.<br>
											<br>
											2. Larry's alarm clock
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	yells</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	at him every 
											morning.<br>
											<br>
											3. The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	attention-seeking</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	flowers
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	danced</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	as the wind
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	howled</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Hyperbole<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											A hyperbole is a figure of speech 
											that uses exaggeration to emphasize 
											something. It is an extravagant or 
											even ridiculous overstatement that 
											should not be taken literally.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Hector's 
											mother has told him to pick up his 
											toys</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	a million 
											times</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	already</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											Saying something a million times 
											sounds ridiculous, but the hyperbole 
											gives the impression that Hector has 
											already been asked many times before 
											by his mother to pick up his toys.<br>
											<br>
											Here are more examples of sentences 
											that contain hyperboles:<br>
											<br>
											1. The soup was so spicy that
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	smoke came 
											out of my ears</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											2. The rich man brought
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	tons of 
											money</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	to the mall 
											to shop for clothes.<br>
											<br>
											3. Jojo ran
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	faster than 
											a bullet</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	when the 
											police came looking for him.<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Irony<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											Irony is a figure of speech that 
											uses words whose intended meaning is 
											different from or opposite of their 
											literal meaning. We use it to 
											express an emotion or stress a point 
											by saying the opposite of what we 
											really mean or feel.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Thank you 
											for ruining my new camera!<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											The sentence above is an irony 
											because it is expresses your 
											displeasure by thanking the person 
											who ruined your camera.<br>
											<br>
											Here are more examples of sentences 
											that contain ironies:<br>
											<br>
											1. Your grades are so low, you might 
											run out of space for medals.<br>
											<br>
											2. This flat tire is the perfect 
											start to a new day!<br>
											<br>
											3. With three typhoons in just two 
											weeks, all we have is perfect 
											weather.<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Euphemism<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											A euphemism is a figure of speech 
											that uses mild, vague, or polite 
											words to express something that is 
											offensive or unpleasant. We use it 
											to reduce the impact of the message 
											and control the negative reaction of 
											the receiver.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The 
											veterinarian finally put the old and 
											sick dog</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	to sleep</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											The euphemism in the sentence above 
											is 'put to sleep', which is much 
											better to hear than 'euthanized' or 
											'put to death'.<br>
											<br>
											Here are more examples of sentences 
											that contain euphemisms:<br>
											<br>
											1. The company is downsizing so we 
											need to
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	let you go</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	(fire you).<br>
											<br>
											2. Dick's grandfather
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	passed away</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	(died) last 
											night.<br>
											<br>
											3. I can't afford that because I am 
											in
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	between jobs</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	(unemployed) 
											right now.<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Oxymoron<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											An oxymoron is a figure of speech 
											that uses seemingly contradictory 
											words or phrases to express a 
											particular thought.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	deafening 
											silence</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	in the room 
											was too much to bear.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
											<br>
											The words 'deafening' and 'silence' 
											in the sentence above constitute an 
											oxymoron. It is often used to refer 
											to an absence of response due to 
											disapproval or lack of enthusiasm.<br>
											<br>
											Here are more examples of sentences 
											that contain oxymorons:<br>
											<br>
											1. The rumor that you heard at the 
											market is already
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	old news</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
											<br>
											2. Wow, that kitten is
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	pretty ugly</font><font face="Arial" style="font-size: 16pt" color="#333333">!<br>
											<br>
											3. His secretary will send us
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	original 
											copies</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of his 
											report.</font></p>
												<p style="margin: 0 80px">
												&nbsp;</p>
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