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
<title>Pangangalaga sa mga Likas na Yaman - Araling Panlipunan sa KPluz.com</title>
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
										Pangangalaga sa mga</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Likas na Yaman</font></span>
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
														Matalino at Di-Matalinong Panga-</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ngasiwa 
														ng mga Likas na Yaman</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga likas na yaman ng bansa ay napakikinabangan 
																							di lamang ng kasalukuyang henerasyon kundi maging ng mga 
																							susunod pa. Ang mga paraan ng ating pangangasiwa sa mga 
																							yamang ito sa kasalukuyan ay magiging batayan ng yamang 
																							tatamasahin ng susunod pang salinlahi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tungkulin ng bawa't Pilipino na pangalagaan ang mga 
																							likas na yaman ng bansa. Ang wastong paraan ng paggamit sa 
																							mga ito ay kapakinabangan din ng mga mamamayan. Nguni't, 
																							ang maling paggamit sa mga ito ay maaaring humantong sa 
																							kanilang pagkasira, pagkawasak, o tuluyang pagkawala.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Matalinong Pamaraan ng Pangangasiwa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang matalinong paraan ng pangangasiwa sa mga likas 
																							na yaman ay makatutulong upang mapanatili ang mga ito at 
																							mapakinabangan pa ng mga susunod na salinlahi. Ilan sa 
																							maaaring gawin ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Gawin ang hagdang-hagdang pagtatanim upang mabawasan 
																							ang pagguho ng lupa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Magtanim ng mga puno sa mga bundok at maging sa mga 
																							bakanteng lote. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Magtatag ng mga sentrong kanlungan para sa mababangis 
																							na hayop at mga ligaw na halaman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Gawin ang 'bio-intensive gardening' o paggamit ng organikong 
																							paraan sa pagtatanim kahit sa maliit na espasyo o 
																							lupa lamang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Magtatag ng mga sentro para sa pangangalaga ng mga yamang 
																							tubig. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Panatiling malinis ang lahat ng katubigan - kanal, 
																							ilog, lawa, dagat, at iba pa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makatutulong din 
																							sa matalinong pangangasiwa ng mga likas na yaman kung gagawin ng bawa't tao ang tatlong R: 'reduce', 'reuse', at 'recycle'. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'reduce' </font><font face="Verdana" style="font-size: 13pt" color="#333333">ay ang pagbabawas ng pagkonsumo ng mga produkto o serbisyo&nbsp; upang: 1) makatipid sa enerhiya at 'resources' sa paggawa ng mga ito, at 2) mabawasan ang mga basurang nanggagaling sa paggamit ng mga ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'reuse' </font><font face="Verdana" style="font-size: 13pt" color="#333333">naman ay ang paggamit ng mga bagay na patapon na sa ibang paraan. Halimbawa, imbes na itapon ang isang lata ng biskwit, maaari itong gamitin bilang paso. Ang pagkukumpuni ng mga sirang gamit upang mapakinabangan pa o pagbibigay ng mga hindi na kailangang mga bagay sa ibang tao ay mga halimbawa rin ng 'reusing'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'recycle' </font><font face="Verdana" style="font-size: 13pt" color="#333333">naman ang pagbubuo ng mga bagong bagay mula sa 
																							mga lumang bagay. Isang halimbawa nito ang paggawa ng mga bag mula sa ibinasura nang 'juice packs' .</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghihiwalay ng mga nabubulok at di-nabubulok na 
																							basura ay makatutulong upang matukoy ang mga basurang maaari pang i-'reuse' o i-'recycle' at iyong mga maaaring gawing 'compost' o pataba sa lupa. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Di Matalinong Pamaraan ng Pangangasiwa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga gawain ding lubhang nakasisira ng kapaligiran 
																							gaya ng mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagsusunog ng mga plastik, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagtatapon ng basura sa 
																							mga ilog at dagat,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagputol ng mga puno, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. paggamit ng sobrang 
																							kemikal sa pananim at sa lupa,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. paggamit ng dinamita sa 
																							pangingisda, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. pagtagas ng langis sa dagat, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. pagtatayo ng mga 
																							pabrika, gusali, manukan, o babuyan malapit sa mga ilog o dagat. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hangga't maaari ay iwasan ang mga gawaing magdudulot ng pagkasira ng ating paligid at kawalan ng yaman ng susunod na 
																							salinlahi. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang likas na yaman ay maaring maubos at mawala kung 
																							hindi aalagaan at pagyayamanin. Huwag itong abusuhin bagkus 
																							maging responsable tayo sa paggamit ng mga ito.</font></td>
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
														Kaugnayan ng Tamang 
														Pangangasiwa</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng mga 
														Likas 
														na Yaman sa Pag-unlad</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang likas na yaman ang pangunahing pinanggagalingan ng 
																							ikinabubuhay ng mga tao. Isa ito sa mga salik sa pagkakaroon ng 
																							maunlad at masaganang kabuhayan ng isang lugar. Tinutugunan 
																							nito ang ilang pangangailangan ng mga mamamayang nakatira 
																							dito.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming lugar, lungsod, at lalawigan sa ating bansa ang 
																							maunlad dahil sa matalino at wastong pangangasiwa ng kanilang 
																							likas na yaman.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa na rito ang lalawigan ng Palawan na kilala 
																							at tampok sa magagandang lugar, masaganang yamang-dagat 
																							at gubat, at malinis na kapaligiran. Sa patuloy na pag-unlad 
																							ng kanilang lugar, hindi nila hinahayaang masira ang kanilang 
																							kabundukan at yamang tubig na dinarayo ng mga turista. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang halimbawa ay ang maunlad at masaganang 
																							Lungsod ng Davao. Ang lugar na ito ang pinagkukunan ng 
																							maraming prutas at iba pang produkto na ipinagbibili sa loob at 
																							labas ng bansa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil na rin sa maingat na pangangasiwa ng mga yaman 
																							nito kaya dumarami pa ang nagnanais magnegosyo o mag-'invest' dito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaakibat ng pag-unlad ng mga lugar sa bansa, hindi 
																							nalilimutan ng mga Pilipino na ingatan ang mga likas na 
																							yaman upang mapaunlad ang kalakalan at turismo. Kabilang 
																							sa mga pook na ito ay ang Lungsod ng Baguio, Lungsod ng 
																							Tagaytay, Lungsod ng Cebu, at Islang Camiguin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sapagkat 
																							turismo ang pangunahing susi nila sa kaunlaran, higit nilang 
																							binibigyan ng pansin ang pangangalaga at pagpapanatili sa 
																							kalinisan nito.</font></td>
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
														Pananagutan sa 
														Pangangasiwa 
														ng</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														mga Pinagkukunang-Yaman 
														ng Bansa</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pananagutan ay itinuturing na kasingkahulugan ng 
																							mga salitang tungkulin, obligasyon, at responsibilidad. Ang 
																							pananagutan ay ang mga dapat gawin ng isang sektor o tao para 
																							sa kaniyang sarili at para sa kaniyang bayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ating lipunan ay binubuo ng iba't ibang kasapi, 
																							kabilang dito ang mga mamamayan, pamilya, samahang 
																							pribado, simbahan, paaralan, at pamahalaan. Ang bawa't 
																							kasapi ng lipunan ay may bahaging dapat gampanan at may 
																							pananagutan upang maiwasan ang tuluyang pagkawasak ng 
																							mga pinagkukunang-yaman ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Pananagutan ng Pamahalaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan bilang isa sa mga pangunahin at 
																							mahalagang kasapi ng lipunan ay may pananagutan sa ating 
																							mga pinagkukunang-yaman. Ang pamahalaan ay nagtalaga 
																							ng ahensiya na siyang nangunguna sa 
																							pangangasiwa ng ating kalikasan at 
																							kapaligiran. Ito ay ang Department of 
																							Environment and Natural Resources 
																							(DENR) o Kagawaran ng Kapaligiran at 
																							Likas na Yaman. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayundin, ang ating pamahalaan 
																							ay bumalangkas ng isang malinaw na 
																							batas upang maagapan ang ating mga 
																							pinagkukunang-yaman mula sa pagkawasak. Mula sa Artikulo 
																							II, Seksyon 16 ng Saligang Batas ng 1987, &quot;Dapat pangalagaan 
																							at isulong ng Estado ang karapatan ng sambayanan sa timbang 
																							at kanais-nais na ekolohiya na tugma sa kalikasan.&quot; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa nasasaad na batas sa ating Saligang Batas, 
																							napakahalagang magkaroon ng maraming batas na naglalayong 
																							panatilihin at proteksiyunan ang mga likas na yaman sa Pilipinas. 
																							Ilan sa mga batas ang PD 1219, RA 428, at PD 705. 
																							</font>
																							<p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Coral Resources Development and Conser-</font><p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">vation Decree 
																							(PD 1219/PD 1698) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang batas na ito ay naglalayong protektahan 
																							ang mga yamang koral sa katubigan ng Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Republic Act 428 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay isang batas na nagbabawal sa 
																							pagbebenta o pagbibili ng isda o ibang yamang-dagat na pinatay 
																							sa pamamagitan ng dinamita o paglalason. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">PD 705 o Selective Logging (PD 705) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga batas sa 
																							ilalim ng PD 705 ay ang batas ukol sa 'selective logging', o ang 
																							pagpili lamang sa kung anong puno ang maaaring putulin at 
																							kung ano ang dapat iwanan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang lalong mapaigting ang kampanya ng pamahalan 
																							para sa mga pinagkukunang-yaman, may mga proyektong 
																							ipinatutupad ang pamahalaan para sa kalikasan gaya ng Oplan 
																							Sagip Gubat, Sloping Agricultural Land Technology (SALT), at 
																							Clean and Green Project. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pananagutan ng Paaralan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakasaad sa Saligang Batas ng Pilipinas (1987) Artikulo 
																							XIV-Edukasyon, Siyensya at Teknolohiya, Sining, Kultura at 
																							Isports (Sec. 1) — &quot;Pangangalagaan at itataguyod ng estado ang karapatan ng lahat ng mamamayan sa mataas na uri ng edukasyon sa lahat ng antas at magsasagawa ng mga kaukulang hakbang upang ang nasabing mataas na uri ng edukasyon ay maging bukas para sa lahat.&quot; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang sektor na may direktang ugnayan sa mga mamamayan 
																							lalo't higit sa mga kabataan, pananagutan ng paaralan 
																							na bigyan ng mataas na uri ng edukasyon at kaalaman ang 
																							mag-aaral sa lahat ng antas ukol sa mga tamang paraan ng 
																							pangangasiwa ng bansa at yaman nito. Tungkulin ng bawa't 
																							kawani ng sektor ng edukasyon lalo't higit ng mga guro na 
																							isama sa kanilang kurikulum at pagtuturo 
																							ang pagpapahalaga sa mga yaman ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayundin, ang mga paaralan ay dapat 
																							manguna sa pakikilahok sa mga proyektong 
																							inilunsad ng pamahalaan tulad ng proyektong &quot;Ilog Ko, Irog Ko,&quot; Eco Saver ng DepEd NCR, 
																							at &quot;Kabataan Kontra Basura.&quot; 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pananagutan ng Simbahan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang simbahan ay samahan ng mga taong may iisang 
																							paniniwala. Bilang isang kasapi sa lipunan, ang simbahan ay 
																							may pananagutan na manghimok sa kanilang mga kasapi na 
																							148 
																							magkaroon ng mataas na pagpapahalaga sa mga likas na yaman 
																							na siya nating pinagkukunan ng yaman. Gayundin, ipakita ang 
																							paniniwala sa pamamagitan ng mga kilos, prinsipyo, at mabuting 
																							gawa lalo na para sa lahat ng bagay na may buhay gayundin ang 
																							pagtatama sa maling gawa ng mga kasapi. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pananagutan ng Pribadong Samahan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangangalaga sa kapaligiran at likas na yaman ay higit 
																							na pinalawak sa pamamagitan ng pakikipagtulungan ng mga 
																							pribadong samahan o ahensiya. Isang halimbawa nito ay ang 
																							media na may pananagutan na maging instrumento sa paglalahad 
																							sa mga taong bayan ng lahat ng kaganapan sa paligid at mga 
																							posibleng epekto nito sa kabuhayan ng bansa. Pananagutan din 
																							nila na maglunsad ng mga programang pantelebisyon o panradyo 
																							na maaaring magturo ng iba't ibang paraan ng pangangalaga sa 
																							ating mga pinagkukunang-yaman. Maaari ding sa pamamagitan 
																							ng mga awitin at dula ay maipabatid sa publiko ang mga 
																							mensaheng pangkapaligiran. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pananagutan ng Pamilya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamilya o mag-anak ang tinaguriang pinakamaliit na 
																							sangay ng lipunan, subalit may malaking tungkulin para sa 
																							bansa. Pananagutan ng bawa't pamilya na simulan sa kanilang 
																							sariling tahanan ang mga wastong paraan ng pangangalaga sa 
																							ating mga yaman. Tungkulin ng mga magulang na hubugin ang 
																							mga anak nang may pagpapahalaga sa kalikasan. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pananagutan ng Mamamayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangangalaga sa mga pinagkukunang- 
																							yaman, nararapat na kaagapay 
																							at katuwang ang mamamayan sa 
																							pagpapanatili ng kapaki-pakinabang na 
																							likas na yaman ng bansa. Ang pag-aabuso 
																							sa mga likas na yaman ay dapat nang matigil 
																							upang mapanatili ang timbang na ekolohiya 
																							ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang mamamayan ng bansa, pananagutan natin na: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. hikayatin ang bawa't miyembro ng pamilya na makiisa sa 
																							pagpapaunlad at pagliligtas ng kalikasan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. isabuhay ang anumang natutuhan o nalalaman ukol sa 
																							pangangasiwa ng kalikasan at mga pinagkukunang-yaman, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. tumulong upang mabawasan ang polusyon sa hangin, sa 
																							lupa, at sa tubig, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. makibahagi sa mga proyekto ng pamayanan o kaya ay 
																							bumuo ng samahan ng mga kabataan na tutulong upang 
																							mabawasan ang mga suliranin sa kalikasan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. kausapin ang mga kaibigan upang makiisa sa gawaing 
																							pangkalikasan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. magkaroon ng sariling disiplina at gawin ang tama para sa 
																							ikabubuti ng mundong ating ginagalawan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagiging mapanagutan ay nagpapakita ng tunay na 
																							pagpapakatao. Habang maaga, simulan natin ang pagtugon at 
																							pagtupad sa ating mga pananagutan. Ang hamon ng kalikasan 
																							na siya nating pinagkukunan ng yaman ay hindi madali, nguni't dapat tayong kumilos upang tugunan ito bago pa mahuli ang 
																							lahat, kaya't sa hamon na ito nitong aralin, tutugon ka ba?</font></td>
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
														Wastong Pangangasiwa 
														ng mga</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" size="5" color="#800080">
														<b>Yamang Lupa at Yamang 
														Tubig</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masagana ang ating bansa sa mga likas na yaman. Mahalaga 
																							rin sa tao ang mga likas na yamang ito dahil pinagkukunan ng 
																							kabuhayan kaya nararapat na ang mga ito ay pangasiwaan at 
																							pangalagaan upang hindi masira at maubos agad.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangangasiwa ng Yamang Lupa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Narito ang ilang paraan ng wastong pangangasiwa ng 
																							yamang lupa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Magtanim ng mga puno at halaman. Ang mga pinutol na 
																							puno ay dapat palitan ng mga bagong punla o tanim. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Iwasan ang pagkakaingin o pagsusunog ng mga puno sa 
																							kagubatan at kabundukan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Iwasan ang paggamit ng mga nakasasamang kemikal sa 
																							pananim. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Gumawa ng hukay sa lupa at dito itapon ang mga basurang 
																							nabubulok. Ang natunaw na mga basurang ito ay maaari 
																							ding gawing pataba sa lupa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Huwag saktan, hulihin, o patayin ang mga hayop sa 
																							kagubatan at kabundukan lalo na ang mga endangered 
																							species o mga hayop na malapit nang maubos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Huwag sirain ang mga halaman sa paligid.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangangasiwa ng Yamang Tubig </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tubig ay mahalaga sa lahat kaya dapat itong pangasiwaan. 
																							Kapag walang tubig, maraming buhay rin sa mundo ang 
																							mawawala. Ang mga sumusunod ay mga mungkahing paraan 
																							ng wastong pangangasiwa sa yamang tubig: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Huwag gumamit ng dinamita sa pangingisda. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Iwasan ang pagtatapon ng basura sa mga tubigan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Magtayo ng mga 'water treatment plants' upang linisin ang 
																							maruruming tubig mula sa mga pagawaan, pook-alagaan ng 
																							mga hayop, tahanan, at taniman. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ipagbawal ang pagtatayo ng tahanan sa ibabaw at tabi ng 
																							mga ilog at estero.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nararapat din na makilahok sa mga proyekto o programa 
																							ng pamahalaan para sa kapaligiran at kalikasan, tulad ng 
																							programang 3Rs (reduce, reuse, at recycle). Sundin ang mga batas 
																							ukol sa pangangalaga ng kalikasan tulad ng paghiwa-hiwalay 
																							ng mga basura. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang mamamayang Pilipino at bilang ambag sa 
																							pangangasiwa sa kalikasan at mga likas na yaman, higit na 
																							mainam na isaisip na ang kapaligiran ay kaloob ng Maykapal 
																							para sa atin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Atin itong ipamana nang nasa maayos na 
																							kalagayan. Ito ay isang paraan upang maipakita nating mga 
																							Pilipino hindi lamang ang pagmamahal sa bansa, kundi pati 
																							ang pagmamalasakit sa daigdig na ating ginagalawan.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;</font></p>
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