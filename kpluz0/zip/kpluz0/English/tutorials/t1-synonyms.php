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
<title>Synonyms - EnglishPluz.com</title>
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
										<font face="Arial" style="font-size: 32pt" color="#990000">
										SYNONYMS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											<em style="font-style: normal">
											Synonyms</em></font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											are words&nbsp;with the same 
											meaning.
											</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/happy2.jpg" style="border: 1px solid #C0C0C0"></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/delicious.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<font face="Arial" color="#800080">
														<span style="font-size: 17pt; font-weight: 700">
														happy, merry, joyful</span></font></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														delicious, tasty</font></span></td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/big.jpg" style="border: 1px solid #C0C0C0" width="235" height="170"></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/old2.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														big</font></span><font face="Arial" color="#800080"><span style="font-size: 17pt; font-weight: 700">, 
														large, </span></font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														huge</font></span></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<font face="Arial" color="#800080">
														<span style="font-size: 17pt; font-weight: 700">
														old, aged, elderly</span></font></td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/sad2.jpg" style="border: 1px solid #C0C0C0"></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<img border="0" src="../images/adjectives/strange.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<font face="Arial" color="#800080">
														<span style="font-size: 17pt; font-weight: 700">
														sad, unhappy, gloomy</span></font></td>
														<td align="center" width="300">
														<p style="margin-left: 10px; margin-right: 10px">
														<font face="Arial" color="#800080">
														<span style="font-size: 17pt; font-weight: 700">
														odd, strange, </span>
														</font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														unusual</font></span></td>
													</tr>
												</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 0px; margin-top: 10px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	More
																	Examples of 
																	SYNONYMS</font></p>
																	<table width="550" cellspacing="0" cellpadding="0" style="border: 1px solid #C0C0C0; ; margin-left:0">
																		<tr>
																			<td align="center" width="22%" style="border: 1px solid #C0C0C0">
																			<p style="margin-top: 5px; margin-bottom: 5px">
																			<font face="Arial" color="#990000">
																			<span style="font-size: 16pt; font-weight: 700">
																			word</span></font></td>
																			<td align="center" width="77%" style="border: 1px solid #C0C0C0">
																			<p style="margin-top: 5px; margin-bottom: 5px">
																			<font face="Arial" color="#990000">
																			<span style="font-size: 16pt; font-weight: 700">
																			synonyms</span></font></td>
																		</tr>
																		<tr>
																			<td align="center" width="22%" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			beautiful</font></td>
																			<td align="center" width="77%" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			attractive, 
																			pretty, 
																			lovely</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																			big</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			large, 
																			huge, 
																			great, 
																			giant, 
																			jumbo</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			false</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			untrue, 
																			unreal, 
																			fake</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			fast</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			quick, 
																			speedy, 
																			swift, 
																			rapid</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			foe</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			enemy, 
																			rival, 
																			opponent</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			friend</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			chum, 
																			pal, 
																			buddy</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			happy</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			glad,
																			jolly, 
																			joyful, 
																			merry, 
																			cheerful</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			honest</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			truthful, 
																			frank, 
																			genuine, 
																			sincere</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			kind</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			nice,
																			loving, 
																			caring</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			mean</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			unkind, 
																			rude, 
																			cruel, 
																			nasty</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			old</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			aged, 
																			elderly, 
																			ancient
																			</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			poor</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			needy, 
																			moneyless, 
																			penniless, 
																			broke</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			rich</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			wealthy, 
																			moneyed, well-off</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			sad</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			unhappy, lonely, 
																			gloomy, 
																			glum</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			shy</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#333333" style="font-size: 16pt; ">
																			bashful, 
																			coy, 
																			timid</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																			small</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			little, 
																			mini, 
																			tiny, 
																			wee</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			smart</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			bright, 
																			wise, 
																			clever, 
																			brainy</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			strong</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			mighty, 
																			tough, 
																			sturdy</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" color="#800080" style="font-size: 16pt; font-weight:700">
																			stupid</font></td>
																			<td width="77%" align="center" height="24" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			dull, 
																			dumb, 
																			foolish</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																			true</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			correct, 
																			right, 
																			real, 
																			truthful</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			weak</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			frail, 
																			puny, 
																			feeble, 
																			flimsy, 
																			fragile</font></td>
																		</tr>
																		<tr>
																			<td width="22%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
																			weird</font></td>
																			<td width="77%" align="center" style="border: 1px solid #C0C0C0">
																			<p style="margin:3px 10px; ">
																			<font face="Arial" style="font-size: 16pt; " color="#333333">
																			odd, 
																			strange, 
																			unusual</font></td>
																		</tr>
											</table>
												<p style="margin: 0 80px">
												<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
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