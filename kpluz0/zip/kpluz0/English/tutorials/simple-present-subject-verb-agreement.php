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
<title>Simple Present Tense Subject-Verb Agreement - EnglishPluz.com</title>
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
										Simple Present Tense<br>
										Subject-Verb Agreement</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Subjects and 
																	verbs must 
																	agree with 
																	one another 
																	in number 
																	(singular or 
																	plural). 
																	Thus, 
																	singular 
																	subjects 
																	must have 
																	singular 
																	verbs while 
																	plural 
																	subjects 
																	must have 
																	plural 
																	verbs.<br>
																	<br>
																	In this 
																	lesson, we 
																	will take a 
																	look at the 
																	rules of 
																	simple 
																	present 
																	tense 
																	subject-verb 
																	agreement.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Simple 
																	Present 
																	Tense 
																	Subject-Verb 
																	Agreement 
																	Rules<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The basic 
																	rule that 
																	always holds 
																	true is that 
																	a singular 
																	subject must 
																	take a 
																	singular 
																	verb while a 
																	plural 
																	subject must 
																	take a 
																	plural verb.<br>
																	<br>
																	In the 
																	simple 
																	third-person 
																	present 
																	tense, verbs 
																	for plural 
																	subjects are 
																	the same as 
																	the basic 
																	form.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Our
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	dogs</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	bark</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	at passing 
																	cars.<br>
																	<br>
																	The sentence 
																	above has a 
																	plural 
																	subject 
																	(dogs) so it 
																	takes a 
																	plural verb 
																	(bark). The 
																	verb 'bark' 
																	is in its 
																	basic form 
																	with no 's' 
																	added to its 
																	end.<br>
																	<br>
																	Verbs for 
																	singular 
																	subjects are 
																	formed by 
																	adding 's' 
																	or 'es' at 
																	the end of 
																	the basic 
																	form.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	My
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	sister</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	walks</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	to school 
																	every day.<br>
																	<br>
																	The sentence 
																	above has a 
																	singular 
																	subject 
																	(sister) so 
																	it takes a 
																	singular 
																	verb 
																	(walks). The 
																	verb 'walks' 
																	was formed 
																	by adding 
																	's' to the 
																	basic verb 
																	'walk'.<br>
																	<br>
																	In the 
																	simple 
																	first- and 
																	second-person 
																	present 
																	tense, both 
																	singular and 
																	plural 
																	subjects 
																	take verbs 
																	in their 
																	basic form.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	I</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	always
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	eat</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	bread in 
																	school 
																	because
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	we</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	only
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	eat</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	rice at 
																	home.<br>
																	<br>
																	The sentence 
																	above shows 
																	that a 
																	first-person 
																	subject 
																	takes the 
																	basic form 
																	of the verb 
																	('eat' with 
																	no 's'), 
																	whether it's 
																	singular (I) 
																	or plural 
																	(we).<br>
																	<br>
																	Sometimes, 
																	finding the 
																	subject or 
																	determining 
																	whether it's 
																	singular or 
																	plural is 
																	not easy. 
																	Below are 
																	some 
																	subject-verb 
																	agreement 
																	rules that 
																	will help us 
																	avoid such 
																	problems.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#CC0000">
																	<u>Rule # 1<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A phrase or 
																	clause 
																	between the 
																	subject and 
																	the verb 
																	does not 
																	change the 
																	grammatical 
																	number of 
																	the subject.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	A
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	group</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of young 
																	students
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	goes</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	there every 
																	night.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject is 
																	the word 
																	'group', 
																	which 
																	remains 
																	singular 
																	even if it 
																	refers to a 
																	number of 
																	young 
																	students.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	players</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	who made it 
																	to that 
																	basketball 
																	team
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	are</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	really 
																	lucky.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject is 
																	the word 
																	'players' 
																	and not 
																	'team'. 
																	'Players' is 
																	plural so it 
																	takes a 
																	plural verb 
																	'are', even 
																	if 'team' is 
																	singular.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<b><u>Rule # 
																	2:</u></b> 
																	Indefinite 
																	Pronoun 
																	Subjects<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Singular 
																	indefinite 
																	pronouns 
																	that serve 
																	as a subject 
																	take 
																	singular 
																	verbs. 
																	Examples of 
																	such 
																	pronouns 
																	include: 
																	'each', 
																	'either', 
																	'anyone', 
																	'anybody', 
																	'anything', 
																	'nobody', 
																	'everyone', 
																	'everybody', 
																	'everything'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Everybody</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	thinks</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	that this is 
																	not a good 
																	idea.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject is 
																	'everybody', 
																	a singular 
																	indefinite 
																	pronoun, so 
																	it must also 
																	have a 
																	singular 
																	verb, 
																	'thinks'.<br>
																	<br>
																	Plural 
																	indefinite 
																	pronouns 
																	that serve 
																	as a subject 
																	take plural 
																	verbs. 
																	Examples of 
																	such 
																	pronouns 
																	include: 
																	'many', 
																	'few', 
																	'both'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Many</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	want</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	to go abroad 
																	to earn more 
																	money.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject is 
																	'many', a 
																	plural 
																	indefinite 
																	pronoun, so 
																	it must also 
																	have a 
																	plural verb, 
																	'want'.<br>
																	<br>
																	An 
																	indefinite 
																	pronoun that 
																	may either 
																	be singular 
																	or plural 
																	must take a 
																	singular 
																	verb if it 
																	refers to an 
																	uncountable 
																	noun and a 
																	plural verb 
																	if it refers 
																	to a plural 
																	countable 
																	noun. 
																	Examples of 
																	such 
																	pronouns 
																	include: 
																	'any', 
																	'some', 
																	'all', 
																	'most'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Most</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of the cars 
																	in our 
																	neighborhood
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	are</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	old.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'most' is an 
																	indefinite 
																	pronoun used 
																	to refer to 
																	a plural 
																	countable 
																	noun, 
																	'cars', so 
																	it must also 
																	have a 
																	plural verb, 
																	'are'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Some</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of the sugar 
																	that Mr. Tan 
																	bought
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	looks</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	darker in 
																	color.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'some' is an 
																	indefinite 
																	pronoun used 
																	to refer to 
																	an 
																	uncountable 
																	noun, 
																	'sugar', so 
																	it must have 
																	a singular 
																	verb, 
																	'looks'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<b><u>Rule # 
																	3:</u></b> 
																	Compound 
																	Subjects<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Compound 
																	subjects 
																	joined by 
																	the 
																	conjunction 
																	'and' are 
																	always 
																	plural.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	puppy</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	and the
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	kitten</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	are</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	playing 
																	outside.<br>
																	<br>
																	For compound 
																	subjects 
																	joined by 
																	'or' or 
																	'nor', the 
																	verb must 
																	agree with 
																	the subject 
																	nearer to 
																	it.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Neither the
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	manager</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	nor the
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	clerks</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	like</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	his 
																	suggestion.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	verb 'like' 
																	agrees with 
																	the subject 
																	nearer to 
																	it, 
																	'clerks'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<b><u>Rule # 
																	4:</u></b> 
																	Inverted 
																	Subjects<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Inverted 
																	singular 
																	subjects 
																	must take a 
																	singular 
																	verb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Is</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	he</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	the captain 
																	of our 
																	basketball 
																	team?<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	verb 'is' 
																	agrees with 
																	the singular 
																	third-person 
																	subject 
																	'he'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Are</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	you</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	the new 
																	teacher in 
																	our school?<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	verb 'are' 
																	agrees with 
																	the singular 
																	second-person 
																	subject 
																	'you'.<br>
																	<br>
																	Inverted 
																	plural 
																	subjects 
																	must take a 
																	plural verb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	There
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	are</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	four
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	books</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in my bag.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	verb 'are' 
																	agrees with 
																	the plural 
																	subject 
																	'books'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<b><u>Rule # 
																	5:</u></b> 
																	Collective 
																	Subjects</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	As a 
																	subject, a 
																	collective 
																	noun must 
																	take a 
																	singular 
																	verb if it 
																	is acting as 
																	a single 
																	unit.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Our
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	team</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	wins</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	that math 
																	contest 
																	every year.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'team' acts 
																	as one unit 
																	so it takes 
																	the singular 
																	verb 'wins'.<br>
																	<br>
																	A collective 
																	noun must 
																	take a 
																	plural verb 
																	if its 
																	members are 
																	acting 
																	individually.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	That
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	flock</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	fly</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in different 
																	directions 
																	every time a 
																	car drives 
																	by.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	birds in the 
																	flock are 
																	acting 
																	(flying) 
																	individually, 
																	so the 
																	subject 
																	'flock' is 
																	considered 
																	plural and 
																	takes the 
																	plural verb 
																	'fly'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u><b>Rule # 
																	6<br>
																	</b></u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Titles or 
																	names of 
																	individual 
																	things such 
																	as books, 
																	movies, and 
																	countries 
																	are always 
																	considered 
																	singular.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Philippines</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	is</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	the third 
																	largest 
																	English 
																	speaking 
																	country in 
																	the world.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'Philippines' 
																	looks plural 
																	but is 
																	actually 
																	singular, so 
																	it takes the 
																	singular 
																	verb 'is'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<b><u>Rule # 
																	7:</u></b> 
																	Plural Form 
																	Subjects<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Subjects 
																	that are 
																	uncountable, 
																	including 
																	those that 
																	are plural 
																	in form, 
																	take a 
																	singular 
																	verb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	news</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	on TV right 
																	now
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	is</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	really 
																	scary.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'news' is 
																	uncountable, 
																	so it takes 
																	the singular 
																	verb 'is'.<br>
																	<br>
																	Subjects 
																	that are 
																	plural in 
																	form but 
																	used with a 
																	singular 
																	meaning take 
																	a singular 
																	verb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Physics</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	is</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	not 
																	difficult to 
																	understand 
																	if you have 
																	a good 
																	teacher.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'physics' is 
																	plural in 
																	form but has 
																	a singular 
																	meaning, so 
																	it takes the 
																	singular 
																	verb 'is'.<br>
																	<br>
																	Quantities 
																	with plural 
																	units used 
																	in singular 
																	context take 
																	a singular 
																	verb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Example:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Five 
																	kilometers</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	is</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	too far to 
																	walk for me.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	subject 
																	'five 
																	kilometers' 
																	refers to a 
																	single 
																	quantity 
																	(not 
																	individual 
																	kilometers), 
																	so it takes 
																	the singular 
																	verb 'is'.</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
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