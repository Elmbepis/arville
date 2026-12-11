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
										Forms and Conventions<br>
										of Moving Pictures</font></span><div align="center">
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
																	A moving 
																	picture, 
																	also called 
																	a motion 
																	picture or 
																	movie, is a 
																	form of 
																	visual 
																	communication 
																	that uses 
																	sound and a 
																	sequence of 
																	images to 
																	tell a story 
																	or teach 
																	something. 
																	The 
																	sequenced 
																	images are 
																	shown 
																	successively 
																	to give the 
																	illusion of 
																	continuous 
																	movement.<br>
																	<br>
																	Movies come 
																	in two 
																	forms: 
																	live-action 
																	or 
																	animation. 
																	Live-action 
																	movies are 
																	those that 
																	involve real 
																	people and 
																	animals in 
																	their action 
																	while 
																	animations 
																	are those 
																	that use 
																	drawings or 
																	computer-generated 
																	images.<br>
																	<br>
																	Movies may 
																	also be 
																	either 
																	narrative or 
																	documentary. 
																	Narrative 
																	movies are 
																	those that 
																	tell a story 
																	(generally 
																	fictional 
																	ones) while 
																	documentaries 
																	are 
																	non-fictional 
																	movies 
																	produced to 
																	educate or 
																	record 
																	history.<br>
																	<br>
																	The 
																	production 
																	of movies in 
																	general have 
																	many common 
																	characteristics 
																	called 
																	conventions. 
																	In this 
																	lesson, we 
																	will take a 
																	look at 
																	seven basic 
																	conventions 
																	of moving 
																	pictures: 
																	setting, 
																	lighting, 
																	direction, 
																	blocking, 
																	characterization, 
																	acting, and 
																	dialogue.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Setting<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The setting 
																	is the place 
																	and time in 
																	which the 
																	action of 
																	the movie 
																	takes place. 
																	It is 
																	usually made 
																	known at the 
																	beginning of 
																	the movie, 
																	along with 
																	the 
																	characters.<br>
																	<br>
																	The setting 
																	may also 
																	include the 
																	physical 
																	elements of 
																	the movie, 
																	such as the 
																	set itself, 
																	the props 
																	used, the 
																	environment, 
																	and the 
																	overall 
																	atmosphere.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Example</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><u><br>
																	</u><br>
																	Read the 
																	following 
																	and 
																	determine 
																	its setting:<br>
																	<br>
																	It was a 
																	stormy 
																	night. Barry 
																	could barely 
																	see the road 
																	ahead as he 
																	drove. The 
																	only light 
																	in the 
																	desert came 
																	from the 
																	headlights 
																	of his car.<br>
																	<br>
																	Suddenly, a 
																	lady in 
																	white 
																	appeared in 
																	front of 
																	him. He 
																	slammed his 
																	foot on the 
																	brake pedal, 
																	causing his 
																	car to skid 
																	and flip 
																	over.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	Setting:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Time:</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	night, 
																	modern times 
																	(Barry 
																	drives a 
																	car)<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Place:</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	a dark, 
																	isolated 
																	road in the 
																	desert<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Lighting<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Lighting 
																	refers to 
																	the use of 
																	natural and 
																	artificial 
																	light to 
																	create a 
																	specific 
																	atmosphere 
																	for the 
																	movie.<br>
																	<br>
																	Lighting 
																	serves two 
																	important 
																	purposes:<br>
																	<br>
																	1. to 
																	achieve a 
																	clear image 
																	so that the 
																	viewers can 
																	discern all 
																	the 
																	important 
																	visual 
																	features 
																	inside the 
																	frame, and<br>
																	<br>
																	2. to 
																	produce a 
																	desired 
																	emotional 
																	effect or 
																	atmosphere.<br>
																	<br>
																	Lighting is 
																	used to 
																	manipulate 
																	the viewers' 
																	attitude 
																	towards the 
																	setting and 
																	the 
																	characters. 
																	For example, 
																	dark 
																	lighting 
																	brings an 
																	ominous 
																	feeling 
																	while bright 
																	lighting 
																	brings a 
																	cheerful 
																	one.<br>
																	<br>
																	It can also 
																	be used to 
																	elicit 
																	desired 
																	audience 
																	responses to 
																	the movie's 
																	key events, 
																	such as 
																	fright 
																	during 
																	horror 
																	scenes or 
																	cheerfulness 
																	during 
																	comedic 
																	scenes.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Direction<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Direction, 
																	which is 
																	done by the 
																	director, 
																	refers to 
																	the creation 
																	of the 
																	overall 
																	vision of 
																	the movie. 
																	It also 
																	includes 
																	overseeing 
																	the movie's 
																	production 
																	so that this 
																	vision is 
																	fully 
																	realized.<br>
																	<br>
																	People often 
																	associate 
																	direction 
																	with giving 
																	blocking and 
																	acting 
																	instructions 
																	to the 
																	actors and 
																	actresses. 
																	However, 
																	direction 
																	includes 
																	more 
																	responsibilities 
																	behind the 
																	camera. The 
																	director is 
																	also 
																	involved in 
																	the 
																	following:<br>
																	<br>
																	- casting 
																	actors and 
																	actresses<br>
																	- selecting 
																	shooting 
																	locations<br>
																	- 
																	interpreting 
																	and 
																	finalizing 
																	the script<br>
																	- approving 
																	sets and 
																	costumes<br>
																	- approving 
																	music and 
																	choreography<br>
																	- conducting 
																	rehearsals<br>
																	- 
																	instructing 
																	the 
																	cameramen 
																	and the crew<br>
																	- working 
																	with 
																	cinematographers<br>
																	- working 
																	with editors<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Blocking<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Blocking 
																	refers to 
																	the 
																	positioning 
																	and movement 
																	of the 
																	actors and 
																	actresses in 
																	the movie.<br>
																	<br>
																	The director 
																	of the movie 
																	generally 
																	makes the 
																	decisions on 
																	blocking. He 
																	says where 
																	the actors 
																	and 
																	actresses 
																	are going to 
																	be, what 
																	they're 
																	going to do, 
																	and how 
																	everything 
																	is to be 
																	captured by 
																	the camera.<br>
																	<br>
																	Blocking is 
																	generally 
																	included in 
																	the 
																	rehearsal to 
																	make 
																	everyone in 
																	front of and 
																	behind the 
																	camera 
																	familiar 
																	with it. 
																	Doing this 
																	speeds up 
																	the final 
																	filming of 
																	the movie.<br>
																	<br>
																	The director 
																	may use 
																	drawing, 
																	diagrams, 
																	floor plans, 
																	and 
																	storyboards 
																	to show how 
																	he or she 
																	wants the 
																	blocking to 
																	be done.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Characterization<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Characterization 
																	refers to 
																	the 
																	depiction of 
																	the 
																	characters 
																	in a movie. 
																	It includes 
																	how each 
																	character is 
																	presented 
																	and 
																	developed in 
																	the movie. 
																	Through 
																	characterization, 
																	the viewers 
																	get a clear 
																	idea of what 
																	the 
																	characters' 
																	traits and 
																	feelings 
																	are.<br>
																	<br>
																	The viewers' 
																	perception 
																	of a 
																	character 
																	depends not 
																	only on the 
																	character's 
																	appearance, 
																	but also on 
																	what he 
																	thinks, 
																	says, and 
																	does in the 
																	movie. What 
																	the other 
																	characters 
																	think or say 
																	about a 
																	character 
																	also affects 
																	the latter's 
																	characterization.<br>
																	<br>
																	Characterization 
																	creates 
																	sympathetic 
																	and 
																	unsympathetic 
																	characters. 
																	Sympathetic 
																	characters 
																	are those 
																	that the 
																	viewers 
																	identify 
																	with and 
																	care about. 
																	Unsympathetic 
																	characters 
																	are those 
																	that the 
																	viewers 
																	dislike.<br>
																	<br>
																	Characterization 
																	affects how 
																	much a 
																	viewer roots 
																	for the hero 
																	of the movie 
																	or hates its 
																	villain. 
																	Here are 
																	some 
																	examples of 
																	characterizations 
																	in movies:<br>
																	<br>
																	1. In Star 
																	Wars, we 
																	realize that 
																	Darth Vader 
																	is brutal 
																	because he 
																	is willing 
																	to murder 
																	even his own 
																	people just 
																	for being 
																	incompetent.<br>
																	<br>
																	2. In 
																	Avengers, we 
																	perceive 
																	Captain 
																	America to 
																	be the 
																	leader of 
																	the team 
																	because even 
																	Iron Man and 
																	Thor defer 
																	to him.<br>
																	<br>
																	3. In Harry 
																	Potter, we 
																	can easily 
																	distinguish 
																	wizards from 
																	muggles 
																	based on 
																	what they 
																	wear or say.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Acting<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Acting 
																	refers to 
																	the art or 
																	practice of 
																	representing 
																	a character 
																	in a movie. 
																	When you're 
																	acting, 
																	you're 
																	performing 
																	the things 
																	that your 
																	character is 
																	supposed to 
																	do in the 
																	movie.<br>
																	<br>
																	Acting 
																	involves 
																	many 
																	different 
																	abilities 
																	and skills, 
																	including 
																	the 
																	following:<br>
																	<br>
																	- imagining 
																	scenes and 
																	actions<br>
																	- expressing 
																	emotions 
																	convincingly<br>
																	- showing 
																	body 
																	movements 
																	effectively<br>
																	- projecting 
																	voice 
																	properly<br>
																	- speaking 
																	clearly<br>
																	- using 
																	dialects and 
																	accents<br>
																	- staging 
																	combat<br>
																	<br>
																	Serious 
																	actors and 
																	actresses 
																	train 
																	extensively 
																	for a long 
																	time to 
																	develop 
																	these 
																	skills. They 
																	have 
																	different 
																	instructors 
																	and teachers 
																	for scene 
																	work, 
																	singing, 
																	audition 
																	techniques, 
																	and acting 
																	itself.<br>
																	<br>
																	During 
																	filming, 
																	actors and 
																	actresses 
																	must know 
																	where the 
																	cameras are 
																	all the 
																	time, know 
																	what each 
																	camera is 
																	trying to 
																	capture, and 
																	exercise 
																	proper 
																	blocking.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	memorable 
																	acting in 
																	movies:<br>
																	<br>
																	1. Heath 
																	Ledger as 
																	the Joker in 
																	'The Last 
																	Knight'<br>
																	<br>
																	2. Marlon 
																	Brando as 
																	Don Vito in 
																	'The 
																	Godfather'<br>
																	<br>
																	3. Tom Hanks 
																	as Forrest 
																	in 'Forrest 
																	Gump'<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Dialogue<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Dialogue 
																	refers to 
																	oral speech 
																	between the 
																	characters 
																	in a movie. 
																	It is 
																	different 
																	from other 
																	types of 
																	cinematic 
																	language 
																	like 
																	voice-over 
																	narration 
																	and 
																	monologue.<br>
																	<br>
																	It takes a 
																	lot of time 
																	and effort 
																	to write 
																	realistic 
																	and 
																	effective 
																	dialogue. 
																	For it to 
																	entice the 
																	audience, it 
																	must have a 
																	good 
																	chemistry of 
																	some 
																	essential 
																	ingredients.<br>
																	<br>
																	First, every 
																	part of a 
																	dialogue 
																	must move 
																	the story 
																	forward. 
																	Using lines 
																	that don't 
																	serve this 
																	purpose must 
																	therefore be 
																	minimized.<br>
																	<br>
																	A piece of 
																	conversation 
																	between two 
																	characters, 
																	for example, 
																	must 
																	elaborate on 
																	the plot or 
																	reveal 
																	something 
																	that the 
																	viewers need 
																	to know.<br>
																	<br>
																	A movie 
																	dialogue 
																	must also be 
																	realistic, 
																	but clever 
																	and unique 
																	at the same 
																	time. 
																	Viewers are 
																	not 
																	entertained 
																	by trite 
																	dialogue 
																	that they 
																	hear every 
																	day in their 
																	lives.<br>
																	<br>
																	Viewers love 
																	to laugh, so 
																	using comic 
																	or witty 
																	dialogue 
																	makes a 
																	movie more 
																	interesting. 
																	However, 
																	trying to 
																	make people 
																	laugh while 
																	moving the 
																	story 
																	forward 
																	could be 
																	challenging.<br>
																	<br>
																	Movie 
																	dialogue 
																	must help 
																	the audience 
																	distinguish 
																	characters 
																	from each 
																	other based 
																	on each 
																	character's 
																	vocabulary, 
																	cadence, and 
																	communication 
																	style.<br>
																	<br>
																	A movie's 
																	dialogue 
																	must also 
																	not be 
																	redundant 
																	with the 
																	action. 
																	Characters 
																	should just 
																	show, and 
																	not 
																	describe, 
																	what they're 
																	doing.<br>
																	<br>
																	Lastly, the 
																	dialogue 
																	must match 
																	the tone and 
																	setting of 
																	the movie. 
																	Thus, comic 
																	dialogue 
																	should be 
																	funny, 
																	thriller 
																	dialogue 
																	should be 
																	short and 
																	abrupt, and 
																	emotional 
																	dialogue 
																	should be 
																	sincere and 
																	passionate.</font></p>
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