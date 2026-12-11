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
<title>Adjectives - EnglishPluz.com</title>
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
										ADJECTIVES</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#990000">
																	Adjectives</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	are words 
											that we use to describe 
																	nouns.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
												<table border="0" width="650" cellspacing="0" cellpadding="0" style="border-style: solid; margin-left:0">
													<tr>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/cold.jpg" width="194" height="149" style="border: 1px solid #CCCCCC"></font></td>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/hot.jpg" width="169" height="127"></font></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/sour.jpg" width="195" height="158" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt; font-weight:700" color="#800080">
														cold</font></td>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														hot</font></span></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial" style="font-size: 17pt; font-weight:700" color="#800080">
														sour</font></td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="231" align="center" valign="bottom">&nbsp;</td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/soft.jpg" width="200" height="172"></font></td>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/cute.jpg" width="200" height="193" style="border: 1px solid #CCCCCC"></font></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/beautiful.jpg" width="200" height="157"></font></td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														soft</font></span></td>
														<td width="230" align="center" valign="bottom">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt; font-weight:700" color="#800080">
														cute</font></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														beautiful</font></span></td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="231" align="center" valign="bottom">&nbsp;</td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/ripe.jpg" width="200" height="125" style="border: 1px solid #CCCCCC"></font></td>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/happy.jpg" width="200" height="142" style="border: 1px solid #CCCCCC"></font></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/shiny.jpg" width="200" height="139" style="border: 1px solid #CCCCCC"></font></td>
													</tr>
													<tr>
														<td width="230" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														ripe</font></span></td>
														<td width="230" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														happy</font></span></td>
														<td width="231" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														shiny</font></span></td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="230" align="center" valign="bottom">&nbsp;</td>
														<td width="231" align="center" valign="bottom">&nbsp;</td>
													</tr>
													<tr>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/bent.jpg" width="173" height="127"></font></td>
														<td width="230" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/fast.jpg" width="200" height="156" style="border: 1px solid #CCCCCC"></font></td>
														<td width="231" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/adjectives/dirty.jpg" width="200" height="138"></font></td>
													</tr>
													<tr>
														<td width="230" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														bent</font></span></td>
														<td width="230" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														fast</font></span></td>
														<td width="231" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														dirty</font></span></td>
													</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; 
																	</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; 
																	</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More
																	Examples of 
																	ADJECTIVES</font></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														afraid</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														alive</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														angry</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														awake</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														aware</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														awful</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														bashful</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														beautiful</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														bitter</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														black</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														brave</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														brief</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														broad</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														brown</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														bumpy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														burly</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														busy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														cheap</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														cheerful</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														chilly</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														chubby</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														clever</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														cloudy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														crazy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														creepy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														cruel</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														curly</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														damp</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														daily</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														dirty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														dizzy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														drab</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														dusty</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														eager</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														early</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														eight</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														false</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														famous</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														female</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														fierce</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														first</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														foolish</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														fresh</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														funny</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														furry</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														great</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														half</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														handy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														harsh</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														healthy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														helpful</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														heavy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														itchy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														jolly</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														juicy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														jumpy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														keen</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														lame</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														large</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														late</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														lively</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														lonely</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														loose</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														lowly</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														lucky</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														meaty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														meek</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														messy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														milky</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														minor</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														misty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														moldy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														naive</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nasty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														near</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														neat</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														needy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nervous</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														new</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														next</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nice</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nine</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														noisy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														normal</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nosy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														nutty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														odd</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														pale</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														polite</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														proud</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														quick</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														quiet</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rabid</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rainy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rapid</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rare</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														real</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														red</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rigid</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														roomy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rough</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rude</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														rural</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														salty</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														shiny</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														sickly</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														silky</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														silly</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														small</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														smart</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														spicy</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														stale</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														steep</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														sulky</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														super</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														shaky</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														scary</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														tasty</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														t</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">hick</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thin</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														tired</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														tough</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														tight</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
											<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
														vast</font></td>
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