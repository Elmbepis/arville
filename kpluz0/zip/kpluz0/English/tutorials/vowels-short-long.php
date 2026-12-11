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
<title>Long and Short Vowel Sounds - EnglishPluz.com</title>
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
										Long and Short Vowel Sounds</font></span>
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
																	Each vowel 
																	has a long 
																	sound and a 
																	short sound. 
																	In this 
																	lesson, we 
																	will learn 
																	the 
																	distinction 
																	between long 
																	and short 
																	vowel 
																	sounds.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Long 
																	Vowel Sounds<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A long vowel 
																	is a vowel 
																	that is 
																	pronounced 
																	the same as 
																	its name. 
																	For example, 
																	the long 'u' 
																	is 
																	pronounced 
																	like 'you' 
																	while the 
																	long 'i' is 
																	pronounced 
																	like 'I'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Long 'a' 
																	Sound<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The long 'a' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'cake' and 
																	'date'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Jane gave 
																	May eight 
																	clay trays.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	long 'a' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Long 'e' 
																	Sound<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The long 'e' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'bead' and 
																	'deep'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Lee's knees 
																	feel weak.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The name and 
																	all the 
																	words in the 
																	sentence 
																	above have a 
																	long 'e' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Long 'i' 
																	Sound<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The long 'i' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'kite' and 
																	'mice'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Mike hiked 
																	five miles 
																	like Kyle.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	long 'i' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Long 'o' 
																	Sound<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The long 'o' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'nose' and 
																	'show'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Joe hoped 
																	Cole chose 
																	Moe's boat.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	long 'o' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Long 'u' 
																	Sound<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The long 'u' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'cube' and 
																	'clue'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Luke's cute 
																	mules grew 
																	huge.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The name and 
																	all the 
																	words in the 
																	sentence 
																	above have a 
																	short 'u' 
																	sound.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	Words with 
																	Long Vowel 
																	Sounds</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													long 'a'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bake, cage, cake, cave, 
													date, face, gate, gave, 
													lake, late, make, mane, 
													maze, name, page, rake, 
													safe, take, tale, tape, 
													vane, wade, wage, wake, 
													blade, blame, brace, brake, 
													brave, chase, crane, crate, 
													drape, flame, grade, grape, 
													place, plane, plate, skate, 
													snake, space, whale,<br>
													<br>
													aid, aim, bait, fail, gain, 
													hail, jail, mail, pain, 
													rail, rain, sail, tail, 
													wait, brain, chain, claim, 
													daisy, drain, grain, paint, 
													plain, quail, raise, snail, 
													stain, trail, train, waist, 
													raise, strain<br>
													<br>
													bay, day, hay, jay, lay, 
													pay, ray, say, clay, play, 
													pray, stay, tray</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													long 'e'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													eat, pea, sea, tea, bead, 
													beak, beam, bean, beat, 
													deal, each, easy, flea, 
													heal, heap, heat, lead, 
													leaf, leak, lean, leap, 
													meal, mean, meat, neat, 
													peak, read, seal, seat, 
													team, weak, beach, cheap, 
													clean, dream, feast, jeans, 
													leave, peace, peach, reach, 
													sneak, speak, teach, tease, 
													treat, weave, wheat<br>
													<br>
													bee, see, beef, beep, deep, 
													feed, feel, feet, free, 
													glee, heed, heel, jeep, 
													keep, knee, meet, need, 
													peek, peel<br>
													<br>
													here, theme</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													long 'i'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ice, bike, bite, dive, file, 
													fine, fire, five, hide, 
													hike, hire, hive, item, 
													kite, lice, life, like, 
													line, mice, nice, nine, 
													pile, pine, pipe, rice, 
													ride, ripe, rise, side, 
													size, tide, tile, time, 
													tire, vine, wide, wife, 
													wipe, wire, wise, alike, 
													bride, chime, drive, glide, 
													knife, pride, prize, shine, 
													slice, slide, smile<br>
													<br>
													white, high, light, might, 
													night, right, sight, tight, 
													bright<br>
													<br>
													pie, tie, cried, tried, 
													dried, fried</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													long 'o'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bone, cone, cope, dome, 
													dose, hole, home, hope, 
													hose, joke, mole, nose, 
													note, pole, poke, robe, 
													rode, rope, rose, woke, 
													zone, alone, awoke, broke, 
													choke, chose, close, drove, 
													froze, globe, phone, smoke, 
													spoke, stone, stove<br>
													<br>
													oak, oat, boat, coal, coat, 
													goat, load, loaf, loan, oat, 
													road, roam, soak, soap, 
													toad, cloak, coach, float, 
													toast<br>
													<br>
													bow, row, low, mow, own, 
													tow, blow, bowl, crow, flow, 
													glow, grow, know, show, 
													slow, snow, arrow, below<br>
													<br>
													toe, foe, hoe, doe, roe</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													long 'u'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													use, cube, cute, duke, fuse, 
													huge, mule, mute, rude, 
													rule, tube, tune, chute, 
													fluke, flume, flute, due, 
													glue, clue, blue,</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Short 
																	Vowel Sounds<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A vowel that 
																	is 
																	pronounced 
																	shorter than 
																	a long vowel 
																	is a short 
																	vowel.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Short 'a' 
																	Sound<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The short 
																	'a' sound is 
																	what you 
																	hear in 
																	words like 
																	'man' and 
																	'ham'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Pam asked 
																	Jack's pal 
																	Matt.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	short 'a' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Short 'e' 
																	Sound<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The short 
																	'e' sound is 
																	what you 
																	hear in 
																	words like 
																	'leg' and 
																	'bed'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Ned's men 
																	fed Beth's 
																	pet hens.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	short 'a' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Short 'i' 
																	Sound<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The short 'i' 
																	sound is 
																	what you 
																	hear in 
																	words like 
																	'pin' and 
																	'tip'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Bill's pig 
																	bit Rick's 
																	thin kid.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	short 'i' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Short 'o' 
																	Sound<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The short 
																	'o' sound is 
																	what you 
																	hear in 
																	words like 
																	'won' and 
																	'nod'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Rod's son 
																	mopped Dot's 
																	hot dog 
																	shop.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	short 'o' 
																	sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Short 'u' 
																	Sound<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The short 
																	'u' sound is 
																	what you 
																	hear in 
																	words like 
																	'cup' and 
																	'nut'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Judd hugged 
																	Guy's ducks.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	All the 
																	names and 
																	words in the 
																	sentence 
																	above have a 
																	short 'u' 
																	sound.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	Words with 
																	Short Vowel 
																	Sounds</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													short 'a'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													act, ask, bat, bad, bag, 
													cat, cap, cab, fan, fat, 
													fad, gap, gab, gas, ham, 
													has, had, hat, jab, jam, 
													lad, lag, lap, man, mad, 
													mat, map, nap, pan, pad, 
													pal, ran, ram, rag, rat, 
													sad, sag, sat, sap, tab, 
													tan, tad, tag, tap, van, 
													vat, yam, zap</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													short 'e'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bed, beg, bet, den, fed, 
													gem, get, gel, hen, jet, 
													keg, led, leg, let, men, 
													met, net, pen, peg, pet, 
													red, set, ten, yet, wed, wet</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													short 'i'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bin, bid, big, bit, dim, 
													did, dig, dip, fin, fig, 
													fit, him, his, hid, hit, 
													hip, kin, kid, kit, lid, 
													lit, lip, nip, pin, pig, 
													pit, rim, rid, rig, rip, 
													sin, sit, sip, tin, tip, 
													win, wit, zip</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													short 'o'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cod, cog, cot, cop, dog, 
													dot, fog, got, hog, hot, 
													jog, jot, log, lot, mob, 
													mop, nod, not, pod, pot, 
													rod, rot, son, ton, tot, 
													top, won</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													short 'u'</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bun, bus, bud, bug, but, 
													cut, cup, dug, fun, gun, 
													gum, gut, hum, hug, hut, 
													jug, jut, lug, mug, nun, 
													nut, pun, pug, pup, rub, 
													run, rug, sun, sum, tug</span></td>
												</tr>
											</table>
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