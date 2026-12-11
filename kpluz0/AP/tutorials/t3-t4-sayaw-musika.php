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
<title>Mga Sayaw at Musika sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Mga Sayaw at Musika sa Pilipinas</font></span>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Sayaw at Musika</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mula sa Luzon</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Habanera</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon III)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Habanera</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sayaw na nagmula sa bansang Cuba. Nagsimula itong lumaganap sa Pilipinas sa bayan ng Botolan sa lalawigan ng Zambales. Kalimitang ginagamit ito bilang sayaw para sa mga handaang pangkasal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karaniwang nakikilahok sa sayaw na ito ang mga magulang ng mga ikakasal at ang mga abay na babae at lalaki. Itinatampok din ang mga ikakasal sa isang solong sayaw.</font><p style="margin: 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance4.jpg" style="border: 1px solid #C0C0C0"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Maglalatik</font></span></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Maglalatik</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang pandigmaang sayaw na katutubo sa Laguna. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gumagamit ng bao ng niyog ang mga nagsasayaw. Kanilang inilalagay ang mga ito sa likod, dibdib, balakang, at hita. Pumapalo sila sa mga bao ng niyog ayon sa tugtog ng Maglalatik.</font><p style="margin: 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance1.jpg" width="170" height="176" style="border: 1px solid #C0C0C0"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pandanggo sa Ilaw</font></span></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-B)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sayaw na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pandanggo sa Ilaw</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay katutubo sa Lubang at Mindoro. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May tatlong tinghoy o 'oil lamps' ang mga nagsasayaw na babae. Maninimbang siya ng isang tinghoy sa ibabaw ng ulo at tig-isang tinghoy sa mga kamay. Minsan, imbes na tinghoy ay kandilang nasa loob ng baso ang ginagamit dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para sayawin ang pandanggo sa ilaw ng mananayaw, kailangan niya ng magandang bikas o 'posture' at mahusay na panimbang.</font><p style="margin: 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance5.jpg" width="272" height="160" style="border: 1px solid #C0C0C0"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mazurka Mindorenya</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt; " color="#990000">Mazurka Mindorenya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagsimula sa
																							lalawigan ng Mindoro noong ika-16 na siglo na
																							panahon pa ng mga Espanyol.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Don
																							Antonio Luna ang itinuturing na
																							pinakamagaling sa
																							pagsasayaw ng Mazurka noong
																							kanyang kapanahunan. Siya rin ang nagpalaganap ng
																							sayaw na ito sa kapuluan ng
																							Mindoro.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga babaeng mananayaw ay nagsusuot ng 'Maria Clara' habang ang mga lalaki naman ay naka-barong at itim na pantalon.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:20px" align="justify"><img border="0" src="../modules/images/sari-sari/dance9.jpg" style="border: 1px solid #C0C0C0"> </td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sayaw na Pandang-Gitab</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-B)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Pandang-Gitab</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o &quot;The Festival of Lights&quot; ang 'official
																							festival' ng lalawigan ng Oriental Mindoro bilang pagpapakilala sa mayamang kultura
																							nito at bilang panghihikayat sa mga lokal at dayuhang turista na
																							bumisita roon.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa saliw ng tugtugin ng 'Pandanggo
																							sa Ilaw', ang mga mananayaw na may makulay na damit at
																							may hawak na gasera ay sabay sabay na umiindayog sa tapat
																							ng simbahan. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sayaw ay nag-uugat sa tradisyon ng mga lugar
																							kung saan ang mga kababaihan ay hinahatid ang mga
																							mangingisdang pumapalaot sa madaling araw. Ang mga hawak
																							na gasera ng mga kababaihan ay nagsisibing ilaw at liwanag
																							para sa mga mangingisda. 
																							
																							</font>
																							<p style="margin: 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance6.jpg" width="219" height="150" style="border: 1px solid #C0C0C0"></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">La
																							Estudiyantina</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sayaw na </font><font face="Verdana" style="font-size: 13pt" color="#990000">La
																							Estudiyantina</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay
																							karaniwang sinasayaw ng
																							mga kababaihang may
																							hawak na aklat o abaniko,
																							mga bagay na kalilimitang
																							ginagamit ng mga
																							kababaihang estudyante.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Isang sikat na bersyon ng sayaw na ito ay nagmula sa Atimonan,
																							Quezon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td align="justify">
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Balse</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon NCR)</font><p style="margin: 0 30px; " align="left">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Balse</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'waltz' ay isang sayaw na dinala ng mga Kastila sa Pilipinas. Ito ay tanyag sa lugar ng Marikina noong panahon ng mga Kastila kaya tinatawag din itong 'Balse Marikina' roon.</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang balse ay sinasayaw pagkatapos ng Lutrina (isang gawaing panrelihiyon), at sinasabayan ang musika ng mga mananayaw habang sinasaliwan naman ng tugtog ng musikong Bumbong.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="left"><img border="0" src="../modules/images/sari-sari/dance7.jpg" width="148" height="150" style="margin-top: 10; margin-bottom: 10"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td align="justify">&nbsp;</td>
																			</tr>
																			<tr>
																				<td align="justify">
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Imunan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon III)</font><p style="margin: 0 30px; " align="left">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Imunan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sayaw ng ligawang sinimulan ng mga Ilocano. Ang sayaw ay naglalarawan ng ligawang may halong pagseselos. Kalimitang sinasayaw ito ng isang lalaki at dalawang babae.&nbsp;&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lalaking mananayaw ay magpapakita ng panunuyo sa mga dilag. Sa katapusan ng sayaw, ang selos ay mawawala at ang tatlong mananayaw ay makikitaan ng magandang pakikitungo sa isa't isa.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="left"><img border="0" src="../modules/images/sari-sari/dance8.jpg" style="margin-top: 10; margin-bottom: 10" width="194" height="140"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td align="justify">&nbsp;</td>
																			</tr>
																			<tr>
																				<td align="justify">
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Jota Gumaquena</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-A)</font><p style="margin: 0 30px; " align="left">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt; " color="#990000">Jota Gumaquena</font><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000"> </font><font face="Verdana" style="font-size: 13pt" color="#333333">ay isang sayaw na dating sikat na sikat sa mga mayayamang pamilya ng Gumaca, Tayabas (na ngayon ay Quezon). </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Sr. Herminigildo Omana, isang kilalang-kilalang lokal na musikero noong panahong iyon, ang siyang nagsimula ng sayaw na ito. Naging sikat ito sa mga kabataan at ipinamana sa mga salinlahi.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Jota de Paragua</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-B)</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt; " color="#990000">Jota de Paragua</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sayaw sa Palawan na nagpapakita ng impluwensya ng Kastila sa pamamagitan ng 'Zapateados' (galaw ng mga paa), 'Labrados' (galaw ng mga bisig), at damit na estilong 'Sevillana'. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iwinawagayway ng mga babaing mahinhin ang kanilang mga manton, o panggayak na mga balabal, samantalang ang mga maginoo naman ay sumasabay sa bilis ng hakbang at may mga kastanyetas na kawayan. </font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="left"><img border="0" src="../modules/images/sari-sari/dancef.jpg" style="margin-top: 10; margin-bottom: 10"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Sabalan Lulay</b></font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon IV-B)</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Sabalan Lulay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagmula sa baryo ng Malamig sa bayan ng Goria, Oriental Mindoro. Ito'y bahagi ng seremonya ng kasal na may apat na bahagi: sabalan, pamalaye, sabog, at dapit. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsisimula ito sa pagsayaw ng maginoo sa paligid ng kanyang katambal na babae. Di maglalaon, ang babae ay makikipagsayaw din sa lalake. </font>
																							<p style="margin: 0 30px; " align="left">&nbsp;</td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Sayaw at Musika</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mula sa Visayas</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Tinikling</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon VIII)</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Tinikling</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang dating pambansang sayaw ng Pilipinas. Pinangalan itong sayaw na ito sa ibong Tikling na katutubo sa Leyte. </font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iniilagan ng mga nagsasayaw ang haligi na kawayan kagaya ng pag-ilag ng mga tikling sa magsasaka ng palay kapag hinuhuli sila. Mabilis na mabilis ang kilos ng mga paa ng mga nagsasayaw.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/danceb.jpg" style="border:1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="235" height="140"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Kuratsa</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon VIII)</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kuratsa</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sayaw ng panliligaw na nanggaling sa Bohol, subalit kilala rin ito sa mga Ilokano. </font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mananayaw na lalaki ay lumalapit at nanliligaw sa babae sa pamamagitan ng pagsayaw. Ginagaya ng kanilang mga paggalaw ang ligawan sa pagitan ng isang tandang at isang inahin.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/danced.jpg" style="border:1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="202" height="150"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Panderetas</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon VI)</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangalang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Panderetas'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng sayaw na ito ay galing sa tawag sa instrumentong dala-dala ng mga babaeng sumasayaw nito. Ang instrumentong panderetas ay isang tamborinang may mahinang tunog. Ang sayaw na ito ay nagmula sa Tanza, Iloilo. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula ika-16 ng Disyembre hanggang ika-6 ng Enero sa Visayas, may mga grupo ng tao ang nagbabahay-bahay upang awitin ang Pamaskong tinatawag na 'Daigon.' Sa ilang mga lugar, ang awit ay karaniwang sinusundan ng ilang mga sayaw, at ang isa sa mga sayaw na ito'y ang Panderetas.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dancee.jpg" style="border:1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="179" height="180"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Lanceros de Negros</font></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon VI)</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong panahon ng Kastila sa Pilipinas, ang sayaw na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lanceros de Negros</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sikat at kasiya-siyang sayaw para sa apat na magkakatambal. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito'y sinasayaw sa mga mahahalagang okasyon upang pormal na buksan ang isang malaking sayawan. Ang isang bersyon nito ay mula sa Silay, Negros Occidental. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Karinyosa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Pambansa)</font><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
																							</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Karinyosa</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sayaw na nagmula sa mga Kastila. Ito ang pumalit sa Tinikling bilang pambansang sayaw ng Pilipinas. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sayaw na ito ay ginagamitan ng pamaypay o panyo. Nagsusuot ng damit na 'Maria Clara' at Barong Tagalog ang mga nagsasayaw nito. Ang Karinyosa ay kadalasang tinutugtugan ng isang Rondalla.<br>
