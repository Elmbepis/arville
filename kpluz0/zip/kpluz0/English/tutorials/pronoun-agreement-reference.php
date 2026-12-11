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
										Pronoun Agreement and Reference</font></span>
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
																	A pronoun is 
																	a word used 
																	to take the 
																	place of a 
																	noun. The 
																	noun or 
																	nouns that a 
																	pronoun 
																	replaces are 
																	called its 
																	antecedents.<br>
																	<br>
																	When using a 
																	pronoun in a 
																	sentence, we 
																	must make 
																	sure that 
																	the pronouns 
																	we use match 
																	their 
																	antecedents 
																	in terms of 
																	number, 
																	gender, and 
																	case. This 
																	is called
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	pronoun 
																	agreement.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	We must also 
																	ensure 
																	proper 
																	pronoun 
																	reference. 
																	This means 
																	that our 
																	sentence 
																	must clearly 
																	show the 
																	antecedent(s) 
																	referred to 
																	by each 
																	pronoun.<br>
																	<br>
																	In this 
																	lesson, we 
																	will explore 
																	the basic 
																	rules of 
																	pronoun 
																	agreement 
																	and 
																	reference.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Pronoun 
																	Agreement<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Pronouns 
																	must always 
																	agree with 
																	their 
																	antecedents 
																	in terms of 
																	number, 
																	gender, and 
																	case.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Agreement 
																	in Number<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Singular 
																	pronouns 
																	must be used 
																	to take the 
																	place of 
																	singular 
																	nouns.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My brother 
																	was hungry 
																	so
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	he</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	ate a 
																	sandwich.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, we 
																	used a 
																	singular 
																	pronoun, 
																	'he', to 
																	take the 
																	place of a 
																	singular 
																	noun, 
																	'brother'. 
																	Note that 
																	'brother' is 
																	a male noun, 
																	so we used 
																	'he' instead 
																	of 'she' or 
																	'it'.<br>
																	<br>
																	Similarly, 
																	plural 
																	pronouns 
																	must be used 
																	to take the 
																	place of 
																	plural 
																	nouns.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The 
																	teenagers 
																	fell asleep 
																	before
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	they</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	reached the 
																	beach.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, we 
																	used a 
																	plural 
																	pronoun, 
																	'they', to 
																	take the 
																	place of the 
																	plural noun 
																	'teenagers'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Agreement 
																	in Gender<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Pronouns 
																	must also 
																	match their 
																	antecedents 
																	in gender.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My uncle 
																	sold his 
																	house before
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	he</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	moved to 
																	Canada.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, we 
																	used a male 
																	pronoun, 
																	'he', to 
																	take the 
																	place of a 
																	male noun, 
																	'uncle'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The old nun 
																	looked tired 
																	but
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	she</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	didn't stop 
																	feeding the 
																	refugees.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, we 
																	used a 
																	female 
																	pronoun, 
																	'she', to 
																	take the 
																	place of 
																	'nun', a 
																	female noun.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Agreement 
																	in Case<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Pronoun have 
																	four basic 
																	forms or 
																	cases: 
																	subjective, 
																	objective, 
																	possessive, 
																	and 
																	reflexive. 
																	The case 
																	that a 
																	pronoun 
																	takes 
																	depends on 
																	the 
																	pronoun's 
																	function in 
																	the 
																	sentence.<br>
																	<br>
																	Let's take a 
																	look at 
																	examples of 
																	different 
																	pronoun 
																	cases to see 
																	how they are 
																	used.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My 
																	grandmother 
																	saw my 
																	tablet 
																	computer.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	She</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	was amazed.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The pronoun 
																	'she' in the 
																	second 
																	sentence 
																	above is 
																	subjective 
																	because it 
																	is acting as 
																	a subject.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I noticed 
																	that my 
																	grandmother 
																	liked my 
																	tablet. I 
																	decided to 
																	give
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	it</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	to
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	her</font><font face="Arial" style="font-size: 16pt" color="#800080">.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The pronouns 
																	'it' and 
																	'her' in the 
																	second 
																	sentence 
																	above are 
																	objective 
																	because they 
																	are acting 
																	as objects.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My tablet 
																	computer is 
																	now
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	hers.</font><font face="Arial" style="font-size: 16pt" color="#800080"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	pronoun 
																	'hers' is 
																	possessive 
																	because it 
																	shows 
																	ownership.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My 
																	grandmother 
																	now uses the 
																	tablet 
																	computer
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	herself.</font><font face="Arial" style="font-size: 16pt" color="#800080"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	pronoun 
																	'herself' is 
																	reflexive 
																	because the 
																	noun it 
																	refers to is 
																	both the 
																	subject and 
																	the object 
																	of the 
																	sentence.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Pronoun 
																	Reference<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Pronoun 
																	reference 
																	means 
																	associating 
																	the pronoun 
																	clearly with 
																	its 
																	antecedent(s).<br>
																	<br>
																	If a 
																	sentence has 
																	a pronoun 
																	reference 
																	problem, the 
																	reader 
																	wouldn't be 
																	able to tell 
																	exactly 
																	which noun 
																	is being 
																	referred to 
																	by the 
																	pronoun. 
																	Let's look 
																	at some 
																	common 
																	causes of 
																	pronoun 
																	reference 
																	problems.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Too Many 
																	Possible 
																	Antecedents<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, a 
																	sentence 
																	mentions 
																	several 
																	nouns before 
																	using the 
																	pronoun. 
																	This can 
																	confuse the 
																	reader as to 
																	which of 
																	these nouns 
																	is the real 
																	antecedent 
																	of the 
																	pronoun.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Allan took 
																	the laptop 
																	out of the 
																	bag and 
																	handed
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	it</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	to Heidi.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, it is 
																	not clear 
																	whether the 
																	pronoun 'it' 
																	refers to 
																	the laptop 
																	or the bag. 
																	To avoid 
																	this 
																	ambiguity, 
																	the sentence 
																	may be 
																	rewritten 
																	this way:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Allan took 
																	the laptop 
																	out of the 
																	bag and 
																	handed the 
																	laptop to 
																	Heidi.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's 
																	another 
																	example of 
																	an unclear 
																	pronoun 
																	reference 
																	because of 
																	two 
																	antecedents.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Rita said 
																	that Thelma 
																	went to the 
																	mall, so I 
																	just thanked
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	her</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	via text.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	It's not 
																	clear in the 
																	sentence 
																	above 
																	whether 
																	'her' refers 
																	to Rita or 
																	Thelma. It's 
																	better to 
																	write the 
																	sentence 
																	this way:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Rita said 
																	that Thelma 
																	went to the 
																	mall, so I 
																	just thanked 
																	Thelma via 
																	text.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Hidden 
																	Antecedents<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, a 
																	sentence 
																	contains a 
																	pronoun that 
																	refers to a 
																	noun that's 
																	hidden. This 
																	often 
																	happens when 
																	the noun 
																	acts as an 
																	adjective of 
																	another 
																	noun.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	When Myrna 
																	opened the 
																	ice cream 
																	container, 
																	she 
																	discovered 
																	that
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	it</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	was melted.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	pronoun 'it' 
																	is supposed 
																	to refer to 
																	ice cream, 
																	which is not 
																	used as a 
																	noun in the 
																	sentence. 
																	The noun in 
																	the sentence 
																	is the ice 
																	cream 
																	container, 
																	which 
																	doesn't 
																	melt. Here's 
																	one of the 
																	many ways to 
																	improve this 
																	sentence:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	When Myrna 
																	opened the 
																	container, 
																	she 
																	discovered 
																	that the ice 
																	cream in it 
																	was melted.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Absence 
																	of 
																	Antecedents<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, a 
																	sentence 
																	contains a 
																	pronoun but 
																	does not 
																	have any 
																	antecedent.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Jerry called 
																	the police 
																	station, but 
																	they
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	did</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	not answer.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, there 
																	is no 
																	antecedent 
																	for the 
																	pronoun 
																	'they'. You 
																	may correct 
																	this 
																	sentence 
																	this way:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Jerry called 
																	the police 
																	station, but 
																	nobody 
																	answered.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, 
																	'nobody' is 
																	an 
																	indefinite 
																	pronoun and 
																	therefore 
																	doesn't 
																	require an 
																	antecedent. 
																	Other 
																	indefinite 
																	pronouns 
																	that don't 
																	need an 
																	antecedent 
																	include 
																	'nothing', 
																	'everybody', 
																	'everything', 
																	'somebody', 
																	'something', 
																	'anybody', 
																	and 
																	'anything'.</font></p>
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