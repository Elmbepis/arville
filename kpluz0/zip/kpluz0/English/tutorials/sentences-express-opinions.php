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
<title>Forming Sentences to Express Opinions - EnglishPluz.com</title>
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
										Forming Sentences<br>
										to Express Opinions</font></span><div align="center">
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
																	In the 
																	previous 
																	lesson, we 
																	learned how 
																	to construct 
																	sentences to 
																	give 
																	directions. 
																	In this 
																	lesson, we 
																	will learn 
																	how to 
																	construct 
																	sentences to 
																	express 
																	opinions.
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An opinion 
																	is a belief 
																	or judgment 
																	formed by a 
																	person about 
																	something. A 
																	person's 
																	opinion is 
																	not 
																	necessarily 
																	correct, so 
																	other people 
																	may or may 
																	not agree 
																	with it.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	It is 
																	important 
																	for us to 
																	let people 
																	know whether 
																	an idea 
																	we're 
																	bringing up 
																	is factual 
																	or just our 
																	opinion. We 
																	must 
																	therefore 
																	learn how to 
																	express our 
																	opinions 
																	properly.
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Common 
																	Phrases for 
																	Introducing 
																	Opinions</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We can use 
																	certain 
																	phrases to 
																	clearly 
																	introduce 
																	our opinions 
																	to other 
																	people.
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	In my 
																	opinion,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	going to the 
																	beach is 
																	better than 
																	hiking in 
																	the woods.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	example 
																	above, the 
																	phrase&nbsp; 
																	'in my 
																	opinion' was 
																	used to let 
																	the reader 
																	know that 
																	the rest of 
																	the sentence 
																	is just the 
																	speaker's 
																	opinion. 
																	Other people 
																	would then 
																	know right 
																	away that 
																	they may 
																	agree or not 
																	with the 
																	statement, 
																	since it is 
																	just an 
																	opinion.
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The table 
																	below lists&nbsp; 
																	common 
																	phrases used 
																	for 
																	introducing 
																	opinions.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Common 
																	Phrases Used 
																	for 
																	Introducing 
																	Opinions</b></font><b><font face="Arial" style="font-size: 16pt" color="#0000CC"><br>
																	&nbsp;</font></b></p>
											<div align="left">
											<table width="55%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													I think&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; I feel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; I 
													believe</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													I guess&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; I suppose&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
													I would say</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													in my opinion&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; in my 
													view</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													it seems to me&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; the way 
													I see it</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													it's my opinion&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; it's my 
													belief</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													my opinion is&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; to my 
													mind</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													from my perspective</span><br style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													from my point of view</span></span></p>
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="color: #333333; font-family: Arial; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240); font-size:16pt">
													my view of the matter</span></p>
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt; color: #333333; background-color: #FFFFF0">&nbsp;</span></td>
												</tr>
											</table>
												</div>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	Below are 
											examples of how to use these phrases&nbsp; 
											to introduce an opinion.
																	</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I feel that</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											we should buy this house instead of 
											that one.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	It is my 
											opinion that</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											Melissa is a better singer than 
											Loida.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	The way I 
											see it,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											this town needs a new school, not 
											another mall.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	4.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	From my 
											perspective,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											it would be easier to buy a costume 
											than to make one.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	5.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	To my mind,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											our mayor is not doing enough to 
											help the typhoon victims.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	6.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	My view of 
											the matter is that</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											neither of them qualified for this 
											job.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	To make the 
											statement of our opinions stronger, 
											we can use adverbs such as 'really', 
											'truly', 'definitely', and 
											'strongly'. Below are&nbsp; two 
											examples of how these words were 
											used to give strength to an opinion 
											statement.
																	</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. I
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	really</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											believe that sleeping in that 
											haunted mansion is a bad idea.
																	</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	2. I
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	definitely</font><font face="Arial" style="font-size: 16pt" color="#800080">&nbsp; 
											think that you should buy the red 
											dress instead of the blue one.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Asking for 
											Opinions</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, 
											we want to know what other people's 
											opinions are, or whether they agree 
											or disagree with our opinions. The 
											table below shows some phrases 
											commonly used to ask for other 
											people's opinions.
																	</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Common 
											Phrases Used to Ask for People's 
											Opinions</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	&nbsp;</font></p>
											<div align="left">
											<table width="40%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt">
													<font color="#333333">
													<span lang="EN-US">What's 
													your opinion on?<br>
													<br>
													How do you feel about?<br>
													<br>
													What do you think of?<br>
													<br>
													What are your thoughts on?<br>
													<br>
													What can you say about?</span></font></span></p>
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt; color: #BB0000">&nbsp;</span></td>
												</tr>
											</table>
												</div>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	Let's now 
											look at some examples of how these 
											phrases are used to ask for other 
											people's opinions.</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	What's your 
											opinion on</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											the government's anti-poverty 
											programs?</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	How do you 
											feel about</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											meeting your cousin for the first 
											time?</font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	What are 
											your thoughts on</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											plans to send people to Mars?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Agreeing 
											and Disagreeing with Others' 
											Opinions</b></font></p>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	It was 
											mentioned earlier that we shouldn't 
											always agree with other people's 
											opinions since opinions are not 
											necessarily correct. Let's now look 
											at ways to agree or disagree with 
											other people's opinions.<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Agreeing 
											with Other People's Opinions<br>
											</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											People find it comforting when you 
											agree with their opinions. As such, 
											it is easier to agree with another 
											person's opinion than to disagree 
											with it.<br>
											<br>
											Agreeing with an opinion may be as 
											simple as giving a short positive 
											response. Say, for example, that 
											your friend tells you, &quot;December is 
											my favorite month.&quot; You may agree by 
											saying 'mine too' or 'of course'.<br>
											<br>
											In more formal situations, you need 
											to express agreement using a 
											complete sentence. Here are some 
											simple sentences that you may use to 
											do so:<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Sentences 
											Commonly Used to Express Agreement</b></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