&nbsp;<br>
																							Ang isang babae ay may hawak na abaniko o panwelo kung saan siya'y patago-tago sa kanyang napupusuan. Ang binata naman ay humahabol-habol at nagpapahiwatig na sinisinta niya ang dalaga. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napakarami ng bersiyon ng sayaw na ito subalit ang indak ng pagtataguan ay makikita kahit saan mang panig ng Pilipinas.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dancec.jpg" style="border:1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="271" height="140"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Sayaw at Musika</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mula sa Mindanao</font></b>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Singkil</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon X)</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Singkil</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o Sayaw sa Kasingkil ay isang sikat na sayaw ng mga Maranao. Ang salitang singkil ay nangangahulugang paluputan ang paa ng kahit anong bagay gaya ng baging o kahit anong madadaan.</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mananayaw ay isang princesang Muslim, kanyang mga katulong, at isang prinsipe. Habang nagsasayaw, ang prinsesa at prinsipe ay tumatapak sa gitna ng mga posteng kawayang pinag-uuntugan.</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsusuot ang mga mananayaw ng makukulay na baro. Ang princesa ay nagdadala ng abaniko; ang mga katulong ay nagdadala ng payong; at ang prinsipe ay nagdadala ng espada. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Minsan, ang singkil ay sinasayaw nang walang prinsipeng kasama ang prinsesa.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance2.jpg" width="221" height="180" style="border: 1px solid #C0C0C0; margin-top:10; margin-bottom:10"><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Itik-Itik </font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon XIII)</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Itik-Itik</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sikat na sayaw sa mga bisaya sa probinsya ng Surigao del Norte.
																							</font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami itong mga iba-ibang galaw at hakbang.&nbsp; Ang mananayaw ang pumipili kung aling mga hakbang at galaw ang pagsasama-samahin. Ang pagsayaw nito ay katulad ng paggalaw ng isang pato o itik.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font>
																							<p style="margin: 10px 30px; " align="justify"><img border="0" src="../modules/images/sari-sari/dance3.jpg" width="139" height="180"><p style="margin: 0 30px; " align="center">&nbsp;</td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Dugso</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Mula sa Rehiyon X)</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ang </font>
																							<font FACE="Verdana" style="font-size: 13pt" color="#990000">Dugso</font><font FACE="Verdana" style="font-size: 13pt" color="#333333"> ay isang seremonyal na sayaw na kadalasan ay tinatanghal tuwing may malaking pista o kaya'y bilang pasasalamat sa magandang ani o kapalaran.&nbsp; Pinaniniwalaang sa Bukidnon nagsimula ang sayaw na ito. Naging kilala ang sayaw na ito dahil sa ganda ng kasuotang gamit dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga babae ay nagsusuot ng makukulay na 'head dresses'. Ang kanilang mga damit ay makukulay din at kalimitang may disenyong 'plaid'.&nbsp; Nagsusuot din sila ng 'anklets' na tumutunog habang sila ay nagsasayaw sa palibot ng isang apoy o kawayang may dekorasyong palay at mais.</font><p style="margin: 20px 30px" align="justify"><img border="0" src="../modules/images/sari-sari/dancea.jpg" style="margin-top: 10; margin-bottom: 10" width="314" height="140"></td>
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