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
										NOUNS</font></span>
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
																	<font face="Arial" style="font-size: 16pt" color="#990000">
																	Nouns</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	are the 
																	names that we 
																	give to 
																	persons, 
																	objects, 
																	places,&nbsp; 
																	events, and 
																	ideas.&nbsp; 
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
												<table border="0" width="650" cellspacing="0" cellpadding="0" style="border-style: solid; margin-left:0">
													<tr>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/boat.jpg" width="200" height="151"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/clown.jpg" width="187" height="146"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/duck.jpg" width="200" height="139"></font></td>
													</tr>
													<tr>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														boat</font></span></td>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														clown</font></span></td>
														<td width="220">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														duck</font></span></td>
													</tr>
													<tr>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
													</tr>
													<tr>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/peas.jpg" width="200" height="123"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/airplane.jpg" width="190" height="126"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/amphibian.jpg" width="168" height="112"></font></td>
													</tr>
													<tr>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														peas</font></span></td>
														<td width="220" align="center">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														plane</font></span></td>
														<td width="220">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														frog</font></span></td>
													</tr>
													<tr>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
													</tr>
													<tr>
														<td width="220" align="center" valign="bottom">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/crab.jpg"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/woman.jpg" width="151" height="125"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/barn.jpg" width="184" height="125" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														crab</font></span></td>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														woman</font></span></td>
														<td width="220">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														barn</font></span></td>
													</tr>
													<tr>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
													</tr>
													<tr>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/mountain.jpg" width="200" height="148"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/crayons.jpg" width="200" height="133"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/train.jpg" width="200" height="139"></font></td>
													</tr>
													<tr>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														mountain</font></span></td>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														crayons</font></span></td>
														<td width="220">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														train</font></span></td>
													</tr>
													<tr>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
														<td width="220">&nbsp;</td>
													</tr>
													<tr>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/fish.jpg" width="200" height="133"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/fan.jpg" width="200" height="133"></font></td>
														<td width="220" align="center" valign="bottom">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 17pt">
														<img border="0" src="../images/nouns/caterpillar.jpg" width="200" height="134"></font></td>
													</tr>
													<tr>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														fish</font></span></td>
														<td width="220" align="center">
														<p style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														fan</font></span></td>
														<td width="220">
														<p align="center" style="margin-left: 10px; margin-right: 10px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 17pt" color="#800080">
														caterpillar</font></span></td>
													</tr>
													</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#990000">
																	More
																	Examples of 
																	NOUNS</font></p>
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
																	bottle</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														Brian</font></span></td>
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
														Carlos</font></span></td>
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
														Christmas</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	coffee</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	Davao</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	dog</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														Edward</font></span></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	eraser</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	Friday</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	faucet</font></td>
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
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	Luneta</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	Makati</font></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#333333">
																	Manila Zoo</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	marble</font></td>
														<td width="140" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	mitten</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">
																	New Year</font></td>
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
														Tues</font></span><font color="#333333" face="Arial" style="font-size: 16pt; font-weight:700">day</font></td>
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