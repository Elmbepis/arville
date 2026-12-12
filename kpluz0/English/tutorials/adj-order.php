<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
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

<body background="../../images/bluetop-bg.jpg" style="background-repeat: repeat-x; background-position: top left;" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/english-menu.php">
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
										<a href="../../logout.php">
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
										Ordering Adjectives<br>
										in a Sentence</font></span><span style="font-size: 22pt">
										</span>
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
																	We sometimes 
																	need to use 
																	several 
																	adjectives 
																	in order to 
																	describe a 
																	noun or 
																	pronoun 
																	completely. 
																	There are 
																	certain 
																	rules to 
																	follow when 
																	using 
																	several 
																	adjectives 
																	in a 
																	sentence.<br>
																	<br>
																	Say that we 
																	want to 
																	describe the 
																	cows in a 
																	meadow. If 
																	there are 
																	five cows 
																	and all of 
																	them are 
																	white, the 
																	following 
																	sentence 
																	would sound 
																	awkward:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	There are 
																	white five 
																	cows in the 
																	meadow</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	Instead, we 
																	would 
																	normally use 
																	this 
																	sentence:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	There are 
																	five white 
																	cows in the 
																	meadow</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	In this 
																	example, we 
																	see that we 
																	need to put 
																	the quantity 
																	before the 
																	color when 
																	describing 
																	something.<br>
																	<br>
																	<br>
																	</font>
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC"> 
																	Correct 
																	Order of 
																	Adjectives</font><font face="Arial" style="font-size: 16pt" color="#0000FF"><br>
																	</font>
																	</b> 
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	<br>
																	The general 
																	order 
																	followed 
																	when using 
																	adjectives 
																	to describe 
																	something 
																	are as 
																	follows:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	1. Quantity 
																	or Number</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	one, ten, 
																	many, few<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	2. Quality 
																	or Opinion<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	<br>
																	Examples: 
																	good, wise, 
																	pretty, 
																	rough, 
																	difficult, 
																	disgusting<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	3. Size</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	big, small, 
																	large, 
																	bulky, vast, 
																	thin, tiny, 
																	slim<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	4. Age</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	young, old, 
																	new, 
																	juvenile, 
																	mature, 
																	recent, 
																	ancient<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	5. Shape<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	<br>
																	Examples: 
																	round, 
																	square, 
																	triangular, 
																	oval, 
																	crooked, 
																	wavy, 
																	straight<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	6. Color</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	red, yellow, 
																	blue, green, 
																	orange, 
																	violet, 
																	brown, tan, 
																	white, 
																	colorless, 
																	transparent<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	7. Proper 
																	Adjective or 
																	Origin</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	Filipino, 
																	American, 
																	Chinese, 
																	Japanese, 
																	French, 
																	European, 
																	Asian, 
																	northern, 
																	eastern<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	8. Material</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Examples: 
																	wooden, 
																	plastic, 
																	leather, 
																	steel, glass<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	9. Purpose 
																	or Qualifier</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	A purpose 
																	adjective is 
																	one that's 
																	used to 
																	describe the 
																	noun's use 
																	or function. 
																	Purpose 
																	adjectives 
																	often end in 
																	'-ing'.<br>
																	<br>
																	Examples: 
																	'running' in 
																	the phrase 
																	'running 
																	shoes', 
																	'fishing' in 
																	the phrase 
																	'fishing 
																	rod', 
																	'training' 
																	in the 
																	phrase 
																	'training 
																	wheels'<br>
																	<br>
																	An adjective 
																	used as a 
																	qualifier is 
																	one that is 
																	commonly 
																	associated 
																	with a 
																	certain 
																	noun, such 
																	that it 
																	gives the 
																	noun a 
																	special 
																	meaning.<br>
																	<br>
																	Examples: 
																	'royal' in 
																	the phrase 
																	'royal 
																	treatment', 
																	'hot' in the 
																	phrase 'hot 
																	sauce', 
																	'cold' in 
																	the phrase 
																	'cold war'<br>
																	<br>
																	Let's now 
																	look at some 
																	sentences to 
																	better 
																	understand 
																	how 
																	adjectives 
																	should be 
																	ordered when 
																	describing 
																	things.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	1. Norma 
																	bought two 
																	large cotton 
																	shirts.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	adjectives 
																	'two', 
																	'large', and 
																	'cotton' 
																	were 
																	arranged 
																	following 
																	this order: 
																	quantity, 
																	size, 
																	material.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	2. That is a 
																	beautiful 
																	antique 
																	Chinese 
																	vase.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	adjectives 
																	'beautiful', 
																	'antique', 
																	and 
																	'Chinese' 
																	were 
																	arranged 
																	following 
																	this order: 
																	quality, 
																	age, origin.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	3. Ronald 
																	owns a big, 
																	old, square, 
																	brown, 
																	wooden 
																	table.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	adjectives 
																	'big', 
																	'old', 
																	'square', 
																	'brown', and 
																	'wooden' 
																	were 
																	arranged 
																	following 
																	this order: 
																	size, age, 
																	shape, 
																	color, 
																	material.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	4. Please 
																	put these 
																	coins in 
																	that tiny, 
																	heart-shaped, 
																	gray, 
																	Italian 
																	metal box.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	adjectives 
																	'tiny', 
																	'heart-shaped', 
																	'gray', 
																	'Italian', 
																	and 'metal' 
																	were 
																	arranged 
																	following 
																	this order: 
																	size, shape, 
																	color, 
																	origin, 
																	material.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	5. She will 
																	buy two 
																	large, new, 
																	oval, French 
																	aluminum 
																	baking 
																	dishes.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	adjectives 
																	'two', 
																	'large', 
																	'new', 
																	'oval', 
																	'French', 
																	'aluminum', 
																	and 'baking' 
																	were 
																	arranged 
																	following 
																	this order: 
																	quantity, 
																	size, age, 
																	shape, 
																	origin, 
																	material, 
																	purpose.<br>
																	<br>
																	Some of our 
																	examples 
																	above used 
																	more than 
																	three 
																	adjectives 
																	to describe 
																	the noun. 
																	Using too 
																	many 
																	adjectives 
																	in a single 
																	sentence may 
																	make it 
																	difficult to 
																	understand.<br>
																	<br>
																	As a general 
																	rule, we 
																	should try 
																	to use no 
																	more than 
																	three 
																	adjectives 
																	to describe 
																	a noun in a 
																	sentence.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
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
        	<a href="../modules/english-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>