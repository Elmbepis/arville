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
<title>Mga Isyu sa Pagkasira ng Kapaligiran - Araling Panlipunan sa KPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:140px; margin-right:140px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Isyu sa</font></span></p>
										<p align="center" style="margin:0 140px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Pagbabago
										ng Klima</font></span></p>
										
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
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>Kahulugan ng 'Climate 
														Change'</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang katagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'climate change'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa pagbabago ng klima sa isang rehiyon man o sa buong daigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Simula pa noong kalagitnaan ng ika-20 siglo ay may mga napapansin nang pagbabago sa klima ng mundo.&nbsp; Ang mga pagbabagong ito ay naobserbahang palaki na nang palaki at pabilis na nang pabilis nitong mga huling dekada.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming pag-aaral ang nagsabing ang pagbabago ng klima nitong mga huling dekada ay dahil sa mga aktibidad ng sangkatauhan, lalo na ang paggamit ng mga tao ng 'fossil fuels' na nagdadagdag ng 'carbon dioxide' sa atmospera.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatalakayin sa ibaba kung paano nakakapagpainit ng ating daigdig ang pagtataas ng lebel ng 'carbon dioxide' sa atmospera at kung paano ito nauuwi sa mga pagbabago ng klima ng iba't ibang rehiyon ng daigdig. </font></td>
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
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga Sanhi ng</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Pagbabago ng </b></font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Klima</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kahulugan ng 'Greenhouse Effect'</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kundisyon sa ibabaw ng daigdig ay eksakto para sa pagsuporta ng buhay ng iba't ibang nilalang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Eksakto rin kasi ang layo nito sa araw. Sapat ang lapit nito sa araw upang makakuha ng enerhiya mula roon at sapat din ang layo nito upang hindi ito maging masyadong mainit at tuyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napapanatili ang temperatura ng daigdig sa antas na nakagisnan na ng sangkatauhan dahil nababalutan ito ng tinatawag na 'greenhouse gases'.&nbsp; Para itong kumot na nagtatanggol sa daigdig mula sa sobrang lamig ng kalawakan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang init ng araw na umaabot sa ating daigdig ay muling inire-'reflect' ng daigdig palabas sa kalawakan.&nbsp; Ang malaking bahagdan ng init na itong palabas na sana ay nasisipsip ng mga 'greenhouse gases' sa atmospera. Ang init na naiipon ng 'greenhouse gases' ay inilalabas din nitong muli at malaking bahagdan nito ang bumabalik sa daigdig.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang paraan kung paano nakakatulong ang 'greenhouse gases' sa pagpapainit ng daigdig. Ang 'phenomenon' na ipinaliwanag sa itaas ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'greenhouse effect'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ayon sa mga siyentipiko, malaki ang ibababa ng pangkalahatang temperatura ng daigdig kung hindi ito balot ng 'greenhouse gases'.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Epekto ng Pagtaas ng </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Carbon Dioxide (CO</font><font face="Verdana" style="font-weight: 700; font-size: 9pt" color="#990000">2</font><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">) sa Atmospera </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod sa gas na tubig o 'water vapor', ang pangunahing sangkap ng 'greenhouse gases' ay 'carbon dioxide'. Kapag tumaas ang lebel ng gas na ito sa atmospera, iinit ang ating daigdig dahil parang pinakapal ang 'kumot' na bumabalot dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsusunog ng sangkatauhan ng 'fossil fuels' ay nagdadagdag ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'carbon dioxide'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa atmospera.&nbsp; Ito ang dahilan kung bakit tayo nakararanas ng mabilis na pag-init ng mundo o 'global warming' simula nang maging industriyalisado ang mundo.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-init na ito ng daigdig ay isang malaking salik sa pagbabago ng klima sa iba't ibang rehiyon ng mundo.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Datos sa Pagtaas ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Antas ng CO2 sa Atmospera</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa datos ng 'World Resources Institute' (WRI), nagdagdag ang mga tao ng 2.3 trilyong tonelada ng' carbon dioxide' sa atmospera nitong nakaraang 200 taon. Kalahati nito ang naidagdag nitong huling 30 taon lamang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamataas na pagdagdag ay nangyari noong 2004, nang ang pagsusunog pa lamang ng 'fossil fuels' ay nagdagdag na ng 28 bilyong tonelada.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabuuan, ang konsentrasyon ng 'carbon dioxide' sa atmospera ay tumaas nang 31% mula noong 1750, kung kailan nagsimula ang rebolusyong industriyal.<br>
																							<br>
																							Ang pagbubuga ng 'carbon dioxide' sa kasalukuyan ay 12 beses na mas mataas kaysa noong 1900.&nbsp; </font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pinanggagalingan ng </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">ng Carbon Dioxide </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Alam nating may mga natural na prosesong nakagagawa ng 'carbon dioxide', tulad ng pagbubuga ng mga tao at hayop ng 'carbon dioxide' habang humihinga, paglabas nito mula sa mga karagatan, at biyolohikal na dekomposisyon sa lupa na nagluluwal din ng gas na ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang suliranin natin sa 'global warming' ay hindi dahil sa mga likas na prosesong ito kundi dahil sa mga aktibidad ng sangkatauhang nagbubuga rin ng 'carbon dioxide'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing pinanggagalingan ng 'carbon dioxide' na kagagawan ng sangkatauhan ay ang pagsunog ng mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">'fossil fuels'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang makagawa ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">elektrisidad</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at iba pang anyo ng enerhiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa mga pag-aaral, ang pagsunog ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">karbon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'coal'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang makagawa ng elektrisidad ang pinakamalaking 'contributor' ng 'carbon dioxide' sa atmospera.&nbsp; Maraming bansa ang gumagamit ng paraang ito dahil ito ay murang paraan ng paggawa ng elektrisidad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagiging mura nito ay malaking hadlang sa pagnanais ng ilang pinuno ng mundong itigil na ang pagsusunog ng karbon para lamang makagawa ng elektrisidad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabi ng mga pinunong ito na kung susumahin ang kabuuang pinsalang dulot ng 'climate change', lalabas na mahal na paraan ng paggawa ng elektrisidad ang pagsusunog ng karbon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga Epekto ng</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Pagbabago ng </b></font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Klima</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Larawan ng Epekto ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">'Climate Change' sa Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa 'Intergovernmental Panel on Climate Change' (IPCC), ang epekto ng pagbabago ng klima sa Pilipinas ay nararamdaman na.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumaas na ang mga 'mean annual', 'maximum', at 'minimum' na lebel ng temperatura nang 0.14 deg C sa ating bansa sa pagitan ng 1971 at 2000.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumaas na rin ang 'annual mean rainfall' dito mula 1980s at ang bilang ng mauulang araw na ating nararanasan mula noong 1990s.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dumalas na rin ang mga insidente ng pagguho ng lupa at pagbabaha ayon sa datos mula 1990 hanggang 2004.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang dalas ng pagpasok ng mga bagyo sa Pilipinas ay tumaas na rin nang 4.2 sa pagitan ng 1990 at 2003.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, bumagsak naman ang ating ani ng palay nang dahil sa pagtaas ng temperatura sa bansa.</font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Epekto sa Biyodibersidad</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">ng Daigdig</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Unti-unti na nating nakikita ang epekto ng pagbabago ng klima sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">biyodibersidad</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'biodiversity'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng ating mundo.&nbsp; Malaki na ang ibinagsak ng bilang ng maraming uri ng hayop dulot ng pagbabago ng klima. Sa katunayan, may mga 'species' na rin ng hayop ang nakumpirmang nawala na o naging </font><font face="Verdana" style="font-size: 13pt" color="#990000">'extinct'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> nang dahil sa 'climate change'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, ayon sa mga pag-aaral, ang 'golden toad' o Bufo periglenes&nbsp; ng Costa Rica ay tuluyan nang naubos nang dahil sa 'global warming'. Marami pang ibang 'amphibians' tulad ng 'harlequin frogs' ang nanganganib nang sumunod sa yapak ng 'golden toad'.<br>
																							<br>
																							Ang isa pang halimbawa ng hayop na apektado ng 'global warming' ay ang 'polar bears' sa bandang Hudson Bay ng Canada. Napansing namamayat na ang mga ito dahil mas maaga na ngayong nabibitak ang yelo tuwing tagsibol&nbsp; kaya't nababawasan sila ng pagkakataong manghuli ng mga karaniwan nitong 'prey'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil din sa global warming, marami nang uri ng hayop ang napilitang mag-iba ng tinitirhan. Halimbawa, may mga isdang naninirahan dati sa Cornwall sa south England ang lumipat na ngayon sa hilaga. Kapag ang mga hayop na tulad nito ay wala nang matakasan, maaaring malipol na sila nang tuluyan.<br>
																							<br>
																							Ang pagbabago sa klima ay may malaking epekto sa ugnayan ng iba't ibang 'species' sa 'ecosystem'. Halambawa, ang pag-ikli ng taglamig ay maaaring mauwi sa maagang pagsilang o paglabas ng ilang uri ng hayop kahit wala pa silang makakain.&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglala ng mga Kalamidad</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Pagdalas at Paglakas ng mga Bagyo</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang taong 1998 ang naging pinakamainit na taon noong nakaraang milenyo. Ito rin ang unang taon kung kailan mas maraming tao ang lumikas mula sa mga kalamidad kaysa sa giyera, ayon sa 'International Red Cross'. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Oktubre, 1998, binayo ng 'Hurricane Mitch' ang Gitnang Amerika. Bukod isa na ito sa mga pinakamalakas na bagyong tumama sa Atlantiko, ito rin ang pinakahindi napaghandaan. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa pagkakalbo ng gubat o 'deforestation', nagresulta ang mala-delubyong ulan nito sa pagguho ng mga burol sa Honduras na siyang tumangay sa mga pamayanan ng lugar na iyon. Marami sa biktima ang inilibing na lamang sa 'mass graves'.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'Hurricane Jeanne' naman ay pumatay sa 1,500 na tao sa naghihirap na bansang Haiti.&nbsp; Dito, ang pagkakalbo ng gubat ang muling sinisisi sa dami ng mga nawalan ng buhay.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ating bansa, hindi maliliumtan ang pinsalang idinulot ng Bagyong Yolanda noong Nobyembre ng 2013.&nbsp; Higit sa 6,000 tao ang nawalan ng buhay nang dahil sa bagyong ito. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ang naniniwalang may kinalaman ang pag-init ng mundo sa dumadalas at lumalakas na paghagupit ng mga bagyo sa iba't ibang panig ng mundo ngayon.<br>
																							<br>
																							</font><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Paglala ng mga 'Heatwaves' at Tagtuyot</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit ang mataas na antas ng teknolohiya at kasanayan ng mga mayayaman at industriyalisadong bansa ay walang laban sa pamiminsala ng pagbabago ng klima.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto ng 2003, isang napakatinding 'heatwave' ang kumitil ng halos 15,000 buhay sa France. Karamihan sa mga biktima ay mga napabayaang matatanda. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang mga lungsod tulad ng Athens, Chicago, Adelaide, Milan, at New Delhi ay nakaranas ng mga mapaminsalang 'heatwaves'.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumala na rin ang mga tagtuyot sa Silangang Aprika, Australia, Katimugang Europa, China, at India. Minsan nga, ang matagalang tagtuyot ay agad sinusundan ng malulupit na bagyo at pagbaha.</font></p></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;</p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Epekto sa Seguridad sa</font></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagkain at Inuming-Tubig</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang dulot ng pagbabago ng klima ay ang mga hindi inaasahang paghagupit ng mga malalakas na bagyo at mahahaba at matitinding tag-init. Nagiging 'unpredictable' at 'extreme' na ang pagdating ng mga kalamidad na ito.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakaroon ng mahaba at malalang tagtuyot o 'drought' ay nangangahulugang mas kakaunti ang tubig na magagamit sa agrikultura.&nbsp; Hindi makapagtatanim ang mga magsasaka at kung makapagtanim man ay mamamatay din ang mga pananim nang dahil sa kakulangan sa tubig. Maraming hayop din ang namamatay nang dahil sa matinding init at pagkauhaw.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, ang mga malalalang tagtuyot na dulot ng pagbabago ng klima ay isang malaking 'threat' sa kakayahan ng taong gumawa ng pagkain para sa lahat.&nbsp; Maging ang pagkakaroon ng malinis na tubig na maiinom ay unti-unti nang nagiging malalang suliranin sa maraming bansa.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang banda naman, ang mga bagyo ay may kakayahan ding manira ng mga pananim sa malawakang paraan.&nbsp; Maaaring mauwi sa labis na tag-gutom sa iba't ibang panig ng daigdig ang pagkasira ng mga pananim. </font></p></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagtaas ng Lebel ng Karagatan</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinatatayang ang 'global warming' ay magdudulot ng pagtaas ng lebel ng tubig sa mga karagatan na aabot sa 5 mm bawa't taon. Ang pagtaas ng lebel ng mga karagatan ay epekto ng pagkatunaw ng mga malalaking tipak ng yelo sa ibabaw ng mundo.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagtaas ng lebel ng mga karagatan ay maglulubog sa maraming lugar sa iba't ibang panig ng mundo.&nbsp; Nagyon pa lamang ay may mga isla nang nalubog nang tuluyan sa ilalim ng dagat. May mga isla ring iniiwan na ng mga tao dahil sa napapansin nilang unti-unting paglubog ng mga ito.</font></p></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Epekto sa Kalikasan at Kapaligiran</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi na rin lingid sa atin ang masasamang epekto ng 'climate change' sa kalikasan at kapaligiran.&nbsp;&nbsp; Ilan sa mga epektong ito ay ang mga sumusunod:</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. tuluyang pagkatuyo ng mga ilog at lawa sa mga lugar na nakararanas na ng mas matinding tag-init at tagtuyot,</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagkatunaw ng mga 'glaciers' at 'ice sheets' sa iba't ibang malalamig na lugar,</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagguho ng gilid ng mga bundok at burol nang dahil sa mala-delubyong pag-ulan.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkasira ng biyodibersidad at pagkalubog ng mga isla, tulad ng naipaliwanag na sa itaas, ay mga halimbawa rin ng epekto ng 'climate change' sa kalikasan.</font></p></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Mga Solusyon </b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Pagbabago ng </b></font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Klima</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil ang pag-init ng mundo at pagbabago ng klima sa iba't ibang bahagi ng mundo ay nagaganap na, hindi na ito maaaring ganap na mapigilan.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayunpaman, marami pang hakbang o solusyon ang maaaring isagawa ng sangkatauhan upang hindi pabilisin at palalain ang unti-unting pagbabago ng daigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilan sa mga hakbang o solusyong ito ay ang mga sumusunod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Iwasan na ang paggamit ng 'fossil fuels'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Agad mababawasan ang pagdagdag ng 'carbon dioxide' sa ating atmospera kung hahanap ang mga bansa ng mga paraang makagagawa ng enerhiya nang hindi nagsusunog ng mga 'fossil fuels' tulad ng karbon o 'coal', langis, at 'natural gas'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang kapalit, maaaring gumamit ang mga tao ng mga mapagkukunan ng enerhiyang hindi gumagamit ng 'fossil fuels' tulad ng sikat ng araw, umaagos na tubig, o ihip ng hangin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. I-'upgrade' ang mga imprastruktura.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mabawasan ang pangangailangan sa enerhiya, ang mga gusali ay dapat gawing 'energy-efficient'.&nbsp; Dapat lagyan ng 'insulation' ang mga ito para mabawasan ang paggamit ng 'heater' o 'air conditioner'. Dapat ding palitan ang mga makalumang bumbilya ng mga bumbilyang 'LED'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang pagkukumpuni ng mga sirang daanan o paggawa ng mga bagong kalye ay makatutulong dahil liliit ang konsumo at buga ng mga sasakyan kung mababawasan ang trapik.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Bawasan ang pagkonsumo: sundin ang '3Rs'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng produkto o serbisyong kinokonsumo ng tao ay hindi malilikha nang hindi gumagamit ng enerhiya. Samakatwid, ang pagsasayang ng mga ito ay para na ring pagsasayang ng enerhiya. Tandaan na ang paggamit ng enerhiya ay may katumbas na buga ng 'carbon dioxide' sa atmospera.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tuwirang pagbabawas ng pagkonsumo ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'reducing'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Bukod dito, maaaring ring bawasan ang 'consumption' nang hindi tuwiran sa pamamagitan ng:&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">'reusing'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, o paggamit ng isang bagay na patapon na sa ibang paraan, at </font><font face="Verdana" style="font-size: 13pt" color="#990000">'recycling'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, o paggamit ng mga bagay na patapon na upang lumikha ng bagong gamit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang maiaambag sa paglaban sa climate change ng pagsunod ng bawa't tao sa 3R's (reduce, reuse, recycle).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4.&nbsp; Bawasan, kung hindi maiiwasan, ang pagputol ng mga puno.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-aani ng mga puno sa mga tropikal na bansa pa lamang ay nagdadagdag na ng 1.5 bilyong tonelada ng 'carbon' sa atmospera. Bababa nang 20% ang 'greenhouse gas emissions' ng mga tao kung ititigil ang pag-aani ng mga puno.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5.&nbsp; Pagtatanim ng mga puno.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Alam nating kumukonsumo ng 'carbon dioxide' ang mga halaman at puno habang isinasagawa ng mga ito ang 'photosynthesis'. Ang pagtatanim ng maraming puno ay makahihigop ng 'carbon dioxide' mula sa kapaligiran.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">6. Pumili ng mga 'energy-efficient' na kagamitan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil ang pagbabawas ng pagkonsumo ng kuryente ay may katumbas na kabawasan sa 'carbon dioxide' na ibibuga ng 'power plants', dapat tayong gumamit lamang ng mga 'energy-efficient' na kagamitan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">7. Bunutin sa saksakan ang mga kurdon ng kuryente.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming kagamitan tulad ng telebisyon, kompyuter, at 'chargers' ang patuloy na kumukonsumo ng kuryente kahit nakapatay na ang mga ito basta't nakasaksak pa rin sa mga 'outlet'. Ang paghukot ng mga ito sa saksakan ay makatitipid sa kuryente. Ito ay may kaakibat na kabawasan sa pagbubuga ng 'carbon dioxide' sa atmospera.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </span></font></p>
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