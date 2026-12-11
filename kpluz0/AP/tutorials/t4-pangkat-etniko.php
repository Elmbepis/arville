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
<title>Mga Pangkat Etniko sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Mga Pangkat Etniko sa Pilipinas</font></span></p>
										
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
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Panimula</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang yamang tao ng Pilipinas ay ang mga mamamayan nito na matatagpuan sa iba’t ibang bahagi ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iba-iba ang pangkat na kinabibilangan ng mamamayang Pilipino. Dulot ito ng pagiging kapuluan ng bansa kung kaya’t ang mga Pilipino ay nabuo mula sa iba’t ibang pangkat. Bawat pangkat ay may sariling kultura na naging tatak ng kanilang pagkakakilanlan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kultura ay uri at paraan ng pamumuhay ng mga tao sa isang lugar na nagpapakita ng kanilang paniniwala, kagamitan, moralidad, batas, tradisyon, sining, relihiyon, kaugalian, pamahalaan, at kaalaman o sistema ng edukasyon. Magkakatulad ang kanilang wika at paraan ng pamumuhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinatalakay sa ibaba ang ilan sa mga pangkat etniko sa iba’t ibang rehiyon sa Pilipinas at kanilang katangiang kultural.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Mayoryang Pangkat</font></b></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Etniko sa Luzon</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
																								<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
																								<table border="1" width="90%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-top: 0; margin-bottom: 0">
																									<tr>
																										<td align="center" bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Pangkat at mga Lugar na Pinaninirahan</b></font></td>
																										<td align="center" bordercolor="#CCCCCC"><p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Mga Katangiang Kultural</b></font></td>
																									</tr>
																									<tr>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font color="#003399" face="Verdana" style="font-size: 10pt; font-weight:700">Ilokano</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon I at II (Ilocos Sur, Ilocos Norte, Isabela, Cagayan, Abra, La Union, at Pangasinan) &nbsp;</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon III (Zambales) NCR o Metro Manila Ibang bansa (Guam, Hawaii)</font></td>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Pangatlo ito sa pinakamalaking pangkat sa Pilipinas. Sinasabing mahigit walong milyong Pilipino ang marunong magsalita ng Ilokano, na siyang pangunahing wika ng mga taga-Hilagang Luzon. Karamihan sa kanila ay Katoliko. Marami rin ang tinatayang kasapi ng Philippine Independent Church. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Malaki ang kinalaman ng kapaligiran sa pag-uugali ng mga Ilokano. Ang kakulangan ng mga lupang sakahan at mahabang tag-araw na nararanasan ang nag-udyok sa mga Ilokano na maging masinop, matiyaga, matipid, masipag, at mapamaraan. Ang mga ugaling ito ang naging puhunan nila upang makahanap ng iba pang pagkakakitaan. 
																										</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Bukod sa pagsasaka sa kanilang malawak na taniman ng tabako, ang mga Ilokano ay kilala rin sa paggawa ng gitarang tinatawag na kutibeng. 
																										</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang awiting &quot;Pamulinawen&quot; at &quot;Manang Biday&quot; ay ilan sa mga kilalang awitin ng mga Ilokano.</font></td>
																									</tr>
																									<tr>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt; font-weight:700" color="#003399">Kapampangan</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333"> 
																										Rehiyon III (Pampanga, Tarlac, at Nueva Ecija)</font></td>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font color="#333333" face="Verdana" style="font-size: 10pt">Kilala ang mga Kapampangan sa husay nilang magluto at pagsusuot ng magagarang damit. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font color="#333333" face="Verdana" style="font-size: 10pt">Kilala rin sila sa pagiging relihiyoso. Patunay rito ang pagdaraos nila ng Semana Santa sa pamamagitan ng pagkakaroon ng pabasa at pagpipinetensiya. Tuwing buwan ng Mayo, pinagdiriwang nila ang Santacruzan at Pista ng Parol naman tuwing Pasko.</font></td>
																									</tr>
																									<tr>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt; font-weight:700" color="#003399">Tagalog</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon IV at NCR (CALABARZON, MIMAROPA, Bulacan, Nueva Ecija, Aurora, Bataan, Zambales, at Metro Manila)</font></td>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font color="#333333" face="Verdana" style="font-size: 10pt">Ang Tagalog ang pangalawa sa pinakamalaking pangkat sa Pilipinas. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font color="#333333" face="Verdana" style="font-size: 10pt">Ang rehiyong Katagalugan ay biniyayaan ng kalikasan ng matatabang lupang pang-agrikultura kaya pagsasaka ang pangunahing ikinabubuhay nila. 
																										</font></p>
																										<p style="margin: 10px"><font color="#333333" face="Verdana" style="font-size: 10pt">Tinatayang mahigit 15 milyon ang gumagamit ng wikang Tagalog sa Pilipinas. Ang wikang Tagalog din ang naging batayan ng wikang Filipino na ating pambansang wika.</font></td>
																									</tr>
																									<tr>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><span style="font-weight: 700"><font face="Verdana" style="font-size: 10pt" color="#003399">Bikolano</font></span></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon V (Albay, Catanduanes, Masbate, Sorsogon, Camarines Sur, at Camarines Norte)</font></td>
																										<td bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Naninirahan sila sa kapaligirang may matatabang lupa, sagana sa likas na yaman, at may magandang bulkan. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Tanyag sila sa mga pagkaing may gata at sili gaya ng laing at Bicol express. Taon-taon, ipinagdiriwang nila ang Pista ng Birhen ng Peñafrancia. Tinuturing nilang Ina ang Birhen ng Peñafrancia na nangangalaga sa kanilang buhay. 
																										</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Bicol ang salita ng mga tagarehiyon at sinasabing mahigit 3.5 milyon ang marunong ng salitang ito.</font></td>
																									</tr>
																								</table>
																								<p style="margin: 0 10px">&nbsp;</div>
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
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Mayoryang Pangkat</font></b></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Etniko sa Visayas</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
																								<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
																								<table border="1" width="90%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
																									<tr>
																										<td align="center" bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Pangkat at mga Lugar na Pinaninirahan</b></font></td>
																										<td align="center" bordercolor="#CCCCCC"><p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Mga Katangiang Kultural</b></font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font color="#003399" face="Verdana" style="font-size: 10pt; font-weight:700">Il</font><span style="font-weight: 700"><font face="Verdana" style="font-size: 10pt" color="#003399">onggo</font></span></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon VI (Aklan, Antique, Capiz, Guimaras, Iloilo, at Negros Occidental)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Kilala ang mga Ilonggo sa pagiging malumanay at mahinahon lalo’t higit sa kanilang pananalita. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Maganda ang kanilang pananaw sa buhay at higit nilang pinahahalagahan ang pangkasalukuyan kaysa nakaraan o sa hinaharap. Sila ay marangya at hindi mapag-isip at mahilig sa pagkain. Ang mga kalalakihan ay masisipag, masisinop sa buhay, at tumutulong sa mga gawaing bahay. Sila ay mga relihiyoso at mahilig tumuklas ng mga kaalaman sa buhay. 
																										</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang mga Ilonggo ay bantog sa paggawa ng mga kakanin at minatamis katulad ng pinasugbo, barkilyos, piyaya, kalamay-hati at iba pang mga pagkaing iniimbak.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><span style="font-weight: 700"><font face="Verdana" style="font-size: 10pt" color="#003399">Sugbuhanon o Cebuano</font></span></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon VII (Cebu, Bohol, Negros Oriental, Siquijor, ilang lalawigan sa Mindanao)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang Sugbuhanon o Cebuano ay itinuturing na pinakamalaking pangkat etniko sa buong bansa. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Mapagsapalaran sila upang paunlarin ang kanilang buhay. Hindi ito nangangahulugan na salat sa pinagkukunang-yaman ang Cebu. Sa panahon ngayon, halos pumapantay na ito sa Kamaynilaan sa bilis ng pag-unlad ng kabuhayan.</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Kabilang sa kanilang pagdiriwang na panrelihiyon ang Pista ng Santo Niño at Sinulog Festival bilang pag-alaala sa kapistahan ng patron ng Tanjay na si Señor Santiago. 
																										</font>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang wikang Cebuano ay ginagamit ng may 20 milyong Pilipino.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><span style="font-weight: 700"><font face="Verdana" style="font-size: 10pt" color="#003399">Waray</font></span></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon VIII (Biliran, pulo ng Samar, pulo ng Leyte)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang pinakabantog na sayaw na Kuratsa ay isang tradisyon sa lahat ng mga kasayahan sa Leyte at Samar. Kahit sila ay labis na pinahihirapan ng madalas na pagbagyo, nananatili pa rin ang kanilang simpleng kasayahan at pananampalataya sa Diyos. Ipinahahayag ng awiting Dandansoy at Alibangbang ang kanilang masayang pananaw sa buhay na siyang pinagmumulan ng mga salitang ayon at saya sa katimugang Visayas. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Waray ang kanilang wika na ginagamit ng may 2.5 milyong Pilipino.</font></td>
																									</tr>
																									</table>
																								<p style="margin: 0 10px">&nbsp;</div>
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
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Mayoryang Pangkat</font></b></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Etniko sa Mindanao</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
																								<span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp; </font></span>
																								<div align="center">
																								<table border="1" width="91%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
																									<tr>
																										<td align="center" bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Pangkat at mga Lugar na Pinaninirahan</b></font></td>
																										<td align="center" bordercolor="#CCCCCC"><p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Mga Katangiang Kultural</b></font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#003399"><b>Pangkat ng Muslim</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Maranao Rehiyon X (Lanao)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang pangkat ng Muslim ang pinakamalaking pangkat etniko na matatagpuan sa Mindanao. Ang kanilang relihiyon ay Islam.</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Mahuhusay silang mangingisda, magsasaka, mangangalakal, at maninisid. Gumagawa sila ng mga bangka, kasangkapan, at iba pang bagay na yari sa kahoy, kabibi, koral, ginto, tanso, at pilak. 
																										</font>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang Pangkat ng Muslim ay tanyag sa paggamit ng kagamitang yari sa tanso. Ang kanilang mga tahanan ay may dekorasyong sarimanok na kanilang pinaniniwalaang nagbibigay ng lakas, kayamanan, at kasikatan sa isang mamamayan. 
																										</font>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang Pangkat ng Muslim ay limang bahagdan ng kabuuang populasyon ng Pilipinas.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt; font-weight: 700" color="#003399">Maguindanaon</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Rehiyon XII (mga lalawigan sa Rehiyon XII, Cotabato, Lanao del Norte, Maguindanao)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Mayroon na silang kultura bago pa man dumating ang mga mamamayang Islamic noong ikalabing-apat na siglo. Ang kanilang katutubong kultura at kalinangan ay napasanib sa pagdating ng mga Islamic. Ito ay makikita sa kanilang panlipunan at pampulitikang kabuhayan. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Hindi sila nagpasakop sa mga Kastila at Amerikano. Mahigpit ang kanilang paninindigan sa kanilang prinsipyo katulad ni Sultan Kudarat na inilaan ang buhay laban sa kolonyalismo.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt; font-weight: 700" color="#003399">Yakan o Sama Yakan</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">ARMM (Basilan)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Tanggap sa kultura ng mga Yakan ang diborsiyo ngunit may matibay na dahilan ang paghihiwalay ng mag-asawa. Hindi sila pinapayagang mag-asawa ng kamag-anak at hindi katribu. Maaaring magpakasal nang higit sa apat na babae ang lalaking Yakan kung kaya niyang bigyan ang mga ito ng sapat na ikabubuhay.</font></p>
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#333333">Ang mga Yakan lamang ang tanging pangkat na kapuwa nagsususot ng malong ang lalaki at babae. Isinusuot ng lalaking Yakan ang malong sa kaniyang ulo samantalang ipinupulupot naman ito ng mga babae sa kanilang baywang.</font></td>
																									</tr>
																									</table>
																								<p style="margin: 0 10px">&nbsp;
																								</div>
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
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Iba Pang Pangkat 
														Etniko</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
																								<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
																								<table border="1" width="92%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
																									<tr>
																										<td align="center" bordercolor="#CCCCCC">
																										<p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Pangkat at mga Lugar na Pinaninirahan</b></font></td>
																										<td align="center" bordercolor="#CCCCCC"><p style="margin: 10px"><font face="Verdana" style="font-size: 10pt" color="#990000"><b>Mga Katangiang Kultural</b></font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Ifugao</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Cordillera Administrative 
																										Region o 
																										CAR (Bundok ng 
																										Gitnang Cordillera)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Sila ang gumawa ng Rice Terraces na walang gamit 
																										na makina; ginawa ito sa pamamagitan ng kanilang 
																										mga kamay.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Ivatan</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Rehiyon II 
																										(Batanes)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Karaniwan sa mga Ivatan ang pagsusuot ng bakol, 
																										isang uri ng sombrero na gawa sa hinabing dahon 
																										ng palmera. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Dahil madalas na dinaraanan ng bagyo ang Batanes, 
																										mababang hugis-kahon ang mga bahay ng mga 
																										Ivatan. Gawa ito sa bato, kogon, at apog. Mayroon 
																										lamang itong maliliit na bintana.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Subanen</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Rehiyon IX 
																										(Zamboanga del 
																										Norte at Zamboanga 
																										del Sur)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Ratan ang kanilang pangunahing produkto kung 
																										kaya’t magaling sila sa paghahabi ng basket at banig. 
																										Naniniwala rin sila na sa iisang ninuno lamang sila 
																										nagmula.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Manobo</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Rehiyon ng Caraga 
																										(sa may Ilog 
																										Agusan)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Matingkad na pula at itim ang kanilang mga 
																										kasuotan kaya’t sila ay tinaguriang makukulay na Ita. 
																										Nakagawian na nila ang pagnganganga. Mahilig din 
																										sila sa pagtatato. Ang mga babaeng Manobo ay may 
																										tato sa sakong at binti samantalang ang mga lalaki ay 
																										may tato sa buong katawan. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Katangi-tangi sa kanilang kultura ang paraan ng 
																										paglilibing sa kanilang mga kaanak na yumao. 
																										Ibinabaon nila ito nang mababaw o halos hindi na 
																										tinatabunan ng lupa sa paniniwalang sa pamamagitan 
																										nito ay malayang makalalabas-masok sa kabaong 
																										ang espiritu o kaluluwa ng namatay. Ang tahanan ng 
																										yumao ay kanila ring sinusunog o kaya’y iniiwang 
																										nakatiwangwang at hindi na tinitirahan pa ng mga 
																										kamag-anak.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Bagobo</b></font></p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Rehiyon XI 
																										(Davao)</font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Ang mga lalaking Bagobo ay nangangarap na 
																										matawag at makilala bilang isang mandirigma na 
																										nakakitil na ng dalawa o higit pang mandirigma ng 
																										kalabang tribu. 
																										</font>
																										</p>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Napapangkat sa tatlo ang tradisyunal na lipunan ng 
																										mga Bagobo: mandirigma, datu, at nabalian. Ang 
																										bayani ang mandirigma at ang datu ang pinuno 
																										ng mga ito. Ang mga nabalian o paring babae ang 
																										pangalawang uri sa lipunan. Sila ang matatandang 
																										babaing mahuhusay sa paghahabi.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>Samal</b></font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Sila ay tinaguriang mga hitanong-dagat sapagkat 
																										sa mga baybaying dagat o mismong sa karagatan 
																										sila naninirahan. Nagpapalipat-lipat sila ng tirahan 
																										at sumusunod sa mga kawan ng isda na siya nilang 
																										ikinabubuhay.</font></td>
																									</tr>
																									<tr>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#003399" size="2"><b>T'Boli</b></font></td>
																										<td>
																										<p style="margin: 10px"><font face="Verdana" color="#333333" size="2">Sila ay kilala ng mga mamimiling naninirahan sa 
																										mga kapatagan. Kahanga-hanga sila sa kanilang 
																										pagiging makasining na ipinakikita nila sa kanilang 
																										mga kasuotan, personal na palamuti, gawang-metal, 
																										paglala at paggawa ng basket. Naipakikita rin nila ito 
																										sa kanilang hindi pangkaraniwang musika at sayaw. 
																										Ang kanilang instrumentong pangmusika ay ang 
																										agong, tambol at mga may kwerdas.</font></td>
																									</tr>
																								</table>
																								<p style="margin: 0 10px">&nbsp;</div>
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