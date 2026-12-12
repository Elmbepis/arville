<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Ano ang Komunidad? - Araling Panlipunan sa KPluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/ap-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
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
										Mga Gawaing Susi sa Pag-unlad</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalagang magkaroon ng hanapbuhay ang mga mamamayang nasa hustong gulang at may kakayanan. Ang pagiging matiyaga at masikap ng isang tao sa kanyang hanapbuhay ay magbibigay sa kanya ng maginhawang buhay.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Uunlad ang isang bansa kung ang mga mamamayan nito ay magiging kapaki-pakinabang sa iba't ibang larangan. Ang pagkakaroon ng mga mamamayan ng marangal na hanapbuhay ang susi sa pag-unlad ng isang bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May tatlong uri ang mga naghahanapbuhay. Ang unang uri ay ang mga propesyonal, o mga taong nakapagtapos ng kurso sa kolehiyo. Ang ikalawang uri ay ang mga teknikal na manggagawa. Sila ang mga&nbsp;taong nag-aral at gumagamit ng mga praktikal na abilidad o kakayahan sa kanilang gawain. Ang ikatlong uri ay mga manwal na manggagawa, o mga taong gumagamit ng kanilang pisikal na lakas sa paghahanapbuhay.</font></td>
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
														Mga Uri ng Manggagawang 
														Pilipino</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</p>											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Propesyonal</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang propesyon ay isang gawain o hanapbuhay na nangangailangan ng mahaba at masusing pag-aaral ng isang kurso sa kolehiyo. Propesyonal ang tawag sa taong may isang propesyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga ang mga propesyonal dahil sila ang may kaalaman at pagsasanay upang lumutas ng mga suliranin ng mga mamamayan at gumawa ng mga hakbang para sa ikauunlad ng bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang ang mga ito sa mga propesyonal:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Doktor - gumagamot ng mga taong may sakit o karamdaman<br>
																							<br>
																							2. Nars - katuwang ng doktor sa pagpapagaling ng mga maysakit at pangangalaga ng ating kalusugan<br>
																							<br>
																							3. Guro - nagtuturo sa mga mag-aaral ng wastong pagbasa, pagsulat, pagbilang, at iba pang kaalaman; tinuturuan din niya ng mabuting asal ang mga bata<br>
																							<br>
																							4. Inhinyero - gumagawa ng mga plano sa paggawa ng mga gusali, lansangan, tulay, at iba pang uri ng imprastraktura<br>
																							<br>
																							5. Arkitekto - gumagawa ng mga disenyo ng mga ipatatayong bahay o gusali<br>
																							<br>
																							6. Abogado - nagtatanggol sa mga karapatan ng mga mamamayan<br>
																							<br>
																							7. Pulis - nagpapanatili ng kapayapaan at kaayusan sa pamayanan sa pamamagitan ng pagpigil o pagsugpo ng mga krimen at kaguluhan</font><div align="center">
																								<table border="0" width="75%" cellspacing="0" cellpadding="0">
																									<tr>
																										<td><span style="font-size: 9pt">&nbsp;</span></td>
																									</tr>
																									<tr>
																										<td>
																										<p align="center"><img border="0" src="images/propesyonal.jpg" style="border: 1px solid #999999"></td>
																									</tr>
																									<tr>
																										<td><span style="font-size: 16pt">&nbsp;</span></td>
																									</tr>
																								</table>
																							</div>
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
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Teknikal na Manggagawa</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga hanapbuhay na teknikal ay mga gawaing praktikal na kalimitang may kinalaman sa mga makinarya, teknolohiya, at agham. Teknikal na manggagawa ang tawag sa mga taong may teknikal na hanapbuhay. Sila ay madalas na katuwang ng mga propesyonal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga teknikal na manggagawa ay nangangailangan ng masusing pagsasanay. Kailangan din nilang mag-aral, bagama't mas maigsi ang pag-aaral na ito kaysa sa pag-aaral sa kolehiyo.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang ang mga ito sa mga teknikal na manggagawa:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Elektrisista o 'Electrician' - naglalagay o nagkukumpuni ng mga linya ng kuryente sa mga gusali at bahay<br>
																							<br>
																							2. 'Computer Technician' - nagbubuo o nagkukumpuni ng mga kompyuter</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. 'Appliance Technician' - nagbubuo o nagkukumpuni ng mga de-kuryenteng gamit sa bahay tulad ng 'electric fan' at telebisyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Mekaniko - nagkukumpuni ng mga sasakyan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. X-ray Technician - kumukuha ng mga imaheng X-ray ng loob ng katawan ng tao gamit ang isang X-ray machine; ginagamit ng doktor ang mga imaheng ito upang mapagaling ang kanyang pasyente</font><div align="center">
																								<table border="0" width="75%" cellspacing="0" cellpadding="0">
																									<tr>
																										<td><span style="font-size: 9pt">&nbsp;</span></td>
																									</tr>
																									<tr>
																										<td>
																										<p align="center"><img border="0" src="images/teknikal-manggagawa.jpg" style="border: 1px solid #999999" width="664" height="425"></td>
																									</tr>
																									<tr>
																										<td><span style="font-size: 16pt">&nbsp;</span></td>
																									</tr>
																								</table>
																							</div>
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
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Manwal ng Manggagawa</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga manggagawang gumagamit ng kanyang pisikal na lakas sa paghahanapbuhay ay tinatawag na mga manwal na manggagawa.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang ang mga ito sa mga manwal na manggagawa:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Magsasaka - nagtatanim at nag-aani ng mga halamang pinagkukunan natin ng mga pagkaing tulad ng bigas, mga gulay, at mga prutas<br>
																							<br>
																							2. Mangingisda - nanghuhuli ng mga isda, hipon, pusit, at iba pang mga hayop na pantubig na inihahatid sa ating hapag-kainan <br>
																							<br>
																							3. Karpintero - gumagawa at nagkukumpuni ng mga bahay at gusali</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Mananahi at Sastre - mga taong nananahi ng iba't ibang kasuotan tulad ng damit, palda, blusa, gown, polo, pantalon at iba pa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Sapatero - gumagawa at nagkukumpuni ng mga sapatos, tsinelas, at sandalyas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Drayber - nagmamaneho ng mga sasakyang panlupa upang maihatid ang mga tao sa kanilang nais puntahan<br>
																							<br>
																							7. Dyanitor - naglilinis sa loob ng mga gusali<br>
																							<br>
																							8. Hardinero - nag-aalaga sa mga halaman sa hardin<br>
																							<br>
																							9. Kaminero - naglilinis ng mga lansangan ng pamayanan upang maiiwas ang mga mamamayan sa sakit<br>
																							<br>
																							10. Mga Manggagawa sa Pabrika - bumubuo, gumagawa, o nag-iimpake ng mga iba't ibang produkto tulad ng sabon, toothpaste, shampoo, asukal, gatas, kape, mantika, biskwit, at mga pagkaing de lata</font><div align="center">
																								<table border="0" width="75%" cellspacing="0" cellpadding="0">
																									<tr>
																										<td><span style="font-size: 9pt">&nbsp;</span></td>
																									</tr>
																									<tr>
																										<td>
																										<p align="center"><img border="0" src="images/manwal-manggagawa.jpg" style="border: 1px solid #999999"></td>
																									</tr>
																									<tr>
																										<td><span style="font-size: 16pt">&nbsp;</span></td>
																									</tr>
																								</table>
																							</div>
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
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga OFW</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga Pilipinong mangagawang propesyonal, teknikal, at manwal na naghahanapbuhay sa ibang bansa. Sila ay tinatawag na 'Overseas Filipino Workers' o 'OFW'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahirap ang buhay ng mga OFW dahil nawawalay sila sa kanilang mga pamilya sa loob ng mahabang panahon. Itinuturing nating mga makabagong bayani ang mga OFW dahil sa kanilang pagsasakripisyong may malaki at mahalagang ambag sa pagsulong ng ekonomiya ng ating bansa.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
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
        	<a href="../modules/ap-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>