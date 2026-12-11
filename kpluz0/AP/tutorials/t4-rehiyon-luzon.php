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
<title>Pagkilala sa mga Rehiyon sa Luzon - Araling Panlipunan sa KPluz.com</title>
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
										Pagkilala sa mga</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Rehiyon sa Luzon</font></span></p>
										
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
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon I: Rehiyon ng Ilocos </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyong Ilocos</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Pilipinas, tinatawag ding 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon I</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ay matatagpuan sa hilagang-kanlurang bahagi ng Luzon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga hangganan nito ay ang Rehiyong Administratibo ng Cordillera at Lambak ng Cagayan sa silangan, Gitnang Luzon sa timog, at Dagat Kanlurang Pilipinas sa kanluran.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng Rehiyon I:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ilocos Norte (kabisera: Lungsod ng Laoag)<br>
																							2. Ilocos Sur (kabisera: Lungsod ng Vigan)<br>
																							3. La Union (kabisera: Lungsod ng San Fernando)<br>
																							4. Pangasinan (kabisera: Lingayen) </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon II: Lambak ng Cagayan 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Lambak ng Cagayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang rehiyon sa Pilipinas at tinatawag ding 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon II</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang kabiserang panrehiyon ay ang Tuguegarao.<br>
																							<br>
																							Ang rehiyon ay matatagpuan sa isang malaking lambak sa hilagang-silangang Luzon, sa pagitan ng kabundukang Cordilleras at ng Sierra Madre. Binabagtas ng Ilog Cagayan, ang pinakamahabang ilog sa bansa, ang gitna ng rehiyon at dumadaloy patungong Kipot ng Luzon sa hilaga.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng Rehiyon II:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Batanes (kabisera: Basco)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.Cagayan (kabisera: Lungsod ng Tuguegarao) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Isabela (kabisera: Ilagan) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Nueva Vizcaya (kabisera: Bayombong)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Quirino (kabisera: Cabarroguis)</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon III: Gitnang Luzon 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang rehiyon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Gitnang Luzon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay binubuo ng pinakamalaking kapatagan sa Pilipinas at ang gumagawa ng halos lahat ng suplay ng bigas sa bansa. Ito ang dahilan kung bakit ito ay binansagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Rice Bowl of the Philippines'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng Rehiyon III:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Aurora (kabisera: Baler)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Bataan (kabisera: Lungsod ng Balanga) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Bulacan (kabisera: Lungsod ng Malolos) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Nueva Ecija (kabisera: Lungsod ng Palayan) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Pampanga (kabisera: Lungsod ng San Fernando)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Tarlac (kabisera: Lungsod ng Tarlac) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Zambales (kabisera: Iba)</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon IV-A: CALABARZON </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">CALABARZON</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o Rehiyon IV-A ay isang rehiyon sa Pilipinas na binubuo ng mga lalawigang nasa Timog-Kanlurang Luzon. Ang 'CALABARZON' ay 'acronym' ng mga nabanggit na mga lalawigan.<br>
																							<br>
																							Ang rehiyong ito ay nasa timog at kanluran ng Metro Manila, at pumapangalawa sa pinaka-mataong rehiyon.<br>
																							<br>
																							Ang Lungsod ng Calamba ang itinalagang sentrong pang-rehiyon ng CALABARZON. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng CALABARZON:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Cavite (kabisera: Lungsod ng Trece Martires)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Laguna (kabisera: Bayan ng Santa Cruz)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Batangas (kabisera: Lungsod ng Batangas)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Rizal (kabisera: Lungsod ng Antipolo)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Quezon (kabisera: Lungsod ng Lucena)</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon IV-B: MIMAROPA </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">MIMAROPA</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon IV-B</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang rehiyon sa bahagi ng Luzon, na may kabuung sukat na 27,455.9 kilometro kwadrado. Binubuo ito ng mga lalawigan sa mga isla sa Dagat Kanlurang Pilipinas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng MIMAROPA:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Marinduque (kabisera: Boac)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Occidental Mindoro (kabisera: Mamburao)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Oriental Mindoro (kabisera: Lungsod ng Calapan)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Palawan (kabisera: Lungsod ng Puerto Princesa)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Romblon (kabisera: Romblon) </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Rehiyon V: Rehiyon ng Bicol 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon ng Bicol</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyon V</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Kabikulan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay binubuo ng limang lalawigan sa Tangway ng Bikol, ang pinakatimog-silangang bahagi ng pulo ng Luzon, at ng dalawang pulong lalawigang malapit sa tangway. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Lungsod ng Legazpi ang kabisera at sentro ng pulitika at administrasyon ng rehiyon, samantalang ang Lungsod ng Naga naman ang sentro ng relihiyon, edukasyon, ekonomiya, at industriya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng Rehiyon V:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Albay (kabisera: Lungsod ng Legazpi)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Camarines (kabisera: Norte Daet)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Camarines Sur (kabisera: Pili)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Catanduanes (kabisera: Virac)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Masbate (kabisera: Lungsod ng Masbate)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Sorsogon (kabisera: Lungsod ng Sorsogon)</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Cordillera Administrative Region (CAR) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rehiyong Pampangasiwaan ng Cordillera</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (opisyal: </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Cordillera Administrative Region'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, CAR) ay isang rehiyon ng Pilipinas na matatagpuan sa hilagang Luzon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sakop ng rehiyon ang halos lahat ng lupain ng Kabundukan ng Cordillera, ang pinakamataas na bulubundukin sa Pilipinas. Ito lamang ang rehiyon sa Pilipinas na hindi napaliligiran ng tubig. Ang rehiyong ito ang tirahan ng mga katutubong tribong tinatawag na 'Igorot'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Mga Lalawigan ng CAR:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Abra (kabisera: Bangued) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Apayao (kabisera: Kabugao)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Benguet (kabisera: La Trinidad)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ifugao (kabisera: Lagawe)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Kalinga (kabisera: Tabuk)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Mountain Province (kabisera: Bontoc</font><font face="Verdana" style="font-size: 13pt">)</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">National Capital Region (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kalakhang Maynila</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Metro Manila'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na tinatawag ding </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pambansang Punong Rehiyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'National Capital Region' (NCR)</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ay ang rehiyong sentro ng politika, pangangalakal, lipunan, kultura, at edukasyon ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay binubuo ng 16 na lungsod: Maynila,&nbsp; Caloocan, Las Pinas, Makati, Malabon, Mandaluyong, Marikina, Muntinlupa, Navotas, Paranaque, Pasay, Lungsod ng Quezon, San Juan, Taguig, at Valenzuela. Kabilang din dito ang munisipalidad ng Pateros.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa iprinoklamang Utos ng Pampanguluhan Blg. 940, ang kabuuan ng Kalakhang Maynila ay ang sentro ng pamahalaan habang ang Lungsod ng Maynila ang kabisera. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamalaking lungsod sa Kamaynilaan ay ang Lungsod Quezon, samantalang ang pinakamalaking distritong pangkalakalan ay ang Lungsod Makati.<br>
																							<br>
																							Batay sa senso noong 2010, ang Kalakhang Maynila ay may populasyon na 11,855,975. Ito ay katumbas ng 13% ng populasyon ng bansa.<br>
																							<br>
																							Ang kabuuang produktong pampook ng Kalakhang Maynila noong Hulyo 2011 ay tinatayang $159 bilyon o 33% ng kabuuang produktong pambansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kalakhang Maynila ay binubuo ng apat na distrito. Ang mga lungsod at bayan na matatagpuan sa bawa't distrito ay ipinakikita sa ibaba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Unang Distrito (Lungsod Maynila)<br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							1. Lungsod Maynila<br>
																							<br>
																							</font><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Ikalawang Distrito (Hilagang-silangang Bahagi ng NCR)<br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							2. Lungsod Mandaluyong<br>
																							3. Lungsod Marikina<br>
																							4. Lungsod Pasig<br>
																							5. Lungsod Quezon<br>
																							6. Lungsod San Juan<br>
																							<br>
																							</font><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Ikatlong Distrito (Hilagang-kanlurang Bahagi ng NCR)<br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							7. Lungsod Caloocan<br>
																							8. Lungsod Malabon<br>
																							9. Lungsod Navotas<br>
																							10. Lungsod Valenzuela<br>
																							<br>
																							</font><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Ikaapat na Distrito (Katimugang Bahagi ng NCR)<br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							11. Lungsod Las Piñas<br>
																							12. Lungsod Makati<br>
																							13. Lungsod Muntinlupa<br>
																							14. Lungsod Parañaque<br>
																							15. Lungsod Pasay<br>
																							16. Lungsod Taguig<br>
																							17. Munisipalidad ng Pateros</font></td>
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