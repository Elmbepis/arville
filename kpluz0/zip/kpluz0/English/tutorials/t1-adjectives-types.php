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
<title>Kinds of Adjectives - EnglishPluz.com</title>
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
										Kinds of Adjectives </font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#990000">
																	Adjectives</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	are words 
											that we use to describe 
																	nouns.&nbsp; </font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
																	We can 
											describe nouns in different ways.&nbsp; 
											That's why there are different kinds of
																	adjectives.</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Most adjectives describe a 
											characteristic. Shape, color, and 
											size are examples of 
											characteristics.</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Adjectives that describe 
											characteristics are called </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'adjectives of quality'</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
											<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	Examples of 
																	ADJECTIVES 
											of QUALITY</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;
											</font></span></p>
												<table border="0" width="550" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/elephant.jpg" width="189" height="150"></td>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/tractor.jpg" width="200" height="146" style="border: 1px solid #C0C0C0"></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														big</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														heavy</font></span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														This elephant is </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														big</font></span><font face="Arial" style="font-size: 13pt" color="#333333">.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														A tractor is </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														heavy</font></span><font face="Arial" style="font-size: 13pt" color="#333333">.</font></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/apple.jpg" width="160" height="160" style="border: 1px solid #C0C0C0"></td>
														<td width="325" align="center" valign="bottom">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/hot.jpg" width="169" height="127"></font></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														red</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														hot</font></span></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														This is a </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														red</font></span><font face="Arial" style="font-size: 13pt" color="#333333"> 
														apple.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														The fire is </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														hot</font></span><font face="Arial" style="font-size: 13pt" color="#333333">.</font></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; ">
														<img border="0" src="../images/adjectives/fat.jpg" width="200" height="183" style="border: 1px solid #C0C0C0"></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; " align="center">
														<img border="0" src="../images/adjectives/shiny.jpg" width="200" height="139" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														fat</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														shiny</font></span></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
																	My dog is </font>
														<font face="Arial" style="font-size: 13pt; font-weight:700" color="#800080">
																	fat</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														His shoes are </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														shiny</font></span><font face="Arial" style="font-size: 13pt" color="#333333">.</font></td>
													</tr>
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Some adjectives describe the amount 
											of a noun without using numbers.&nbsp; 
											These adjectives are called </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'adjectives of quantity'</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
											<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	Examples of 
																	ADJECTIVES 
											of QUANTITY</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;
											</font></span></p>
												<table border="0" width="550" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/fruits.jpg" width="200" height="142" style="border: 1px solid #C0C0C0"></td>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/adjectives/few.jpg" width="183" height="122" style="border: 1px solid #C0C0C0"></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														many</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														few</font></span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														We have </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														many</font></span><font face="Arial" style="font-size: 13pt" color="#333333"> 
														fruits.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														Few</font></span><font face="Arial" style="font-size: 13pt" color="#333333"> 
														people went to the 
														beach.</font></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/rice2.jpg" style="border: 1px solid #C0C0C0"></td>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/catsup2.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														much</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														little</font></span></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														We have </font>
														<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#800080">
														much</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
														rice.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														There's </font>
														<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#800080">
														little</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
														catsup left.</font></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; ">
														<img border="0" src="../images/nouns/birds.jpg"></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; " align="center">
														<img border="0" src="../images/nouns/money2.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														all</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														enough</font></span></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
																	<font face="Arial" style="font-size: 13pt; font-weight:700" color="#800080">
																	ALL</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
														birds have feathers.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														I have </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														enough</font></span><font face="Arial" style="font-size: 13pt" color="#333333"> 
														money.</font></td>
													</tr>
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											We can also use numbers as 
											adjectives.&nbsp; These are called </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'adjectives of number'</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
											<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	Examples of 
																	ADJECTIVES 
											of </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 15pt" color="#990000">
											NUMBER</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;
											</font></span></p>
												<table border="0" width="550" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/goldfish.jpg" width="200" height="125"></td>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/kittens.jpg" style="border: 1px solid #C0C0C0"></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														one</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														three</font></span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														There's </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														one</font></span><font face="Arial" style="font-size: 13pt" color="#333333">
														fish in the bowl.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														They have </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														three</font></span><font face="Arial" style="font-size: 13pt" color="#333333"> 
														kittens.</font></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														<td width="325" align="center" valign="bottom">
														<span style="font-size: 16pt">&nbsp;</span></td>
														</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/spider.jpg" width="200" height="135" style="border: 1px solid #C0C0C0"></td>
														<td width="325" align="center" valign="bottom">
														<img border="0" src="../images/nouns/toes.jpg" width="200" height="135"></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p align="center" style="margin:0 10px; ">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														eight</font></span></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin:0 10px; " align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														ten</font></span></td>
													</tr>
													<tr>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														A spider has </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														eight</font></span><font face="Arial" style="font-size: 13pt" color="#333333">
														legs.</font></td>
														<td width="325" align="center" valign="bottom">
														<p style="margin: 0 5px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														We have </font>
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														ten</font></span><font face="Arial" style="font-size: 13pt" color="#333333">
														toes.</font></td>
													</tr>
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	These are 
																	the common 
																	kinds of 
																	adjectives. 
																	Someday, you 
																	will learn 
																	that there 
																	are more 
																	kinds of 
																	adjectives.&nbsp;
																	</font></p>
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