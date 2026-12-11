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
										Assessing the Credibility<br>
										of Information Sources</font></span><div align="center">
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
																	As a 
																	student, you 
																	will always 
																	be in need 
																	of sources 
																	of 
																	information 
																	for your 
																	studies. In 
																	this lesson, 
																	we will 
																	learn how to 
																	assess the 
																	credibility 
																	of sources 
																	of 
																	information. 
																	Assessing 
																	the 
																	credibility 
																	of something 
																	means 
																	judging if 
																	you can put 
																	your trust 
																	in it.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Importance 
																	of Using 
																	Credible 
																	Sources of 
																	Information</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In this age 
																	of digital 
																	information, 
																	it's very 
																	easy to fall 
																	victim to 
																	unreliable 
																	sources of 
																	information 
																	that could 
																	give you 
																	inaccurate 
																	or even 
																	false 
																	information.<br>
																	<br>
																	Using even 
																	just a 
																	single piece 
																	of false 
																	information 
																	in your 
																	report or 
																	essay could 
																	make your 
																	readers lose 
																	their trust 
																	in you. 
																	Thus, you 
																	should only 
																	use 
																	information 
																	from 
																	credible 
																	sources.<br>
																	<br>
																	A credible 
																	source is 
																	one that 
																	gives 
																	credible 
																	information, 
																	or 
																	information 
																	that's 
																	convincingly 
																	true, 
																	accurate, 
																	and 
																	reliable.<br>
																	<br>
																	Here are 
																	some reasons 
																	why you 
																	should 
																	always use 
																	credible 
																	sources of 
																	information 
																	when writing 
																	a report, 
																	essay, or 
																	research 
																	paper:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. To Get 
																	Higher 
																	Grades</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Our teachers 
																	give a lot 
																	of weight to 
																	the way we 
																	write essays 
																	and reports. 
																	We therefore 
																	need to show 
																	good writing 
																	skills to 
																	get good 
																	grades.<br>
																	<br>
																	Good writing 
																	requires 
																	that we only 
																	use 
																	meaningful 
																	and credible 
																	information. 
																	Thus, we 
																	need to 
																	learn how to 
																	identify 
																	credible 
																	sources of 
																	information 
																	in order to 
																	produce 
																	written 
																	works that 
																	deserve good 
																	grades.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. To 
																	Attract 
																	Readers</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	People 
																	wouldn't 
																	read 
																	anything 
																	that they 
																	don't trust. 
																	If people 
																	perceive you 
																	as someone 
																	who uses 
																	faulty 
																	information, 
																	they would 
																	avoid 
																	reading your 
																	writings.<br>
																	<br>
																	Being able 
																	to attract 
																	readers is a 
																	useful skill 
																	in any 
																	field. 
																	Attracting 
																	readers 
																	requires 
																	that you 
																	gain 
																	people's 
																	trust first. 
																	To achieve 
																	this, you 
																	should only 
																	use 
																	information 
																	from 
																	credible 
																	sources.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. To 
																	Maintain a 
																	Good 
																	Reputation</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	For now, you 
																	may just be 
																	concerned 
																	with getting 
																	high grades. 
																	In the 
																	future, 
																	however, 
																	you'd also 
																	aim for a 
																	good 
																	academic or 
																	professional 
																	reputation 
																	to advance 
																	your career.<br>
																	<br>
																	The 
																	foundation 
																	of a good 
																	reputation 
																	is integrity 
																	and 
																	trustworthiness. 
																	This starts 
																	with saying 
																	or writing 
																	only 
																	truthful 
																	things. 
																	Again, you 
																	can only 
																	achieve this 
																	through 
																	credible 
																	sources of 
																	information.<br>
																	<br>
																	If you have 
																	a good 
																	reputation, 
																	people may 
																	recognize 
																	you as an 
																	authority in 
																	your own 
																	field. Such 
																	a 
																	recognition 
																	would bring 
																	you lots of 
																	rewards and 
																	privileges 
																	in life.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	How to 
																	Assess the 
																	Credibility 
																	of 
																	Information 
																	Sources</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	We've 
																	established 
																	above that 
																	using 
																	credible 
																	information 
																	is very 
																	important in 
																	writing. As 
																	a general 
																	rule, it is 
																	best to only 
																	use sources 
																	of scholarly 
																	information 
																	for your 
																	writing 
																	assignments.<br>
																	<br>
																	Scholarly 
																	information 
																	refers to 
																	information 
																	produced by 
																	experts on 
																	the topic 
																	and reviewed 
																	by other 
																	experts for 
																	truthfulness 
																	and 
																	accuracy. 
																	Articles 
																	published in 
																	encyclopedias 
																	and 
																	reputable 
																	scientific 
																	journals are 
																	examples of 
																	sources of 
																	scholarly 
																	information.<br>
																	<br>
																	Non-scholarly 
																	information, 
																	on the other 
																	hand, is 
																	information 
																	written 
																	under 
																	ordinary 
																	circumstances. 
																	This type of 
																	information 
																	is not 
																	always 
																	untrue, but 
																	it doesn't 
																	undergo a 
																	process of 
																	verification 
																	that makes 
																	it very 
																	trustworthy. 
																	Most of the 
																	information 
																	we get from 
																	the internet 
																	are 
																	considered 
																	non-scholarly.<br>
																	<br>
																	It wouldn't 
																	always be 
																	possible for 
																	you to get 
																	scholarly 
																	information 
																	on a topic 
																	that you 
																	want to 
																	write about. 
																	Sometimes, 
																	we need to 
																	look for 
																	information 
																	from less 
																	scholarly 
																	sources.<br>
																	<br>
																	If you need 
																	to use a 
																	non-scholarly 
																	source of 
																	information, 
																	you need to 
																	assess its 
																	credibility 
																	first. Below 
																	are some 
																	guidelines 
																	that you can 
																	use to 
																	evaluate the 
																	credibility 
																	of your 
																	non-scholarly 
																	sources of 
																	information.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. Check the 
																	author's 
																	scholarly 
																	reputation.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Turning to 
																	non-scholarly 
																	sources for 
																	the 
																	information 
																	you need is 
																	not always a 
																	bad idea. 
																	After all, 
																	even writers 
																	with good 
																	scholarly 
																	reputation 
																	sometimes 
																	get 
																	published in 
																	non-scholarly 
																	sources and 
																	websites.<br>
																	<br>
																	Here are a 
																	few things 
																	to ask 
																	yourself 
																	about an 
																	author if 
																	you're 
																	planning to 
																	cite his or 
																	her work:<br>
																	<br>
																	1. Is the 
																	author an 
																	authority or 
																	an expert on 
																	your topic?<br>
																	<br>
																	2. Is the 
																	author 
																	affiliated 
																	with an 
																	institution 
																	or 
																	organization 
																	that has 
																	authority to 
																	speak on 
																	your topic?<br>
																	<br>
																	3. Has the 
																	author 
																	published 
																	numerous 
																	written 
																	works in 
																	scholarly 
																	sources?<br>
																	<br>
																	4. Do other 
																	experts on 
																	your topic 
																	regard the 
																	author with 
																	respect and 
																	admiration?<br>
																	<br>
																	The more 
																	'yes' 
																	answers you 
																	get to the 
																	questions 
																	above, the 
																	more like is 
																	the author 
																	to be a 
																	credible 
																	source of 
																	information.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. Check the 
																	author's 
																	purpose and 
																	target 
																	readers.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Once you 
																	confirm that 
																	the author 
																	is a 
																	credible 
																	source of 
																	information 
																	for your 
																	topic, you 
																	need to 
																	check if the 
																	article 
																	you're 
																	planning to 
																	cite is 
																	biased or 
																	not. You can 
																	do this by 
																	determining 
																	the author's 
																	purpose for 
																	writing the 
																	article.<br>
																	<br>
																	If the 
																	author seems 
																	to be 
																	selling or 
																	persuading 
																	instead of 
																	merely 
																	informing, 
																	then there's 
																	bias in his 
																	or her 
																	writing. You 
																	should even 
																	be more 
																	suspicious 
																	if the 
																	biased 
																	writing is 
																	accompanied 
																	by 
																	advertisements 
																	or 
																	sponsorships.<br>
																	<br>
																	Biased 
																	writing 
																	doesn't mean 
																	that it is 
																	unreliable. 
																	It just 
																	means that 
																	you need to 
																	check for 
																	supporting 
																	evidence for 
																	the 
																	information 
																	being 
																	presented. 
																	This should 
																	also prompt 
																	you to look 
																	for a second 
																	opinion from 
																	other 
																	experts on 
																	your topic.<br>
																	<br>
																	Articles are 
																	more 
																	credible if 
																	they are 
																	written in 
																	an unbiased 
																	manner using 
																	an objective 
																	and 
																	impartial 
																	tone. That 
																	way, you 
																	know that 
																	the 
																	article's 
																	purpose is 
																	solely to 
																	provide 
																	information.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. Check the 
																	relevance 
																	and 
																	timeliness 
																	of the 
																	information 
																	provided by 
																	the source.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Another 
																	consideration 
																	when 
																	choosing a 
																	credible 
																	source is 
																	the 
																	relevance of 
																	the 
																	information 
																	it provides 
																	to your 
																	topic. Here 
																	are a few 
																	questions to 
																	ask yourself 
																	to check if 
																	a source 
																	provides 
																	relevant and 
																	timely 
																	information.<br>
																	<br>
																	1. Is the 
																	article 
																	related to 
																	my topic?<br>
																	<br>
																	2. Does the 
																	article 
																	provide 
																	information 
																	that will 
																	help my 
																	writing?<br>
																	<br>
																	3. Do I need 
																	up-to-date 
																	information 
																	on my topic? 
																	If so, is 
																	the article 
																	timely and 
																	current 
																	enough for 
																	my needs?<br>
																	<br>
																	4. Do I need 
																	a historical 
																	account 
																	about my 
																	topic? If 
																	so, does the 
																	article go 
																	back enough 
																	in time to 
																	provide what 
																	I need?<br>
																	<br>
																	Note that 
																	it's 
																	important to 
																	determine 
																	the 
																	particular 
																	kind of 
																	information 
																	you need for 
																	your writing 
																	before you 
																	choose your 
																	sources.<br>
																	<br>
																	Say, for 
																	example, 
																	that you are 
																	writing 
																	about a 
																	particular 
																	technology. 
																	If you want 
																	to know the 
																	latest 
																	developments 
																	about it, 
																	you 
																	shouldn't 
																	choose a 
																	source 
																	that's 
																	thirty years 
																	old. On the 
																	other hand, 
																	you can't 
																	use an 
																	article 
																	about the 
																	latest 
																	gadgets if 
																	you're 
																	looking for 
																	historical 
																	information.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4. Look for 
																	peer reviews 
																	of your 
																	source or 
																	its 
																	information.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Your source 
																	may be 
																	considered 
																	credible if 
																	it provides 
																	information 
																	that has 
																	been 
																	reviewed and 
																	verified by 
																	other 
																	experts in 
																	the field. 
																	This review 
																	of one's 
																	work by 
																	other 
																	experts is 
																	called peer 
																	review.<br>
																	<br>
																	Peer reviews 
																	ensure that 
																	academic 
																	achievements 
																	such as 
																	scientific 
																	discoveries 
																	are 
																	evaluated 
																	objectively 
																	by unbiased 
																	experts for 
																	truthfulness. 
																	Sources of 
																	information 
																	that pass 
																	peer reviews 
																	are 
																	therefore 
																	trustworthy 
																	and 
																	reliable.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	5. 
																	Cross-check 
																	your 
																	source's 
																	information 
																	against 
																	other 
																	sources.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Another way 
																	to assess 
																	the 
																	credibility 
																	of your 
																	source is by 
																	cross-checking 
																	its content. 
																	Cross-checking 
																	means 
																	verifying 
																	pieces of 
																	information 
																	by matching 
																	them with 
																	information 
																	from one or 
																	more 
																	alternative 
																	sources.<br>
																	<br>
																	Your source 
																	is likely to 
																	be credible 
																	if it 
																	provides 
																	information 
																	that's 
																	consistent 
																	with 
																	information 
																	coming from 
																	scholarly or 
																	reputable 
																	sources.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Evaluating 
																	Websites</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Nowadays, 
																	the internet 
																	is a major 
																	source of 
																	information. 
																	Unfortunately, 
																	a 
																	significant 
																	volume of 
																	online 
																	information 
																	is 
																	unverified. 
																	Thus, we 
																	shouldn't 
																	immediately 
																	trust any 
																	website.<br>
																	<br>
																	You may use 
																	the 
																	following 
																	guidelines 
																	to evaluate 
																	the 
																	credibility 
																	of websites 
																	that are 
																	unfamiliar 
																	to you:<br>
																	<br>
																	1. Websites 
																	of 
																	established 
																	institutions 
																	are 
																	generally 
																	more 
																	credible 
																	than 
																	websites of 
																	unknown 
																	individuals.<br>
																	<br>
																	2. A website 
																	that looks 
																	and feels 
																	professional 
																	is generally 
																	more 
																	reliable 
																	than one 
																	that looks 
																	as if it has 
																	just been 
																	put up in a 
																	hurry.<br>
																	<br>
																	3. A website 
																	that 
																	provides 
																	unbiased 
																	information 
																	and earns 
																	from 
																	subscriptions 
																	is generally 
																	more 
																	credible 
																	than one 
																	that earns 
																	through 
																	advertisements.<br>
																	<br>
																	4. A website 
																	is less 
																	credible if 
																	it shows 
																	signs of 
																	neglect and 
																	carelessness 
																	such as 
																	missing 
																	pages, 
																	broken 
																	links, 
																	typographical 
																	and 
																	grammatical 
																	errors, and 
																	outdated 
																	information.<br>
																	<br>
																	5. A website 
																	that has 
																	passed peer 
																	reviews and 
																	third party 
																	cross-checking 
																	is generally 
																	more 
																	credible 
																	than one 
																	that has not 
																	been 
																	verified in 
																	any way.</font></p>
											<p style="margin: 0 80px">
											&nbsp;</p>
											<p style="margin: 0 80px">
											&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 16pt">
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