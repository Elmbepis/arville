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
<title>Paghadlang ng mgaAmerikano sa Nasyonalismong Pilipino - Araling 
Panlipunan sa KPluz.com</title>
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
										Paghadlang ng mga Amerikano</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										sa 
										Nasyonalismong Pilipino</font></span></p>
										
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang mga Komisyon ng 
														Pilipinas</font></b></font><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Unang Komisyon ng Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-20 ng Enero, 1899, binuo ni Pangulong McKinley ng Estados 
																							Unidos ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Unang Komisyon sa Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'First Philippine Commission' na pinangunahan ni Dr. Jacob Schurman, 
																							pangulo ng Pamantasang Cornell, kasama sina Admiral George Dewey at Heneral 
																							Elwell Otis.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pangunahing adhikain ng Komisyong ito na imbestigahan ang kondisyon 
																							ng kapuluang Pilipinas at magbigay ng mga rekomendasyon ukol dito. Sa kanilang 
																							ginawang pag-uulat, binigyang halaga ng mga Komisyoner ang aspirasyon ng mga Pilipino sa kanilang paghahangad na magkaroon ng Kalayaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit batay sa 
																							kanilang pagsusuri ang mga Pilipino'y di pa handa diumano para sa aspirasyong ito. 
																							Inirekomenda ng Komisyon ang mga sumusunod:  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagtatatag ng isang pamahalaang sibilyan sa lalong madaling panahon,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagkakaroon ng isang 
																							lehislaturang bicameral,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagsasarili ng pamahalaang panlalawigan at pamahalaang 
																							lokal, at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagkakaroon ng isang pampublikong sistema ng edukasyon. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pangalawang Komisyon ng Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, noong ika-16 ng Marso, 1900, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ikalawang Komisyon ng Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'Second Philippine Commission' sa ilalim 
																							ng pamumuno ni William Howard Taft, naging unang Heneral Sibilyan sa Pilipinas, 
																							ay nabigyan ng kapangyarihang pang-lehislatura at limitadong pang-ehekutibo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagitan ng Setyembre 1900 at Agosto 1902, ang Komisyon ay naglathala ng 499 na 
																							batas. Nagtatag din ito ng sistemang panghukuman kabilang na ang pabubuo ng 
																							Korte Suprema at isang legal na koda na papalit sa mga ordinansang nabuo noong 
																							panahon ng pananakop ng mga Kastila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Serbisyo Sibil ay sumunod na naitatag. 
																							Samantala, ang Koda Pang-Municipal nang 1901 ay nagpahayag ng pagkakaroon 
																							ng mga popular na mahahalal na pangulo, pangalawang pangulo at konsehal na 
																							bubuo ng mga pang-munisipal na kinatawan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga nahalal na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kinatawan 
																							Pang-Munisipal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay naging responsable at nanagutan sa pangonogolekta ng buwis, 
																							pangangasiwa ng mga kagamitan ng munisipyo, at pagsasagawa ng mga proyekto 
																							sa konstruksyon. Sila ay naghalal din mula sa kanilang pangkat ng mga kinatawan 
																							ng pang-lalawigang gobernador. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Hulyo, 1901, binuo ang Konstabularya ng 
																							Pilipinas. Ito ay isang pambansang puwersa ng mga pulis na mangangasiwa sa 
																							pagkontrol ng mga tumututol sa patakarang pinatutupad ng mga mananakop, 
																							kasama na ang pagsugpo sa mga kilusang lumalaban sa mga Amerikano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang lumaon, nang mawala ang mga militar ng Estados Unidos ay naging responsibilidad 
																							din ng Konstabularya ng Pilipinas ang pagsugpo sa mga gawain ng mga gerilya. Sa 
																							punto de bista ng mga Amerikano, ang mga gerilya ay mga bandido.</font></td>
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
														Mga Unang Patakarang</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kolonyal ng mga 
														Amerikano</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Makataong Asimilasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Makataong Asimilasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o  
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Benevolent Assimilation' 
																							</font><font face="Verdana" style="font-size: 13pt" color="#333333">ay isang patakarang ipinatupad ng mga Amerikano sa simula ng kanilang pamamahala sa Pilipinas. Ito ang patakaran kung saan bibigyang halaga raw ng mga Amerikano ang kalayaan at mga karapatan ng mga Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing layunin 
																							ng patakarang ito ay makuha ang loob at tiwala ng mga Pilipino upang mapasunod ang mga ito sa kanilang mga bagong patakaran. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Disyembre 23, 1900, naitatag sa Pilipinas ang Partido Federal upang 
																							payapain ang mga Pilipinong patuloy na nakikipaglaban sa mga Amerikano. 
																							Iminungkahi rin na sa halip na gawing kolonya ang Pilipinas ay ituring ito bilang isang 
																							estado ng Estados Unidos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming Pilipino, kabilang si Apolinario Mabini at ang mga 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Irreconcilables'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, 
																							ang hindi naniwala sa katapatan ng pakikipagkaibigan ng mga Amerikano.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							damdaming ito ay umusbong nang ipinasa sa Kongreso ng Amerika ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Teller 
																							Resolution'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kung saan ipinahayag ng mga Amerikano ang kanilang interes sa 
																							pagbibigay ng soberenidad, hurisdiksyon, at awtonomya sa Cuba. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Walang ginawang kaparehong pagpapahayag para sa Pilipinas. Kung susuriin, dahil sa kalayuan ng Pilipinas sa Amerika, ay 
																							dapat na binigyan na rin ito ng liberasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa halip, kahit maraming pagtutol ang 
																							ginawa ng mga Pilipino, ang mga Amerikano sa 
																							Pilipinas ay nagpatupad ng mga patakarang sumikil sa diwa ng nasyonalismong 
																							Pilipino. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Batas Sedisyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga patakarang mapanikil na ipinatupad ng mga Amerikano ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Batas Sedisyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na ipinasa noong Nobyembre 4, 1901. Nagbibigay ng kaparusahang kamatayan at panghabang-buhay na 
																							pagkakabilanggo sa mga taong nagpapahayag ng paglaban at pagpuna sa 
																							pamamahala at pangangasiwa ng mga Amerikano ang batas na ito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naglalayon ito 
																							ng tunay na pagsikil sa pagpapahayag ng mga Pilipino sa lahat ng larangan kahit na 
																							sa teatro. Ilan sa mga naging biktima at nabilanggo sa ilalim ng patakarang ito ay 
																							ang mga makabayang artista sa iba't ibang sining.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay sina:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Aurelio Tolentino, 
																							kilalang manunulat sa literatura at naging sikat sa kanyang pagsulat ng dulang 'Kahapon, Ngayon at Bukas',</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Juan Abad, isang manunulat at kilala sa kanyang 
																							sinulat na dulang 'Tanikalang Ginto', at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. si Juan Matapang Cruz na nagsulat ng dulang 'Hindi Ako Patay'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga akdang nabanggit ay nagpapakita ng simbolikong 
																							paglalarawan ng mga karanasan at pakikipagtunggali ng mga Pilipino upang 
																							makamit ang kalayaan. Tinuligsa rin sa mga akdang ito ang mga patakarang 
																							ipinatutupad ng mga Amerikano bagamat patago lamang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga pahayagang nasyonalistiko ang naipalimbag din gaya ng El Nuevo 
																							na itinatag ni Sergio Osmena ng Cebu at ang El Renacimiento na itinatag naman ni 
																							Rafael Palma. Ang pahayagang El Renacimiento ay naging popular sa mga Pilipino 
																							dahil ito'y naglathala ng mga hinggil ukol sa pakikibaka sa katiwalian ng 
																							pamahalaang Amerikano kabilang na ang mga Pilipinong ilustrado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, 
																							sinamahan ng kasong libelo ang may-ari ng pahayagan na si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Martin Ocampo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at ang 
																							editor na si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Teodoro M. Kalaw</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ikinulong at pinagmulta sila ng 60,000 Php ni Dean 
																							Worcester, isang Amerikanong tutol sa pagbibigay ng kalayaan sa Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							pangyayaring ito ay naging makabuluhan sa larangan ng pamamahayag sapagka't 
																							ipinakita ng mga Pilipino ang kanilang paninindigan at pagmamahal sa kalayaan. 
																							Lalong sumidhi ang pagnanais ng mga Pilipino na ipagpatuloy ang kanilang layunin 
																							tungo sa pagsasarili.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Batas sa Brigansiya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy na dumami ang bilang ng mga Pilipinong tumutol sa pamamalakad 
																							ng mga Amerikano. Bunga nito, panibagong batas ang ipinatupad ng mga 
																							mananakop. Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Batas sa Brigansiya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Brigandage Act'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng 1902 ay nagpalaganap ng katawagang 'bandido' o 
																							'ladrones' (magnanakaw) sa mga Pilipinong Rebolusyonaryo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinahayag ni Henry T. 
																							Allen, Puno ng Konstabularya ng Pilipinas na ang mga Rebolusyonaryo ay tunay na 
																							nagnanais lamang na maghasik ng kaguluhan, at hindi upang magtatag ng 
																							kalayaan. Kaya't dinarakip ang sinumang mapaghinalaan. Pinagbintangan din sila 
																							ng pagtatatag ng isang pamahalaang may Saligang-Batas at naghahangad ng kanikanilang 
																							pangsariling pamahalaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ulat ni Heneral Adna Chafee na naglahad ng 
																							naging operasyon ni Heneral Franklin Bell sa Batangas, sinabi niya na ang grupo ng 
																							mga gerilya sa lalawigan ay lalong lumakas dahil sa tulong ng mga naninirahan 
																							doon, kaya't naging mahirap ang kanilang operasyon sa pagdakip sa mga salarin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa naging tunay na biktima ng Batas sa Brigansiya sa pasimulang 
																							pagpapatupad nito noong Nobyembre 12, 1902 ay si 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Macario Sakay</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ikinulong at 
																							binitay ng mga Amerikano si Sakay sa dahilang siya'y kabilang sa mga bandido o 
																							rebeldeng Pilipino.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Macario Sakay ay dating kasapi ng Katipunan at nakasama sa mga 
																							pakikipaglaban nina Andres Bonifacio at Emilio Jacinto sa mga bulubundukin ng 
																							Morong, Rizal. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag si Macario Sakay ng Republika ng Katagalugan sa mga 
																							kabundukan sa Timog Luzon noong 1902. Siya ang humawak ng puwesto sa pagkapangulo 
																							at tinawag na Generalisimo. Noong Abril, 1904 ay nagpalabas siya ng mga 
																							kasulatan na nagsasabing ang mga Pilipino ay may mahalagang tungkulin: ang 
																							ipagtanggol ang kalayaan ng Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binigyan niya ng diin na ang kasapi sa 
																							Republika ng Katagalugan ay mga Rebolusyonaryo na may binuong sariling 
																							Saligang-Batas, pamahalaan, at watawat. Ipinaliwanag din niya, sa pamamagitan ng 
																							mga manipesto na sila'y di mga bandido na gaya ng bintang ng mga Amerikano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binitay siya sa salang sedisyon upang ipakita ng mga Amerikano ang marahas na 
																							kasasapitan ng mga Pilipinong nais magsarili. Ito'y bahagi ng kanilang pamamaraan 
																							sa pananakop at pagsikil sa Nasyonalismong Pilipino. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Batas Rekonsentrasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Batas Rekonsentrasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay pinagtibay ng Komisyon ng 
																							Pilipinas noong Hunyo 1, 1903. Ang batas na ito'y nagbigay ng awtoridad sa 
																							Gobernador Heneral na Amerikano na bigyan ng kapangyarihan ang mga 
																							gobernador sa mga lalawigan upang irekonsentra o ilipat ang mga residente ng mga 
																							bayan at lalawigang pinaniniwalaang pinamumugaran ng mga rebelde o ladrones 
																							(magnanakaw) sa mga poblacion o mas malaking bayan ng munisipyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito'y 
																							pinagtibay nang malaman ng mga pinunong Amerikano mula sa mga ulat ng 
																							Konstabularya ng Pilipinas na ang malaking bilang ng mga mamamayan sa mga 
																							lalawigan ay patuloy na tumutulong sa mga Pilipinong Rebolusyonaryo o rebelde. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Rekonstrasyon ay naging isang mabisang pamamaraan ng mga 
																							Amerikano upang dakpin ang mga rebeldeng pinuno at ilayo sila sa simpatiya at 
																							tulong ng mga mamamayang Pilipino.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Batas Ukol sa Watawat ng 1907</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pa sa mga pamamaraang ginamit ng mga 
																							Amerikano upang sikilin ang Nasyonalismong 
																							Pilipino ay ang pagpasa ng Batas 1696 noong 
																							1907. Ito ay nauukol sa pagbabawal ng 
																							pagdidispley o pagwawagayway ng watawat ng 
																							Pilipinas, at anumang simbolo, banner at mga 
																							kagamitan na nagpapahayag ng pagtutol sa 
																							pamamalakad ng mga Amerikano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paniniwala ng 
																							mga Amerikano ang kanilang watawat ay di 
																							gaanong pinahahalagahan ng mga Pilipino at 
																							bagkus ay nais nilang gamitin ang watawat ng 
																							Pilipinas gaya ng palagiang ginagawang pagdidispley ng Partido Nacionalista ng 
																							watawat ng Katipunan ng sila'y manalo sa eleksyon ng 1907.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang batas na ito ay 
																							ipinatupad sa mahabang panahon hanggang sa magkaroon ng pag-amenda noong 
																							taong 1919. Nagbago ang sa kaisipan ng mga Amerikano at pinayagang gamitin ng 
																							mga Pilipino ang ating sariling watawat sa anumang okasyon.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagbabawal sa Pagtatatag ng mga Nasyonalistikong Partido Politikal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy na ipinagbawal ng awtoritaryanismong Amerikano ang pagtatatag ng mga nasyonalistikong partido politikal, na naghahangad ng kalayaan. Malaki ang pagtutol ng mga Pilipino sa kautusang sapagkat mawawalan sila ng karapatang pampulitika. Minabuti ng mga Pilipino na baguhin ang kanilang mga platapormang pang-kalayaan. Isinulong nila ang awtonomiya o pagsasarili. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga Partidong Pulitikal na ito ay ang Partido Nacionalista na itinatag ni Pascual Poblete noong Agosto 1901 (Iba ito sa Partidong Nacionalista noong 1907). Nilayon ng partidong ito ang pagkakaroon ng sariling pamahalaan at pagkakaroon ng kalayaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Partido Democrata na itinatag naman nina Jose Maria de la Vina, Leon Ma. Guerrero, Alberto Barreto at Justo Lukban ay naglayon din ng kalayaan ngunit sa pamamagitan ng mapayapang pamamaraan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Partido Federalista ay isa sa mga partidong itinatag ng mga elitista o mayayamang Pilipino na nakapag-aral. Sinasabing ang partidong ito ay pinamumunuan ng mga Pilipinong maka-Amerikano gaya nina Trinidad Pardo de Tavera, Cayetano Arellano, Florentino Torres, Felipe Buencamino, Pedro Paterno, Benito Legarda at Baldomero Roxas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nilayon ng nasabing partido na ang Pilipinas ay maging bahagi ng State of Federal Union. May dalawang bahagi ito: ang preliminary phase na kung saan ay tatanggapin ng mga Pilipino ang soberenidad ng mga Amerikano at ang constitutional phase na magbigay sa Pilipino ng pagkakataon na maging bahagi ng representasyon sa Kongreso ng Amerika at Federal Union. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit ang mga programang inilunsad ng Partido Federal ay di naging katanggap-tanggap sa mga masang Pilipino. Dahil dito, minabuti ng mga Pilipinong elitista na baguhin ang kanilang plataporma. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kanila ring hinalinhan ang pangalan ng partido bilang Partido Nacional Progresista. Isinulong nito ang layunin na magkaroon ng isang nagsasariling pamahalaan sa tulong ng mga Amerikano hanggang sa dumating ang panahon na maari nang pagkalooban ng kalayaan ang Pilipinas. 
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
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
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