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
<title>Mga Tanawin at Pook-Pasyalan sa Pilipinas - Araling Panlipunan sa 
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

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
										Mga Tanawin at Pook-</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Pasyalan sa 
										Pilipinas</font></span>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang mga</font></b><font face="Arial"><b><font color="#800080" style="font-size: 18pt">
														Tanawin at Pook-</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pasyalan bilang Yamang 
														Likas</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang magagandang tanawin at pook-pasyalan ay bahagi 
																							ng mga likas na yaman ng bansa. Maaaring gawa ng tao o 
																							sadyang likas ang anyo ng mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lamang tayo ang humahanga 
																							sa kagandahan ng mga ito. Maging ang mga turista sa ibang 
																							bansa ay nabibighani rin. Kaya naman, dinarayo nila ang mga 
																							magagandang tanawing ito. Ang ilan sa mga ito ay kilala na 
																							sa buong mundo.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nangunguna sa pagkabantog ang 'Puerto Princesa Subterranean River 
																							National Park', na makikita sa Palawan, sa mga kilalang pook-pasyalan sa Pilipinas. Ito ay isang mahabang ilog sa ilalim ng 
																							yungib na may mga batong mineral. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Nobyembre 2011, napasama sa listahan 
																							ang Puerto Princesa Subterranean River National Park 
																							ng mga pagpipilian para sa 'New Seven Wonders of Nature'. Nakumpirma ang pagpiling ito noong Enero 2012. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mistulang nakarating sa 
																							paraiso ang naging reaksiyon ng pangulo ng New Seven Wonders 
																							of Nature na si Bernard Weber nang kaniyang bisitahin ang 
																							Underground River sa kauna-unahang pagkakataon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dagdag pa rito, ito ay napasama sa talaan ng United 
																							Nations Educational, Scientific and Cultural Organization 
																							(UNESCO) bilang World Heritage Site noong 1999 dahil 
																							sa kagubatan at katubigan nito na napapanatiling 
																							angkop na tirahan ng mga hayop at lamang-tubig at 
																							katatagpuan ng iba-ibang uri ng halaman. 
																							</font>
																							</td>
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
														Mga Tanawin at </font></b></font>
														</p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pook-Pasyalan sa Luzon</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></p>
																							<p style="margin-right: 0px; margin-top: 0; margin-bottom: 0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Hagdan-hagdang 
																							Palayan sa Banaue</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nangunguna sa magagandang tanawin at pook-pasyalan 
																							sa Luzon ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Hagdan-hagdang 
																							Palayan sa Banaue</font><font face="Verdana" style="font-size: 13pt" color="#333333">, Ifugao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang hagdan-hagdang palayan ay matatagpuan sa hilagang 
																							bahagi ng Luzon sa Pilipinas. Ito ay may habang 18,500 milya. 
																							Ang bawat andana ng lupa ay may taas na dalawa hanggang 
																							tatlong metro. Tinuturing na mas mataas ito sa pinakamataas 
																							na gusali sa buong mundo.&nbsp; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinanghal ng UNESCO ang tanawing 
																							ito bilang 'World Heritage Site' dahil sa kamangha-manghang 
																							pagkakagawa nito na hinubog ng mga ninunong Ifugao. Isa itong 
																							patunay ng sipag at tiyaga ng mga Pilipino. 
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/banaue-terraces.jpg" width="320" height="200"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Banaue Rice Terraces</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" color="#800080">&nbsp;</font></p></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Vigan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Vigan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ilocos Sur</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay kabilang din sa mga natatanging 
																							pook o 'World Heritage Site' na iginawad ng UNESCO. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan ang Vigan sa bukana ng ilog ng Abra, hilagang 
																							kanluran ng baybaying Luzon. Dahil sa magandang lokasyon 
																							nito, naging mahalaga ang bahaging ginampanan ng Vigan sa 
																							kalakalan noong panahon ng katutubo hanggang ikalabingsiyam 
																							na siglo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makikita sa pagkakaayos ng bayan ng Vigan ang malaking 
																							impluwensiya ng mga Espanyol. Magkakalapit o magkakatabi 
																							ang simbahan, munisipyo, at plasa, 
																							palatandaan na nasakop ito ng mga 
																							Espanyol. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kitang-kita rin ang pagtatangitanging 
																							panlipunan noong panahon ng 
																							Espanyol. Ang bahay ng mga ilustrado 
																							at mestiso ay nakatayo malapit sa 
																							simbahan, munisipyo, at plasa. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makikita sa lalakarang kalye ang mga 'brick na' mahigit 
																							isang siglong taong gulang na. Taglay ng bayan ng Vigan ang 
																							pinag-isang disenyo at konstruksiyon ng mga estruktura sa 
																							ibang bansa. Kapansin-pansin ito sa mga bahay na matatagpuan 
																							dito. Isa itong modelo ng pagpapanatili ng pagkakakilanlan at 
																							kasaysayan ng bansa. 
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/vigan.jpg" width="312" height="200"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Vigan</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" color="#800080">&nbsp;</font></p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">'Bangui Windmills'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kauna-unahang windmills sa Pilipinas ay nasa Bangui,  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ilocos Norte</font><font face="Verdana" style="font-size: 13pt" color="#333333">, kaya tinawag itong 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Bangui Windmills'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Nakaharap sa dagat ang malalaking elise nito na pinagkukunan ng lakas enerhiya mula sa hangin. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">'Hundred Islands'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Lungsod ng Alaminos ay matatagpuan ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Hundred Islands'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ay tumpok-tumpok na mga pulo na 
																							nagkalat sa Golpo ng Lingayen. Tatlo sa mga pulo ang ginawang 
																							atraksiyon sa mga turista. Ito ay ang Governor’s Island, Quezon 
																							Island, at Children’s Island. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Bulkan ng Luzon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming bulkan sa Pilipinas nguni't ang pinakamaganda 
																							ay ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bulkang Mayon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> dahil sa halos perpektong hugis ng kono 
																							nito. Pinakaaktibong bulkan ito sa bansa na matatagpuan sa 
																							Albay, rehiyon ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Bicol</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Hinango ang pangalan nito sa isang 
																							alamat ng Bicol na Daragang Magayon na ibig sabihin ay 
																							'magandang dalaga.' 
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bulkang-mayon.jpg" width="350" height="178"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bulkang Mayon</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang bulkan sa Luzon na dinarayo ng 
																							mga turista ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bulkang Taal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nasa gitna ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng Taal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Batangas</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bulkang-taal.jpg" width="300" height="199"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bulkang Taal</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify">&nbsp;</p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Lumang Simbahan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Simbahan ng San Agustin 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang simbahan ng San Agustin na matatagpuan sa Intramuros 
																							ay maihahalintulad sa naggagandahang mga simbahan sa ibang 
																							bansa. Ang kasalukuyang simbahan ng San Agustin na itinayo 
																							noong 1598 kasama na ang monasteryo, ay kumakatawan sa 
																							pagkamaharlika at katatagan noong panahon ng mga Kastila. 
																							Bawat makakita ay humahanga sa marilag at malaking gusali 
																							ng simbahan. Ang pinto sa harapan nito ay puno ng dibuhong 
																							bulaklak ng rosas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malapit sa altar ay makikita 
																							ang pulpito na may 
																							disenyong pinya, malaking 
																							organo, at upuan ng mangaawit 
																							na gawa sa nililok 
																							na molave na pinalamutian 
																							ng ivory. Kaakit-akit ding 
																							masdan ang labing-anim 
																							na pares ng malalaki at 
																							maniningning na aranya na nagmula pa sa Paris.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Simbahan ng Paoay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang simbahan ng 
																							Paoay sa Ilocos Norte ay 
																							isa sa mga simbahan na 
																							kilala sa ibang bansa. Ito 
																							ay gawa sa mga hinubog 
																							na korales at bricks. Ito ay 
																							natapos sa loob ng isang 
																							daan at siyamnapung taon. 
																							Sinimulan ito noong 1704 
																							at natapos noong 1894.</font></td>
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
														Mga Tanawin at </font></b></font>
														</p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pook-Pasyalan sa Visayas</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Boracay</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sadyang marami ring tanawing nakabibighani sa 
																							Kabisayaan. Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Boracay Beach</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa lalawigan ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Aklan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay 
																							tinatayang may habang pitong kilometro at hugis buto ng aso 
																							ang kaanyuan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinong-pino at maputi ang buhangin dito kaya 
																							maraming Pilipino at dayuhang turista ang nagpupunta ano 
																							mang buwan ng taon. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Chocolate Hills</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahanga-hanga ang mga burol na matatagpuan sa Carmen, 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bohol</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Chocolate Hills'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na tumpok-tumpok na mga burol. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag panahon ng tag-ulan, kulay luntian ang halaman sa mga 
																							burol at kapag panahon ng tag-araw, kulay tsokolate ang mga ito. 
																							Ang hugis at kulay ng mga ito ang pinaghanguan ng kaniyang 
																							pangalan. Narito rin sa Bohol ang pinakamaliit na unggoy, ang 
																							tarsier. 
																							</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/chocolate-hills.jpg" width="246" height="156"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Chocolate Hills</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify">&nbsp;</p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Tulay ng San Juanico</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamahabang tulay sa 
																							Pilipinas ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Tulay ng San Juanico</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nag-uugnay sa mga 
																							lalawigan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Samar</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Leyte</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Mabilis ang paglalakbay ng mga 
																							tao at pagdadala ng mga produkto sa pamamagitan ng tulay San 
																							Juanico. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Cebu</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dumako naman tayo sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Cebu</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang lalawigang napakayaman 
																							sa kasaysayan. Matatagpuan sa lungsod ng Cebu ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Krus ni Magellan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at iba pang pananda ng ating kasaysayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Narito rin ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sto. Niño Shrine</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na dinarayo di lamang ng mga 
																							turista kundi maging ng mga relihiyoso tuwing kapistahan nito 
																							ng Enero.</font></td>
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
														Mga Tanawin at </font></b></font>
														</p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pook-Pasyalan sa 
														Mindanao</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Talon ng Ma. Cristina</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa bahaging Mindanao, makikita ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Talon ng Maria 
																							Cristina</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Lungsod ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Iligan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Lanao del Norte na isa sa 
																							pinakamataas na talon sa bansa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa Ilog Agus ang talon 
																							na ito na may taas na 320 talampakan. Ang lakas nito ang 
																							nagtutustos ng koryente sa malaking bahagi ng lungsod. 
																							</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:0" align="justify"><img border="0" src="../modules/images/kalikasan/talon-ng-ma-cristina.jpg" width="230" height="260"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Talon ng Maria Cristina</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify">&nbsp;</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Vinta ng Zamboanga</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala naman ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Zamboanga</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa mga 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">vinta</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang tradisyunal 
																							na bangkang matatagpuan sa mga baybayin ng Lungsod ng 
																							Zamboanga.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makukulay ang banderitas nito na sumisimbolo 
																							sa makulay at mayamang kultura at kasaysayan ng mga 
																							naninirahan dito. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Davao</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bundok ng Apo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa pagitan ng mga lalawigan ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Davao</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Hilagang Cotabato</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang pinakamataas na bundok sa Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang tahanan ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Philippine Eagle'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							Tinatawag na haribon ang pambansang ibon ng bansa. 
																							Dahil kakaunti na lamang ang lahi nito, itinayo ng pamahalaan 
																							ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Philippine Eagle National Center</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Malagos, Davao. Dito 
																							kinukupkop at pinararami ang mga agila. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Rizal Shrine</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rizal Shrine</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay dating tirahan ng bayaning si Jose Rizal 
																							sa Lungsod ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dapitan</font><font face="Verdana" style="font-size: 13pt" color="#333333">, Zamboanga del Norte. Makikita rito ang 
																							mga punong itinanim ni Rizal noong nanirahan siya rito.</font></td>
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