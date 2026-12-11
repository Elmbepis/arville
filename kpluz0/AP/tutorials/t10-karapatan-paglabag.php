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
<title>Mga Isyu sa Paglabag sa Karapatang Pantao - Araling Panlipunan sa 
KPluz.com</title>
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:140px; margin-right:140px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt; " color="#990000">
										Mga Isyu sa Paglabag</font></span></p>
										<p align="center" style="margin:0 140px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt; " color="#990000">
										sa Karapatang 
										Pantao</font></span></p>
										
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
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>Karapatang Pantao</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karapatan ninuman ang matugunan ang kanyang mga pangangailangan upang siya ay mabuhay nang may dignidad bilang tao. Ang katagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'karapatang pantao'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa mga karapatang tinatamasa ng tao sa sandaling siya ay isilang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Ang karapatang mabuhay,&nbsp; karapatang maging malaya,&nbsp; karapatang makapagpahayag ng kaisipan at damdamin, at karapatang maging kapantay ng ibang tao sa ilalim ng batas ay mga halimbawa ng mga karapatang pantao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mayroon tayong karapatan dahil tayo ay tao. Ang pagkakaroon ng karapatang pantao ay bahagi na ng pagiging tao at hindi na kinakailangan pang ito ay kilalanin ng pamahalaan sa estado sapagka't likas na itong bahagi ng tao.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Mahalagang malaman natin ang ating mga karapatan upang matamasa natin ang ating mga pangunahing pangangailangan bilang tao. Ang sinumang aagaw sa ating mga pangangailangan upang mabuhay o magtatangkang kumitil sa ating buhay ay lumalabag sa ating mga karapatan bilang tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Maaari tayong dumulog sa hukuman kung sakaling matatapakan ang alinman sa ating mga karapatan. Ang pagkilala sa karapatang pantao ay pagkilala rin sa karapatan ng iba. Ang pagkilala sa karapatan ng iba ay&nbsp; ating obligasyon bilang mamamayan kaya dapat nating igalang ang karapatan ng ibang tao sa lahat ng oras.</font></td>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Nakaraang</font></b><font face="Arial" color="#800080" style="font-size: 18pt"><b> 
														Paglabag</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>sa Karapatang Pantao</b></font>											</div>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglabag sa Karapatang Pantao</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Noong Panahon ng Kolonisasyon</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br>
																							Sinasabing naging dayuhan sa kanilang sariling bayan ang mga mamayanan ng mga bansang naging kolonya ng mga mayayamang bansa tulad ng Spain, Netherlands, France, Great Britain, at Portugal noong panahon ng kolonisasyon. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mamamayan sa mga bansang sinakop at ginawang kolonya ng mga bansang ito ay naging biktima ng sistematikong pang-aabuso at pananamantala. Ang mga mamayanan ay dumanas ng sapilitang paggawa, diskriminasyon, pagkabilanggo, pagpatay, at iba pa.<br>
																							&nbsp;<br>
																							Isang halimbawa ang naging mapait na karanasan ng India sa ilalim ng Imperyong 'British' sa loob ng mahabang panahon. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang pagpapatunay dito ang Amritsar Massacre noong Abril 13, 1919, kung saan pinaulanan ng bala ng&nbsp; 'British Indian Army' ang pagtitipon ng mga walang kalaban-labang mga Indian sa Amritsar, Punjab habang sila ay lumalahok sa 'Baishakhi' na isang 'harvest festival'. Ayon sa mga ulat, umabot sa 379 ang namatay at 1,200 ang nasugatan sa pangyayaring ito.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging Pilipinas ay hindi nakaligtas sa paglabag ng mga mananakop sa mga karapatang pantao ng ating mga ninuno nang mapasailalim tayo ng Espanya, Estados Unidos, at Hapon.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ang Holocaust</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Holocaust'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa pagpatay ng mga Alemang Nazi sa milyun-milyong mga 'Jews' noong Ikalawang Digmaang Pandaigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ginawang paglabag sa karapatang pantao ng mga 'Jews' sa ilalim ng pamumuno ni Adolf Hitler ay sistematiko. Ang mga Nazi ay 'etnosentriko' o 'ethnocentric', o may pananaw na ang kanilang lahi ay higit na nakatataas kaysa sa iba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsagawa ang mga Nazi ng isang malawakang operasyon upang puksain ang mga 'Jews' dahil sa paniniwalang ito. Ang mga 'Jews' na nahuli ay inilagay sa isang 'concentration camp' at pinatay sa 'gas chamber'. Ang ibang nga 'Jews' ay namatay dahil sa sakit sa loob ng kampo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Comfort Women</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">'Comfort women' ang tawag sa mga babaeng binihag ng mga Hapones noong Ikalawang Digmaang Pandaigdig upang sapilitang magkaloob sa mga sundalong Hapones ng serbisyong seksuwal. Ang mga 'comfort women' na ito ay nagmula sa mga bansang tulad ng Pilipinas, China, at Korea. Silang lahat ay dumanas ng pisikal, sikolohikal, at seksuwal na pang-aabuso. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hanggang ngayon ay patuloy pa ring humihingi ng katarungan ang mga 'comfort women'. Nais nilang humingi ng kapatawaran ang pamahalaan ng Hapon sa kanila at bayaran sila ng katumbas ng naging pinsala sa kanila. Nais din nilang talakayin ang madilim na kabanatang ito sa pag-aaral ng kasaysayan ng Hapon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																		</table>
											</div>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglabag sa Karapatang Pantao</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">ng mga Katutubong Mamamayan</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							Dumanas din (at dumaranas pa rin) ang mga katutubo sa iba't ibang panig ng mundo ng matinding paglabag sa kanilang karapatang pantao. Ang kalimitang lumalabag sa kanilang mga karapatan ay ang mga makabagong dayuhang nangangamkam ng kanilang mga katutubong lupain.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ay naging o nagiging biktima ng diskriminasyon sa lipunan at ng isang hindi makatarungang sistema ng pamahalaan, edukasyon, pamamahayag, empleyo, at iba pa. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanilang buhay ay nakasalalay sa kanilang lupaing ninuno. Dito lamang sila kumukuha ng kanilang pang-araw-araw na ikabubuhay at ito rin ang kanilang ginagawang tanghalan ng kanilang katutubong ritwal at tradisyon. Ang pagkamkam sa kanilang lupaing ninuno ay isang uri ng pagbura sa kanilang makasaysayang lahi. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinatawag na </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'ethnocide' </font>
																							<font face="Verdana" style="font-size: 13pt" color="#333333">ang pagpatay sa kultura, buhay, at kabuhayan ng mga katutubo. Kaliwa't kanan ang ginagawang operasyon ng pagtotroso, pagmimina, at pagpapatayo ng dambuhalang dam sa kanilang mga lupain na nagbubunga ng pagkasira ng tirahan ng mga katutubo. Bunga nito nawalan trabaho at nabubulabog ang tahimik nilang pamumuhay. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglabag sa Karapatang Pantao</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Noong Panahon ng Diktadura</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ating kasaysayan, ang madilim na panahon ng batas militar sa ilalim ni Pangulong Marcos ang nakitaan ng maraming halimbawa ng paglabag sa karapatang pantao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sunod-sunod ang naging paghuli sa mga kritiko ng pamahalaang diktatoryal. Dumanas ng pisikal at sikolohikal na pagpapahirap ang karamihan sa kanila. Nakaranas din ng seksuwal na pang-aabuso ang maraming kababaihang bilanggo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ring mga kaso kung saan hindi na nakita pang muli ang mga taong dinukot noong panahon ng diktadura. Marami ang naniniwalang sila ay pinaslang na. Tinatawag silang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'desaparecidos'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ang ibig sabihin sa Ingles ay 'disappeared'.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Kaso ng Paglabag</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Karapatang Pantao</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang katagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'yellow dog contract'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay&nbsp; tumutukoy sa isang kasunduang pinapipirmahan ng negosyante sa isang manggagawa bago siya tanggapin sa trabaho kung saan nanangako siyang hindi siya sasapi sa anumang unyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil parang ipinagbabawal nito ang pagtitipon ng mga manggagawa, ito ay intinuturing na isang anyo ng paglabag sa karapatang pantao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga kaso ring humahantong sa 'union busting' kung saan pilit na binubuwag ng nangangasiwa ang unyon sa kanyang kumanya. Ang 'union busting' ay isang halimbawa ng</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'unfair labor practice'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at lumalabag din ito sa karapatang pantao ng mga manggagawa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga rebeldeng kilusang kumukuha ng mga kasaping menor de edad o 'child soldiers' upang lumaban sa pamahalaan. Ito rin ay isang paglabag sa karapatang pantao ng mga 'child soldiers'. </font></td>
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
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>Pagsugpo ng Paglabag</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>sa Karapatang Pantao</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin:0 30px; " align="center">&nbsp;<p style="margin:0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Hakbang sa Pagsugpo ng</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglabag sa Karapatang Pantao</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga sumusunod ay ilan sa mga hakbang na makatutulong sa pagsugpo ng paglabag sa mga karapatang pantao:<br>
																							<br>
																							1. Kapag may marahas na kaguluhan o di-pagkakaunawaan sa isang lugar, dapat magkaroon ng mga ligtas na mapagtataguan ang mga inosenteng mamamayan upang mailayo sila sa mga pang-aabuso ng mga di nagkakaunawaan.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang pag-aaral tungkol sa mga karapatang pantao ay dapat gawing bahagi ng pampublikong edukasyon.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Dapat mag-organisa ng mga 'dialogue groups' na makatutulong sa pag-aayos ng pag-uusap sa pagitan ng magkaaway na pangkat-etniko upang labanan ang takot, lungkot, at pagdududa ng bawa't panig at maiwasan ang pang-aabuso ng mga karapatan ng mga tao sa magkabilang panig.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang mga lumalabag sa karapatang pantao ay namimihasa sa ganitong mga gawain dahil napapanatili nilang lihim ang mga ito.&nbsp; Dahil dito, dapat kumilos ang mga pandaigdigang saksi sa pagsisiwalat sa buong mundo ng mga nakikita nilang paglabag ng karapatang pantao. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Dapat bumuo ng isang 'truth commission' tuwing may mapapabagsak na pinunong may mga ginawang paglabag sa karapatang pantao upang maibestigahan ang mga katotohanan sa likod nito at mabigyan ng hustisya ang mga naging biktima.&nbsp; </font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Dapat ding magtalaga ng mga 'international war crimes tribunals' na maaaring magpataw ng parusa sa mga makapangyarihang taong lumalabag sa mga karpatang pantao sa panahon ng digmaan. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Dapat magbigay ng mga makataong pagtulong sa mga sibilyang biktima ng mga marahas na kaguluhan o digmaan. Kung may mga ganitong kaguluhan, marapat lamang na makapaghatid ng tubig, pagkain, gamot, at iba pang pangangailangan sa mga kawawang naiipit sa gulo. </font></td>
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