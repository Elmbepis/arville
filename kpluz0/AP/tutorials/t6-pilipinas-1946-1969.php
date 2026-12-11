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
<title>Ang Pilipinas Mula 1946 Hanggang 1969 - Araling Panlipunan sa KPluz.com</title>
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
										Ang Pilipinas Mula</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										1946 Hanggang 1969</font></span></p>
										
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
																										<p style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pamamahala ni<br>MANUEL 
														A. ROXAS (1946-1948)</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanyang ginawang talumpati noong Hulyo 4, 1946, bilang pangulo ng 
																							Ikatlong Republika, binigyang diin ni Pangulong Manuel Roxas ang dalawang 
																							pangunahing layunin ng kanyang administrasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Una ay mapalaki ang 
																							produksyon at maibangong muli ang industriyang winasak ng digmaan. Ikalawa, 
																							patuloy na pagsuporta sa mga adhikain tungo sa isang mapayapang daigdig sa 
																							pamamagitan ng pakikiisa sa Estados Unidos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang pagtugon sa kanyang unang layunin na 
																							lutasin ang mga suliraning pangkabuhayan, nagpatupad si 
																							Roxas ng mga programang pang-elektripikasyon, mga 
																							pagsasanay sa mga gawaing bokasyonal, at pag-aanyaya 
																							sa mga dayuhang kapitalista gaya ng mga Amerikano na magtayo ng kanilang 
																							negosyo dito sa bansa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maka-Amerikano si Roxas. Ito ay naging malinaw sa mga Pilipino noong 
																							inihayag niya sa kanyang talumpati na dapat sumunod ang mga mamamayan sa 
																							Estados Unidos at sa adhikain nito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di nagtagal, ang Pilipinas na isa nang Republika, at ang Estados Unidos 
																							ay nagsagawa ng kasunduan. Ito ay ang Treaty of General Relations. Ayon sa 
																							kasunduan, binawi at isinuko ng Estados Unidos ang kanyang pag-aari, 
																							pangangasiwa, pananakupan at kapangyarihan sa buong kapuluan maliban 
																							lamang sa mga base militar na mananatiling tagapagtanggol ng Pilipinas at 
																							Estados Unidos.  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang hindi pa nakapagtatatag ng serbisyong diplomatiko ang 
																							Pilipinas sa ibang bansa, kakatawanin muna ng Estados Unidos ang interes ng 
																							Pilipinas sa mga bansang wala itong kinatawan. Sa kabilang dako, pumayag ang 
																							Pilipinas na akuin ang lahat ng pagkakautang ng lungsod, munisipalidad at 
																							lalawigan na umiral noong Hulyo 4, 1946.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumang-ayon din ang Pilipinas na 
																							ipagpatuloy ang lahat ng obligasyon ng Estados Unidos na nakapaloob sa 
																							kasunduan ng Paris, noong Disyembre 10, 1898. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng Kasunduang General Relations, opisyal na kinilala ng 
																							Estados Unidos ang kalayaan ng Pilipinas. Sa gitna ng pagtutol nina Luis Taruc, 
																							Claro M. Recto at Sergio Osmena, naisulong ni Roxas ang pagpapatibay sa 
																							Parity Rights noong Marso 11, 1947. Ang susog na ito ay nagbigay ng pantay na 
																							karapatan sa mga Amerikano sa paglinang sa mga likas na yaman ng bansa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang suporta kay Roxas pinagtibay naman ng kongreso ang Bell Trade Act of 
																							1946 na ipinanukala ni Kongresista Jasper Bell ng Missouri. Ito ay nagtatadhana 
																							ng pagkakaroon ng malayang kalakalan sa pagitan ng Pilipinas at Estados 
																							Unidos mula Enero 1946 hanggang Hulyo 1954. Sa ilalim ng kasunduan, ang 
																							mga taripa sa iba't ibang produktong Amerikano at Pilipino ay taunang 
																							madaragdagan ng 5 % hanggang maging 100 % pagsapit ng 1974. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod pa dito, nilagdaan din ni Pangulong Truman ang Tydings 
																							Rehabilitation of Act 1946 na nagtatadhana ng pagtanggap ng Pilipinas ng $620 
																							milyon mula sa ang Estados Unidos upang maipagawa ang mga napinsala ng 
																							digmaan at maibalik muli ang mga palingkurang-bayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng pandaigdigang krisis at kaguluhan noong 1948, 
																							naanyayahang magpahayag ng katapatan si Pangulong Roxas sa Estados 
																							Unidos sa Kelly Theater sa Clark Air Base noong Abril 15, 1948. Kinagabihan, 
																							habang si Roxas ay nagpapahinga, siya ay inatake sa puso na naging sanhi ng 
																							kanyang maagang kamatayan.</font></td>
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
														<p align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pamamahala ni<br>
														ELPIDIO QUIRINO 
														(1949-1953)</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang pangunahing layunin ang 
																							pangasiwaan ni Pangulong Quirino. Ang unang layunin ay ang 
																							pagpapanumbalik tiwala ng mga taong bayan sa 
																							pamahalaan. Sa gitna ng kawalan ng tiwala ng taong 
																							bayan sa pamahalaan dahil sa malawakang katiwalian, 
																							tinanggal niya ang mga pinuno na napatunayang 
																							nagsasamantala sa katungkulan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagpatuloy ni Quirino ang pagpapaunlad sa 
																							kabuhayan ng bansa. Nagsikap din siyang makapagbigay ng karagdagang 
																							hanapbuhay sa libu-libong mga Pilipinong walang hanapbuhay.  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ikalawang layunin ni Quirino ay maibalik ang kapayapaan at kaayusan sa bansa. Pangunahing 
																							suliraning pangkapayapaan ng bansa ay ang lumalalang pag-aalsa ng mga Huk. 
																							Ipinadala ni Quirino ang kanyang nakababatang kapatid na si Antonio Quirino 
																							upang himukin ang mga Huk na sumuko na at bumalik sa mapayapang 
																							pamumuhay.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi naging madali ang mga pangyayari dahil pinagdudahan ng 
																							mga Huk ang katapatan at sensiridad ng administrasyong Quirino. Ang suliranin 
																							sa mga Huk ay ganap na nabigyan ng kalutasan ni Ramon Magsaysay na noon 
																							ay siyang Kalihim ng Tanggulang Pambansa sa administrsyon ni Pangulong 
																							Quirino.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napasuko ni Magsaysay ang mga pinuno ng Huk at sa pamamagitan ng 
																							amnestiya, sila ay binigyan ni Quirino ng pagkakataong magbagong buhay sa 
																							Davao kung saan sila ay binigyan ng mga tirahan at lupang masasaka. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan pa sa mga nagawa ni Pangulong Quirino ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pagtatatag ng PACSA (Presidential Action Committee on Social 
																							Amelioration) na naglalayong tulungan ang mga mahihirap na pamilya lalo 
																							na sa panahon ng kalamidad. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagtatatag ng ACCFA (Agricultural Credit and Cooperative Financing 
																							Administration) upang tumulong sa mga magsasaka na maipagbili ang 
																							kanilang mga produkto. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pagtatatag ng mga bangko sa mga lalawigan upang magpautang ng 
																							puhunang salapi sa mga magsasaka. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Pagpapatibay ng batas na may kinalaman sa pagtataas ng sahod ng mga 
																							manggagawa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Pinag-ibayo ang mabuting pakikipag-ugnayan sa ibang bansa sa Asya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Paglagda ng Kasunduang Quirino-Foster na naglalayong isulong ang. 
																							Pagtutulungan ng Pilipinas at Amerika sa pagpapaunlad ng bansa . </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Amerika ay magbibigay ng salapi at tulong teknikal. Samantala, ang 
																							ambag naman ng Pilipinas naman ay ang mga manggagawa.</font></td>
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
														<p align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pamamahala ni<br>RAMON 
														MAGSAYSAY (1953-1957)</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang natatanging araw sa kasaysayan ng mga 
																							Pilipino ang naganap na inagurasyon ni Pangulong 
																							Ramon Magsaysay. Sa kauna-unahang pagkakataon 
																							ay nagsuot ng barong tagalog ang Pangulo ng 
																							Republika sa araw ng kanyang panunumpa. Maging si 
																							Carlos P. Garcia ang halal na Pangalawang Pangulo 
																							ay naka-barong tagalog din. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang pangulo, pinagtuunan ng pansin ni Pangulong Magsaysay ang mga 
																							karaniwang tao. Iminulat niya ang mga mamamayan sa kanilang kakayahan na 
																							tulungan ang kanilang isipan at sa kabutihang maidudulot ng pagkakaisa at 
																							pagtutulungan. Upang ganap na maalis ang ligalig sa mga baryo ay ipinatupad ni 
																							Magsaysay ang mga sumusunod na programa: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1) Pamamahagi o pagbibili ng mga lupaing sakahan sa mga kasamang 
																							magsasaka o sa mga walang lupang sinasala. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2) Pagbibigay ng pautang sa mga magsasaka, pagsasaayos ng mga daan 
																							at tulay, at paglalaan ng tulong teknikal upang mapalaki ang produksyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3) Malawakang pagpapaunlad ng lingkurang-bayan sa mga baryo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mga programang iyon, nabawasan ang impluwensya ng mga Huk at 
																							ng kanilang ideolohiya maka-komunismo. Nanumbalik ang paniniwala ng mga 
																							kasapi ng Huk sa mga patakarang demokratiko at  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang lalong magkaroon ng ganap na katuparan ang mga programang 
																							nabanggit, ipinasa ni Magsaysay ang Agricultural Tenancy Act noong 1954. Ito 
																							ay nagbibigay ng proteksyon sa mga magsasaka sa pamamagitan ng pagbibigay 
																							ng karapatan sa kanilang mamili ng sistemang nais nilang mamagitan sa kanila 
																							at sa may-ari ng mga lupang kanilang sinasaka.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagtibay din niya ang 
																							Agricultural Tenancy Commission at ang Court of Agrarian Relations upang 
																							mamagitan at ayusin ang mga usaping may kinalaman sa pagsasaka. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pangulong Magsaysay ay tinaguriang 'pangulo ng masa'. Ito ay sa 
																							dahilang inilapit niya ang pamahalaan sa mga karaniwang tao. Sa kabila ng 
																							malawakang pagbatikos sa kanya, binuksan niya ang Malakanyang ang mga 
																							ordinaryong tao. Inimbitahan at pinapasok sila sa Malakanyang sa takdang 
																							panahon. Pinalaganap niya ang nasyonalismo sa pamamagitan ng pagsusuot ng 
																							barong tagalog at pagsasalita ng wikang pambansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinakita rin niya ang 
																							kanyang pagmamahal at pagmamalasakit sa karaniwang tao sa pamamagitan ng 
																							pagsabay sa kanila sa pagkain, pagtulog sa mga ordinaryong papag at 
																							paglalakad nang nakabakya sa mga bukirin kasabay nila. Lagi din siyang handa 
																							sa mga nais magpakuha ng larawan na kasama siya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag din niya ang 
																							Presidential Complaints and Action Committee (PCAC) upang tumanggap ng 
																							mga karaingan ng mga ordinaryong mamamayan at maparating ito sa kanya, at 
																							mabigyan ng solusyon. Upang tugunanan ang mga pangangailangan ng mga 
																							pamayanang etniko, itinatag niya ang Commission on National Integration. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panunungkulan ni Magsaysay, idinaos ang Manila International 
																							Conference of 1954 na nagbigay daan sa pagkakatatag ng SEATO (South East 
																							Asian Treaty Organization) noong Setyembre 1954. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pangulong Magsaysay ang tinaguriang Tagapagligtas ng Demokrasya 
																							dahil sa kanyang ginawang pagtataguyod sa demokrasya at pagliligtas sa 
																							Republika sa banta ng mga Huk. Isinagawa niya ito sa pamamagitan ng pagdinig 
																							sa mga pangangailangan ng mga magsasaka, pagpapaunlad ng mga 
																							kanayunan, at pagtuturo ng mga makabagong paraan sa pagsasaka. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng kanyang mga programang isinasagawa upang maiayos ang 
																							lipunang Pilipino, naaksidente si Pangulong Magsaysay noong Marso 17, 1957. 
																							Mula sa Cebu patungong Maynila, bumagsak ang kanyang sinasakyang 
																							eroplano na naging sanhi ng kanyang maagang kamatayan. Naging maikli ngunit 
																							katangi-tangi ang apat na taon niyang panunungkulan bilang pangulo ng bansa.</font></td>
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
														<p align="center"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Pamamahala ni<br>CARLOS 
														P. GARCIA (1957-1961)</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing ang halalan noong 1957 ang 
																							pinakamarumi at pinakamaingay na halalan sa 
																							kasaysayan ng bansa sa halalang iyon nagwagi si Carlos 
																							P. Garcia bilang ika-4 na Pangulo ng Republika ng 
																							Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa halalang ito natalo ang pangalawang 
																							pangulo ni Garcia na si Speaker Jose Laurel Jr. at 
																							nagwagi ang kanyang kalabang si Diosdado Macapagal na mula sa Partido 
																							Liberal. Sa kaunaunahang pagkakataon sa kasaysayan ng bansa, ang pangulo 
																							at pangalawang pangulo ng bansa ay hindi kabilang sa isang partido sapagkat si 
																							mula sa Partido Nacionalista. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batid ni Pangulong Garcia ang lumalalang suliraning pangkabuhayan ng 
																							bansa kung kayat isinentro niya ang lahat ng programa ng kanyang 
																							administrasyon sa pagtitipid. Ito ang tinatawag na Austerity measures.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang iba 
																							pang layunin ni Garcia ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. maiangat ang kalagayang pangkabuhayan ng Pilipinas sa 
																							pamamagitan ng Filipino First Policy o Pilipino Muna,&nbsp; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. maitaguyod ang dignidad ng mga Pilipino sa pamamagitan ng 
																							pakikipag-ugnayan sa mga dayuhan hinggil sa usapin ng 
																							pagkakapantay-pantay,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. matamo ang pagkakapantay-pantay ng kabuhayan sa pamamagitan 
																							ng pagbibigay ng patas na pagpapahalaga sa agrikultura at 
																							industriya,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. maitaguyod ang katarungang panlipunan at kagalingang panlahat, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. mapigil, at kung maaari, ay mawakasan ang katiwalian sa 
																							pamahalaan.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binuhay rin ni Pangulong Garcia ang kulturang Pilipino sa pamamagitan ng pagbibigay ng mga gantimpala at parangal sa mga mahuhusay na Pilipino sa larangan ng sining, agham, at panitikan. Ang sikat na grupong Bayanihan ay kanya ipinadala sa ibang bansa upang ipakita ang iba't ibang katutubong sayaw ng mga Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat mahusay at maayos ang programa ng pangasiwaan ni Pangulong Garcia, nagpatuloy naman ang mga suliraning dala ng pagsilang ng Ikatlong Republika. Ang mga ito ay ang patuloy na pagtaas ng mga presyo ng bilihin at mga katiwalian sa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing ang mga malalapit sa Malakanyang ay biglang nagsiyaman samantalang daliang tumaas ang bilang ng mga naghihirap. Naragdagan din ang suliranin ng kapayapaan at kaayusan sa bayan. Ang mga ito ang sinasabing naging dahilan ng pagkatalo ni Pangulong Garcia sa halalan noong Nobyembre 14, 1961 laban sa kanyang pangalawang pangulo na si Diosdado Macapagal.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Pamamahala ni<br>
														DIOSDADO MACAPAGAL 
														(1961-1965)</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nilayon ng administrsyong Macapagal na ipinatupad ang mga 
																							sumusunod:  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. bigyan ng solusyon ang lumalalang suliranin ng kawalan ng 
																							hanapbuhay,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. magkaroon ng sapat na pagkain para sa mamamayan tulad ng 
																							palay at mais, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. magkaroon ng higit na pagkakakitaan para sa mga mamamayan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. mapataas ang antas na pamumuhay ng bawat mamamayang Pilipino. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama sa mga unang binigyang pansin ni 
																							Pangulong Diosdado Macapagal sa kanyang 
																							panunungkulan ang suliranin tungkol sa mga lupang 
																							sakahan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 8, 1963, pinagtibay ng kongreso 
																							and Agricultural Land Reform Code o Reporma sa Lupang 
																							Pansakahan na naglalayong mapabuti ang katayuan ng mga 
																							magsasaka. Ito ay inprubahan at ipinatupad kaagad ni 
																							Pangulong Macapagal. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pangulong Macapagal din ang naglipat ng petsa ng Araw ng Kalayaan 
																							ng bansa sa Hunyo 12 sa halip na Hulyo 4. Kung ating gugunitain, ang 
																							pagpapahayag ng pagsasarili ng Pilipinas noong Hulyo 4, 1946 ay ginawa ni 
																							Pangulong Roosevelt ng Estados Unidos na natapat naman sa kaarawan ng 
																							kalayan ng Amerika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Hunyo 12, 1898 ang petsa kung kalian ipinahayag ni 
																							Hen. Emilio Aguinaldo sa Kawit, Cavite ang kasarinlan ng mga Pilipino. Para kay 
																							Pangulong Macapagal, marapat lamang na ang Pilipino ang magdeklara ng 
																							kanilang kalayaan. Sa kasalukuyan, ang Hulyo 4 ay ipinagdiriwang bilang Araw 
																							ng Pagkakaibigan mga Pilipino at Amerikano.&nbsp; </font>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinaunlad din ni Pangulong Macapagal ang Pilipino bilang Wikang 
																							Pambansa. Ipinagpatuloy niya ang pinasimulan ni Pangulong Quezon ng 
																							Komonwelt. Ipinag-utos niya ang paggamit ng Wikang Pilipinosa mga selyo, 
																							pasaporte, alituntunin sa trapiko at mga memo at kasulatang pang-diplomatiko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng administrasyonni Pangulong Macapagal, pormal na 
																							naghain ng pag-aangkin ang Pilipinas sa Sabah. Nais 
																							ng Pilipinas na muling mapasaatin ang Sabah sa dahilang sakop ito ng teritoryo 
																							ng Pilipinas. Bukod doon, sagana sa likas na yaman ang Sabah at maraming 
																							Pilipinong Muslim ang nakatira doon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinamunuan din ni Pangulong Macapagal 
																							ang pagtatatag ng MAPHILINDO o samahan ng Malaysia, Pilipinas at Indonesia 
																							upang mapanatili ang mapayapang pag-uugnayan sa pagitan ng tatlong bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakilala ang katatagan ni Pangulong Macapagal sa 
																							paglutas iskandalong ginawa ni Harry Stonehill. Si Stonehill isang ay 
																							maimpluwensiyang mangangalakal na Amerikano na gumamit ng salapi upang 
																							makialam sa pamahalaan at mapalawak niya ang kanyang negosyo sa Pilipinas. 
																							Siya ay pinaalis at pinabalik sa Estados Unidos ni Pangulong Macapagal nang 
																							matuklasan ang mga kaganapang ito. 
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
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Sa administrasyon ni Pangulong Macapagal, tinanggal ang regulasyong 
																							kumokontrol sa palitang piso sa dolyar, o ang Decontrol Program. Para kay 
																							Pangulong Macapagal, magbibigay daan ang programang ito sa panunumbalik 
																							ng sigla ng kumpetisyon at negosyo sa Pilipinas hindi lamang sa pagitan ng mga 
																							Pilipinong negosyante kundi maging sa mga dayuhan din. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ngunit sa halip na 
																							makatulong sa krisis pang-ekonomiya ng bansa hindi nakayanan ng mga 
																							Pilipinong negosyante ang kumpetisyon. Minabuti ng maraming Pilipinong 
																							negosyante na magsara na lamang ng kanilang pagawaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Dito nagsimula ang 
																							unti-unting paghiwa ang mga industriyang Pilipino. Dahil sa nagdiskuntento ng 
																							mamamayan kay Macapagal hinggil sa mga programang pang-ekonomiya siya 
																							ay natalo sa halalan noong 1965.</font></td>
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
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
														<p align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Unang Termino ni<br>
														FERDINAND E. MARCOS 
														(1965-1969)</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pangulong Marcos ang may pinakamahabang 
																							panahon sa pagiging pangulo ng Pilipinas. Umabot siya 
																							ng dalawampung taon sa puwesto.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dalawang 
																							magkasunod na termino ang kanyang panunungkulan. Sa 
																							parehong pagkakataon, siya ay inihalal ng taong bayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanyang unang termino, sinikap ni Pangulong 
																							Marcos na mapabuti ang pananalapi ng bansa sa 
																							pamamagitan ng pinag-ibayong pangongolekta ng buwis, at pangungutang sa 
																							iba't ibang dayuhang institusyon ng pananalapi.  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Narito ang mga 
																							nagawa ni Pangulong Marcos sa unang apat na taon ng kanyang panunungkulan: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagpapatupad ng programa sa malawakang pagpapagawa ng mga 
																							imprastraktura gaya ng mga kalsada, tulay, patubig, paaralan, LRT, at 
																							iba pa. Ito ang naging dahilan kung bakit siya tinawag na Infrastructure Man, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. paghihigpit sa ilegal na pagpasok ng mga produktong dayuhan, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagtulong sa mga magsasaka upang maparami ang ani ng bigas, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagbibigay ng pahintulot sa mga Pilipino na magtungo sa China, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagpigil sa karahasan, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. pagpapalaganap ng maayos na serbisyong pangkalusugan sa mga 
																							pook rural, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. pagpupulong sa internasyonal Maynila noong Oktubre 24-26, 1966 na 
																							naglalayong mapalakas ang ugnayan ng Pilipinas sa mga dayuhang 
																							Komunistang bansa sa relihiyon, at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. pagpapadala ng mga inhinyero, doctor at mga sundalo sa Vietnam 
																							upang tulungan ang mga biktima ng digmaan at suportahan ang Estados Unidos.</font></td>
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