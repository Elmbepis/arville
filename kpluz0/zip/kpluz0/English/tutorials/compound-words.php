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
<title>Compound Words - EnglishPluz.com</title>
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
										Compound Words</font></span><div align="center">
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
																	Compound 
																	words are 
																	words formed 
																	by combining 
																	two or more 
																	words 
																	together. 
																	The words 
																	'jellyfish' 
																	and 
																	'flowerbed' 
																	are examples 
																	of compound 
																	words.<br>
																	<br>
																	Compound 
																	words 
																	generally 
																	have a 
																	meaning that 
																	differs from 
																	the 
																	individual 
																	meanings of 
																	the words 
																	that make it 
																	up. A 
																	jellyfish, 
																	for example, 
																	is neither 
																	jelly nor a 
																	fish.<br>
																	<br>
																	Although 
																	compound 
																	words have 
																	meanings of 
																	their own, 
																	they 
																	nonetheless 
																	refer to 
																	something 
																	that is 
																	somehow 
																	related to 
																	the words 
																	that make 
																	them up. The 
																	word 
																	'armchair', 
																	for example, 
																	refers to a 
																	special kind 
																	of chair 
																	that 
																	supports a 
																	person's 
																	arms.<br>
																	<br>
																	In this 
																	lesson, we 
																	will take a 
																	look at the 
																	three basic 
																	types of 
																	compound 
																	words: 
																	closed 
																	compounds, 
																	open 
																	compounds, 
																	and 
																	hyphenated 
																	compounds.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Closed 
																	Compounds<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Closed 
																	compounds 
																	are compound 
																	words that 
																	are spelled 
																	as a single 
																	word. As 
																	such, they 
																	are also 
																	called 
																	one-word 
																	compounds.<br>
																	<br>
																	The words 
																	'toothpaste', 
																	'haircut', 
																	and 
																	'firewood' 
																	are examples 
																	of closed 
																	compounds.<br>
																	<br>
																	Look at the 
																	meanings of 
																	these closed 
																	compounds 
																	below. Try 
																	to relate 
																	them to the 
																	meanings of 
																	the words 
																	that make up 
																	the 
																	compounds.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	toothpaste:</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	a special 
																	kind of 
																	paste for 
																	cleaning our 
																	teeth<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	haircut:</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	the style in 
																	which a 
																	person's 
																	hair is cut<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	firewood:</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	wood that is 
																	used as fuel 
																	for fire<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	common 
																	closed 
																	compounds. 
																	Can you 
																	guess the 
																	meanings of 
																	these 
																	compound 
																	words based 
																	on the words 
																	that make 
																	them up?<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of Closed 
																	Compounds</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													angelfish &nbsp;&nbsp; armchair &nbsp;&nbsp; 
													backyard &nbsp;&nbsp; bathrobe &nbsp;&nbsp; 
													bathroom &nbsp;&nbsp; bullfrog &nbsp;&nbsp; 
													buttercup &nbsp;&nbsp; catfish &nbsp;&nbsp; 
													cowboy &nbsp;&nbsp; cupcake &nbsp;&nbsp; 
													doghouse &nbsp;&nbsp; doorbell &nbsp;&nbsp; <br>
													doormat &nbsp;&nbsp; earphone &nbsp;&nbsp; 
													eyeball &nbsp;&nbsp; fingernail &nbsp;&nbsp; 
													firefly &nbsp;&nbsp; fireman &nbsp;&nbsp; 
													fishbowl &nbsp;&nbsp; football &nbsp;&nbsp; 
													handbag &nbsp;&nbsp; handbook &nbsp;&nbsp; 
													horseback &nbsp;&nbsp; housefly &nbsp;&nbsp; 
													jawbone &nbsp;&nbsp; mailbox &nbsp;&nbsp; 
													manhole &nbsp;&nbsp; oilcan &nbsp;&nbsp; 
													pinwheel &nbsp;&nbsp; pancake &nbsp;&nbsp; 
													peanut &nbsp;&nbsp; pigpen &nbsp;&nbsp; pigtail 
													&nbsp;&nbsp; sailboat &nbsp;&nbsp; seahorse &nbsp;&nbsp; 
													seashell &nbsp;&nbsp; seaweed &nbsp;&nbsp; 
													snowball &nbsp;&nbsp; teacup &nbsp;&nbsp; teapot 
													&nbsp;&nbsp; toadstool &nbsp;&nbsp; toenail &nbsp;&nbsp; 
													treetop &nbsp;&nbsp; watchdog &nbsp;&nbsp; 
													waterbed &nbsp;&nbsp; workbook 
													yardstick</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Open 
																	Compounds<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Open 
																	compounds 
																	are compound 
																	words that 
																	are spelled 
																	as two words 
																	separated by 
																	a space. As 
																	such, they 
																	are also 
																	called 
																	two-word 
																	compounds.<br>
																	<br>
																	The compound 
																	words 
																	'school 
																	bus', 'full 
																	moon', and 
																	'ice cream' 
																	are examples 
																	of open 
																	compounds.<br>
																	<br>
																	Look at the 
																	meanings of 
																	these open 
																	compounds 
																	below. Try 
																	to relate 
																	them to the 
																	meanings of 
																	the words 
																	that make up 
																	the 
																	compounds.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	school bus:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	a bus for 
																	transporting 
																	students to 
																	and from 
																	school<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	full moon:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	the phase of 
																	the moon 
																	when we see 
																	it as a full 
																	circle<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ice cream:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	a type of 
																	frozen food 
																	that's made 
																	with cream 
																	and sugar<br>
																	<br>
																	Some open 
																	compounds 
																	may also be 
																	spelled as a 
																	closed 
																	compound. 
																	Examples of 
																	such are 
																	'pen knife' 
																	(or 
																	'penknife') 
																	and 'apple 
																	sauce' (or 
																	'applesauce').<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	common open 
																	compounds. 
																	Can you 
																	guess the 
																	meanings of 
																	these 
																	compound 
																	words based 
																	on the words 
																	that make 
																	them up?<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	Examples of 
																	Open 
																	Compounds</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													bow tie &nbsp;&nbsp;&nbsp; car wash &nbsp;&nbsp;&nbsp; 
													outer space &nbsp;&nbsp;&nbsp; chocolate 
													chip</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													French fries &nbsp;&nbsp;&nbsp; high heels 
													&nbsp;&nbsp;&nbsp; movie theater &nbsp;&nbsp;&nbsp; outer 
													space &nbsp;&nbsp;&nbsp; video game</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Hyphenated 
																	Compounds<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Hyphenated 
																	compounds 
																	are compound 
																	words that 
																	are spelled 
																	as two or 
																	more words 
																	separated by 
																	hyphens.<br>
																	<br>
																	The compound 
																	words 
																	'father-in-law', 
																	'merry-go-round', 
																	and 
																	'well-being' 
																	are examples 
																	of 
																	hyphenated 
																	compounds.<br>
																	<br>
																	Look at the 
																	meanings of 
																	these 
																	hyphenated 
																	compounds 
																	below. Try 
																	to relate 
																	them to the 
																	meanings of 
																	the words 
																	that make up 
																	the 
																	compounds.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	father-in-law:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	the father 
																	of one's 
																	spouse<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	merry-go-round:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	an amusement 
																	ride with a 
																	rotating 
																	platform<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	well-being:</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	the state of 
																	being happy 
																	and healthy<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	common 
																	hyphenated 
																	compounds. 
																	Can you 
																	guess the 
																	meanings of 
																	these 
																	compound 
																	words based 
																	on the words 
																	that make 
																	them up?<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	Examples of 
																	Hyphenated 
																	Compounds</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="83%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													Asian-American &nbsp;&nbsp;&nbsp; 
													blue-green &nbsp;&nbsp;&nbsp; check-up &nbsp;&nbsp;&nbsp; 
													check-in &nbsp;&nbsp;&nbsp; <br>
													commander-in-chief &nbsp;&nbsp;&nbsp; 
													dry-cleaning &nbsp;&nbsp;&nbsp; 
													editor-in-chief &nbsp;&nbsp;&nbsp; has-been<br>
													jack-in-the-box &nbsp;&nbsp;&nbsp; 
													mother-in-law &nbsp;&nbsp;&nbsp; one-half 
													&nbsp;&nbsp;&nbsp; president-elect<br>
													runner-up &nbsp;&nbsp;&nbsp; self-restraint 
													&nbsp;&nbsp;&nbsp; seven-year-old &nbsp;&nbsp;&nbsp; 
													singer-songwriter<br>
													spider-web &nbsp;&nbsp;&nbsp; 
													student-athlete &nbsp;&nbsp;&nbsp; 
													vice-president</span></td>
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