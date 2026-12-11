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
<title>Panahon ng 'Renaissance' - Araling Panlipunan sa KPluz.com</title>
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
										Panahon ng 'Renaissance'</font></span></p>
										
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
														Pag-usbong at Paglaganap</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng Renaissance</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kahulugan ng Renaissance</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Renaissance'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Renasimiyento'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang panahon sa Europa kung kailan lumagablab ang pagnanais ng mga Europeong lalong pabutihin ang kanilang mga sarili at linangin ang kanilang kultura sa iba't-ibang larangan tulad ng sining, literatura, agham, pilosopiya, pulitika, at iba pa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ibig sabihin ng katagang 'renaissance' sa Prenases ay </font><font face="Verdana" style="font-size: 13pt" color="#990000">'muling pagsilang'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang panahong ito ay naganap mga dakong ika-14 hanggang ika-17 siglo. Sinasabing ito ang nagsilbing tulay sa pagitan ng Gitnang Panahon at Modernong Panahon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masasabing ang 'Renaissance' ay isang kilusang kultural at intelektuwal na naglayong ibalik ang kagandahan ng kultura ng mga sinaunang kabihasnan ng Gresya at Roma sa pamamagitan ng pag-aaral ng kanilang panitikan at kultura.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'Renaissance' ay nagsimula sa Italya bago ito lumaganap sa buong Europa noong ika-16 na siglo. Ito ay unang napansin sa pag-usbong ng realismo sa sining at pag-aaral ng mga obra ng mga Romano at Griyegong iskolar at manunulat. Dito rin nagsimula ang Repormasyon at kontra-Repormasyon sa Europa.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pag-usbong ng Renaissance</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagwawakas ng Gitnang Panahon, nagkaroon ng bagong kapangyarihan ang mga hari habang ang kapangyarihan naman ng Simbahan ay sinimulang tuligsain. Tuluyan na ring nagwakas ang mga digmaan, epidemya, at suliraning pang-ekonomiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di naglaon, umusbong ang interes ng mga Italyanong&nbsp; mag-aral ng kultura ng mga sinaunang kabihasnan ng Gresya at Roma. Isinilang din ang kaisipang dapat bigyan ng mas malaking importansya ang kakayahan ng mga tao kaysa sa paniniwala sa mga bagay na supernatural.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagbibigay ng matimbang na halaga sa mga interes, kakayahan, at kapakanan ng mga tao ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'humanism'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang tawag sa pag-aaral ng 'humanism' ay </font><font face="Verdana" style="font-size: 13pt" color="#990000">'humanities</font><font face="Verdana" style="font-size: 13pt" color="#333333">' at ang mga iskolar na nanguna sa pag-aaral nito ay tinawag na humanista o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'humanists'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong mga panahong iyon, maraming Italyano na ang yumaman nang dahil sa pangangalakal. Nanguna ang mga maharlikang angkan ng Italya sa pagtataguyod ng mga taong mahusay sa sining at masigasig sa pag-aaral. Isa itong salik kung bakit umusbong ang 'Renaissance' sa Italya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalagang papel din ang ginampanan ng mga unibersidad sa Italya sa pagpapanatiling buhay ng mga kulturang klasikal ng mga sinaunang Griyego at Romano.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagkalat ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Renaissance sa Europa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nasangkot ang Italy sa digmaan nang salakayin ito ni Haring Charles VIII ng Pransiya noong 1494. Tumulong ang Espanya sa Italya upang mapaalis ang Pransiya sa Naples, na noo'y sinakop ng Pransiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpunta ng mga Pranses at Espanyol sa Italya noong panahon ng digmaang ito ang nagbukas sa kanilang mga mata sa kagandahan ng sining at arkitektura ng Italya. Bunga nito,dinala ni King Charles VIII ang 'Italian Renaissance' sa Pransiya noong 1495. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-imbento ng Alemang si Johannes Gutenberg noong 1450 ng palimbagan ay isang mahalagang salik sa pagpapalaganap ng 'Renaissance' sa buong EUropa. Nagbigay-daan ito sa mabilis na pagpapakalat ng mga ideya't kaisipang nakasulat.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpapadala sa Italya ng mga iskolar mula sa ibang bansa upang mag-aral sa mga unibersidad ng Italya ay nakaimpluwensiya rin sa pagkalat ng 'Renaissance'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga bansang narating ng kilusang 'Renaissance'&nbsp; ang France, England, Germany, Hungary, Netherlands, Poland, at iba pa.</font></td>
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
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Ambag ng </font></b>
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Renaissance</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														sa Sangkatauhan</font></b></font></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpipinta at&nbsp; Eskultura</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Michelangelo Bounarotti (1475-1564) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Michelangelo ang pinakasikat na iskultor ng Renaissance. Ang una niyang obra maestra ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Estatwa ni David</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sa paanyaya ni Papa Julius II, ipininta niya sa </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Sistine Chapel</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng Katedral ng Batikano ang kuwento sa Banal na Kasulatan tungkol sa pinagmulan ng sandaigdaigan hanggang sa pagbaha. Pinakamaganda at pinakabantog niyang likha ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'La Pieta'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang estatwa ni Kristo pagkatapos ng&nbsp; Kanyang Krusipiksyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Leonardo da Vinci (1452-1519)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang hindi malilimutang obra maestra ni da Vinci ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Huling Hapunan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'The Last Supper', na nagpakita ng huling hapunan ni Kristo kasama ang Kanyang labindalawang disipulo. Siya rin ang nagpinta ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mona Lisa</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si da Vinci ay isang henyong maraming nalalaman sa iba’t ibang larangan. Hindi lang siya kilalang pintor, kundi isa ring arkitekto, iskultor, inhinyero, imbentor, siyentista, musikero at pilosoper. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Raphael Santi (1483-1520) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Rapahel ay tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Perpektong Pintor'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Marami ang nagsasabing siya ang pinakamahusay na pintor ng Renaissance. Kilala sa pagkakatugma at balanse o proporsiyon ng kanyang mga likha. Ilan sa&nbsp; kanyang tanyag na gawa ang Obra Maestrang 'Sistine Madonna', 'Madonna and the Child' at 'Alba Madonna.'</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Panitikan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Francesco Petrarch (1304-1374)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Petrarch ang tinaguriang 'Ama ng Humanismo'. Sinulat niya sa Italyano ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Songbook'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang koleksiyon ng mga sonata ng pagibig sa pinakakamahal niyang si Laura. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Giovanni Boccacio (1313-1375)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Boccacio ay matalik na kaibigan ni Petrarch. Ang&nbsp; kanyang pinakamahusay na panitikang piyesa ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Decameron'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang tanyag na koleksyon na nagtataglay ng isandaang (100) nakatatawang salaysay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">William Shakespeare (1564-1616)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Shakespeare ang tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Makata ng mga Makata'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Siya ay naging tanyag na manunulat sa Ginintuang Panahon ng England sa pamumuno ni Reyna Elizabeth I. Ilan sa mga sinulat niya ang mga walang kamatayang dula gaya ng Julius Caesar, Romeo at Juliet, Hamlet, Anthony at Cleopatra, at Scarlet. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Desiderious Erasmus (c.1466-1536)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Erasmus ang tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Prinsipe ng mga Humanista'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Siya ang may-akda ng 'In Praise of Folly' kung saan tinuligsa niya ang hindi mabuting gawa ng mga pari at mga karaniwang tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Niccolo Machiavelli (1469-1527)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Machiavelli ay isang diplomatikong manunulat ng Florence sa Italya. Siya ang may-akda ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'The Prince'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Napapaloob sa aklat na ito ang dalawang prinsipyo: 1)'Ang layunin ay nagbibigay ng katuwiran sa pamamaraan.' at 2) 'Wasto ang nilikha ng lakas.' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Miguel de Cervantes (1547-1616)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa larangan ng panitikan, isinulat niya ang nobelang 'Don Quixote de la Mancha,' aklat na kumukutya at ginagawang katawa-tawa sa kasaysayan ang kabayanihan ng mga kabalyero noong Medieval Period.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Agham</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Nicolas Copernicus (1473-1543)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilahad ni Nicolas ang Teoryang Heliocentric: &quot;Sa pag-ikot ng daigdig sa aksis nito, kasabay ng ibang planeta, umiikot ito sa paligid ng araw.&quot; Pinasungalingan ng teoryang ito ang tradisyonal na pag-iisip na ang mundo ang sentro ng sansinukob, na matagal ding tinangkilik ng simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Galileo Galilei (1564-1642)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Galileo ay isang astronomo at matematiko noong 1610. Malaki ang naitulong ng&nbsp; kanyang naimbentong teleskopyo para mapatotohanan ang Teoryang Copernican. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Sir Isaac Newton (1642-1727)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higante ng siyentipikong Renaissance si Isaac Newton. Sang-ayon sa&nbsp; kanyang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Batas ng Universal Gravitation'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang bawa't planeta ay may&nbsp; kanya-kanyang lakas ng grabitasyon at siyang dahilan kung bakit nasa wastong lugar ang kanilang paginog. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinaliwanag niya na ang grabitasyong ito ang dahilan kung bakit bumabalik sa lupa ang isang bagay na inihagis pataas. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Iba Pang Larangan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Filippo Brunelleschi (1377-1446)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Filippo Brunelleschi&nbsp; ang itinuturing ng marami bilang unang </font><font face="Verdana" style="font-size: 13pt" color="#990000">arkitekto</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong panahon ng 'Renaissance'. Unang nagsanay bilang panday-ginto sa Florence, si Brunelleschi ay naging interesado sa larangan ng architekura. Naglakbay siya sa Roma upang pag-aralan ang mga lumang gusali rito. Isa sa kanyang mga naiambag ay ang pag-aarkitekto ng simboryo ng Florence Cathedral.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Thomas More (1478-1535) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Thomas More ang Ingles na 'statesman' na sumulat ng aklat na pinamagatang 'Utopia'. Ito ay tungkol sa mga kaugaliang panlipunan at pulitikal ng isang kathang-isip na pamayanan.&nbsp; </font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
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