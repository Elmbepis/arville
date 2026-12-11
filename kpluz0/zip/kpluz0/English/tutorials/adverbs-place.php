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
<title>Adverbs of Place - EnglishPluz.com</title>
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
										Adverbs of Place</font></span>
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
																	In the last 
																	lesson, we 
																	learned what 
																	adverbs of 
																	manner are. 
																	In this 
																	lesson, we 
																	will take a 
																	look at 
																	adverbs of 
																	place.<br>
																	<br>
																	Adverbs of 
																	place are 
																	adverbs that 
																	describe 
																	where the 
																	action of a 
																	verb 
																	happens. 
																	They may 
																	also express 
																	the 
																	direction or 
																	distance of 
																	the action.<br>
																	<br>
																	Adverbs of 
																	place are 
																	usually 
																	found 
																	immediately 
																	after the 
																	verb that 
																	they are 
																	describing.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Edward ran</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	outside</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'outside' is 
																	an adverb of 
																	place that 
																	describes 
																	where the 
																	verb 'ran' 
																	happened.<br>
																	<br>
																	Let's now 
																	look at more 
																	sentences 
																	with adverbs 
																	of place to 
																	really 
																	understand 
																	how they are 
																	used.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	1. Dinna 
																	went 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	inside</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	a while ago.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'inside' is 
																	an adverb of 
																	place that 
																	describes 
																	where Dinna 
																	went.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	2. He saw 
																	the kid hide 
																	the toy 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	there</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'there' 
																	is an adverb 
																	of place 
																	that 
																	describes 
																	where the 
																	kid hid the 
																	toy.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	3. 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	Up</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	went all the 
																	balloons.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'up' is 
																	an adverb of 
																	place that 
																	gives the 
																	direction of 
																	the 
																	balloons.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	4. This 
																	electric car 
																	can travel</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	far</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'far' 
																	describes 
																	the distance 
																	that the 
																	electric car 
																	can travel.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	5. Joey 
																	looked for 
																	his wallet</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	everywhere</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'everywhere' 
																	is saying 
																	that Joey 
																	looked for 
																	his wallet 
																	in every 
																	place he 
																	could think 
																	of.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	6. This 
																	mountain 
																	trail leads</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	nowhere</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'nowhere' is 
																	describing 
																	the verb 
																	'lead' to 
																	say that the 
																	trail won't 
																	bring you to 
																	any 
																	particular 
																	place.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	7. The 
																	bicycle hit 
																	the cart</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	sideways</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'sideways' 
																	gives the 
																	direction of 
																	how the 
																	bicycle hit 
																	the cart.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	8. The men 
																	built the 
																	house</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	nearby</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'nearby' is 
																	saying that 
																	the men 
																	built the 
																	house in a 
																	place that 
																	isn't far.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	9. The noisy 
																	plane flew</font><font face="Arial" style="font-size: 16pt" color="#990000"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	eastward</font><font face="Arial" style="font-size: 16pt" color="#800080">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'eastward' 
																	gives the 
																	direction in 
																	which the 
																	plane flew.<br>
																	<br>
																	10. Tom 
																	works 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	abroad</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	as a 
																	teacher.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 
																	'abroad' is 
																	saying that 
																	Tom works as 
																	a teacher in 
																	a foreign 
																	country.<br>
																	<br>
																	Adverbs are 
																	not always a 
																	single word. 
																	Some phrases 
																	may serve as 
																	an adverb.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Pedro walked</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	past the 
																	bank</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	and kept 
																	going</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	to the end 
																	of the 
																	street</font><font face="Arial" style="font-size: 16pt" color="#800000">.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrases 
																	'past the 
																	bank' and 
																	'to the end 
																	of the 
																	street' 
																	serve as 
																	adverbs of 
																	place. 
																	Phrases that 
																	serve as 
																	adverbs are 
																	called 
																	adverbial 
																	phrases.&nbsp; 
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#0000CC">
																	List of 
																	Common 
																	Adverbs of 
																	Place</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000FF">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<table align="center" width="738" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													about</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													above</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													abroad</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													anywhere</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													away</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													back</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													backwards</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													behind</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													below</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													down</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													downhill</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													downstairs</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													downwards</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													east</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													elsewhere</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													everywhere</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													far</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													here</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													in</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													indoors</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													inside</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													inwards</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													near</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													nearby</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													north</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													nowhere</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													off</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													on</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													out</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													outside</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													over</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sideways</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													somewhere</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													south</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													there</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													under</span></td>
												</tr>
												<tr>
													<td align="justify" width="187">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													up</span></td>
													<td align="justify" width="159">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													upstairs</span></td>
													<td align="justify" width="201">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													upwards</span></td>
													<td align="justify" width="181">
													<p style="margin: 5px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													west</span></td>
												</tr>
											</table>
&nbsp;<p style="margin: 0 80px">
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