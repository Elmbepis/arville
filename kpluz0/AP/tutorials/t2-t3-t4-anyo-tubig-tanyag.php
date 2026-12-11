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
<title>Mga Tanyag na Anyong Tubig sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Mga Tanyag na Anyong</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Tubig sa Pilipinas</font></span>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napaliligiran ng mga pangunahing anyong 
																							tubig ang bansang Pilipinas dahil sa pagiging kapuluan nito. Ang mga 
																							pangunahing anyong tubig ay ang karagatan, dagat, look, golpo, 
																							tsanel, at kipot. Ang&nbsp; ilog, lawa, talon, bukal, at iba pa ay mga halimbawa rin ng mga anyong tubig.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Karagatan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinakamalalim, pinakamalawak, 
																							at pinakamalaki 
																							sa lahat ng anyong tubig ang 
																							karagatan. Maalat ang tubig 
																							ng karagatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bansa 
																							ay malapit sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Karagatang 
																							Pasipiko</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na matatagpuan sa 
																							dakong silangan ng Pilipinas. 
																							Ang Karagatang Pasipiko ay 
																							daanan ng malalaking barko.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Dagat</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang dagat ay bahagi ng karagatan. Maalat din ang tubig 
																							nito. Ang tubig dagat ay mas mainit kaysa sa karagatan. Makikita sa mapa ang mga dagat na nakapaligid 
																							sa buong kapuluan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga dagat na nakapaligid sa Pilipinas ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dagat Kanlurang Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							kanluran, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dagat Celebes</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa timog, at ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dagat Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa hilagang-silangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga dagat ding nakapaloob sa kapuluan ng Pilipinas. Halimbawa, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dagat Visayas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay makikita sa pagitan ng mga pulo ng Masbate, Panay, Cebu, at Leyte. Nakadugtong ito sa 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> Dagat Sibuyan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nasa hilagang kanluran nito at sa 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> Dagat Camotes</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nasa timog-silangan nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Dagat 
																							Mindanao</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na kilala rin sa tawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000"> Dagat Bohol</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nasa pagitan ng Bohol at Mindanao.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Dagat </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sulu</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay napaliligiran ng mga pulo ng Palawan, Mindoro, Kanlurang Visayas, at Kanlurang Mindanao. 
																							Ito ang pinakamalaking dagat na nasa loob ng kapuluan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Look 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang look o 'bay' ay isang 
																							bahagi ng dagat na nakapaloob sa baybayin nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Look ng 
																							Maynila</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'Manila Bay' ang itinuturing 
																							na pinakamainam na 
																							daungan sa Dulong Silangan. 
																							Dito dumadaong 
																							ang mga barkong 
																							pampasahero at pangkargamentong pinagsasakyan ng mga 
																							produktong galing sa iba’t 
																							ibang bansa.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:0" align="justify"><img border="0" src="../modules/images/kalikasan/look-ng-maynila.jpg" width="350" height="258"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Look ng Maynila</font></p>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Golpo 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang golpo o 'gulf' ay tulad ng look na halos naliligid din ng lupa. 
																							Ito ay bahagi rin ng karagatan na karaniwang nasa bukana 
																							ng dagat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo ng 
																							Lingayen</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Pangasinan, 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo ng Albay</font><font face="Verdana" style="font-size: 13pt" color="#333333">, at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo 
																							ng Ragay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa pagitan ng 
																							Quezon at Camarines 
																							Sur ay mga halimbawa 
																							ng golpo sa Luzon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Sa Silangang Bisaya naman 
																							matatagpuan ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo 
																							ng Leyte</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo ng Panay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay karugtong ng Dagat Sulu sa pagitan ng Panay at Negros. Dito matatagpuan ang pulo ng Guimaras.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa 
																							Mindanao naman makikita ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Golpo ng Davao</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Moro Gulf</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Tsanel 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tsanel o 'channel' ay nagdurugtong sa dalawang malaking katawan 
																							ng tubig na kalimitang dinaraanan ng barko. Ito rin ay malalim 
																							na anyong tubig na bahagi ng isang kanal o ilog. Isang halimbawa 
																							nito ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bashi Channel</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa gawing hilaga ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kipot </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang makipot na anyong tubig ang kipot o 'strait' na nagdurugtong 
																							sa dalawang malalaking anyo ng tubig.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Kipot ng San Juanico</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay matatagpuan sa pagitan 
																							ng Samar at Leyte. Ang tulay ng San Juanico ang pinakamahabang 
																							tulay sa buong Pilipinas. 
																							Pinag-uugnay ng 
																							tulay na ito ang mga 
																							lalawigan ng Samar 
																							at Leyte. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming kipot 
																							na matatagpuan sa 
																							Pilipinas. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kipot 
																							ng San Bernardino</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay nasa pagitan ng 
																							Sorsogon at Hilagang Samar. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kipot ng 
																							Iloilo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nasa pagitan ng Iloilo at Pulo ng Guimaras. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kipot ng Biliran</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nasa pagitan ng Pulo ng Biliran at Leyte. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kipot ng Basilan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nasa 
																							pagitan ng Zamboanga at Pulo ng Basilan. Nasa pagitan naman 
																							ng dulong katimugan ng Davao del Sur at mga pulo ng Sarangani 
																							ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kipot ng Sarangani</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ilog </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilog o 'river' ay mahaba at paliko-likong anyong tubig na 
																							tumutuloy sa dagat. Hindi maalat ang tubig dito. May 132 
																							pangunahing ilog sa bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamahabang ilog sa bansa 
																							ay ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Cagayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Cagayan Valley sa Luzon. Susunod dito ang 
																							pinakamalaking ilog sa labas ng Luzon, ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Rio 
																							Grande de Mindanao</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Mindanao</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Pasig</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang maituturing 
																							na pinakamakasaysayan 
																							sapagka't ito ang ginamit 
																							na daanan noon ng mga 
																							negosyante mula sa mga 
																							katabing bansa sa Asya 
																							upang magdala ng mga kargamento sa loob at labas ng Maynila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa ilog ang tubig na iniimbak sa dam bilang patubig sa 
																							mga pananim. Gayundin, ginagamit ito sa pang-araw-araw na 
																							mga gawain sa bahay. Nagsilbing tulong ang ilog sa paghahatid 
																							ng mga tao at kalakal sa mga karatig pulo ng bansa. Ginagamit 
																							din ang ilog sa kalakalan at pakikipag-ugnayan.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:0" align="justify"><img border="0" src="../modules/images/kalikasan/ilog-pasig.jpg" width="360" height="225"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Ilog ng Pasig</font></p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lawa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lawa o 'lake' ay anyong 
																							tubig na halos napapaligiran ng lupa. May humigit kumulang 
																							sa 59 na lawa ang makikita sa ating bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Anim sa pinakamalalaking 
																							lawa sa Pilipinas ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Laguna de Bay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Laguna, 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng Lanao</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Lanao 
																							del Sur, </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng Taal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							Batangas, </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng Mainit</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							Surigao del Norte, </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng 
																							Naujan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Oriental Mindoro, 
																							at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lawa ng Buluran</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Sultan 
																							Kudarat.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Talon 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang talon o 'waterfall' ay tubig na umaagos pababa o nahuhulog 
																							mula sa mataas na lugar tulad ng bundok. Tunay na kaakit-akit 
																							pagmasdan at 
																							nakahihikayat na maligo 
																							sa napakalinis na tubig 
																							nito. Masarap itong 
																							paliguan lalo na kung 
																							tag-init. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga talon sa 
																							bansa, pinakatanyag 
																							ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Talon ng Pagsanjan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							sa Laguna. Maraming 
																							turista ang dumarayo 
																							rito upang maranasan 
																							ang pamamangkang 
																							pasalungat sa agos patungo sa talon. </font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:0" align="justify"><img border="0" src="../modules/images/kalikasan/talon-ng-pagsanjan.jpg"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Talon ng Pagsanjan</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ipinagmamalaki rin ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Talon ng Maria Cristina</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Lungsod ng Iligan dahil narito 
																							ang plantang haydroelektriko na nagtutustos ng lakas elektrisidad 
																							sa maraming industriya sa lungsod.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:0" align="justify"><img border="0" src="../modules/images/kalikasan/talon-ng-ma-cristina.jpg" width="230" height="260"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Talon ng Maria Cristina</font></p>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Bukal </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bukal o 'spring' ay anyong tubig na nagmumula sa ilalim ng lupa. 
																							Ang tubig na nanggagaling dito ay mainit at mayaman sa mga 
																							mineral. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pansol 
																							Hot Spring</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang 
																							pinakabantog na bukal 
																							sa Laguna. Sa Albay, 
																							natuklasan ang mainit 
																							na singaw na nanggagaling 
																							sa hot spring 
																							at maaaring pagkunan 
																							ng lakas geothermal 
																							na makatutustos ng 
																							elektrisidad sa Bicol.</font></td>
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