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
<title>Vowel Digraphs - EnglishPluz.com</title>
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
										VOWEL DIGRAPHS</font></span>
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
											<font color="#333333" face="Arial" style="font-size: 16pt"> 
											A </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											vowel digraph</font><font color="#333333" face="Arial" style="font-size: 16pt"> 
											is a pair of vowels that makes one 
											sound. </font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											A vowel followed by a 'w' or a 'y' 
											that makes one sound is also a vowel 
											digraph. </font></span></p>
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
														<img border="0" src="../images/nouns/snail.jpg" width="200" height="138"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
														<img border="0" src="../images/nouns/wood.jpg" width="183" height="116"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	sn</font><font face="Arial" style="font-size: 24pt" color="#CC0066">ai</font><font face="Arial" color="#800080" style="font-size: 24pt">l</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	w</font><font face="Arial" color="#CC0066" style="font-size: 24pt">oo</font><font face="Arial" color="#800080" style="font-size: 24pt">d</font></span></td>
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
																	<img border="0" src="../images/nouns/sheep.jpg" width="180" height="142"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/sauce.jpg" width="179" height="123"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	sh</font><font face="Arial" style="font-size: 24pt" color="#CC0066">ee</font><font face="Arial" color="#800080" style="font-size: 24pt">p</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	s</font><font face="Arial" style="font-size: 24pt" color="#CC0066">au</font><font face="Arial" color="#800080" style="font-size: 24pt">ce</font></span></td>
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
																	<img border="0" src="../images/nouns/key.jpg" width="163" height="120"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/crow.jpg" width="200" height="136"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	k</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ey</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	cr</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ow</font></span></td>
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
																	<img border="0" src="../images/nouns/deer.jpg" width="200" height="150"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/adjectives/clean.jpg" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	d</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ee</font><font face="Arial" color="#800080" style="font-size: 24pt">r</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	cl</font><font face="Arial" style="font-size: 24pt" color="#CC0066">ea</font><font face="Arial" style="font-size: 24pt" color="#800080">n</font></span></td>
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
																	<img border="0" src="../images/nouns/faucet.jpg" width="200" height="145"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/mouth.jpg" width="170" height="158"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	f</font><font face="Arial" style="font-size: 24pt" color="#CC0066">au</font><font face="Arial" style="font-size: 24pt" color="#800080">cet</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	m</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ou</font><font face="Arial" color="#800080" style="font-size: 24pt">th</font></span></td>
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
														<img border="0" src="../images/nouns/goose.jpg" width="189" height="160"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/daisy.jpg" width="150" height="144"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	g</font><font face="Arial" style="font-size: 24pt" color="#CC0066">oo</font><font face="Arial" color="#800080" style="font-size: 24pt">se</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	d</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ai</font><font face="Arial" color="#800080" style="font-size: 24pt">sy</font></span></td>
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
																	Words 
																	with Vowel 
																	Digraphs</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ai</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#800080" style="font-size: 16pt">&nbsp;</font><span style="font-family: Arial; font-size: 16pt; color: #333333">m</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, </span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	r</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, </span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	br</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, </span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	tr</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, </span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	st</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ai</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	au</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#333333" style="font-size: 16pt">
																	s</font><span style="font-family: Arial; font-size: 16pt; color: #800080">au</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ce, </span>
																	<font color="#333333">
																	<span style="font-family: Arial; font-size: 16pt">
																	c</span></font><span style="font-family: Arial; font-size: 16pt; color: #800080">au</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se, </span>
																	<font color="#333333">
																	<span style="font-family: Arial; font-size: 16pt">
																	p</span></font><span style="font-family: Arial; font-size: 16pt; color: #800080">au</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se, 
																	f</span><span style="font-family: Arial; font-size: 16pt; color: #800080">au</span><span style="font-size: 16pt; color: #333333; font-family: Arial">lt</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	aw</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	p</font><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<font color="#333333">
																	<span style="font-family: Arial; font-size: 16pt">
																	l</span></font><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
																	r</span><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<span style="font-family: Arial; font-size: 16pt; color: #800080">
																	sa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	p</font><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">wn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<font color="#333333">
																	<span style="font-family: Arial; font-size: 16pt">
																	l</span></font><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, </span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ay</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	cl</font><span style="font-family: Arial; font-size: 16pt; color: #800080">ay</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	pl</font><span style="font-family: Arial; font-size: 16pt; color: #800080">ay</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
																	<font color="#333333">
																	<span style="font-family: Arial; font-size: 16pt">
																	aw</span></font><span style="font-family: Arial; font-size: 16pt; color: #800080">a</span><span style="font-family: Arial; font-size: 16pt; color: #800080">y</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
																	st</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ay</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
																	</span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	tr</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ay</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
																	</span>
																	<span style="font-family: Arial; font-size: 16pt; color: #333333">
																	spr</span><span style="font-family: Arial; font-size: 16pt; color: #800080">ay</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ea</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
											<font face="Arial" color="#800080" style="font-size: 16pt">&nbsp;</font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">m</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ea</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">l, 
																	r</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ea</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">d, 
																	p</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ea</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, 
																	b</span><font color="#800080"><span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">ea</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ds, 
																	b</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ea</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ch</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ee</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											tr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, 
											ch</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se, 
											w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">k, 
											sh</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">p, 
											d</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ee</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">r</span></b></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ei</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">i</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">r, 
											r</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">i</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, 
											</span></b>
											<span style="font-size: 16pt; color: #333333">
											<b><span style="font-family: Arial">
											w</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">i</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">gh, 
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">i</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ght, 
											th</span><font color="#800080"><span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">ei</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">r</span></b></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ew</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											f</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											n</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											p</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											cr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											st</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">e</span><span style="font-family: Arial; font-size: 16pt; color: #800080">w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											</span></b></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ie</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-size: 16pt; color: #333333">
											<b><span style="font-family: Arial">
											p</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ie</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, 
											</span></b>
											<span style="font-size: 16pt; color: #333333">
											<b><span style="font-family: Arial">
											c</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">r</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ie</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, 
											tr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ie</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, 
											</span></b>
											<span style="font-size: 16pt; color: #333333">
											<b><span style="font-family: Arial">
											p</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ie</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ce, 
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											pr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ie</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">st,</span></b></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	oa</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											b</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">rd, 
											c</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">t, 
											g</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">l, 
											s</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">p, 
											fl</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oa</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">t</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	oe</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-size: 16pt; color: #333333">
											<b><span style="font-family: Arial">
											d</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">o</span><span style="font-family: Arial; font-size: 16pt; color: #800080">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											f</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">o</span><span style="font-family: Arial; font-size: 16pt; color: #800080">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">o</span><span style="font-family: Arial; font-size: 16pt; color: #800080">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">o</span><span style="font-family: Arial; font-size: 16pt; color: #800080">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">s, </span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											p</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">o</span><span style="font-family: Arial; font-size: 16pt; color: #800080">e</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">m </span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	oo</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oo</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">k, 
											m</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oo</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n, 
											f</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oo</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">d, 
											t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oo</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">l, 
											sp</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oo</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">n</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ou</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											m</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ou</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se, 
											p</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ou</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ch, 
											c</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ou</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">nt, 
											h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ou</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se, 
											gr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ou</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">nd</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ow</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ow</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											m</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ow</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											b</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ow</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">l, </span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ow</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">l, </span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											cr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ow</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	oy</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											b</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oy</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											j</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oy</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											t</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oy</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, 
											enj</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oy</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
											<span style="font-family: Arial; font-size: 16pt; color: #333333">
											l</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">oy</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">al</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ue</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-family: Arial; font-size: 16pt">
											<font color="#333333">h</font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ue</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span><font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											bl</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ue</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
											<font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											gl</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ue</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">, </span>
											<font color="#333333">
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial">
											tr</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">ue</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">, 
											</span></font>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">val</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ue</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ui</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">
											fr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ui</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">t, 
											j</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ui</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ce, 
											s</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ui</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">t, 
											cr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">ui</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">se</span></b></td>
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