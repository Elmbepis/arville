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
<title>Mga Likas na Yaman ng Iba't Ibang Rehiyon - Araling Panlipunan sa 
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
										Mga Likas na Yaman</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										ng Iba't Ibang 
										Rehiyon</font></span></p>
										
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
														Mga Likas na 
														Yaman</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng Rehiyon III</font></b></font><font face="Arial" style="font-size: 18pt">
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon III</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay kilala sa tawag na
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Gitnang Luzon</font><font face="Verdana" style="font-size: 13pt" color="#333333">.
																							Matatagpuan dito ang mga bundok at ilang mga lugar na
																							nakalapat sa mga baybaying dagat. Binubuo ang Rehiyon III ng
																							mga lalawigan ng Bataan, Bulacan, Nueva Ecija, Pampanga,
																							Tarlac, Aurora at Zambales.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Gitnang Luzon ang pinakamalawak na kapatagan sa
																							Pilipinas. At dahil ang lupain nito ay patag, ang pangunahing
																							ikinabubuhay ng mga mamamayan dito ay ang pagsasaka. Ito ang dahilan kung bakit nangunguna ang Gitnang Luzon
																							sa pag-aani ng palay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang rehiyong ito ang tinaguriang 'Kamalig ng Pilipinas' o 'Rice
																							Granary of the Philippines'. Nangunguna rin ang Rehiyon III sa
																							pagtatanim ng tubo. Sa lahat ng lalawigan nito, Nueva Ecija ang
																							umaani ng pinakamaraming palay sa rehiyon kaya tinatawag
																							itong 'Bangan ng Palay'.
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan din sa rehiyon ang maraming minahan. May
																							malaking deposito ng 'chromite' sa Zambales, tanso at asbestos sa
																							Tarlac, at luwad sa Pampanga.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangingisda ay isa rin sa
																							pinagkukunan ng kabuhayan ng mga
																							Zambal (mamamayan ng Zambales). Ang mga lalawigang malapit sa
																							tabing-dagat tulad ng Bataan ay kilala
																							naman sa paggawa ng asin at
																							bagoong na isda.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ibang mga anyong tubig na makikita sa rehiyon ay ang
																							mga Ilog Pampanga, Ilog Pasig-Potrero, Ilog Agno, at Ilog Angat
																							na pawang pinagkukunan ng patubig sa mga pananim, tubig
																							inumin, elektrisidad at ibang pang kalakal na siya ikinabubuhay
																							ng mga tao sa mga tabi nito. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Bundok Arayat (Pampanga), Bundok Samat (Bataan), Bundok Mariveles (Bataan), at Bulkang Pinatubo
																							(nasa pagitan ng Pampanga at Zambales) ay mga pangunahing
																							pinagkukunan ng likas yaman ng Gitnang Luzon katulad ng mga
																							tabla, mineral, at pagkain. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ikukumpara sa produksyon ng mga
																							produkto sa buong bansa, malaki ang naiaambag ng Rehiyon III sa
																							mga produktong pang-agrikultura.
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
														Mga Likas na 
														Yaman</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng Rehiyon IV-A at IV-B</font></b></font><font face="Arial" style="font-size: 18pt">
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ang malaking bahagi ng Gitnang Luzon ay
																							kapatagan, maraming likas yaman din ang naiaambag ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Region IV-A</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">CALABARZON</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon IV-B</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">MIMAROPA</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga rehiyong ito ay mga pangunahing
																							daan ng kalakal mula Visayas at Mindanao hanggang Luzon. Dahil
																							sa magandang lokasyon ng mga lalawigan ng mga rehiyong ito,
																							napapabilis ang pagdadala ng iba't ibang kalakal sa iba't ibang
																							lalawigan ng bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit higit sa daanan ang mga lalawigan ng Timog
																							Katagalugan ay kilala rin sa tawag na 'Food Basket' dahil dito rin
																							nagmumula ang mga pangunahing kalakal na iniluluwas sa iba't
																							ibang lalawigan. Ito ang patunay na ang mga lupain at
																							karagatan sa rehiyon ay sagana, mataba at pinagkukunan ng
																							mga pangunahing pagkain.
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagama't mayaman ang likas yaman ng mga lalawigan sa
																							Rehiyon IV-A, ang pangunahing kabuhayan ng
																							karamihan ng lalawigan dito ay industriyal. Marahil dahil na rin sa
																							malapit ito sa Metro Manila kung kaya't maraming pabrika at oil
																							refinery ang makikita dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinatayang mahigit sa kalahati ng kabuhayan dito ay nasa industryal na sektor. Sa
																							madaling salita, ang karamihan sa mga nakatira dito ay pawang
																							nagtatrabaho sa mga opisina o pabrika. Gayunpaman, sa Region IV-A nangagaling ang ilang produktong pangagrikultura. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagaman ang Rehiyon IV-B ay binubuo ng mga isla, angkop
																							ang mga kapatagan sa iba't ibang lalawigan nito&nbsp; sa pagtatanim ng palay,
																							calamansi, niyog, at saging at pati na rin sa pag-aalaga ng baka at baboy.
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pangunahin pa rin sa pinagkukunang yaman ng rehiyon ang
																							dagat na nakapalibot sa mga islang kabilang sa rehiyon. Hindi
																							kaila ang likas yamang dagat ng rehiyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito
																							matatagpuan ang dalawa sa pinakamalalaking 'coral reefs' sa mundo - ang Tubataha Reef sa Palawan at ang Apo Reef sa Mindoro. Ang
																							mga 'reef' na ito ay nagsisilbing 'bahay' ng mga isda. Dahilan
																							marahil ito ng kasaganaan ng yamang dagat sa mga nabangit
																							na isla. </font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Talaan ng mga Likas</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														na Yaman
														ng </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Luzon</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<div align="center">
																								<table border="1" width="92%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30" bordercolor="#C0C0C0">
																									<tr>
																										<td width="183" align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Rehiyon</font></td>
																										<td align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Likas na Yaman</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon I:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Rehiyon ng Ilocos</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">tabako, bigas, saging, mais, <br>
																										kakaw, kape, tubo, 'root crops', cottons, 'seafoods', ginto</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon II:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Lambak ng Cagayan</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">tabako, prutas, palay, gulay, kakaw, kape, 'root crops', sibuyas, rattan, kawayan</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon III:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Gitnang Luzon</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">palay, niyog, mangga, sibuyas, saging, kamatis, patatas, tubo, mais, 'seafoods', ginto</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon IV-A:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> CALABARZON</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">niyog, palay, mais, tubo, kape, lansones, kakaw, dalandan, pinya, abokado, 'seafoods', saging, mani, rattan, asin, kamote, manok, baka, baboy, ginto, nikel, at tanso</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon IV-B:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> MIMAROPA</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">niyog, palay, kalamansi, mais, tubo, kape, lansones, dalandan, kakaw, pinya, abokado, 'seafoods', saging, mani, rattan, asin, kamote, manok, baka, baboy, ginto, nikel, at tanso</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon V:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Rehiyon ng Bicol</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">niyog, palay, pili, isda, saging, baka, abaka, troso, pilak, tanso, ginto</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">CAR:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Cordillera Administrative Region</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">'strawberry', palay, carrots, pipino, repolyo, patatas, sayote, bitsuelas, kamatis, baka, kawayan, apog, rattan, tanso, pilak, ginto, tanso, zinc</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">NCR:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> National Capital Region</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">yamang-tao at mga iba't ibang industriya</font></td>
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
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Talaan ng mga Likas</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														na Yaman
														ng </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Visayas</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<div align="center">
																								<table border="1" width="92%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30" bordercolor="#C0C0C0">
																									<tr>
																										<td width="183" align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Rehiyon</font></td>
																										<td align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Likas na Yaman</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon VI:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Kanlurang Visayas</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">tubo, asukal, isda, palay, mais, munggo, kape, niyog, tabako, saging, kamoteng-kahoy, ginto, tanso, manganese, chromite</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon VII:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Gitnang Visayas</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">mais, niyog, tubo, palay, isda, mangga, tabako, mani, apog, troso, marmol, manganese, tanso</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon VIII:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Silangang Visayas</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">palay, tubo, mais, 'root crops', niyog, isda, tabako, patatas, mangga, apog, bakal, tanso</font></td>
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
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Talaan ng mga Likas na</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Yaman
														ng Mindanao</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<div align="center">
																								<table border="1" width="92%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30" bordercolor="#C0C0C0">
																									<tr>
																										<td width="183" align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Rehiyon</font></td>
																										<td align="center">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Likas na Yaman</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon IX:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Tangway ng Zamboanga</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">goma, niyog, mga halamang sitrus, isda, baka, kalabaw, kabayo, baboy, tupa, kambing, manok, banig, talaba</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon X:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Hilagang Mindanao</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">baboy, baka, kambing, isda, palay, mais, niyog, pinya, kape, saging, mangga, lansones, kakaw, abaka, tabako, apitong, tangile, goma, ginto, tanso, bakal, nikel,</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon XI:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Rehiyon ng Davao</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">mais, palay, saging, kamote, kape, kamoteng-kahoy, durian, pinya, 'sorghum', niyog, manok, isda, lauan, narra, mayapis, apitong, marguey, tanso, chromite, nikel, kobalt</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon XII:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Gitnang Mindanao</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">palay, mais, 'root crops', niyog, kape, durian, abokado, 'sorghum', tabako, abaka, silicon, tanso, tuna</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon XIII:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> CARAGA</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">mangga, saging, gulay, 'oil palms',&nbsp; diamante, ginto, 'limestone', silica, bato, guano, buhangin, 'phosphate'</font></td>
																									</tr>
																									<tr>
																										<td width="183">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#990000">ARMM:</font><font face="Verdana" style="font-size: 13pt" color="#800080"> Autonomous Region in Muslim Mindanao</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 13pt" color="#333333">cassava, palay, mais, saging, durian, niyog, 'seaweeds', isda, pating, barracuda, pawikan, tanso</font></td>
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