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
<title>Letter Blends - EnglishPluz.com</title>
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
										LETTER BLENDS</font></span>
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
											<font face="Arial" style="font-size: 16pt" color="#333333">
											A</font><font face="Arial" style="font-size: 16pt" color="#990000"><em style="font-style: normal"> 
											letter blend</em></font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											is a group of two or three 
											consonants that we often see at the 
											start or end of many words.&nbsp;
											</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 16pt" color="#333333"> 
											What you'll notice in a letter blend 
											is that you can still hear the sound 
											of each consonant in the blended 
											sound that it makes.
											</font></span></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></p>
											<table border="0" width="500" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
														<img border="0" src="../images/verbs/sleep.jpg" width="200" height="155" style="border: 1px solid #C0C0C0"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
														<img border="0" src="../images/nouns/grass.jpg" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	sl</font><font face="Arial" size="6" color="#800080">eep</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	gr</font><font face="Arial" size="6" color="#800080">ass</font></span></td>
														</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	&nbsp;</td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/frog.jpg" width="200" height="145" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/clown.jpg" width="187" height="146" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	fr</font><font face="Arial" size="6" color="#800080">og</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	cl</font><font face="Arial" size="6" color="#800080">own</font></span></td>
														</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/crow.jpg" width="200" height="136" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/block.jpg" width="144" height="158" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	cr</font><font face="Arial" size="6" color="#800080">ow</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#CC0066">
																	bl</font><font face="Arial" size="6" color="#800080">ock</font></span></td>
														</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/corn.jpg" width="200" height="143" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/lamb.jpg" width="200" height="150" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	co</font><font face="Arial" size="6" color="#CC0066">rn</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" size="6" color="#800080">
																	la</font><font face="Arial" size="6" color="#CC0066">mb</font></span></td>
														</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/chimp.jpg" width="167" height="173" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700"><img border="0" src="../images/adjectives/old2.jpg" width="226" height="170" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	c</font><font face="Arial" size="6" color="#800080">hi</font><font face="Arial" size="6" color="#CC0066">mp</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	o</font><font face="Arial" style="font-size: 24pt" color="#CC0066">ld</font></span></td>
														</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/adjectives/soft.jpg" width="200" height="172" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/rock.jpg" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#333333">
																	so</font><font face="Arial" style="font-size: 24pt" color="#CC0066">ft</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#333333">
																	ha</font><font face="Arial" style="font-size: 24pt" color="#CC0066">rd</font></span></td>
														</tr>
													</table>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	Examples of 
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Words that</font></span></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Begin with 
																	Letter 
																	Blends</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font><font face="Arial" color="#333333" style="font-size: 16pt">ack,
											</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font><font face="Arial" style="font-size: 16pt" color="#333333">end,
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font><font face="Arial" color="#333333" style="font-size: 16pt">ink,
											</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font><font face="Arial" color="#333333" style="font-size: 16pt">ow,
											</font><font face="Arial" style="font-size: 16pt" color="#800080">
																	bl</font><font face="Arial" color="#333333" style="font-size: 16pt">ue</font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	br</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#800080" style="font-size: 16pt">&nbsp;br</font><font face="Arial" style="font-size: 16pt" color="#333333">ag,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	br</font><font face="Arial" style="font-size: 16pt" color="#333333">ain,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	br</font><font face="Arial" style="font-size: 16pt" color="#333333">ead,
																	</font>
																	<font face="Arial" color="#800080" style="font-size: 16pt">
																	br</font><font face="Arial" style="font-size: 16pt" color="#333333">eak,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	br</font><font face="Arial" style="font-size: 16pt" color="#333333">oom</font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	cl</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
																	<font face="Arial" color="#800080" style="font-size: 16pt">
																	cl</font><font face="Arial" style="font-size: 16pt" color="#333333">ay,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	cl</font><font face="Arial" style="font-size: 16pt" color="#333333">ean,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	cl</font><font face="Arial" style="font-size: 16pt" color="#333333">ose</font><font face="Arial" style="font-size: 16pt" color="#333333">,</font><font face="Arial" color="#800080" style="font-size: 16pt"> 
																	cl</font><font face="Arial" style="font-size: 16pt" color="#333333">ub,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	cl</font><font face="Arial" style="font-size: 16pt" color="#333333">ue
																	</font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	cr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											cr</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">own,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											cr</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ab,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											cr</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ib,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											cr</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">y,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											cr</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ow</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	dr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											dr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">aw,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											dr</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">eam,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											dr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ess,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											dr</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ink,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											dr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">y</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	fl</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#800080" style="font-size: 16pt">&nbsp;fl</font><font face="Arial" color="#333333" style="font-size: 16pt">ame,
											</font><font face="Arial" color="#800080" style="font-size: 16pt">fl</font><font face="Arial" style="font-size: 16pt" color="#333333">oor,
																	</font><font face="Arial" color="#800080" style="font-size: 16pt">fl</font><font face="Arial" color="#333333" style="font-size: 16pt">ea,
											</font><font face="Arial" color="#800080" style="font-size: 16pt">fl</font><font face="Arial" color="#333333" style="font-size: 16pt">ood,
											</font><font face="Arial" color="#800080" style="font-size: 16pt">fl</font><font face="Arial" color="#333333" style="font-size: 16pt">u</font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	fr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">uit,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">iend,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ozen,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ee,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">esh</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	gl</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#800080" style="font-size: 16pt">&nbsp;gl</font><font face="Arial" color="#333333" style="font-size: 16pt">ad,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	gl</font><font face="Arial" style="font-size: 16pt" color="#333333">ee,
																	</font>
																	<font face="Arial" color="#800080" style="font-size: 16pt">
																	gl</font><font face="Arial" color="#333333" style="font-size: 16pt">ow,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	gl</font><font face="Arial" style="font-size: 16pt" color="#333333">um,
																	</font>
											<font face="Arial" color="#800080" style="font-size: 16pt">
																	gl</font><font face="Arial" color="#333333" style="font-size: 16pt">obe,
											</font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	gr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ass,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eet,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">in,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ow,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">owl
											</span>
											</b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	pl</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											pl</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ace,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											pl</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ant,
											</font><b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											pl</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ay</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											pl</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ease</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											pl</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">enty</span></font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	pr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">r</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ay,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">r</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">aise,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">r</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">ime,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">r</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">int,
											</font>
											<font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">
											p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">r</font><font face="Arial" style="font-size: 16pt" color="#333333">iest</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sc</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sc</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">arf,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sc</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">are,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sc</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ale,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sc</span><span style="font-family: Arial; font-size: 16pt; color: #333333">old</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sc</span><span style="font-family: Arial; font-size: 16pt; color: #333333">oop</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sm</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sm</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">all,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sm</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">art,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sm</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ash,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sm</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ell,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sm</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">og</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sn</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">n</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ack,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">n</span></b><span style="font-size: 16pt; color: #333333"><b><span style="font-family: Arial">ow</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">n</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ake,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">n</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ail,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">n</span><span style="font-family: Arial; font-size: 16pt; color: #333333">out</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sp</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">in,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sp</span><span style="font-family: Arial; font-size: 16pt; color: #333333">ot</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ell,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eed,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ice</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	st</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ar,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">and,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-family: Arial; font-size: 16pt; color: #333333">em</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ick,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">one</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	tr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											tr</span><span style="font-family: Arial; font-size: 16pt; color: #333333">u</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">e,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											tr</span><span style="font-family: Arial; font-size: 16pt; color: #333333">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											tr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ap,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											tr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ace,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											tr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ain
											</span>
											</b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	tw</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											tw</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">elve,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											tw</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">enty,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											tw</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ice,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											tw</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">inkle,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											tw</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ist</span></b></td>
													</tr>
													</table>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	Examples of 
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Words that</font></span></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	End with 
																	Letter 
																	Blends</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ct</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											<font color="#333333">a</font><font color="#800080">ct</font><font color="#333333">,</font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">
											<font color="#333333">fa</font><font color="#800080">ct</font></span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											</span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">
											pa</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">ct</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											tra</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">ct</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ft</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font color="#333333">
											<span style="font-size: 16pt"><b>
											<span style="font-family: Arial">
											so</span></b></span></font><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; "><font color="#800080">ft</font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											</b>
											<span style="font-size: 16pt; color: #333333">
											<b>
											<span style="font-family: Arial">
											li</span></b></span><span style="font-size: 16pt; color: #800080"><b><span style="font-family: Arial">ft</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; "><font color="#333333">,</font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											lo</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ft</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											<span style="color: #333333; font-family: Arial; font-size: 16pt">
											ra</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial"><font color="#800080">ft</font><font color="#333333">,</font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">
											<font color="#333333">shi</font><font color="#800080">ft</font></span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ld</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											o</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ld</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											so</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">ld</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											</span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">
											go</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">l</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">d</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											we</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ld</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											wi</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ld</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	lf</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											go</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lf</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											she</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">lf</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											</span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											wo</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lf</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											se</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lf</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lf</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	lt</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											be</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											co</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											fe</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											me</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, sa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">lt</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333"> 
											</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	mp</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											ca</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">mp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											ju</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">mp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, la</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">mp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											sta</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">mp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											swa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">mp</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	nd</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											fi</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nd</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											ki</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nd</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											la</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nd</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											sta</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nd</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											sa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nd</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	nt</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											gia</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											mi</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">n</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											pai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span></b>
											<span style="font-size: 16pt; color: #333333">
											<b>
											<span style="font-family: Arial">
											pi</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">n</span><span style="font-family: Arial; font-size: 16pt; color: #800080">t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											sai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">nt</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	pt</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-size: 16pt; color: #333333">
											<b>
											<span style="font-family: Arial">
											a</span></b></span><b><span style="color: #800080; font-family: Arial; font-size: 16pt">pt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											ke</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">pt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											sle</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">pt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											we</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">pt</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rd</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											bi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rd</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, ca</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rd</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ha</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rd</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											wo</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rd</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ya</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rd</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rn</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											ba</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rn</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ya</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rn</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											co</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rn</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											lea</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rn</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											tu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rn</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rk</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											ba</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">r</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">k</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, c</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">o</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rk</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											da</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rk</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ma</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">r</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#800080">k</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											sha</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">rk</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sk</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sk</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											de</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sk</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, du</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sk</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											ma</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sk</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											ri</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sk</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sp</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											cla</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span></b>
											<span style="font-size: 16pt; color: #333333">
											<b>
											<span style="font-family: Arial">
											ga</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">s</span><span style="font-family: Arial; font-size: 16pt; color: #800080">p</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											gra</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											wa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">sp</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	st</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#333333" style="font-size: 16pt">
											be</font><font face="Arial" color="#800080" style="font-size: 16pt">st</font><font face="Arial" color="#333333" style="font-size: 16pt">, 
											fa</font><font face="Arial" color="#800080" style="font-size: 16pt">st</font><font face="Arial" color="#333333" style="font-size: 16pt">, 
											la</font><font face="Arial" color="#800080" style="font-size: 16pt">st</font><font face="Arial" color="#333333" style="font-size: 16pt">, 
											re</font><font face="Arial" color="#800080" style="font-size: 16pt">st</font><font face="Arial" color="#333333" style="font-size: 16pt">, 
											tru</font><font face="Arial" color="#800080" style="font-size: 16pt">st</font></b></td>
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