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
<title>Mga Yamang-Tao sa Asya - Araling Panlipunan sa KPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Yamang-Tao sa Asya</font></span></p>
										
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
														Komposisyong Etniko ng 
														mga</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Rehiyon ng Asya</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Panlipunang Kapaligiran </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Asya ay ang pinakamataong kontinente, kung saan matatagpuan ang lahat 
																							ng lahi. Maraming kaugalian ang ipinakakaiba ng mga Oryental sa mga Oksidental. 
																							Pinagpala ng Diyos and Asya bilang siyang kuna ng sangkatauhan, sibilisasyon at 
																							relihiyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung sa nakalipas, ang Kanluran ay dumumina sa Asya, kamakailan ay ang 
																							Asya ang dumumina sa Kanluran at inimpluwensiyahan nang malaki ang takbo ng 
																							pandaigdig na kasaysayan. 
																							</font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lahat ng mga Lahi sa Asya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Asya matatagpuan ang lahat ng mga lahi ng tao. Ang lahing kayumanggi ay 
																							kinakatawan ng mga Pilipino, Malaysian, at Indonesian. Ang lahing dilaw ay makikita sa 
																							Tsina at Hapon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sangang Aryan, o Indo-European, ang lahing puting kinakatawan naman 
																							ng mga Afghan, Iranian, at Indian (Tangway Indian). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sangang Semitiko ng lahing 
																							puti ang kinatawan naman ng mga Arabo, Hudyo, Iraqi at Syrian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Siberian at 
																							Sobyet Asyanong pulang lahi ay dumayo sa Hilagang Amerika sa pamamagitan ng 
																							Kipot Bering. Ang mga taong ito ang naging mga ninuno ng mga Amerikanong Indian. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karagdagan pa, dahilan sa kolonyal na kasaysayan ng Asya, ang mga magkahalong 
																							pag-aasawa ay nagbunga ng taong Eurasian (bahaging European, bahaging Asyano). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Pilipinas, ang mga Eurasian na ito ay tinatawag na mga 'mestizo'. Ang mga Pilipino 
																							ay bukod-tangi sa mundo sapagkat sila'y nakihalubilo at nakibahagi sa mga 
																							impluwensiyang cultural mula sa apat na iba't ibang kalinangan - Asyano, European, 
																							Latin, at Amerikano. 
																							</font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Populasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Asya ang pinakamataong kontinente sa mundo. Mahigit sa kalahati ang 
																							nakatira sa Asya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa pinakahuling estadistikang demograpiko, mula sa kabuuang 
																							8 
																							pandaigdig na populasyon na 5.85 bilyon, 3.5 bilyon (60%) ang nakatira sa Asia. Isa 
																							pang kawili-wiling katotohanan ay kalahati ng 3.5 bilyon na Asyano ay nakatira sa 
																							dalawang bansa lamang sa Tsina at India. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malubha ang mga suliranin ng sobrang populasyon at paghihirap sa Asya. Sa 
																							maraming bahagi ng Timog Asya, ang karaniwang kapal ng populasyon ay mahigit 600 
																							katao sa bawat milya kwadrado. Sa loob ng maraming siglo, ang pagsisiksikang ito ang 
																							naging sanhi ng mga kapinsalaang tulad ng mga baha, tagtuyot, taggutom at sakit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa buong Asya, lalung-lalo na sa Tsina at India, ang pangunahing mga problema ay kung 
																							paano daragdagan ang produksiyon ng pagkain at kung paano pabababain ang bilis ng 
																							pag-anak. 
																							</font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kaugalian </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karamihan ng Asyano ay ipinanganak at lumaki na may namumukod tanging 
																							ugaling Asyano na talagang naiiba sa Kanluraning ugali. Sa pangkalahatan, ang 
																							natatanging mga ugaling Asyano ay ang mga sumusunod.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">1. Espirituwalidad</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karamihan ng Asyano'y malalim ang espirituwalidad, at hindi materyalistiko o 
																							nababahala sa pisikal o pinansiyal na mga bagay-bagay. Ang panloob, o espirituwal, na 
																							kalinisan ay higit na mahalaga sa Asyano kaysa panlabas na kalinisan o pag-aari. Likas 
																							na sinusunod nila ang kasbihang 'ang bagay na nakikita ay lumilipas at ang bagay na 
																							di-nakikita ay magpapasawalang-hangan.' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa ang Asyano ay may katutubong 
																							espiritwalidad, may espiritwal na dimensiyon sa bawat gawin niya. Halimbawa, ang 
																							pagkain ay banal at dapat munang ialay sa mga diyos at ihanda nang may malaking 
																							kalinga. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">2. Matadhanain </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Asyano ay matadhanain at naniniwala na ang indibidwal ay iniimpluwensyahan 
																							ng mga puwersang nakahihigit sa kanya. Ang kanyang kalayaan sa pagpili ay 
																							nalilimitihan ng pamilya, lipunan, kaugalian, kalikasan o relihiyon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi katulad ng Kanluranin, ang Asyano ay hindi naniniwala na siya 'ang panginoon ng kanyang 
																							kaluluwa.' Sa gayon, ang Asyano ay higit na tradisyonal kaysa mga Kanluranin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">3. Istoisismo o Pagkamatiisin </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Panatag na tinatanggap ng Asyano ang kamatayan, hapdi, sakit, at kasawian. 
																							Dahil sa pagkalantad sa maraming likas na mga kalamidad at panlipunang kaguluhan 
																							sa kasaysayan ng Asya, napasulong niya ang isang matiisin, o istoikal, na saloobin sa 
																							buhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">4. Mabuting Pagtanggap sa mga Bisita</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kagandahang-loob sa mga bisita ang pinakatampok at hinahangaang 
																							kaugalian ng mga Asyano. Kahit na anong aba ng kanilang mga kalagayan, ang mga 
																							Asyano ay naglilingkod at mapagpalayaw sa kanilang mga bisita. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga Bedouin ng Arabia, ang isang manlalakbay ay makatawid ng disyerto 
																							nang walang anumang baon. Maaari siyang umasa sa kabutihang-loob ng kanyang 
																							mga may bisita o maybahay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">5. Masaklaw na mga Relasyong Pampamilya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang masaklaw na mga relasyong pampamilya ay nangangahulugan ng matibay 
																							na mga buklod ng pag-ibig at kamag-anakan sa mga miyembro ng pamilyang Asyano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nakakapagtaka na makakita ng maraming salinlahi (lolo't lola, mga magulang at 
																							mga anak) na naninirahan sama-sama sa ilalim ng isang bubong. Ang mga kayamanan 
																							ay pinag-iipun-ipon, at ang pagtulong sa mga dukhang kamaganak ay tungkulin ng 
																							isang mariwasang Asyano.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malapit at mapagmahal na mga turingan ang umiiral sa 
																							pagitan ng mga magulang at mga anak. Iginagalang at sinusunod ng mga anak ang 
																							kanilang mga may-edad at inaalagaan sila sa kanilang pagtanda. Ang mga kaibigan ay 
																							maaaring maging kasinlapit tulad ng mga kapatid. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">6. Diwa ng Pagpapatuloy o 'Continuity'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Asyano ay may nakatataas na diwa ng pagpapatuloy, o continuity, kaysa 
																							mga Kanluranin. Ayon kay Lao Tzu, &quot;Ang iyong buhay ay isang atomo ng kosmikong 
																							pagkakabagay-bagay; ang iyong kalikasan at kapalaran ay isang atomo ng 
																							pangsansinukob na pagkakaayon.&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang malapit na relasyon sa pagitan ng tao at ng 
																							sansinukob ay isinagawa sa medisina (akyupunktura, repleksolohiya, medisinang 
																							herbal, asal, madyik at agrikultura). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Asyano, ang likas na mga kalamidad tulad 
																							ng mga baha, tagtuyot sa salot ay bunga ng maling pag-uugali ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">7. Di-tuwirang Pagpapaliwanag o Pangangatuwiran </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang panghuli, ang Asyano ay nag-iisip at nangangatuwiran na iba sa mga 
																							Kanluranin. Para sa Asyano, walang anumang obhetibong katotohanan: ang 
																							katotohanan ay laging relatibo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung higit na gusto ng Kanluraning ang maging 
																							maliwanag at tuwiran, hindi nais ng Asyano ang makipagtalo, o makipagtaliwas. Sa 
																							halip, gusto niyang maging di-tuwiran at di mapanuri. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Panitikan</font></span><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> at mga Wika</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga panitikan o 'literature' at wika sa Asya ay kumalat mula sa apat na dakilang 
																							sibilisasyon ng Mesopotamia, Persiya, India at Tsina. Ang Islam at ang Buddhismo ay 
																							nagdala ng pagbubuklod sa magkakaiba-ibang mga panitikan ng sari-saring 
																							bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Sumerian ang nag-imbento ng cuneiform na pagsulat at nagsagawa ng 
																							nasusulat na mga record mula pa noong ikatlong siglo B.C. Ang alpabetong ito ay 
																							malawakang ginamit sa buong Gitnang Silangan noong unang panahon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panitikan ng Babylonia at Assyria ay binubuo ng mga elehiya, himno, awit ng papuri sa mga hari 
																							at epiko, na ang pinaka-kilala ay ang Epiko ng Gilgamesh. Nang lumaon, ang panitikan ng Mesopotamia ay isinama sa panitikan ng Persia, at ang kulturang Islamiko 
																							ay ipinakilala ng mga pananakop ng mga Arabo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napakakaunting panitikang Hebreo ang nakaligtas, bukod sa Biblia. Datapuwat, 
																							ang Biblia ay itinuturing ng mga Kristiyano bilang pinakadakilang aklat na naisulat, na 
																							naglalantad ng plano ng Diyos ukol sa kaligtasan sa pamamagitan ni Hesukristo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahigit na apatnapung iba't ibang mga manunulat sa labintatlong bansa ang sumulat 
																							ng Biblia sa loob ng mahigit na 1,600 na taon. Ang mga manunulat na ito'y binigyan ng 
																							inspirasyon ng Diyos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagaman isinulat sa iba't ibang panahon sa ilalim ng sari-saring 
																							kalagayan ng napakaraming tao, ang kamangha-manghang katotohanan ay ang pagkakaroon ng Biblia ng iisang tema. Ito'y ang kawalan ng kompletong kakayahan ng tao na iligtas 
																							ang kaniyang sarili at ang sakdalna kasagutan ng Diyos na si Kristo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panitikang Arabo ay kinabibilangan ng napakalawak na mga akda ng mga 
																							bansang naimpluwensiyahan ng Islam. Datapuwa, ang Quran, o Koran (ikapitong siglo 
																							A.D.) ang naging basehan ng wikang Arabo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panitikang Persian ay nagtataglay 
																							ng mga tekstong Zoroastrian at mga kuwento ng pagkabayani't epiko. Ang 
																							pinakadakilang makatang Persian ng mga epiko ay si Firdusi (c. 940-1020). Ang dalawa 
																							pang nangungunang makata nang ikalabing-isa hanggang ikalabing-apat na siglo ay 
																							sina Omar Khayyam (c. 1034-1123) at Hafiz (1320-1389 A.D.). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pinakaunang record ng mga Indian ay ang mga inskripsiyon ng Asoka 
																							noong ikatlong siglo B.C. ang panitikang Indian ay totoong iba't iba at nasulat sa 
																							sarisaring wika. Ang mga pangunahing wika sa panitikan noong mga sinaunang 
																							panahon ay Sanskrit, Pali at ang mga bernakular. Ang Sanskrit ay ginamit noong 
																							panahong Vedic. Sa wikang ito nasulat ang mga sinaunang tulangepiko-Vedic, ang 
																							Mahabharata at ang Ramayana. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkatapos ng panahong epiko, ang panitikang 
																							Indian ay nahati sa dalawa - ang Sanskrit at ang bernakular. Ang pinakadakilang 
																							makata sa Sanskrit noong ikalabinlimang siglo ay si Kalidasa, ang 'Shakespeare ng 
																							India,' - na ang pinakadakilang dramang isinulat ay Sakuntala. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makaraan ang ikapitong 
																							siglo, lumubog ang Sanskrit at maraming panitikan ang nasulat sa mga diyalekto, na 
																							karamihan ay relihiyoso (Hindu) ang uri. Sa Bengal, nangingibabaw ang tradisyong 
																							Buddhista, at magmula noong ikalabing-anim na siglo, inmpluwensiyahan ng Islam ang 
																							mga tula, epiko at mitolohiyang Indian. Mula nang ikalabinsiyam na siglo, ang mga 
																							manunulat na Indian ay napasigla sa mga pakikitungo sa Europa. 
																							</font></td>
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
														Antas ng Pamumuhay sa</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														mga Bansang Asyano</font></b></font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Yamang-Tao at Teknolohiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing ang isang bansa, para maging maunlad ang kabuhayan, ay 
																							kailangang gumamit ng teknolohiya. Maunlad ang teknolohiya sa maraming 
																							bansang Asyano. Sa pamamagitan nito ay napabibilis ang 
																							gawain. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa halip na kamay ang gagawa sa produksiyon, makina ang paaandarin. Bukod sa mabilis, 
																							marami pa ang magagawa sa maikling panahon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaya nga nagbago na ang sitwasyon sa mga pabrika - buhat sa maraming manggagawa at 
																							kaunting makinarya, dumami na ngayon ang makinarya at lumiit ang bilang ng mga maggagawa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bansang mauunlad ay mayroon ding mga 'industrial robots'. Ginagamit ang mga ito sa mga 
																							maseselan, mapanganib, o nakasasawang gawain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga papaunlad pa lamang na bansa ay 
																							nanghihiram ng mga teknolohiya. At dahil may mga ugnayang pang-ekonomiko ang 
																							mga bansang Asyano, nagaganap ang 'technology transfer'. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga kasamaan ding dulot ang teknolohiya sa populasyon ng isang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Una, dahil mas marami ang makinarya, marami rin ang nawawalan ng 
																							hanapbuhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ikalawa, dahil sa labis na paggamit ng mga kemikal, madaling nasisira ang kapaligiran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ikatlo, dahil sa maunlad na teknolohiya, lumiliit ang mga sakahan. Ang mga ito ay ginagawang mga pagawaan, sentro ng industriya, at mga panahanan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ikaapat, dahil sa antas ng teknolohiya, mabilis na nagagawa ang mga hilaw na 
																							produkto kaya mabilis na nauubos ang mga ito, tulad ng nangyayari sa mga punong pinagkukunan ng kahoy. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tamang may mataas na antas ng teknolohiya subalit hindi dapat kaligtaan ang 
																							pangangalaga sa mga yamang-likas nito. Yaong mapananatili ang balanseng 
																							ekolohikal. Dapat tandaan ang isang prinsipiyong pang-ekonomiko. Ang 
																							pangangailangan ng tao ay walang hanggan subalit ang yamang-likas ay nauubos.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Suliranin sa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Modernong Pamumuhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ganyang palaki nang palaki ang populasyon, dapat marahil na pangalagaan nating 
																							mabuti ang mga likas na yaman. Huwag nating abusuhin para may magamit pa ang mga 
																							susunod nasalinlahi. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaalinsabay ng modernisasyon, apektado ang mga pagpapahalagang moral sa 
																							Asya. Naging komplikado ang buhay. Ang mga magulang ay dapat kumita nang sapat 
																							para makapag-aral ang mga bata. Kapalit nito, naging palasak ang mga libangan tulad 
																							ng TV, computer, at mga babasahing hindi naman nagdudulot ng mabuti sa 
																							pagpapahalagang moral ng mga kabataan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan ang mga Asyano ay kumikilos bilang isang mamamayan. Sila ay 
																							may hangarin na umunlad at makilala bilang lider katulad ng Hapon, Singapore, at Tsina. Totoong iba-iba ang kanilang ideolohiya subalit lahat sila ay pawing mga Asyano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang lumalaki ang populasyon ay lumalaki rin ang pangangailangan sa mga 
																							paglilingkod at panlipunan tulad ng mga ospital, sentro ng kalusugang panrural, doctor 
																							at nars, gamut, palaruan, day care, nurseries, sentro ng pagplaplano ng pamilya at iba 
																							pa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinisikap din ng mga bansang Arabe na maging malinis ang kanilang kapaligiran, 
																							tahanan at mga pamayanan. Nagpapatayo sila ng mga planta sa desalinisasyon ng 
																							tubig alat upang magkaroon ng malinis na tubig ng magagamit sa araw-araw. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Timog-Silangang Asya, suliranin ang kakulangan ng mga pampublikong 
																							serbisyong pangkalusugan sa mga malalaking lungsod tulad ng Jakarta, Maynila, 
																							Bangkok at iba pa. Upang malutas ang mga suliraning ito, naglungsad ng mga 
																							programang pangkalusugan ang mga bansang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dala ng mga kahirapang pangkabuhayan, maraming tao sa mga bansa sa Asya 
																							ang nawawalan ng hanapbuhay at patuloy na lumalaki ang bilang ng mga walang 
																							hanapbuhay taun-taon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy ang pandarayuhan ng mga manggagawang Asyano sa 
																							mga bansang mayaman sa langis sa Timog-Kanlurang Asya, Hilagang Aprika, at sa 
																							mga bansang Kanluranin na nangangailangan ng mga manggagawa. 
																							Ang mga bansang mabilis ang paglaki ng populasyon ay karaniwan ng 
																							nagkakaroon ng mga suliraning pang-edukasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga suliranin ang 
																							kakulangan sa mga silid-aralan, guro, at salaping gagamiting pambayad sa mga 
																							pangangailangan. Kakailanganin ang mga aklat sa pagpapatupad ng mga pagbabago 
																							sa kurikulum upang makatugon ang edukasyon sa pangangailangan ng kasalukuyang 
																							panahon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa bansang Pilipinas, nangangailangan ng maraming paaralan, guro at aklat 
																							taun-taon para sa mga dumaraming bilang ng mag-aaral. Ginagawang ng paraan ng 
																							mga pinuno ng pamahalaan upang malutas ang malaking suliranin na ito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming bansa sa Asya ang may suliranin sa pagkain. Hindi nila natutugunan 
																							ang pangangailangan ng kanilang mga mamamayan. Upang matugunan ang suliraning 
																							ito, kinakailangang mapabuti ng mga tao ang antas ng teknolohiya sa agrikultura.</font></td>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Demograpiya</font></b><font face="Arial"><b><font color="#800080" style="font-size: 18pt"> </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Asya</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing halos 60% ng populasyon ng daigdig ay galing sa Asya. 
																							Ang karamihan nito ay nasa Silangang Asya, Timog Silangang Asya at Timog Asya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kabuuang populasyon ng Asya noong 2014 ay 4.4 bilyong 
																							tao. Sa bilang na ito, ang 1.6 bilyong tao ay galing sa Silangang Asya, 1.8 bilyon ang galing sa Timog Asya, at 640 milyon ang galing sa 
																							Timog Silangang Asya. Ang balanse ay nasa Gitna at Kanlurang Asya. Ang 'average population density' sa Asya ay 87 tao bawa't kilometro kwadrado. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi pantay ang distribusyon ng populasyon ng Asya. Ang karamihan ng mga 
																							tao sa Asya ay naninirahan sa mga pook na rural, bagama't maraming taga-rural na ang lumilipat sa mga pook na urban sanhi ng iba't ibang dahilan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, ang Maynila ay madalas na dinaragsa ng 
																							mga tao buhat sa mga pook-rural nang dahil sa mga kalamidad tulad ng 
																							pagputok ng bulkan at pananalanta ng bagyo. 
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:5px" align="justify"><font face="Arial" style="font-size: 12pt; font-weight: 700" color="#800080">Bahagdang Urban at Rural sa mga Bansa sa Asya (2015)</font><div align="left">
																								<table border="1" width="445" cellspacing="0" cellpadding="0" style="margin-left: 30" bordercolor="#B3D5FD">
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt; font-weight: 700" color="#990000">Bansa</font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt; font-weight: 700" color="#990000">Urban</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt; font-weight: 700" color="#990000">Rural</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Japan&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">93%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">7%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Israel&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">92%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">8%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Saudi Arabia&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">83%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">17%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Korea, South&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">82%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">18%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Turkey&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">73%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">27%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Iran&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">73%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">27%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">China&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">56%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">44%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Indonesia&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">53%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">47%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Thailand&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">50%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">50%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Philippines&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">44%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">56%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Pakistan&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">39%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">61%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">Myanmar&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">34%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">66%</font></td>
																									</tr>
																									<tr>
																										<td width="198">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">India&nbsp; </font></td>
																										<td width="121">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">33%</font></td>
																										<td width="122">
																										<p style="margin: 3px 5px"><font face="Arial" style="font-size: 11pt" color="#333333">67%</font></td>
																									</tr>
																								</table>
																							</div>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mapapansin na mataas ang antas ng urbanisasyon sa mga mauunlad na bansa sa Asya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang taunang pagtaas ng populasyon sa Asya ay tinatayang 1.8 porsyento. 
																							Mababa ito sa Hapon, Tsina, Taiwan, at Singapore. Ito ay sa kadahilanang may mga 
																							batas ang mga nasabing bansa na pumipigil sa pagdami ng anak. Samantala, hindi 
																							halos mapigil ang paglaki ng populasyon sa Pilipinas at India. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bata pa o mababa ang edad ng populasyon ng Asya maliban sa ilang bansa tulad ng Hapon.&nbsp; Ang pagkakaroon ng populasyon kung saan mas maraming matatanda kaysa sa mga bata ay isang suliraning kinakaharap ng ilang mauunlad na bansa ngayon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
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