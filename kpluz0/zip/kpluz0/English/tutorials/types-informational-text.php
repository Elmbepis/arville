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
								<table border="0" width="91%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Types of<br>
										Informational Text</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Informational 
																	or factual 
																	text refers 
																	to 
																	nonfiction 
																	text written 
																	mainly to 
																	provide 
																	information 
																	to the 
																	reader. We 
																	find 
																	informational 
																	text not 
																	just in 
																	books, but 
																	also in 
																	newspapers, 
																	magazines, 
																	reports, 
																	instruction 
																	manuals, 
																	pamphlets, 
																	and web 
																	pages.<br>
																	<br>
																	In this 
																	lesson, we 
																	will take a 
																	look at five 
																	basic types 
																	of 
																	informational 
																	text:<br>
																	<br>
																	1. 
																	expository 
																	text<br>
																	2. 
																	explanatory 
																	text<br>
																	3. 
																	procedural 
																	text<br>
																	4. recount 
																	text<br>
																	5. 
																	persuasive 
																	text<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Expository 
																	Text<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Expository 
																	text is a 
																	type of 
																	informational 
																	text that 
																	exposes the 
																	facts about 
																	a certain 
																	topic.<br>
																	<br>
																	Since its 
																	aim is to 
																	just supply 
																	factual 
																	information 
																	about its 
																	subject, it 
																	must be 
																	clear, 
																	concise, and 
																	direct to 
																	the point. 
																	Unlike a 
																	narrative, 
																	it doesn't 
																	tell a story 
																	using 
																	characters 
																	and 
																	therefore 
																	doesn't 
																	involve 
																	emotions.<br>
																	<br>
																	To inform 
																	effectively, 
																	expository 
																	text may use 
																	factual 
																	descriptions, 
																	comparisons, 
																	event 
																	sequences, 
																	specialized 
																	language, 
																	and 
																	organizational 
																	tools such 
																	as a table 
																	of contents 
																	and 
																	appendices. 
																	It may also 
																	include 
																	non-text 
																	elements 
																	such as 
																	pictures, 
																	tables, 
																	diagrams, 
																	and charts.<br>
																	<br>
																	Objective 
																	and factual 
																	comparisons 
																	of consumer 
																	products and 
																	scientific 
																	descriptions 
																	of natural 
																	phenomena 
																	are examples 
																	of 
																	expository 
																	texts.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Explanatory 
																	Text<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Explanatory 
																	text 
																	(sometimes 
																	simply 
																	called an 
																	explanation) 
																	is a type of 
																	informational 
																	text that 
																	explains how 
																	something 
																	works or why 
																	something 
																	happens. The 
																	aim of an 
																	explanatory 
																	text is to 
																	clarify or 
																	elucidate a 
																	topic or an 
																	idea.<br>
																	<br>
																	An article 
																	that 
																	explains how 
																	a plant 
																	manufactures 
																	its own food 
																	using matter 
																	and energy 
																	from its 
																	surroundings 
																	is an 
																	example of 
																	explanatory 
																	text.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Procedural 
																	Text<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Procedural 
																	text refers 
																	to a type of 
																	informational 
																	text that 
																	enumerates 
																	the steps 
																	that the 
																	reader needs 
																	to follow in 
																	order to 
																	complete a 
																	specific 
																	task. Thus, 
																	its purpose 
																	is to teach 
																	the reader 
																	how to do or 
																	make 
																	something.<br>
																	<br>
																	A procedural 
																	text usually 
																	starts with 
																	the goal or 
																	aim that the 
																	steps would 
																	lead to. The 
																	steps are 
																	then 
																	presented in 
																	their 
																	correct 
																	sequence, 
																	along with 
																	diagrams if 
																	needed. It 
																	must also 
																	include the 
																	tools and 
																	materials 
																	needed to 
																	carry out 
																	the steps, 
																	and a way to 
																	test or 
																	check if the 
																	goal was 
																	met.<br>
																	<br>
																	Examples of 
																	procedural 
																	texts 
																	include 
																	cooking 
																	recipes, 
																	equipment 
																	manuals, 
																	furniture 
																	assembly 
																	instructions, 
																	science 
																	experiments, 
																	and rules 
																	for games.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Recount 
																	Text<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A recount is 
																	a retelling 
																	of a 
																	sequence of 
																	events that 
																	happened in 
																	the past. 
																	Its purpose 
																	is to 
																	inform, 
																	entertain, 
																	or evaluate. 
																	Thus, a 
																	recount is 
																	not 
																	necessarily 
																	informational 
																	in nature.<br>
																	<br>
																	A recount 
																	should 
																	always be 
																	told in the 
																	order that 
																	the events 
																	happened. It 
																	should 
																	include 
																	details on 
																	what 
																	happened, 
																	when and 
																	where it 
																	took place, 
																	who were 
																	involved, 
																	and why it 
																	occurred.<br>
																	<br>
																	There are 
																	several 
																	types of 
																	recounts, 
																	two types of 
																	which are 
																	commonly 
																	used to give 
																	information: 
																	personal and 
																	factual 
																	recounts.<br>
																	<br>
																	A personal 
																	recount is 
																	one wherein 
																	the writer 
																	was 
																	personally 
																	involved in 
																	the events 
																	that took 
																	place. 
																	Anecdotes, 
																	diary 
																	entries, and 
																	personal 
																	letters are 
																	examples of 
																	personal 
																	recounts.<br>
																	<br>
																	On the other 
																	hand, a 
																	factual 
																	recount is 
																	an objective 
																	retelling of 
																	the events 
																	by an 
																	uninvolved 
																	person. 
																	Examples of 
																	factual 
																	recounts 
																	include 
																	historical 
																	writings, 
																	biographies, 
																	and police 
																	reports.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Persuasive 
																	Text<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Persuasive 
																	text is a 
																	type of 
																	informational 
																	text that 
																	uses facts, 
																	reason, and 
																	logic to 
																	convince the 
																	reader that 
																	the writer's 
																	point of 
																	view is 
																	correct. 
																	Thus, its 
																	aim is to 
																	make the 
																	reader agree 
																	with the 
																	writer's 
																	thoughts and 
																	ideas.<br>
																	<br>
																	Advertisements 
																	and election 
																	campaign 
																	materials 
																	are examples 
																	of 
																	persuasive 
																	texts.</font></p>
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