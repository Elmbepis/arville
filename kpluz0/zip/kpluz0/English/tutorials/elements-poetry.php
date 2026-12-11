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
										Elements of Poetry</font></span>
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
																	A poem is a 
																	piece of 
																	artistic 
																	writing that 
																	typically 
																	consists of 
																	carefully 
																	chosen words 
																	arranged in 
																	separate 
																	lines that 
																	are grouped 
																	in stanzas. 
																	Poems are 
																	often 
																	written to 
																	express 
																	emotions or 
																	ideas in a 
																	rhythmical 
																	and 
																	aesthetic 
																	manner.<br>
																	<br>
																	When writing 
																	a poem, 
																	poets use 
																	different 
																	literary 
																	devices that 
																	make the 
																	poem deeper 
																	in meaning 
																	yet more 
																	enjoyable to 
																	read. These 
																	literary 
																	devices are 
																	called 
																	elements of 
																	poetry.<br>
																	<br>
																	In this 
																	lesson, we 
																	will explore 
																	four 
																	important 
																	elements of 
																	poetry: 
																	rhymes, 
																	sound 
																	devices, 
																	imagery, and 
																	figures of 
																	speech.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Rhymes<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Rhyme is a 
																	literary 
																	device in 
																	which the 
																	same or 
																	similar 
																	sounds are 
																	repeated in 
																	two or more 
																	words, 
																	usually at 
																	the end of 
																	lines in 
																	poems or 
																	songs.<br>
																	<br>
																	Rhymes bring 
																	rhythm and 
																	musicality 
																	to poems and 
																	make them 
																	fun to read 
																	or recite. 
																	This is why 
																	rhymes are 
																	often found 
																	at the end 
																	of lines in 
																	poems.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	rhymes found 
																	in 
																	well-known 
																	poems:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. 'Trees' 
																	by Joyce 
																	Kilmer:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	I think that 
																	I shall 
																	never
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	see</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	A poem 
																	lovely as a
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	tree</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. 'The 
																	Moon'<br>
																	by Robert 
																	Louis 
																	Stevenson:<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	The moon has 
																	a face<br>
																	like the 
																	clock in the
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	hall</font><font face="Arial" style="font-size: 16pt" color="#333333">;<br>
																	She shines 
																	on thieves<br>
																	on the 
																	garden
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	wall</font><font face="Arial" style="font-size: 16pt" color="#333333">,<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. 'I 
																	Wandered 
																	Lonely as a 
																	Cloud',<br>
																	by William 
																	Wordsworth<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Continuous 
																	as the stars 
																	that
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	shine</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	And twinkle 
																	on the milky
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	way,</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	They 
																	stretched in 
																	never-ending
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	line</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	Along the 
																	margin of a
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	bay</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Sound 
																	Devices<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Poems are 
																	pleasing to 
																	the ear 
																	because they 
																	use sound 
																	devices, or 
																	elements 
																	that 
																	emphasize 
																	particular 
																	sounds in 
																	its lines.<br>
																	<br>
																	We will 
																	study sound 
																	devices in 
																	more detail 
																	later in 
																	this 
																	chapter. 
																	However, we 
																	need to look 
																	at some 
																	examples of 
																	how sound 
																	devices are 
																	used in 
																	poems in 
																	order to 
																	know what 
																	this element 
																	means.<br>
																	<br>
																	A common 
																	sound device 
																	used in 
																	poems is 
																	alliteration, 
																	or the 
																	repetition 
																	of initial 
																	sounds, 
																	especially 
																	those of 
																	consonants.<br>
																	<br>
																	Many tongue 
																	twisters use 
																	alliteration. 
																	In the 
																	following 
																	example of 
																	alliteration, 
																	most of the 
																	words in the 
																	sentence 
																	start with a 
																	'P' sound.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>P</u></font><font face="Arial" style="font-size: 16pt" color="#800080">eter
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>P</u></font><font face="Arial" style="font-size: 16pt" color="#800080">iper
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	p</font><font face="Arial" style="font-size: 16pt" color="#800080">icked 
																	a
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>p</u></font><font face="Arial" style="font-size: 16pt" color="#800080">eck 
																	of
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>p</u></font><font face="Arial" style="font-size: 16pt" color="#800080">ickled
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	p</font><font face="Arial" style="font-size: 16pt" color="#800080">eppers.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's an 
																	example of 
																	how 
																	alliteration 
																	was used by 
																	Edgar Allan 
																	Poe in the 
																	poem, 'The 
																	Raven':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>D</u></font><font face="Arial" style="font-size: 16pt" color="#800080">oubting,
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	d</font><font face="Arial" style="font-size: 16pt" color="#800080">reaming
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	d</font><font face="Arial" style="font-size: 16pt" color="#800080">reams 
																	no mortal 
																	ever
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	d</font><font face="Arial" style="font-size: 16pt" color="#800080">ared 
																	to
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">
																	d</font><font face="Arial" style="font-size: 16pt" color="#800080">ream 
																	before;<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Another 
																	sound device 
																	used in 
																	poetry is 
																	assonance, 
																	or the use 
																	of words 
																	with similar 
																	vowel 
																	sounds. The 
																	words must 
																	also be 
																	close enough 
																	to each 
																	other for 
																	this 
																	repetition 
																	to be 
																	noticeable.<br>
																	<br>
																	Here's an 
																	example of 
																	how 
																	assonance 
																	was used by 
																	Edgar Allan 
																	Poe in the 
																	poem, 'The 
																	Bells':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Hear the m</font><font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">e</font><font face="Arial" style="font-size: 16pt" color="#800080">llow 
																	w</font><font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">e</font><font face="Arial" style="font-size: 16pt" color="#800080">dding 
																	b</font><font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">e</font><font face="Arial" style="font-size: 16pt" color="#800080">lls, 
																	Gold</font><font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">e</font><font face="Arial" style="font-size: 16pt" color="#800080">n 
																	b</font><font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#CC0000">e</font><font face="Arial" style="font-size: 16pt" color="#800080">lls!<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Another 
																	sound device 
																	commonly 
																	used in 
																	poetry is 
																	consonance, 
																	or the use 
																	of the same 
																	consonant 
																	sounds in a 
																	line.<br>
																	<br>
																	Here's an 
																	example of 
																	how 
																	consonance 
																	was used by 
																	Robert Frost 
																	in the poem, 
																	'The Road 
																	Not Taken':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Because it
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>w</u></font><font face="Arial" style="font-size: 16pt" color="#800080">as 
																	grassy and
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>w</u></font><font face="Arial" style="font-size: 16pt" color="#800080">anted
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>w</u></font><font face="Arial" style="font-size: 16pt" color="#800080">ear;<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>Th</u></font><font face="Arial" style="font-size: 16pt" color="#800080">ough 
																	as for
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>th</u></font><font face="Arial" style="font-size: 16pt" color="#800080">at
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>th</u></font><font face="Arial" style="font-size: 16pt" color="#800080">e 
																	passing
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	<u>th</u></font><font face="Arial" style="font-size: 16pt" color="#800080">ere<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Figures 
																	of Speech</b></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Figures of 
																	speech are 
																	words or 
																	phrases that 
																	are not 
																	intended to 
																	be taken 
																	literally, 
																	but to 
																	create more 
																	interest or 
																	produce a 
																	certain 
																	effect on 
																	the 
																	receiver. We 
																	use them all 
																	the time, 
																	even in our 
																	day-to-day 
																	conversations.<br>
																	<br>
																	We will 
																	study 
																	figures of 
																	speech in 
																	more detail 
																	later in 
																	this 
																	chapter. 
																	However, we 
																	need to look 
																	at some 
																	examples of 
																	how figures 
																	of speech 
																	are used in 
																	poems in 
																	order to 
																	know what 
																	this element 
																	means.<br>
																	<br>
																	A simile is 
																	a figure of 
																	speech that 
																	compares two 
																	different 
																	things using 
																	an 
																	interesting 
																	connection 
																	between 
																	them. It is 
																	easy to 
																	recognize 
																	because it 
																	uses either 
																	'like a' or 
																	'as 
																	[adjective] 
																	as' to make 
																	its 
																	comparison.<br>
																	<br>
																	Here's an 
																	example of 
																	how a simile 
																	was used by 
																	Joyce Kilmer 
																	in the poem, 
																	'Trees':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I think that 
																	I shall 
																	never see<br>
																	A
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	poem</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	lovely
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as a tree</font><font face="Arial" style="font-size: 16pt" color="#800080">.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's an 
																	example of 
																	how a simile 
																	was used by 
																	Henry 
																	Wadsworth 
																	Longfellow 
																	in the poem, 
																	'A Psalm of 
																	Life':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	And
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	our hearts</font><font face="Arial" style="font-size: 16pt" color="#800080">, 
																	though stout 
																	and brave, 
																	Still,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	like muffled 
																	drums</font><font face="Arial" style="font-size: 16pt" color="#800080">, 
																	are beating</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	examples 
																	above, the 
																	comparisons 
																	were done 
																	using the 
																	words 'as' 
																	and 'like'.<br>
																	<br>
																	A metaphor 
																	is a figure 
																	of speech 
																	that refers 
																	to one thing 
																	by calling 
																	it another 
																	thing.<br>
																	<br>
																	We use a 
																	metaphor not 
																	because the 
																	two things 
																	are actually 
																	the same, 
																	but to 
																	suggest 
																	similarity 
																	between them 
																	or show 
																	one's 
																	symbolism of 
																	the other.<br>
																	<br>
																	Here's an 
																	example of 
																	how a 
																	metaphor was 
																	used by 
																	Emily 
																	Dickinson to 
																	compare hope 
																	with a bird 
																	in the poem, 
																	'Hope is the 
																	Thing with 
																	Feathers':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Hope
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	is</font><font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	the thing 
																	with 
																	feathers</font><font face="Arial" style="font-size: 16pt" color="#800080"><br>
																	That perches 
																	in the soul,</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Unlike a 
																	simile which 
																	uses the 
																	words 'like' 
																	or 'as' to 
																	compare two 
																	things, a 
																	metaphor 
																	simply 
																	refers to a 
																	thing using 
																	another 
																	thing's 
																	name.<br>
																	<br>
																	Personification 
																	is a figure 
																	of speech in 
																	which 
																	something 
																	that's not 
																	human is 
																	given human 
																	attributes. 
																	Here, the 
																	personified 
																	thing or 
																	object is 
																	portrayed to 
																	act or 
																	behave like 
																	a human 
																	being.<br>
																	<br>
																	Joyce Kilmer 
																	personified 
																	the tree 
																	several 
																	times in the 
																	poem 
																	'Trees'. 
																	Here's one 
																	example:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	A tree that 
																	looks at God 
																	all day,<br>
																	And lifts 
																	her leafy 
																	arms to 
																	pray;</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	The lines 
																	above depict 
																	a tree like 
																	a human 
																	being.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Imagery<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Imagery 
																	refers to 
																	the use of 
																	language, 
																	usually 
																	figurative, 
																	to describe 
																	both 
																	tangible and 
																	intangible 
																	things in a 
																	way that 
																	stimulates 
																	our senses.<br>
																	<br>
																	Although the 
																	term 
																	'imagery' is 
																	associated 
																	with the 
																	sense of 
																	sight, 
																	imagery in 
																	poems 
																	include 
																	wordings 
																	that trigger 
																	other 
																	senses. As a 
																	result, an 
																	elaborate 
																	mental image 
																	of what's 
																	being 
																	described by 
																	the poem is 
																	created in 
																	the reader's 
																	mind.<br>
																	<br>
																	As 
																	mentioned, 
																	the use of 
																	figurative 
																	language can 
																	create very 
																	effective 
																	imagery. 
																	Here's an 
																	example of 
																	how imagery 
																	through 
																	figurative 
																	language was 
																	used by 
																	William 
																	Wordsworth 
																	in the poem, 
																	'I Wandered 
																	Lonely as a 
																	Cloud':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	A host, of 
																	golden 
																	daffodils;<br>
																	Beside the 
																	lake, 
																	beneath the 
																	trees,<br>
																	Fluttering 
																	and dancing 
																	in the 
																	breeze<br>
																	...<br>
																	The waves 
																	beside them 
																	danced; but 
																	they<br>
																	Out-did the 
																	sparkling 
																	waves in 
																	glee:</font></p>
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