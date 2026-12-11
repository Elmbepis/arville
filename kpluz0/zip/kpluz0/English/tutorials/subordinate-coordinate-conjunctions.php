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
								<table border="0" width="94%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Using Conjunctions</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	A 
																	conjunction 
																	is a part of 
																	speech that 
																	is used to 
																	connect 
																	words, 
																	phrases, 
																	clauses, or 
																	sentences.<br>
																	<br>
																	There are 
																	several 
																	types of 
																	conjunctions 
																	but the two 
																	most 
																	commonly 
																	used types 
																	of 
																	conjunctions 
																	are the 
																	coordinating 
																	and the 
																	subordinating 
																	conjunctions.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Coordinating 
																	Conjunctions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Coordinating 
																	conjunctions 
																	are 
																	conjunctions 
																	that join 
																	two or more 
																	words, 
																	phrases, or 
																	clauses that 
																	are of equal 
																	grammatical 
																	importance. 
																	They are 
																	also called 
																	coordinators.<br>
																	<br>
																	Among all 
																	types of 
																	conjunctions, 
																	coordinators 
																	are probably 
																	the most 
																	commonly 
																	used. 
																	Coordinators 
																	are 
																	generally 
																	placed 
																	between the 
																	words or 
																	groups of 
																	words that 
																	they link 
																	together, 
																	not at the 
																	beginning or 
																	at the end.<br>
																	<br>
																	The seven 
																	coordinating 
																	conjunctions 
																	are for, 
																	and, nor, 
																	but, or, 
																	yet, and so. 
																	They are 
																	easy to 
																	remember 
																	because 
																	their first 
																	letters 
																	spell the 
																	mnemonic 
																	acronym 'FANBOYS'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>For<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'For' is 
																	used to 
																	express a 
																	reason, 
																	cause, or 
																	purpose. Its 
																	function is 
																	similar to 
																	the word 
																	'because'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Peter drank 
																	three 
																	glasses of 
																	water, for 
																	he was very 
																	thirsty.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'for' 
																	was used to 
																	give the 
																	reason why 
																	Peter drank 
																	a lot of 
																	water.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>And<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'And' is 
																	used to 
																	connect two 
																	or more 
																	items that 
																	need to go 
																	together.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Hilda went 
																	to the 
																	market to 
																	buy some 
																	fruits
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	and</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	vegetables.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'and' 
																	was used to 
																	connect the 
																	items that 
																	Hilda would 
																	buy in the 
																	market: 
																	fruits and 
																	vegetables.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#0000CC">
																	Nor</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	'Nor' is 
																	used to pair 
																	two negative 
																	items.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	He did not 
																	return my 
																	calls,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	nor</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	did he 
																	respond to 
																	any of my 
																	text 
																	messages.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'nor' 
																	was used to 
																	connect two 
																	negative 
																	items: not 
																	returning 
																	calls and 
																	not 
																	responding 
																	to text 
																	messages.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>But</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	'But' is 
																	used to show 
																	contrast or 
																	exception.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Larry is an 
																	intelligent 
																	kid,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	but</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	he doesn't 
																	study his 
																	lessons 
																	regularly.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'but' 
																	was used to 
																	show the 
																	contrast 
																	between 
																	Larry's 
																	intelligence 
																	and his lack 
																	of diligence 
																	to study.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Or</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	'Or' is used 
																	to show two 
																	or more 
																	choices or 
																	options.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Mr. Torres 
																	may either 
																	cook dinner
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	or</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	just go to 
																	the 
																	restaurant.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'or' 
																	was used to 
																	show the two 
																	options that 
																	Mr. Torres 
																	has.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#0000CC">
																	Yet</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	'Yet', like 
																	'but', is 
																	also used to 
																	show 
																	contrast.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Cynthia 
																	isn't rich,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	yet</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	she gives 
																	generous 
																	donations to 
																	charities.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'yet' 
																	was used to 
																	show the 
																	contrast 
																	between 
																	Cynthia's 
																	limited 
																	funds and 
																	her 
																	generosity.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>So</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	'So' is used 
																	to show 
																	consequence.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Gary 
																	admitted his 
																	mistake and 
																	apologized,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	so</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	he was 
																	forgiven.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'so' 
																	was used to 
																	show the 
																	consequence 
																	of Gary's 
																	apology: 
																	forgiveness.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Subordinating 
																	Conjunctions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Subordinating 
																	conjunctions, 
																	which are 
																	also called 
																	subordinators, 
																	are 
																	conjunctions 
																	that join 
																	dependent 
																	clauses to 
																	independent 
																	clauses.<br>
																	<br>
																	A clause is 
																	independent 
																	if it can 
																	stand alone 
																	as a 
																	sentence. On 
																	the other 
																	hand, a 
																	dependent 
																	clause is 
																	not a 
																	complete 
																	sentence.<br>
																	<br>
																	Here's an 
																	example of 
																	an 
																	independent 
																	clause:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Charlie 
																	didn't go to 
																	school 
																	today.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's an 
																	example of a 
																	dependent 
																	clause:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	because he 
																	is sick<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We can join 
																	them 
																	together to 
																	form a 
																	single 
																	sentence:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Charlie 
																	didn't go to 
																	school today
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	because</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	he is sick.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'because' 
																	serves as a 
																	subordinating 
																	conjunction.<br>
																	<br>
																	The table 
																	below shows 
																	a list of 
																	common 
																	subordinators.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Common 
																	Subordinating 
																	Conjunctions</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													if</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													once</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													though</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													since</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													after</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													before</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													as</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													so that</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													while</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													as soon as</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													even if</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													because</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													until</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													unless</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													as if</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													although</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wherever</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													when</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													whether</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													now that</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													no matter how</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													as far as</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													in that</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													provided that</span></td>
												</tr>
												<tr>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													even though</span></td>
													<td align="center" width="42%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													in case</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Below are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	subordinating 
																	conjunctions.<br>
																	<br>
																	1. You'll 
																	have more 
																	opportunities 
																	to succeed 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	if</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you 
																	finish your 
																	studies.<br>
																	<br>
																	2. Laura 
																	worked in 
																	the garden 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	even though</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	it was 
																	raining.<br>
																	<br>
																	3. </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Although</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	he woke up 
																	late, Jimmy 
																	still 
																	managed to 
																	arrive on 
																	time.<br>
																	<br>
																	4. I will 
																	play the 
																	piano </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	while</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you're 
																	dancing.<br>
																	<br>
																	5. You can 
																	sell your 
																	painting 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	after</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you 
																	finish it.<br>
																	<br>
																	6. The 
																	students 
																	decided to 
																	go hiking 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	rather than</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	swimming.<br>
																	<br>
																	7. Edmund 
																	didn't stop 
																	working on 
																	his project 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	until</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	it was 
																	perfect.<br>
																	<br>
																	8. The 
																	company 
																	won't 
																	deliver the 
																	item </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	unless</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you've paid 
																	for it in 
																	full.<br>
																	<br>
																	9. </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Since</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	tomorrow is 
																	a holiday, 
																	they can 
																	take the 
																	kids to the 
																	zoo.<br>
																	<br>
																	10. The 
																	hyena cubs 
																	went out of 
																	hiding </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as 
																	soon as</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	the 
																	lion left.<br>
																	<br>
																	Note that 
																	when the 
																	dependent 
																	clause comes 
																	before the 
																	independent 
																	clause, we 
																	need to put 
																	a comma 
																	between the 
																	two.</font></p>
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