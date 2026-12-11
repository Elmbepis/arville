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
<title>Mga Sinaunang Kabihasnan sa Mesopotamia - Araling Panlipunan sa KPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Sinaunang</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kabihasnan sa Mesopotamia</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														A</font></b></font><b><font face="Arial" color="#800080" style="font-size: 18pt">ng 
														Mesopotamia</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Walong kabihasnan ang unang nagtayo ng panahanan sa Mesopotamia. Ang mga ito ay Sumeria, Babylonia, Hittite, Assyria, Hebreo, Phoenicia, Persia, at Chaldea. May mga pamana sa kabihasnan ang bawa't isa sa kanila. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Fertile Crescent</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangalang 'Fertile Cresent' ng lugar na ito ay hango sa pagiging makitid at hugis-buwan nito. Nagsisimula ito sa Isthmus ng Suez, tuloy-tuloy pahilaga at bumabaybay sa dulong silangan ng Dagat Mediterranean habang bumubuo ito ng hugis-arko patungo sa mataas na bahagi ng mga lupain sa Asya Minor at Armenia. Unti-unti itong kumukurba patimog-silangan habang bumabagtas sa mga Ilog Tigris at Euphrates hanggang sa Golpo ng Persia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kakaiba ang galaw ng kasaysayan sa Fertile Crescent. Habang malakas ang pamahalaan ng mga taong pansamantalang nakatira roon, nakasisiguro ang mga mamamayang mananatili sila Fertile Crescent. Subalit kapag nanghina na sila, mayroon namang tribong sasalakay hanggang mapaalis o gawing alipin ang mga dating nakatira roon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagyaman at nilinang ang lupain ng Fertile Crescent ng ilang malalaking ilog, kasama na rito ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Tigris</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Euphrates</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Kambal na Ilog'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Nagsimulang dumaloy ang mga ilog Tigris-Euphrates mula sa mga kagubatan ng Armenia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Ilog Tigris na nasa silangang bahagi ay umaagos nang 1771 km. patungong Golpo ng Persia samantalang ang Ilog Euphrates na nasa kanlurang bahagi ay 12 bumabagtas sa 2737 km. bago umabot sa Golpo ng Persia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga pook kung saan magkakalapit ng halos 32.2 km. ang pagitan ng mga Ilog Tigris at Euphrates. Pagkatapos, unti-unti itong aagos nang papalayo sa isa't isa. </font></td>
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
																							<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mesopotamia: Lupain sa Pagitan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng Dalawang Ilog</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagmula sa mga Griyego ang pangalang 'Mesopotamia' na ang ibig sabihin ay 'lupain sa pagitan ng mga ilog'. Mataba ang lupa sa Mesopotamia. Naghatid ng maraming biyaya at kayamanan sa mga tao roon ang mga tabing-ilog, matapos nilang matutunang patuyuin at pagyamanin ang mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 5000 B.C., sari-saring pagkain ang naani ng mga tao rito tulad ng trigo, barley, mga bungang-kahoy, peach, dates, nuts, at maraming uri ng gulay. Masagana rin ang Mesopotamia sa mga luntiang damuhan kung kaya nagaalaga ang mga tao rito ng mga baka, tupa, kambing, at baboy. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kulang ang Mesopotamia sa bato at mga puno para gawing trosong magagamit sa pagtatayo ng mga bahay at gusali. Bilang pamalit sa troso at bato, ginamit ng mga tao ang putik upang gawing laryo para sa mga tahanan at gusali. Pinunuan naman ng mga balat ng tupa at iba pang hayop upang gawing damit ang kawalan ng hibla upang gawing tela. </font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Unang Kabihasnan</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Mesopotamia</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kabihasnang Sumerian</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">1. Cuneiform - 
