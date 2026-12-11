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
<title>Consonant Digraphs - EnglishPluz.com</title>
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
										CONSONANT DIGRAPHS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font color="#333333" face="Arial" style="font-size: 16pt">
											A </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											consonant digraph</font><font color="#333333" face="Arial" style="font-size: 16pt"> 
											is a pair of consonants that makes 
											one sound. </font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<span class="st">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;</font></span></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											&nbsp; </font></p>
											<table border="0" width="500" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
														<img border="0" src="../images/nouns/chick.jpg"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/shark.jpg" width="218" height="160" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#CC0066" style="font-size: 24pt">
																	ch</font><font face="Arial" color="#800080" style="font-size: 24pt">ick</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#CC0066" style="font-size: 24pt">
																	sh</font><font face="Arial" color="#800080" style="font-size: 24pt">ark</font></span></td>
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
																	<img border="0" src="../images/verbs/write.jpg" width="200" height="154" style="border: 1px solid #C0C0C0"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/verbs/shout.jpg" width="200" height="134" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#CC0066" style="font-size: 24pt">
																	wr</font><font face="Arial" color="#800080" style="font-size: 24pt">ite</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#CC0066" style="font-size: 24pt">
																	sh</font><font face="Arial" color="#800080" style="font-size: 24pt">out</font></span></td>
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
														<img border="0" src="../images/nouns/whale.jpg" style="border: 1px solid #C0C0C0"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/adjectives/thin.jpg" width="235" height="170"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#CC0066" style="font-size: 24pt">
																	wh</font><font face="Arial" color="#800080" style="font-size: 24pt">ale</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#CC0066">
																	th</font><font face="Arial" color="#800080" style="font-size: 24pt">in</font></span></td>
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
																	<img border="0" src="../images/verbs/hang.jpg" width="200" height="165"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/verbs/kiss.jpg" width="200" height="175"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	ha</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ng</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	ki</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ss</font></span></td>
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
																	<img border="0" src="../images/verbs/teach.jpg" width="200" height="133"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/verbs/wink.jpg" width="180" height="112"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	tea</font><font face="Arial" color="#CC0066" style="font-size: 24pt">ch</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	wi</font><font face="Arial" color="#CC0066" style="font-size: 24pt">nk</font></span></td>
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
														<img border="0" src="../images/nouns/bush.jpg" width="200" height="163"></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<img border="0" src="../images/nouns/mouth.jpg" width="170" height="158"></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	bu</font><font face="Arial" color="#CC0066" style="font-size: 24pt">sh</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" color="#800080" style="font-size: 24pt">
																	mou</font><font face="Arial" color="#CC0066" style="font-size: 24pt">th</font></span></td>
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
																	Words that 
																	Begin</font></span></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	with 
																	Consonant 
																	Digraphs</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ch</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<b>
																	<span style="font-family: Arial; font-size: 16pt; color: #800080">
																	ch</span><span style="font-family: Arial"><font color="#333333"><span style="font-size: 16pt">ew</span></font></span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
																	</span></b>
																	<span style="font-size: 16pt; color: #800080">
																	<b>
																	<span style="font-family: Arial">
																	ch</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">in,
																	</span></b>
																	<span style="font-size: 16pt; color: #800080">
																	<b>
																	<span style="font-family: Arial">
																	ch</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">um,
																	</span></b>
																	<span style="font-size: 16pt; color: #800080">
																	<b>
																	<span style="font-family: Arial">
																	ch</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">air,
																	</span></b>
																	<span style="font-size: 16pt; color: #800080">
																	<b>
																	<span style="font-family: Arial">
																	ch</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eck</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	gh</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											g</span><span style="font-family: Arial; font-size: 16pt; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ost,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											g</span><span style="font-family: Arial; font-size: 16pt; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ostly ,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											g</span><span style="font-family: Arial; font-size: 16pt; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">astly,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											g</span><span style="font-family: Arial; font-size: 16pt; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">oul</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	gn</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											gn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">u,
											</span>
											</b>
											<span style="font-size: 16pt; color: #800080">
											<b><span style="font-family: Arial">
											gn</span></b></span><b><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">at,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #800080">
											gn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">aw,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											gn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ome</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	kn</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											kn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ee,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											kn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">o</span></b><span style="font-size: 16pt; color: #333333"><b><span style="font-family: Arial">b</span></b></span><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span></b>
											<span style="font-size: 16pt; color: #800080">
											<b><span style="font-family: Arial">
											kn</span></b></span><b><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ow,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span></b>
											<span style="font-size: 16pt; color: #800080">
											<b><span style="font-family: Arial">
											kn</span></b></span><b><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ock,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-family: Arial; font-size: 16pt; color: #800080">
											kn</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ife</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ph</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											ph</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">one,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											ph</span></b><font color="#333333"><span style="font-size: 16pt"><b><span style="font-family: Arial">ase</span></b></span></font><b><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">
											ph</span></b><font color="#333333"><span style="font-size: 16pt"><b><span style="font-family: Arial">onics</span></b></span></font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sh</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sh</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">e,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sh</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial">ell,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sh</span><font color="#333333"><span style="font-family: Arial; font-size: 16pt">ow</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sh</span><font color="#333333"><span style="font-size: 16pt; line-height: 115%; font-family: Arial; ">a</span><span style="font-family: Arial; font-size: 16pt">re</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial">,</span></font><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: blue">
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											sh</span><font color="#333333"><span style="font-family: Arial; font-size: 16pt">ark</span></font></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	th</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											th</span><span style="font-family: Arial; font-size: 16pt; color: #333333">at</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											th</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">in,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											th</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ick,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											th</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ank,
											</span>
											<span style="color: #800080; font-family: Arial; font-size: 16pt">
											th</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">orn
											</span>
											</b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	wh</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											w</span><span style="font-family: Arial; font-size: 16pt; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">y,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">at,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">en,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eat,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											w</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #800080">h</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eel</span></b></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	wr</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<b>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											wr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ite,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											wr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ap,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											wr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ist,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											wr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">ong,
											</span>
											<span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: purple">
											wr</span><span style="font-size: 16pt; line-height: 115%; font-family: Arial; color: #333333">eck</span></b></td>
													</tr>
													</table>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	Examples of 
																	</font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	Words that 
																	End</font></span></p>
											<p style="margin-left: 0px; margin-top: 0; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 17pt" color="#990000">
																	with 
																	Consonant 
																	Digraphs</font></span></p>
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ch</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											mu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ch</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											</font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											ri</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ch</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											su</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ch</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											coa</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ch</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											tea</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ch</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ck</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											pi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ck</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ro</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ck</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											bla</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ck</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											c</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">hi</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ck</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">,&nbsp; 
											tru</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ck</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ff</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											o</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ff</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											cu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ff</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											cli</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ff</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											sni</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ff</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											stu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ff</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ll</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											ba</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											do</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											se</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											hi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											pu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											chi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ll</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ng</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											ha</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ng</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											si</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ng</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											lo</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ng</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											bri</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ng</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											swi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">ng</font></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ph</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											gra</font><font face="Arial" style="font-size: 16pt" color="#800080">ph</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											digra</font><font face="Arial" style="font-size: 16pt" color="#800080">ph</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											photogra</font><font face="Arial" style="font-size: 16pt" color="#800080">ph</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	ss</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											to</font><font face="Arial" style="font-size: 16pt" color="#800080">ss</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											b</font><span style="font-weight: 700"><font face="Arial" style="font-size: 16pt" color="#333333">le</font><font face="Arial" style="font-size: 16pt" color="#800080">ss</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											cla</font><font face="Arial" style="font-size: 16pt" color="#800080">ss</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											che</font><font face="Arial" style="font-size: 16pt" color="#800080">ss</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											cro</font><font face="Arial" style="font-size: 16pt" color="#800080">ss</font></span><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	sh</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											bu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">sh</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ca</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">sh</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											di</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">sh</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											fi</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">sh</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ru</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">sh</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	th</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											ba</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">th</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											mo</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">th</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											clo</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">th</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											tee</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">th</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											tru</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">th</font></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	zz</font></span></td>
														<td width="419" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
											<font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">
											bu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">zz</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											fi</font></span><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">zz</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											ja</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">zz</font><font face="Arial" color="#333333" style="font-size: 16pt; font-weight: 700">, 
											fu</font><font face="Arial" color="#800080" style="font-size: 16pt; font-weight: 700">zz</font></td>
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