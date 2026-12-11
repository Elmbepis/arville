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
<title>Comparison and Contrast - EnglishPluz.com</title>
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
										<div align="center">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Comparison and Contrast</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In the last 
																	lesson, we 
																	learned how 
																	to write 
																	essays that 
																	explain 
																	cause and 
																	effect 
																	relationships. 
																	In this 
																	lesson, we 
																	will learn 
																	how to write 
																	essays that 
																	show 
																	comparison 
																	and 
																	contrast.<br>
																	<br>
																	In writing, 
																	comparison 
																	means 
																	showing that 
																	two things 
																	or ideas are 
																	similar. 
																	Contrast, on 
																	the other 
																	hand, shows 
																	how two 
																	things or 
																	ideas differ 
																	from each 
																	other.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Like</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	John, Paul 
																	is
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	also</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	an 
																	outstanding 
																	singer and 
																	songwriter.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above points 
																	out Paul's 
																	similarity 
																	to John, so 
																	it is a 
																	comparison 
																	statement.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Unlike</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	his brother, 
																	Roger 
																	prefers to 
																	stay home on 
																	Saturdays.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above points 
																	out the 
																	difference 
																	between 
																	Roger and 
																	his brother, 
																	so it is a 
																	contrast 
																	statement.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that show 
																	comparison:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Both</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Dinna and 
																	Hannah have 
																	a mole on 
																	the cheek.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Our dogs 
																	look
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	alike</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	because they 
																	have
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	the same</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	mother.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	One
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	similarity</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	between my 
																	sister and 
																	my cousin is 
																	that they
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	both</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	love music.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that show 
																	contrast:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	A cormorant 
																	is a bird
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	while</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	a barracuda 
																	is a fish.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I wanted a 
																	red shirt
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	but</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I was only 
																	able to get 
																	a blue one.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Jonah was 
																	already so 
																	tired
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	yet</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	he was able 
																	to finish 
																	his project.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>
																	Comparison 
																	and Contrast 
																	Signal Words 
																	and Phrases<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	You may have 
																	noticed from 
																	the examples 
																	above that 
																	comparison 
																	and contrast 
																	statements 
																	also use 
																	signal words 
																	and phrases. 
																	These are 
																	the red 
																	words and 
																	phrases in 
																	the 
																	sentences 
																	above.<br>
																	<br>
																	Comparison 
																	signal 
																	words/phrases 
																	are used to 
																	introduce or 
																	show a 
																	similarity 
																	between two 
																	things or 
																	ideas. The 
																	words 'both' 
																	and 'alike' 
																	are examples 
																	of 
																	comparison 
																	signal 
																	words.<br>
																	<br>
																	Contrast 
																	signal 
																	words/phrases, 
																	on the other 
																	hand, are 
																	used to 
																	introduce or 
																	show a 
																	difference 
																	between two 
																	things or 
																	ideas. The 
																	words 'but' 
																	and 'while' 
																	are examples 
																	of contrast 
																	signal 
																	words.<br>
																	<br>
																	The 
																	sentences 
																	below show 
																	more 
																	examples of 
																	sentences 
																	that use 
																	comparison 
																	and contrast 
																	signal 
																	words. Can 
																	you tell the 
																	comparison 
																	and contrast 
																	statements 
																	apart?<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Sonia and 
																	Harry are 
																	kind to each 
																	other
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	even though</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	they belong 
																	to rival 
																	groups.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Her good 
																	looks,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	as well as</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	her 
																	beautiful 
																	voice, 
																	helped her 
																	win the 
																	crown.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	His parents 
																	are able to 
																	make ends 
																	meet
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	despite</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	having very 
																	little 
																	income.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Contrast 
																	signal 
																	words/phrases 
																	are also 
																	used to warn 
																	the reader 
																	that the 
																	writer's 
																	thought is 
																	about to go 
																	in a 
																	different or 
																	opposite 
																	direction. 
																	The phrases 
																	'in 
																	contrast' 
																	and 'on the 
																	other hand' 
																	are used for 
																	this 
																	purpose.<br>
																	<br>
																	The tables 
																	below show 
																	some common 
																	comparison 
																	and contrast 
																	signal words 
																	and phrases.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Common 
																	Comparison 
																	Signal Words 
																	and Phrases</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="left">
											<table width="55%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													also &nbsp;&nbsp;&nbsp; too &nbsp;&nbsp;&nbsp; like &nbsp;&nbsp;&nbsp; 
													both &nbsp;&nbsp;&nbsp; just as<br>
													the same as &nbsp;&nbsp;&nbsp; as well as 
													&nbsp;&nbsp;&nbsp; similarly<br>
													equally &nbsp;&nbsp;&nbsp; comparatively 
													&nbsp;&nbsp;&nbsp; in addition<br>
													in the same way &nbsp;&nbsp;&nbsp; in the 
													same manner<br>
													by the same token &nbsp;&nbsp;&nbsp; for 
													the same reason</span></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																	Common 
																	Contrast 
																	Signal Words 
																	and Phrases</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<div align="left">
											<table width="55%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													but &nbsp;&nbsp;&nbsp; yet &nbsp;&nbsp;&nbsp; though &nbsp;&nbsp;&nbsp; 
													although &nbsp;&nbsp;&nbsp; unless<br>
													unlike &nbsp;&nbsp;&nbsp; while &nbsp;&nbsp;&nbsp; besides 
													&nbsp;&nbsp;&nbsp; otherwise<br>
													opposite &nbsp;&nbsp;&nbsp; rather than &nbsp;&nbsp;&nbsp; 
													regardless<br>
													differ &nbsp;&nbsp;&nbsp; less than &nbsp;&nbsp;&nbsp; 
													more than &nbsp;&nbsp;&nbsp; however<br>
													instead &nbsp;&nbsp;&nbsp; even though &nbsp;&nbsp;&nbsp; 
													conversely<br>
													in contrast &nbsp;&nbsp;&nbsp; nevertheless 
													&nbsp;&nbsp;&nbsp; nonetheless<br>
													notwithstanding &nbsp;&nbsp;&nbsp; on the 
													other hand<br>
													on the contrary &nbsp;&nbsp;&nbsp; quite 
													the contrary</span></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	We can 
																	analyze two 
																	subjects by 
																	writing a 
																	paragraph or 
																	essay that 
																	compares and 
																	contrasts 
																	them. The 
																	short essay 
																	below is an 
																	example of 
																	this. Study 
																	the signal 
																	words and 
																	phrases used 
																	in this 
																	essay.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
																		<tr>
																			<td width="91%" align="center" valign="top" style="padding: 25px;">
																			<table border="0" width="100%" cellspacing="0" cellpadding="0">
																				<tr>
																					<td>
																					<p align="center"><font color="#CC0000" style="font-size: 16pt; text-decoration: underline">
																			AR 
																			Versus 
																			VR</font></td>
																				</tr>
																			</table>
																			<p align="justify">
																			<span style="font-size: 16pt">
																			<font color="#333333">
																			<br>
																			Augmented 
																			reality 
																			(AR) 
																			and 
																			virtual 
																			reality 
																			(VR) 
																			are 
																			two
																			</font>
																			<font color="#CC0000">
																			different</font><font color="#333333"> 
																			technologies
																			</font>
																			<font color="#CC0000">
																			but</font><font color="#333333"> 
																			they're
																			</font>
																			<font color="#CC0000">
																			equally</font><font color="#333333"> 
																			becoming 
																			more 
																			and 
																			more 
																			popular 
																			lately.<br>
																			<br>
																			AR 
																			is a 
																			technology 
																			that 
																			digitally 
																			enhances 
																			the 
																			real 
																			world 
																			by 
																			superimposing 
																			text, 
																			images, 
																			videos, 
																			and 
																			other 
																			digital 
																			assets 
																			over 
																			it. 
																			VR,
																			</font>
																			<font color="#CC0000">
																			on 
																			the 
																			other 
																			hand</font><font color="#333333">, 
																			is a 
																			technology 
																			that 
																			digitally 
																			simulates 
																			an 
																			imaginary 
																			world 
																			or 
																			environment. 
																			Thus, 
																			AR 
																			includes 
																			our 
																			physical 
																			world
																			</font>
																			<font color="#CC0000">
																			while</font><font color="#333333"> 
																			VR's 
																			world 
																			is 
																			completely 
																			digital.<br>
																			<br>
																			</font>
																			<font color="#CC0000">
																			Although</font><font color="#333333"> 
																			AR 
																			and 
																			VR 
																			are
																			</font>
																			<font color="#CC0000">
																			different</font><font color="#333333"> 
																			technologies, 
																			they
																			</font>
																			<font color="#CC0000">
																			share</font><font color="#333333"> 
																			some
																			</font>
																			<font color="#CC0000">
																			similarities</font><font color="#333333">. 
																			For 
																			instance, 
																			they
																			</font>
																			<font color="#CC0000">
																			both</font><font color="#333333"> 
																			utilize 
																			mobile 
																			gadgets 
																			to 
																			function. 
																			They
																			</font>
																			<font color="#CC0000">
																			also</font><font color="#333333"> 
																			have
																			</font>
																			<font color="#CC0000">
																			overlapping</font><font color="#333333"> 
																			applications 
																			in 
																			many 
																			fields 
																			such 
																			as 
																			marketing 
																			and 
																			education. 
																			AR 
																			and 
																			VR 
																			may 
																			even 
																			use
																			</font>
																			<font color="#CC0000">
																			the 
																			same</font><font color="#333333"> 
																			digital 
																			assets 
																			and 
																			features 
																			for 
																			their 
																			operation.<br>
																			<br>
																			</font>
																			<font color="#CC0000">
																			Despite</font><font color="#333333"> 
																			their
																			</font>
																			<font color="#CC0000">
																			similarities</font><font color="#333333">, 
																			AR 
																			and 
																			VR 
																			are 
																			used 
																			in
																			</font>
																			<font color="#CC0000">
																			different</font><font color="#333333"> 
																			ways. 
																			AR 
																			only 
																			needs 
																			a 
																			smartphone 
																			or 
																			tablet 
																			to 
																			digitally 
																			enhance 
																			the 
																			real 
																			world.
																			</font>
																			<font color="#CC0000">
																			In 
																			contrast</font><font color="#333333">, 
																			VR 
																			needs 
																			special 
																			goggles 
																			or 
																			headsets 
																			in 
																			order 
																			to 
																			immerse 
																			the 
																			user 
																			in 
																			its 
																			virtual 
																			world.<br>
																			<br>
																			We 
																			have 
																			barely 
																			scratched 
																			the 
																			potential 
																			of
																			</font>
																			<font color="#CC0000">
																			both</font><font color="#333333"> 
																			AR 
																			and 
																			VR 
																			to 
																			affect 
																			our 
																			lives.
																			</font>
																			<font color="#CC0000">
																			Like</font><font color="#333333"> 
																			the 
																			television 
																			and 
																			the 
																			personal 
																			computer 
																			decades 
																			ago, 
																			they
																			</font>
																			<font color="#CC0000">
																			too</font><font color="#333333"> 
																			will 
																			change 
																			the 
																			way 
																			we 
																			learn, 
																			earn, 
																			and 
																			have 
																			fun 
																			in 
																			the 
																			future.</font></span></td>
																		</tr>
											</table>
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
										</div>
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