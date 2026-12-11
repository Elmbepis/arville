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
<title>Common and Proper Nouns - EnglishPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Common and Proper Nouns&nbsp; </font>
										</span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt; " color="#990000">
																	Common nouns</font><font face="Arial" style="font-size: 16pt" color="#333333"> are 
																	names that 
																	we use for 
																	people, 
																	places, things, 
																	or ideas in 
																	general. They 
																	are not 
																	names of 
																	anybody or 
																	anything 
																	in 
																	particular. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt; " color="#990000">
																	Proper nouns</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	are the 
																	names given 
																	to specific 
																	people, 
																	places, 
																	objects, and 
																	events.&nbsp;&nbsp; 
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
											Proper 
																	nouns are 
																	always </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">capitalized</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											no matter where they are in a 
											sentence.&nbsp; Common nouns are 
																	only </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">capitalized</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	when they are 
																	at the 
																	beginning of a 
											sentence.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 40px">
											<span style="font-weight: 700">
											<font color="#990000" face="Arial" style="font-size: 15pt">
																	PICTURES and 
																	their COMMON 
																	and PROPER 
																	NOUNS</font></span></p>
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 0; margin-bottom: 5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/rizal.jpg"></font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 0; margin-bottom:5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/church.jpg" style="border: 1px solid #C0C0C0"></font></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">
																	hero</font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 15pt">
																	church</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	proper noun:
																	</font>
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">
																	Jose Rizal</font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#333333" style="font-size: 15pt">
														proper noun: </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 15pt">
														Quiapo Church</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom: 5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/manila.jpg" style="border: 1px solid #C0C0C0"></font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom:5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/christmas.jpg" style="border: 1px solid #C0C0C0"></font></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	city</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	holiday</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	proper noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	Manila</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom:0">
														<font face="Arial" color="#333333" style="font-size: 15pt">
														proper noun: </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#800080">
														Christmas</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom: 5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/superman.jpg" width="231" height="190" style="border: 1px solid #C0C0C0"></font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom:5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/benji.jpg" style="border: 1px solid #C0C0C0"></font></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	superhero</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	dog</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	proper noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	Superman</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom:0">
														<font face="Arial" color="#333333" style="font-size: 15pt">
														proper noun: </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#800080">
														Benji</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom: 5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/mayon.jpg" style="border: 1px solid #C0C0C0" width="251" height="190"></font></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 40px; margin-bottom:5px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/taal-lake.jpg" style="border: 1px solid #C0C0C0" width="251" height="190"></font></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	volcano</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	common noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 15pt">
																	lake</font></span></td>
														</tr>
													<tr>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" color="#333333" style="font-size: 15pt">
																	proper noun:
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 15pt">
																	Mayon 
																	Volcano</font></span></td>
														<td width="300" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom:0">
														<font face="Arial" color="#333333" style="font-size: 15pt">
														proper noun: </font>
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 15pt">
														Taal Lake</font></span></td>
														</tr>
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font color="#333333" face="Arial" style="font-size: 13pt">
																	&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font color="#333333" face="Arial" style="font-size: 13pt">
																	&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More
																	Examples of 
																	COMMON NOUNS</font></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	apple</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	beach</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	berry</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	bird</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	body</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														bottle</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	bread</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	brick</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	brush</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	bucket</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	butter</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														cart</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	candy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	castle</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	cat</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	cereal</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	chair</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														coin</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	coffee</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	dog</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	do</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">ve</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														elf</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	eraser</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	faucet</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	f</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">older</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	ghost</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	glove</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	grape</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	ground</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	island</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	knife</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	leaf</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														mall</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	marble</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	meat</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	mitten</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	needle</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	peach</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	pearl</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	pencil</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	piano</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	pillow</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	potato</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	prince</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	puppy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	rifle</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	scarf</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														shark</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	spoon</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	stove</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	thumb</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	tomato</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	tooth</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	truck</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														tune</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	turkey</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	wallet</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	wheel</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	wrench</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	wrist</font></td>
													</tr>
												</table>
											<table border="0" width="560" cellspacing="0" cellpadding="0" style="border-style:solid; border-color:#C0C0C0; margin-left:0">
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More 
																	Examples of PROPER NOUNS 
																	- PEOPLE</font></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	Andrew</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	Mrs. Santos</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	Einstein</font></span></td>
													</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Mr. Castro</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Carlos</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Ninoy Aquino</font></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Emily</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Manny Pacquiao</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Edward</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Auntie Letty</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Maria</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Jeffrey</font></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Mozart</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Shakespeare</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Uncle Ramon</font></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Lyndon</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														President Ramos</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Leonardo</font></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Gen. MacArthur</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Tito Boy</font></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Dr. Torres</font></td>
													</tr>
													</table>
											<table border="0" width="560" cellspacing="0" cellpadding="0" style="border-style:solid; border-color:#C0C0C0; margin-left:0">
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More 
																	Examples of PROPER NOUNS 
																	- PLACES</font></p>
												<table border="0" width="500" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Philippines</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Davao</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	Makati</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														San Agustin Church</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Manila Zoo</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Batangas</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Luzon</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	SM Mall of 
														Asia</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														San Andres Street</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	Luneta</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Korea</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														North America</font></span></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														<span class="st">
														<em style="font-style: normal; font-weight: 700">
														Roxas Boulevard</em></span></font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Australia</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Europe</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														The Mind Museum</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														Boracay</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	New York</font></td>
													</tr>
													<tr>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														St. Anthony School</font></td>
														<td width="249" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">
																	Palawan</font></td>
													</tr>
													</table>
											<table border="0" width="560" cellspacing="0" cellpadding="0" style="border-style:solid; border-color:#C0C0C0; margin-left:0">
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More 
																	Examples of PROPER NOUNS</font></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Monday</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														New Year</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Saturday</font></span></td>
													</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														January</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Pacific Ocean</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Google</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Mercury</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Italian</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Saturn</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Batman</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Sulu Sea</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														August</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Neptune</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Thursday</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Toyota</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Jollibee</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Pepsi</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														July</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														November</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														American</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Jupiter</font></span></td>
														</tr>
													<tr>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Pagsanjan Falls</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Easter</font></span></td>
														<td width="186" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 15pt" color="#333333">
														Wednesday</font></span></td>
													</tr>
													</table>
											<table border="0" width="560" cellspacing="0" cellpadding="0" style="border-style:solid; border-color:#C0C0C0; margin-left:0">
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