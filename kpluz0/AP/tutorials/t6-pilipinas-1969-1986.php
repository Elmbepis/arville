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
<title>Ang Pilipinas Mula 1969 Hanggang 1986 - Araling Panlipunan sa KPluz.com</title>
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:50px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Ang Pilipinas Mula</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										1969 Hanggang 1986</font></span>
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
														Ang Ikalawang Termino ni</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pangulong Marcos 
														(1969-1972)</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1969, sa gitna ng malawakang pagbatikos na ginamit niya ang 
																							makinarya ng pamahalaan sa kanyang kampanya, muling nanalo si Pangulong 
																							Marcos bilang pangulo at si Fernando Lopez, bilang pangalawang pangulo ng 
																							Pilipinas. Naging kauna-unahang pangulo na naihalal muli sa tungkulin sa 
																							pangalawang termino sa Pangulong Marcos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taliwas sa mga magagandang nagawa ni Marcos sa kanyang unang 
																							termino, sa ikalawa niyang termino ay lumubha ang malalaking suliraning 
																							pambansa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga makasaysayang pangyayaring naganap sa 
																							panahong ito ay ang mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">1. Pagsilang ng Aktibismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa malawakang pagsasamantala ng ilang pulitiko naging isang 
																							malaking puwersa ang mga mag-aaral. Naging laman sila ng mga 
																							lansangan at doon ipinarinig ang kanilang puna at batikos sa maraming 
																							bagay gaya ng:</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- patuloy na lumalaganap na katiwalian sa pamahalaan, - paglabag sa karapatang pantao, </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- pagtaas ng tuition fee, </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- militarisasyon at 
																							pang-aabuso ng mga militar, </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- ang pananatili ng base militar ng Estados 
																							Unidos</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- mga maling patakaran ng pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tulad ng maraming 
																							Pilipino, hiniling ng mga mag-aaral na magkaroon ng saligang-batas na 
																							makatutugon sa mga pangangailangan ng mga Pilipino at naaayon sa 
																							panahon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa simula, ang mga rally at demonstrasyon ay naging tahimik 
																							subalit di nagtagal ang mga ito maging marahas at magulo at nahaluan ng 
																							ideolohiya ng kumunismo. Nang lumaon naging madugo ang labanan sa 
																							pagitan ng mga estudyante at alagad ng batas at militar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							pinakamadugong labanan ay naganap noong Enero 30, 1970, nang pilitin 
																							ng mga mag-aaral na pasukin ang Malakanyang. Anim na mag-aaral ang 
																							napatay at di mabilang ang sugatan. Ang pangyayaring ito ang tinawag na 
																							Labanan sa Mendiola. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging sunud-sunod ang mga welga at demonstrasyon na 
																							isinagawa ng mga mag-aaral at manggagawa, bunsod ng lumalalang 
																							krisis pangkabuhayan at diskuntento ng mamamayan. Ang panahong ito 
																							ang kinilala sa kasaysayan na First Quarter Storm. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">2. Suliranin sa Pambansang Kapayapaan at Kaayusan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumaganap din ang krimen sa bansa. Dumami ang walang lisensyang 
																							mga baril. Naglitawan ang mga private armies ng mga pulitiko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumaas din 
																							ang bilang ng mga mamamayang naghihirap. Samantala ang mga Marcos 
																							cronies (kamag-anak, kaibigan, at kapartido) ay gumamit ng 
																							kapangyarihan at karahasan upang maisulong ang kani-kanilang 
																							pansariling interes at kapakanan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">3. Impluwensya ng Komunista </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa lumalalang sitwasyon ng mga mahihirap, ang mga halos 
																							nalupig na Huk sa panahon ni Pangulong Magsaysay ay muling 
																							bumangon at nagtatag ng Communist Party of the Philippines (CPP) or 
																							Partido Komunista ng Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nabuo ang komunistang gerilya - ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">&quot;New People's Army&quot; (NPA)</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - sa pamumuno ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Jose Ma. Sison</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Maraming 
																							nahikayat na lumahok dito kabilang na ang mga matatalinong estudyante, 
																							magsasaka, manggagawa at maging mga propesyonal at intelektual.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;Malawakan ang mga demonstrasyon na isinagawa ng mga kabataan. Sa kanilang pagmamartsa, sila ay may dalang pulang bandila at sumisigaw 
																							ng mga katagang laban sa pamahalaan habang nakataas at nakatikom 
																							ang kanilang mga kamao. Kalimitang natatapos sa karahasan ang mga 
																							demonstrasyong ito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">4. Pagsilang ng MNLF </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang   
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Moro National Liberation Front' (MNLF)</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay itinatag ni  
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Nur Misuari</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 
																							kalagitnaan ng 1970. Si Misuari ay isang Muslim at dating mag-aaral ng Unibersidad ng Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mahabang panahon, nagtanim ng hinanakit 
																							ang mga Muslim sa pamahalaan dahil inakala nilang sila ay pinabayaan 
																							na. Kaya't ang naging pangunahing layunin ni Misuari ay maihiwalay ang 
																							Mindanao sa Pilipinas at maitatag ang isang nagsasariling rehiyon na 
																							tatawaging Bangsa Moro Republic.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming taon ding nagtagal ang 
																							madugong labanan sa Mindanao sa pagitan ng MNLF at Sandatahang 
																							Lakas ng Pilipinas o Armed Forces of the Philippines (AFP). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagnanais na wakasan ang umiiral na tunggalian sa pagitan ng 
																							mga Muslim, humingi ng tulong si Pangulong Marcos sa iba pang 
																							bansang Muslim.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang kasunduan na may layuning wakasan ang alitan 
																							sa pagitan ng pamahalaan at MNLF ang isinagawa noong Disyembre 
																							26, 1976 sa Tripoli, Libya. Ito ay tinawag na Tripoli Agreement. 
																							Naipatupad ang tigil-putukan o ceasefire noong Enero 20, 1977. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">5. Mga Pambobomba sa Kalakhang Maynila </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng paghahanda para sa halalang lokal ng mga senador at 
																							pinuno ng mga bayan at lalawigan noong 1971, naganap ang marahas 
																							at madugong pambobomba sa Kalakhang Maynila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 21, 
																							1971, ang Partido Liberal, mga oposisyon na pinamumunuan ni 
																							Senador Gerardo Roxas, ay nagsagawa ng proklamasyon sa Plaza 
																							Miranda sa Quiapo, Maynila. Ang proklamasyong ito ay dinaluhan ng 
																							halos lahat ng mataas na pinuno ng partido maliban kay Benigno 
																							Aquino Jr. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang araw na ito ay naging mahalaga sa kasaysayan 
																							ng bansa. Dalawang granada ang ibinato sa entablado na 
																							naging dahilan ng pagkamatay ng walong katao at pagiging sugatan 
																							ng iba pang dumalo sa proklamasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi rito nagwakas ang 
																							pambobomba, sinundan pa ito ng pagbomba sa Joe's Department 
																							Store sa Avenida Rizal, Maynila at sa Cultural Center of the 
																							Philippines. Sinasabing ang grupong 'Light a Fire Movement' nina Ed 
																							Olaguer at Steve Psinakis ang responsable sa mga pambobombang 
																							naganap. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa nangyari sa Plaza Miranda, sinuspinde ni 
																							Pangulong Marcos ang pribilehiyo ng 'Writ of Habeas Corpus' sa bisa ng Proklamasyon Blg. 889. Ang 'Writ of Habeas Corpus' ay isang 'court order' na nag-uutos sa isang tao o grupong may hawak sa isang indibidwal na ipakita sa korte ang nawawalang indibidwal na ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinuspinde ang pribilehiyong ito upang madaling 
																							madakip ang mga pinaghihinalaang kasangkot sa pambobola at upang 
																							mabawasan at matigil ang karahasan na lumalaganap sa bansa.</font></td>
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
											<div align="center">
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Pangyayaring Naging<br>
														Daan Tungo sa Batas 
														Militar</font></b></font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang unang panunungkulan ni Pangulong Marcos mula 1965 hanggang 
																							1969 ay may layuning gawing dakilang muli ang Pilipinas. Ang sabi niya: &quot;This nation can be great again!&quot; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Malawakang paggawa ng kalye, tulay, patubig at 
																							paaralan ang kanyang pinasimulan. Nabawasan ang krimen, lumaki ang 
																							produksyon sa agrikultura dahil sa reporma sa lupa at dumami ang serbisyo ng 
																							pamahalaan lalo na sa kalusugan. Nabago rin ang hukbong sandatahan at 
																							nakipag-ugnayan tayo sa iba't ibang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Subali't nang muli siyang mahalal noong taong 1969, nagbago ang 
																							sistema ng kanyang pamamalakad. Maraming Pilipino ang nagalit dahil sa 
																							pambansang kahirapang ibinunga ng labis na paggasta at pangungutang ng 
																							pamahalaang Marcos sa ikalawang termino nito. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pangyayari sa Bansang Nagtapos</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 
																							sa Pagdedeklara ng Batas Militar</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Mga Suliraning Pangkabuhayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangalawang termino ni Pangulong Marcos, patuloy na lumaki ang 
																							panlabas na utang ng pamahalaan. Ang mga proyektong kanyang sinimulan ay 
																							ipinangutang niya sa mayayamang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumaas din ang halaga ng langis sa pandaigdigang palengke. Patuloy na 
																							umangkat ang Pamahalaang Marcos, kayat tumaas din ang halaga ng mga 
																							bilihin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binuksan ni Marcos ang bansa sa mga dayuhang mamumuhunan. Ngunit 
																							nilapastanganan naman ng mga ito ang ating likas na yaman. Patuloy na 
																							yumaman ang mga kapitalista at patuloy namang naghirap ang mga mahihirap.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Mga Suliraning Panlipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bunga ng mga suliraning pangkabuhayan, nagsimula ang maraming 
																							suliranin sa lipunan. Ang mga mayayaman at mga puilitiko ay nagtatag ng kanikanilang 
																							private army.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Madali ang pamimili ng mga armas at baril; karamihan ay 
																							galing sa ibang bansa. Habang nangyayari ito, tumaas ang antas ng krimen sa 
																							bansa, marahil dahil sa malayang bilihan ng armas at lumalagong mga private 
																							army. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, dahil sa pahirap nang pahirap ang buhay at maliit na kita ng 
																							mga manggagawa, nagsimula ang maraming pag-aaklas na sinuportahan ng 
																							mga aktibistang mag-aaral. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga manggagawa at mag-aaral ay halos arawaraw 
																							na laman ng lansangan upang mag-rally o magdemonstrasyon laban sa 
																							pamahalaang Marcos. Dito nagsimula ang parliaments of the streets.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Mga Suliraning Pampulitika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa mga nagaganap sa lipunan, dumami ang nawalan ng tiwala sa 
																							pamahalaan at sa mapayapang reporma. Iba't ibang samahan na may iba't ibang 
																							simulain ang natatag.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga ito ay ang CPP (Communist Party of the 
																							Philippines), NDF (National Democratic Front), at NPA (New People's Army). 
																							Mga intelektuwal, mga manggagawa, at mga mag-aaral ang kasapi sa mga 
																							samahang iyon. Ang iba'y namundok at nagplano ng pag-aalsa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Mindanao, lumala naman ang hidwaang Kristiyano at Muslim at naitatag ang MNLF (Moro 
																							National Liberation Front). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga rally at demonstrasyon ay naging magulo. Nagkaroon ng mga 
																							paglalaban ng militante ng demonstrador at militar. Noong Agosto 21, 1972, 
																							nagkaroon ng isang malaking pagsabog sa Plaza Miranda sa Maynila, ang pook 
																							na madalas pagdausan ng mga demonstrasyon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mga kaguluhan, 
																							nilagdaan ni Pangulong Marcos ang Proklamasyon 889 o pagsuspindi sa Writ of 
																							Habeas Corpus at pagkaputol ng karapatang dinggin sa hukuman ang mga kaso 
																							ng mga inaaresto ng pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing noong Setymbre, 1971, si Kalihim Juan Ponce Enrile ng 
																							Tanggulang Pambansa ay tinambangan ng mga rebelde at muntik nang mapatay. Ito ay pagkaraang hulihin ang MV Karagatan sa Palanan, Isabela. Ang 
																							barko ay naglululan ng mga di-rehistradong 
																							armas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noon ding buwang iyon, ibinunyag ni 
																							Senador Benigno 'Ninoy' Aquino ang planong 
																							pagdedeklara ng Batas Marsyal ni Pangulong 
																							Marcos sa ilalim ng planong 'Oplan 
																							Saguittarius.' Si Aquino ang matinding kalaban 
																							ni Pangulong Marcos sa pulitika at may 
																							kakayahan sanang maging pangulo rin ng 
																							bansa.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Deklarasyon ng Batas 
														Militar </font></b></font>
														<font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa nabanggit na mga pangyayari, isang tahasang kasagutan sa 
																							nabubuong panganib ang naging aksyon ng Pangulong Marcos.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 
																							Setyembre 21,1972, narinig ang sirena ng pulis sa 
																							buong Pilipinas. Nawalan ng kuryente ang buong 
																							bansa. Nang magka-kuryente, nawala naman ang 
																							mga programa sa radyo at telebisyon. Nang bumalik 
																							ang kuryente, tumambad sa telebisyon ang larawan ni 
																							Pangulong Marcos sa lahat ng istasyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&quot;I signed Proclamation No. 1081…&quot; Ito ang mga 
																							katagang kanyang binitiwan. Maraming nag-alala at 
																							natakot sa panig ng mga bumabatikos kay Pangulong 
																							Marcos. Sa isang banda, may mga natuwa rin 
																							sapagkat inaakala nilang mababawasan ang 
																							kaguluhan sa lipunan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Saligang Batas ng Pilipinas 1935 ang naging batayan ni Pangulong 
																							Marcos sa pagdedeklara ng Batas Militar. Sa Artikulo VII, Seksyon 10 ng 
																							Saligang-Batas, nasasaad na:  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&quot;Ang Pangulo ang kumandante ng lahat ng sandatahang lakas ng Pilipinas; kailanman at kakailanganin, maaari niyang 
																							tawagan ang sandatahang lakas para magapi ang mga taong gumagawa ng 
																							karahasang labag sa batas gaya ng pananakop, paghihimagsik o rebelyon. 
																							Maaari niyang suspindihin ang writ of habeas corpus o ilagay ang bansa o 
																							alinmang bahagi nito sa ilalim ng Batas-Militar!&quot; 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Militar sa Pilipinas ay bukod tangi. Sa ibang bansa, sa ilalim ng 
																							Batas Militar, ay sibilyan pa rin ang may kapangyarihan bagamat ang pamumuno 
																							ay hawak ng militar ng bansa. Sa Pilipinas, malawak ang naging kapangyarihan 
																							ni Pangulong Marcos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatuloy siya bilang Pangulo at kumandante ng lahat 
																							ng militar, at nagpatupad ng maraming pagbabago. Noong Hulyo 27-28, 1973, 
																							pinagtibay ng isang referendum ang malawak na kapangyarihan ni Pangulong 
																							Marcos. Sa tanong na &quot;Nais pa ba ninyong mamuno si Marcos…?&quot; 90% ang 
																							sumagot ng Oo.</font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Bagong Pamahalaang</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Awtoritaryan ni 
														Pangulong Marcos</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkaraang ideklara ni Pangulong Marcos ang Batas-Militar, pumirma si Pangulong Marcos ng mga 'presidential decrees' upang maging 
																							gabay sa kanyang pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilarawan niya ang kanyang pamahalaan bilang 'Awtoritaryang Konstitusyunal'. Lahat ng mga direktiba ay itinuring na utos ng 
																							Pangulo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Batas Senado 77 </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nag-utos sa pagdaraos ng Con-con o Kumbensyong 
																							Pangkonstitusyon. Sa kumbensyong ito, binago ang Saligang-Batas ng Pilipinas 
																							at nilagdaan noong Nobyembre 30, 1972. Ito ang naging Saligang-Batas 1973.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Referendum ng 1973 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iniutos ni Pangulong Marcos sa pamamagitan ng dikretong ito ang pagtatanong sa mga taong bayan tungkol sa kanilang pagsang-ayon o dipagsang- ayon sa pamahalaan ng barangay, bagong Saligang-Batas, pagpapatuloy ng Batas-Militar at plebisito para mapagtibay ang bagong Saligang-Batas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Referendum na ginanap noong Hulyo 27-28, 1973, 90% ng mga sumagot sa mga tanong ay sumagot ng &quot;Oo.&quot; Samakatuwid, lumalabas na ginusto ng tao ang mga pagbabago sa pamahalaan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Parlyamentaryong Pamahalaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Saligang-Batas 1973, na inaprubahan sa Referendum ng 1973, itinakda ang Parliyamentaryong Pamahalaan. Ang kapangyarihan ng tagapagpaganap at tagapagbatas ay napasailalim ng isang Punong Ministro at Pangulo, na walang iba kundi si Pangulong Marcos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga gabinete o kagawaran ay tinawag na ministri imbes na kagawaran.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Interim Batasang Pambansa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa inaprubahan ng mga tao ang Bagong Saligang-Batas, ipinatupad ni Pangulong Marcos ang Interim Batasang Pambansa bilang unang hakbang sa pagtatag ng Partiyamentaryong pamahalaan. Ito ang naging Pambansang Asembleya. Pinawalang-bisa at binuwag ang Senado at Kongreso. Bilang Punong Ministro, kabilang si Marcos at siya ring pinuno ng Batasang Pambansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Militar </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy na naging kataas-kataasang pinuno ng tanggulang pambansa si Pangulong Marcos habang siya ang Punong Ministro at Pangulo ng bansa. Malaki ang papel ng militar sa pagpapatakbo ng pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Ministro ng Tanggulang Pambansa at ang Hepe ng Sandatahang Lakas ay direktong nasa ilalim ng opisina ng Punong Ministro at Pangulong Marcos. Ang sinumang mapaghinalaan ay kaagad ikinukulong at hindi na dumadaan sa mga paglilitis.</font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Pagbabagong Naganap</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Ilalim ng Batas 
														Militar</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Pagbabagong Pampulitika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mabibigat ang mga hakbang na isinagawa ng pamahalaang awtoritaryan. 
																							Mula sa isang demokratikong pamahalaan, ang Pilipinas ay pumalaot sa dagat 
																							ng diktaduryang pamamahala.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Paglawak ng Pamunuang Militar </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nalaman na natin na binuwag ang Senado at Kongreso at Batasang 
																							Pambansa. Ngunit dahil sa Batasang Pambansa ay Pangulong Marcos din, 
																							naipagpatuloy niya ang kanyang diktadurya. Bagama't itinuloy ang Korte 
																							Suprema at mababang hukuman, lumikha ang Pangulo ng Hukumang Militar at 
																							nagkaroon ng maraming pag-aresto. Patuloy na nasuspinde ang &quot;Writ of 
																							Habeous Corpus.&quot; Bunga nito, ang mga pulitikong kalaban ng administrasyon ay 
																							nangakulong; ang iba ay nangibang-bansa upang maiwasan an pagtugis ng 
																							militarya.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ang Bagong Lipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilunsad ng Pangulong Marcos ang Bagong Lipunan. Ginamit na islogan 
																							ang &quot;Sa ikauunlad ng bayan, disiplina ang kailangan.&quot; Madaling napasunod ang 
																							karamihan sa paglikha ng mga bagong tanggapan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilunsad din ang programang PLEDGES na kumakatawan sa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">P - Peace and order (kapayapaan) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">L - Land Reform (Reporma sa lupa) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">E - Economic Development (Kaunlarang Pangkabuhayan) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">D - Development of Moral Values (Pagbabagong Moral) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">G - Governent Reform (Pagbabago s Gobyerno/Serbisyo) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">E - Educational Reform (Pagbabagong Pang-edukasyon) 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">S - Social Services (Kagalingang Panlipunan)</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Kilusang Bagong Lipunan (KBL) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinipon ng Pangulong Marcos ang lahat ng mga ka-alyansa sa pulitika sa 
																							ilalim ng KBL, kasama ang Unang Ginang Imelda Marcos na nagkaroon ng 
																							maraming katungkulan.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Kalipunan ng mga Barangay (Barangay o People Assembly) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-utos si Pangulong Marcos sa pamamagitan ng Atas ng Pangulo 86, 
																							na lumikha ng mga asembleyang pambarangay. Pinalawak at pinasigla ang mga 
																							kilusang barangay. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Kabataang Barangay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag ng samahan ng mga kabataan at ginawang tagapangulo ang 
																							anak niyang si Imee Marcos. Pinasigla at isinangkot ang mga kabataan sa mga 
																							proyektong pambarangay at pangsibiko. 
																							Mga Pagbabagong Panglipunan 
																							Pangkatahimikan 
																							Ipinatupad ang curfew mula alas dos hanggang alas kuwatro ng umaga. 
																							Ang mga barangay ay nagtatag ng mga barangay-tanod at mga vigilantes. 
																							Pagpapaganda ng Kapaligiran at Kultura 
																							Pinangunahan ng Unang Ginang ang maraming proyekto sa 
																							pagpapaganda, paglilinis, pagtatanim ng puno at pagpapatayo ng Sentro 
																							19 
																							Kulutural ng Pilipinas at iba't ibang tanghalan upang mapasulong ang sining at 
																							kultura.</font></td>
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
																							<p style="margin: 20px 30px" align="justify">&nbsp;<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pagbabagong Panglipunan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pangkatahimikan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinatupad ang curfew mula alas dos hanggang alas kuwatro ng umaga. 
																							Ang mga barangay ay nagtatag ng mga barangay-tanod at mga vigilantes.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pagpapaganda ng Kapaligiran at Kultura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangunahan ng Unang Ginang ang maraming proyekto sa 
																							pagpapaganda, paglilinis, pagtatanim ng puno at pagpapatayo ng Sentro 
																							19 
																							Kulutural ng Pilipinas at iba't ibang tanghalan upang mapasulong ang sining at 
																							kultura.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Serbisyo Publiko </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtayo ng mga murang pabahay tulad ng BLISS sa Taguig, 
																							Kapitbahayan sa Navotas, Tenement sa Tondo. Nagtatag ng pamilihang bayan 
																							KADIWA para sa mahihirap. Nagpatayo rin ng mga ospital at gusaling 
																							pampubliko na nagbibigay ng murang konsultasyon gaya ng Philippine Heart 
																							Center at National Kidney Institute. Nagtatag ng MEDICARE upang maparating 
																							sa mamayan ang serbisyong pangkalusugan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa isang banda, ginawang mahigpit ang pagpapalahad ng medya. Ang 
																							mga istasyon ng radyo, dyaryo at telebisyon ay ipinasara at hinalinhan ng mga 
																							istasyong pinalakad ng pamahalaan. Sa ganitong paraan, nasala ang mga 
																							balitang dumadating sa mga mamamayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font color="#333333" face="Verdana" style="font-size: 13pt">Maging ang PLDT, Meralco eroplano (PAL) ay napasailalim lahat ng 
																							Pangulong Marcos at ng kanyang mga kaibigan. Marami pang ibang negosyo 
																							ang napasakamay ng mga pamilyang malalapit sa mga Marcos.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pagbabagong Pang-Edukasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malawak ang reporma sa edukasyon. Nagpatayo ng mga paaralang 
																							nakilala bilang &quot;Marcos type&quot; na mga paaralan. Inilunsad ang Youth Civic Action 
																							Program (YCAP) na naglayong linangin ang kasanayan sa paggawa at paglahok 
																							ng mag-aaral sa mga proyektong panlipunan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinama sa kurikulum ang pagmamahal sa paggawa, bokasyonal at 
																							teknikal. Nagkaroon ng CAT (Citizen Army Training) upang sanayin ang mga 
																							mag-aaral sa hayskul sa mga kasanayang pang-militar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilunsad at ipinatupad ang NCEE (National College Entrance 
																							Examinations) upang mapataas ang kalidad ng antas pangkolehiyo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pagbabagong Pangkabuhayan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Reporma sa Pansasaka </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang nagawa ni Pangulong Marcos sa pagpapasulong ng 
																							Repormang Pansakahan na nakapaloob sa Atas ng Pangulo Blg. 27. Binigyan 
																							ng karapatang mag-mayari ng lupa ang maliliit na magsasaka. Inilunsad din niya 
																							ang Masagana 99 o pagpapadami ng ani at produksyon sa palay sa 
																							pamamagitan ng pagpapabuti ng uri ng binhi ng palay o bigas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pagbubukas ng Negosyong Pangkabuhayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong ng pamahalaang Marcos ang &quot;Parity Heights&quot; o ang pagbibigay 
																							ng parehong karapatan sa mga dayuhan sa paggamit ng mga likas na yaman o 
																							bansa. Nagtayo ng mga EPZA o &quot;Export Processing Zone&quot; sa bansa at 
																							nagkaroon ng &quot;Open Door Policy&quot; na nagbigay ng pahintulot na magtayo ang 
																							mga korporasyong multinasyonal ng mga negosyo sa bansa sa mababang buwis 
																							lamang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantalang upang maisagawa ang maraming proyektong panginfrustuktura, 
																							gaya ng mga tulay, mahahabang kalsada, LRT, expressway, at 
																							mga palengke, isinulong ang malawakang pangungutang sa IMF-World Bank na 
																							naging simula ng paglaki ng utang panlabas ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa isang banda, nabuo sa panahon ng Awtoriyanismo ang NEDA, o 
																							National Economic Development Authority na naging pangunahing ahensiya ng 
																							pamahalaan sa pagpaplano ng programang pangkabuhayan. Naitatag din ng 
																							OWWA (Overseas Workers Welfare Administration) sa ilalim ng Phlippine Labor 
																							Code noong May 1, 1974, upang mabigyan ng mga pribelehiyo ang mga 
																							Pilipinong nagtatrabaho sa Gitnang Silangan at ibang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng maraming pagbabagong pang-ekonomiko, naging magastos 
																							ang gobyerno. Ang pamilya Marcos at ang kanilang mga kaanak at mga kaibigan 
																							ay nagkamal ng yaman at ang karamihan sa salapi ay nailabas at naideposito sa 
																							ibang bansa. Unti-unting bumagsak ang pambansang kita, tumaas ang halaga 
																							ng mga bilihin at dumami ang mahihirap. Samantalang naging maging mahirap ang pagtuligsa sa pamahalaan at nawalan ng malayang pamamahayag sa 
																							bansa.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pagtatapos ng Batas-Militar </font></b></font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nasanay ang mga tao sa pamamalakad ng rehimeng-militar. Sa gitna ng 
																							kahirapan, ang mga mamamayan ay nagtiis habang ang mga &quot;krony&quot; ni Marcos 
																							ay nagsisiyaman.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga intelektuwal, kalaban sa pulitiko, manggagawa at 
																							mga estudyanteng militante ay sinupil at maraming lider ang nakulong. Sa 
																							madaling tingin, tahimik na ang bansa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Disyembre 22, 1980 sa ika-45 na anibersaryo ng Sandatahang 
																							Lakas ng Pilipinas, Kampo Aguinaldo, ideneklara ni Pangulong Marcos ang plano niyang wakasan ang Batas Militar sa susunod na buwan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinabi niya: &quot;Ngayon at sa wakas, ang sandali ng 
																							pagpapasya ay sumapit. Naniniwala akong ngayon na ang panahon upang 
																							wakasan ang kalagayang pambansang kagipitan. Ako'y taimtim na naniniwala 
																							nang taus-puso at katapatan, tulad nang walong taong nakaraan, na ang 
																							mapanganib na kalagayan ng bansa ang nagbunsod sa akin sa 
																							pangangailangang militar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngayong malapit na ang sandali ng pagpapahayag ng pagwawakas ng batas-militar, muli kong sasabihin na hindi ako iiwas sa pananagutan ng pamumuno. Ang hakbang patungo sa pampulitikang normalisasyon ay nakaayos na, ang paghahasikan ay nakahanda na, ang batas ay matatag at handa na sa paghamon ng kinabukasan. Gagawa ako ngayon ng pinakamabigat na pasiya na magwawakas sa batas militar.&quot;</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Militar sa Pilipinas ay tuluyang inalis ni Pangulong Marcos sa pamamagitan ng Proklamasyon 2045 noong Enero 17, 1981. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging maayos ang kaganapang ito, subalit may mga pasubali ang pangulo sa pagwawakas 
																							tulad ng: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagpapatuloy ng sandatahang lakas upang mapigil ang krimen at 
																							insureksyon, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pananatili ng batas militar sa 2 rehiyong independiente sa 
																							Mindanao, at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pananatili ng kapangyarihan ng Pangulo upang bumuo ng batas 
																							at umaresto ng kakalaban sa pamahalaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ganitong kondisyon ay nagpatuloy hanggang sa umabot si Pangulong Marcos ng 20 taon sa kanyang 
																							panunungkulan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga naisakatuparan ng Batas-Militar pagkatapos ng 9 na taon ay 
																							pagpapagawa ng imprastraktyur. Ang inaaning palay ay nadagdagan. Ang 
																							pagbabahagi ng lupaing pansakahan ay naging tahimik at maayos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga suliraning panlabas, sa tulong ni Unang Ginang Imelda R. Marcos 
																							ito ay sumulong. Naitatag ang relasyong pandiplomatiko sa Tsina, Unyong 
																							Sobyet at sa ibang mga bansang komunista sa Silangang Europa. </font>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ring 
																							mga pulong pang-international ang ginanap sa Maynila. 
																							Marami ring di masyadong nabigyan ng pansin sa panahong ito. Ilan dito 
																							ay ang pang-aabuso ng mga militar. Katiwalian nang huling taon sa malaking 
																							paglustay sa sektor ng pananalapi at pagbabangko nang huling dalawang taon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito nagkaroon ng dobleng implasyon, patuloy na tumataas ang 
																							utang panlabas at nagpapatuloy ang pagdami ng bilang ng walang hanapbuhay 
																							at ang pagbaba ng sahod ng manggagawa.</font></td>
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
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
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