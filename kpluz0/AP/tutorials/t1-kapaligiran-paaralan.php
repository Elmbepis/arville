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
<title>Ang Kapaligiran ng Aking Paaralan - Araling Panlipunan sa KPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="/home-araling-panlipunan.php">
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
								<td valign="bottom">
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:50px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Ang Kapaligiran</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										ng Aking Paaralan</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Loob ng Aking Paaralan</font></b>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Bahagi ng Aking Paaralan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Silid-aralan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa silid-aralan kami tinuturuan ng aming guro. Maraming silid-aralan sa aming paaralan.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/silid-aralan.jpg" style="border: 1px solid #C0C0C0" width="250" height="166"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Silid-aralan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Aklatan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aklatan kami humihiram at nagbabasa ng mga aklat. Maraming aklat sa aming aklatan.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/aklatan.jpg" style="border: 1px solid #C0C0C0" width="269" height="150"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Aklatan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kantina</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kantina kami bumibili ng mga masustansyang pagkain at inumin. Dito rin kami kumakain tuwing 'recess.'</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/kantina.jpg" style="border: 1px solid #C0C0C0" width="260" height="169"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Kantina</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Klinika</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa klinika kami ginagamot kung kami ay may sakit.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/klinika.jpg" style="border: 1px solid #C0C0C0" width="249" height="180"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Klinika</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Palaruan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa palaruan kami naglalaro at nag-eehersisyo.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/palaruan.jpg" style="border: 1px solid #C0C0C0" width="313" height="150"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Palaruan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Hardin</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa hardin kami nagtatanim ng mga halamang pampaganda sa paligid.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/hardin.jpg" style="border: 1px solid #C0C0C0"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Hardin</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Silid-Aralan</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/blackboard.jpg" width="198" height="140" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pisara</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/chalk.jpg" width="182" height="140" style="border: 1px solid #C0C0C0"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">tisa</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/eraser-bb.jpg" width="180" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pambura ng pisara</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/school-supplies.jpg" width="187" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mga gamit sa pag-aaral</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/mesa-guro.jpg" width="187" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mesa at upuan ng guro</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/upuan-student.jpg" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">upuan ng mag-aaral</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Aklatan</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/aklat.jpg" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mga aklat</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/table-chairs-library.jpg" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mga mesa at upuan</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/kompyuter.jpg" style="border: 1px solid #808080"></font><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">kompyuter</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/mesa-librarian.jpg" width="175" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mesa ng laybraryan</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Kantina</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/table-chairs.jpg" width="182" height="140" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">hapag-kainan at mga silya</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/pinggan.jpg" width="140" height="140" style="border: 1px solid #C0C0C0"></p><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pinggan</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/kubyertos.jpg" width="187" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">kutsara at tinidor</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/baso.jpg" width="133" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">baso</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/tasa.jpg" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">tasa</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/platito.jpg" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">platito</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/bowl.jpg" style="border: 1px solid #C0C0C0" width="162" height="140"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">mangkok</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/pitsel.jpg" style="border: 1px solid #C0C0C0" width="140" height="140"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pitsel</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Klinika</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/kama2.jpg" width="195" height="140" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">kama</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/medkab.jpg" style="border: 1px solid #C0C0C0" width="172" height="140"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">kabinet ng mga gamot</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/timbangan.jpg" style="border: 1px solid #C0C0C0" width="165" height="140"></font><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">timbangan</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/wheelchair.jpg" width="140" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" color="#333333" style="font-size: 12pt">upuang may gulong</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/termometro.jpg" width="194" height="140" style="border: 1px solid #C0C0C0"></font><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">termometro</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/istetoskop.jpg" width="186" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">istetoskop</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Palaruan</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/swing.jpg" style="border: 1px solid #808080" width="207" height="140"></font></p>
																										<p style="margin: 10px"><font face="Arial" color="#333333" style="font-size: 12pt">'swing'</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/slide.jpg" width="190" height="140" style="border: 1px solid #C0C0C0"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">'slide'</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/seesaw.jpg" width="193" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">'seesaw'</font></td>
																										<td align="center" width="249">
																										<p style="margin-top: 10px; margin-bottom: 10px"><img border="0" src="../modules/images/sari-sari/bahay-bahayan.jpg" style="border: 1px solid #C0C0C0"></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">bahay-bahayan</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bagay sa Hardin</font><div align="center">
																								<table border="1" width="500" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-bottom: 30">
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/paso.jpg" style="border: 1px solid #808080"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">paso</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333"><img border="0" src="../modules/images/sari-sari/hose.jpg" width="152" height="140" style="border: 1px solid #C0C0C0"></font></p>
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">'hose'</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/pandilig.jpg" width="180" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pandilig</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/grass-cutter.jpg" width="140" height="140" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">gunting ng damo</font></td>
																									</tr>
																									<tr>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/shovel.jpg" style="border: 1px solid #C0C0C0"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">pala</font></td>
																										<td align="center" width="249">
																										<p style="margin: 10px"><img border="0" src="../modules/images/sari-sari/kalaykay.jpg" style="border: 1px solid #C0C0C0" width="156" height="140"><p style="margin: 10px"><font face="Arial" style="font-size: 12pt" color="#333333">kalaykay</font></td>
																									</tr>
																									</table>
																								</div>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga Pook na Malapit</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Aking Paaralan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Tahanan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang aming tahanan ay malapit sa aking paaralan. Dito nakatira ang aming buong pamilya. </font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/tahanan.jpg" style="border: 1px solid #C0C0C0"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Tahanan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Simbahan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May malapit ding simbahan sa aming paaralan. Dito nagsisimba at nagdarasal ang mga tao.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/simbahan.jpg" style="border: 1px solid #C0C0C0" width="230" height="172"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Simbahan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Tindahan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming tindahang malapit sa aming paaralan. Sa mga ito bumibili ang mga tao ng kanilang mga pangangailangan.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/tindahan.jpg" style="border: 1px solid #C0C0C0"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Tindahan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Basketbulan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mayroon akong nadadaanang basketbulan papuntang paaralan.&nbsp; Dito naglalaro ng basketbol ang mga tao.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/basketbulan.jpg" style="border: 1px solid #C0C0C0" width="241" height="154"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Basketbulan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5.&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">Parke</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May parkeng malapit sa aming paaralan.&nbsp; Dito namamasyal ang mga tao para maglibang.</font><p align="left" style="margin-top: 20px; margin-bottom: 5px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/parke.jpg" style="border: 1px solid #C0C0C0" width="260" height="158"></font></p>
																										<p align="left" style="margin-top: 5px; margin-bottom: 20px; margin-left:30px"><font face="Verdana" style="font-size: 13pt" color="#333333">Parke</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Comic Sans MS" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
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
        	<a href="/home-araling-panlipunan.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>