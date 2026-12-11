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
<title>Past Forms of Irregular Verbs - EnglishPluz.com</title>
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
										Past Forms of Irregular Verbs</font></span><div align="center">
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
																	learned how 
																	to get the 
																	past forms 
																	of regular 
																	verbs. In 
																	this lesson, 
																	we will take 
																	a look at 
																	the past 
																	forms of 
																	irregular 
																	verbs.<br>
																	<br>
																	Irregular 
																	verbs are 
																	verbs whose 
																	past forms 
																	are not 
																	created by 
																	adding 'd' 
																	or 'ed' at 
																	their end. 
																	The verb 
																	'make', for 
																	example, is 
																	irregular 
																	because its 
																	past form is 
																	'made'.<br>
																	<br>
																	Since the 
																	past forms 
																	of irregular 
																	verbs are 
																	not 
																	obtainable 
																	using the 
																	rules we 
																	learned for 
																	regular 
																	verbs, we 
																	need to 
																	memorize 
																	them. Also, 
																	unlike 
																	regular 
																	verbs, the 
																	simple past 
																	and past 
																	participle 
																	forms of 
																	irregular 
																	verbs may 
																	differ.<br>
																	<br>
																	The table 
																	below shows 
																	the simple 
																	past and 
																	past 
																	participle 
																	forms of 
																	common 
																	irregular 
																	verbs. Note 
																	that some 
																	verbs (such 
																	as 'cut') 
																	have the 
																	same base, 
																	simple past, 
																	and past 
																	participle 
																	forms.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Past Forms 
																	of Common 
																	Irregular 
																	Verbs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													base<br>
													form</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													simple<br>
													past</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #CC0000">
													past<br>
													participle</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													arise</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													arose</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													arisen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													awake</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													awoke</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													awoken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													be</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													was/were</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													been</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bear</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bore</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													borne</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													beat</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													beat</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													beaten</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													become</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													became</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													become</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													begin</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													began</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													begun</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bend</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bent</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bent</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bet</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bet</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bet</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bind</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bound</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bound</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bite</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bit</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bitten</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bleed</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bled</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bled</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													blow</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													blew</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													blown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													break</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													broke</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													broken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													breed</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bred</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bred</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bring</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													brought</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													brought</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													build</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													built</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													built</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burn</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burned</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burnt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burst</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burst</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													burst</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													buy</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bought</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													bought</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cast</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cast</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cast</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													catch</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													caught</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													caught</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													choose</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													chose</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													chosen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cling</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													clung</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													clung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													come</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													came</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													come</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cost</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cost</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cost</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													creep</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													crept</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													crept</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cut</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cut</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													cut</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													deal</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dealt</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dealt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dig</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dug</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													dug</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													do</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													did</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													done</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													draw</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drew</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drawn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drink</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drank</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drunk</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drive</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													drove</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													driven</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													eat</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ate</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													eaten</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fall</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fell</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fallen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													feed</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fed</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													feel</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													felt</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													felt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fight</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fought</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fought</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													find</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													found</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													found</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fly</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													flew</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													flown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forbid</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forbade</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forbidden</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forget</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forgot</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forgotten</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forgive</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forgave</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													forgiven</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													freeze</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													froze</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													frozen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													get</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													got</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													got</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													give</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													gave</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													given</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													go</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													went</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													gone</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													grind</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ground</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ground</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													grow</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													grew</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													grown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hang</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hung</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													have</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													had</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													had</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hear</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													heard</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													heard</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hide</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hid</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hidden</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hit</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hit</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hit</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hold</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													held</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													held</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hurt</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hurt</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													hurt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													keep</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													kept</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													kept</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													kneel</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													knelt</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													knelt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													know</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													knew</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													known</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lay</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													laid</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													laid</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lead</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													led</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													led</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													leave</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													left</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													left</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lent</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lent</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lent</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lie (in bed)</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lay</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lain</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lose</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lost</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													lost</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													make</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													made</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													made</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mean</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													meant</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													meant</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													meet</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													met</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													met</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mow</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mowed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													mown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													pay</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													paid</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													paid</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													put</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													put</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													put</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													read</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													read</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													read</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ride</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rode</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ridden</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ring</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rang</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rise</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													rose</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													risen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													run</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													ran</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													run</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													saw</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sawed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sawn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													say</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													said</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													said</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													see</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													saw</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													seen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sell</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sold</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sold</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													send</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sent</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sent</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													set</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													set</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													set</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sew</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sewed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sewn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shake</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shook</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shaken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shed</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shed</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shine</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shone</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shone</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shoot</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shot</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shot</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													show</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													showed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shrink</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shrank</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shrunk</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shut</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shut</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													shut</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sing</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sang</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sink</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sank</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sunk</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sit</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sat</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sat</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sleep</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													slept</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													slept</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													slide</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													slid</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													slid</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													smell</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													smelt</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													smelt</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sow</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sowed</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													speak</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spoke</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spoken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spend</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spent</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spent</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spit</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spat</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spat</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spread</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spread</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													spread</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stand</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stood</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stood</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													steal</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stole</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stolen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stick</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stuck</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stuck</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sting</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stung</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stink</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stank</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													stunk</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													strike</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													struck</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													struck</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swear</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swore</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sworn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													sweep</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swept</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swept</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swell</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swelled</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swollen</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swim</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swam</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swum</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swing</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swung</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													swung</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													take</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													took</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													taken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													teach</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													taught</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													taught</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													tear</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													tore</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													torn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													tell</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													told</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													told</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													think</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thought</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thought</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													throw</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													threw</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													thrown</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wake</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													woke</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													woken</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wear</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wore</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													worn</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													weep</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wept</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wept</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													win</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													won</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													won</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wind</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wound</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wound</span></td>
												</tr>
												<tr>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													write</span></td>
													<td align="center" width="29%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													wrote</span></td>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													written</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											&nbsp;</p>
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