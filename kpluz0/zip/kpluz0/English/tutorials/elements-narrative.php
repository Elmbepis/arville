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
<title>Elements of a Narrative - EnglishPluz.com</title>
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
										Elements of a Narrative</font></span>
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
																	A narrative 
																	is a piece 
																	of writing 
																	that tells a 
																	story. The 
																	fairy tales 
																	that young 
																	children 
																	enjoy and 
																	novels that 
																	older people 
																	read are 
																	examples of 
																	narratives.<br>
																	<br>
																	A narrative 
																	may be 
																	written 
																	simply as a 
																	sequence of 
																	events in 
																	chronological 
																	order, or it 
																	may include 
																	flashbacks 
																	or even 
																	multiple 
																	timelines.<br>
																	<br>
																	For a 
																	narrative to 
																	be 
																	effective, 
																	it must have 
																	certain key 
																	elements. In 
																	this lesson, 
																	we will take 
																	a look at 
																	five of 
																	these 
																	elements: 
																	theme, plot, 
																	setting, 
																	characters, 
																	and point of 
																	view.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Theme<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The theme of 
																	a narrative 
																	is the 
																	central idea 
																	behind it, 
																	or the 
																	lesson or 
																	insight that 
																	the writer 
																	wants to 
																	share with 
																	the reader. 
																	For example, 
																	the triumph 
																	of good over 
																	evil is a 
																	common 
																	theme.<br>
																	<br>
																	The theme of 
																	a narrative 
																	should be 
																	clear and 
																	focused. 
																	This allows 
																	the writer 
																	to connect 
																	with his 
																	target 
																	readers more 
																	effectively.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Plot<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The plot of 
																	a narrative 
																	is the way 
																	the story 
																	unfolds. It 
																	consists of 
																	the main 
																	events and 
																	turning 
																	points of 
																	the story 
																	from start 
																	to finish.<br>
																	<br>
																	The plot is 
																	sometimes 
																	confused 
																	with the 
																	theme. 
																	Remember 
																	that the 
																	theme is 
																	just the 
																	main idea of 
																	the 
																	narrative 
																	while the 
																	plot is the 
																	storyline 
																	itself.<br>
																	<br>
																	The plot 
																	includes the 
																	conflict in 
																	the story, 
																	the goals 
																	and actions 
																	of the 
																	characters, 
																	the 
																	obstacles 
																	that the 
																	characters 
																	face, and 
																	how the 
																	conflict is 
																	resolved. 
																	Without a 
																	plot, there 
																	is no story.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Plot 
																	Conflict<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The plot of 
																	a narrative 
																	has a basic 
																	structure. 
																	It consists 
																	of five 
																	stages or 
																	phases, 
																	which are 
																	discussed 
																	below.<br>
																	<br>
																	The plot 
																	must also 
																	contain a 
																	conflict 
																	that leads 
																	to one or 
																	more 
																	problems. A 
																	conflict is 
																	a struggle 
																	between two 
																	opposing 
																	forces, 
																	typically 
																	between the 
																	hero and the 
																	villain of 
																	the story.<br>
																	<br>
																	The conflict 
																	is a 
																	necessary 
																	element of 
																	the plot 
																	because it 
																	is what 
																	drives the 
																	actions of 
																	the 
																	characters. 
																	If a plot 
																	has no 
																	conflict, 
																	then the 
																	characters 
																	would have 
																	no goals and 
																	the story 
																	would have 
																	no essence.<br>
																	<br>
																	A conflict 
																	may be 
																	internal or 
																	external. It 
																	is internal 
																	if it only 
																	affects a 
																	single 
																	character. A 
																	character's 
																	emotional 
																	problem or 
																	fear of 
																	something is 
																	an example 
																	of internal 
																	conflict.<br>
																	<br>
																	A conflict 
																	is external 
																	if it is a 
																	struggle 
																	between a 
																	character 
																	and an 
																	outside 
																	force, or 
																	between two 
																	opposing 
																	sides. It 
																	may just be 
																	between two 
																	characters, 
																	or it may 
																	involve 
																	groups of 
																	characters.<br>
																	<br>
																	An external 
																	conflict may 
																	also involve 
																	forces of 
																	nature such 
																	as 
																	calamities, 
																	supernatural 
																	forces such 
																	as ghosts, 
																	or abstract 
																	forces such 
																	as bad 
																	circumstances 
																	or pressures 
																	from the 
																	society 
																	itself.<br>
																	<br>
																	In most 
																	stories, 
																	many smaller 
																	conflicts 
																	occur with 
																	the plot's 
																	main 
																	conflict.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Phases of 
																	a Plot<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The plot of 
																	a narrative 
																	has five 
																	distinct 
																	phases:<br>
																	1. the 
																	beginning or 
																	exposition<br>
																	2. the 
																	rising 
																	action<br>
																	3. the 
																	climax<br>
																	4. the 
																	falling 
																	action<br>
																	5. the 
																	ending, 
																	denouement, 
																	or 
																	resolution<br>
																	<br>
																	Let's take a 
																	look at each 
																	of these 
																	phases.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. Beginning 
																	or 
																	Exposition<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The first 
																	phase of a 
																	plot is 
																	called the 
																	exposition. 
																	The setting 
																	and 
																	characters 
																	of the 
																	narrative 
																	are 
																	introduced 
																	here.<br>
																	<br>
																	The writer 
																	also 
																	presents the 
																	narrative 
																	hook within 
																	the 
																	exposition. 
																	This is the 
																	interesting 
																	angle of the 
																	story that 
																	catches and 
																	keeps the 
																	reader's 
																	attention.<br>
																	<br>
																	A narrative 
																	always deals 
																	with a 
																	certain 
																	conflict. A 
																	hint of this 
																	conflict is 
																	typically 
																	given in the 
																	exposition.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. Rising 
																	Action<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	After the 
																	exposition, 
																	the plot 
																	must be 
																	pushed into 
																	forward 
																	motion. This 
																	is achieved 
																	by the next 
																	phase of the 
																	plot: the 
																	rising 
																	action.<br>
																	<br>
																	It is during 
																	this phase 
																	that the 
																	conflict is 
																	truly 
																	revealed. 
																	This 
																	conflict 
																	brings about 
																	one or more 
																	problems 
																	that further 
																	move the 
																	story 
																	forward.<br>
																	<br>
																	At the start 
																	of the 
																	rising 
																	action, an 
																	incident 
																	happens that 
																	triggers 
																	other 
																	events. A 
																	sense of 
																	tension 
																	arises, and 
																	the 
																	characters 
																	start doing 
																	things that 
																	let readers 
																	know who 
																	they are.<br>
																	<br>
																	The 
																	characters 
																	are 
																	developed 
																	during this 
																	phase, 
																	although the 
																	actions that 
																	they take at 
																	this point 
																	are 
																	typically 
																	not yet 
																	enough to 
																	resolve the 
																	conflict.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. Climax<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The third 
																	phase of the 
																	plot is the 
																	climax. This 
																	is the 
																	turning 
																	point of the 
																	story.<br>
																	<br>
																	The point of 
																	highest 
																	tension and 
																	drama 
																	happens 
																	during the 
																	climax. It 
																	is therefore 
																	the most 
																	emotional 
																	part of the 
																	narrative. 
																	It's also 
																	the part 
																	that 
																	involves the 
																	most danger 
																	and action.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4. Falling 
																	Action<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The climax 
																	is followed 
																	by the 
																	fourth phase 
																	of the plot, 
																	the falling 
																	action. This 
																	is where the 
																	story starts 
																	to wind 
																	down.<br>
																	<br>
																	The falling 
																	action 
																	includes 
																	events that 
																	solve the 
																	surrounding 
																	problems, 
																	tie the 
																	loose ends, 
																	and lead to 
																	the 
																	resolution 
																	of the 
																	conflict.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	5. Ending, 
																	Denouement, 
																	or 
																	Resolution<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The last 
																	phase of the 
																	plot is the 
																	ending, 
																	denouement, 
																	or 
																	resolution. 
																	Here, the 
																	conflict is 
																	completely 
																	resolved and 
																	concluded, 
																	the story is 
																	wrapped up, 
																	and the 
																	reader is 
																	given 
																	closure.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	Plot 
																	Structure<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The events 
																	in a plot 
																	need to be 
																	connected to 
																	each other 
																	in a way 
																	that keeps 
																	the reader 
																	reading. It 
																	must 
																	therefore 
																	establish 
																	these 
																	connections 
																	and the 
																	events' 
																	relationships 
																	effectively. 
																	Let's look 
																	at some 
																	common 
																	techniques 
																	for 
																	presenting 
																	the events 
																	in a plot.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. 
																	Chronological/Sequential 
																	Order<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Most stories 
																	are told in 
																	the order 
																	events 
																	happen in 
																	time. This 
																	means that 
																	events that 
																	happen first 
																	are narrated 
																	first. 
																	Stories told 
																	in this 
																	manner are 
																	said to be 
																	in 
																	chronological 
																	or 
																	sequential 
																	order.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. 
																	Flashbacks 
																	and 
																	Flashforwards<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Stories may 
																	also contain 
																	flashbacks 
																	or 
																	flashforwards.<br>
																	<br>
																	A flashback 
																	is a scene 
																	that 
																	interrupts a 
																	point in the 
																	plot to 
																	narrate 
																	something 
																	that 
																	happened 
																	earlier. 
																	Flashbacks 
																	are used to 
																	provide 
																	background 
																	information 
																	or 
																	additional 
																	details to 
																	help the 
																	reader 
																	understand 
																	the plot or 
																	characters 
																	better.<br>
																	<br>
																	A 
																	flashforward 
																	is similar 
																	to a 
																	flashback, 
																	except that 
																	it presents 
																	something 
																	that will 
																	happen in 
																	the future. 
																	Flashforwards 
																	help the 
																	reader 
																	understand 
																	how current 
																	events will 
																	affect the 
																	future.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. In Medias 
																	Res<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The phrase 
																	'in medias 
																	res' is 
																	Latin for 
																	'in the 
																	middle of 
																	things'. It 
																	refers to a 
																	narrative 
																	that starts 
																	somewhere in 
																	the middle 
																	of the 
																	story, 
																	rather than 
																	the story's 
																	beginning 
																	itself. The 
																	narrative 
																	then moves 
																	forward with 
																	flashbacks 
																	supplying 
																	details of 
																	the 
																	exposition.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Setting<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The setting 
																	of a 
																	narrative 
																	refers to 
																	the place 
																	and time in 
																	which the 
																	story takes 
																	place. 
																	Having a 
																	good and 
																	well-established 
																	setting is 
																	necessary to 
																	create the 
																	desired tone 
																	and 
																	atmosphere 
																	for the 
																	story.<br>
																	<br>
																	The setting 
																	should not 
																	just 
																	indicate the 
																	location, 
																	but also 
																	describe the 
																	environment 
																	in which the 
																	events 
																	happen. 
																	Enough 
																	details 
																	should be 
																	provided to 
																	let the 
																	reader 
																	imagine the 
																	scene and be 
																	connected to 
																	the plot.<br>
																	<br>
																	There are 
																	two types of 
																	setting: 
																	integral and 
																	backdrop.<br>
																	<br>
																	Integral 
																	setting 
																	refers to a 
																	setting that 
																	is essential 
																	to the plot, 
																	such as a 
																	setting that 
																	pertains to 
																	a specific 
																	time and 
																	place in 
																	history. 
																	Since it is 
																	important to 
																	the story, 
																	an integral 
																	setting is 
																	typically 
																	described in 
																	detail.<br>
																	<br>
																	A backdrop 
																	setting is 
																	one that is 
																	vague and 
																	general. It 
																	is often 
																	used to make 
																	the story 
																	universal 
																	and 
																	timeless. 
																	The opening 
																	crawl in 
																	Star Wars 
																	movies, &quot;A 
																	long time 
																	ago in a 
																	galaxy far, 
																	far 
																	away...&quot;, is 
																	an example 
																	of a 
																	backdrop 
																	setting.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Characters<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Characters 
																	refer to 
																	individuals 
																	that the 
																	story talks 
																	about. They 
																	are the ones 
																	that enact 
																	the plot, so 
																	a narrative 
																	can't be 
																	told without 
																	characters.<br>
																	<br>
																	Readers fall 
																	in love with 
																	a story 
																	because they 
																	become 
																	attached to 
																	the 
																	characters. 
																	Thus, a 
																	narrative 
																	must 
																	describe its 
																	characters' 
																	physical 
																	attributes 
																	and 
																	personality 
																	traits well 
																	enough to 
																	let the 
																	reader 
																	visualize 
																	them.<br>
																	<br>
																	A narrative 
																	often has a 
																	number of 
																	characters. 
																	Each of them 
																	has a role 
																	to play and 
																	serves a 
																	certain 
																	purpose in 
																	the story.<br>
																	<br>
																	Characters 
																	that are 
																	vital to the 
																	story are 
																	called 
																	central 
																	characters. 
																	The plot 
																	revolves 
																	around them.<br>
																	<br>
																	The main 
																	character or 
																	hero of the 
																	story is 
																	called the 
																	protagonist. 
																	The villain, 
																	or the 
																	character 
																	that opposes 
																	the 
																	protagonist, 
																	is called 
																	the 
																	antagonist. 
																	The struggle 
																	between the 
																	protagonist 
																	and the 
																	antagonist 
																	gives the 
																	story its 
																	conflict.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Point of 
																	View<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Point of 
																	view (POV) 
																	refers to 
																	the position 
																	from which 
																	the 
																	narrative is 
																	being told. 
																	It answers 
																	the 
																	question, 
																	&quot;Who's 
																	telling the 
																	story?&quot;<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	First-Person 
																	POV<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	narrative is 
																	told from a 
																	first-person 
																	point of 
																	view if one 
																	of the main 
																	characters 
																	is telling 
																	the story. 
																	Here, the 
																	story is 
																	told using 
																	the 
																	first-person 
																	pronoun 'I'. 
																	The reader 
																	can only 
																	experience 
																	the story 
																	through the 
																	eyes of this 
																	first-person 
																	narrator.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Second-Person 
																	POV<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	narrative is 
																	being told 
																	from a 
																	second-person 
																	point of 
																	view if it 
																	is using the 
																	second-person 
																	pronoun 
																	'you'. This 
																	point of 
																	view is very 
																	seldom used 
																	to tell a 
																	story 
																	because it's 
																	difficult to 
																	use for the 
																	said 
																	purpose.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Third-Person 
																	POV<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Most 
																	narratives 
																	are told 
																	using the 
																	third-person 
																	point of 
																	view. There 
																	are three 
																	types of 
																	third-person 
																	POV: 
																	third-person 
																	omniscient, 
																	third-person 
																	limited, and 
																	third-person 
																	multiple. 
																	All of these 
																	third-person 
																	points of 
																	view use 
																	third-person 
																	pronouns to 
																	tell the 
																	story.<br>
																	<br>
																	The 
																	third-person 
																	omniscient 
																	point of 
																	view is used 
																	if the 
																	narrator 
																	knows 
																	everything 
																	that's 
																	happening in 
																	the story. 
																	This is the 
																	most common 
																	type of 
																	point of 
																	view used in 
																	narratives.<br>
																	<br>
																	The 
																	third-person 
																	limited 
																	point of 
																	view is used 
																	if the story 
																	is told 
																	through the 
																	eyes of one 
																	character 
																	only. The 
																	narrator 
																	using this 
																	point of 
																	view only 
																	knows what 
																	this 
																	character 
																	knows.<br>
																	<br>
																	The 
																	third-person 
																	multiple 
																	point of 
																	view is used 
																	if the story 
																	is told 
																	through the 
																	eyes of two 
																	or more 
																	characters. 
																	The narrator 
																	using this 
																	point of 
																	view 
																	therefore 
																	knows 
																	everything 
																	that these 
																	characters 
																	know. The 
																	challenge 
																	when using 
																	this point 
																	of view is 
																	letting the 
																	reader know 
																	when the 
																	narrator 
																	switches 
																	from one 
																	character to 
																	another.</font></p>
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