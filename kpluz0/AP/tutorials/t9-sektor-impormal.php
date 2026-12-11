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
<title>Ang Impormal na Sektor - Araling Panlipunan sa KPluz.com</title>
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
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Ang Impormal na Sektor</font></span></p>
										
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Kahulugan ng</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Impormal na Sektor</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing nagmula ang paggamit ng konsepto ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">impormal na sektor</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa inilahad na 'economic development model' ni W. Arthur Lewis. Inilarawan niya ito bilang uri ng hanapbuhay na kabilang sa mga bansang papaunlad pa lamang (developing countries). Partikular sa mga ito ang uri ng trabahong hindi bahagi ng makabagong sektor ng industriya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pormal na paggamit&nbsp; ng mga ekonomista at iskolar ng konsepto ng impormal na sektor ay nagsimula noong 1970's dahil sa isinagawang pag-aaral ni Keith Hart, isang antropolohistang Ingles na nagsuri ng mga gawaing pang-ekonomiya ng mga taong naninirahan sa Acrra, Ghana. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginamit ni Hart ang konseptong ito upang ilarawan ang uri ng hanapbuhay ng mga tao rito. Ito ay sinangayunan<br>
																							ng International Labour Organization (ILO) batay sa kanilang isinagawang First ILO World Employment Mission sa Kenya, Africa noong 1972. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay sa resulta ng kanilang misyon, nalaman nilang marami ang mga may hanapbuhay na nasa labas ng regular na industriya o ng itinatakda ng batas. Kaugnay nito, ang International Labor Organization (ILO) ay gumawa ng resolusyon upang magkaroon ng pandaigdigang batayan sa paglalarawan ng impormal na sektor. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa isinagawang 15th International Conference of Labor Statisticians noong Enero 19-28, 1993 sa Geneva, Switzerland, ayon sa ILO, ang impormal na sektor ay nagtataglay ng malawak na katangian. Ito ay binubuo ng mga yunit na nagsasagawa ng pagbuo ng produkto at serbisyo na may layuning makalikha ng empleyo o trabaho at magdulot ng kita sa taong lumalahok dito.</font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga gawain sa impormal na sektor ay naisasagawa dulot ng mababang antas ng organisasyon, hindi pagsunod sa itinatakdang kapital at pamantayan, at napakaliit na antas ng produksiyon. Ang mga kasapi sa pagsasagawa ng mga gawain sa produksiyon sa ilalim nito ay kadalasang mga kamag-anak o malalapit na kaibigan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay walang pormal na pagsunod sa mga patakarang itinakda ng pamahalaan. Kaugnay nito, noong Abril 2008, nagsagawa ang National Statistics Office (NSO) ng Informal Sector Survey (ISS). Ito ang kauna-unahang pambansang sarbey tungkol sa impormal na sektor sa Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay rito, lumabas na mayroong halos 10.5 milyong tao ang kabilang sa impormal na sektor. Ang tinatawag na self-employed ay humigit-kumulang 9.1 milyong katao at ang mga employers ay nasa 1.3 milyong katao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban pa rito, sa isinagawang Labor Force Survey (LFS) ng taong ding iyon (Abril 2008), lumabas na mayroong 36.4 milyong tao ang kabilang sa lakas-paggawa at 30% nito ay kabilang sa mga 'informal sector operators'. Sa kabuuang bilang na ito, 2/3 ay mga kalalakihan at, kung ibabatay naman sa edad o gulang, 75% ay nasa 35 gulang pataas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa isang akda ni Cleofe S. Pastrana ng NEDA, kanyang binigyang-diin na ang impormal na sektor ay nakatutulong sapagkat nakapagbibigay ito ng empleyo o trabaho sa mga mamamayan. Ito ay nagdudulot din ng pagkakalikha ng mga produkto at serbisyong tutugon sa ating mga pangangailangan. </font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kita ng impormal na sektor ay hindi naisasama sa kabuuang Gross Domestic Product (GDP) ng bansa subalit tinataya na ang halaga ng produkto at serbisyo mula rito ay nasa 30%. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ayon naman sa IBON Foundation, ang impormal na sektor ay paraan ng mga mamamayan lalo<br>
																							na ang kabilang sa tinatawag na 'isang kahig, isang tuka' upang magkaroon ng kabuhayan lalo na sa tuwing panahon ng pangangailangan at kagipitan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban pa rito, inilalarawan din nito ang pag-iral ng kawalan ng hanapbuhay at ang kahirapan ang siyang nagtutulak sa tao na pumasok sa ganitong uri ng sitwasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang impormal na sektor ay tinatawag din minsang 'underground economy' o 'hidden economy'. Ilan sa mga halimbawa ng mga taong kabilang sa sektor na ito ay ang mga 'sidewalk vendors', 'pedicab drivers', at karpintero.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sumusunod ay mga karaniwang katangian ng impormal na sektor: 1) hindi nakarehistro sa pamahalaan, 2) hindi nagbabayad ng buwis mula sa kinikita, at 3) hindi nakapaloob sa legal at pormal na balangkas na inilatag ng pamahalaan para sa pagnenegosyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkalahatan, hindi lamang sa ating bansa may impormal na sektor. Ito ay nagaganap kahit sa iba pang bansa sa daigdig. </font></td>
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Mga Dahilan ng 
														Pananatili</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng </font></b>
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Impormal na Sektor</b></font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming mga magkakaugnay na salik ang itinuturong dahilan kung bakit
																							patuloy na lumalaganap ang impormal na sektor sa iba't ibang bansa. Sa pangkalahatan,
																							sinasalamin ng pag-iral ng impormal na sektor ang hindi pantay na pag-unlad ng mga
																							sektor ng ekonomiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban pa rito, ang kakulangan ng sapat na hanapbuhay o
																							kung hindi naman ay ang tamang pagpapatupad ng batas tungkol sa paggawa ay ilan
																							sa dahilan sa pag-iral ng impormal na sektor.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ayon sa aklat na &quot;Ekonomiks: Mga Konsepto at Aplikasyon&quot; (2012) nina Balitao et al., ang sumusunod ay ilan sa pinaniniwalaang kadahilanan kung bakit
																							pumapasok ang mga mamamayaan sa impormal na sektor:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. upang makaligtas sa pagbabayad ng buwis sa pamahalaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. upang makaiwas sa masyadong mahaba at masalimuot na proseso ng
																							pakikipagtransaksiyon sa pamahalaan o ang tinatawag na bureaucratic
																							red tape (sa aspektong ito ay pumapasok ang labis na regulasyon ng
																							pamahalaan)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. kawalan ng regulasyon mula sa pamahalaan na kung saan ang mga
																							batas at programa ay hindi naipapatupad nang maayos</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. upang makapaghanapbuhay nang hindi gumagamit ng malaking kapital
																							o puhunan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. upang mapangibabawan ang matinding kahirapan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban pa rito, ang migrasyon ng mga tao mula sa kanayunan patungo sa
																							Metro Manila at iba pang malalaking lungsod ay isa ding dahilan kung bakit patuloy na
																							lumalaki ang impormal na sektor.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayumpaman, masasabi rin nating ang paglaganap ng impormal na sektor
																							ay nagpapakita ng pagkakaroon ng ugaling mapamaraan ng mga Pilipino upang
																							mapaglabanan ang hamon ng kahirapan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinapakita rin nito ang pagiging matatag
																							laban sa mga suliraning pangkabuhayan, gaya ng mataas na presyo ng bilihin,
																							kawalan ng trabaho, maliit na pasahod, at mababang antas ng edukasyon.</font></td>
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
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Mga Epekto ng 
														Impormal</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														na Sektor</font></b><font color="#800080" face="Arial" style="font-size: 18pt"><b> 
														sa Ekonomiya</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-iral ng impormal na sektor ay nagdudulot ng<br>
																							sumusunod na epekto sa ekonomiya:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Pagbaba ng halaga ng nalilikom na buwis </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil ang mga kabilang sa
																							impormal na sektor ay hindi nakarehistro, hindi rin sila nagbabayad ng buwis
																							mula sa kanilang kinikita o operasyon. Ito ay nangangahulugan ng malaking
																							pagbawas sa kabuuang koleksiyon o maaaring kitain ng pamahalaan sa
																							pangongolekta ng buwis</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Banta sa kapakanan ng mga mamimili</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil ang mga bumubuo sa impormal
																							na sektor ay hindi rehistrado at hindi sumusunod ayon sa itinatalaga ng batas
																							tungkol sa kanilang operasyon, maaaring ang mga produkto o serbisyo ay
																							hindi pasado sa quality control o standards ayon sa itinakda ng Consumer
																							Act of the Philippines, kung kaya't ang mga mamimiling tumatangkilik dito ay
																							maaaring mapahamak, maabuso, o mapagsamantalahan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Paglaganap ng mga ilegal na gawain</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kagustuhan na kumita nang
																							mabilisan, ang mga tao ay nauudyok na pumasok sa impormal na sektor na
																							kung minsan ay mga gawaing ilegal o labag sa batas. Halimbawa ng mga
																							gawaing labag sa batas ay ang prostitusyon, pagbebenta ng ipinagbabawal na
																							gamot, at ang pagkakaroon ng mga ilegal na pasugalan. Isa sa pinakamaiinit
																							na isyu ngayon ay ang pamimirata partikular na ang software piracy. </font></td>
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
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Batas na may 
														Kinalaman</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Impormal na Sektor</font></b></p>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilan sa mga batas, programa, at mga patakarang pang-ekonomiya na may kaugnayan sa impormal na sektor ay ang sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Republic Act 8425</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang batas na ito ay kilala din bilang Social Reform and Poverty Alleviation Act of 1997. Ito ay nilagdaan noong Disyembre 11, 1997 at pormal na ipinatupad noong Hunyo 3, 1998. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatadhana ng batas na ito ang pagkilala sa impormal na sektor bilang isa sa mga disadvantaged sector ng lipunang Pilipino na nangangailangan ng tulong sa pamahalaan sa aspektong panlipunan, pang-ekonomiko, pamamahala, at maging ekolohikal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Republic Act 9710</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang batas na ito ay nilagdaan noong Agosto 14, 2009 at kinilala bilang Magna Carta of Women. Kumikilala ito sa ambag at kakayahan ng kababaihan para itaguyod ang pambansang kaunlaran. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ilalim ng batas na ito ay inaalis ang lahat o anumang uri ng diskriminasyon laban sa kababaihan, kinikilala at pinangangalagaan ang kanilang karapatang sibil, politikal, at pang-ekonomiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang batas na ito ay malaking tulong sa impormal na sektor sapagkat ayon sa datos na inilabas ng National Statistics Office (NSO), halos kalahati ng mga bumubuo sa sektor na ito ay kababaihan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Presidential Decree 442</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay mas kilala bilang Philippine Labor Code na naisabatas noong Mayo 1, 1974. Itinuturing ito bilang pangunahing batas ng bansa para sa mga manggagawa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay naglalaman ng mga probisyon para sa 'espesyal na manggagawa' kung saan kabilang ang mga nasa impormal na sektor tulad ng industrial homeworker, kasambahay, batang manggagawa, at kababaihan---na kabilang .</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Republic Act 7796</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay ang Technical Education and Skills Development Act of 1994 na nilagdaan bilang batas noong Agosto 25, 1994. Layunin ng batas na ito na hikayatin ang kabuuang partisipasyon at pakikiisa ng iba't ibang sektor<br>
																							ng lipunan gaya ng industriya, paggawa, lokal na pamahalaan, teknikal, at bokasyonal na mga institusyon upang mapaghusay ang mga kasanayan para sa pagpapataas o pagpapaibayo ng kalidad ng yamang tao ng ating bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5. Republic Act 8282</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay tinatawag din bilang Social Security Act of 1997. Itinatadhana ng batas na ito na tungkulin ng estado na paunlarin, pangalagaan, at itaguyod ang kagalingang panlipunan at seguridad ng mga manggagawa. Higit sa lahat kung sila ay dumanas ng pagkakasakit, kapansanan, panganganak, pagsapit sa katandaan (old age), at kamatayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">6. Republic Act 7875 </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay naging batas noong Pebrero 7, 1995 at kinilala bilang National Heath Insurance Act of 1995. Sa pamamagitan nito ay naitatag ang Philippine Health Insurance Corporation (Philhealth) na naglalayong mapagkalooban ang lahat ng mga mamamayang Pilipino ng isang maayos at sistematikong kaseguruhang pangkalusugan. </font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Programang may 
														Kinalaman</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Impormal na Sektor</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga sumusunod ay ilan sa
																							mga programa at proyekto ng pamahalaan para sa mga mamamayang bumubuo sa
																							impormal na sektor:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. DOLE Iintegrated Livelihood Program (DILP)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang programang ito ay ipinatutupad ng Department of Labor and
																							Employment (DOLE) na nauukol sa pangkabuhayang pangkaunlaran sa
																							pamamagitan ng mga pagsasanay ng mga mamamayan partikular na para<br>
																							sa mga self-employed at mga walang sapat na hanapbuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Self-employment Assitsance Kaunlaran Program (SEA-K)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga pangkabuhayang programa ng Department of Social
																							Welfare and Development (DSWD) na nagbibigay ng mga gawain at
																							pagsasanay upang mapaunlad ng mga mahihirap na pamilya ang kanilang mga kasanayan at makapagsimula ng sariling negosyong pangkabuhayan
																							at pagtatayo ng mga samahang panlipunan na maaaring magpautang sa
																							mga kasapi gaya ng Self-Employment Kaunlaran Associations (SKA's).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Integrated Services for Livelihood Advancement of the
																							Fisherfolks (ISLA)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang proyektong ito ay para sa mga munisipalidad o bayan na ang
																							pangunahing ikinabubuhay ay pangingisda. Tinutulungan ng pamahalaan
																							ang mga mangingisda sa pamamagitan ng pagkakaloob ng mga
																							pagsasanay upang mas mapaghusay pa nila ang kanilang hanapbuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban pa rito, nagtatayo ng mga training center para sa mga mangingisda
																							at kanilang pamilya upang sanayin sa iba pang alternatibong mga gawaing
																							pangkabuhayan na maaari nilang pagkunan ng karagdagang kita.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Cash-for-Work Program (CWP)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay programa ng Department of Social Welfare and Development
																							(DSWD), na kung saan sa ilalim nito, ang mga biktima ng kalamidad o
																							mga evacuee ay bibigyan ng kabayaran kapalit ng serbisyong kanilang
																							isasagawa o pagtulong sa panahon ng rehabilitasyon at rekonstruksiyon
																							ng mga nasalantang lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang programang ito ay ipinatutupad ng
																							pamahalaan bilang pansamantala o alternatibong mapagkukunan ng
																							kabuhayan o kita ng mga taong nawalan ng hanapbuhay dulot ng mga
																							nabanggit na sitwasyon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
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