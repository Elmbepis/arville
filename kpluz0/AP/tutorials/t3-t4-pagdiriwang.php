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
<title>Mga Pagdiriwang sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:50px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Pagdiriwang sa Pilipinas</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>Mga </b>
														</font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pambansang Pagdiriwang</font></b><font face="Arial" size="5" color="#800080"><b>
														</b>
														</font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pagdiriwang na Pansibiko</font><p style="margin: 0 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></p>
																							<div align="center">
																								<table border="1" width="95%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
																									<tr>
																										<td align="center">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt; font-weight: 700" color="#800080">Petsa</font></td>
																										<td align="center" width="382">
																										<p style="margin: 10px"><font face="Arial" style="font-size: 12pt; font-weight: 700" color="#800080">Pagdiriwang</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Enero 1</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ipinagdiriwang ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Bagong Taon</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Masayang sinasalubong ng mga tao ang pagpapalit ng taon.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Pebrero 25</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ipinagdiriwang sa araw na ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Rebolusyon sa EDSA</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ginugunita ang pagkakamit ng kalayaan sa mapayapang paraan.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Abril 9</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ipinagdiriwang ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ng Kagitingan</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ginugunita ang pakikipaglaban ng mga sundalong Pilipino laban sa mga dayuhang Hapones noong ikalawang digmaang pandaigdig.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Mayo 1</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ng mga Manggagawa</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ipinagdiriwang ng sambayanan ang mga buhay na bayani ng bansa, ang mga manggagawa.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Hunyo 12</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ng Kalayaan</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ito ang ang araw na ipinahayag ni Heneral Emilio Aguinaldo ang kalayaan mga Pilipino laban sa mga Kastila.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#990000">Huling Lunes ng Agosto</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ng mga Bayani</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ginugunita ang kabayanihan ng mga magigiting na bayaning Pilipino.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Nobyembre 30</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ni Andres Bonifacio</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ipinagdiriwang ang kaarawan ng bayaning si Andres Bonifacio.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Disyembre 30</font></td>
																										<td width="382">
																										<p style="margin: 10px"><font face="Verdana" color="#333333" style="font-size: 12pt">Ito ang </font><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ni Jose Rizal</font><font face="Verdana" style="font-size: 12pt" color="#333333">. Ginugunita sa araw na ito ang pagkamatay ng pambansang bayaning si Jose Rizal sa Bagumbayan.</font></td>
																									</tr>
																								</table>
																								</div>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 10px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pagdiriwang na Pan</font><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">relihiyon</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><div align="center">
																								<table border="1" width="95%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Ramadan</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333"><br>
																										Ginugunita ang pagkakapahayag ng banal na aklat, ang Koran kay Mohammed, ang propeta ng mga Muslim. Ito ang panahon ng kanilang pag-aayuno.<br>
																										</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Mahal na Araw</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Nagbabasa at umaawit ng pasyon bilang pag-alala sa pagpapakasakit, pagkamatay at muling pagkabuhay ni Hesukristo.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Araw ng mga Patay</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ay araw ng paggunita sa mga taong namayapa na. Ang mga tao ay naghahandog ng mga bulaklak at nagtitirik ng kandila sa puntod ng mga mahal sa buhay. Nakagawian na ng mga Pilipinong gawin ito tuwing Nobyembre 1.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Hariraya Puasa o Ed'l Ftr</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ang araw ng pasasalamat ng mga Muslim sa pagtatapos ng Ramadan.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Pista</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ito ay masayang pagdiriwang na panrelihiyon bilang parangal sa kaarawan ng mga patron.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Pasko</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Tuwing Pasko o Disyembre 25 ipinagdiriwang ang kapanganakan ni Hesukristo. Bilang paghahanda, nagsasagawa ng simbang gabi sa loob ng 9 na araw bago magpasko. </font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#990000">Santakrusan</font></td>
																										<td width="351">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 12pt" color="#333333">Ginaganap tuwing buwan ng Mayo. Tampok sa pagdiriwang ang Reyna Elena at Constantino dahil sa pagkakatagpo sa banal na krus.</font></td>
																									</tr>
																									</table>
																								</div>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 10px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga </b>
														</font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagdiriwang sa Luzon</font></b><font face="Arial" size="5" color="#800080"><b>
														</b>
														</font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pahiyas Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Quezon - Mayo 15)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pahiyas ay ang pinakatanyag na pagdiriwang
																							sa Quezon. Ang mga bahay ay pinupuno ng palamuting
																							kipling. Ang mga kipling ay manipis na biskwit na gawa sa
																							bigas na kinukulayan at isinasabit sa mga bahay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							Pahiyas ay isang pagdiriwang para sa patron ng Lucban na
																							si San Isidro Labrador. Nagkakaroon ng parada at prusisyon
																							sa buong bayan ng Lucban kung saan lahat ay nakikisali.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lalawigan ng Quezon ay naging tanyag sa mga lokal at
																							dayuhang turista dahil sa pinagdiriwang dito ang Pahiyas.
																							Ito ay ginaganap tuwing Mayo 15.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival2.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="254" height="150"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Moriones Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Marinduque - Semana Santa)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Moriones Festival ang tawag sa pagdiriwang sa
																							Marinduque. Ito ay isinasagawa tuwing mahal na araw. Ang
																							Morion ay nangangahulugang 'maskara' sa parte ng amor
																							ng Romano na ipinapantakip sa mukha noong panahong
																							Medyibal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Moriones ay ang mga taong nakasuot ng
																							maskara at nakagayak na nagmamartsa paikot sa bayan sa
																							loob ng pitong araw. Nagsisimula ito tuwing Lunes Santo at
																							nagtatapos sa Linggo ng Pagkabuhay.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival1.jpg" width="236" height="200" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Higantes Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Angono, Rizal - Nobyembre 23)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Higantes Festival na kilala rin sa tawag na Pista ni San
																							Clemente ay ipinagdiriwang tuwing ika-23 ng Nobyembre sa
																							Angono, Rizal. Ito ang pinakamalaking pagdiriwang para kay San
																							Clemente, patron ng mangingisda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang imahen ng santo ay
																							binibitbit ng mga lalaking deboto habang nagpuprusisyon
																							kasabay ang mga 'pahadores'. Ang mga 'pahadores' ay mga deboto na nakadamit ng kasuotan ng mga mangingisda,
																							sapatos na yari sa kahoy at may bitbit na sagwan, lambat at iba
																							pang gamit sa pangingisda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumasama rin sa prusisyon ang mga 'higantes', mga higanteng
																							gawa sa papel na may taas na umaabot sa sampu hanggang
																							labindalawang talampakan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatapos ang pagdiriwang sa
																							isang prusisyon patungong Laguna de Bay hanggang maibalik
																							ang imahen ng santo sa parokya.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival3.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Panagbenga Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Baguio - Pebrero)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pista ng Panagbenga o Pista ng mga Bulaklak ng Baguio o 'Baguio Flower Festival' ay ang taunang kapistahan sa Lungsod Baguio na idinaraos sa buong buwan ng Pebrero. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagmamalaki dito ang kasaganahan ng mga bulaklak sa Baguio gayun din ang mayamang kultura nila kung kaya't ito ay dinarayo taon-taon ng mga turista.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival4.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="289" height="150"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sayaw sa Obando</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Obando, Bulacan - Mayo)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Sayaw sa Obando ay isang pasayaw na pagdiriwang ng mga Pilipinong isinasagawa sa Obando, Bulacan, Pilipinas, sa pangunguna ng mga Obandenyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bawat taon, sa buwan ng Mayo at sa saliw ng tugtugin ng mga instrumentong yari sa kawayan, sumasayaw ang mga taga-Obando sa Bulacan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kalsadang sinusundan ng mga wangis ng kanilang mga santo sila sumasayaw habang umaawit ng kantang 'Santa Clara Pinung-Pino'.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sumakah Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Antipolo, Rizal - May 1)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sumakah Festival</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang pagdiriwang na ginaganap
																							tuwing ika-1 ng Mayo na nagbibigay halaga sa pangunahing
																							produkto ng Antipolo, suman, manga, kasoy at ang dating
																							pamamaraan ng paglalakbay sa mataas na bahagi ng Antipolo,
																							ang hamaka. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito rin ay nagpapakita ng makulay na kultura at
																							makasaysayang pinagmulan ng lalawigan.</font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga </b>
														</font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagdiriwang sa Visayas</font></b><font face="Arial" size="5" color="#800080"><b>
														</b>
														</font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ati-atihan Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Kalibo, Aklan - Enero)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagdiriwang tuwing ikalawa hanggang ikatlong linggo ng Enero kada taon ang pista ng Ati-atihan sa Kalibo, Aklan, bilang pagdakila sa Santo Nino. Nagpapahid ng uling sa mukha at katawan ang mga mananayaw, samantalang patuloy ang ritmo ng tambol na waring nagsasagutan sa himig ng &quot;Hala, Bira!&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makikilahok ang buong bayan sa pista, magbabahaginan ng pagkain at inumin, at isang linggong malalango ang mga lansangan. Hinango ang pista sa maalamat na pagtatagpo ng mga katutubo at ng mga Kristiyanong mananakop, at ang pagsamba sa Santo Nino na malimit hinihingan ng milagro.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival5.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sinulog Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Cebu - Enero)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pagdiriwang ng Sinulog ay nagaganap tuwing Enero sa Cebu tuwing Enero. Gaya ng Ati-atihan, ang Sinulog ay tinatampukan ng sagradong imahen ng Santo Nino, at sa himig ng &quot;Pit Senor! Hala, Bira!&quot; ay yayanigin ng tambol, palakpak, at hiyawan ng mga tao ang buong lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Sinulog ay binubuo ng halos isang buwan na paggunita sa mahal na patron ng mga Sebwano, at kabilang dito ang Sinulog Bazaar, ang timpalak Sinulog, ang sining at pangkulturang pagtatanghal, prusisyon, ang parada doon sa Ilog Mactan, ang Reyna ng Sinulog, at ang makukulay na kuwitis na pinasasabog sa himpapawid.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Dinagyang Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Iloilo - Enero)</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ang Dinagyang Festival ay isang relihiyoso at kultural na pagdiriwang na ginaganap sa lungsod ng Iloilo tuwing ikatlong linggo ng Enero o pagkatapos ng Sinulog sa Cebu at Ati-Atihan sa Aklan. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ginagawa ito bilang pagdiriwang sa pista ng Santo Nino at para na rin sa pagdating ng mga Malay sa Panay na nagdala ng ita sa lugar. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">MassKara Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Bacolod - Oktubre)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang MassKara Festival ay ipinagdiriwang sa Bacolod tuwing Oktubre. Kilala ito bilang isa sa pinakamakulay na pagdiriwang sa buong Pilipinas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Unang ginanap ang MassKara Festival bilang panghalili sa kinagawian nang pagdiriwang sa Bacolod na kinatatampukan ng parada ng mga militar, pagkilala sa ilang mga piling personalidad at mga programang musikal tuwing anibersaryo nang pagkakatatag ng naturang lungsod. Nagsimula ito noong panahon ng krisis sa naturang bayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kalahok sa pagdiriwang na ito ay nagsusuot ng makukulay na maskara. Nakangiti ang mga nasabing maskara na sumisimbulo ng ugali at pagkakakilanlan sa mga residente ng Bacolod bilang lungsod ng mga ngiti.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival6.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"><font face="Verdana" style="font-size: 13pt" color="#333333"> </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pintado-Kasadyahan Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Leyte - Hunyo 29)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pista ng Pintados, o tinatawag ding Pista ng Pintados-Kasadyaan, ay isang masayang pagdiriwang na tumatagal ng isang buwan, kung kailan din ginaganap ang 'Leyte Kasadyaan Festival of Festivals', ang 'Pintados Festival Ritual Dance Presentation' at ang 'Pagrayhak Grand Parade'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pagdiriwang ito ay sinasabing nagmula sa Pista ni Senor Santo Nino tuwing ika-29 ng Hunyo. Ipinagdiriwang ng mga taga-Leyte ang nasabing pista sa&nbsp; isang bukod-tangi at makulay na pamamaraan. Bihasa ang mga Bisaya sa pagtatato; ang mga lalaki't babae ay mahilig magtato sa kanilang sarili. </font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial" size="5" color="#800080">
														<b>Mga </b>
														</font><b>
														<font face="Arial" size="5" color="#800080">
														Pagdiriwang sa Mindanao</font></b><font face="Arial" size="5" color="#800080"><b>
														</b>
														</font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kadayawan sa Dabaw</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Davao - Agosto)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pista ng Kadayawan sa Dabaw ay isang linggong selebrasyon ng pasasalamat para sa masaganang ani. Ito ay ipinagdiriwang tuwing ikatlong linggo ng Agosto sa Lungsod ng Davao.<br>
																							<br>
																							Ang salitang 'Kadayawan' ay nagmula sa katutubong salitang 'dayao' na ang ibig sabihin ay 'madayaw' - isang ekspresyon na ginagamit din upang ipaliwanag ang mga bagay na mahalaga, maganda, mabuti at kapaki-pakinabang. Sa Mandaya, ito ay tumutukoy sa isang magandang bagay na nagdadala ng suwerte. </font>
																							<p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival8.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="229" height="150"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Tuna Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(General Santos - Agosto/Setyembre)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Tuna Festival ay isang pagdiriwang na nagaganap sa loob ng isang linggo, simula huling linggo ng Agosto hanggang unang linggo ng Setyembre. Ito ay nagaganap sa General Santos City, na siyang tinuturing na 'Tuna Capital' ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang okasyong ito ay nagsisilbing pagpapahalaga sa tuna bilang pangunahing pinagkukunan ng kita ng lugar. Ito rin ay dinadayo ng libu-libong mga turista, kung kaya't ang Tuna Festival ay pinapahalagahan din bilang isa sa mga pinakasikat na 'tourist attraction' sa bansa.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/festival7.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="266" height="130"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">La Hermosa Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(Zamboanga - Oktubre)</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ang Zamboanga La Hermosa o Fiesta Pilar ay isa sa mga pistang ipinagdiriwang sa Zamboanga bilang pagbibigay-pugay sa milagrosong imahen ng Ating Babae ng Pilar sa Fort Pila. Naniniwala ang mga taga-Zamboanga na naging simbolong kultural ang imahen sa pagkakaisa ng mga tao sa kanilang lugar.<br>
																							<br>
																							Nagsisimula sa 1 hanggang 12 ng Oktubre ang fiesta, kung saan isinasagawa ang novena, paputok, parada, kultural na pagtatanghal, regatta, at ang parada ng Miss Zamboanga.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kalilangan Festival</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; " color="#990000">(General Santos - Pebrero)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kalilangan Festival ay isa sa mga pagdiriwang sa Pilipinas na dinadayo ng maraming turista taun-taon. Ito ay ipinagdiriwang ng mga taga-General Santos sa Timog Cotabato tuwing huling linggo ng Pebrero ng taon. Ipinapakita dito ang mayamang kultura ng nasabing lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kalilangan ay nagmula sa salitang kalilang na mula sa dialekto ng mga taga-Maguindanao. Ito ay nangangahulugang 'pagdiriwang,' 'kapistahan' o 'kasiyahan.'</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																		</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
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