unang nabuong sistema ng panulat. Isa itong uri ng pictograph na naglalarawan ng 
mga bagay na ginagamitan ng may 600 pananda sa pagbubuo ng mga salita o ideya </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">2. gulong - sa 
pagkakatuklas nito, nagawa nila ang unang karwahe </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">3. cacao - ginamit 
bilang unang pamalit ng kalakal </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">4. mga konsepto ng matematika 
tulad ng sistema ng pagbilang na nakabatay sa 
60, paghahati o 'fractions', at maging square root 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">5. kalendaryong 
lunar na may 12 buwan </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">6. dome, vault, rampa, at ziggurat - mga disenyong pang-arkitektura at pang-inhinyerya na ginamit 
sa mga palasyo at templo sa Sumer 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">7. luwad - ginamit 
sa paggawa ng laryo na nagsilbing talaan ng mga Sumerian 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">8. prinsipyo ng 'calculator' </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">9. sistema ng panukat 
ng timbang at haba</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">10. agham ng pag-oopera</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">11. paggamit ng hayop sa pag-aararo ng mga bukid
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pag-unlad</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang 
naitulong ng maraming imbensyon sa pagtatag at pag-unlad ng Kabihasnang Sumer. 
Ang mga imbensyong ito ay nagpaunlad sa pagsasaka, kalakalan, at iba pang mga 
industriya na nagpaunlad din sa lipunang Sumerian sa pangkalahatan. </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Naitatag din ang mga 
lungsod-estado na lubos na nakatulong sa pagtatag ng pamahalaan at pagpapalakas 
sa mga Sumerian bilang isang pangkat.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nakatulong nang 
malaki ang edukasyon sa pagiging bihasa ng mga mamamayan sa halos lahat ng 
aspeto ng pamumuhay, mula kalakalan hanggang astrolohiya. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing 
dahilan ng paghina ng mga Sumerian ay ang madalas na labanan at kawalan ng 
pagkakaisa ng mga lungsod-estado nito. Madalas na pinagtatalunan ang patubig at 
hangganan ng mga lupain.</font><p style="margin: 0 30px; " align="justify">&nbsp;</td>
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
																							<p style="margin: 0 30px; " align="center">
<span style="font-weight: 700">
<font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center">
<font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 
 
 
 
 
Kabihasnang Babylonian </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
 
Mga Ambag sa Kabihasnan</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
 
&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
Ang pangunahing ambag ng mga Babylonian sa mundo ay ang 
</font><font face="Verdana" style="font-size: 13pt" color="#990000">Kodigo ni Hammurabi</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
na binubuo ng 282 batas at nagsilbing pamantayan ng Kabihasnang Babylonian. 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Sakop ng kodigong 
ito ang mga batas ukol sa karapatan ng mga mamamayan at mga 
ari-arian nito, at mga batas sa mga usapin sa kalakal, lupa, butaw, serbisyong propesyunal, at pamilya.  
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nakatala rin dito ang mga parusang dapat na ipataw sa mga nagkasala 
tulad ng kamatayan, mutilasyon, at iba pang itinuturing na malupit na parusa sa 
kasalukuyang panahon. Naglalarawan ang mga batas na ito ng isang organisadong 
lipunan. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pag-unlad
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Maayos ang 
pagpapalakad ng pamahalaan, lalo na sa panahon ni Hammurabi. </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nagdulot ng 
katiwasayan sa lipunan ang pakikipagtulungan ng mga mababang opisyal ng 
pamahalaan, sundalo, at huwes sa hari.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatatag sa 
lipunan at pamahalaan ang Kodigo ni Hammurabi. Nakatulong ito sa pag-unlad ng 
halos lahat ng aspeto ng buhay ng mga Babylonian. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Naging sanhi ng 
pagbagsak ng kabihasnang Babylonian ang paglusob ng mga 
Kassite, isang tribong Indo-Europeo. Sinundan pa ito ng mga Hittite na may higit na 
mahusay na armas na gawa sa bakal. &nbsp;</font><p style="margin: 0 30px; " align="justify">&nbsp;</td>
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
																							<p style="margin: 0 30px; " align="center">
