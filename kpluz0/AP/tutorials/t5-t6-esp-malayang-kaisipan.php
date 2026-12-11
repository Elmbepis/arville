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
<title>Pagpukaw sa Kamalayang Pilipino - Araling Panlipunan sa KPluz.com</title>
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
										Pagpukaw sa Kamalayang Pilipino</font></span>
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
														<b>
														<font face="Arial" size="5" color="#800080">
														Pag-aalsa Laban sa mga 
														Espanyol</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong una, naging maganda ang pagtanggap ng mga Pilipino sa mga 
																							Espanyol. Nakipagkaibigan sila sa mga ito at tinanggap ang mga handog ng 
																							pakikipagkaibigan. Nadama nila ang paggalang ng mga Espanyol sa kanilang 
																							kaugalian pati ang pamumuno ng matatanda sa barangay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi inakala ng mga Pilipino na ang magandang pakikipagkaibigan ay 
																							palabas lamang ng mga Espanyol upang makuha nila ang tiwala at kalooban ng 
																							mga Pilipino. Sa kanilang pamamahala, kapansin-pansin ang mga patakarang 
																							hindi makatao. Ikinagalit ito ng maraming Pilipino na naging daan ng mga pag-aalsa. 
																							</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga dahilan ng pag-aalsa ng mga Pilipino laban sa Espanyol ang mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Hindi nagkaroon ng mga karapatan ang mga Pilipino sa ilalim ng 
																							pamahalaang Espanyol. Nagbunga ito ng mga pansariling pagnanais 
																							na maipaghiganti ang sarili, kamag-anak, o kababayan sa 
																							pagmamalupit ng mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ninais ng mga Pilipino na magkaroon ng kalayaan at pagsasarili. 
																							Napakatagal ng panahon na sila ay naging sunud-sunuran sa mga 
																							dayuhan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Dumanas ng paghihirap sa kamay ng mga Espanyol ang mga katutubo 
																							bunga ng paniningil ng buwis, sapilitang pagtatrabaho, at iba pang 
																							patakaran ng pamahalaan. Nakadama ng masidhing paghihikahos ng 
																							mga Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. May mga opisyal na Espanyol at ng simbahan ang naging lubhang 
																							mapagmalabis. 
																							Napakaraming naitalang pag-aalsa sa panahon ng mga Kastila. </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Puro bigo at hindi naging matagumpay ang mga 
																							naunang pag-aalsa ng mga Pilipino. Sa mga panahong iyon, hindi pa 
																							lubos na handa ang mga Pilipino. Watak-watak kung sila ay kumilos. Karamihan 
																							ay walang armas at angkop na panlaban sa mga baril at kanyon ng mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit sa lahat, mas matapat ang maraming Pilipino sa Kastila kaysa sa kapwa 
																							nila Pilipino. May mga Pilipinong naging taksil at isinuplong ang mga kasamahan. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marubdob man ang pagnanais na labanan ang mga mananakop, ang mga 
																							pag-aalsa ay may iba't ibang dahilan naman. Hindi rin lubos na nakiisa sa mga 
																							katutubo ang mga mayayamang angkan na nagtatamasa ng kaginhawaan sa 
																							ilalim ng mga Kastila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit pa riyan, ang mga nagbangon ay nakipaglaban sa 
																							mga Kastila hindi bilang Pilipino, kundi bilang Ilokano, Kapampangan o Bisaya. 
																							Samakatwid, di pa nabubuo ang isang diwang Pilipino.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Nasyonalismong 
														Pilipino</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Salik na Nakapagpausbong</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng Damdaming Nasyonalismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang damdaming nasyonalismo ay ang pagkakaroon ng adhikaing mapabuti ang Inang Bayan.&nbsp; Ang ilang salik na nagtulak sa mga Pilipino upang isulong ang kanilang nasyonalismo ay ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							1. Pagbubukas ng Pilipinas sa pandaigdigang kalakalan&nbsp;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, maraming Pilipino ang nakarating sa ibang bansa. Namulat sila sa sariling kalagayan at natutong makisalamuha sa ibang 
																							dayuhan. Dahil sumigla rin ang kalakalan sa Maynila, naganyak ang halos 
																							lahat ng uri ng tao sa pangangalakal. 
