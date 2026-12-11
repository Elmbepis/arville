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
<title>Inferring Word Meanings Using Context Clues - EnglishPluz.com</title>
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
										Inferring Word Meanings <br>
										Using Context Clues</font></span>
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
																	You don't 
																	always need 
																	a dictionary 
																	when reading 
																	something. 
																	Quite often, 
																	you may be 
																	able to 
																	infer or 
																	guess the 
																	meaning of 
																	an 
																	unfamiliar 
																	word from 
																	the context 
																	of the 
																	sentence.<br>
																	<br>
																	The sentence 
																	itself may 
																	provide 
																	clues on the 
																	meanings of 
																	unfamiliar 
																	words in it. 
																	These clues 
																	are based on 
																	the context 
																	of the 
																	sentence so 
																	they are 
																	called 
																	context 
																	clues.<br>
																	<br>
																	Being able 
																	to infer the 
																	meanings of 
																	unfamiliar 
																	words using 
																	context 
																	clues is an 
																	important 
																	skill. Let's 
																	now take a 
																	look at the 
																	different 
																	types of 
																	context 
																	clues and 
																	familiarize 
																	ourselves 
																	with their 
																	usage.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Types of 
																	Context 
																	Clues<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Being 
																	familiar 
																	with the 
																	different 
																	types of 
																	context 
																	clues allows 
																	you to find 
																	and use them 
																	more easily. 
																	Below are 
																	the major 
																	types of 
																	context 
																	clues.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>1. 
																	Definition 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	definition 
																	of the 
																	unfamiliar 
																	word may 
																	already be 
																	given within 
																	the sentence 
																	itself 
																	already.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Mr. 
																	Domingo's
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	emaciation</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	or 
																	skeleton-like 
																	appearance 
																	horrified 
																	his young 
																	daughter.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	The sentence 
																	above 
																	already 
																	gives the 
																	meaning of 
																	the word 
																	'emaciation' 
																	as 
																	'skeleton-like 
																	appearance'. 
																	In other 
																	words, an 
																	emaciated 
																	person is 
																	extremely 
																	thin.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>2. 
																	Example 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, 
																	you may 
																	infer the 
																	meaning of 
																	the 
																	unfamiliar 
																	word from 
																	one or more 
																	examples 
																	found in the 
																	sentence.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	avian</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	creatures 
																	there 
																	include 
																	eagles, 
																	owls, 
																	ostriches, 
																	and herons.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above gives 
																	enough 
																	examples to 
																	let you know 
																	that avian 
																	creatures 
																	refer to 
																	birds.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>3. 
																	Synonym 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, 
																	the synonym 
																	of the 
																	unfamiliar 
																	word is 
																	given in the 
																	same or a 
																	nearby 
																	sentence. If 
																	you know 
																	this 
																	synonym, 
																	then you can 
																	infer the 
																	meaning of 
																	the 
																	unfamiliar 
																	word.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Capturing 
																	that 
																	dangerous 
																	criminal was 
																	an
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	onerous</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	assignment 
																	for the 
																	policemen. 
																	Indeed, 
																	their task 
																	was a 
																	difficult 
																	and 
																	unpleasant 
																	one.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The second 
																	sentence 
																	above gives 
																	two synonyms 
																	that let you 
																	know the 
																	meaning of 
																	the word 
																	'onerous' in 
																	the first 
																	sentence: 
																	difficult 
																	and 
																	unpleasant.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>4. 
																	Contrast or 
																	Antonym 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Any antonym 
																	of the 
																	unfamiliar 
																	word in the 
																	same or a 
																	nearby 
																	sentence 
																	will also 
																	let you 
																	guess the 
																	unfamiliar 
																	word's 
																	meaning.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Unlike his 
																	calm and 
																	soft-spoken 
																	twin sister, 
																	Draco was 
																	quite
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	boisterous</font><font face="Arial" style="font-size: 16pt" color="#800080">.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above gives 
																	two antonyms 
																	of 
																	'boisterous', 
																	from which 
																	you infer 
																	that being 
																	boisterous 
																	means being 
																	noisy and 
																	rowdy.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>5. 
																	Experience 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	You may also 
																	infer the 
																	meaning of 
																	an 
																	unfamiliar 
																	word using 
																	your 
																	experience 
																	or knowledge 
																	of how 
																	people or 
																	things work.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Brando
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	warily</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	approached 
																	the growling 
																	dog to avoid 
																	being 
																	bitten.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Based on 
																	experience, 
																	you know how 
																	you should 
																	approach an 
																	angry dog. 
																	Thus, you 
																	may infer 
																	that the 
																	word 
																	'warily' 
																	means 
																	carefully or 
																	cautiously.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>6. Mood 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A sentence 
																	may use 
																	words that 
																	set its 
																	mood, 
																	allowing you 
																	to infer the 
																	meaning of 
																	an 
																	unfamiliar 
																	word.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Everyone in 
																	the room 
																	looked
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	lugubrious</font><font face="Arial" style="font-size: 16pt" color="#800080">, 
																	especially 
																	the women 
																	who were 
																	crying 
																	uncontrollably.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The phrase 
																	'crying 
																	uncontrollably' 
																	lets you 
																	know that 
																	the sentence 
																	is filled 
																	with 
																	sadness. 
																	This lets 
																	you infer 
																	that the 
																	word 
																	'lugubrious' 
																	means 
																	sorrowful or 
																	mournful.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>7. 
																	Analysis 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you know 
																	your root 
																	words and 
																	affixes 
																	well, you'd 
																	be able to 
																	infer the 
																	meaning of 
																	an 
																	unfamiliar 
																	word by 
																	analyzing 
																	its 
																	structure.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	The 
																	oil-and-water 
																	experiment 
																	showed that 
																	oil is a
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	hydrophobic</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	substance.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you know 
																	that the 
																	root word 
																	'hydro' 
																	means 
																	'water' and 
																	the root 
																	word 
																	'phobia' 
																	means 
																	'fear', then 
																	you may 
																	infer that 
																	the word 
																	'hydrophobic' 
																	refers to a 
																	substance 
																	that doesn't 
																	mix with 
																	water.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#0000CC">
																	8. Inference 
																	Clues<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A sentence 
																	may give 
																	enough clues 
																	that allow 
																	the reader 
																	to guess the 
																	meaning of 
																	the 
																	unfamiliar 
																	word.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Luke's 
																	mother just 
																	gave the 
																	report card 
																	a
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	perfunctory</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	glance, so 
																	he was 
																	relieved 
																	that she 
																	didn't 
																	notice his 
																	low grade.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Using hints 
																	provided by 
																	the sentence 
																	above, you 
																	may infer 
																	that 
																	something is 
																	'perfunctory' 
																	if it is 
																	done hastily 
																	without care 
																	or interest.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>9. Cause 
																	and Effect 
																	Clues<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A sentence 
																	may contain 
																	a cause and 
																	an effect 
																	that may 
																	help the 
																	reader infer 
																	the meaning 
																	of the 
																	unfamiliar 
																	word.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Dora was 
																	very
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	loquacious</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	during the 
																	discussion, 
																	so the other 
																	participants 
																	didn't get 
																	enough 
																	chance to 
																	say 
																	something.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The cause 
																	and effect 
																	in the 
																	sentence 
																	above allows 
																	you to infer 
																	that the 
																	word 
																	'loquacious' 
																	means very 
																	talkative.</font></p>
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