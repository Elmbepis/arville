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
<title>Rhyming Words - EnglishPluz.com</title>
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
										RHYMING WORDS</font></span>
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
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Rhyming words</font><font face="Arial" style="font-size: 16pt" color="#333333">
											are words that end in the same sounds.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
												<table border="0" width="520" cellspacing="0" cellpadding="0" style="border-width:0px; border-style:solid; margin-left:0">
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/ham.jpg" width="200" height="159" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 10px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	<img border="0" src="../images/nouns/jam.jpg" style="border: 1px solid #C0C0C0"></font></span></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	ham</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	jam</font></span></td>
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
																	<img border="0" src="../images/nouns/frog.jpg" width="200" height="145"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	<img border="0" src="../images/nouns/hog.jpg" style="border: 1px solid #C0C0C0" width="184" height="115"></font></span></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	frog</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	hog</font></span></td>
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
																	<img border="0" src="../images/nouns/cat.jpg" width="200" height="150" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	<img border="0" src="../images/nouns/hat.jpg" width="200" height="133" style="border: 1px solid #C0C0C0"></font></span></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	cat</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	hat</font></span></td>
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
																	<img border="0" src="../images/nouns/jet.jpg" style="border: 1px solid #C0C0C0"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	<img border="0" src="../images/nouns/dog.jpg" width="208" height="171" style="border: 1px solid #C0C0C0; "></font></span></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	jet</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	pet</font></span></td>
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
																	<img border="0" src="../images/nouns/bug.jpg" width="200" height="159"></font></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#333333">
																	<img border="0" src="../images/nouns/jug.jpg" style="border: 1px solid #C0C0C0" width="190" height="169"></font></span></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	bug</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	jug</font></span></td>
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
																	&nbsp;</font><span style="font-weight: 700"><font face="Arial" style="font-size: 15pt" color="#333333"><img border="0" src="../images/nouns/bun.jpg" width="180" height="158" style="border: 1px solid #C0C0C0"></font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center" valign="bottom">
														<p style="margin-top: 20px; margin-bottom: 0">
																	<font color="#333333" face="Arial" style="font-size: 15pt; font-weight:700">
																	<img border="0" src="../images/nouns/sun.jpg" width="159" height="119" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	bun</font></span></td>
														<td width="260" style="border-style:solid; border-width:0px; " align="center">
														<p style="margin-top: 0; margin-bottom: 0">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 24pt" color="#800080">
																	sun</font></span></td>
														</tr>
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0; margin-top:10">
													<tr>
														<td align="center">
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 24pt; font-weight: 700" color="#990000">
											NURSERY RHYMES</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 15pt; font-weight:700" color="#990000">
																	A Twinkle 
																	Twinkle 
																	Little Star</font></p>
											<p style="margin:0 10px; " align="center">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 15pt" color="#990000">&nbsp;</font></span></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Twinkle, 
																	twinkle, 
																	little star<br>
																	How I wonder 
																	what you are<br>
																	Up above the 
																	world so 
																	high<br>
																	Like a 
																	diamond in 
																	the sky<br>
																	Twinkle, 
																	twinkle 
																	little star<br>
																	How I wonder 
																	what you are<br>
																	<br>
																	When the 
																	blazing sun 
																	is gone<br>
																	When he 
																	nothing 
																	shines upon<br>
																	Then you 
																	show your 
																	little light<br>
																	Twinkle, 
																	twinkle, all 
																	the night<br>
																	Twinkle, 
																	twinkle, 
																	little star<br>
																	How I wonder 
																	what you are</font></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#990000">&nbsp;</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rhyming 
																	words</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in this nursery 
																	rhyme:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'star'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'are'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'high'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'sky'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'gone'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'upon'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'light'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'night'</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p align="center" style="margin-top: 0; margin-bottom: 10px">&nbsp;</p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 15pt; font-weight:700" color="#990000">
																	Jack and 
																	Jill</font></p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 15pt" color="#990000">&nbsp;</font></span></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Jack and 
																	Jill went up 
																	the hill<br>
																	To fetch a 
																	pail of 
																	water.<br>
																	Jack fell 
																	down and 
																	broke his 
																	crown,<br>
																	And Jill 
																	came 
																	tumbling 
																	after.<br>
																	<br>
																	Up Jack got, 
																	and home did 
																	trot,<br>
																	As fast as 
																	he could 
																	caper,<br>
																	He went to 
																	bed to mend 
																	his head<br>
																	With vinegar 
																	and brown 
																	paper.</font></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#990000">&nbsp;</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rhyming 
																	words</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in this nursery 
																	rhyme:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'Jill'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'hill'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'down'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'crown'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'water'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'after'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'got'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'trot'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'bed'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'head'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'caper'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'paper'</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;
																	</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left:10px; margin-right:10px; margin-top:10px; margin-bottom:0" align="center">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#990000">
																	Hickory 
																	Dickory Dock</font></b></p>
											<p style="margin:0 10px; " align="center">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#990000">&nbsp;</font></b><font face="Arial" style="font-size: 15pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Hickory, 
																	dickory, 
																	dock<br>
																	The mouse 
																	ran up the 
																	clock.<br>
																	The clock 
																	struck one<br>
																	The mouse 
																	ran down<br>
																	Hickory, 
																	dickory, 
																	dock.<br>
																	<br>
																	Hickory, 
																	dickory, 
																	dock<br>
																	The mouse 
																	ran up the 
																	clock.<br>
																	The clock 
																	struck two<br>
																	And down he 
																	flew<br>
																	Hickory, 
																	dickory, 
																	dock.</font><font face="Arial" style="font-size: 14pt" color="#990000"><br>
																	</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rhyming 
																	words</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in this nursery 
																	rhyme:</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'hickory'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'dickory'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
											</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'dock'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'clock'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
											</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'two'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'flew'</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;
																	</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<p style="margin-left:10px; margin-right:10px; margin-top:10px; margin-bottom:0" align="center">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#990000">
																	Little Miss 
																	Muffet</font></b></p>
											<p style="margin:0 10px; " align="center">
																	<b>
																	<font face="Arial" style="font-size: 15pt" color="#990000">&nbsp;</font></b><font face="Arial" style="font-size: 15pt" color="#990000"><br>
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Little Miss 
																	Muffet sat 
																	on a tuffet<br>
																	Eating her 
																	curds and 
																	whey<br>
																	Along came a 
																	spider<br>
																	Who sat down 
																	beside her<br>
																	And 
																	frightened 
																	Miss Muffet 
																	away.</font><font face="Arial" style="font-size: 14pt" color="#990000"><br>
																	</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rhyming 
																	words</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in this nursery 
																	rhyme:</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'Muffet'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'tuffet'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
											</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'whey'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'away'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
											</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'spider'</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and</font><font face="Arial" style="font-size: 16pt" color="#990000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'her'</font><font face="Arial" style="font-size: 16pt" color="#990000"><br>
											</font><font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	&nbsp;&nbsp;
											</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p style="margin:0 10px; " align="center">
																	<b>
																	<font face="Arial" style="font-size: 14pt" color="#000080">&nbsp;</font></b></p>
											<p style="margin:0 10px; " align="center">
																	<b><font face="Arial" style="font-size: 14pt" color="#990000">Humpty 
																	Dumpty</font></b></p>
											<p style="margin:0 10px; " align="center">
																	<b>
																	<font face="Arial" style="font-size: 14pt" color="#990000">&nbsp;</font></b></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Humpty 
																	Dumpty sat 
																	on the wall,<br>
																	Humpty 
																	Dumpty had a 
																	great fall.<br>
																	All the 
																	king's 
																	horses<br>
																	And all the 
																	king's men<br>
																	Couldn't put 
																	Humpty 
																	Dumpty<br>
																	Together 
																	again.</font></p>
											<p style="margin:0 10px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">&nbsp; <br>
																	Humpty 
																	Dumpty sat 
																	on the wall,<br>
																	Humpty 
																	Dumpty had a 
																	great fall.<br>
																	The more the 
																	girls cried,<br>
																	The harder 
																	they tried,<br>
																	To put 
																	Humpty 
																	Dumpty <br>
																	Together 
																	again.<br>
																	&nbsp;<br>
																	Humpty 
																	Dumpty sat 
																	on the wall,<br>
																	Humpty 
																	Dumpty had a 
																	great fall.<br>
																	All the 
																	king's 
																	horses<br>
																	And all the 
																	king's men<br>
																	Finally put 
																	him<br>
																	Together 
																	again.<br>
																	</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	rhyming 
																	words</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	in this nursery 
																	rhyme:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'wall'</font><font face="Arial" style="font-size: 16pt" color="#800000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'fall'</font><font face="Arial" style="font-size: 16pt" color="#800000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'men'</font><font face="Arial" style="font-size: 16pt" color="#800000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'again'</font><font face="Arial" style="font-size: 16pt" color="#800000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'cried'</font><font face="Arial" style="font-size: 16pt" color="#800000"> </font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	and </font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	'tried'</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	&nbsp;</p>
														</td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 0px; margin-top: 10px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 17pt; font-weight: 700" color="#990000">
																	More
																	Examples of 
																	Rhyming 
																	Words</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top-3.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="images/note-middle-3.jpg" width="500">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 15px; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table width="400" cellspacing="0" cellpadding="0">
													<tr>
														<td align="center" width="405" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														cab, nab, tab, </font>
														<font face="Arial" size="6" color="#990000">
														crab, grab </font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="405" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" size="6">
														ba</font><font face="Arial" color="#0000FF" style="font-size: 24pt">g, </font>
														<font face="Arial" color="#0000FF" size="6">
														nag, rag, sag, tag</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														can, fan, man, pan, ran,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														tan, than, plan</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="405" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														cap, lap, map, </font>
														<font face="Arial" color="#0000FF" size="6">
														nap, tap,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#0000FF">
														clap, snap, trap</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														bat, cat, fat, mat, pat, 
														rat, sat, flat, what, 
														swat</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														bay, day, hay, lay, may, </font>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#0000FF">
														clay, st</font><font face="Arial" color="#0000FF" style="font-size: 24pt">ay, 
														play, pray, tray</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														mail, nail, pail, rail, 
														sail,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														tail, snail, trail</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														gain, main,
														rain, </font>
														<font face="Arial" size="6" color="#0000FF">
														brain,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#0000FF">
														grain, train, stain</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														bed, fed, red, shed </font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														bet, jet, let, met, net, 
														pet, set, wet</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="400" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														bee, see, glee, tree</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														dear, fear,
														hear, </font>
														<font face="Arial" size="6" color="#0000FF">
														near</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="400" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														chin, pin, sin, tin, win</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="405" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														dip, hip, rip, sip, </font>
														<font face="Arial" color="#0000FF" size="6">
														ship, tip</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#990000" style="font-size: 24pt">
														bit, fit</font><font face="Arial" size="6" color="#990000">, 
														hit, kit, lit, sit, pit,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														wit, quit, slit</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
														</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														fight, light, might, 
														night,
														right, </font>
														<font face="Arial" size="6" color="#0000FF">
														sight, tight</font></td>
															</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														hop, mop, pop, top,
														</font></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														stop, drop, shop</font></td>
														</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#0000FF">
														bone, cone, lone, tone, 
														clone, drone, stone</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														core, fore, lore, more, 
														pore,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														sore, tore, store, snore&nbsp;&nbsp;
														</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" color="#0000FF" style="font-size: 24pt">
														cool, fool, pool, tool, 
														wool, drool, spool, 
														stool</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														cub, hub, rub, tub, club
														</font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#0000FF">
														bum, gum, sum </font></td>
													</tr>
													<tr>
														<td align="center" width="200">
														&nbsp;</td>
														<td align="center" width="200">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="400" align="center" colspan="2">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														bun, fun, gun, nun,</font><p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" size="6" color="#990000">
														pun, run, sun</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom-3.jpg"></font></td>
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