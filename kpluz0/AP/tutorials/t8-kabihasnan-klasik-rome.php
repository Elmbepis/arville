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
<title>Ang Klasikal na Kabihasnan ng Roma - Araling Panlipunan sa KPluz.com</title>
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
										Ang Klasikal na</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kabihasnan ng Roma</font></span></p>
										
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Sinaunang Roma</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sibilisasyong Romano ay nagsimula sa makitid at hugis botang tangway ng Italya. Tulad ng Gresya, ang Roma ay napapaligiran din ng karagatang Mediterranean, bagamat mas mainam ang lokasyon nito sapagkat ito ay nasa gitna ng Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Italya naman ay nasa gitna rin ng Mediterranean. Dahil dito, naging sentro ng kalakalan sa buong Italya ang Roma.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sinaunang Pamayanan ng Italya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa habang 1120 kilometro at lapad na 240 kilometro, ang Italya ay umaabot sa Timog ng Europa patungo sa Aprika at hinahati ang karagatang Mediterranean sa silangan at kanlurang bahagi. Mula sa nakapagitnang lokasyon nito, naging napakadali para sa mga Romano na pamahalaan ang kabuuan ng mga lupain sa Mediterranean.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami pang mga pangheograpiyang katangian ang Italya na nakatulong sa pag-unlad nito tulad ng mga kabundukan na bumabalot sa kabuuan ng tangway. Ang Bundok Alps sa hilaga ang siyang naghihiwalay sa Italya sa kabuuan ng Europa. Ang bulubundukin naman ng Apennines ay matatagpuan mula hilaga hanggang timog ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lupa ay mataba at angkop na angkop sa pagtatanim. Dahilan sa mahalumigmig at mamasa-masang klima nito, ang mga magsasaka ay nakapagtatanim ng&nbsp; iba't ibang butil, gulay, olives, at iba pang mga prutas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang pag-aangkat at pagpapasok ng mga produkto ay hindi naging madali dahilan sa limitado nitong daungan. Ito ang dahilan kung bakit ang mga sasakyang panlupa ang pangunahing gamit sa paglalakbay at kalakalan. Ang pangyayaring ito ay nakatulong upang magkaisa at magkalapit ang&nbsp; iba't ibang rehiyon ng Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di nagtagal, ang mga nagkakaisang rehiyon ay napailalim sa iisang pamahalaan. Ilang libong taon mula 2,000-1,000 BC, ang Italya ay sinakop ng mga Indo- European na sinasabing may kaugnayan sa mga Mycenaean ng Gresya. Ang mga mananakop na ito ay nagtayo ng mga pamayanan at nagsaka ng mga lupang sakahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga pangkat ng Indo-European ay tinawag na mga Latin sapagkat sila ay nagtayo ng mga pamayanan sa kapatagan ng Latium. Sila ang naging ninuno ng mga Romano. Pagkatapos ng ilang daang taon, iba pang pangkat ng tao ang dumating sa Italya. May mga tao mula sa Asya-Minor ang nagtayo ng pamayanan sa hilaga ng mga pamayanan ng mga Latin. Sila ang mga Etruscan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang mga Griyego ay nagtayo din ng kanilang pamayanan sa katimugan ng Italya at sa dulong bahagi ng Isla ng Sicily. Ang mga Etruscan at Griyego ay nagkaroon ng malapit na ugnayang pangkalakalan at nagbigay daan upang maipamana nila ang kanilang kultura sa mga Latin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang naging impluwensya ng kulturang Griyego sa pamumuhay ng mga Latin. Maging ang sining nila ay makakakitaan ng impluwensyang Griyego. Pag-usbong ng Republikang Romano pagsapit ng 800 BC, maraming pamayanan ng mga Latin sa gitnang bahagi ng Italya ang nagsama-sama sa isang pamayanan na tinawag na Roma. Nakontrol ng mga Romano ang Ilog ng Tibes na ruta ng kalakalan mula hilaga hanggang timog ng tangway ng Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Etruscans, sa pamumuno ng pamilyang tinatawag na Tarquins, ay nagtatag ng monarkiya sa Roma. Ginawa nilang pinakamayaman at pinakamalaking lungsod-estado ng Italya ang Roma. Sa gitna ng lungsod ay itinayo ang forum o pamilihan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat maraming natuhunan mula sa mga Etruscans ang mga Romano dumating din ang panahon na ninais nilang lumaya kaya't noong 509 BC, itinaboy nila ang Tarquins at itinatag ang isang Republika - isang uri ng pamahalaan kung saan ang pinuno ay inihahalal ng mga mamamayan. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Plebeian at Patrician</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di tulad ng Athens na isang demokratiko, ang namuno sa Republikang Romano ay mga aristokrata. Lahat sila ay nagmula sa mga mayayamang may-ari ng mga lupa na tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">patrician</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat sampung porsiyento lamang ng kabuuang populasyon ang mga patrician, nasa kamay nila ang halos lahat ng pangunahing posisyon sa pamahalaan at nagtamasa sila ng mas maraming karapatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karamihan naman sa mga Romano ay mga plebeians. Sila ay mga karaniwang taona angmula sa mayamang mamamayan, negosyante, artisano, magsasaka hanggang sa mga manggagagawa. Bilang mamamayan sila ay nagbabayad ng buwis at naglilingkod sa sandatahan ngunit hindi kapantay ng mga tinamasang karapatan ng mga patrician ang kanilang tinaasang karapatan. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamamahala ng Republika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May maayos na takbo ng pamamahala ang pamahalaang Romano. May tagapagpaganap (Executive) at tagapagbatas (Legislative). May dalawang patrician na tumatayong tagapagpaganap. Sila ang nagangasiwa sa pamahalaan at sa hukbong sandatahan. Sila ay inihalal sa tungkulin at may terminong isang taon upang makapaglingkod. Sa mga kamay nila nakasalalay ang kapangyarihan ng buong Roma. Maaari rin nilang i-veto o di tanggapin ang desisyon ng bawat isa. Kinakailangang magkasundo sila sa mga pangunahin at kritikal na desisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng krisis, maaari silang pumili ng diktador mula sa mga pinagkakatiwalaang opisyal ng pamahalaan. May anim na buwan lamang na termino ang mga diktador o hanggang di natatapos ang krisis. Sa ganitong pamamaraan, napipigilan ang ganap na kapangyarihan ng mga diktador at napangangalagaan ang demokrasya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tagapagbatas ay bumubuo ng 300 kinatawan. Ang pinakamakapangyarihan ay ang senado. Ang 300 kinatawan ay mula sa mga patrician. Sila ay inihalal at may terminong panghabambuhay. Tinatawag silang senador. Ang pangunahing gawain nila ay ang magbigay ng payo sa consul, maghain ng batas, at magtalakay ng mga patakarang panlabas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lahat ay sumang-ayon sa ganitong pamamahala. Noong 471 BC, ang mga Plebeians ay nagdesisyon na hindi na sila maglilingkod sa hukbong sandatahan ng Roma, bagkus ay magtatatag ng sarili nilang lungsod-estado. Ito ay upang maiwasan ang digmaang sibil at mapanatili ang kapayapaan. Sumang-ayon ang mga patrician sa ilang nais ng mga Plebeian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa na rito ay karapatang pumili ng sampung pinuno nila sa kanilang hanay na tatawaging tribunes na siyang magsusulong ng kanilang interes sa pamahalaan. Ang mga tribunes ay maaaring mag-veto ng ano mang desisyon ng consul o ng iba pang namumuno. Dahilan sa karapatang mag-veto, napangangalagaan ng mga Plebeian ang kanilang sariling interes laban sa mga patrician. Nagkaroon din ang mga Plebeian ng kanilang sariling asembleya na kinilala bilang Assembly of Tribes. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 287 BC, isa na itong pangunahing tagapagbatas sa Roma. Sa simula ng Republika, ang mga batas ng Roma ay di nakasulat. Ang mga patrician ang may kontrol sa batas at ipinaalam lamang ito sa mga Plebeians. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 451 BC, pinagbigyan ng mga patrician ang kanilang hiling. Ang mga batas ng Roma ay inukit sa mga tabletang tanso at inilagay sa forum upang mabasa ng lahat. Ito ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Twelve Tables</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na siyang naging batayan ng iba pang batas sa Roma noong mga sumunod na panahon. Kasabay nito, bumuti rin ang katayuan ng mga plebeian. Pinayagan na silang makapag-asawa ng patrician at maglingkod sa mga pampublikong tanggapan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 287 BC, pantay na ang karapatang tinatamasa ng mga patrician at Plebeian. Ngunit, hindi maipagkakaila na ang kapangyarihang pulitikal ay nasa kamay pa rin ng mga patrician at ilang mayayamang plebeian. Patunay ito na ang republika at ang senado ay nasa kapangyarihan pa rin ng iilang mamamayan.</font></td>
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
														<font color="#800080" size="5">
														Pagpapalawak ng</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" size="5" color="#800080">
														Imperyong Romano</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang patuloy na nagnanais ang mga Plebeian ng mas malaking kapangyarihan sa loob ng Republika, ang Roma ay patuloy na nagpalawak ng kaniyang nasasakupan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 265 BC nasa ilalim na ng kapangyarihan ng Roma ang kabuuan ng tangway ng Italya. Iginalang ng mga Romano ang mga lupaing kanilang nasakop. Nakipagkaibigan sila sa mga mamamayan nito. Hinayaan nilang manatili ang kanilang kultura at tradisyon, maging ang kani-kanilang mga batas. Ang tanging hiniling nila ay suportahan sila ng mga ito sa pamamagitan ng pagbubuwis at pagiging matapat na kaalyado ng Roma. Bilang kapalit, sila naman ay may proteksyon sa sandatahang lakas ng Roma. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Hukbong Sandatahan ng Roma</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa ang mga mamamayang Romano at ang mga plebeian ay may boses sa pamahalaan, tapat sila rito. Ang mga matitipunong magsasaka ay mahuhusay na sundalo. Kaya nilang magmartsa ng 30 milya araw-araw at dala-dala ang 60 libra ng mga armas at iba pang suplay pandigma. Ang malakas na hukbong sandatahan ng Roma ang pangunahing dahilan ng pananagumpay nito sa Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagiging malakas ng sandatahan ay bunga ng pagkakaorganisa nito. Ang pangunahing yunit ay legions na binubuo ng mula 3,000 hanggang 6,000 sundalo na tinatawag na legionnaires. Sa pamamagitan ng mga legions, ang sandatahan ay mas malakas at mas mabilis makipaglaban. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kumpara sa mga Griyego kung saan ang mga phalanx ay kumikilos paurong lamang at pasulong, ang mga phalanx ng Romano ay mas magaling kumilos maging pakaliwa o pakanan sa mga labanan. Ang taktikang ito at ang labis na katapatan sa Roma ang pangunahing mga dahilan ng kanilang tagumpay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa loob ng 16 isang siglo, may ilan din labanan na sila ay natalo ngunit sa lahat ng digmaan na kanilang sinalihan sila ay nanalo. Sila na marahil ang pinakamalakas na hukbong sandatahan na nakilala sa kasaysayan. Dahil dito, naging mabilis ang pagpapalawak ng Imperyong Romano.&nbsp;&nbsp;&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Unang Digmaang Punic </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 200 BC, isa na lamang ang kalaban ng Roma sa Mediterranean: ang Carthage na nasa hilagang Aprika. Ito ay dating kolonya ng mga Phoenician at naging kabisera ng isang malaking imperyong pangkalakalan na umaabot mula Espanya hanggang Sicily. Mula 264 hangang 241 BC, nagkaroon ng maraming digmaan sa pagitan ng Roma at Carthage upang makuha ang karapatan sa Sicily. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang tatlong digmaan ay kinilala bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Digmaang Punic</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang ibig sabihin ng Punic ay Phoenician. Ang Carthage ay itinatag bilang sentro ng kalakalan ng Phoenician. Simple ang naging dahilan ng kanilang alitan: natakot ang Carthage na makuha ng Roma ang Sicily. Ang Roma naman ay natakot na baka harangan ng Carthage ang kalakalan sa pagitan ng Italya at Sicily.&nbsp;&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinimulan ng Roma ang Unang Digmaang Punic nang may mas pinalakas na hukbong sandatahan, ngunit may mahusay sa digmaang pandagat ang mga Carthaginian. Kayat ginamitan ito ng mga Romano ng taktika at dali-dali silang gumawa ng mga barkong halos katulad ng mga barkong pandigma ng Carthage. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gamit ang mga barkong ito, ang Roma ay nanalo sa ilang labanan nila sa Carthage. Ngunit tumagal ito ng halos 20 taon bago tuluyang napabagsak ng Roma ang Carthage at nasakop ang isla ng Sicily. Nagbayad ng indemnity o bayad pinsala ang mga Romano.&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ikalawang Digmaang Punic&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bumagsak nga ang Carthage ngunit hindi ito tuluyang nanahimik. Sa halip, ito ay nagpalawak pa ng kapangyarihan sa Espanya sa pamumuno ni Heneral Hamilcar Barca. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 221 BC, ay nagkaroon ng mahusay na pinunong Carthaginian ang Espanya sa katauhan ni Hannibal, isa sa pinakamahusay na heneral ng hukbong Espanya sa kanyang kapanahunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 218 BC nilusob ni Hannibal ang Roma kasama ang sandatahang lakas na binubuo ng 4,000 sundalo at 50 elepante. Tinahak nila ang daan sa hilagang silangan ng Espanya at timog na bahagi ng Pransya at tinawid ang mayelong kabundukan ng Alps, kung saan maraming sundalo at elepante ang namatay dala sa napakalamig na klima. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat mas kaunti, natalo nina Hannibal ang mga sundalong Romano na sumalubong sa kanila sa naganap na Labanan sa Cannae sa timog silangan ng Italya. Nakarating ang mga Espanyol sa bukana ng Roma ngunit hindi nila ito pinasok. Umasa si Hannibal na makikipagkasunduan ang Roma sa kanila ngunit hindi ito nangyari. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang nasa Italya ang hukbo ni Hannibal, nagkaroon ng ibang kaganapan. Nilusob ng isang sundalong Romano na nagngagalang Hen. Publius Scipio ang mga Carthaginian sa Espanya. Kung kaya't di sila nakapagpadala ng tulong kay Hannibal na noon ay nahaharap sa kabi-kabilang pakikipaglaban sa Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 204 BC sinakop na rin ng mga Romano ang Hilagang Aprika. Upang maipagtanggol ang kanilang lupain, bumalik si Hannibal sa Carthage ngunit siya ay natalo ni Scipio sa labanan sa Zama noong 202 BC. Ang pagkatalong ito 18 ang nagwakas sa ikalawang Digmaang Punic. Nanatili ang kalayaan ng Carthage ngunit nawala na ang kapangyarihan nito.&nbsp;&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Ikatlong Digmaang Punic&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makalipas ang 50 taon pagkatapos ng ikalawang Digmaang Punic nagkaroon ng kapayapaan sa pagitan ng Roma at Carthage. Sa mga panahong ito ay umunlad na muli ang Carthage. Bagamat wala ng pangambang maidudulot ang Carthage sa Roma, ang mga malalagim na alaala ng mga ginawa ni Hannibal ay patuloyn na nagsilbing bangungot para sa mga Romano. Ito ang naging dahilan upang naisin nila ang tuluyang pagkawasak ng Carthage. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaya pagsapit ng 149 BC sinimulan nila ang ikatlong Digmaang Punic. Nagpadala sila ng mga sundalo sa Hilagang Aprika at nilusob ang Carthage. Sa loob ng tatlong taon, nagpatuloy sa pakikipaglaban ang Carthage bago tuluyang sumuko. Pagkatapos nito, sinunog ng mga Romano ang kabuuan ng Carthage at sinabuyan ng asin ang lupang sakahan nito upang tuluyan na itong mawalan ng pakinabang. Ang mga taong di namatay ay pinagbili bilang mga alipin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napakalaking tagumpay ito sa Roma at nagkaroon sila ng ganap na kapangyarihan sa kanlurang Mediterrenean. Tagumpay sa Silangan Hindi lamang ang mga Digmaang Punic ang sumubok sa lakas ng Roma. Habang nakikipaglaban sila dito, sila rin ay may nakikipagtunggali sa Helenistikong Silangan. Matapos ang marami-raming labanan, natalo nila ang mga Macedonian at noong 146 BC, naging probinsya ng Roma ang Macedonia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumunod na nilusob ng Roma ay ang gitnang silangan. Noong 133 BC, napasailalim sa kapangyarihan ng mga Romano ang Kaharian ng Pergamum sa Asya. Bagamat nanatili ang kalayaan ng Ehipto at Syria, naging kaalyado ng Roma ang mga pamahalaang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 100 BC, nasakop na ng Roma ang halos lahat ng lupaing nakapaligid sa Mediterrenean. </font></td>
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
														<font color="#800080" size="5">
														Ang Krisis sa Republika</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang lumalaki at yumayaman ang Republikang Romano, unti-unti rin itong nakaranas ng&nbsp; iba't ibang panloob na suliranin na yumanig sa pinkapundasyon nito. Oo&nbsp; nga't ang mga digmaang Roma ay nagbigay ng karagdagang lupain at kapangyarihan para sa Romano, nagdulot din ito ng maraming suliraning pulitikal at pangkabuhayan. Nagsikap ang mga pinuno na lutasin ang mga suliraning ito ngunit patuloy pa rin na humina at nawalan ng katatagan ang Republika.&nbsp;&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Teritoryo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat hinayaan ng Roma ang mga lupaing nasakop nito na panatilihin ang kani-kanilang wika, relihiyon, batas, kultura at tradisyon, sila may tungkuling magbayad ng buwis at maging tapat sa kapangyarihang Romano. Ginawang probinsya ng Roma ang karamihan sa mga kolonya nito, Sa simula ay di naging maayos ang pamahalaan sa mga probinsyang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mapadali ang pagsasaayos, humirang ng mga Gobernador o Proconsuls ang mga Romano upang mamuno dito. Ngunit imbes na makatulong, marami sa mga proconsul ay nagpabaya sa kanilang mga tungkulin at may iba na tumanggap din ng suhol sa mga transaksyon ng pamahalaan. Kasabay nito, hinirang din ng mga Romano ang mga publician upang mangolekta ng buwis mula sa mga probinsyang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang sila rin ay makinabang sa mga nakolektang buwis tinaasan ng mga publician ang kanilang sinisingil sa mga mamamayan. Naging dahilan ito upang magalit ang mga mamamayan sa pamahalaan ng Roma, ngunit dahilan sa malakas at matatag na sandatahang lakas, napigil ang ano mang banta ng pag-aalsa. Unti-unti natanggap ng mga kolonya ang uri ng pamamahala ng mga Romano. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Panlipunan at Pangkabuhayang Pagbabago </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halos nawasak ang ng Roma noong Ikalawang Digmaang Punic. Ang pananakop ni Hannibal sa Italya ay nagdulot ng malawakang pagkasira ng mga lupaing sakahan. Ang iba namang sakahan ay naiwanang nakatiwangwang habang nakikipaglaban sa digmaan ang mga may-ari nito. Nawalan ng mapagkakakitaan ang mga pamilya ng mga magsasaka kung kaya't napilitan silang ibenta ang kani-kanilang mga lupang sakahan sa mga Romanong yumaman sa panahon ng pananakop. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon din ng pananakop nagkaroon ng kapangyarihan sa mga lupa sa probinsya ang pamahalaang Romano at pinaupahan ito sa mga mayayamang Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di naglaon nagkaroon sila ng malalawak na lupain na tinatawag na Latifundias kung saan sari-saring butil ang itnanim at ibenenta sa Italya. Naging napakadali rin para sa mga mayayamang ito na humanap ng magsasaka sa kanilang lupain dahilan sa napakaraming alipin ang handang magtrabaho sa murang sweldo lamang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mababang halaga ng produksyon, mas mura nila naibebenta ang kanilang mga produkto. Ito ang naging dahilan kung bakit ang mga mahihirap na magsasaka sa Italya ay di makasabay sa kanilang pagbebenta sa murang halaga kung kaya't napilitan ang mga ito na huminto sa pagsasaka, nagbenta ng lupa at lumipat sa mga lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paglipat ng mga magsasaka sa mga lungsod, lalong lumaki ang mga naging suliranin ng Republika. Naging masikip ang mga lungsod dahil sa paglaki ng populasyon doon. Maging sa Roma ay patuloy na nagdagsaan ang mga magsasaka na nagpalawig nang husto sa pagkakaiba ng uri ng pamumuhay ng mayayaman at mahihirap. Kasabay nito, lalong naging aktibo ang kalakalan sa mga probinsya na nagdulot ng lalong pagyaman sa mayayamanng Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kapangyarihan sa ekonomiya ng Roma ay mapasakamay ng mga equites o grupo ng mga negosyante. Maraming mga matatandang patrician at mayayamang plebeian ang naging abala sa pagpapayaman sa halip na isulong ang kapakanan ng Roma at ng mga karaniwang tao, kasama na ang mga libo-libong magsasaka at mga walang hanapbuhay na mga maralitang taga-lungsod. </font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Repormista </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng krisis sa pamahalaan ng Roma noong panahon ng Republika, may mangilan-ngilan ding mayayamang Romano ang nabahala sa katayuan ng mga mahihirap. Para sa kanila, dapat na lunasan ang lumalalang sitwasyon bago pa man magbunga ito ng pag-aalsa. Para sa kanila ang pagpapahalaga sa disipilina, pagsasakripisyo at katapatan sa Republika ay dapat na ibalik upang makaiwas sa ano mang banta ng pag-aalsa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga repormistang ito ay si Tiberius Gracchus, isang repormista at tagapagsutlong ng mapayapang pagbabago. Naging tribuno siya noong 133 BC at ipinasa niya ang mga batas na tutulong sa mga mahihirap sa pamamagitan ng mga bagong batas nalimitahan ang lupain ng mga mayayamang may-ari. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi sinangayunan ng mga mayayamang senador ang kanyang ginawang pagbabago at nang 24 muling tumakbo si Gracchus bilang tribune, nagkaroon ng madugong riot na ikinasawi niya at 300 pang kaalyado niya. Makalipas ang sampung taon ang nakababatang kapatid ni Tiberius na si Gaius Gracchus ay nahalal bilang Tribune. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tulad ng kapatid niya, isinulong nito ang reporma sa lupa at pinarami ang bilang ng maliliit na magsasaka. Naging maayos ito sa kanyang dalawang termino bilang Tribune, ngunit tulad ng kanyang kapatid siya rin ay pinaslang ng kanyang mga kaaway sa isang madugong riot. Nagpatuloy din ang kaguluhan sa republika na dulot ng lumalaking populasyon ng mga alipin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong si Spartacus, isang alipin, ay nagdeklara ng digmaan upang palayain ang mga alipin sa Italya. Sa loob ng dalawang taon nagpatuloy ang labanan ng mga hukbo ng mga alipin at hukbong sandatahan ng Roma. Natigil lamang ito nang mapatay si Spartacus at 6000 pang ibang alipin sa sumama sa kanya. </font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pamumuno ng mga Heneral </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nabigo ang lahat ng pagtatangkang magkaroon reporma. Nawalan na rin ng tiwala ang mga mahihirap sa pamahalaan. Nagsunud-sunod ang pag-aalsa ng&nbsp; iba't ibang grupo na labis na nagahina sa Republika. Sa panahon ng kaguluhan, nagkaroon ng pagkakataon ang mga heneral nang mamuno. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 108 BC si Gaius Marius, isang tanyag na heneral, ay nagsimulang kumuha ng sundalong mula sa mga maralitang walang hanapbuhay. Kung noon, mga kalalakihan lamang na may-ari ng lupain at tapat sa Roma ang maaring maging sundalo sa sandatahang lakas, sa pagkakataong ito nagboluntaryo kay Marius ang mga mahihirap dahil pinangakuan niya sila ng pera at bahagi sa ano mang lupain na makukuha niya. Samakatuwid naging tapat sila kay Marius at hindi sa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Marius ay may mahigpit na katunggali sa posisyon: si Sulla. Sa loob ng anim na taon nagpalitan sila ni Marius sa pagiging heneral. Pagsapit ng 82 BC natapos na ang kanilang labanan kung saan si Sulla ang nagwagi. Di nagtagal itinanghal ni Sulla ang kanyang sarili bilang pang habambuhay na diktador ng Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaaring naitanghal ni Sulla ang kanyang sarili bilang diktador ngunit di ito nagtagal sa kanyang puwesto. Si Pompey isang heneral, at si Crassus, isang pulitiko,&nbsp; ang naipalit sa kanyang puwesto sa suporta ng batambatang si Julius Caesar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 60 BC itinatag nina Pompey, Crassus, at Julius Caesar ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Triumvirate</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang pangkat na may talong pinuno na may magkakapantay na kapangyarihan. Sa paglipas ng panahon, di nagkaisa ang Triumvirate. Si Julius Caesar na may malaking ambisyong pulitikal, ay nagsarili. Pinalakas niya ang kanyang hukbo sa Gaul (France na ngayon) at sinakop ito. Di nagtagal maging Britanya ay sinakop rin niya, kayat nasakop na nang ganap ng Roma ang hilagang bahagi ng Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 49 BC sa pagkamatay ni Crassus sa isang digmaan, tuluyan nang nabuwag ang Triumvirate. Naging mortal na magkaaway si Julius Caesar at Pompey. Pumunta si Julius Caesar sa Gresya kung saan tinalo niya si Pompey. Tumakas si Pompey patungong Ehipto ngunit napaslang naman siya ng Hari ng Ehipto na galit sa mga Romano. Kasabay nito kinilala ni Caesar ang kapatid ng hari na si Cleopatra na noon ay namumuno sa Ehipto, bilang kaibigan ng Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagbalik ni Caesar sa Roma, itinanghal siya bilang pinakdakilang bayani ng Roma at namuno sa pamahalaan. Nakuha niya ang titulo bilang hari at consul nang sabay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming pagbabago ang kanyang ipinatupad. Inayos niya ang pamahalaan at binabaan niya ang buwis. Upang matulungan ang mga mahihirap sa Roma, pinadala niya ang 100,000 sundalo at iba pang mga tao sa mga lupaing kanilang nasakop at doon sila ay binigyan ng lupaing sakahan. Nagbigay siya ng pagkamamamayan sa mas maraming tao sa labas ng italya. Nagpalabas din siya ng bagong kalindaryo na pinangalanan sa kanya: ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Julian Calendar</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 44 BC ganap na siyang diktador na panghabambuhay, ngunit naging dahilan ito upang mangamba ang mga mayayaman. Natakot sila na kung magiging Hari si Caesar, mawawala na ang senado, at mawawasak nang tuluyan ang Republika. Kaya isang pangkat na binubuo nina Marcus Brutus at Gaius Cassius ang nagplanong paslangin si Caesar. Sinaksak nila si Julius Caesar sa Senado noong Ides of March (Marso 15) 44 BC. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagwawakas ng Republika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkamatay ni Julius Caesar, nagkaroon ng panibagong tunggalian sa kapangyarihan sa pumumuno ng Roma. Ang ikalawang Triumvirate ay nabuo ng mga taga suporta niya, na sina Octavian, isang malapit na kamag-anak ni Caesar, Marc Anthony, isang heneral na kaalyado ni Caesar, at si Lepidus isang pangunahing pinuno ni Caesar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinaghiganti nila ang naging kamatayan ni Caesar. Hinati nila ang mga lupain ng Roma sa kani-kanilang pangangasiwa. Kinuha ni Ocatavian ang kanluran, samantalang ang silangan ay kay Marc Anthony, at si Lepidus naman ang namuno sa hilagang Aprika. Silang tatlo naman ang namuno sa Italya. Tulad ng inaasahan, nagtalu-talo rin ang tatlong pinuno. Pinilit ni Octavian na umalis sa tungkulin si Lepidus upang siya na ang maghari sa Italya at hilagang Aprika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala patuloy na namuno sa Silangan Si Marc Anthony. Namuno din siya sa Ehipto kasama ang reyna nitong si Cleopatra. Di ito nagustuhan ni Octavian kayat noong 31 BC sa isang bahagi ng karagatan naganap ang labanan sa Actium sa may kanlurang bahagi ng Gresya at tinalo niya ang magkasanib ng puwersa nina Cleopatra at Marc Anthony. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Octavian na lamang ang mag-isang namuno sa Roma at mga lupain nito. Upang hindi magpatuloy ang kaguluhan sa Republika, kinailangang magtatag si Octavian ng bagong pamahalaan upang mapanatili ang kaayusan. Dito nagwakas ang Republika sa Roma.</font></td>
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
														<font color="#800080" size="5">
														Pamumuhay sa Imperyong 
														Romano</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Si Augustus Ceasar </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkakaluklok ni Octavian sa kapangyarihan noong 31 BC, ninais niyang buhaying muli ang Republika. Ngunit dahil sa lawak ng nasasakupan nito at paglaganap ng korapsyon sa pamahalaan, naging imposible ang kanyang mithiin. Sa halip itinatag ni Octavian ang Imperyong Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang pinakaunang emperador ng Roma, sinarili ni Octavian ang kapangyarihan. Nakuha niya ang suporta ng senado dahilan sa kinuha niya itong tagapayo at hinayaang pamunuan nila ang ilang probinsiya ng Roma at pinahintulutan silang magkaroon ng sariling kabang yaman o (treasury). Ginamit niya ang titulong Augustus, na nangangahulugang ang dakila, at magmula noon kinilala siya bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Augustus Caesar</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Augustus ay naging mabuti at malikhaing pinuno. Ginamit niya ang kanyang kapangyarihan upang magkaroon ng kaayusan at kabutihan sa Roma at sa mga probinsiya nito sa buong panahon ng kanyang pamumuno. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang reporma sa sandatahang lakas ang inuna niya. Kinuha ni Augustus ang pamumuno sa sandatahang lakas at binigyan niya ang mga sundalo ng malalaking bonus at lupain. Upang mapalawak ang pagkakaisa sa imperyo, ginawa niyang sentro ng pamahalaan ang Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong din niya na ibalik ang mga ipinagmamalaking ugali ng mga Romano saya ng pagmamahal sa bayan, pagkakabigkis-bigkis ng pamilya, kasipagan, disiplina, at simpleng pamumuhay. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Emperador na Julian </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namatay si Augustus noong 14 na taon sa panahon ni Kristo (AD). Sa sumunod na 54 na taon, ang imperyo ay pinamunuan ng mga emperador na Julian o emperador mula sa pamilya ni Julius Caesar. Mula AD 14 hanggang 37, si Tiberius, ampon ni Augustus, ang itinanghal na emperador. Ipinagpatuloy niya ang mga patakaran ni Augustus Caesar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala hindi ganito ang ginawa ni Caligula ang sumusunod kay Tiberius. Bukod sa isa siyang malupit na pinuno maraming nagsasabi na siya ay baliw sapagkat hinirang niyang consul ang kanyang mga alagang kabayo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkalipas ng apat na taon, pinatay siya ng mga sarili niyang sundalo sa kanyang palasyo. Ang mga sundalo ang pumili ng bagong emperador sa katauhan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Claudius</font><font face="Verdana" style="font-size: 13pt" color="#333333">, tiyuhin ni Caligula. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tanyag na emperador si Claudius. Sa panahon ng kanyang pamumuno (AD 41-54), naglunsad siya ng ekspedisyon at naging bahagi ng imperyo ang Britanya. Pagkamatay niya noong 54 AD ang ampon niyang si Nero, ang humalili sa kanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di tulad ni Claudius, si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Nero</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay malupit at sinisabing baliw din. Hinihinala niya na lahat ng tao ay gusto siyang patayin maski na ang asawa niya at ina kayat ipinapatay niya ang mga ito pati na ang kanyang mga senador. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong AD 64, nagkaroon ng malaking sunog sa Roma at siya ang pinaghinalaang gumawa nito. Pagkalipas ng apat na taon, nag-alsa laban sa kanya ang mga sundalo na naging dahilan upang magpakamatay siya. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Mabubuting Emperador</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sumunod na 30 taon, napasailalim ang imperyo sa kamay ng mga emperador na sinusuportahan ng military tulad ni Vespian. Sa 10 taon (AD 69-79) ng kanyang pamumuno, naibalik niya ang disiplina sa sandatahang lakas at napigil niya ang mga pag-aalsa sa Gaul at Judea. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagitan ng Ad 79-98, tatlo pang emperador ang sumunod kay Vespian. Dalawa dito ay mga anak niya, at ang ikatlo ay si Nerva na pinili ng senado, bilang kapalit niya. Inampon ni Nerva si Trajan isang kilalang Kastilang heneral, na naging tanyag dahilan sa kanyang mga naipanalong digmaan sa gitnang Silangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong AD 117, si Hadrian na pinsan ni Trajan ang naging emperador. Para sa kanya, pinakamahalaga ang pagkakaroon ng mabuting pamahalaan kung kayat sinimulan niya ang sistema ng promosyon sa pamahalaan. Pinalakas rin niya ang mga pamahalaang lokal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakahuli sa mabubuting emperador ay si Marcus Aurelius, na naglingkod mula AD 161-180. Siya ay matalinong tao at sumusunod sa pilosopiyang Stoicismo. Isinulat niya ang aklat na Meditation na naglalarawan ng pilosopiyang ito. Naging maunlad ang kanyang panunungkulan at lumaganap ang negosyo at kalakalan na nakarating hanggang India at Tsina. Sa pagkamatay ni Marcus Aurelius noong AD 180, natapos nang tuluyan ang mapayapang panahon sa Roma. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Lipunang Romano sa Panahon ng Imperyo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panahon ng kapayapaan na naranasan ng Roma mula 27 BC hanggang AD 180 ay tinawa na Pax Romana o kapayapaang Romano. Sa panahon ng Pax Romana, ang Roma ay naging tahanan ng humigit kumulang isang milyong tao at naging sentro ng sibilisasyong kanluranin. Ang panahong ito ay di lamang panahon ng kapayapaan, panahon din ito ng kaunlaran para sa mga mamamayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bumuti ang mga daanan, naiayos ang mga daungan at ilan pang mga pangunahing daanan ng kalakalan, at naging masigla ang kabuhayan at kultura ng Roma. 33 Pangkat ng mga Mamamayan Nagkaroong ng&nbsp; iba't ibang bahagdan ng mga mamamayan sa panahong ito, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga maykaya, tulad ng mga may-ari ng lupa, mangangalakal, doktor, abogado at iba pang naglilingkod sa pamahalaan, ang may pinakamabuting pamumuhay. Ang mga mahihirap naman ay umaasa lamang sa pagkain na rasyon ng pamahalaan, nasa mga lungsod at walang trabaho. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga magsasaka ang may pinakamalaking populasyon. Mahabang oras silang nagtatrabaho upang makapagbigay ng murang pagkain para sa mga mamamayan. At ang mga alipin ay karaniwang mga Italyanong magsasaka na nawalan ng kalayaan dahil sa hindi nakapagbayad ng utang. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Uri ng Libangan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Romano, mayayaman o mahihirap man ay mahilig sa mga labanang marahas at nakakamatay bilang libangan. Ang mga malalawak na arena ay lugar para sa mga libangang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang circus maximus ang pinakamatandang arena sa Roma ay may upuan para sa 300,000 na katao samantalang ang Coloseum na mas maliit ay kaya namang maglaman ng 50,000 katao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakapopular na libangan ay mga Circus Festival, Chariot Racing at labanan ng mga gladiators o mga alipin at naparusahang kriminal. Ang mga gladiator ay inilalaban sa iba pang gladiator, kung minsan naman ay sa mabangis na hayop. Karamihan sa mga hayop na ginagamit dito ay inaangkat pa ng Roma sa Aprika. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamilya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamilya ang puso ng lipunang Romano. Karaniwan nang malalaki at samasama sila sa iisang bubong: mga anak na wala pang asawa, mga anak na lalaking may asawa na at ang pamilya nito, mga umaasang kamag-anak at mga katulong sa bahay na karaniwang mga alipin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ama ang pinuno ng lahat ng pamilyang Romano. Siya ang may responsibilidad sa pangangalaga ng kapakanan ng buong pamilya. Siya rin ang nagunguna sa mga ritwal ng pagsamba, nangangasiwa ng mga ari-arian, at nagpapaaral sa mga anak na lalaki. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mas may kalayaan ang kababaihang Romano kaysa sa mga Griyego. Kung noong unang panahon, ang mga ama ang nag-aayos ng kanilang pag-aasawa pagsapit nila sa edad ng 12-13, sa panahon ng imperyo, hindi na ito ipinatupad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kababaihan ay maaari ring magmay-ari ng ari-arian at ibenta ito, kapag sila ay nakipagdiborsyo. Maaari na rin silang makipagnegosyo at lumagda ng kasulatan kahit di sang-ayon ang kanilang asawa. May karapatan din silang mag-aral kung kayat ang ibang may kaya ay nagkakaroon ng impluwensya maging sa pulitika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayunpaman, nanatiling di nakakaboto ang mga kababaihan at wala silang karapatan upang mangasiwa sa mga pampublikong tanggapan. Karamihan sa mga ugali at mabubuting asal ay itinuro ng mga magulang sa bahay. Ang mga babae ay tinuruan ng literaturang Romano at Griyego, maging ng musika at pagsasayaw. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, mas pormal ang edukasyon para sa mga lalaki lalo na noong panahon ng Republika. Tinuruan sila ng pagbasa at matematika. Ang may mas edad na batang lalake ay nag-aral ng musika, geometry, literatura, at oratoryo o ang pagsasalita sa publiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tulad sa Gresya, ang pagsasalita sa harap ng publiko at pakikipagdebate ay pangunahing kakayahan na kakailanganin sa buhay pulitikal ng mga kalalakihang Romano. </font></td>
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
																							<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Natatanging Kontribusyon</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng Imperyong Romano </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos masakop ng Roma ang Silangang Meditteranean noong ikalawang siglo, naragdagan ang kulturang Romano ng kulturang Griyego. Dinala ng mga Romanong heneral ang ilang mga aklat at gawaing sining mula sa Gresya patungong Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilang griyegong guro, manunula, at pilosopo ang nagtungo at nagtrabaho sa Roma, samantala ang ibang Romano naman ay ipinadala sa Athens ng kanilang mga 35 magulang upang mag-aral. Nagsanib nang husto ang mga kulturang Griyego at Romano at nabuo ang tinatawag na kulturang Greco- Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Batas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sistema ng hustisya at pagbabatas ang pinakamalaking naging kontribusyon ng mga Romano sa kanluraning sibilisasyon. Ang mga batas ng ilang pangunahing bansa sa kasalukuyan tulad ng Italya, Espanya, Pransiya at Latin Amerika ay hinango sa Batas ng Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala ang mga Romano na ang batas ay dapat na hinango batay sa prinsipyo ng katwiran at hustisya at dapat na mangalaga sa mga mamamayan at sa kanilang ari-arian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas ng mga Nasyon (Law of Nations) ay isang sangay ng Batas ng Romano na ipinairal sa lahat ng probinsiya ng imperyo. Sa ilalim ng batas na ito, walang Briton, Kastila, Italyano o Griyego, bagkus lahat sila ay itinuring na Romano. Ang batas ay para sa lahat maging ano man ang nasyonalidad. Ito ang pangunahing kontribusyon sa sibilisasyon ng Imperyong Romano. </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">Literatura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilan pang kontribusyon ng sibilisasyong Romano ay sa larangan ng literatura. Sa panahon ni Augustus, namulaklak ang Greco-Romanong literatura. Sa hiling na rin ng ni Augustus, isinulat ni Virgil ang epikong patula na Aeneid na siya niyang obra maestra. Hango ito sa kwento ni Aeneas sinasabing nagtatag ng Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang historyador si Livy ang nagsulat tungkol kay Aenas sa aklat niyang Kasaysayan ng Roma. Si Horace na kaibigan nina Virgil at Augustus ay sumulat naman tungkol sa pagiging sakim ng tao na nagiging sanhi ng tunggalian. Tinuligsa rin niya ang masaganang pamumuhay ng ilang mayayaman at pinayuhan ang mga itong mamuhay ng simple at naaayon lamang sa kinakailangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala si Ovid ang manunulat na nagbigay diin sa Romansa, yaman at masarap na pamumuhay ng mga mayayaman. Sa panahon ng Pax Romana, korapsyon at kasakiman naman ang tema ng mga akda nina Martial at Juvenal. Sa aklat namang Historics, ang pagiging malupit ng mga emperador at bisyo ng mga mayayaman ang tema ni Tacitus. </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">Agham </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dalawa sa mga natatanging siyentipiko sa panahon ng kulturang Greco-Romano ay sina Galen at Ptolemy. Pareho silang nabuhay noong ikalawang siglo AD. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Galen ay isang Griyego, ngunit ang mga teorya niya ay hango sa medisinang Romano. Upang mapag-aralan ang katawan ng mga tao, pinag-aralan at sinuri niya ang katawan ng mga hayop. Bagamat hindi naging perpekto ang kaniyang mga nakita, naging basehan ito ng mga makabagong kaalaman sa medisina sa kanluran. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Ptolemy ay isang mahusay na matematisyan, heograper at astronomer na nagtrabaho sa Alexandria, Ehipto noong AD 150. Ang aklat niyang Algamest na may 13 volume ay buod ng sinaunang kaalaman ng tao tungkol sa astronomiya at heograpiya. Maraming naging katanungan si Ptolemy sa mga batayan ng mga astronomo upang mahulaan ang kilos nang mga planeta ng mas may katiyakan. </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">Arkitektura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahuhusay na inhinyero ng mga Romano. Ang mga lungsod, patubig, mga tulay at aqueduct (istruktura na nagdadala ng tubig sa malalayong lugar), ay kamanghamanghang nagawa. Ang Appian Way, ang kauna-unahang daanan ng nag-ugnay sa Roma at Timog Silangang Italya, ay ginawa noong 300 BC. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naitayo din ang mga gusaling pampubliko, templo, palasyo, arena, at mga pulungang pang-asembliya na tinatawag na basilica. Karamihan sa mga gusaling ito ay ginawa para sa mga gawaing pampulitika ngunit may iba din na ginawa para sa mga gawaing panrelihiyon.</font></td>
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
														<font color="#800080" size="5">
														Pagbagsak ng Imperyong 
														Romano</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa loob ng halos dalawandaang taon na ang Roma ay nasa panahon ng Pax Romana, ito ay nakaranas ng kapayapaan, katiwasayan, at kasaganaan. Nagpatuloy ang pamumuhay na nagbigay-daan upang tuluyang mamulaklak ang kulturang Greco- Romano sa maraming lugar sa Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit ang lahat ay hindi nanatili nang maayos. Dumating ang krisis na mabilis na nagpahina sa imperyo. Ang sunud-sunod na pananakop ng mga&nbsp; iba't ibang tribo at mga panloob na alitan ay nakaantala sa daloy ng kalakalan at nakapagpahirap sa pamumuhay ng mga mamamayan. May mga emperador na nagsumikap na pigilan ang krisis ngunit pagdating ng ika-5 siglo ganap nang nasugpo ng mga tribong Aleman ang paglawak ng imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hinati ang imperyo sa dalawa at nawala ang kapangyarihan sa Roma. Kasabay nito, ang Kristiyanismo ay nagsimula namang lumaganap sa Roma. Tulad ng pagbagsak ng imperyo, ang paglaganap ng bagong relihiyon ay nagdulot ng napakalaking pagbabago sa pamumuhay ng mga Romano.&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Krisis sa Imperyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagdating ng ika-3 siglo AD, nakaranas ng matinding krisis ang imperyong Romano. Ang kawalan ng mahusay na pinuno ang naging dahilan lumaganap nang mabilis ang krisis sa kabuuan ng Italya. Tuluyang nawala ang katapatan ng hukbong sandatahan sa emperador ng Roma. Bagkus naging tapat sila sa mga kumander nila sa military. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nawala ang disiplina sa sandatahang lakas, nangibabaw na lamang ang kanilang pagnanais na mapatalsik ang sino mang mnmumuno. Nagpalit-palit ng emperador na halos lahat ay pinatay ng kanilang mga katunggali. Dahilan sa labanan ng&nbsp; iba't ibang heneral at ng kanila-kanilang hukbo, napabayaan ang depensa sa mga hangganan ng imperyo. Ito ang naging dahilan kung bakit naging madali para sa tribung Aleman, na nanggaling sa hilagang bahagi ng Europa ang makadaan sa Ilog Rhine at Danube. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di naglaon, nasakop ng mga Aleman ang Italya, Gresya at Espanya at maging ang ilang bayan sa Asya Minor. Ang mga Persiano naman ay nakipanakop din ang ilang lupain ng Romano sa Silangan. May ilan din sa Gaul na nagnais na tuluyan nang humiwalay sa imperyong Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng pananakop na ito ng mga tribung Aleman at ang walang tigil na digmaang sibil, tuluyan nang bumagsak ang ekonomiya ng imperyo. Naabala ang produksyon at kalakalan ng mga pangunahing produkto. Ang paglaki ng bayad sa mga buwis ay labis na tinutulan ng mga mamamayan. Karamihan sa mga taga-lungsod ay lumipat sa mga lalawigan at nayon. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Si Diocletian at si Constantine Constantine </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga emperador na nagsumikap na pigilan ang lumalalang krisis sa imperyo. Kabilang na dito sina Diocletian na inihalal ng mga hukbong sandatahan noong AD 284. Sumunod sa kanya si Constantine noong AD 306-337. Ngunit ang maraming pagbabagong ginawa ang mga emperador na ito ay sinang-ayunan ng mga mamamayan. Ilan sa mga pagbabagong ito ay ang pagpilit sa mga magsasaka na manatili sa kani-kanilang lupang sakahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagnanais na masuportahan ang pangunahing pangangailangan ng sandatahan at ng imperyo tinaasan ni Diocletian ang buwis. Ang mahirap na pamumuhay ng mga taga-lungsod ay lalo pang naging mahirap. 43 Sa kagustuhan ni Diocletian na maging madali ang pamumuno sa imperyo, hinati niya ito sa dalawa. Nagtalaga ng isang heneral upang makatulong niya sa pangangasiwa ng kanlurang bahagi. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilipat din niya ang pamunuan sa Asya Minor at namuno sila doon kung kayat hindi na ang Roma ang naging sentro ng imperyo. Ang paghahati ng imperyo ay lalong nagpalaki at nagpalala sa krisis na nagaganap. Nagpatuloy ang alitan sa pagitan ng mga namumuno. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 330 AD, ginawa ni Constantine na kabisera ng imperyo ang Constantinople, kung saan natatanaw ang katubigang nag-uugnay sa Europa at Asya. Tuluyan nang tinanggap ang pagiging hati ng imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglilipat sa silangan ng kapangyarihan ay maraming ibinunga. Ang kabuhayan ng imperyo sa kanluran ay bumagsak at dahil hindi na sila makakuha ng tulong pinansyal mula sa mga mayayaman sa silangan, naging malaking suliranin ang panggastos ng hukbong sandatahan na nangangalaga laban sa paglusob ng mga tribong Aleman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung tutuusin, ang mga pagbabagong pinairal nina Diocletian at Constantine ay nagbigay ng kaayusan sa imperyo ngunit di nito tuluyang napigil ang pagbagsak ng imperyo. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pananakop ng mga Visogoth </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming dahilan kung bakit ninais ng mga Aleman na masakop ang Roma at ang kabuuan ng Italya. Sinasabing nais manirahan ng mga Aleman sa lugar na mas mainit ang klima at may lupaing angkop sa kanilang paghahayupan. Ang iba naman ay gustong makibahagi sa yaman ng Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong AD 370, ang kapatagang Danube ay nasakop ng mga Hun, isang malupit na pangkat ng mga taong lagalag mula sa gitnang Asya. Sa takot sa mga Hun, isang tribung Aleman na nakilalang Visigoth (Kanlurang Goths) ang humingi ng tulong sa Imperyong Romano. Bagamat nag-aalala pinaraan ng mga Romano ang mga ito sa Ilog Danube na ngayon ay Romania. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkalipas ng dalawang taon, napalaban na ang mga Romano sa Visigoth. Sa Labanan sa Adrianople, libu-libong sundalong Romano ang napatay ng mga Visigoth. Ito na siguro ang pinakamadugong pakikidigma ng mga Romano mula noong panahon ni Hannibal. Ang pangyayaring ito ay nagpatunay na di na kayang ipaglaban ng mga Romano ang kanilang lupain.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa patuloy na pakikipaglaban, napabayaan ng mga sundalong Romano ang pagbabantay sa hangganan ng Italya kung kayat mas maraming tribung Aleman ang nakarating sa imperyo. Isang pinunong Visigoth, si Alaric, ang humingi ng lupain sa Italya at kapangyarihang pamunuan ang sandatahang lakas ng Roma. Nang ito ay di napagbigyan, nilusob at ninakawan ng pangkat nito ang Roma noong 410. Upang makipag-ayos, pinayagan ng Roma na magtayo ng kaharian si Alaric at ang mga Visigoth sa Espanya at Gaul. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pananakop ng mga Hun </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang pangkat na nagdulot ng panganib sa imperyo ng Roma ay ang mga Hun na nagmula sa Gitnang Asya. Sa pamumuno ng kanilang hari na si Attila, nasakop nila ang mga lupain mula sa may Dagat Itim hanggang sa Ilog Rhines. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 451 nilusob nina Attila ang Gaul. Nagsanib pwersa ang mga tribong Aleman at ilang naturang sundalong Romano upang talunin ang hukbo ni Attila. Pagkatapos ng isang taon, nasakop naman ng mga Hun ang hilagang Italya subalit lumaganap ang gutom at karamdaman kung kayat napilitan silang umatras. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkamatay ni Attila noong 453, natapos ang panganib na dulot ng mga Hun, ngunit nagpatuloy pa rin ang pananakop ng mga tribung Aleman. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Paghina at Tuluyang Pagbagsak ng Imperyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 455 AD, muling ninakawan ang Roma ng isa pang tribong Aleman, ang mga Vandal na may kaharian naman sa Hilagang Aprika. Mas marami ang ninakaw na yaman ng mga Vandal sa Roma kaysa sa ninakaw ng mga Visigoth. Kinuha ng mga Romano ang serbisyo ng maraming sundalong Aleman upang makilaban sa ilan pang paglusob ng mga Vandal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong AD 476, ilan sa mga pinunong Aleman ang nag-alsa laban sa kanilang mga Romanong kumander at pinatalsik sa kapangyarihan ang emperador sa kanluran. Hinirang nila si Odoacer, isang Aleman, bilang bagong hari ng Italya. Dahil si Odoacer ay isang Aleman, na naging kapalit ng isang taal na pinunong Romano, ang pangyayaring ito ay tinatawag na pagwawakas ng Imperyong Romano sa kanluran. Nagpatuloy ang ilang tradisyon at kulturang Romano sa kanlurang Imperyo, ngnit ito ay pinamunuan na na mga haring Aleman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 493, napatay si Odoacer ni Theodoric, isang haring Ostrogoth (East Goth). Naibalik ni Theodoric ang kapayapaan at kasaganaan sa Italya. Nanungkulan siya hanggang 526 AD at nakuha niya ang suporta ng Imperyong Romano sa Silangan, na di kasamang bumagsak ng imperyo sa kanluran. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang imperyong Romano sa silangan ay kinilala sa kasaysayan bilang Imperyong Byzantine. Ang tuluyang pagbagsak ng imperyong Romano ay hindi biglaan, ito ay untiunting naganap. Maraming debate na ang isinagawa tungkol sa tunay na dahilan nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marahil ang pananakop ay isang dahilan ngunit mas maraming panloob na kadahilanan na lubhang nagpahina sa imperyo tulad ng: a) paghina ng sandatahang lakas ng Roma, b) pagliit ng populasyon (mula 70 M noong panahon ng Pax Romana ay naging 50 M na lamang noong ika-4 na siglo), c) mapaniil na pamahalaan, d) paghihirap sa mga lungsod at mga lupang sakahan, e) di-umuunlad na ekonomiya, at f) kawalan ng kompiyansa ng mga mamamayan sa pamahalaan at sa pamunuan nito. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Paglaganap ng Bagong Relihiyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago pa man humina ang imperyong Romano, marami sa mga Romano ang nagbago sa kanilang paganong paniniwala. Sila ay nahikayat ng mga aral ni Hesus na pinagsimulan ng relihiyong Kristiyanismo. Pagbagsak ng imperyo, ang Kristiyanismo na ang pinaniwalaang relihiyon ng mga Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon nina Augustus at Tiberius nabuhay at kinilala si Hesus ng Nazareth. Ang mga aral ni Hesus ay karaniwang nasa parabula o mga maikling kwento na may aral. Ang katanyagan ni Hesus ay nakarating hanggang Palestina at maraming naniwala na siya ang mesiyas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit ito ay nagdulot ng ligalig sa mga pinuno ng mga Hudyo at sa mga pinunong Romano. Naniwala ang mga Romano na kahit na sinong nagdudulot ng ligalig sa publiko ay isang malaking banta sa kanilang kapangyarihan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng AD 30 si Hesus ay ipinako sa krus sa labas ng Herusalem. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkamatay ni Hesus, ang mga disipulo niya ay nagpahayag ng kaniyang muling pagkabuhay at nagsimulang magpahayag tungkol sa kanya bilang Anak ng Diyos at ang tunay na daan sa kaluwalhatian. Ang mga mensaheng ito ay tinanggap ng mga Hudyo at di Hudyo sa mga Helenikong lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga taong ito ay kinilala bilang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kristiyano</font><font face="Verdana" style="font-size: 13pt" color="#333333">, buhat sa salitang Kristo at nagtayo ng mga samahang tinatawag na simbahan para sa kanilang pananampalataya, pagkakapatiran, at pag-aaral. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga disipulo ang nagpalaganap din ng relihiyon sa mga lupain ng mga Romano. Ito ay pinamunuan ni Peter, na pinaniniwalaang nagtungo sa Roma at nagtatag ng simbahan doon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami pang simbahan ang itinatag sa Ehipto, Asya Minor, Gresya at nang lumaon ay sa Gaul at Espanya. Para sa mga Kristiyano, iisa lamang ang Diyos na naglalang sa sangkatauhan at dapat sampalatayahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nila kinikilala ang mga emperador bilang diyos o ang mga paganong diyos at diyosa. Hindi sila sang-ayon sa sandatahan, at hayagan din nilang tinutuligsa ang mga pagdiriwang at palarong Romano. Hindi ito nagustuhan ng mga Romano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng CE 64 isang sunog ang naganap sa Roma na isinisi ni Emperador Nero sa mga Kristiyano. Sa kanya unang nagsimula ang pag-uusig (persecution) ng mga Kristiyano. Bagamat di ito lubos na lumaganap, ang mga Kristiyano ay inalisan ng ari-arian, ikinulong, pinatay o pinakain sa mga mababangis na hayop. Lahat ng ito ay nabigong pigilan ang lumalaganap na relihiyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kabayanihang ipinakita ng mga taong handang mamatay alang-alang sa pananampalataya ay lubos na nakahikayat sa maraming Romano upang maging Kristiyano na rin. Ang mga pananakop at ligalig noong ika-3 siglo CE ay nagpalago pang lalo sa Kristiyanismo. Ang pag-uusig ay nagwakas at ang Kristiyanismo ay naging isa sa mga pangunahing relihiyon ng Imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong CE 312, si Constantine, isang Romanong emperador, ay nagbagong loob at naging kauna-unahang Kristiyanong Emperador. Ayon sa alamat, upang maibalik ang kadakilaan ng Roma, sinuportahan niya ang Kristiyanismo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing noong isang labanan, nakakita siya ng krus na nagliliyab sa apoy na nasa kalangitan at may mga salitang Latin na nakasulat , &quot;in Hoc Signo Vinces&quot; (o 'sa palatandaang ito ikaw ay makakapanakop') sa ilalim nito. Noong manalo siya sa labanan naniwala siya na ito ay dahilan sa Diyos ng mga Kristiyano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong AD 313 inilabas niya ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Edict of Milan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nagbigay ng kalayaan sa relihiyon at ginawang legal ang Kristiyanismo. Ito ang naging simula ng paglaganap ng Kristiyanismo.&nbsp; Nagkaroon ng mga simbahan sa Roma at Jerusalem, nagpatayo siya ng mga simbahan na katulad ng mga Basilika sa Roma na may parihabang bulwagan at mahahabang daanan sa tabi. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 380 Ad ipinahayag ni Emperador Theodosius na illegal ang pagsamba sa mga diyos-diyosan at ginawang opisyal na relihiyon ng Imperyo ang Kristiyanismo. Alam ng mga Kristiyano na ang malinaw na mga aral at maayos na pamunuan ay napakahalaga kung kaya't binigyang diin nila ang mga ito na siya ring sinasabing dahilan kung bakit naalis nila ang sistema ng pag-uusig at nalutas ang iba pang suliraning panloob. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming aklat ang naisulat na labis na nakaimpluwensya sa mga Kristiyanong mag-aaral. Ipinapaliwanag sa mga aklat na ito ang turo ng Kristiyanismo at ito ay sinusulat ng mga iskolar na kinilala bilang Ama ng Simbahan. Isa na rito ay si Augustine (354-330). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinilang sa Hilagang Aprika at nag-aral ng literaturang Latin at pilosopiyang Griyego sa Carthage bago siya naging Kristiyano. Ang aklat niyang City of God ang kauna-unahang aklat sa kasaysayan ng sangkatauhan sa pananaw ng mga Kristiyano. Ang tala ng kanyang buhay at pagbabagong loob niya bilang Kristiyano ay nasa Confession, isa sa pinakadakilang aklat ng mga talambuhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga ideya nina St. Paul at St. Augustine ay nakatulong ng lubos upang lumaganap ang Kristiyanismo. Ganun din naman ang marubdob na pananampalataya ng mga Kristiyano. Sa loob lamang ng tatlong siglo, ang Kristiyanismo na ang relihiyon sa kabuuan ng lupain ng mga Romano.</font></td>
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