&nbsp;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Pagkakaroon ng pang-gitnang uri ng lipunan (middle class)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Dulot ng kanilang kalagayan sa buhay kinalaban ng mga Pilipino 
																							ang mga Espanyol at prayle at humihiling ng mga pagbabago. Ipinadala 
																							nila sa Espanya at iba pang bansa ang kanilang mga anak upang magaral. 
																							Sila ang bumuo sa pangkat ilustrado, na siyang nagpasimula ng 
																							paghiling ng pagbabago at nagtanggol sa mga karapatan ng mga Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							3. Pagsibol ng kaisipang liberal sa Pilipinas: 
&nbsp;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dala ng Espanyol ang mga kaisipang liberal na ito buhat sa 
																							Europa. Ipinamalas nila ito sa kanilang malayang pagkilos at pananalita. 
																							Ang ganitong kaisipan, bagamat hindi tuwirang ipinalaganap ay tumimo 
																							sa isipan ng mga katutubong Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							4. Ang Kilusang Sekularisasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kilusang sekularisasyon ay itinatag upang ipagtanggol ang 
																							karapatan ng mga paring sekular sa mga parokya. Mayroong dalawang uri 
																							ng paring katoliko sa ating bansa noon. Ang regular at ang sekular. Ang 
																							paring regular ay kabilang sa isang orden tulad ng Agustinian, 
																							Pransiskano, at iba pa. Ang paring sekular naman ay hindi kabilang sa 
																							kahit anong orden. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; " color="#990000">5. Si Gobernador Carlos Maria dela Torre 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala si Gob. Carlos Maria dela Torre sa liberalismo at ipinamalas niya ito sa 
																							pamamagitan ng mga patakaran at mahusay na pakikitungo sa mga 
																							Pilipino. Pantay-pantay ang pagtingin niya sa mga Espanyol at mga 
																							Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinatupad niya ang sekularisasyon sa mga simbahan sa buong bansa. Nangahuhulugan ito na ang mga Pilipinong pari (tulad ng GOMBURZA) ang dapat na mamahala sa mga parokya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; " color="#990000">6. Ang Pag-aalsa sa Cavite noong 1872 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong panahon ng pamamahala ni Gobernador Izquierdo, naging 
																							mahigpit at nagdulot ng pahirap sa mga Pilipino ang kanyang mga 
																							kautusan. Inalisan niya ng karapatan at kabuhayan ang mga 
																							manggagawang Pilipino sa Cavite na hindi nagbabayad ng taunang 
																							buwis. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumaki ang isyu tungkol sa pag-aalsa sa Cavite at sinabi ni 
																							Izquierdo na ito'y isang rebolusyong naglalayong pabagsakin ang 
																							pangunahing Espanyol sa Pilipinas. Ngunit sa katunayan, hindi 
																							rebolusyon ang naganap sa Cavite kundi isang protesta lamang ng mga 
																							sundalo at manggagawa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; " color="#990000">7. Pagbitay sa Tatlong Paring Martir </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamalaking pagkakamali ni Gobernador Izquierdo ay ang 
																							pagpapabitay niya sa tatlong Pilipinong pari, sina Padre Gomez, Padre 
																							Burgos at Padre Zamora, ngayon ay kilala bilang Gomburza. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumanggi si 
																							Gregorio Meliton Matinez na ipahubad ang abito ng tatlong pari bago sila 
																							patayin. Naniniwala siya na walang kasalanan ang mga ito. Iniutos niya na 
																							patunugin ang mga kampana sa lahat ng simbahan sa Maynila sa oras ng 
																							kanilang kamatayan.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Kilusang Propaganda</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagsibol ng Kilusang Propaganda 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging tambad sa mga Pilipinong ilustrado o nakapag-aral ang mga 
																							tiwaling pamamahala ng mga Kastila. Nakita nila ang pangangailangan sa 
																							pagbabago ng pamamalakad o reporma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang bitayin ang GOMBURZA noong Pebrero 17, 1872, binuo ng ilang Pilipino sa Espanya ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kilusang Propaganda</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Nakilala sina Jose Rizal, Graciano 
																							Lopez Jaena at Marcelo H. del Pilar bilang mga pangunahing propagandista. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong nila ang pagmumungkahi ng 
																							mga reporma na sinikap nilang maiparating sa mga opisyal ng pamahalaan sa 
																							Espanya. Naging aktibo ang Kilusang Propaganda mula 1872 hanggang 1892.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Layunin ng Kilusang Propaganda 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nilayon ng mga propagandista na gumamit ng mapayapang paraan upang 
																							matamo ang kanilang karapatan. Nagmungkahi sila ng mga sumusunod para sa 
																							kalutasan ng mga suliranin sa Pilipinas: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. magkaroon ng pantay-pantay na pagtingin sa mga Pilipino at Espanyol sa 
																							harap ng batas,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. gawing lalawigan o bahagi ng bansang Espanya ang Pilipinas, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. magkaroon ng kinatawan ang Pilipinas sa Kortes ng Espanya, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. sekularisasyon ng mga pari o parokya sa Pilipinas, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagkalooban ang mga Pilipino ng kalayaan sa pagsasalita, 
																							pamamahayag, pagpupulong at paghaharap ng mga karaingan laban sa 
																							mga pang-aabuso, at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. bigyan ng pantay na karapatan ang mga Pilipino na maipagtanggol ang 
																							sarili sa mga kasalanang ipinararatang sa kanila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag ng pahayagan ang Kilusang Propaganda. Ito ang La 
																							Solidaridad. Nagsilbing instrumento ang pahayagan upang magsama-sama ang 
																							ating mga bayani at maipahayag ang kanilang damdamin. Si Graciano Lopez 
																							Jaena ang hinirang na patnugot ng nasabing pahayagan na naglabas ng unang 
																							isyu noong ika-15 ng Pebrero, 1889. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagpapalaganap ng mithiing Pilipino ay kasama rin sina Mariano 
																							Ponce, Antonio Luna, Jose Ma. Panganiban, at ilan pang hindi naging masigasig 
																							sa banding huli. Gumamit sila ng iba't ibang sagisag upang hindi makilala at 
																							mailigtas ang kanilang mga kaanak kung sakaling paghigantihan sila ng mga 
																							Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa sila ay mga anak-mayaman, ilan sa mga propagandista ay 
																							naging aktibo habang nasa Madrid at Europa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Layunin ng La Solidaridad </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nilayon ng La Solidaridad ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Tumulong sa mapayapang paraan upang makamtan ang mga pagbabago 
																							sa pulitika at lipunan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ilantad ang nakalulunos na kalagayan ng mga Pilipino sa bansa upang 
																							mabigyang-lunas ng Espanya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Hadlangan ang masasamang impluwensya ng nepotismo (paggamit ng 
																							impluwensya upang mapaunlakan ang isang kaanak) at konserbatismo 
																							(pagiging makaluma) sa pamamalakad ng pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Itaguyod ang mga kaisipang liberal at kaunlaran ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Ipaglaban ang makatuwirang mga mithiin ng mga Pilipino sa buhay, 
																							demokrasya, at pamumuhay na mapayapa at maligaya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Ilantad ang mga di kanais-nais na gawi ng mga prayle at mga tiwaling 
																							patakaran ng simbahan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Sikaping himukin ang mga Pilipino tungo sa pagkakaisa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging maayos ang unang isyu ng pahayagang La Solidaridad. 
																							Ang ikalawang isyu nito ay isinulat sa Madrid, Espanya. Ang unang 
																							patnugot na si Graciano Lopez Jaena ay sumulat ng Fray Botod na 
																							tumuligsa sa mga pang-aabuso ng mga prayleng Espanyol. Ang 
																							ikalawang patnugot ay si Marcelo H. del Pilar.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag at pinatnugutan 
																							niya ang Diariong Tagalog noong 1882 kung saan inilathala niya ang 
																							karaingan at kahilingan para sa mga pagbabago ng mahihirap. Sa La 
																							Solidaridad, gumamit siya ng sagisag na 'Plaridel'.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Dr. Jose Rizal, ang 
																							ating Pambansang Bayani, ang sumulat naman ng nobelang Noli Me 
																							Tangere kung saan tinalakay niya ang maling sistema ng lipunan na 
																							nagpapahirap sa mga Pilipino noon. Sa kanyang akdang El Filibusterismo, 
																							tinalakay naman ni Jose Rizal ang mga gawain ng isang rebolusyonaryo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagsulat sa La Solidaridad, gumamit si Rizal ng mga sagisag sa 
																							panulat tulad ng 'Dimasalang' at 'Laong-Laan'. Ang iba pang manunulat 
																							at ang kanilang mga sagisag ay sina: Mariano Ponce (Tikbalang, Naning 
																							at Kalipulako), Dominador Gomez (Romiro Franco), Antonio Luna (Tagailog), 
																							at Jose Maria Panganiban (Jomapa). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nalaunan at nagsara ang La Solidaridad bunga ng maraming 
																							balakid na kinaharap nito. Kulang ang pondo, walang kalayaan ang 
																							operasyon, at walang pagkakaisa ang mga Pilipino.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Si Dr. Jose Rizal 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging pangunahing propagandista at nagbuwis ng kanyang buhay 
																							dahil sa Kilusang Propaganda si Dr. Jose Rizal. Nabanggit na natin ang 
																							mga isinulat niyang aklat: Noli Me Tangere at El Filibusterismo. Ang mga 
																							aklat na iyan ay nagsilbing tagabukas ng isipan ng maraming 
																							mamamayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinadala si Jose Rizal sa Madrid at Europa ng kanyang kapatid na si Paciano upang doon mag-aral at paghandaan ang misyon ng Propaganda. 
																							Si Paciano ay naiugnay sa tatlong paring martir sapagkat siya ay malapit 
																							na kaibigan ni Padre Burgos.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ibang bansa, bagamat maraming 
																							sumusuporta sa kilusang propaganda, nalimi ni Rizal na hindi lubusang 
																							magtatagumpay ang kilusan kung hindi pag-iisahin ang mga Pilipino. 
																							Nadama din niya na kailangang bumalik sa sariling bansa upang pagisahin 
																							ang mga Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag ni Dr. Jose Rizal ang samahang La Liga Filipina sa 
																							Pilipinas noong 1892 bunga ng pagkabigo ng Kilusang Propaganda sa Espanya na 
																							makamit ang mithiin nito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang La Liga Filipina ay isang pansibikong 
																							organisasyong sinimulan ni Rizal pagbalik niya sa Pilipinas. Ang mga 
																							layunin ng La Liga ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Magkaroon ng pagkakaisa ang buong kapuluan para sa kapakanan ng 
																							lahat. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Matugunan ang bawat kaanib sa panahon ng pangangailangan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Makipaglaban sa lahat ng uri ng kasamaan at kawalang katarungan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Maisulong ang edukasyon, agrikultura, at pakikipaglaban. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Maisagawa ang mga pagbabago o reporma sa pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit hindi lumaganap ang adhikain ng La Liga. Dahilan sa 
																							kanyang mga isinulat at mga gawaing pang-reporma, ipinahuli si Jose 
																							Rizal ng pamahalaang Kastila, isinangkot sa mga pag-aalsa at ipinabaril 
																							sa harap ng madla noong Disyembre 30, 1896 sa Bagumgayan ngayon ay 
																							Luneta o Rizal Park. Kung nabigo man ang kilusang propaganda, 
																							nagkaroon naman ng damdaming makabayan na nagbunsod sa 
																							himagsikan.</font></td>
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