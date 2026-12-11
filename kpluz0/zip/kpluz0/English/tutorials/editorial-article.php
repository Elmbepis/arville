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
										Writing an<br>
										Editorial Article</font></span><div align="center">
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
																	An editorial 
																	is a 
																	newspaper 
																	article that 
																	expresses 
																	the opinion 
																	of the 
																	newspaper on 
																	an issue. It 
																	is usually 
																	written by 
																	the 
																	newspaper's 
																	editor.<br>
																	<br>
																	Editorials 
																	are written 
																	to influence 
																	public 
																	opinion, or 
																	even 
																	convince 
																	people to 
																	take action 
																	on an issue. 
																	They could 
																	be about any 
																	topic, but 
																	they often 
																	tackle 
																	issues that 
																	affect our 
																	society.<br>
																	<br>
																	Editorials 
																	are found on 
																	a dedicated 
																	page of the 
																	newspaper 
																	called the 
																	editorial 
																	page.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Types of 
																	Editorial 
																	Writing<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Editorials 
																	may be 
																	classified 
																	into four 
																	major types 
																	based on 
																	their 
																	purpose or 
																	function:<br>
																	<br>
																	1. Editorial 
																	of 
																	Information<br>
																	2. Editorial 
																	of 
																	Persuasion<br>
																	3. Editorial 
																	of Criticism<br>
																	4. Editorial 
																	of Praise<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>1. 
																	Editorial of 
																	Information<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An editorial 
																	of 
																	information 
																	is written 
																	to explain 
																	or provide 
																	information 
																	about a news 
																	story. It 
																	takes a 
																	complex 
																	issue and 
																	analyzes it 
																	to make it 
																	easier for 
																	the reader 
																	to 
																	understand.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	2. Editorial 
																	of Criticism<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An editorial 
																	of criticism 
																	is written 
																	to criticize 
																	a decision 
																	or action of 
																	a group or 
																	individual. 
																	Although its 
																	prime 
																	purpose is 
																	to expose a 
																	problem, the 
																	criticism is 
																	done in a 
																	constructive 
																	manner. It 
																	may also 
																	provide 
																	solutions to 
																	the problem 
																	identified.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>3. 
																	Editorial of 
																	Persuasion<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An editorial 
																	of 
																	persuasion 
																	is written 
																	to persuade 
																	or convince 
																	the reader 
																	to support 
																	the opinion 
																	expressed 
																	with 
																	positive 
																	action. For 
																	the 
																	persuasion 
																	to be 
																	effective, 
																	the opinion 
																	must be 
																	supported 
																	with facts 
																	and 
																	reasoning. 
																	Political 
																	endorsements 
																	are a common 
																	example of 
																	editorials 
																	of 
																	persuasion.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>4. 
																	Editorial of 
																	Praise<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An editorial 
																	of praise is 
																	written to 
																	show 
																	appreciation 
																	for 
																	something 
																	well done. 
																	An example 
																	of this is 
																	an editorial 
																	that 
																	commends a 
																	government 
																	official for 
																	successful 
																	implementation 
																	of an 
																	important 
																	program.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Steps for 
																	Writing an 
																	Editorial<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>1. Choose 
																	a topic.<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Pick an 
																	important 
																	and 
																	interesting 
																	topic for 
																	your 
																	editorial. 
																	Choosing the 
																	right topic 
																	is essential 
																	to writing a 
																	good 
																	editorial, 
																	so choose 
																	wisely. Your 
																	topic alone 
																	should 
																	already grab 
																	your 
																	readers' 
																	attention.<br>
																	<br>
																	A good topic 
																	is one that 
																	deals with a 
																	current 
																	issue in 
																	society, 
																	especially 
																	if people 
																	are already 
																	talking 
																	about it. 
																	Also, you 
																	must have 
																	access to 
																	information 
																	about the 
																	issue so you 
																	can build 
																	your case.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>2. Form 
																	your 
																	opinion.<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Once you've 
																	chosen the 
																	topic for 
																	your 
																	editorial, 
																	you need to 
																	form your 
																	own opinion 
																	about the 
																	issue. 
																	Decide if 
																	you are for 
																	or against 
																	it. You must 
																	pick a side 
																	because an 
																	editorial 
																	must make a 
																	clear stand.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>3. 
																	Outline Your 
																	Editorial<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A good 
																	editorial 
																	requires 
																	ample 
																	evidence to 
																	support its 
																	arguments. 
																	This means 
																	you need to 
																	put facts 
																	and data in 
																	your 
																	editorial to 
																	prove your 
																	opinion.<br>
																	<br>
																	To avoid 
																	forgetting 
																	the 
																	important 
																	details that 
																	you need for 
																	your 
																	editorial, 
																	you should 
																	write an 
																	outline, 
																	which is 
																	just an 
																	ordered list 
																	of the main 
																	points of 
																	your 
																	editorial.<br>
																	<br>
																	An outline 
																	allows you 
																	to plan your 
																	writing and 
																	organize 
																	your ideas 
																	so that you 
																	won't leave 
																	anything 
																	out. 
																	Remember 
																	though that 
																	your outline 
																	is just a 
																	guide for 
																	your writing 
																	so you could 
																	change or 
																	improve it 
																	as you go 
																	along.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#CC0000">
																	4. Gather 
																	Evidence.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	To be able 
																	to write a 
																	credible and 
																	convincing 
																	editorial, 
																	you need to 
																	gather as 
																	much 
																	evidence as 
																	possible to 
																	support your 
																	claims.<br>
																	<br>
																	Evidence 
																	includes 
																	facts, data, 
																	and other 
																	relevant 
																	pieces of 
																	information. 
																	In other 
																	words, you 
																	need to do a 
																	lot of 
																	research to 
																	come up with 
																	an effective 
																	editorial.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>5. Write 
																	your 
																	editorial.<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you 
																	diligently 
																	followed 
																	steps 1 to 
																	4, you 
																	shouldn't 
																	have a hard 
																	time writing 
																	your 
																	editorial. 
																	An editorial 
																	shouldn't be 
																	long; it's 
																	typically 
																	less than 
																	500 words. 
																	Also, don't 
																	write it in 
																	the first 
																	person 
																	(never use 
																	'I' as a 
																	subject).<br>
																	<br>
																	Below is the 
																	basic order 
																	of steps 
																	that many 
																	writers use 
																	for writing 
																	editorials.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. State 
																	your 
																	opinion.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Start your 
																	editorial by 
																	providing 
																	information 
																	about the 
																	issue at 
																	hand, 
																	including 
																	the 5 W's 
																	and 1 H 
																	(what, who, 
																	when, where, 
																	why, and 
																	how) of the 
																	situation. 
																	Explain also 
																	why 
																	addressing 
																	the issue is 
																	important.<br>
																	<br>
																	State your 
																	opinion 
																	about the 
																	issue in the 
																	form of a 
																	thesis 
																	statement. A 
																	thesis 
																	statement is 
																	a single 
																	sentence 
																	that 
																	expresses 
																	the main 
																	idea of a 
																	piece of 
																	writing 
																	(your 
																	editorial, 
																	in this 
																	case).<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. Present 
																	the 
																	opposition.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Step 2 is 
																	all about 
																	presenting 
																	the 
																	opposition. 
																	This means 
																	explaining 
																	the 
																	viewpoint 
																	that 
																	contradicts 
																	your 
																	opinion.<br>
																	<br>
																	This step 
																	lets you 
																	show that 
																	you are 
																	against an 
																	opposition 
																	that isn't 
																	weak. 
																	Provide 
																	strong 
																	arguments 
																	and evidence 
																	that support 
																	the opposite 
																	viewpoint.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. Refute 
																	(reject) the 
																	opposition.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Once you've 
																	presented 
																	the 
																	opposition, 
																	you need to 
																	refute it 
																	directly. 
																	You can do 
																	this by 
																	using facts, 
																	data, 
																	quotations, 
																	logic, and 
																	other pieces 
																	of evidence 
																	to break the 
																	opposing 
																	view apart.<br>
																	<br>
																	Note that 
																	before 
																	totally 
																	destroying 
																	the opposing 
																	view, you 
																	need to 
																	concede a 
																	valid point 
																	to it. 
																	Conceding a 
																	point to the 
																	opposition 
																	will make it 
																	appear that 
																	you leave no 
																	stones 
																	unturned and 
																	are, 
																	therefore, 
																	credible.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4. Support 
																	your 
																	opinion.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	After 
																	refuting the 
																	opposing 
																	view, you 
																	now need to 
																	support your 
																	own opinion.<br>
																	<br>
																	To do this, 
																	you need to 
																	enumerate 
																	reasons or 
																	arguments 
																	that defend 
																	your 
																	position. As 
																	usual, these 
																	arguments 
																	must be 
																	backed by 
																	solid 
																	evidence.<br>
																	<br>
																	Enumerate 
																	your 
																	arguments in 
																	order of 
																	increasing 
																	strength. 
																	Thus, you 
																	must present 
																	your 
																	strongest 
																	argument 
																	last.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	5. Offer 
																	solutions.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Give 
																	realistic 
																	solutions to 
																	the problem 
																	at hand 
																	while 
																	motivating 
																	your readers 
																	to think 
																	critically. 
																	Challenge 
																	them to 
																	respond 
																	positively.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	6. Conclude 
																	your 
																	editorial.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Summarize 
																	all the 
																	points 
																	you've made 
																	before 
																	ending your 
																	editorial. 
																	Finally, 
																	conclude 
																	your 
																	editorial 
																	with a final 
																	punch that 
																	basically 
																	restates the 
																	thesis 
																	statement at 
																	the 
																	beginning of 
																	your 
																	editorial.</font></p>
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