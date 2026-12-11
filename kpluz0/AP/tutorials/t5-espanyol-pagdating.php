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
<title>Ang Pagdating ng mga Espanyol sa Pilipinas - Araling Panlipunan sa 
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
										Ang Pagdating ng mga</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Espanyol sa 
										Pilipinas</font></span></p>
										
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
														<font face="Arial" size="5" color="#800080">
														Mga Dahilan ng Pagpunta</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" size="5" color="#800080">
														ng mga Espanyol sa 
														Pilipinas</font></b><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kumpetensya sa Pagitan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng mga Portuges at Kastila 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangunguna ni Prince Henry ng Portugal ay nagalugad ng mga 
																							Potuges ang gilid ng Aprika para makatuklas ng daan patungong silangan. 
																							Noong taong 1487, naikot nila ang Cape of Good Hope.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkaraan ng ilang 
																							taon, ginamit ni Vasco de Gama ang nasabing ruta papuntang India. Si 
																							Christopher Columbus naman na isang Portuges ay naglakbay sa ngalan ng Hari 
																							ng Espanya noong 1492 at siyang nakatuklas sa Amerika. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang tagumpay sa pagtuklas ng lupain ay nauwi sa pagiging 
																							magkaribal ng Portugal at Espanya. Namagitan si Papa Alexander VI noong 
																							1493 para maiwasan ang hidwaan sa dalawang bansa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hinati ang mundo sa 
																							dalawang bansa kung saan ang bansa sa guhit sa Kanluran ng Azores at Isla 
																							Cape Verde ay napunta sa Espanya. Ang mga nasa Silangan ng guhit ay 
																							napunta naman sa Portugal. Sa pamamagitan 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Tratadong Tordesillas</font><font face="Verdana" style="font-size: 13pt" color="#333333">, napatibay 
																							ang hatian at naging gabay sa mga susunod na paglalakbay. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Layunin ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglalakbay ng Espanya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi maipagkakaila na ang mga pangunahing layunin sa paglalakbay ng 
																							Espanya ay  
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">pangangalakal</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ngunit sa lahat ng pagkakataon, habang 
																							humahanap ng bagong ruta sa pangangalakal ang Espanya, naroon pa rin ang 
																							matinding pagnanais ng mga Espanyol na palaganapin ang Kristiyanismo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Udyok 
																							ito ng karanasan ng Espanya sa pananakop ng mga Muslim na nagtapos 
																							lamang noong mabawi ang Granada noong 1492. Ninais ng Espanya na 
																							palaganapin ang Kristiyanismo upang masiguro ang paglakas ng Imperyong 
																							Espanya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod dito, maalab din ang pagnanais ng Espanya na mahigitan ang 
																							kakayahan at lakas ng Potugal sa pagpapalawak ng mga kolonya. Nakakaungos 
																							ang Portugal noong unang siglo ng pananakop, kaya't nais pag-ibayuhin ng 
																							Espanya ang kanilang kakayahan sa pagtuklas ng iba pang lupain sa Asya.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Ekspedisyon ni 
														Magellan</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Si Ferdinand Magellan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Ferdinand Magellan ay isang Portuges na 
																							nakapaglakbay na sa India at Malacca. Ngunit 
																							inakala niya na hindi sapat ang pagkilala ng Hari ng 
																							Portugal sa kanyang nga nagawa. Dahil dito, 
																							lumapit siya sa Hari ng Espanya at inialok ang 
																							kanyang serbisyo para sa paglalakbay patungong 
																							Kanluran. Pumayag ang Hari ng Espanya at 
																							pinangakuan siya ng malaking gantimpala kapag 
																							siya ay nagtagumpay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umalis si Magellan sa San Lucar, Espanya noong Setyembre 20, 1519. 
																							Limang barko ang naglulan sa kanya at kanyang mga kasama. Dumaan sila sa 
																							Timog Amerika kung saan natuklasan niya ang isang landas sa dulo nito na isang 'shortcut' papuntang Dagat Pasipiko mula 
																							Dagat Atlantiko. Tinawid nila ang masikip na daanang 
																							ito na ngayon ay tinatawag na 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Kipot ng Magellan'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Strait of Magellan'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Nobyembre 20, 1520, 
																							nawala ang dalawa niyang kasamang barko. Ang natirang tatlong barko na 
																							lamang ang nakatawid ng Dagat Pasipiko. Noong Marso 16, 1521, ayon sa tala 
																							ni Pigafetta, ay natanawan nila ang Samar. Ito ay bahagi ng mga pulo ng tinawag 
																							niyang Kapuluan ni San Lazaro. Sila ay dumaong sa maliit na isla ng 
																							Homonhon, sa gawing timog ng Samar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagdaong ng Homonhon, sinalubong sina Magellan ng ilang katutubo. 
																							Nang mapansin ni Magellan ang kagandahang loob ng mga katutubo, pinabigyan 
																							niya ito ng mga pasalubong na sambalilo, salamin, suklay at iba pa. Sinuklian 
																							naman ito ng mga katutubo ng isda, alak ng palma, saging at niyog.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagmimisa sa Limasawa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa Homonhon, nagpatuloy ang paglalayag ng pangkat ni Magellan 
																							hanggang sa makarating sila sa Limasawa noong Marso 28, 1521. Sa tulong ng 
																							aliping Malay na si Enrique na nagsilbing tagapagsalin, nakilala ni Magellan sina 
																							Raha Kolambu at Raha Siagu. Nagkaroon ng sanduguan nang sumunod na 
																							araw. 
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Marso 31, 1521</font><font face="Verdana" style="font-size: 13pt" color="#333333">, kasabay ng Pasko ng Pagkabuhay, ginanap ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">kaunaunahang Misang Kristiyano</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa ating kapuluan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagiging Kristiyano ng mga Taga-Cebu 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago pa dumating dito si Magellan, ang Cebu ay isa nang maunlad na 
																							lugar na nakikipagkalakalan sa mga karatig na bansang Tsina, Siam, Borneo at 
																							iba pang lugar sa Asya. Nang mapag-alaman ito ni Magellan, ipinasya niya na 
																							tumuloy dito para kumuha ng mga pangangailangan sa paglalakbay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa tulong 
																							pa rin ni Raha Kolambu at ng aliping si Enrique, nagtagumpay si Magellan na 
																							maging kaibigan ang pinuno ng Cebu na si Raha Humabon. Nahimok ni 
																							Magellan si Raha Humabon na maging basalyo ng Haring Carlos ng Espanya. 
																							Kasunod nito ay nahimok niya ang mga pinuno at walong daang Cebuano na 
																							maging Kristiyano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naganap ang binyagan noong Abril 14, 1521. Pinangunahan 
																							ito ni Raha Humabon at ng kanyang asawa‘t pamilya kasama si Raha Kolambu 
																							at ng asawa nito. Ang asawa ni Raha Humabon ay binigyan ni Magellan ng 
																							estatwa ng Niño Jesus at nagtirik sila ng krus sa lugar kung saan naganap ang 
																							binyagan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagiging basalyo ng Hari ng Espanya, inaasahang magbibigay 
																							ng buwis ang mga katutubo. Ipinabatid din ni Magellan sa ibang pinuno sa Cebu 
																							na magpakita sila ng paggalang bilang basalyo ng Hari.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Paglaban ni Lapu-lapu </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinunod ng ibang pinunong katutubo ang pahayag ni Magellan maliban sa 
																							pinuno ng Mactan, isang maliit na pulo malapit sa Cebu, na nagngangalang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Lapu-lapu</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ipinabatid kay Magellan ni Punong Zula, kaaway ni Lapu-lapu, ang 
																							hindi pagtanggap ni Lapu-lapu ng kapangyarihan ng dayuhan. Dahil dito, 
																							ipinahayag ni Magellan na haharapin niya si Lapu-lapu.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama ang may 
																							animnapung sundalo lamang, dumaong si Magellan sa Mactan noong Abril 27, 
																							1521. Bago pa man sila nakalapit sa pampang ng Mactan, sinalubong sila ni 
																							Lapu-lapu at isang madugong labanan ang naganap. Sinamang-palad na 
																							masugatan si Magellan na siya niyang ikinamatay. Dahil dito nagsiatras at 
																							nagsibalik ang kanyang mga tauhan sa Cebu. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang matagumpay na pagtatanggol ni Lapu-lapu sa kanyang pulo ang 
																							nagmulat kay Humabon na hindi siya dapat nagpailalim sa mga Kastila. Lalo 
																							siyang nagbalak ng paghihiganti nang malaman niyang may mga kababaihang 
																							pinagsamantalahan ng mga tauhan ni Magellan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Mayo 1, 1521, inanyayahan ni Humabon sa isang piging ang mga 
																							natirang tauhan ni Magellan. Nagsidalo ang may dalawampu't pitong tauhan ni 
																							Magellan. Nang kumakain at nagiinuman na sila ay sinalakay sila ng mga 
																							katutubo hanggang mamatay, maliban sa mga pari. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa hindi magandang karanasan nitong banding huli, ay nagpasya 
																							ang natirang tauhan ni Magellan na ipagpatuloy ang kanilang paglalakbay 
																							patungong Moluccas at iwan ang Pilipinas. Nakarating sila sa Tidore, isang isla 
																							sa Moluccas at namili sila ng mga paminta na sila nilang layon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamumuno ni 
																							Sebastian </font><font face="Verdana" style="font-size: 13pt" color="#990000">El Cano</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang barkong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Victoria</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tanging nakabalik sa Espanya. 
																							Dumaan sila sa sa Indian Ocean at sa dulo ng Aprika Cape of Good Hope 
																							papuntang Hilaga. Nakarating sila sa Espanya noong Setyembre 1522. Ito ang 
																							unang paglalakbay na nakaikot sa buong mundo - at nagpatunay na ang mundo 
																							nga ay bilog.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kahalagahan ng Paglalakbay ni Magellan 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglalakbay na ito ni Magellan ay 
																							nakapagpatunay na maaaring pumunta sa Silangan na ang 
																							daanan ay sa Kanluran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod sa pagpapatunay na ang mundo nga ay bilog, 
																							ang 'pagtuklas' niya ng Pilipinas ay nagbigay-daan para 
																							malaman ng mga Europeo ang tungkol sa ating kapuluan. 
																							Buhat sa mga tala ni 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Pigafetta</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang historiador na kasama 
																							niya sa ekspedisyon, natambad sa Espanya ang kagandahan at likas na yaman 
																							ng kapuluang ito sa Silangan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naitala rin ang mabuting pakikipagkaibigan ng 
																							mga katutubo sa Homonhon, Limasawa, at Cebu at nalaman ng mga Espanyol 
																							na bagama't may ayaw pasakop, ay marami rin namang humanga at nagpasakop 
																							sa mga Kanluranin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Utang din kay Magellan ang tagumpay ng mga sumunod na 
																							ekspededisyon sa Pilipinas. Nakatuklas siya ng mas madali at ligtas na ruta 
																							papuntang Silangan at nagkaroon ng patnubay para sa mga sumunod pang 
																							manlalakbay dagat.</font></td>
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
														Pagsisimula ng mga</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ekspedisyon ng Espanya</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Ekspedisyon nina Loaisa, </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Cabot, at Saavedra </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1525, sa pagnanais na lubusang maangkin ang Moluccas, 
																							inatasan ng Hari ng Espanya si Juan Jofre de Loaisa na maglakbay sa Pilipinas 
																							sa pamamagitan ng pagtahak sa landas ni Magellan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit bago pa man 
																							nalaman ang kinahinatnan ng paglalakbay ni Loaisa, isang ekspedisyon pang muli 
																							ang ipinadala ng Hari sa ilalim naman ng pamumuno ni Sebastian Cabot. Ito ay nakabalik sa 
																							Espanya noong Agosto 1530. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula naman sa Mexico, ipinadala ng Espanya si Alvaro de Saavedra 
																							noong 1527. Nakarating nga ito sa Pilipinas, nguni't hindi naman nakatuklas ng 
																							kayamanan. Ang mga ekspedisyong ito ay nagdulot ng pagkalugi sa Espanya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinasya ng Hari ng Espanya na ihinto ang pag-angkin sa Moluccas at ipaubaya 
																							na lang ito sa Portugal. Sa Kasunduan sa Zaragoza, isinuko ng Hari ng Espanya 
																							ang Karapatan sa Moluccas sa halagang 350,000 gintong ducat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inayos din ang 
																							guhit kung saan ang Pilipinas ay masasakop ng Portugal. Ito ang dahilan kung bakit maraming taon 
																							ding hindi nagpadala ng ekspedisyon sa Pilipinas ang Hari ng Espanya.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ekspedisyon Ni Villalobos 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamumuno ni Andres de Urdaneta, nakabalik ang ilang kasamahan ni 
																							Loaisa sampung taon mula nang umalis sila sa Espanya. Inilathala ni Urdaneta 
																							ang mga naitala niya tungkol sa ekspedisyon ni Loaisa. Dahil sa mga natuklasan 
																							tungkol sa Pilipinas, nagpasiyang magpadalang muli ng ekspedisyon sa Silangan 
																							ang hari ng Espanya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagitan ng 1538 at 1541, nakipagkasundo si Haring 
																							Carlos I sa Biseroy ng Mehiko sa panmamagitan ng kanyang Biseroy sa 
																							Guatimala tungkol dito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ekspedisyon na nagsimula sa Navidad, Mexico ay pinamunuan ni 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ruy Lopez de Villalobos</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Inutusan siyang sakupin ang Islas de Poniente o 
																							Pilipinas. Ang ekspedisyong ito ay palihim na isinagawa dahilang ang Pilipinas 
																							ay sakop ng Portugal batay sa kasunduang Zaragosa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumapit ang ekspedisyon ni Villalobos sa Mindanao noong Pebrero 1543 
																							ngunit hindi naging katanggap-tanggap sa mga tagaroong Muslim ang kanilang 
																							pagdating. Nagpatuloy sila sa pagtuklas ng iba pang lugar na mapagkukunan ng 
																							panustos.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakarating sila sa bandang Bisaya at doon ay nakatagpo ng mga 
																							palakibigang katutubo. Pinangalanan nila ang kapuluan ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Felipinas'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> bilang 
																							parangal kay Prinsipe Felipe, ang tagapagmana ni Haring Carlos ng Espanya. 
																							Ang Felipinas nang lumaon ang ipinangalan sa buong kapuluan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Katulad nina Loaisa at Saavedra, nabigo rin si Villalobos na sakupin ang 
																							Pilipinas dahil sa pagtutol ng mga katutubo.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ang Pagdating ni Legazpi</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">sa Pilipinas</font></span><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ekspedisyon ni Legazpi </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang manungkulan si Felipe bilang Haring Felipe II ng 
																							Espanya, iniutos niya ang isang ekspedisyon na ang layon ay 
																							kumuha ng mga rekado o pampalasa at tumuklas ng daan pabalik sa Espanya 
																							mula sa Pilipinas sa pamamagitan ng Dagat Pasipiko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinalaga ng Hari si 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Miguel Lopez de Legazpi</font><font face="Verdana" style="font-size: 13pt" color="#333333"> bilang 
																							pinuno ng ekspedisyon. Tumulak si Legazpi mula Navidad, 
																							Mexico noong Nobyembre 21, 1564. Kasama niya sa ekspedisyong ito si Andres 
																							de Urdaneta na isa ng paring Augustino at magsisilbing pangunahing nabigante 
																							at tagapayong ispiritwal. Ang ekspedisyon ay binuo ng apat na barko at 
																							tatlongdaan at walumpung tauhan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago tumulak ang ekspedisyon, nakatanggap si Legazpi ng isang 
																							selyadong sobre mula sa hari na bubuksan lamang pag nasa laot na sila. 
																							Sinunod ni Legazpi ang tagubilin at namangha sila dahil nakasaad sa sulat ang 
																							utos na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'sakupin ang Pilipinas.'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> Wala silang magagawa kundi sundin ang utos. 
																							Binuo nila sa isip na ang pananakop na kanilang gagawin ay bilang 'paglilingkod 
																							sa Diyos at sa Simbahan'.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Sanduguan Nina Legazpi At Sikatuna </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dumaong ang pangkat ni Legazpi noong 
																							Pebrero 1565 sa isang pulo na malapit sa Cebu. Hindi 
																							naging maganda ang pagtanggap ng mga katutubo 
																							kaya sila ay napilitang humanap ng mga 
																							pangangailangan sa mga karatig-pook hanggang sa 
																							makarating sila sa Bohol. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Doon ay tinanggap sila nang 
																							maayos at noong Marso 16, 1565, may naganap na sanduguan sa pagitan ni 
																							Legazpi at Sikatuna, isa sa mga pinuno sa Bohol. Ito ay sinundan ng sanduguan 
																							din kay Sigala, isa pa ring pinuno sa Bohol.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Si Legazpi Sa Cebu 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumuloy sina Legazpi sa Cebu subalit hindi naging maganda ang 
																							pagtanggap ng mga tauhan ni Raha Tupaz, ang pinuno ng Cebu. Kinalaban nina 
																							Legazpi ang mga katutubo na madali nilang nagapi. Pinatawad ni Legazpi ang 
																							mga tauhan ni Tupaz. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di naglaon, noong Hunyo 1565, ay lumagda sa isang 
																							kasunduan sina Legazpi at Tupaz. Kikilalanin nina Tupaz ang kapangyarihan ng 
																							Espanya at bilang kapalit, bibigyan sila ng proteksyon at pangangalaga ng mga 
																							Kastila.</font></td>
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