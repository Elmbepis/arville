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
<title>Verbs - EnglishPluz.com</title>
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
										VERBS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Words that 
																	we use to 
																	describe 
																	actions are 
																	called</font><font face="Arial" style="font-size: 16pt" color="#990000"> 
																	'verbs'</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
												<table border="0" width="650" cellspacing="0" cellpadding="0" style="border-style: solid; margin-left:0">
													<tr>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/fly.jpg" width="200" height="153" style="border: 1px solid #CCCCCC"></span></font></td>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/eat.jpg" width="199" height="169" style="border: 1px solid #CCCCCC"></span></font></td>
														<td width="222" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/hug.jpg" width="200" height="157"></span></font></td>
													</tr>
													<tr>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														fly</font></span></td>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														eat</font></span></td>
														<td width="222" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														hug</font></span></td>
													</tr>
													<tr>
														<td width="221" align="center">&nbsp;</td>
														<td width="221" align="center">&nbsp;</td>
														<td width="222" align="center">&nbsp;</td>
													</tr>
													<tr>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/drink.jpg" width="200" height="140" style="border: 1px solid #C0C0C0"></span></font></td>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/dance.jpg" width="170" height="154" style="border: 1px solid #CCCCCC"></span></font></td>
														<td width="222" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/listen.jpg" width="200" height="146" style="border: 1px solid #C0C0C0"></span></font></td>
													</tr>
													<tr>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														drink</font></span></td>
														<td width="221" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														dance</font></span></td>
														<td width="222" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														listen</font></span></td>
													</tr>
													<tr>
														<td width="221" align="center">&nbsp;</td>
														<td width="221" align="center">&nbsp;</td>
														<td width="222" align="center">&nbsp;</td>
													</tr>
													<tr>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/play.jpg"></span></font></td>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/read.jpg" width="200" height="180" style="border: 1px solid #C0C0C0"></span></font></td>
														<td width="222" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/swim.jpg" width="160" height="142"></span></font></td>
													</tr>
													<tr>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														play</font></span></td>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														read</font></span></td>
														<td width="222" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														swim</font></span></td>
													</tr>
													<tr>
														<td width="221" align="center">&nbsp;</td>
														<td width="221" align="center">&nbsp;</td>
														<td width="222" align="center">&nbsp;</td>
													</tr>
													<tr>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/wink.jpg" width="180" height="112" style="border: 1px solid #C0C0C0"></span></font></td>
														<td width="221" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/shout.jpg" width="200" height="134" style="border: 1px solid #C0C0C0"></span></font></td>
														<td width="222" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial">
														<span style="font-size: 17pt">
														<img border="0" src="../images/verbs/follow.jpg" width="200" height="141" style="border: 1px solid #C0C0C0"></span></font></td>
													</tr>
													<tr>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														wink</font></span></td>
														<td width="221" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														shout</font></span></td>
														<td width="222" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														follow</font></span></td>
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
																	VERBS</font></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	act</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	accept</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	adore</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	agree</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	admire</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	allow</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	amuse</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	annoy</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	apply</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	arrive</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	avoid</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	bathe</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	begin</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	bless</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	bring</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	become</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	behave</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	carry</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	create</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	collect</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	cry</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	decide</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	dump</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														draw</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	enjoy</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	enter</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	excite</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	explain</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	fasten</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	follow</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	forget</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	forgive</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	gather</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	greet</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	grow</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	happen</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	imagine</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	invent</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	join</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	lead</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														leap</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	learn</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														lend</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														lift</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														listen</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	meet</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														mend</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	mix</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														mow</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														obey</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														offer</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														peek</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														peel</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														pick</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														poke</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														read</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	receive</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	relax</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	remain</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	remind</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	remove</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														rent</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	replace</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	serve</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	set</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	share</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sing</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	soak</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	solve</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	speak</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	teach</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	tease</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	thank</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	think</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	wait</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														walk</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														warn</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	watch</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	win</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														write</font></span></td>
													</tr>
													</table>
																	<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
																	</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Verbs that 
																	describe 
																	actions like 
																	the ones 
																	above are 
																	called 
																	'action 
																	verbs'. 
																	Learn more 
																	about action 
																	verbs
																	<a href="t1-verbs-action.php">
																	here</a>.
																	</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
																	<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Some verbs don't 
																	describe 
																	actions.&nbsp; 
																	They just 
																	link a 
																	subject to 
																	something 
																	that 
																	describes 
																	it.&nbsp; 
																	They are 
																	called 
																	'linking 
																	verbs'.&nbsp; 
																	Learn more 
																	about 
																	linking 
																	verbs
																	<a href="t1-verbs-linking.php">
																	here</a>.</font></p>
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