<span style="font-weight: 700">
<font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center">
<font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
Kabihasnang Hittite</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa 
Kabihasnan </font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">1. pagkakatuklas ng 
bakal </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nanatiling lihim sa 
loob ng 200 taon ang kaalaman ng mga Hittite sa paggawa ng mga sandata mula sa 
bakal. Natuklasan lamang ito ng ibang pangkat sa rehiyon nang masakop at 
tuluyang bumagsak ang mga Hittite noong 1200 B.C.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">2. pagkilala at 
paggalang sa iba't ibang wika </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">3. pagkakaroon ng 
titulo ng lupa at mga talaan nito </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">4. pag-imbentaryo 
ng mga lupain at pananim na naging batayan ng pagbubuwis ng ari-ariang kaugnay 
sa lupa</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">5. pagtatayo ng mga 
istruktura na ginagamit bilang sandigan at tanggulan</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">6. paglililok ng 
mga diyos, diyosa, at mga halimaw na may pakpak </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pag-unlad
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing dahilan 
ng kanilang pag-unlad bilang isang pangkat ay ang pagkakatuklas nila ng bakal. 
Superior na mga sandata ang kanilang nagawa mula sa bakal na naging dahilan ng 
mabilis nilang pananakop sa ibang mga lupain.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nakatulong nang 
malaki sa kanilang pag-unlad ang kanilang sistema ng pagbabatas. Hindi ito 
kasing-lupit ng mga batas ni Hammurabi subalit naging maayos ang pagpapatakbo ng 
imperyo na nagbigay-daan sa pag-unlad ng kalakalan nito. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Maraming 
pribilehiyo ang mga kamag-anak ng hari na kadalasang naaabuso.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Ang pakikipag-alyansa 
ng mga Hittite sa mga Egyptian na naging dahilan ng paghihimagsik ng mga 
kaalyado nito sa silangan at kanlurang bahagi ng imperyo ay isang dahilan din ng 
kanilang pagbagsak.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Salik din dito ang 
paglawak ng kapangyarihan ng mga Griyego na nagbunsod sa pagdating ng mga tribo 
mula sa palibot ng Dagat Aegean sa hilagang bahagi ng Imperyong Hittite. Isa sa 
mga tribong ito, ang mga Mitas ng Phyrrgia, ay lumusob at sinunog ang Hattusas 
noong 1200 B.C.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Nanatiling 
nakatayo ang ilang mga lungsod-estado ng mga Hittite nang 500 taon. </font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Naitatag ang 
Carchemish bilang kabisera sa silangan. Ngunit nasakop ito noong 717 B.C. ni 
Sargon II ng Assyria. Ito ang naging hudyat ng pagwawakas ng pamahalaang Hittite 
sa Mesopotamia.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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
																							<p style="margin: 0 30px; " align="center">
<span style="font-weight: 700">
<font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center">
<font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 
 
 
 
Kabihasnang Assyrian</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Ang mga Assyrian ang kaunaunahang pangkat na nakabuo ng epektibong sistema ng 
pamumuno sa imperyo. Kinopya ng ibang pangkat sa Malapit na Silangan ang 
pamamalakad ng Imperyong Assyrian. </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
Mga Ambag sa Kabihasnan </font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Ambag ng mga Assyrian ang kauna-unahang aklatang may 200,000 tabletang luwad na itinayo ni 
Ashurbanipal. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
Sanhi ng Pagbagsak </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Ang patuloy na pag-aalsa ng mga lungsod tulad ng Media at Babylonia na nasakop 
ng Assyria ay nakapagbawas nang malaki sa yaman ng Assyria at nagpahina sa hukbo 
nito. </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Nagkaisa rin ang mga Chaldeans, Medes, at Persiano noong 612 B.C. upang 
pagtulungang salakayin ang Assyria. 
 
 
 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center">
<span style="font-weight: 700">
<font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center">
<font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 
 
 
 
Kabihasnang Chaldean </font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
Mga Ambag sa Kabihasnan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
'Hanging Gardens of Babylon'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
na isa sa mga pinakanakakahangang tanawin noong sinaunang panahon ay ambag ng 
mga Chaldean.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
&nbsp;<br>Ang mga Chaldeans din ang luminang sa konsepto ng 'zodiac' at 'horoscope'. 
 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
Sanhi ng Pag-unlad</font><p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Ang pamumuno ni Haring Nebuchadnezzar ang nagdala sa mga Chaldean sa rurok ng 
tagumpay. Pumili siya ng matatalinong kabataan mula sa mga sinakop na lupain 
upang maging katulong niya sa pamumuno. 
 
</font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#990000"> 
 
 
 
Sanhi ng Pagbagsak </font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Tanging si Nebuchadnezzar II lamang ang naging malakas na hari ng mga Chaldean. 
Sa kanyang pagkamatay, mahihinang hari na ang namuno sa Chaldean. Sa karangyaan, 
kasaganaan, at kasayahan lamang sila nakatuon. Hindi nila napatatag ang 
ekonomiya, pulitika, at sandatahan. 
</font>
																							<p style="margin: 0 30px; " align="justify">
&nbsp;<p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333"> 
 
 
 
Nang lumusob ang mga Persiano noong 529 B.C., mabilis na nagapi ang mga Chaldean 
na naging simula ng pagbagsak ng imperyo nito.</font><p style="margin: 0 30px; " align="justify">
<font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></td>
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