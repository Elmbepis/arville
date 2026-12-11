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
<title>Collective Nouns - EnglishPluz.com</title>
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
										Collective Nouns</font></span>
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
																	Collective 
																	nouns are 
																	nouns that 
																	refer to a 
																	group of 
																	countable 
																	nouns as a 
																	single unit. 
																	A collective 
																	noun 
																	therefore 
																	consists of 
																	two or more 
																	members.<br>
																	<br>
																	For example, 
																	the word 
																	'family' is 
																	a collective 
																	noun since 
																	it refers to 
																	a group of 
																	people: the 
																	parents, 
																	their 
																	children, 
																	and possibly 
																	other people 
																	related to 
																	them.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	choir</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	sang five 
																	songs during 
																	the mass.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'choir' 
																	is a 
																	collective 
																	noun because 
																	it refers to 
																	a group of 
																	singers that 
																	regularly 
																	perform 
																	together in 
																	public.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The huge
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	swarm</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	of locusts 
																	destroyed 
																	the farmer's 
																	crops.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In this 
																	second 
																	sentence, 
																	the word 
																	'swarm' is 
																	the 
																	collective 
																	noun because 
																	it refers to 
																	a large 
																	number of 
																	destructive 
																	insects.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Subject-Verb 
																	Agreement 
																	for 
																	Collective 
																	Nouns<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A collective 
																	noun may 
																	either be 
																	treated as 
																	singular or 
																	plural, 
																	depending on 
																	how it is 
																	used in a 
																	sentence.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Collective 
																	Nouns as 
																	Singular 
																	Nouns<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A collective 
																	noun is 
																	treated as a 
																	singular 
																	noun if all 
																	its members 
																	are 
																	performing 
																	the same 
																	action as a 
																	single unit. 
																	As such, the 
																	verb in the 
																	sentence 
																	should also 
																	be singular.<br>
																	<br>
																	Here are 
																	examples of 
																	sentences 
																	with 
																	collective 
																	nouns that 
																	are treated 
																	as singular:<br>
																	<br>
																	1. A
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	pack</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of wolves 
																	hunts only 
																	what it 
																	needs to 
																	survive.<br>
																	<br>
																	2. His
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	family</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	gives 
																	meaning to 
																	his life.<br>
																	<br>
																	3. Their 
																	local
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	orchestra</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	only plays 
																	music by 
																	Mozart and 
																	Beethoven.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Collective 
																	Nouns as 
																	Plural Nouns</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	A collective 
																	noun is 
																	treated as a 
																	plural noun 
																	if the 
																	sentence 
																	shows its 
																	members to 
																	be 
																	performing 
																	individual 
																	actions. As 
																	such, the 
																	verb in the 
																	sentence 
																	should be 
																	plural.<br>
																	<br>
																	Here are 
																	examples of 
																	sentences 
																	with 
																	collective 
																	nouns that 
																	are treated 
																	as plural:<br>
																	<br>
																	1. The 
																	mayor's
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	family</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	are arguing 
																	with each 
																	other in 
																	public.<br>
																	<br>
																	2. The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	cast</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	of that play 
																	have been 
																	rehearsing 
																	their lines 
																	for hours 
																	already.<br>
																	<br>
																	3. The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	flock</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	fly in 
																	different 
																	directions 
																	when there's 
																	a predator.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Examples 
																	of 
																	Collective 
																	Nouns</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Examples of 
																	Collective 
																	Nouns for 
																	People</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="left">
											<table width="30%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; text-align:left; margin-left:80">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="left">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													army of soldiers<br>
													audience of listeners<br>
													band of men<br>
													band of musicians<br>
													band of soldiers<br>
													bench of judges<br>
													bench of magistrates<br>
													bevy of beauties<br>
													bevy of girls<br>
													bevy of writers<br>
													board of directors<br>
													board of trustees<br>
													body of men<br>
													bunch of crooks<br>
													caravan of travelers<br>
													choir of singers<br>
													circle of friends<br>
													class of students<br>
													crew of sailors<br>
													crowd of people<br>
													flock of tourists<br>
													gang of criminals<br>
													gang of laborers<br>
													gang of thieves<br>
													group of dancers<br>
													orchestra of musicians<br>
													pack of thieves<br>
													panel of experts<br>
													regiment of soldiers<br>
													staff of employees<br>
													team of players<br>
													tribe of Indians<br>
													troupe of dancers</span></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Examples of 
																	Collective 
																	Nouns for 
																	Animals</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="left">
											<table width="30%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="left">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ambush of tigers<br>
													army of ants<br>
													bale of turtles<br>
													bask of crocodiles<br>
													bevy of quails<br>
													bloat of hippos<br>
													brood of chickens<br>
													caravan of camels<br>
													cast of hawks<br>
													clowder of cats<br>
													colony of rabbits<br>
													convocation of eagles<br>
													crash of rhinos<br>
													flock of birds<br>
													flock of sheep<br>
													herd of cows<br>
													herd of elephants<br>
													leap of leopards<br>
													pack of dogs<br>
													pandemonium of parrots<br>
													parliament of owls<br>
													pod of dolphins<br>
													pod of whales<br>
													pride of lions<br>
													school of fish<br>
													sloth of bears<br>
													swarm of bees<br>
													swarm of flies<br>
													troop of baboons<br>
													troop of gorillas<br>
													troop of monkeys<br>
													zeal of zebras</span></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Examples of 
																	Collective 
																	Nouns for 
																	Objects</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="left">
											<table width="30%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="left">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													deck of cards<br>
													bunch of books<br>
													bunch of keys<br>
													chest of drawers<br>
													clump of reeds<br>
													deck of cards<br>
													fleet of ships<br>
													fleet of vehicles<br>
													flight of stairs<br>
													group of friends<br>
													group of islands<br>
													grove of trees<br>
													hedge of bushes<br>
													library of books<br>
													pack of cards<br>
													pair of shoes<br>
													quiver of arrows<br>
													series of events<br>
													set of books<br>
													set of tools<br>
													shelf of books<br>
													stack of chairs<br>
													string of beads</span></td>
												</tr>
											</table>
												</div>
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