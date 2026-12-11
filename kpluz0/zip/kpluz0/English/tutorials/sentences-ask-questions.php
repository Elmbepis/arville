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
<title>Forming Sentences to Ask Questions - EnglishPluz.com</title>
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
										Forming Sentences<br>
										to Ask Questions</font></span><div align="center">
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
																	We've 
																	learned in 
																	previous 
																	lessons how 
																	to construct 
																	sentences to 
																	ask 
																	permission 
																	and make 
																	requests. In 
																	this lesson, 
																	we will 
																	learn how to 
																	construct 
																	sentences to 
																	ask 
																	questions.<br>
																	<br>
																	There are 
																	several 
																	different 
																	ways to ask 
																	a question. 
																	In fact, we 
																	can classify 
																	questions 
																	into three 
																	major types: 
																	direct, 
																	indirect, 
																	and tag 
																	questions. 
																	Let's 
																	explore each 
																	one of them.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Direct 
																	Questions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A direct 
																	question is 
																	one that 
																	asks for an 
																	answer in a 
																	straightforward 
																	manner. It 
																	always ends 
																	with 
																	question 
																	mark.<br>
																	<br>
																	Most 
																	interrogative 
																	sentences 
																	that we hear 
																	are direct 
																	questions. 
																	&quot;What is 
																	your name?&quot; 
																	is an 
																	example of a 
																	direct 
																	question.<br>
																	<br>
																	Direct 
																	questions 
																	may further 
																	be 
																	classified 
																	into three 
																	types: 5W 
																	and H 
																	questions, 
																	Yes/No 
																	questions, 
																	and 
																	alternative 
																	questions.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>5W and H 
																	Questions<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	5W and H 
																	questions 
																	are direct 
																	questions 
																	that start 
																	with any of 
																	these words: 
																	'who', 
																	'what', 
																	'where', 
																	'when', 
																	'why', and 
																	'how'. We 
																	are familiar 
																	with 5W and 
																	H questions 
																	because we 
																	use them a 
																	lot. Below 
																	are examples 
																	of 5W and H 
																	questions:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Who</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	brought this 
																	bag of 
																	candies 
																	here?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	What</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	is the name 
																	of our new 
																	science 
																	teacher?<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Where</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	did Emily 
																	hide the 
																	keys?<br>
																	<br>
																	4.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	When</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	will we 
																	visit Jerry 
																	at the 
																	hospital?<br>
																	<br>
																	5.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Why</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	are you in a 
																	bad mood 
																	today?<br>
																	<br>
																	6.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	How</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	did they 
																	finish their 
																	project on 
																	time?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Yes/No 
																	Questions<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Yes/No 
																	questions 
																	are 
																	questions 
																	that we 
																	answer with 
																	a 'yes' or 
																	'no'. They 
																	generally 
																	start with 
																	either a 
																	helping or a 
																	linking verb 
																	followed by 
																	the subject. 
																	If the 
																	question 
																	starts with 
																	a helping 
																	verb, the 
																	subject is 
																	followed by 
																	the main 
																	verb.<br>
																	<br>
																	Below are 
																	examples of 
																	direct 
																	yes/no 
																	questions, 
																	with the 
																	helping and 
																	linking 
																	verbs in red 
																	and the 
																	subjects in 
																	green.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Are</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#006400">
																	you</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	afraid of 
																	ghosts?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Is</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#006400">
																	Roger</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	writing a 
																	new book?<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Did</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#006400">
																	they</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	find the 
																	missing 
																	book?<br>
																	<br>
																	4.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Have</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#006400">
																	you</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	met Gerald's 
																	sister?</font><font face="Arial" style="font-size: 16pt" color="#800080"><br>
																	<br>
																	5.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#006400">
																	Danny</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	fix our car 
																	without 
																	tools?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Note that 
																	not all 
																	yes/no 
																	questions 
																	are direct. 
																	As we will 
																	later learn, 
																	tag 
																	questions 
																	and certain 
																	types of 
																	indirect 
																	questions 
																	are also 
																	answerable 
																	by 'yes' or 
																	'no'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>
																	Alternative 
																	Questions<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Alternative 
																	questions 
																	are 
																	questions 
																	that offer 
																	two or more 
																	possible 
																	answers, 
																	from which 
																	the 
																	respondent 
																	picks his or 
																	her answer. 
																	The choices 
																	are 
																	separated by 
																	the word 
																	'or'.<br>
																	<br>
																	Below are 
																	examples of 
																	alternative 
																	questions, 
																	with the 
																	choices 
																	shown in 
																	red.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. Is he
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	a mechanic</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	or
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	a driver</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	2. Are you 
																	going to 
																	order
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	the chicken</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	or
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	the beef</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	3. Will Paul 
																	buy
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	a new car</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	or
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	an old one</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	4. Would 
																	they be
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	joining us</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	at the party 
																	or
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	not</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Indirect 
																	Questions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Indirect 
																	questions 
																	are 
																	questions 
																	that use a 
																	phrase to 
																	introduce 
																	the actual 
																	question. 
																	The purpose 
																	of this 
																	introductory 
																	phrase is to 
																	make the 
																	question 
																	more polite 
																	and formal.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Do you know</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	why Gina 
																	left the 
																	party early?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The indirect 
																	question 
																	above uses 
																	the 
																	introductory 
																	phrase 'do 
																	you know' to 
																	sound more 
																	polite than 
																	the direct 
																	question,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	&quot;Why did 
																	Gina leave 
																	the party 
																	early?&quot;</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Below are 
																	examples of 
																	indirect 
																	questions, 
																	with the 
																	introductory 
																	phrases 
																	shown in 
																	red.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could you 
																	tell me</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	where the 
																	train 
																	station is?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May I know</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	who gave you 
																	the 
																	permission 
																	to go 
																	outside?<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Do you have 
																	any idea</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	why the 
																	mayor 
																	cancelled 
																	our meeting?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Indirect 
																	questions 
																	are not 
																	necessarily 
																	interrogative 
																	sentences. 
																	We may embed 
																	the actual 
																	question 
																	inside a 
																	declarative 
																	sentence by 
																	using 
																	introductory 
																	phrases such 
																	as 'I would 
																	like to 
																	know'.<br>
																	<br>
																	Below are 
																	examples of 
																	declarative 
																	sentences 
																	that serve 
																	as an 
																	indirect 
																	question 
																	seeking an 
																	answer.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I would like 
																	to know</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	how much 
																	this shirt 
																	costs.<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I was 
																	wondering</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	why you went 
																	fishing 
																	without me.<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I don't know</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	how you 
																	could do 
																	this to our 
																	friends.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Tag 
																	Questions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A tag 
																	question is 
																	a 
																	declarative 
																	sentence 
																	that has 
																	been turned 
																	into an 
																	interrogative 
																	one by 
																	having a 
																	small 
																	question 
																	(called a 
																	tag) 
																	attached at 
																	its end. 
																	Let's look 
																	at an 
																	example.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Elmo is mad,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	isn't he</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the tag 
																	question 
																	above, the 
																	phrase isn't 
																	he is the 
																	tag. Here 
																	are the 
																	rules for 
																	forming the 
																	tags of tag 
																	questions:<br>
																	<br>
																	1. Tags must 
																	always have 
																	a helping 
																	verb, which 
																	should be 
																	the same as 
																	that of the 
																	main 
																	sentence. If 
																	main 
																	sentence has 
																	no helping 
																	verb, then 
																	the tag's 
																	helping verb 
																	should be 
																	'do'.<br>
																	<br>
																	2. If the 
																	main 
																	sentence's 
																	helping verb 
																	is 
																	affirmative, 
																	then the 
																	tag's 
																	helping verb 
																	should be 
																	negative. If 
																	the main 
																	sentence's 
																	helping verb 
																	is negative, 
																	then the 
																	tag's 
																	helping verb 
																	should be 
																	affirmative.<br>
																	<br>
																	Below are 
																	more 
																	examples of 
																	tag 
																	questions, 
																	with the 
																	tags shown 
																	in red.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. You are 
																	afraid of 
																	snakes and 
																	spiders,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	aren't you</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	2. Johnny 
																	won't be 
																	late,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	will he</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	3. Your 
																	friends 
																	didn't leave 
																	you,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	did they</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	4. Mrs. Chua 
																	likes 
																	apples,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	doesn't she</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
																	<br>
																	5. We should 
																	clean up 
																	this mess,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	shouldn't we</font><font face="Arial" style="font-size: 16pt" color="#800080">?</font></p>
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