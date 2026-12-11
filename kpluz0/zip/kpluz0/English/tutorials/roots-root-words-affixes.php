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
<title>Roots, Root Words, and Affixes - EnglishPluz.com</title>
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
										Roots, Root Words, 
										and Affixes</font></span><div align="center">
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
																	Many words 
																	are formed 
																	by adding 
																	certain 
																	letters at 
																	the 
																	beginning or 
																	end of a 
																	basic word. 
																	The basic 
																	word is 
																	called the 
																	root word 
																	while the 
																	letters 
																	added to it 
																	are called 
																	affixes.<br>
																	<br>
																	An affix 
																	added at the 
																	beginning of 
																	a root word 
																	is called a 
																	prefix while 
																	an affix 
																	added at the 
																	end is 
																	called a 
																	suffix.<br>
																	<br>
																	For example, 
																	the prefix 
																	of the word 
																	'disobey' is 
																	'dis' while 
																	its root 
																	word is 
																	'obey'. On 
																	the other 
																	hand, the 
																	root word of 
																	the word 
																	'fruitful' 
																	is 'fruit' 
																	while 'ful' 
																	is its 
																	suffix.<br>
																	<br>
																	The new word 
																	formed when 
																	an affix is 
																	added to a 
																	root word 
																	does not 
																	mean the 
																	same as the 
																	root word. 
																	Each affix 
																	has its own 
																	meaning (or 
																	meanings), 
																	and changes 
																	a word in 
																	its own 
																	certain way.<br>
																	<br>
																	If we know 
																	the meaning 
																	of the root 
																	word of a 
																	word as well 
																	as the 
																	meaning of 
																	its affix, 
																	then we 
																	could guess 
																	the meaning 
																	of the word 
																	itself. It 
																	is therefore 
																	important to 
																	learn the 
																	meanings of 
																	common 
																	affixes.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	the meanings 
																	of some 
																	common 
																	affixes and 
																	look at 
																	examples of 
																	words that 
																	use them.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Roots<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Roots are 
																	words or 
																	word 
																	elements 
																	from which 
																	other words 
																	are formed. 
																	Unlike root 
																	words, roots 
																	are not 
																	necessarily 
																	words that 
																	can stand on 
																	their own.<br>
																	<br>
																	For example, 
																	the word 
																	'audible' 
																	consists of 
																	the root 'aud' 
																	and the 
																	suffix 'ible'. 
																	The root 'aud', 
																	although not 
																	a real word, 
																	means 'to 
																	hear' while 
																	the suffix 'ible' 
																	means 'able 
																	to be'. 
																	Thus, the 
																	word 
																	'audible' 
																	refers to 
																	something 
																	that we can 
																	hear.<br>
																	<br>
																	Many English 
																	root words 
																	originated 
																	from either 
																	Latin or 
																	Greek roots. 
																	The tables 
																	below show 
																	some of 
																	these Latin 
																	and Greek 
																	roots.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	List of 
																	Common Latin 
																	Roots</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC; font-weight: 700">
													Latin Root</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC; font-weight: 700">
													Meaning</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC; font-weight: 700">
													Example Words</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ambi</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													both</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ambiguous, ambidextrous</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													aqua</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													water</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													aquarium, aquamarine</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													aud</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to hear</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													audience, audition</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bene</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													good</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													benefactor, benevolent</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cent</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hundred</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													century, percent</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													circum</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													around</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													circumference</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													contra</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													against</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													contradict, encounter</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dict</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to say</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dictation, dictator</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													duc/duct</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to lead</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													conduct, induce</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fac</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to make</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													factory, manufacture</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													form</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shape</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													conform, reform</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fort</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													strength</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fortitude, fortress</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fract</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to break</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fracture, fraction</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ject</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													throw</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													projection, rejection</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													jud</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													judge</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													judicial, prejudice</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mal</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bad</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													malevolent, malefactor</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mater</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mother</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													material, maternity</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mit</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to send</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													transmit, admit</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mort</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													death</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mortal, mortician</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													multi</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													many</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													multimedia, multiple</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													pater</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													father</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													paternal, paternity</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													port</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to carry</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													portable, transport</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rupt</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to break</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bankrupt, disruption</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													scrib</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to write</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													inscription, prescribe</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sect</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to cut</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bisect, section</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sens</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to feel</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sensible, sensation</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spect</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to look</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													inspection, spectator</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													struct</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to build</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													construct, destruct</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													vid/vis</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													to see</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													video, televise</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													voc</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													voice</span></td>
													<td align="center" width="32%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													vocalize, advocate</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	List of 
																	Common Greek 
																	Roots</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Greek Root</b></span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Meaning</b></span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													<b>Example Words</b></span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													anthropo</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													man</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													anthropologist, philanthropy</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													auto</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													self</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													autobiography, automobile</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bio</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													life</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													biology, biography</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													chron</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													time</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													chronological, chronic</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dyna</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													power</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dynamic, dynamite</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dys</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bad</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dysfunctional, dyslexic</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													gram</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													written</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													epigram, telegram</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													graph</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													writing</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													graphic, phonograph</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hetero</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													different</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													heteronym, heterogeneous</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													homo</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													same</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													homonym, homogenous</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hydr</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													water</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hydration, dehydrate</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hypo</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													below</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hypothermia, hypothetical</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													logy</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													study of</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													biology, psychology</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													meter</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													measure</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thermometer, perimeter</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													micro</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													small</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													microbe, microscope</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													miso</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hate</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													misogamy, misogyny</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mono</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													one</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													monologue, monotonous</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													morph</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													form</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													morphology, morphing</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													nym</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													name</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													antonym, synonym</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													phil</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													love</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													philanthropist, philosophy</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													phobia</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fear</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													claustrophobia, phobic</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													phon</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sound</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													phone, symphony</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													photo</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													light</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													photograph, photosynthesis</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													pseudo</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													false</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													pseudonym, pseudoscience</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													psycho</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													soul</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													psychology, psychic</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													scope</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													viewing instrument</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													microscope, telescope</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													techno</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													skill</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													technique, technology</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													tele</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													far off</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													television, telephone</span></td>
												</tr>
												<tr>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													therm</span></td>
													<td align="center" width="25%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													heat</span></td>
													<td align="center" width="33%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thermal, thermometer</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Prefixes<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We've 
																	learned 
																	earlier that 
																	prefixes are 
																	letters that 
																	we add to 
																	the 
																	beginning of 
																	a word to 
																	form a new 
																	word with a 
																	different 
																	meaning.<br>
																	<br>
																	The prefix 
																	'un', for 
																	instance, 
																	may be added 
																	to certain 
																	words to 
																	give them an 
																	opposite 
																	meaning. 
																	This is why 
																	'unkind' is 
																	the opposite 
																	of 'kind' 
																	and 
																	'unhappy' is 
																	the opposite 
																	of 'happy'.<br>
																	<br>
																	The table 
																	below shows 
																	some common 
																	prefixes, 
																	their 
																	meanings, 
																	and examples 
																	of words 
																	that use 
																	them.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Common 
																	Words with 
																	Prefixes</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:</font><font color="#333333">&nbsp;</font><font color="#CC0000">'un'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><font color="#333333"><br>
													<br>
													</font>meaning: not</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'unable', 'unbind', 
													'unclear', 'uncoil', 'undo', 
													'uneasy', 'uneven', 
													'unfair', 'unfold', 
													'unhappy', 'unjust', 
													'unkind', 'unlike', 
													'unload', 'unlock', 
													'unlucky', 'unmask', 
													'unpack', 'unpaid', 
													'unplug', 'unrest', 
													'unsafe', 'unseat', 
													'unseen', 'unsold', 
													'unsung', 'unsure', 
													'untidy', 'untold', 
													'untried', 'untrue', 
													'unused', 'unusual', 
													'unveil', 'unwell', 
													'unwise', 'unwind', 
													'unwrap', 'unwritten'</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:&nbsp;</font><font color="#CC0000">'in'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: in, on, or not</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'inaction', 'inborn', 
													'incoming', 'indoor', 
													'infamy', 'infect', 
													'infinite', 'infirm', 
													'inflow', 'informal', 
													'infuse', 'ingrown', 
													'inland', 'inlay', 'inlet', 
													'inmate', 'input', 'insane', 
													'inscribe', 'insecure', 
													'inside', 'insole', 
													'intake', 'intone', 
													'invalid', 'inward'</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:&nbsp;</font><font color="#CC0000">'im'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: in, into, or not</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'imbibe', 'immature', 
													'immense', 'immerse', 
													'immobile', 'immodest', 
													'immoral', 'immortal', 
													'impart', 'impasse', 
													'impend', 'imperil', 
													'impetus', 'impinge', 
													'impiety', 'impious', 
													'implant', 'implode', 
													'imply', 'impolite', 
													'impose', 'import', 
													'impotent', 'impound', 
													'impress', 'imprint', 
													'imprison', 'improper', 
													'impunity', 'impurity'</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:&nbsp;</font><font color="#CC0000">'mis'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: wrong</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'miscarry', 'miscount', 
													'misfire', 'misfit', 'misgive', 
													'misguide', 'mishap', 
													'misjudge', 'mislabel', 
													'mislead', 'mismatch', 
													'misnomer', 'mispaint', 
													'misplace', 'misprint', 
													'misquote', 'misread', 
													'misrule', 'misspell', 
													'mistake', 'mistreat', 
													'mistrial', 'mistrust', 
													'misuse', 'miswrite'</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:&nbsp;</font><font color="#CC0000">'dis'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: apart, away, or 
													opposite of</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'disable', 'disagree', 
													'disallow', 'disarray', 
													'disburse', 'disclaim', 
													'disclose', 'discolor', 
													'discord', 'discount', 
													'discover', 'disfavor', 
													'disgrace', 'disguise', 
													'disgust', 'disjoint', 
													'dislodge', 'dishonor', 
													'disloyal', 'dismount', 
													'disobey', 'disorder', 
													'disperse', 'displace', 
													'disprove', 'dispute', 
													'disquiet', 'dissolve', 
													'dissuade', 'distaste', 
													'distract', 'distrust', 
													'disunity'</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													prefix:&nbsp;</font><font color="#CC0000">'re'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: again or back</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'react', 'realign', 
													'rebirth', 'rebound', 
													'rebuild', 'receive', 
													'recite', 'reclaim', 
													'recover', 'recount', 
													'recruit', 'recycle', 
													'redress', 'refine', 
													'refresh', 'regroup', 
													'reheat', 'reissue', 
													'rejoice', 'relax', 
													'rematch', 'remodel', 
													'remove', 'renew', 
													'replace', 'reprint', 
													'reserve', 'reshape', 
													'resolve', 'restart', 
													'restate', 'rethink', 
													'retire', 'retrace', 
													'retract', 'retrial', 
													'reunite', 'revenge', 
													'reverse', 'revisit', 
													'revive', 'revolve', 
													'rewrite'</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Suffixes<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We've also 
																	learned that 
																	suffixes are 
																	letters that 
																	we add at 
																	the end of a 
																	word to form 
																	a new word 
																	with a 
																	different 
																	meaning.<br>
																	<br>
																	The suffix 
																	'less', for 
																	instance, 
																	means 
																	'without'. 
																	Thus, adding 
																	'less' to 
																	the noun 
																	'fear' forms 
																	the 
																	adjective 
																	'fearless', 
																	which means 
																	'without 
																	fear'.<br>
																	<br>
																	The table 
																	below shows 
																	two common 
																	suffixes ('ful' 
																	and 'less'), 
																	their 
																	meanings, 
																	and examples 
																	of words 
																	that use 
																	them.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Common 
																	Words with 
																	Suffixes</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="83%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													suffix:&nbsp;</font><font color="#CC0000">'ful'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: full of</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'boastful', 'careful', 
													'cheerful', 'colorful', 
													'cupful', 'doubtful', 
													'dreadful', 'faithful', 
													'fearful', 'forceful', 
													'glassful', 'graceful', 
													'grateful', 'handsful', 
													'harmful', 'helpful', 
													'hopeful', 'merciful', 
													'mournful', 'mouthful', 
													'painful', 'peaceful', 
													'playful', 'powerful', 
													'rightful', 'scornful', 
													'skillful', 'spoonful', 
													'tasteful', 'thankful', 
													'trustful', 'truthful', 
													'unlawful', 'vengeful', 
													'wasteful', 'wishful', 
													'wrongful', 'youthful',</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#800080">
													suffix:&nbsp;</font><font color="#CC0000">'less'</font></span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)"><br>
													<br>
													meaning: without</span></font></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #0000CC">
													'ageless', 'boneless', 
													'careless', 'clueless', 
													'cordless', 'endless', 
													'faceless', 'fearless', 
													'flawless', 'foodless', 
													'harmless', 'helpless', 
													'homeless', 'hopeless', 
													'jobless', 'landless', 
													'lifeless', 'mindless', 
													'nameless', 'needless', 
													'odorless', 'painless', 
													'pitiless', 'seamless', 
													'selfless', 'reckless', 
													'restless', 'ruthless', 
													'seedless', 'spotless', 
													'tactless', 'timeless', 
													'tireless', 'useless', 
													'wingless', 'wireless', 
													'wordless',</span></td>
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