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
										Sound Devices</font></span><div align="center">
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
																	Sound 
																	devices are 
																	elements of 
																	literature 
																	and poetry 
																	that 
																	emphasize 
																	particular 
																	sounds to 
																	make 
																	writings 
																	more 
																	pleasing to 
																	the ear or 
																	even 
																	reinforce 
																	their mood 
																	and meaning. </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	There are 
																	several 
																	types of 
																	sound 
																	devices. In 
																	this lesson, 
																	we will take 
																	a look at 
																	five of 
																	them:<br>
																	1. 
																	alliteration<br>
																	2. assonance<br>
																	3. 
																	consonance<br>
																	4. 
																	onomatopoeia<br>
																	5. rhymes<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Alliteration<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Alliteration 
																	is the 
																	repetition 
																	of initial 
																	sounds, 
																	especially 
																	those of 
																	consonants. 
																	Also known 
																	as the head 
																	rhyme, it is 
																	used to 
																	improve the 
																	flow of 
																	words.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Peter Piper 
																	picked a 
																	peck of 
																	pickled 
																	peppers.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	well-known 
																	tongue 
																	twister 
																	above is an 
																	example of 
																	alliteration. 
																	It mainly 
																	consists of 
																	words that 
																	begin with 
																	the sound of 
																	the 
																	consonant 
																	'p'.<br>
																	<br>
																	Alliteration 
																	makes words 
																	roll 
																	smoothly off 
																	your tongue 
																	when you're 
																	reading a 
																	poem. It 
																	makes the 
																	transition 
																	between 
																	words more 
																	fluid, 
																	creating 
																	unity and 
																	harmony 
																	among them.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	alliteration:<br>
																	<br>
																	1. Susan 
																	sang a silly 
																	song last 
																	Sunday.<br>
																	<br>
																	2. Mario 
																	made Mindy's 
																	monkeys 
																	madder.<br>
																	<br>
																	3. Tina Tan 
																	took ten of 
																	Tommy's 
																	tents.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Assonance<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Assonance is 
																	the use of 
																	words with 
																	similar 
																	vowel sounds 
																	in a line or 
																	sentence. 
																	The words 
																	must also be 
																	close enough 
																	to each 
																	other for 
																	the 
																	repetition 
																	of the 
																	similar 
																	sounds to be 
																	noticeable.<br>
																	<br>
																	For example, 
																	using the 
																	words 
																	'make', 
																	'face', and 
																	'late' in 
																	one line 
																	would 
																	produce 
																	assonance 
																	since they 
																	all have the 
																	same vowel 
																	sounds.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Joe was 
																	alone in the 
																	moat when he 
																	rowed the 
																	boat.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	There's 
																	assonance in 
																	the sentence 
																	above 
																	because many 
																	of its words 
																	have a long 
																	'o' sound.<br>
																	<br>
																	By the way, 
																	assonance 
																	occurs when 
																	sounds, not 
																	letters, 
																	repeat. 
																	Here's an 
																	example of 
																	what this 
																	means:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Bill's 
																	turkey bit 
																	Vicky's meek 
																	kid Kim.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	underlined 
																	letters 
																	differ, but 
																	they all 
																	produce a 
																	short 'i' 
																	sound.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	assonance:<br>
																	<br>
																	1. Mike 
																	rides his 
																	nice bike at 
																	night.<br>
																	<br>
																	2. Bret sent 
																	the gems and 
																	pens to 
																	Ned's men.<br>
																	<br>
																	3. June took 
																	the blue 
																	stool in 
																	Sue's nook.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Consonance<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Consonance 
																	is the use 
																	of the same 
																	consonant 
																	sounds in a 
																	line or 
																	sentence. 
																	For example, 
																	using the 
																	words 'let', 
																	'cat', 
																	'out', and 
																	'night' in 
																	one line 
																	would 
																	produce 
																	consonance 
																	since they 
																	all end with 
																	a 't' sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Buck's truck 
																	is stuck in 
																	the muck.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	There's 
																	consonance 
																	in the 
																	sentence 
																	above 
																	because many 
																	of its words 
																	end with a 
																	'ck' sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Susan sipped 
																	a spoonful 
																	of slightly 
																	seasoned 
																	soup.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	There's 
																	consonance 
																	in the 
																	sentence 
																	above 
																	because most 
																	of its words 
																	start with 
																	an 's' 
																	sound.<br>
																	<br>
																	Notice that 
																	this 
																	sentence is 
																	also an 
																	example of 
																	alliteration. 
																	Unlike 
																	alliteration, 
																	however, 
																	consonance 
																	can also 
																	occur in the 
																	middle or at 
																	the end of 
																	words.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	consonance:<br>
																	<br>
																	1. Little 
																	Myrtle 
																	couldn't 
																	handle the 
																	brittle 
																	rattle.<br>
																	<br>
																	2. The 
																	stubborn 
																	intern 
																	didn't 
																	return the 
																	horn, urn, 
																	and lantern.<br>
																	<br>
																	3. Dory 
																	dressed the 
																	dusty dolls 
																	on Dinna's 
																	desk.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Onomatopoeia<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Onomatopoeia 
																	is the use 
																	of words 
																	that imitate 
																	the sounds 
																	of the 
																	things they 
																	refer to. 
																	The words 
																	'bang', 
																	'thud', 
																	'moo', 
																	'hiccup', 
																	and 'splash' 
																	are all 
																	examples of 
																	onomatopoeia.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The boy 
																	listened to 
																	the clinking 
																	and clanking 
																	of the cans 
																	he's 
																	pulling.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The words 
																	'clinking' 
																	and 
																	'clanking' 
																	in the 
																	sentence 
																	above are 
																	onomatopoeic 
																	words 
																	because they 
																	sound like 
																	the sounds 
																	produced by 
																	the cans.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that contain 
																	onomatopoeias:<br>
																	<br>
																	1. The hens
																	<u>clucked</u> 
																	as the 
																	horses <u>
																	neighed</u> 
																	and the cows
																	<u>mooed</u>.<br>
																	<br>
																	2. The 
																	machine <u>
																	whirred</u> 
																	to a 
																	standstill 
																	after 
																	someone <u>
																	splashed</u> 
																	water on it.<br>
																	<br>
																	3. We heard 
																	the tank <u>
																	pop</u> just 
																	before air 
																	started <u>
																	hissing</u> 
																	out of it.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Rhymes<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A rhyme is 
																	the 
																	occurrence 
																	of the same 
																	or similar 
																	final sounds 
																	in two or 
																	more words. 
																	For example, 
																	the words 
																	'kind', 
																	'blind', and 
																	'mind' all 
																	rhyme with 
																	each other.<br>
																	<br>
																	Rhyming 
																	words are 
																	often found 
																	at the end 
																	of lines in 
																	poems and 
																	songs. Here 
																	are some 
																	examples of 
																	rhymes in 
																	poems:<br>
																	<br>
																	1. 'The 
																	Raven' by 
																	Edgar Allan 
																	Poe:<br>
																	Once upon a 
																	midnight <u>
																	dreary</u>,<br>
																	while I 
																	pondered, 
																	weak and <u>
																	weary</u><br>
																	<br>
																	2. 'The 
																	Tiger' by 
																	William 
																	Blake:<br>
																	Tiger Tiger, 
																	burning <u>
																	bright</u>,<br>
																	In the 
																	forests of 
																	the <u>night</u>;<br>
																	<br>
																	3. 'The 
																	Psalm of 
																	Life'<br>
																	by Henry 
																	Wadsworth 
																	Longfellow:<br>
																	Tell me not, 
																	in mournful
																	<u>numbers</u>,<br>
																	Life is but 
																	an empty <u>
																	dream</u>!<br>
																	For the soul 
																	is dead that
																	<u>slumbers</u>,<br>
																	And things 
																	are not what 
																	they <u>seem</u>.</font></p>
												<p style="margin: 0 80px">
												<font face="Arial" style="font-size: 13pt">&nbsp;
												</font></p>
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