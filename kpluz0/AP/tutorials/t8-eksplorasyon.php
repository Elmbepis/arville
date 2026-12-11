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
<title>Ang Panahon ng Eksplorasyon - Araling Panlipunan sa KPluz.com</title>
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
										Ang Panahon ng Eksplorasyon</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Salik na Naglunsad 
														ng</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Panahon ng Eksplorasyon</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paghahanap ng 'Spices' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula noong ika-13 siglo ay naging depende na ang Europa sa mga 'spices' na 
																							matatagpuan sa Asya lalong lalo na sa India. Ang mga 'spices' ay ginagamit nila bilang 
																							pampalasa sa kanilang mga pagkain at upang mapreserba ang mga karne. Ginagamit 
																							din nila ito para sa kanilang mga pabango, kosmetiks at medisina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilan sa mga 'spices' na may malaking 'demand' para sa mga Europeo ay ang paminta, cinnamon, at 
																							nutmeg. 
																							Ang kalakalan ng 'spices' sa Europa at Asya ay kontrolado ng mga Muslim at ng 
																							mga taga-Venice, Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mangangalakal na Tsino at Indian ay nagbibili ng mga 'spices' sa mga mangangalakal na Arabe na siyang nagdadala ng mga panindang 
																							ito sa mga mangangalakal na taga-Venice. Malaking kita ang inaakyat ng ganitong uri 
																							ng kalakalan sa mga mangangalakal na Arabe at Venetian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa pagmomonopolyo ng mga Muslim at mga taga-Venice 
																							sa pakikipagkalakalan sa Asya ay naghangad ang mga Europeong tuwiran na ring makipagkalakalan sa Asya upang makamtan ang mga 'spices' na kailangan nila. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagsulong ng Teknolohiya</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at Kaalaman sa Eksplorasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangangalakal sa mga ruta sa kalupaan ay di na tiyak na ligtas dahil sa mga pananambang na ginagawa 
																							ng mga Mongol kaya mas minabuti ng mga Europeong gamitin ang katubigan sa paglalakbay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglalakbay sa karagatan ay nangangailangan ng kaalaman at kasanayan ukol sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">nabigasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at paggamit ng mga 'accurate' na mapa at mga sasakyang pandagat na 
																							makatatagal at kayang maglakbay nang mahabang panahon sa karagatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga 
																							sinaunang manlalakbay ay gumagamit ng mga palatandaan upang matantiya ang 
																							kanilang kinalalagyan. Nang lumaon ay ginamit ng mga manlalakbay ang paggalaw ng 
																							mga bituin sa kalawakan at ng araw upang malaman kung saang direksiyon sila 
																							patungo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'hourglass' naman ang ginagamit nila upang malaman ang tagal ng 
																							kanilang paglalakbay. Ang paggamit ng ganitong uri ng pagkalkula ay masasabing hindi 
																							pa rin eksakto. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang gumamit ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'compass'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> para sa pagtukoy ng heyograpikal na 
																							direksiyon ay ang mga Tsino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong taong 1100 ay naging malaking tulong sa mga manlalakbay ang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'astrolabe'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Napahusay ito ng mga Arabe at nagamit upang malaman ang 'altitude' ng 
																							araw at ng iba pang mga bagay sa kalangitan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nguni't kaunti lamang sa 
																							mga pinuno ng paglalakbay ang mayroong kaalaman at tiyagang gamitin ang 
																							astrolabe. 
																							 
																							Ang mga mapa rin sa panahong iyon ay masasabing di ganon din ka-accurate 
																							para gamitin at maging basehan ng mga manlalakbay sa kanilang nabigasyon sa mga 
																							karagatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-13 siglo lamang nakagawa ng mga mahusay na mapa ang mga 
																							kartograpo gaya ng paggamit ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'coastal chart'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nagpapakita ng baybayin ng 
																							Mediterranean na akma sa tunay na larawan nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong panahon ng 'Renaissance', ang 
																							mapang ginawa ng Ehipciong astrologong si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ptolemy</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay napalathala sa Europa at 
																							naisaayos ng mga iskolar sa Byzantine at Arabe pagkalipas ng isang daang taon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							mapang ito ay nagbigay ng bagong pagtuklas at kaalaman ukol sa mukha ng mundo. 
																							Maging ang paggamit ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'grid system'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nagpapahayag ng latitud at longhitud ay 
																							natutunan din dahil sa paggamit ng mapang nabanggit. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napaunlad din ang paggawa ng mga sasakyang pandagat na maaring gamitin ng 
																							mga eksplorador at matibay sa mga malalakas na hangin na maari nitong masagupa sa 
																							paglalayag. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 1400 nang mabuo ang sasakyang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'caravel'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na mas maayos ang 
																							pagkakagawa sa mga sinaunang sasakyang pandagat. Karamihan din sa mga caravel 
																							ay may dala-dalang mga kanyon at riple para pangsanggalang sa anumang 
																							masasagupa ng isang manlalakbay. 
																							 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Hangaring Mapalaganap</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">a</font></span><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">ng Kristiyanismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lamang ang kita sa kalakalan ang naglunsad sa mga 
																							eksplorasyon ng mga taga-Europa kundi pati na rin ang kagustuhang palganapin sa mga katutubo ang relihiyong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kristiyanismo</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							Napag-alaman nilang ang relihiyong Islam ay patuloy na lumalaganap sa Asya kaya 
																							kailangan nila itong hadlangan. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagnanais na Makatuklas ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">mga Bagong Ruta at Teritoryo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang eksplorasyon ay bunga ng mga malikhaing kaisipan 
																							na naikintal ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Renaissance'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa mga Europeo na kailangan nilang lumabas sa kanilang mga lugar at 
																							tumuklas ng iba pang mga lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga eksplorasyong ito ang nagwakas sa isolasyon ng Europa at naging preparasyon nila sa pagkamkam ng mga ibang lupaing 
																							magiging bahagi ng kanilang mga teritoryo. Alam din nilang kailangan nilang tumuklas ng mga bagong ruta upang epektibong maisakatuparan ang kanilang panggagalugad.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang mga Unang Eksplorasyon</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangunguna ng Portugal </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Eksplorasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Portugal ang kauna-unahang bansang Europeo na nagkaroon ng interes sa 
																							panggagalugad sa Karagatan ng Atlantic upang makahanap ng mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">'spices'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">ginto</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sa 
																							pagitan ng mga taong 1420 hanggang 1528 ay nakapaglayag ang mga mandaragat na 
																							Portuges hanggang sa Kanlurang bahagi ng Aprika upang hanapin ang rutang 
																							katubigan patungo sa Asya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Prinsipe Henry</font><font face="Verdana" style="font-size: 13pt" color="#333333">, anak ng Haring Juan ng Portugal, ang naging pangunahing 
																							tagapagtaguyod ng mga nabigasyon sa pamamagitan ng pag-aanyaya ng mga 
																							mahuhusay na mandaragat, taga-gawa ng mapa, matematisyan at astrologo na magaaral 
																							ng siyensiya ng nabigasyon sa bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ang naging patron ng mga 
																							manlalakbay kaya ikinabit sa kanyang pangalan ang katawagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Ang Nabigador'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang kanyang mga itinaguyod na paglalakbay ay nakarating sa Azores, Isla ng Madeira at 
																							sa mga isla ng Cape Verde. 
																							 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 1487, natagpuan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bartholomeu Dias</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang pinakatimugang bahagi 
																							ng Aprika na naging kilala sa katawagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Cape of Good Hope'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang paglalakbay ni Dias 
																							ay nagpakilala na maaring makarating sa Silangang Asya sa pamamagitan ng pag-ikot 
																							sa Aprika.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantalang noong 1497 ay apat na sasakyang pandagat ang naglakbay na 
																							pinamumunuan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Vasco da Gama</font><font face="Verdana" style="font-size: 13pt" color="#333333"> mula Portugal hanggang sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">India</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang nasabing 
																							ekspedisyon ay umikot sa Cape of Good Hope, tumigil sa ilang mga trade post sa 
																							Aprika upang makipagkalakalan at nakarating matapos ang 10 buwan sa Calicut, India.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito natagpuan ni Da Gama ang mga Hindu at Muslim na nakikipagkalakalan ng mga 
																							mahuhusay na seda, porselana at panlasa na pangunahing kailangan ng mga Portuges 
																							sa kanilang bansa. Hinimok niya ang mga Asyanong mangangalakal na magkaroon ng 
																							direktong pakikipagkalakalan sa kanila nguni't di siya gaanong nagtagumpay dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa bansang Portugal ay kinilala siyang isang bayani at dahil sa kanya ay nalaman ng mga 
																							Portuges ang yaman na mayroon sa Silangan at ganoon din ang maunlad na kalakalan. 
																							 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paghahangad ng Espanya ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kayamanan mula sa Silangan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpapakasal nina Haring Ferdinand V ng Aragon at Reyna Isabella I ng Castille 
																							noong ika-1400 na siglo ay naging daan upang ang Espanya ay maghangad din ng 
																							mga kayamanan sa Silangan. Ang pinagsanib na lakas ng kanilang kaharian ay naging 
																							dahilan sa pagpapadala nila ng mga ekspedisyon sa Silangan na ang una ay 
																							pinamunuan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Christopher Columbus</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang Italyanong nabigador. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1492 ay 
																							tinulungan siya ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Reyna Isabella</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na ilunsad ang kanyang unang ekspedisyong may adhikaing makarating sa India gamit ang daanang pakanluran ng Karagatang Atlantiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang ekspedisyon ay nakaranas ng maraming 
																							paghihirap gaya ng walang katiyakang mararating nila ang Silangan, ang matinding pagod 
																							at gutom, at ang haba ng panahon na kanilang inilagi sa 
																							katubigan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nguni't naabot niya ang mga isla ng Bahamas na sa kanyang pagkakaakala 
																							ay ang India dahil ang kulay ng mga taong naninirahan dito ay gaya ng kulay ng mga taga-India. Dahil dito, tinawag niya ang mga itong 'Indians'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatlong buwan pa ang inilagi nila sa 
																							kanilang paglalakbay hanggang maabot nila ang Hispaniola (sa kasalukuyan ay ang 
																							mga bansa ng Haiti at Dominican Republic) at ang Cuba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami siyang natagpuang 
																							ginto dito na makasasapat na sa pangangailangan ng Espanya nguni't sa tingin niya ay 
																							di pa rin niya tunay na narating ang mga kilalang sibilisasyon sa Asya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagbalik niya sa Espanya ay pinagbunyi siya sa resulta ng kanyang ekspedisyon 
																							at binigyan ng titulong Admiral of the Ocean Sea, Viceroy, at Gobernador ng mga islang 
																							kanyang natagpuan sa Indies. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatlong ekspedisyon pa ang kanyang pinamunuan bago 
																							siya mamatay noong 1506 at narating niya ang mga isla sa Carribean at sa Timog 
																							Amerika nguni't di pa rin siya tagumpay sa paghahanap ng bagong ruta patungo sa 
																							Silangan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masusuri natin sa pangyayaring ito na ang kakulangan sa mga makabagong 
																							gamit para sa gagawing paglalakbay gaya ng mapa ay di pa maunlad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1507, 
																							isang Italyanong nabigador, si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Amerigo Vespucci</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang nagpaliwanag na si Columbus ay 
																							nakatagpo ng Bagong Mundo. Ang lugar na ito nang lumaon ay isinunod sa pangalan 
																							niya kaya nakilala ito bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Amerika'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naitala sa mapa ng Europa kasama ang iba 
																							pang mga bagong diskubre na mga isla. 
																							 
																							Dahil sa lumalalang paligsahan ng pagpapadala ng mga ekspedisyon ng Portugal at 
																							Espanya ay humingi sila ng tulong sa Papa sa Roma upang mamagitan sa kanilang 
																							mga paglalabanan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kasunduan sa Tordesillas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1493 ay gumuhit ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'line of demarcation'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang Papa. Ito ay isang kathang-isip na linyang naghahati sa gitna ng Atlantiko na nagmumula sa Hilagang Pola hanggang sa 
																							Timog na Pola. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Papa, lahat ng mga matatagpuang kalupaan at katubigan sa kanlurang bahagi ng linya ay para sa Espanya. Lahat naman ng teritoryo sa silangang bahagi ng 
																							linya ay para sa Portugal. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naisip ng mga Portuges na lugi sila sa naging hatian 
																							kaya nagpetisyon silang baguhin ang kinalalagyan ng naunang linya. Nakikita nila na baka lumawak ang panggagalugad ng Espanya sa kanluran 
																							at maaring maapektuhan ang kanilang mga kalakalan sa Silangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan 
																							ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kasunduan sa Tordesillas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 1494 ay nagkasundo sila na ang 'line of 
																							demarcation' ay baguhin at ilayo pakanluran. Ipinakikita rito na noong panahon iyon 
																							ay pinaghatian ng lubusan ng Portugal at Espanya ang bahagi ng mundo na di pa 
																							nararating ng mga taga-Europa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Ekspedisyon ni Magellan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1519 ay nagpasimula ang ekspedisyon ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ferdinand Magellan</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang 
																							Portuges na kawal na ang nagpondo ng kanyang paglalakbay ay ang Espanya. Sa 
																							ilalim ng watawat ng Espanya ay nais niyang ipagpatuloy ang paghahanap ng rutang pakanluran upang makapunta sa Silangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natagpuan niya ang silangang baybayin ng Timog 
																							Amerika o ang bansang Brazil sa kasalukuyan. Dito ay may nadiskubre siyang isang kipot o makitid na daanang tubig na kilala ngayon sa tawag na</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Strait of Magellan'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Naging mahalaga ang kipot na ito dahil magagamit ito upang makatawid ng Timog Amerika mula Karagatang Atlantiko papuntang Karagatang Pasipiko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang matawid nina Magellan ang Karagatang Pasipiko ay napadpad sila sa Pilipinas. Sa haba ng kanilang paglalayag ay nakaranas ang ekspedisyon ng matinding pagkagutom, labis na pagkauhaw, at mga maliliit na pag-aalsa 
																							sa mga miyembro nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nguni't ang lahat ng hirap na 
																							ito'y napawi nang makakuha sila ng mga kayamanang ginto, 
																							mga pampalasa o 'spices', at pagkakataong gawing mga Katoliko ang maraming mga katutubo sa lugar na ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang nasabi ring 
																							ekspedisyon ang nagpakitang maaaring ikutin ang mundo. Ang barkong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Victoria</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na bahagi ng ekspedisyon ni Magellan, ang unang sasakyang nakagawa ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'circumnavigation'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o pag-ikot sa mundo. Sayang nga lang at hindi na kasama si Magellan sa pagbabalik nito sa Espanya dahil napatay siya ng isang katutubong Cebuanong nagngangalang 'Lapu-lapu'.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinama ng ekspedisyong ito ang maling lumang kaalaman ng 
																							mga taga-Europa na ang mundo ay patag. Ito rin ang naging daan upang maitala sa mapa ng Europa ang iba pang 
																							mga kalupaan sa Silangan at lalong nagpakilala ng yamang matatagpuan sa Silangan. </font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											</div>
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