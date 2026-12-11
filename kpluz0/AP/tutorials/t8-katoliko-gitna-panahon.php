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
<title>Ang Simbahang Katoliko Noong Gitnang Panahon - Araling Panlipunan sa 
KPluz.com</title>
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
										Ang Simbahang Katoliko</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Noong Gitnang Panahon</font></span></p>
										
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
														Simula at Paglaganap</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Kristiy</font></b><font face="Arial"><b><font color="#800080" style="font-size: 18pt">anismo</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				&nbsp;</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Pinagmulan ng Kristyanismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kristyanismo ay sumibol bilang isang sekta sa mga Hudyo. Ang mga disipulo
																							o mga tagasunod ni Jesus ay naniwala na Siya ang hinhintay nilang Tagapagligtas o
																							Mesiah. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Jesus mismo ay isang Hudyo kaya ang mga turo ni Jesus ay ayon din sa
																							mga itinuturo ng mga Hudaismo katulad ng sumusunod: 1) ang paniniwala sa iisang
																							makapangyarihang Diyos, 2) ang paniniwala sa 'Creation' kung saan ang kinikilalang
																							unang tao ay si Adan at Eba, 3) ang pagsunod sa sampung utos ng Diyos, at 4) ang
																							paniniwala sa pagdating ng Tagapagligats o Messiah. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang banal na aklat ng mga
																							Hudyo ay siyang itinuturing na 'Old Testament' ng mga kristiyano. Sa aklat na ito ay
																							mababasa ang kasaysayan ni Abraham, ang itinuturing na 'Ama ng mga Hudyo'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							kaganapan tungkol sa pagsibol ng Hudaismo ay nagsimula kay Abraham na mula sa
																							semitikong tribo sa Mesopotamia.
																							Naparami ang tribo ni Abraham sa panahon ng apo niya na si Jacob, ngunit
																							nakaranas sila ng tag-gutom sa Palestine at napilitan silang pumunta sa Ehipto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa
																							haba ng panahon nila roon ay dumami sila at ginawang alipin ng Paraoh hanggang
																							natalaga si Moses ng kinikilala nilang diyos na si Jehovah o Yahweh na ibalik silang
																							mga Hudyo sa Palestina.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kay Moises ibinigay ng Diyos ang Sampung Utos. Sa pagbalik ng mga Hudyo sa
																							Palestine, pinangalanan nila ang lugar na Israel.
																							Ang mga Hudyo ay ilang beses napalaban sa sari-saring mananakop, tulad ng
																							Persia at Babylonia subalit nanatili silang matatag bilang mga Hudyo na may sariling
																							kultura kahit sila ay nasakop o napadpad sa iba't-ibang bahagi ng mundo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gabay ng
																							kanilang Propeta, sila ay naniwala na sila ay dindaan sa pagsubok ni Yahweh. Ang mga
																							karanasang ito ang napatibay sa kanila ng paniniwala na iisa lamang ang
																							makapangyarihang Diyos. Dito nagsimula ang monoteyismo na siyang naging pamana
																							ng lahing Hudyo sa sanlibutan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Buhay at Turo ni Jesus</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Jesus ay ipinanganak na Hudyo dahil sa ang kanyang ina na si Maria at ang
																							kinikilalang ama na si Jose ay kapwa Hudyo. Si Maria ay pinagpala ng Diyos na siyang
																							nagsilang sa Tagapagligtas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namulat si Jesus at lumaki sa turong Hudyo. Dahil sa Siya
																							ang pinaniwalaang Tagapagligtas, nangaral siya kung papaano mailigtas ng tao ang
																							sarili.
																							Ang turo ni Jesus ay napapaloob sa apat na 'gospel' nina Mateo, Marcos, Lucas
																							at Juan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itong mga turo ay napapaloob sa 'New Testament'.
																							Sa paliwanag ni Jesus, dalawa lamang ang utos ng Diyos: mahalin ang Diyos nang
																							higit sa lahat at mahalin ang kapwa tulad sa sarili.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paggawa ng mabuti sa kapwa ay binigyang diin ni Jesus sa kanyang 'Sermon on the Mount'. Dahil sa maraming naakit sa turo ni Jesus, siya ay
																							pinagbintangan ng mga Hudyo na impostor na nagpapanggap na anak ng Diyos na
																							siyang Tagapagligtas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, siya ay ipinagkanulo nila hanggang siya ay
																							maparusahan ng pagpako sa Krus. Namatay siya sa Krus, inilibing ngunit pagkatapos
																							ng tatlong araw siya ay nabuhay muli.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsilang ni Jesus ay siya nating ipinagdiriwang na Pasko at ang kanyang
																							paghihirap at pagkapako sa Krus kung saan siya ay namatay ay ginugunita natin sa
																							Mahal na Araw o Semana Santa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Paglaganap ng Kristiyanismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkabuhay o 'resurrection' ni Jesus, muli Siyang nakasama ng kanyang mga
																							apostoles o tagasunod at dito niya ipinaliwanag ang magiging gawain nila kung Siya ay
																							babalik na sa Ama. Nang Siya ay umakyat sa langit ipinangako niya sa
																							kanyang mga Apostoles na sila ay gagabayan ng Espiritu Santo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang gamit ng salitang Kristiyano ay nagsimula sa Antioch (Syria) at tumutukoy sa
																							mga disipulo ni Jesus. Ang mga unang Kristiyano sa Antioch ay mga Gentiles (mga
																							lahing hindi Hudyo). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ni Barnabas si Paul ay naging masugid na
																							disipulo ni Jesus at siyang naghikayat sa mga Gentiles na maging Kristiyano. Si
																							Barnabas at Paul ang nagpalaganap ng Kristiyanismo bilang isang pandaigdigang
																							relihiyon mula sa pagiging sekta lamang ng Hudyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mabilis ang paglaganap ng Kristiyanismo sa pamamagitan ng mga misyonero na
																							naglakbay sa bawat bansa sa Mediterranean. Lalong naging matibay ito sa panahon ni
																							Emperor Constantine nang gawin niyang relihiyon ng Estadong Roma ang Kristiyanismo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Roma ang naging sentro ng Kristiyanismo sa kanluran at malakas din ito sa
																							Byzantine. Lumaganap ito sa Britanya at Irelang sa pamamagitan ni San Agustine.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaking tulong din ang ginawa ng mga monghe lalo na sina San Basiliuo at San
																							Benedicto kung saan ang mga moansteryo ang nagsilbing sentro ng panalangin,
																							edukasyon, sining at 'enlightenment'. </font></td>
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
														<font face="Arial" size="5" color="#800080">
														Ang Kapapahan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'kapapahan'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa tungkulin, panahon, ng panunungkulan at
																							kapangyarihang pang-relihiyon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa</font><font face="Verdana" style="font-size: 13pt" color="#333333"> bilang pinuno ng Simbahang Katoliko, at pati na rin sa kanyang kapangyarihang pampulitika bilang pinuno ng estado ng Vatican.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salitang 'Pope' ay ngangangahulugang 'ama' na nagmula sa salitang Latin
																							na 'Papa'. Noong unang panahon itinuturing ng mga kristyano ang 'Papa' bilang ama
																							ng mga kristyano, na siya pa ring tawag sa kanya sa kasalukuyang panahon.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">San Pedro: Unang Obispo ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Roma at Unang Papa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago umakyat sa langit si Jesus tatlumpong araw mula sa kanyang pagkabuhay o 'resurrection' ay inihabilin niya kay Apostol Simeon ang pagtatag ng simbahan nang sabihin
																							niya ito sa kanya: &quot;Ikaw si Pedro at sa batong ito Ako magtatatag ng simbahan.&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangalang 'Pedro'
																							ay hango sa salitang Latin na 'Petrus' na ang ibig sabihin ay bato. Si Simeon ay naging si Pedro at sa kanya naatang ang pagtatatag ng Simbahan ni Jesus.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pedro ay napunta sa Roma kung saan pinalaganap niya ang Kristyanismo at naging unang Obispo ng Roma. Naranasan niya at ng iba pang naging Kristyano ang
																							pagmamalupit ng pamahalaang Romano hanggang siya ay mabitay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Magmula noong
																							unang daang taon, ang mga sumunod na Obispo ng Roma ay itinuring na pinuno ng
																							Simbahang Kristyano. Ang pagbibigay ng halaga sa kapangyarihan ng Obispo ng Roma ay
																							kinilala ng lahat ng miyembro ng Simbahang Kristyano. Bilang pinuno ng Simbahang
																							Kristyano siya ay tinawag na 'Papa'.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Salik sa Paglakas ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kapangyarihan ng Papa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Pagbagsak ng Emperyong Roma</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga barbaro mula sa Germany ang lumusob sa
																							Roma at sinira nila ang naitayong sibilisasyong Roma. Ang pagkasira ng sibilisasyong
																							ito ay itinuring na 'madilim na Panahon' (Dark Age). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa 'kadilimang' ito bumangon ang
																							Simbahang Kristyano at nahikayat ang mga barbaro na tanggapin ang relihiyong ito.
																							Ang Simbahan ang nangalaga sa materyal na pangangailangan ng tao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Matatag at mabisang organisasyon ng Simbahan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							Papa ang kataastaasang pinuno ng Simbahang Krisyano. Sumunod sa kanya ang
																							arsobispo na may kapangyarihang panrelihiyon sa mga Obispo. Sumunod nito ay ang
																							Obispo na namumuno sa bawa't Diyosesis.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Diyosesis ay binubuo ng mga bayan at
																							ang mga bayan ay pinamumunuan ng mga pari na kilala sa taguring 'Kura Paroko'.
																							Ang matatag na organisasyon ng Simbahan ay nakapagpatibay ng impluwensiya
																							ng Simbahan sa mga tao at pinuno.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Paglilingkod ng mga monghe</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga monghe ay
																							madaling nakahikayat ng mga barbaro sa Kristyanismo. Sila rin ang nagliwanag ng
																							kaisipan ng tao sa pamamagitan ng pagtatag ng paaralan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ay nagtayo nga mga
																							ospital at tinulungan ang mga may sakit. Pinaunlad din nila ang sakahan. Sa ginawa
																							nilang ito, pinahanga nila ang mga tao at naakit sila sa Kristyanismo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Magandang uri ng pamumuno ng simbahan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming Papa ang nagpakita ng kagalingan at katatagan ng paninindigan bilang
																							pinuno. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Natatanging Papa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng Gitnang Panahon&nbsp;&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Leo the Great</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nagbigay diin sa Petrini Doctrini na ang Obispo ng Roma ang tunay na pinuno ng Kristyanismo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Gregory I</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nakahikayat sa mga tribong barbaro na sumampalataya kay Jesukristo at siya rin ang nagpalaganap ng Kristyanismo sa malalayong lugar ng kanlurang Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Gregory VII</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nagbawi sa mga hari ng karapatang magkaloob ng kapangyarihan sa mga tauhan ng simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Urban II</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang humimok sa mga kabalyero na maging krusador noong taong 1095 upang bawiin ang Jerusalem mula sa mga Muslim.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Innocent III</font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; ang nagdeklara noong taong 1212 na hindi na dapat pang manatili sa puwesto si Haring John ng England dahil sa pakikialam nito sa pagtatalaga ng arsobispo sa Simbahan.&nbsp;&nbsp; </font></td>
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
														Kapangyarihan ng 
														Simbahan</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														noong Gitnang Panahon</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Simbahang Katoliko</font><font face="Verdana" style="font-size: 13pt" color="#333333"> bilang institusyong panrelihiyon ay naging matatag sa
																							mga huling taon ng kasikatan ng Emperyong Roma.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsimula ang relihiyong ito sa Palestine na ngayon ay kilala bilang bansang
																							Israel. Napalaganap ito sa Emperyong Roma at kinilala itong relihiyon ng buong emperyo noong panahon ni Emperador Constantine
																							(313 AD).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang bumagsak ang Emperyong Roma sa kanluran (5th century AD) ang
																							simbahan ang nagsilbing institusyon sa pagbangon at pagtuloy ng sibilisasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang nababawasan ang katapatan ng ordinaryong mamamayan sa mga panginoong maylupa, nakikita naman nila ang Simbahan bilang bagong sentro ng debosyon. Sa loob mismo ng Simbahan ay tinuligsa ang pang-aabuso ng mga hari na naging dahilan upang lalong lumakas ang kapangyarihan ng Papa. </font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Kontrobersya ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">'Lay Investiture'&nbsp;&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagsapit ng 1073, naging mas makapangyarihan ang Simbahan nang itakda ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Papa Gregory VII</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na ang lipunan ay bahagi ng kaayusang banal na napapasailalim sa batas ng Diyos. Bilang pinakamataas na lider-espiritwal at tagapagmana ng Simbahang Katoliko mula kay San Pedro, ang Papa ang may pinakamataas na kapangyarihan sa pananampalataya at doktrina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaugnay nito, ang lahat ng Obispo ay dapat na mapasailalim sa kanya, gayundin ang mga hari na ang kapangyarihan ay dapat lamang diumanong gamitin sa layuning Kristiyano. May karapatan ang Papa na tanggalin sa hari ang karapatang mamuno kung hindi tumupad ang hari sa kanyang obligasyong Kristiyano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Investiture Controversy'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay sumasalamin sa tunggalian ng interes ng Simbahan at pamahalaan kaugnay ng mga ideya ni Papa Gregory VII. Hindi nagustuhan ng Haring Aleman na si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Henry IV </font><font face="Verdana" style="font-size: 13pt" color="#333333">ang ideya ni Papa Gregory VII. Para kay Henry, ang relihiyong panatisismo ni Papa Gregory VII ay tuwirang nakaapekto sa mga kaugalian at usaping politikal sa Germany. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, humingi ng tulong ss Henry IV sa mga obispong German na pababain na sa puwesto ang Papa. Bilang tugon, idineklara ng Papa na ekskomulgado si Henry IV sa Simbahang Katoliko. Hiniling ng hari na alisin ang ekskomulgasyon sa kaniya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang hindi ito gawin ng Papa, tumayo si Henry IV nang nakayapak sa labas ng palasyo ng Canossa sa hilagang Italya ng tatlong araw noong 1077. Hiniling niya na alisin na ang parusang ekskomulgasyon. Bagaman pinatawad din kalaunan ng Papa si Henry, ang nasabing insidente ay lalong nagpatibay sa kapangyarihan ng Simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kalaunan, upang malutas ang nasabing isyu, nagkaroon ng kompromiso sa pagitan ng Simbahan at ni Henry V. Ito ang tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Concordat of Worms</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 1122 na kumilala sa dalawang tungkulin ng Obispo bilang liderespiritwal ng Simbahan at panginoong maylupa. Kinilala nito ang Simbahan bilang isang nagsasariling institusyon na pinamumunuan ng Papa na hindi napapasailalim sa sinumang hari.</font></td>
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