&nbsp;</font></p>
											<div align="left">
											<table width="40%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt">
													<span lang="EN-US" style="color: #333333; ">
													I agree [with you].<br>
													<br>
													I couldn't agree more.<br>
													<br>
													I have the same opinion.<br>
													<br>
													I feel the same way.<br>
													<br>
													I feel that way too.<br>
													<br>
													We're on the same side.<br>
													<br>
													I support your view.<br>
													<br>
													I'm in agreement with you.</span></span></p>
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt; color: #333333">&nbsp;</span></td>
												</tr>
											</table>
												</div>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
											Disagreeing with Other People's 
											Opinions<br>
											</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
											Disagreeing with someone's opinion 
											may not feel right if you don't do 
											it properly. The first rule to 
											remember is that you should always 
											respect a person's opinion, whether 
											you agree with it or not.<br>
											<br>
											Unless you're talking to a close 
											friend, simply saying &quot;you're wrong&quot; 
											may sound rude. Politely saying &quot;I 
											disagree&quot; or &quot;I don't agree&quot; is 
											better.<br>
											<br>
											There are, however, even more polite 
											ways to express disagreement. The 
											table below shows sentences that you 
											can use to express disagreement more 
											politely.<br>
											<br>
											<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Sentences 
											Commonly Used to Politely Express 
											Disagreement</b></font></p>
												<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<div align="left">
											<table width="40%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left:80">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt; color: #333333">
													I'm sorry but I disagree.<br>
													<br>
													I don't think I agree with 
													you.<br>
													<br>
													I have to disagree with you.<br>
													<br>
													I'm afraid I disagree.<br>
													<br>
													I beg to disagree.<br>
													<br>
													I beg to differ.<br>
													<br>
													I don't feel the same way.<br>
													<br>
													I have a different opinion.</span></p>
													<p style="margin-top: 0; margin-bottom: 0">
													<span style="font-size: 16pt; color: #333333">&nbsp;</span></td>
												</tr>
											</table>
												</div>
												<p style="margin: 0 80px" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	Note that 
											using the sentences above are not 
											enough; you must say them politely. 
											For example, saying &quot;I beg to 
											disagree&quot; harshly would sound rude.</font></p>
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