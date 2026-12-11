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
<title>Short and Long Vowels - EnglishPluz.com</title>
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
										SHORT and LONG VOWELS&nbsp; </font>
										</span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	A </font>
																	<font face="Arial" style="font-size: 16pt" color="#990000"> 
																	long vowel</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	is a vowel 
																	that is 
																	pronounced 
																	the same as 
																	its name. 
																	For example, 
																	the long 'u' 
																	is 
																	pronounced 
																	like 'you'. 
																	The long 'i' 
																	is 
																	pronounced 
																	like 'I'.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	A vowel that 
																	is 
																	pronounced 
																	shorter than 
																	a long vowel 
																	is a </font>
																	<font face="Arial" style="font-size: 16pt" color="#990000"> 
																	short vowel</font><font face="Arial" style="font-size: 16pt" color="#333333">.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
												<table border="0" width="500" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" size="6" color="#800080">
														SHORT</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" size="6" color="#800080">
														LONG</font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														&nbsp;</td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	&nbsp;<img border="0" src="../images/nouns/calf.jpg" width="180" height="160" style="border: 1px solid #C0C0C0"></font></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	&nbsp;<img border="0" src="../images/nouns/cake.jpg" width="150" height="128"></font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	c</font><font face="Arial" style="font-size: 22pt" color="#CC0066">a</font><font face="Arial" style="font-size: 22pt" color="#333333">lf</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	short 'a'</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	c</font><font face="Arial" style="font-size: 22pt" color="#CC0066">a</font><font face="Arial" style="font-size: 22pt" color="#333333">ke</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	long 'a'</font></span></td>
														</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	&nbsp;</td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	&nbsp;<img border="0" src="../images/nouns/bed.jpg" width="169" height="113" style="border: 1px solid #C0C0C0"></font></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	&nbsp;<img border="0" src="../images/nouns/beads.jpg" width="200" height="133"></font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#333333" style="font-size: 22pt">
																	b</font><font face="Arial" color="#CC0066" style="font-size: 22pt">e</font><font face="Arial" color="#333333" style="font-size: 22pt">d</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	short 'e'</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	b</font><font face="Arial" style="font-size: 22pt" color="#CC0066">e</font><font face="Arial" style="font-size: 22pt" color="#333333">ads</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	long 'e'</font></span></td>
														</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	&nbsp;</td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	&nbsp;<img border="0" src="../images/verbs/kick.jpg" width="184" height="163" style="border: 1px solid #C0C0C0"></font></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	&nbsp;<img border="0" src="../images/nouns/bike.jpg" width="200" height="125" style="border: 1px solid #C0C0C0"></font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	k</font><font face="Arial" style="font-size: 22pt" color="#CC0066">i</font><font face="Arial" style="font-size: 22pt" color="#333333">ck</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	short 'i'</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	b</font><font face="Arial" style="font-size: 22pt" color="#CC0066">i</font><font face="Arial" style="font-size: 22pt" color="#333333">ke</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	long 'i'</font></span></td>
														</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	&nbsp;</td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	&nbsp;<img border="0" src="../images/nouns/fox.jpg" width="200" height="153" style="border: 1px solid #C0C0C0"></font></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	&nbsp;<img border="0" src="../images/nouns/boat.jpg" width="200" height="151" style="border: 1px solid #C0C0C0"></font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	f</font><font face="Arial" style="font-size: 22pt" color="#CC0066">o</font><font face="Arial" style="font-size: 22pt" color="#333333">x</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	short 'o'</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	b</font><font face="Arial" style="font-size: 22pt" color="#CC0066">o</font><font face="Arial" style="font-size: 22pt" color="#333333">at</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	long 'o'</font></span></td>
														</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	&nbsp;</td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	&nbsp;<img border="0" src="../images/nouns/hut.jpg" width="200" height="133" style="border: 1px solid #C0C0C0"></font></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	&nbsp;<img border="0" src="../images/nouns/mule.jpg" style="border: 1px solid #C0C0C0"></font></span></td>
													</tr>
													<tr>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	h</font><font face="Arial" style="font-size: 22pt" color="#CC0066">u</font><font face="Arial" style="font-size: 22pt" color="#333333">t</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	short 'u'</font></span></td>
														<td width="279" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 22pt" color="#333333">
																	m</font><font face="Arial" style="font-size: 22pt" color="#CC0066">u</font><font face="Arial" style="font-size: 22pt" color="#333333">le</font></span><p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	long 'u'</font></span></td>
														</tr>
													</table>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	Examples of 
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Words with 
																	Short Vowels</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	short 'a'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<div class="pw-hidden-cp">
															<p style="margin: 20px 10px; ">
															<b>
															<font face="Arial" style="font-size: 15pt" color="#800080">a</font><font face="Arial" style="font-size: 15pt" color="#333333">ct, 
															</font>
															<font face="Arial" style="font-size: 15pt" color="#800080">a</font><font face="Arial" style="font-size: 15pt" color="#333333">sk, b<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, b<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, b<font face="Arial" style="font-size: 15pt" color="#800080">a</font>g, 
															c<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, c<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, c<font face="Arial" style="font-size: 15pt" color="#800080">a</font>b, f<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, f<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, f<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, 
															g<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, g<font face="Arial" style="font-size: 15pt" color="#800080">a</font>b, 
															g<font face="Arial" style="font-size: 15pt" color="#800080">a</font>s, 
															h<font face="Arial" style="font-size: 15pt" color="#800080">a</font>m, h<font face="Arial" style="font-size: 15pt" color="#800080">a</font>s, h<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, h<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, 
															j<font face="Arial" style="font-size: 15pt" color="#800080">a</font>b, j<font face="Arial" style="font-size: 15pt" color="#800080">a</font>m, l<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, 
															l<font face="Arial" style="font-size: 15pt" color="#800080">a</font>g, l<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, m<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, m<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, 
															m<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, m<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, n<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, p<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, 
															p<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, p<font face="Arial" style="font-size: 15pt" color="#800080">a</font>l, r<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, r<font face="Arial" style="font-size: 15pt" color="#800080">a</font>m, 
															r<font face="Arial" style="font-size: 15pt" color="#800080">a</font>g, r<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, s<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, s<font face="Arial" style="font-size: 15pt" color="#800080">a</font>g, 
															s<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, s<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, t<font face="Arial" style="font-size: 15pt" color="#800080">a</font>b, t<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, 
															t<font face="Arial" style="font-size: 15pt" color="#800080">a</font>d, t<font face="Arial" style="font-size: 15pt" color="#800080">a</font>g, t<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p, v<font face="Arial" style="font-size: 15pt" color="#800080">a</font>n, 
															v<font face="Arial" style="font-size: 15pt" color="#800080">a</font>t, y<font face="Arial" style="font-size: 15pt" color="#800080">a</font>m, z<font face="Arial" style="font-size: 15pt" color="#800080">a</font>p</b></div>
														</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	short 'e'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<div class="pw-hidden-cp">
															<p style="margin: 20px 10px; ">
															<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
															b<font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">d, b<font face="Arial" style="font-size: 15pt" color="#800080">e</font>g, b<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, d<font face="Arial" style="font-size: 15pt" color="#800080">e</font>n, 
															f<font face="Arial" style="font-size: 15pt" color="#800080">e</font>d, g<font face="Arial" style="font-size: 15pt" color="#800080">e</font>m, g<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, g<font face="Arial" style="font-size: 15pt" color="#800080">e</font>l, 
															h<font face="Arial" style="font-size: 15pt" color="#800080">e</font>n, 
															j<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, k<font face="Arial" style="font-size: 15pt" color="#800080">e</font>g, 
															l<font face="Arial" style="font-size: 15pt" color="#800080">e</font>d, l<font face="Arial" style="font-size: 15pt" color="#800080">e</font>g, l<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, m<font face="Arial" style="font-size: 15pt" color="#800080">e</font>n, 
															m<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, n<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, p<font face="Arial" style="font-size: 15pt" color="#800080">e</font>n, p<font face="Arial" style="font-size: 15pt" color="#800080">e</font>g, 
															p<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, r<font face="Arial" style="font-size: 15pt" color="#800080">e</font>d, s<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, t<font face="Arial" style="font-size: 15pt" color="#800080">e</font>n, 
															y<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t, w<font face="Arial" style="font-size: 15pt" color="#800080">e</font>d, w<font face="Arial" style="font-size: 15pt" color="#800080">e</font>t</div>
														</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	short 'i'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<div class="pw-hidden-cp">
															<p style="margin: 20px 10px; ">
															<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
															b<font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">n, b<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, b<font face="Arial" style="font-size: 15pt" color="#800080">i</font>g, b<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, 
															d<font face="Arial" style="font-size: 15pt" color="#800080">i</font>m, d<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, d<font face="Arial" style="font-size: 15pt" color="#800080">i</font>g, d<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, 
															f<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, f<font face="Arial" style="font-size: 15pt" color="#800080">i</font>g, f<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, 
															h<font face="Arial" style="font-size: 15pt" color="#800080">i</font>m, h<font face="Arial" style="font-size: 15pt" color="#800080">i</font>s, h<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, 
															h<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, h<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, 
															k<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, k<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, k<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, 
															l<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, l<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, l<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, n<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, 
															p<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, p<font face="Arial" style="font-size: 15pt" color="#800080">i</font>g, p<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, r<font face="Arial" style="font-size: 15pt" color="#800080">i</font>m, 
															r<font face="Arial" style="font-size: 15pt" color="#800080">i</font>d, r<font face="Arial" style="font-size: 15pt" color="#800080">i</font>g, r<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, s<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, 
															s<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, s<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, t<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, t<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p, 
															w<font face="Arial" style="font-size: 15pt" color="#800080">i</font>n, w<font face="Arial" style="font-size: 15pt" color="#800080">i</font>t, z<font face="Arial" style="font-size: 15pt" color="#800080">i</font>p</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	short 'o'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<div class="pw-hidden-cp">
															<p style="margin: 20px 10px; ">
															<font face="Arial" style="font-size: 15pt; font-weight:700" color="#333333">c<font face="Arial" style="font-size: 15pt" color="#800080">o</font>d, c<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, 
															c<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, c<font face="Arial" style="font-size: 15pt" color="#800080">o</font>p, d<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, d<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, 
															f<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, g<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, h<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, h<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, 
															j<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, j<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, 
															l<font face="Arial" style="font-size: 15pt" color="#800080">o</font>g, 
															l<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, 
															m<font face="Arial" style="font-size: 15pt" color="#800080">o</font>b, 
															m<font face="Arial" style="font-size: 15pt" color="#800080">o</font>p, n<font face="Arial" style="font-size: 15pt" color="#800080">o</font>d, n<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, p<font face="Arial" style="font-size: 15pt" color="#800080">o</font>d, 
															p<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, r<font face="Arial" style="font-size: 15pt" color="#800080">o</font>d, r<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, s<font face="Arial" style="font-size: 15pt" color="#800080">o</font>n, 
															t<font face="Arial" style="font-size: 15pt" color="#800080">o</font>n, t<font face="Arial" style="font-size: 15pt" color="#800080">o</font>t, t<font face="Arial" style="font-size: 15pt" color="#800080">o</font>p, 
															w<font face="Arial" style="font-size: 15pt" color="#800080">o</font>n</div>
														</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	short 'u'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<div class="pw-hidden-cp">
															<p style="margin: 20px 10px; ">
															<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
															b<font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">n, 
															b<font face="Arial" style="font-size: 15pt" color="#800080">u</font>s, b<font face="Arial" style="font-size: 15pt" color="#800080">u</font>d, 
															b<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, b<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, 
															c<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, 
															c<font face="Arial" style="font-size: 15pt" color="#800080">u</font>p, d<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, f<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, g<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, 
															g<font face="Arial" style="font-size: 15pt" color="#800080">u</font>m, g<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, h<font face="Arial" style="font-size: 15pt" color="#800080">u</font>m, h<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, 
															h<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, j<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, j<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, l<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, 
															m<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, n<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, n<font face="Arial" style="font-size: 15pt" color="#800080">u</font>t, p<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, 
															p<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, p<font face="Arial" style="font-size: 15pt" color="#800080">u</font>p, r<font face="Arial" style="font-size: 15pt" color="#800080">u</font>b, r<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, 
															r<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g, 
															s<font face="Arial" style="font-size: 15pt" color="#800080">u</font>n, s<font face="Arial" style="font-size: 15pt" color="#800080">u</font>m, t<font face="Arial" style="font-size: 15pt" color="#800080">u</font>g</div>
														</td>
													</tr>
													</table>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	Examples of 
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Words with 
																	Long Vowels</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	long 'a'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin:20px 10px; ">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														b</font><font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font><font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">ke, 
														c<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ge, c<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, 
														c<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ve, d<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, f<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ce, 
														g<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, g<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ve, 
														l<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, l<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, 
														m<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, 
														m<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ne, m<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ze, n<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>me, 
														p<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ge, r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, 
														s<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>fe, t<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, t<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>le, t<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>pe, v<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ne, 
														w<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>de, w<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ge, w<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, bl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>de, bl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>me, br<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ce, br<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, br<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ve, ch<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>se, cr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ne, cr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, dr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>pe, fl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>me, gr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>de, gr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>pe, pl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ce, pl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ne, pl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, sk<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>te, sn<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ke, sp<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ce, wh<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>le</font></p>
														<p style="margin:20px 10px; ">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>id, <font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>im, 
														b<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>it, f<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, g<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, h<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, j<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, m<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, p<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, 
														r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, s<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, t<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, 
														w<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>it, br<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, ch<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, cl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>im, d<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>isy, dr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, gr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, p<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>int, pl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, qu<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ise, sn<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il,
														st<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, tr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>il, tr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in, w<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>ist, r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>isin, str<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>in</font></p>
														<p style="margin:20px 10px; ">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">
														b<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, d<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, h<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, j<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, l<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, p<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, r<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, s<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, 
														cl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, pl<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, pr<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, st<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font>y, 
														tr</font><font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">a</font><font face="Arial" style="font-size: 15pt; font-weight: 700" color="#333333">y</p></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	long 'e'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<div class="pw-hidden-cp">
															<p style="margin:20px 10px; ">
															<b>
																	<font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, p</font><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">a, s</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">a, t</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">a, 
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">am, 
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">an, b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, d</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">al, 
															</font> 
															<font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, </font> 
															<font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">asy, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">a, 
															h</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">al, h</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ap, h</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, 
															l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">af, l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, 
															l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">an, l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ap, m</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">al, 
															m</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">an, m</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, n</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, 
															p</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, r</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, s</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">al, s</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, t</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">am, 
															w</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, b</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, ch</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ap, cl</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">an, dr</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">am, 
															f</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ast, 
															j</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ans, l</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">av</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">, p</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ac</font><font face="Arial" style="font-size: 15pt">e</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															p</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, r</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, sn</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, 
															sp</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, t</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, t</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">as</font><font face="Arial" style="font-size: 15pt">e</font><font face="Arial" style="font-size: 15pt" color="#333333">, tr</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at, 
															w</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">av</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">, wh</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">at </font></font></b>
															<p style="margin:20px 10px; ">
															<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
															<font face="Arial" style="font-size: 15pt" color="#333333">
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															s</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">f, 
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">p, 
															d</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">p, 
															f</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">d, 
															f</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">l, 
															f</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">t, 
															fr</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															gl</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															h</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">d, 
															h</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">l, 
															j</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">p, 
															k</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">p, 
															kn</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">, 
															m</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">t, 
															n</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">d, 
															p</font><font face="Arial" style="font-size: 15pt" color="#800080">ee</font><font face="Arial" style="font-size: 15pt" color="#333333">k, 
															p</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font></font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">l</font></b><p style="margin:20px 10px; ">
															<font face="Arial" style="font-size: 16pt" color="#333333">
															<b>
																	<font face="Arial" style="font-size: 15pt" color="#333333">
															h</font><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">re, 
															th</font></b></font><b><font face="Arial" style="font-size: 15pt" color="#800080">e</font><font face="Arial" style="font-size: 15pt" color="#333333">me</font></b><font face="Arial" style="font-size: 16pt" color="#333333"></div>
														</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	long 'i'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin:20px 10px; ">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, b</font><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, b</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">te, d</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ve, f</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">le, f</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, f</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">re, f</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ve, h</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, h</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, h</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">re, h</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ve, 
																	</font> 
																	<font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">tem, k</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">te, l</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, l</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">fe, l</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, l</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, m</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, n</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, n</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, p</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">le, p</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, p</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, r</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, r</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, r</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, r</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">se, s</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, s</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ze, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">le, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">me, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">re, v</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, w</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, w</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">fe, w</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, w</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">re, w</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">se, al</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, br</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, ch</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">me, dr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ve, gl</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, kn</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">fe, pr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, pr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ze, sh</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, sl</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ce, sl</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">de, sm</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">le</font></font></b><p style="margin:20px 10px; ">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#333333">wh</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">te, h</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">gh, l</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, m</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, n</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, r</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, s</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght, br</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ght</font></b></font><p style="margin:20px 10px; ">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#333333">p</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">e, t</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">e, cr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ed, tr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ed, dr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ed, fr</font><font face="Arial" style="font-size: 15pt" color="#800080">i</font><font face="Arial" style="font-size: 15pt" color="#333333">ed</b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	long 'o'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center" bgcolor="#F0F0F0">
														<div class="pw-hidden-cp">
															<p style="margin:20px 10px; ">
															<b>
																	<font face="Arial" style="font-size: 15pt" color="#333333">
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, </font>
															<font face="Arial" style="font-size: 16pt" color="#333333">
															<font face="Arial" style="font-size: 15pt" color="#333333">c</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, c</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, d</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">me, d</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, h</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">le, h</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">me, h</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, h</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, j</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, m</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">le, n</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, n</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">te, p</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">le, p</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">be, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">de, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">pe, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, w</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, z</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, al</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, aw</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, br</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, ch</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, ch</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, cl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">se, dr</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ve, fr</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ze, gl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">be, ph</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, sm</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, sp</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, st</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, st</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ve</font></font></b><p style="margin:20px 10px; ">
															<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
															<font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, </font> 
															<font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, b</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, c</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">al, c</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, g</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, l</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, l</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">af, l</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">an, </font> 
															<font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">am, s</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, s</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ap, t</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ad, cl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ak, c</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ach, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">at, t</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">ast</font></font></b><p style="margin:20px 10px; ">
															<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
															<font face="Arial" style="font-size: 15pt" color="#333333">
															b</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, r</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, l</font></font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, m</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, 
															</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
															<font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">wn, t</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, bl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, b</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">wl, cr</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, gl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, gr</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, kn</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, sh</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, sl</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, sn</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, arr</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w, bel</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">w</font></font></b><p style="margin:20px 10px; ">
															<font face="Arial" style="font-size: 16pt" color="#333333"> 
															<b>
																	<font face="Arial" style="font-size: 15pt" color="#333333">
															t</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">e, f</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">e, 
															h</font><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">e, </font>
															</font>
															<font face="Arial" style="font-size: 15pt" color="#333333"> 
															d</font><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">e, </font>
															</font>
															<font face="Arial" style="font-size: 15pt" color="#333333"> 
															r</font><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 15pt" color="#800080">o</font><font face="Arial" style="font-size: 15pt" color="#333333">e</font></b><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 16pt" color="#333333"></div>
														</td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	long 'u'</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin:20px 10px; ">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">se, c</font><font face="Arial" style="font-size: 16pt" color="#333333"><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">be, c</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">te, d</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, f</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">se, h</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">ge, m</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">le, m</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">te, r</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">de, r</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">le, t</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">be, t</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">ne, ch</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">te, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">ke, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">me, fl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">te, d</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">e, gl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">e, cl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">e, bl</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">e</font></font></b><p style="margin:20px 10px; ">
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	b</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">gle, c</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">pid, h</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">man, m</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">sic, d</font><font face="Arial" style="font-size: 15pt" color="#800080">u</font><font face="Arial" style="font-size: 15pt" color="#333333">ty, </font>
																	</font>
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	u</font><font face="Arial" style="font-size: 15pt" color="#333333">nit</b></td>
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