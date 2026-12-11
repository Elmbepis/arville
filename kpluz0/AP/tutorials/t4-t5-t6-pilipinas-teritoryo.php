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
<title>Kinalalagyan at Teritoryo ng Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Kinalalagyan at Teritoryo</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										ng Pilipinas</font></span>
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
														Lokasyon, Lawak, Hugis, 
														Topogra-</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														piya at Yamang Likas ng 
														Pilipinas</font></b>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Lokasyon, Lawak, at</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Hugis</font></span><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000"> ng Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipinas </font><font face="Verdana" style="font-size: 13pt" color="#333333">ang ikalawang pinakamalaking kapuluang matatagpuan sa rehiyong Timog-silangang Asya sa gawing itaas ng ekwador. Ang Asya ang pinakamalaking kalupaan o lupalop sa buong daigdig. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinagurian ang Pilipinas bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Pintuan ng Asya'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> dahil sa kinalalagyan nito sa Pasipiko at bilang bahagi ng kontinente at lupalop ng Asya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay nasa pagitan ng 4-21 degrees hilagang latitud at 116-127 degrees silangang longhitud. Samakatuwid, ito ay nakagitna sa dakong 13 degrees&nbsp; hilagang 
																							latitud at 122 degrees silangang longhitud. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay napapaligiran ng 
																							Bashi Channel sa hilaga, Dagat ng Sulu at Celebes sa timog, Dagat Pasipiko sa 
																							silangan at Katimugang Dagat ng Tsina sa kanluran.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay may sukat na 
																							1,150 milya (1,850 km) pahaba at 680 milya (1,060 km) palapad.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay may 
																							pangkalahatang sukat na 300,000 kilometro kwadrado. Ito ay higit na malaki kaysa 
																							Gran Britanya at Ireland, ngunit higit na maliit kumpara sa Hapon at Espanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Isla ng Y'ami 
																							sa Batanes ang nasa dulong hilaga, samantalang Saluag, Sibutu ang isla sa dulong 
																							Timog.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bansang nakapaligid sa Pilipinas ay ang Taiwan, Tsina at Hapon 
																							sa hilaga; Vietnam, Laos, Cambodia, Thailand, at Malaysia sa kanluran; at Borneo 
																							at Indonesya sa timog. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ating bansa ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'arkipelago'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 7,109 ang mga pulong 
																							bumubuo sa Pilipinas. 4,000 dito ay wala pang pangalan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							mga pangunahing isla sa arkipelago ng Pilipinas ay ang Luzon sa hilaga. Ito ay may 
																							sukat na 141,395 kilometro kwadrado. Ang ilan sa mas maliliit na isla ay ang Samar, Negros, Palawan, Mindoro, Leyte, Cebu, Bohol at Masbate. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Topograpiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Anyong Lupa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkalahatan, ang Pilipinas ay mabundok kaya't sagana ito sa mga 
																							bundok, bulubundukin at lambak. Ang pinakamataas na bundok ay ang Apo na 
																							halos 2,926.82 kilometro ang taas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatlong malalawak na bulubundukin ang 
																							matatagpuan sa Luzon. Ito ay ang Caraballo Sur sa may Abra, Ilokos Norte, at 
																							Cagayan, ang Caraballos Occidental na nahahati sa Cordillera Norte at 
																							Cordillera Central, at ang Sierra Madre na siyang pinakamahabang tuluy-tuloy 
																							na 
																							bulubundukin mula Cagayan hanggang Laguna de Bay. Ang bulubundukin ng 
																							Zambales ay nagsisimula sa Bolinao (Pangasinan) hanggang sa may 
																							dalampasigan ng Bataan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang bahagi ng 'Pacific Ring of fire,' ang Pilipinas ay kakikitaan ng halos 
																							50 bulkan. Labintatlo (13) dito ay aktibo. Ang mga pangunahing bulkan sa 
																							Pilipinas ay ang Mayon (Albay), Taal (Batangas), Bulusan (Sorsogon), Didicas, 
																							Kanlaon, Hibok-hibok, at Pinatubo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pangunahing lambak o kapatagan 
																							naman ay ang Lambak ng Gitnang Luzon at Lambak ng Cagayan sa Luzon, at 
																							ang Lambak ng Agusan at Lambak ng Cotabato sa Mindanao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Mga Anyong Tubig </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mahabang putul-putol na baybayin ng Pilipinas ay may sukat na 34,600 
																							kilometro. Dalawang beses itong higit na mahaba sa baybayin ng Estados 
																							Unidos. Matatagpuan ang mga look, daungan at gulpo sa mga baybayin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umaabot sa may 132 ilog ang nagagamit sa transportasyon. Ilan dito ay ang 
																							ilog ng Cagayan, ilog ng Pampanga, Agno at Pasig sa Luzon, ilog ng Agusan at 
																							Pulangi sa Mindanao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay may 59 na lawa. Anim sa pinakamalalaking lawa ay ang 
																							lawa ng Laguna, lawa ng Lanao, lawa ng Mainit sa Surigao del Norte, lawa ng 
																							Naujan, at lawa ng Bulusan. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Klima </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkalahatan, ang klima sa Pilipinas ay may kainitan. Ito ay pinahuhupa 
																							ng simoy ng hangin galing sa Dagat ng Tsina at Karagatang Pasipiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang panahon sa bansa: tag-araw at tag-ulan. Mula Marso hanggang 
																							Hunyo ay tag-araw, kung saan pinakamainit ang buwan ng Mayo. Samantala, 
																							mula Hulyo hanggang Oktubre ay tag-ulan. Mula Nobyembre hanggang Pebrero 
																							ay ang malalamig na buwan. Enero ang pinakamalamig na buwan na may 
																							temperaturang 25.4&nbsp; deg C hanggang 26.5&nbsp; deg C. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May pagkakaiba ang klima sa iba't 
																							ibang rehiyon batay sa altitud o taas ng lugar. May pagkakaiba rin sa 
																							nararanasang ulan at sa tindi ng nararanasang mga bagyo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Likas na Yaman </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay nagtataglay ng napakaraming likas na 
																							yaman. Matataba ang mga lupang matatagpuan sa ating mga kapatagan at 
																							lambak. Dahil dito, sagana tayo sa bigas, mais, buko, abaka, goma, tubo, prutas, gulay at kape. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ating mga kagubatan ay kakikitaan ng 3,000 uri ng 
																							mga puno tulad ng apitong, almon, lawan, guijo, ipil, tangili, narra, tindalo, at 
																							yakal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami rin tayong mineral na metal gaya ng ginto, iron, tanso, pilak, 
																							platinum, chromium, manganese, lead, at zinc. Mayroon ding mineral na hindi 
																							metal tulad ng coal, langis, asbestos, clay, gypsum, lime, asin, buhangin, 
																							graba, sulfur, aspalto, adobe, at marmol. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang isang arkipelago, ang Pilipinas 
																							ay mayaman sa isda at mga produktong dagat. Dito ay may 2,400 uri ng isda, at 
																							10,000 uri ng mga kabibe, perlas, at koral. Ang 'coral reef' sa Tubbataha ay ikaapat 
																							na pinakamalaki sa buong mundo at likas na tahanan ng mga isda.</font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pambansang Teritoryo</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay sa Artikulo ng Saligang-Batas ng 1987, ang teritoryo ng Pilipinas ay 
																							tumutukoy sa arkipelago, lahat ng mga isla at karagatang bumabalot dito, at ang 
																							iba pang teritoryo kung saan may hurisdiksyon ang Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito 
																							ay binubuo rin ng kalupaan (terrestrial), katubigan (fluvial) at panghimpapawid 
																							(aerial) na hangganan. Kasama rin dito ang teritoryo ng karagatan, kalatagan at 
																							kailaliman ng dagat.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga tubig na nasa pagitan at nagdudugtong sa mga isla 
																							ng arkipelago, gaano man kalalim o kalawak, ay bahagi ng panloob na 
																							mga dagat ng Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabuuan, ang hangganan ng teritoryo ng Pilipinas ay binubuo ng: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. lahat ng mga isla ng arkipelago, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. iba pang teritoryo kung saan may hurisdiksiyon o makapangyayari ang 
																							Pilipinas, at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. mga panloob na karagatan.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Territorial Sea</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'territorial sea' o teritoryo ng isang bansa sa karagatan ay itinakda ng United Nations Convention on the Law of the Sea (UNCLOS) noong 1982 na may hangganang aabot ng 12 'nautical miles' mula sa baybayin ng bansa.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Exclusive Economic Zone 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'exlusive economic zone' o EEZ ng isang bansa ay ang bahagi ng karagatan kung saan maaaring manggalugad o manguha ng mga likas na yaman ang naturang bansa. Ang sakop nito ay umaabot hanggang 200 'nautical miles' mula sa baybayin ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangkat ng mga Isla sa Kalayaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Isla sa Kalayaan ay hindi orihinal na kasali sa teritoryo ng 
																							Pilipinas noong iguhit ang Kasunduan ng Paris noong ika-10 ng Disyembre, 
																							1898. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa bisa ng P.D 1596 na pinirmahan noong ika-11 ng Hunyo, 1978, ay 
																							opisyal na ginawang bahagi ng hangganan ng Pilipinas ang mga Isla sa 
																							Kalayaan. Ibinatay ito sa karapatang pangkasaysayan at mga titulong legal. Ang 
																							Kalayaan ay isa nang munisipalidad ng Palawan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkasalukuyan, hindi 
																							lamang Pilipinas ang umaangkin sa mga isla ng Kalayaan. Inaangkin din ito ng 
																							Tsina, Vietnam, Brunei, at Taiwan. Suliranin ng Pilipinas kung paano babantayan 
																							ang mga isla. Hindi pa nakakakuha ng rekognisyon mula sa United Nations o 
																							Samahan ng mga Nagkakaisang Bansa. Ang Pilipinas ay hindi pa kinikilala 
																							bilang nagmamay-ari ng mga islang ito.</font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Rehiyonalisasyon</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay nahahati sa 16 na rehiyon. Halos taun-taon 
																							ay nadaragdagan ang bilang ng ating mga lalawigan at siyudad.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa tala noong 
																							taong 2000 ng Senado, ang Pilipinas ay binubuo ng 7,109 kapuluan, 16 na rehiyon, 
																							77 probinsiya, 67 na siyudad, 1,540 na munisipalidad at 41,934 na baranggay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil diyan, isinulong ng pamahalaan ang 
																							rehiyonalisasyon. Ang mga dahilan sa pagtatatag ng mga 
																							rehiyon ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. upang mapahusay ang administrasyon ng bansa, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. upang masiguro ang pantay na antas ng pamumuhay at pangkabuhayan ng 
																							mga tao, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. upang mapagbuti pa ang serbisyo ng mga ahensiya ng pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagtatatag ng mga rehiyon noong administrasyon ni Pangulong Marcos, 
																							ibinase ito sa mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. salik pang-heograpiko, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. kakayahang pamunuan ito, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. sosyo-ekonomik na debelopment, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. mga anyo ng transportasyon at komunikasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkasalukuyan, mayroong 16 na rehiyon sa Pilipinas. Ang bawat 
																							rehiyon ay may angking likas na yaman at sariling produkto.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							mga rehiyon ng Pilipinas ay: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon I - Ilokos: 
																							Ilokos Norte, Ilokos Sur, La Union, Pangasinan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">C.A.R - Cordillera Autonomous Rehiyon: 
																							Abra, Apayao, Benguet, Ifugao, Kalinga, Mt. Province 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon II - Lambak ng Cagayan: Batanes, Cagayan, Isabela, Nueva Vizcaya, Quirino </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon III - Gitnang Luzon: 
																							Bataan, Bulacan, Nueva Ecija, Pampanga, Tarlac, Zambales </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon IV - Katimugang Tagalog: 
																							Aurora, Batangas, Cavite, Laguna, Marinduque, Mindoro Occidental, 
																							Mindoro Oriental, Palawan, Quezon, Rizal, Romblon 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon V - Bicol: Albay, Camarines Norte, Camarines Sur, Catanduanes, Masbate, Sorsogon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon VI - Kanlurang Bisaya: 
																							Aklan, Antique, Capiz, Guimaras, Iloilo, Negros Occidental 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon VII - Gitnang Bisaya: 
																							Bohol, Cebu, Negros Oriental, Siquijor 
																							18 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon VIII - Silangang Bisaya: 
																							Biliran, Silangang Samar, Leyte, Hilagang Samar, Katimugang Samar, 
																							Katimugang Leyte, Samar 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon IX - Kanlurang Mindanao: Basilan, Zamboanga del Norte, Zamboanga del Sur. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon X - Hilagang Mindanao: Bukidnon, Camiguin, Misamis Occidental, Misamis Oriental 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon XI - Katimugang Mindanao: Compostela Valley, Davao, Davao del Sur, Davao Oriental, Sarangani, 
																							Timog Cotabato, Sultan Kudarat </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon XII - Gitnang Mindanao: Lanao del Norte, Cotabato </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Rehiyon XIII - CARAGA: 
																							Agusan del Norte, Agusan del Sur, Surigao del Norte, Surigao del Sur 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">ARMM - Autonomous Region of Muslim Mindanao: Lanao del Sur, Maguindanao, Sulu, Tawi-tawi </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">NCR - National Capital Region: Manila, Caloocan, Las Pinas, Makati, Malabon, Mandaluyong, Marikina, 
																							Muntinlupa, Navotas, Paranaque, Pasay, Pasig, Pateros, Quezon City, San 
																							Juan, Taguig, Valenzuela.</font></td>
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