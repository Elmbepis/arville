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
<title>Mga Programa ng Pamahalaan - Araling Panlipunan sa KPluz.com</title>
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
										Mga Programa ng Pamahalaan</font></span>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Programang 
														Pangkalusugan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lakas-tao ay isang napakahalagang bahagi ng lipunan. 
																							Nakasalalay sa tao ang pagbubuo ng desisyon para sa pang-arawaraw 
																							na kahihinatnan ng kaniyang buhay at 
																							maging ng lipunang kaniyang ginagalawan. 
																							Kaya naman mahalagang malusog ang 
																							kaniyang pangangatawan upang malusog din 
																							ang kaniyang pag-iisip.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay isinasaalang-alang 
																							ng pamahalaan upang lubos na 
																							mapakinabangan ang mamamayan at maging katuwang ito sa 
																							pagbubuo ng tamang pasiya at pagsasagawa ng wastong pagkilos 
																							para sa maayos na pamamalakad at kalagayan ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iba-iba ang mga programang pangkalusugan ng pamahalaan. 
																							May mga programa para sa mga bata, kabataan, 
																							kababaihan, at para sa lahat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kagawaran ng Kalusugan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang 
																							pambansang ahensiyang naatasan ng pamahalaan na mamahala 
																							sa mga serbisyong pangkalusugan. Ilan sa malalaking programa 
																							ng kagawaran ang National Health Insurance Program (NHIP), 
																							Complete Treatment Pack, pagbabakuna, programa sa mga ina 
																							at kababaihan, at programa laban sa mga sakit.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang PhilHealth </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang NHIP ay itinatag upang 
																							magkaroon ng seguro ang lahat ng 
																							mamamayan at mapagkalooban ng may 
																							kalidad na mga pasilidad at serbisyong 
																							pangkalusugan, at pagkakamit 
																							ng pangkalahatang kalusugan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming Pilipino ang 
																							nakikinabang sa programang Philippine Health Insurance ng 
																							pamahalaan. Sa tulong ng Philhealth, maraming mamamayan 
																							ang nakapagpapagamot at nabibigyan pa ng libreng gamot. 
																							Kasama rito ang libreng pagpapagamot sa mga sakit na dengue, 
																							asthma, at katarata, maging sa malalalang sakit gaya ng kanser. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng NHIP, maipagkakaloob sa mga 
																							mamamayan, lalo na sa mahihirap, ang mga serbisyong 
																							pangkalusugan, pag-iwas man ito sa sakit o paggagamot ng 
																							karamdaman.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Complete Treatment Pack 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit ding mapauunlad ang serbisyong pangkalusugan sa 
																							pamamagitan ng DOH Complete Treatment Pack. Layunin 
																							nitong marating ang pinakamahihirap na mamamayan at 
																							mabigyan ng kumpletong gamot lalo na sa mga pangunahing 
																							sakit sa bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatalaga rin ng mga doktor, nars, at komadrona sa 
																							malalayong munisipyo upang mabilis na matugunan ang 
																							pangangailangan ng mga tao rito. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagbabakuna </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinataguyod at higit pang 
																							pinalawak ng pamahalaan ang 
																							pagbabakuna o imunisasyon 
																							ng mga bata laban sa mga 
																							sakit gaya ng diarrhea, polio, 
																							tigdas, at trangkaso. Kasama 
																							pa rito ang pamamahagi ng 
																							mga bitamina gaya ng Vitamin A, iron, at iodine laban sa sakit 
																							sa dugo at mata.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinasagawa ang mga ito sa mga sentrong 
																							pangkalusugan o health center na matatagpuan sa iba-ibang 
																							bahagi ng rehiyon. Malaking tulong ang serbisyong ito dahil 
																							nababawasan ang malubhang pagkakasakit ng mga bata na 
																							kung magkaminsan ay sanhi rin ng pagliban nila sa paaralan. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Programa sa mga Ina at Kababaihan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pa sa mga programang pangkalusugan ng pamahalaan 
																							ang pangangalaga sa kalusugan ng mga ina. Kasama rito ang 
																							regular na pagpapatingin sa sentrong pangkalusugan ng mga 
																							nagdadalang-tao, libreng bitamina para sa kanila, at libreng 
																							bakuna laban sa sakit gaya ng neo tetanus.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hinihikayat din ang 
																							mga ina na regular na magpatingin sa doktor sa mga health 
																							center na makikita sa maraming bahagi ng komunidad. Kalakip 
																							pa rito ang libreng mga gamot na kailangan para sa kanilang 
																							mga sakit. Maraming ina ang nakikinabang sa mga serbisyong 
																							ito. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Programa Laban sa Iba pang mga Sakit </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilang mga sakit gaya ng tuberkulosis ay madali nang 
																							malunasan sa tulong ng programa ng pamahalaan laban sa sakit 
																							na ito. Maliban sa walang bayad ang pagpapatingin, may mga 
																							gamot pang ibinibigay ang mga health center para sa tuluyang 
																							paggaling ng mga mamamayang may karamdamang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May programa rin sa pagpapalaganap ng impormasyon sa pag-iwas, 
																							tamang pagsugpo, at paggamot sa human immunodeficiency 
																							virus infection at acquired immune deficiency syndrome (AIDS). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy ang pangangalaga ng pamahalaan sa kalusugan 
																							ng mga mamamayan lalo na tuwing nalalapit ang tag-ulan 
																							kung saan maraming mga bata ang nagkakasakit. Kasama 
																							sa panlaban sa pagdami ng nagkakasakit na mga bata ang 
																							paglilinis sa kapaligiran tulad ng pagbobomba kontra lamok na 
																							may dalang sakit.</font></td>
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
														Mga Programa sa Edukasyon</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang mahalagang salik ang edukasyon sa pag-unlad ng 
																							mamamayan at sa pagsulong ng isang bansa. Mahalagang salik 
																							din ito sa pag-unlad ng 'standard' ng pamumuhay ng bawat 
																							mamamayang nakapag-aral.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng iba-ibang 
																							programang pang-edukasyon ng pamahalaan, natutugunan ang 
																							pangangailangan sa pagkatuto ng mga mamamayan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay kaisa sa mga bansang nagtataguyod ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">&quot;Education for All&quot;</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na naglalayong 
																							mapabuti ang kalidad ng edukasyon ng bawat Pilipino, bata 
																							man o matanda.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang tugon sa pandaigdigang programang ito 
																							at sa pambansang pangangailangan na mapaunlad ang sistema 
																							ng edukasyon sa bansa, may mga programa sa edukasyon na 
																							ipinatupad ang pamahalaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nangunguna sa mga ito ang Basic 
																							Education Program o kilalang 'Kinder to Grade 12' Program o 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'K-to-12 Program'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Nilalayon nitong magkaroon ang mga mag-aaral ng lubos 
																							at tuloy-tuloy na pagkatuto ng mga batayang kasanayan, at 
																							magkaroon ng kahandaan sa kolehiyo o pag-eempleyo. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">'day care centers'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> din sa maraming barangay na 
																							nangangalaga sa mga batang nag-uumpisa pa lamang matuto. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May programa rin para sa mga out-of-school youth (OSY) o 
																							yaong mga nahinto sa pag-aaral na pinangangalagaan naman 
																							ng Kagawaran ng Edukasyon sa pamamagitan ng programa 
																							nitong </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Abot-Alam'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Layunin ng programang ito na mabawasan 
																							ang mga OSY at maihanda sila sa pagnenegosyo o pageempleyo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binibigyan sila ng pagkakataong makapag-aral muli 
																							sa pamamagitan ng</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Alternative Learning System'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa mga oras at 
																							araw na libre sila o di naghahanapbuhay.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinaiigting din ang mga programa sa edukasyon para sa 
																							mga 'indigenous people' (IP) o mga katutubo nating mamamayan. 
																							Maliban sa 'literacy', layunin ding mapangalagaan at mapagyaman 
																							ang kultura ng mga IP. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinalalaganap din ng pamahalaan ang mga programa nito 
																							sa iskolarsyip para sa mahuhusay na mag-aaral ngunit walang 
																							sapat na panustos sa pag-aaral. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinaniniwalaang ang tao ay isang malaking yaman ng 
																							bansa. Kung kaya, kailangang malusog di lamang ang pisikal 
																							na pangangatawan, kundi gayon din ang kaniyang kaalaman 
																							sa pamamagitan ng pagkatuto o edukasyon at pagsasanay. 
																							Mahahalagang saligan ang mga ito ng pagsulong ng bansa sa 
																							larangan ng ekonomiya.</font></td>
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
														Mga Programang 
														Pangkapayapaan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kapayapaan ay nararanasan sa isang komunidad 
																							kung ang mga kasapi nito ay nagkakaunawaan at nagkakaisa 
																							ng mithiin. May mga pagkakataong hindi nakakamit ang 
																							kapayapaan dahil sa di pagkakaunawaan lalo na sa mga lugar 
																							na nakararanas ng kaguluhan. Gayon din, nakaaapekto ang 
																							kaguluhan sa kalagayang pang-ekonomiya ng isang komunidad. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mapanatili ang kaayusan at kaligtasan ng mga 
																							mamamayan, may mga ahensiya ang pamahalaan na tumutugon 
																							sa pangangailangang ito. Nagpapatupad din ito ng mga 
																							programang pangkapayapaan upang maiangat ang kalagayang 
																							pang-ekonomiya ng mga kasapi ng komunidad.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Ahensiya sa Kapayapaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sandatahang Lakas ng Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Armed Forces of the 
																							Philippines, AFP)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Sandatahang Lakas ng Pilipinas ang 
																							pangunahing lakas na tagapagtanggol ng bansa. Tungkulin nitong 
																							ipagtanggol ang bansa laban sa mga kaaway o mananakop, lokal 
																							man o banyaga, at pagpapanatili ng kaayusan at katahimikan 
																							sa bansa. Ang Sandatahan ay binubuo ng Hukbong Katihan 
																							(Army), Hukbong Dagat (Navy), at Hukbong Himpapawid (Air 
																							Force).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Department of National Defense</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (DND)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tungkulin nitong 
																							pangalagaan ang katahimikan sa loob at labas ng buong bansa 
																							at tiyakin ang seguridad nito laban sa mga panganib.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Lokal na Pamahalaan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Local Government Units, 
																							LGU)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang katahimikan at kaayusan sa mga lungsod at bayan 
																							ay kapayapaan na rin ng buong bansa. Tumutulong ang mga 
																							lokal na pamahalaan sa pagpapanatili ng kaayusan ng kanikanilang 
																							nasasakupan sa pamamagitan ng pagpapatupad 
																							ng mga ordinansa na naglalayon ng kapayapaan sa lugar na 
																							nasasakupan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pambansang Pulisya ng Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Philippine National 
																							Police, PNP)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang PNP ay ang lakas ng hanay ng kapulisan 
																							ng bansa. Sila ang kaakibat ng mga lokal na pamahalaan sa 
																							pagsugpo sa mga krimen at paghuli sa mga taong lumalabag 
																							sa batas. Katulong pa rin sila sa pagpapatupad ng mga batas 
																							trapiko.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Iba pang Programang Pangkapayapaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pa sa mga programang pangkapayapaan ng pamahalaan 
																							ay ang &quot;Payapa at Masaganang Pamayanan&quot; o PAMANA. Ito ay 
																							isang balangkas at programa para sa kapayapaan at pag-unlad 
																							sa mga lugar na apektado ng kaguluhan at mga lugar na sakop 
																							ng umiiral na mga kasunduang pangkapayapaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May pitong 
																							lugar at rehiyon ang nakikinabang sa programang ito kasama 
																							na ang Zamboanga-Basilan-Sulu-Tawi-Tawi (Zambasulta) at 
																							Cordillera. Layunin ng programang ito na: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. mapaunlad ang 
																							kabuhayan at pagkakataon para makapagtrabaho sa mga lugar 
																							na mahihina at may kaguluhan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. palakasin ang kakayahan ng 
																							mga lokal na pamunuan at isulong ang mga plano at programa 
																							nito sa kapayapaan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. hikayatin ang mga mamamayang 
																							makiisa sa pagsusulong ng kapayapaan at kaunlaran ng kanilang 
																							komunidad.</font></td>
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
														<font face="Arial" size="5" color="#800080">
														Mga Programa sa Ekonomiya</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ekonomiya ay sitwasyong pangkabuhayan ng isang 
																							bansa. Sa pamamagitan nito, nalalaman kung ang isang bansa 
																							ay maunlad, papaunlad, o mahirap. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpapabuti sa ekonomiya ng bansa ay binibigyan ng 
																							prayoridad ng ating pamahalaan. Maliban sa pagpapaunlad sa 
																							panloob na ekonomiya, nakikipag-ugnayan ito sa ibang bansa 
																							bilang karagdagang seguridad na pang-ekonomiya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginagawa 
																							ito sa pamamagitan ng pagsasagawa ng mga programa upang 
																							makaakit ng mamumuhunan, malinang ang panluwas na 
																							pamilihan, mapaunlad ang turismo, makalikom ng mga 
																							impormasyon, at mapadali ang pagtanggap ng tulong mula sa 
																							ibang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakasalalay sa mga programang pang-ekonomiya ang 
																							pag-unlad ng bansa. Kaya upang maging tiyak at maayos ang 
																							ekonomiya, masusing isinaad sa Saligang Batas ang tatlong 
																							layunin sa pagtataguyod ng pambansang ekonomiya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga 
																							ito ay ang: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. makatarungang pamamahagi ng kita, pagkakataon, 
																							at kayamanan, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. patuloy na paglaki ng produksiyon ng kalakal 
																							at paglilingkod para sa taong bayan, at  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pinalawak na 
																							kasaganaan na susi sa pagtaas ng antas ng pamumuhay ng tao 
																							lalo na ang mga kapus-palad. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan ay mayroon ding mga patakarang 
																							pang-ekonomiya na nagsisilbing gabay sa pagtataguyod ng 
																							mga programang pangkaunlaran ng bansa. Kasama rito ang:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. 
																							pangangalaga sa mga manggagawa, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pangangalaga sa mga 
																							kalakal at industriyang lokal,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagpapaunlad ng agrikultura, 
																							kagubatan, yamang tubig, at yamang mineral, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. paghikayat 
																							ng mga pribadong negosyo, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pangangasiwa ng monopolyo, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. pagpapaunlad ng lingkurang-bayan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangangalaga sa mga Manggagawa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangangalaga sa mga Pilipinong manggagawa at 
																							mangangalakal ay binibigyang-pansin laban sa mga di kanaisnais 
																							na gawaing pangkalakalan. Ilan dito ay ang panggagaya 
																							at paggamit ng pangalan ng umiiral o mabiling produkto. 
																							Hinihikayat ang pagbubuo ng produkto na may kahusayan 
																							at kalidad upang mapantayan ang mga poduktong mula sa 
																							ibang bansa. Hinihikayat din ang taong bayan na tangkilikin 
																							ang sariling mga produkto bilang inspirasyon at suporta sa 
																							mangangalakal na Pilipino.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangangalaga sa mga Lokal na Industriya at Kalakal </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga patakaran ang pamahalaan para sa pangangalaga 
																							sa mga lokal na industriya at kalakal. Isa na rito ang pagkontrol sa 
																							paglalabas at pag-aangkat ng mga produkto. May mga patakaran 
																							din laban sa pagpupuslit o smuggling. Ang pagpupuslit ay iligal 
																							o di sang-ayon sa batas na pagpapasok at pagluluwas ng mga 
																							kalakal buhat sa ibang bansa at palabas ng ating bansa. Hindi 
																							ito dumaan sa tamang propeso kung kaya’t walang naipataw na 
																							buwis na isang malaking kabawasan sa kita ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binibigyang-pansin din ng pamahalaan ang pangangalaga 
																							sa halaga ng mga produkto. Upang maisakatuparan 
																							ito, binuo ang Sanggunian sa Pagsubaybay sa Presyo. Gawain 
																							ng ahensiyang ito na subaybayan ang halaga ng mga bilihin 
																							upang maiwasan ang hindi makatuwirang pagtaas ng mga 
																							ito. Bukod dito, nagpalabas din ng Consumer Price Index, 
																							isang paraan upang ipaalam sa publiko ang nagaganap na 
																							pagbabago sa halaga ng iba’t ibang bilihin at pagpapahayag 
																							ng mga posibleng produkto na mayroon sa pamilihang bayan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpapaunlad ng Agrikultura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang agrikultura ay isang mahalagang pinagkukunan ng kita 
																							ng bansa kahit noon pa man. Kaya naman, bilang pagpapaunlad 
																							sa sektor na ito, binibigyan ng pamahalaan ng suporta ang mga 
																							magsasaka gaya ng pagtuturo at pagsasanay sa kanila hinggil sa 
																							makabagong mga paraan sa pagsasaka. Maraming magsasaka rin 
																							ang tinuturuan ng mga ahensiya ng pamahalaan sa agrikultura 
																							ng paggamit sa mga pananim ng organic fertilizer at mga 
																							pesticide na walang halong kemikal. Ito’y upang mapanatiling 
																							mataba ang lupa para sa susunod na pagtatanim. Layunin ng 
																							pamahalaang mapalaki ang ani ng mga sakahan nang sa gayon 
																							ay lumaki rin ang kita ng mga magsasaka, gayon din ng bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging malaking tulong sa mga magsasaka ang pagtitibay 
																							ng Batas Republika Blg. 6657 o ang Comprehensive Agrarian 
																							Reform Program (CARP) sa panahon ng panunungkulan ng 
																							dating Pangulong Corazon C. Aquino. Layunin ng programang 
																							ito na mabigyan ang mga magsasaka ng sarili nilang lupang 
																							sasakahin at sisinupin. Sa pamamagitan ng mga suporta at 
																							programang ito ng pamahalaan, inaasahang uunlad di lamang 
																							ang kabuhayan ng mga magsasaka kundi pati na rin ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpapaunlad ng Kagubatan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dalawang mahalagang tugon ang binuo ng pamahalaan 
																							para sa pangangalaga ng kagubatan. Ang una ay ang 
																							reforestation o ang muling pagtatanim sa mga lugar na 
																							pinutulan ng mga puno. Itinayo ng pamahalaan ang Pambansang 
																							Punlaan ng mga Puno at unti-unti, sa pamamagitan ng ibaibang 
																							ahensiya at institusyon, ay tinatamnan ang mga bahagi ng 
																							kagubatan na nakalbo na. Ang ikalawa ay ang pagbabawal sa 
																							mga pagtotrosong panluwas. Ang pagpapatupad ng Selective 
																							Logging o Total Log Ban ay naging isyu sa bansa na sa kalaunan 
																							ay pinagkasunduan din bilang tugon sa lumalaganap na 
																							suliranin sa kagubatan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpapaunlad ng Yamang Tubig </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nais ng pamahalaan na matugunan sa pamamagitan ng 
																							yamang tubig ang ilan sa mga pangunahing pangangailangan 
																							ng tao lalo na ng mga mangingisdang nakikinabang dito. 
																							Bilang tugon, nagkakaloob ang pamahalaan ng mga programa 
																							gaya ng pagsasanay para sa wastong pangangalaga at 
																							pagpapalaki ng mga fingerling at pagpapautang ng puhunan 
																							para sa kaugnay na mga negosyo. Gayon din, sa pamamagitan 
																							ng mga kooperatiba at mga lokal na pamahalaan, nagkakaloob 
																							din ang pamahalaan ng puhunan para sa pagbubuo ng maliit 
																							na pangisdaan o anumang hanapbuhay na may kinalaman sa 
																							yamang tubig.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpapaunlad ng Yamang Mineral 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kabundukan ng Pilipinas ay sagana sa iba-ibang 
																							uri ng mineral. Ngunit ang paglinang dito ay hindi ganap na 
																							naisasagawa ng pamahalaan dahil sa kakulangan sa kagamitan, 
																							puhunan, at kaalaman sa makabagong teknolohiya. Bagama’t 
																							nabibigyan ng pagkakataon ang ilang Pilipino na magmina sa 
																							makalumang paraan, binigyan ng pamahalaan ng permiso ang 
																							ilang korporasyong pag-aari ng dayuhan na mamuhunan sa 
																							paglinang ng mga mineral sa bansa. Kapalit ng permisong ito 
																							ay ang tulong teknikal mula sa mga dayuhan upang magkaroon 
																							ng malawakang eksplorasyon sa mga yamang mineral at 
																							pagpapaunlad at paggamit ng ilang kapakinabangan sa bansa 
																							tulad ng langis.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paghikayat ng mga Pribadong Negosyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maging ganap ang partisipasyon ng mamamayan sa 
																							pagtugon sa pambansang ekonomiya, hinikayat ng pamahalaan 
																							ang pagtatayo ng mga korporasyon, kooperatiba, samahan, 
																							at mga negosyong pag-aari ng pribadong mamamayan. Ang 
																							pamumuhunan ng maliliit na negosyante ay binibigyang-puwang 
																							ng pamahalaan upang makatulong sa pag-angat ng ekonomiya 
																							ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangangasiwa sa Monopolyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakaroon ng monopolyo ay iniiwasan ng pamahalaan 
																							dahil naghahatid ito ng hindi makatarungang kompetisyon. 
																							Naging patakaran na ng pamahalaan na pangasiwaan ang mga 
																							ganitong kompanya o di kaya ay tuluyan nang pagbawalan ang 
																							pananatili ng mga ito. 
																							Ang monopolyo ay ang pagkontrol at pagtustos ng iisang 
																							kompanya ng isang uri ng produkto. Isang halimbawa nito ay ang 
																							Meralco dahil ito lamang ang tanging tagatustos ng elektrisidad 
																							sa bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpapaunlad ng Lingkurang-Bayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lingkurang-bayan ay mga pampublikong pasilidad na 
																							bukas sa sinumang mamamayan ng bansa na may kaalaman 
																							at kakayahang magpatakbo ng negosyo. Halimbawa ay ang 
																							pagnanais na magbukas ng linya ng sasakyang pampubliko. 
																							Nagbibigay ng pahintulot ang pamahalaan sa pamamagitan 
																							ng prangkisa. Ang prangkisa ay permiso na ibinibigay sa isang 
																							tao o korporasyon na mamamahala o magsisimula ng isang 
																							lingkurang-bayan, maliit man ito o malaki. Maaari ding humingi 
																							ng prangkisa ang korporasyon o samahan mula sa pamahalaan 
																							kung 40 bahagdan ng puhunan ay pag-aari ng dayuhan at ang 
																							60 bahagdan ay pag-aari ng mga Pilipino. Ang pangangasiwa 
																							nito sa lingkurang-bayan ay tatagal ng 50 taon. Ang ganitong 
																							patakaran sa pangangalakal ay nakasaad sa Saligang Batas ng 
																							Pilipinas bilang proteksiyon sa mga Pilipinong mangangalakal.</font></td>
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
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Programang</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pang-impraestruktura</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mapabilis ang kaunlaran ng ekonomiya at makalikha 
																							ng maraming trabaho, lalo na sa mga lalawigan, nagbibigay ang 
																							pamahalaan ng kaukulang pondo para sa mga proyektong pangimpraestruktura, 
																							na kinabibilangan ng: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. mga 'national roads' at mga 
																							tulay, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. mga paliparan, daungan, at mga parola,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. mga silid-aralan 
																							at iba pang pasilidad na pang-edukasyon, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. mga sistema ng malinis 
																							na tustos ng tubig, irigasyon, at 'post-harvest facilities', at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. mga 
																							estruktura para sa pagpigil sa baha (flood control) at proteksiyon 
																							ng mga burol. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang P141.8 bilyong badyet noong 2011 ay ginawang P182.2 
																							bilyong total budget para sa impraestruktura ng gobyerno sa 2012 National Budget. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Department of Education (DepEd) ay nagtatayo at nagkumpuni ng mga silid-aralan, pati na ang mga pasilidad para sa tubig at sanitasyon sa mga pampublikong paaralan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinahusay naman ng Department of Transportation and 
																							Communication (DoTC) ang mga paliparan, daungan, at iba 
																							pang sistema ng transportasyon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinimulan din ng Pasig River 
																							Rehabilitation Commission ang rehabilitasyon at pagpapaunlad 
																							ng Ilog Pasig at kaakibat nitong mga estero.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Autonomous 
																							Region in Muslim Mindanao ay nagpatupad naman ng mga 
																							proyektong pang-impraestruktura sa pamamagitan ng pagtatayo 
																							ng mga lansangan, mga tulay, at water supply sa buong rehiyon. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong taong 2012, sinimulan ang Public-Private Partnership 
																							(PPP) program ng administrasyong Aquino at 16 na proyekto ang 
																							nasimulan dahil dito. Nakipagnegosasyon din ang pamahalaan 
																							para sa Chinese-funded North Rail contract upang matugunan 
																							ang pangangailangan ng bansa sa transportasyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Japan, sa pamamagitan ng Japan International 
																							Cooperation Agency, ay nagpondo na halos Php46.88 bilyon para 
																							sa flood control at mga proyekto sa irigasyon at mga daan sa 
																							buong bansa. Pinondohan nito ang pitong proyekto-apat para 
																							sa DPWH, dalawa sa National Irrigation Administration, at isa 
																							na ipinatupad naman ng DAR. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangangasiwaan ng National Telecommunications 
																							Commission (NTC) ang paggamit ng mga 
																							makabagong teknolohiya na nakapagpapabilis sa komunikasyon 
																							ng mga tao. Nakatutulong sa mabilis na pag-uugnayan ng mga 
																							tao ang telepono, cellular at mobile phone, computer, internet, at 
																							fax machine. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga proyektong pang-impraestruktura ng pamahalaan 
																							na ipinatupad at ipatutupad pa, inaasahan na pasisiglahin 
																							nito ang mga gawain sa maraming lungsod at lalawigan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							mga trabahong lilikhain ay makatutulong sa pagpapaangat ng 
																							kalidad ng pamumuhay ng mga Pilipino. Ang maraming trabaho 
																							ay nangangahulugan din ng mas maraming pagkain sa mesa, 
																							karagdagang kita para sa edukasyon ng mga kabataan, at mas 
																							maraming gawain upang sumigla ang mga komunidad.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center"><b>
														<font face="Arial" size="5" color="#800080">
														Iba pang mga Programa</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglilingkod sa mga Bata at Matatanda </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagbibigay ng pangangalaga at paglilingkod ang 
																							pamahalaan sa mga inaabuso at inabandona o pinabayaang bata. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Republika Bilang 7610 ay nagbibigay sa mga bata ng 
																							natatanging proteksiyon laban sa pang-aabuso, pagsasamantala, 
																							at diskriminasyon. Magkatuwang ang Kagawaran ng Hustisya 
																							(Department of Justice o DOJ), Komisyon sa Karapatang Pantao 
																							(Commission on Human Rights, CHR), at Department of Social 
																							Welfare and Development (DSWD) sa pagpapatupad ng batas na 
																							ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumutulong din ang DSWD sa mga batang inabuso, ulila, 
																							inabandona, mga batang lansangan, at mga batang nasa gitna 
																							ng dalawang pangkat na nag-aaway. Sa DSWD pansamantalang 
																							inilalagak ang mga batang may ganitong suliranin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May Golden Acres naman para sa matatandang walang 
																							kumukupkop na kamag-anak. May Batas Republika Bilang 
																							7432 naman na ipinatutupad para makatanggap ng pribilehiyo 
																							sa mga restawran, pagbili ng gamot, pamasahe sa pampublikong 
																							sasakyan, at iba pa, ang matatandang mamamayan o mga senior 
																							citizen.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pabahay 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinisikap ng pamahalaan na mabigyan ng disenteng tirahan ang mga mamamayan lalo na yaong maliliit ang kita. Malaking tulong para sa mamamayan ang mga murang pabahay na ipinatatayo ng pamahalaan. Sa ating bansa lalo na sa Metro Manila, nagtayo ng mga pabahay ang pamahalaan at dito inilipat ang mga impormal na naninirahan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga ahensiyang tumutulong sa proyektong pabahay ng pamahalaan. Nagkakaroon ng murang pabahay ang mga mamamayang maliit lamang ang kinikita o sahod sa tulong ng Government Service Insurance System (GSIS), Social Security System (SSS), PAG-IBIG Fund, at National Housing Authority (NHA).</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagtulong sa mga Biktima ng Kalamidad </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakararanas ang Pilipinas ng iba-ibang kalamidad tulad ng bagyo, baha, sunog, lindol, at pagputok ng bulkan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng mga sakuna, ang pangunahing ahensiyang nagtataguyod sa kapakanan ng mga mamamayan ay ang National Disaster Risk Reduction and Management Council (NDRRMC). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangunguna ng lokal na pamahalaan (local government units) ay ginagampanan nila ang kani-kanilang mga tungkulin habang nakikipag-ugnayan sa mga ahensiyang tulad ng DSWD, Metro Manila Development Authority (MMDA) at Philippine Atmospheric, Geophysical, and Astronomical Services Administration (PAGASA). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang NDRRMC ang nagsisilbing tagapag-ugnay ng ibaibang ahensiya ng pamahalaan o pribadong institusyon upang mabigyan agad ng tulong ang mga taong naapektuhan ng kalamidad.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang DSWD naman ay agarang nagbibigay ng tulong sa mga biktima ng kalamidad kabilang na ang pagkain, damit, at iba pang pangangailangan o serbisyo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Transportasyon at Komunikasyon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinauunlad din ng pamahalaan ang transportasyon at komunikasyon sa iba-ibang dako ng bansa upang maging mabilis ang pagluluwas ng mga produkto.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpapagawa ng mga daan, tulay, underpass, overpass, skyway, daang-bakal, at tunnel na nag-uugnay sa mga lalawigan at hiwa-hiwalay na pulo ng ating bansa. Pinalawak din ang mga kalsada o nautical highway upang mas maging mabilis ang pagbibiyahe at pagluluwas ng mga kalakal. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangangasiwaan ng Kagawaran ng Pagawaing-Bayan at Lansangan (Department of Public Works and Highways, DPWH) ang pagbubukas at paggawa ng mga daan at tulay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Land Transportation Office (LTO) ang namamahala sa pagrerehistro ng mga sasakyan upang mapangalagaan ang buhay at kaligtasan ng mga mamamayan habang naglalakbay.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Malinis at Maayos na Pagkain </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga ahensiya rin na sumusubaybay sa presyo at kalidad ng bilihing pagkain at gamot. Ito ay ang National Food Authority (NFA) at ang Bureau of Foods and Drugs (BFAD). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatayo rin ng mga pamilihang bayan o palengke ang pamahalaan. Dito ipinagbibili ang mga pagkain at iba pang produkto na kailangan ng mga mamamayan. Tinitiyak ng mga inspektor sa mga palengkeng ito na ang mga itinitinda rito ay maayos at malinis, hindi magiging sanhi ng pagkakasakit, at may tamang halaga.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagtulong sa mga Taong May Kapansanan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang National Council on Disability Affairs (NCDA) ang inatasan ng pamahalaan upang bumalangkas ng mga patakaran at makipag-ugnay sa mga gawain ng lahat ng mga ahensiya, publiko o pribado, tungkol sa mga isyu ng kapansanan at alalahanin. Gaya ng nabanggit, ang NCDA ay naatasan upang manguna sa mga programa para sa mga taong may mga kapansanan at maghatid ng mga serbisyo sa mga sektor. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang NCDA ay naatasan din upang subaybayan ang pagpapatupad ng ilang mga batas upang matiyak ang proteksiyon sa mga sibil at politikal na mga karapatan ng taong may kapansanan (persons with disabilities, PWDs) sa bisa ng Republic Act No. 7277 (Magna Carta for Disabled Persons), Batas Pambansa Blg. 344 (Accessibility Law), Republic Act 6759 (White Cane Act), at ILO Convention No. 159 (Vocational Rehabilitation of Persons with Disabilities).</font></td>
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