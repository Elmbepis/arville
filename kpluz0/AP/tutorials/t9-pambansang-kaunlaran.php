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
<title>Pambansang Kaunlaran - Araling Panlipunan sa KPluz.com</title>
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
										Pambansang Kaunlaran</font></span></p>
										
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
														<b>Konsepto ng Pag-unlad</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay sa diksiyonaryong Merriam-Webster, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pag-unlad</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay pagbabago mula sa mababa tungo sa mataas na antas ng pamumuhay. Isa itong kaisipang maaaring<br>
																							may kaugnayan din sa salitang pagsulong.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aklat ni Feliciano R. Fajardo na 'Economic Development' (1994), malinaw niyang inilahad ang pagkakaiba ng pagsulong at pag-unlad. Ayon sa kanya, ang pagunlad ay isang progresibo at aktibong proseso. Ang pagsulong ay ang bunga ng prosesong ito. Kung gayon, ang pagsulong ay produkto ng pag-unlad.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, ang makabagong pamamaraan ng pagtatanim ng palay ay kinapapalooban ng isang proseso, at ito ang pag-unlad. Ang resulta nito ay mas maraming ani, at ito ang pagsulong.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon pa rin kay Fajardo, ang pagsulong ay nakikita at nasusukat. Ang mga halimbawa nito ay mga daan, sasakyan, kabahayan, gusali, pagamutan, bangko, paaralan, at marami pang iba. Ang mga ito ang resulta ng pag-unlad. Subalit hindi doon nagtatapos ang pag-unlad. Dapat itong makalikha ng mas marami at lalong mabuting produkto at serbisyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dagdag pa niya, ang pag-unlad ay isang progresibong proseso ng pagpapabuti ng kondisyon ng tao, gaya ng pagpapababa ng antas ng kahirapan, kawalan ng trabaho, kamangmangan, di-pagkakapantay-pantay, at pananamantala.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilahad nina Michael P. Todaro at Stephen C. Smith sa kanilang aklat na 'Economic Development' (2012) ang dalawang magkaibang konsepto ng pag-unlad: ang tradisyonal na pananaw at makabagong pananaw ukol dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">tradisyonal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pananaw ng pag-unlad, binigyang-diin ang pag-unlad bilang pagtatamo ng patuloy na pagtaas ng antas ng income per capita nang sa gayon ay mas mabilis na maparami ng bansa ang kaniyang output kaysa sa bilis ng paglaki ng populasyon nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">makabagong</font><font face="Verdana" style="font-size: 13pt" color="#333333"> pananaw naman, isinasaad na ang pag-unlad ay dapat na kumatawan sa malawakang pagbabago sa buong sistemang panlipunan. Dapat na ituon ang pansin sa iba't ibang pangangailangan at nagbabagong hangarin ng mga tao at grupo sa nasabing sistema upang masiguro rin ang paglayo mula sa di-kaaya-ayang kondisyon ng pamumuhay tungo sa kondisyon na mas kasiya-siya.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa akdang 'Development as Freedom' (2008) ni Amartya Sen, kanyang ipinaliwanag na ang kaunlaran ay matatamo lamang kung mapauunlad ang yaman ng buhay ng mga tao kaysa sa yaman ng ekonomiya nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang matamo ito, mahalagang bigyang pansin ang pagtanggal sa mga ugat ng kawalang kalayaan tulad ng kahirapan, diskriminasyon at hindi pagkakapantay-pantay at ng iba pang salik na naglilimita sa kakayahan ng mga mamamayan.</font></td>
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
														Mga Palatandaan ng 
														Pag-unlad</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaari kayang magkaroon ng pagsulong kahit walang pag-unlad? Maraming bansa sa kasalukuyan, tulad ng China at Malaysia, ang sinasabing progresibo. Maraming modernong gusali ang naitatayo sa mga nasabing bansa. Maraming mga korporasyon ang kumikita nang malaki subalit karamihan sa mga ito ay pagmamay-ari at pinamamahalaan ng mga dayuhang mamumuhunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa katunayan, sa kaunaunahang pagkakataon ay naiulat ng United Nations Conference on Trade and Development (UNCTAD) na noong 2012 ay mas malaki ang bilang ng mga dayuhang mamumuhunan&nbsp; ng 'foreign direct investments' (FDI) sa mga papaunlad na bansa kumpara sa mauunlad na bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpasok ng mga dayuhang mamumuhunang ito ay nakapagtataguyod ng mas mabilis na paglago at pagsulong ng kanilang ekonomiya. Subalit, laganap pa rin ang kahirapan, kawalan ng sapat na edukasyon, at patuloy na pagbaba ng antas ng kalusugan sa mga nasabing papaunlad na bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban sa mga mamumuhunan, malaki rin ang naitulong ng mga likas na yaman tulad ng langis sa pagsulong ng ekonomiya ng isang bansa. Karamihan ng mga bansa sa Gitnang Silangan tulad ng UAE, Qatar, at Saudi Arabia ay nagtamo ng mabilis na paglago ng ekonomiya dala ng kanilang kita mula sa langis ayon na rin sa ulat ng International Monetary Fund noong 2013. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakapagpatayo sila ng maraming gusali at imprastraktura na talaga namang nakatulong sa pag-unlad ng mga nasabing bansa. Bunga nito, nakapag-angkat sila ng mga makabagong teknolohiya, magagaling na manggagawa, at mga dekalidad na hilaw na materyales mula sa ibang bansa.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Salik sa Pagsusulong</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">ng Ekonomiya ng Isang Bansa</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga iba't ibang salik na nakatutulong sa pagsulong ng ekonomiya ng isang bansa. Sa librong 'Economics, Concepts and Choices' (2008) nina Sally Meek, John Morton at Mark Schug, inisa-isa nila ang mga ito:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Likas na Yaman</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang naitutulong ng mga likas na yaman sa pagsulong ng ekonomiya lalong-lalo na ang mga yamang-lupa, tubig, kagubatan, at mineral. Subalit hindi kasiguraduhan ang mga likas na yaman sa mabilis na pagsulong ng isang bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Yamang-Tao</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa ring mahalagang salik na tinitingnan sa pagsulong ng ekonomiya ang lakas-paggawa. Mas mataas na 'output' ang nalilikha sa isang bansa kung maalam at may kakayahan ang mga manggagawa nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Kapital</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing lubhang mahalaga ang kapital sa pagpapalago ng ekonomiya ng isang bansa. Sa tulong ng mga kapital tulad ng mga makina sa mga pagawaan ay nakalilikha ng mas maraming produkto at serbisyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Teknolohiya at Inobasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng mga salik na ito, nagagamit nang mas episyente ang iba pang pinagkukunang-yaman upang mas maparami pa ang mga nalilikhang produkto at serbisyo. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masasabing ang pagsulong ay isa lamang aspekto ng pag-unlad. Sa pagsulong, sinusukat ang halaga ng mga produkto at serbisyong nalikha sa loob ng isang panahon. Sa pagsukat nito, ginagamit ang Gross Domestic Product (GDP), Gross National Product (GNP), GDP/ GNP per capita at real GDP/ GNP. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang banda, hindi sapat na panukat ang kabuuang halaga ng mga produkto at serbisyo dahil hindi nito naipakikita kung paano naipamamahagi ang kita at yaman ng bansa sa mga mamamayan nito. Samakatuwid, hindi sapat ang mga numero, makabagong teknolohiya, at nagtataasang gusali upang masabing ganap na maunlad ang isang bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit pa rito ang kahulugan ng pag-unlad. Higit pa ito sa mga modernong kagamitan at mga makabagong teknolohiya sapagkat kasama rito ang mga pagbabago sa lipunan at paraan ng pamumuhay ng mga tao. Ayon kay Fajardo, ang pagsulong ng isang ekonomiya dulot ng mga dayuhang mamumuhunan at ang pag-unlad na inangkat ay walang kahulugan sa masa kung ang mga ito ay hindi nararamdaman ng mga pangkaraniwang tao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon pa kina Todaro at Smith sa kanilang aklat na 'Economic Development', ang pag-unlad ay isang multidimensiyonal na prosesong kinapapalooban ng malaking pagbabago sa istruktura ng lipunan, gawi ng mga tao at mga pambansang institusyon, gayundin ang pagpapabilis ng pagsulong ng ekonomiya, pagbawas sa di pagkakapantay- pantay at pag-alis ng kahirapan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Human Development Index</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban sa paggamit ng GDP at GNP, ginagamit ang 'Human Development Index' o HDI bilang isa sa mga panukat sa antas ng pag-unlad ng isang bansa. Ang HDI ay tumutukoy sa pangkalahatang sukat ng kakayahan ng isang bansa na matugunan ang mahahalagang aspekto ng kaunlarang pantao: kalusugan, edukasyon, at antas ng pamumuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagsukat ng aspektong pangkalusugan, ginagamit na pananda ang haba ng buhay at kapanganakan. Ipinapahiwatig dito ang bilang ng taon na inaasahang itatagal ng isang sanggol kung ang mga umiiiral na dahilan o sanhi ng kamatayan sa panahon ng kaniyang kapanganakan ay mananatili habang siya ay nabubuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aspekto naman ng edukasyon, ang 'mean years of schooling' at 'expected years of schooling' ang mga ginagamit na pananda. Ang 'mean years of schooling' ay tinataya ng United Nation Educational, Scientific, and Cultural Organization (UNESCO) batay sa mga datos mula sa mga sarbey at sensus ukol saantas ng pinag-aralan ng mga mamamayan na may 25 taong gulang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang 'expected years of schooling' naman ay natataya base sa bilang ng mga nag-aaral sa lahat ng antas ng edukasyon. Itinakda ang 18 taon bilang 'expected years of schooling' ng UNESCO. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang aspekto ng antas ng pamumuhay ay nasusukat gamit ang gross national income per capita.<br>
																							<br>
																							Ang pagbibigay pansin sa kaunlarang pantao ay lubhang mahalaga sa paghahanap ng pamamaraan upang mas mapabuti pa ang kalagayan ng mga tao. Ang 'human development' ay hindi nakapako sa iisang konsepto lamang. Bagkus, habang nagbabago ang mundo ay patuloy ring nagbabago ang pamamaraan at konseptong nakapaloob dito. Tanging ang katotohanang ang pagunlad ay tunay na nasusukat lamang sa pamamagitan ng epekto nito sa pamumuhay ng mga tao.</font></td>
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