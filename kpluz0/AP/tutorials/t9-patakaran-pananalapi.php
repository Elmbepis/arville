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
<title>Patakarang Pananalapi ng Bansa - Araling Panlipunan sa KPluz.com</title>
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
										Patakarang Pananalapi ng Bansa</font></span></p>
										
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Konsepto ng</b></font><b><font face="Arial" color="#800080" style="font-size: 18pt"> 
														Pera</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salapi ay perang papel na ginagamit bilang pamalit sa produkto o serbisyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung nais mong kumain ng tinapay, halimbawa, mangangailangan ka ng salapi upang mabili ito. Sa gayon, ang pera ay instrumento na tanggap ng nagbibili at mamimili bilang kapalit ng produkto o serbisyo (medium of exchange). </font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban sa gamit sa pagbili, ito rin ay itinuturing bilang isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'unit of account'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang halaga ng tinapay ay naitatakda dahil na rin sa salaping ginagamit bilang panukat sa presyo ng isang produkto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, ang isang piraso ng pandesal ay masasabing piso dahil sa pagtatakda dito ng nagbibili na tinanggap naman ng mamimili. Kaya sa sampung piso, mayroong 10 piraso ng pandesal na maaaring mabili. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">At panghuli, ang salapi ay mayroong </font><font face="Verdana" style="font-size: 13pt" color="#990000">'store of value'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na maaaring gamitin sa ibang panahon. Ang ilang bahagi ng kinita mula sa pagtatrabaho ay maaaring itabi at gamitin sa ibang pagkakataon dahil ang halaga nito ay hindi nagbabago maliban sa epekto ng implasyon sa mga presyo ng bilihin (Case and Fair, 2012).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salapi ay mahalagang bahagi sa buhay ng tao ngunit ang pangangasiwa rito ay isang malaking hamon sa lahat ng bansa. Ang dami ng salapi sa sirkulasyon ay<br>
																							maaaring magdulot ng kasaganahan o suliranin sa mga mamamayan. Dahil dito, ang pag-iingat at matalinong pamamahala ay kinakailangan upang masiguro na ang bilang ng salapi sa ekonomiya ay magiging kasangkapan upang mapanatili ang kaayusan.</font></td>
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Konsepto ng</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Patakarang Pananalapi</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan, sa pamamagitan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bangko Sentral ng Pilipinas (BSP)</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ay nagtatakda ng mga pamamaraan upang masigurong matatag ang ekonomiya, higit ang pangkalahatang presyo. Ito ay bilang katiyakan na ang mamamayan ay patuloy na magkaroon ng kakayahang makabili at matugunan ang mga pangangailangan gamit ang kanilang kinita mula sa pagtatrabaho. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagtitiyak na matatag ang ekonomiya bunsod ng mahusay na pamamahala sa pananalapi ng bansa ay&nbsp; makapagbukas ng mas maraming oportunidad sa mga mamamayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang patakaran sa pananalapi ay isang sistemang pinaiiral ng BSP upang makontrol ang supply ng salapi sa sirkulasyon. Kaugnay nito, ang BSP ay maaaring magpatupad ng 'expansionary money policy' at 'contractionary money policy'.</font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Expansionary Money Policy</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag ang layunin ng pamahalaan ay mahikayat ang mga negosyante na palakihin pa o magbukas ng bagong negosyo, ipinatutupad nito ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'expansionary money policy'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ibababa ng pamahalaan ang interes sa pagpapautang kaya mas maraming mamumuhunan ang mahihikayat na humiram ng pera upang idagdag sa kanilang mga negosyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makalilikha ito ng maraming trabaho kaya mas marami ang magkakaroon ng kakayahang bumili ng mga produkto at serbisyo na magpapataas ng kabuuang demand para sa sambahayan at bahay-kalakal. Ang kalagayang ito ay isang indikasyon na masigla ang ekonomiya.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Contractionary Money Policy</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag ang 'demand' ay mas mabilis tumaas kaysa sa produksiyon, tataas ang presyo. Kapag tumaas na ang presyo, ang mga manggagawa at mga empleyado ay hihingi ng karagdagang sahod. Magbubunga ito ng pagtaas ng presyo ng mga salik ng produksiyon. Kapag ang pagtataas sa presyo ng mga bilihin at ng mga salik sa produksiyon ay nagpatuloy, mas lalong tataas ang presyo at magpapatuloy ang mga pangyayaring unang nabanggit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maiwasan ang kondisyong ito, karaniwang nagpapatupad ng</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'contractionary money policy' </font><font face="Verdana" style="font-size: 13pt" color="#333333">ang BSP upang mabawasan ang paggasta ng sambahayan at ng mga mamumuhunan. Sa pagbabawas ng puhunan, nababawasan din ang produksiyon. Kasabay rin nito ang<br>
																							pagbabawas sa sahod ng mga manggagawa kaya naman ang paggasta o demand ay bumababa. Sa pamamaraang ito, bumababa ang presyo at nagiging dahilan sa pagbagal ng ekonomiya. Ang kalagayang ito ang ninanais ng pamahalaan upang mapababa ang implasyon.</font></td>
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Pag-iimpok at 
														Pamumuhunan</b></font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aspekto ng pag-iimpok at pamumuhunan ayon sa modelo ng paikot na daloy, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pag-iimpok</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay kitang lumalabas sa ekonomiya. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pamumuhunan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang magbabalik nito sa paikot na daloy (Case, Fair at Oster, 2012).</font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pamumuhunan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nangangailangan ng sapat na salapi. Ang paggasta ay kinapapalooban ng pagbili ng mga kagamitan, mga salik ng produksiyon at iba pa. Pangkaraniwan na ang mga mamumuhunan ay gumagamit ng sariling salapi o puhunan na hiniram sa ibang tao, sa bangko, o sa ibang institusyon sa pananalapi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang perang hiniram upang gamiting puhunan ay karaniwang nagmumula sa inimpok o idineposito sa mga institusyon sa pananalapi tulad ng bangko o kooperatiba.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kaso ng bangko, ang perang ipinapautang ay nagmula sa idineposito ng mamamayan. Kung kaya ang perang lumabas sa sirkulasyon sa anyo ng inimpok sa bangko, ay muling bumabalik dahil ipinahihiram ang mga ito sa mga negosyante upang gamitin sa pamumuhunan tulad ng pagbili ng mga bagong kagamitan, sangkap sa produksiyon at kabayaran sa mga manggagawa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinakikita nito ang ugnayan ng bangko at iba pang institusyon sa pananalapi bilang mga daanan sa pagdaloy ng pera sa loob ng ekonomiya. Ang kagalingan ng pamahalaan na magpatupad ng mga patakaran sa pananalapi ang nagsisilbing gabay sa kung gaano karami ang nararapat na salapi sa sirkulasyon o kung hanggang saan ang sigla ng ekonomiya na hindi magiging daan sa pagsisimula ng implasyon.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pag-iimpok</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang mahalagang indikasyon ng malusog na ekonomiya. Ang Philippine Deposit Insurance Corporation (PDIC) ay ahensiya ng pamahalaan na naglalayon na mapataas ang pag-iimpok sa Pilipinas. Ayon sa kanila, kapag maraming mamamayan ay natutong mag-impok, maraming bansa ang mahihikayat na mamuhunan sa Pilipinas dahil saligan ng isang matatag na bansa ang mataas na antas ng pag-iimpok.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang pamumuhunan ay isa ring mahalagang salik sa ating bansa. Kapag maraming namumuhunan sa isang bansa, ang tiwala at pagkilala ay kanilang ipinakikita sa pamamagitan ng pagtatayo ng mas maraming negosyo. Mas maraming negosyo, mas maraming trabaho, mas maraming mamamayan ang magkakaroon ng kakayahang matugunan ang kanilang mga pangangailangan. Ito ay hindi malayong magbunga sa pagkakamit ng kaunlaran.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salapi sa loob at labas ng ekonomiya ay marapat na mapangasiwaan nang maayos upang masiguro na magiging matatag at malusog ang takbo ng patakarang pananalapi ng bansa. Bunga nito, kinakailangan ang pagkakaroon ng mga institusyon na makapag-iingat at makapagpapatakbo ng mga wastong proseso sa loob ng ekonomiya patungkol sa paghawak ng salapi. Ito ay paraan upang maging maayos ang daloy ng pananalapi ng bansa.</font></td>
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
														Mga Bumubuo sa</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Sektor ng Pananalapi</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Institusyong Bangko</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bangko ang mga institusyong tumatanggap ng salapi mula sa mga tao, korporasyon, at pamahalaan bilang deposito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng interes o tubo, ang halagang inilagak ng mga tao bilang deposito ay lumalago. Sa kabilang dako naman, ang mga depositong nalikom ay ipinauutang sa mga nangangailangan na may kakayahang magbayad nito sa takdang panahon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga pinauutang ay ang mga negosyanteng nangangailangan ng puhunan upang mapalago ang kanilang negosyo at maging dahilan naman ng paglago ng ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga sumusunod ay mga uri ng bangko:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Commercial Banks</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang mga malalaking bangko. Dala ng kanilang malaking kapital, ang commercial banks ay pinapayagang makapagbukas ng mga sangay saanmang panig ng kapuluan lalo na sa mga lugar na wala pang mga bangko. Nakapangangalap sila ng deposito sa higit na maraming tao. Dahil dito, may kakayahan silang magpahiram ng malaking halaga ng puhunan sa mga mangangalakal o malalaking negosyante. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Thrift Banks</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang mga di-kalakihang bangko na kalimitang nagsisilbi sa mga maliliit na negosyante. Ang bahagi ng kanilang puhunan at depositong tinanggap ay ipinauutang nila, kalimitan, sa mga maliliit na negosyante bilang pantustos ng mga ito sa kanilang mga negosyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang thrift banks ay pinapayagan ding magpautang sa ating pamahalaan sa pamamagitan ng pagbili ng mga ito ng mga government securities.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Rural Banks</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang rural banks o mga bangko na kalimitan ay natatagpuan sa mga lalawigang malayo sa kalakhang Maynila ay tumutulong sa mga magsasaka, maliliit na negosyante, at iba pang mga mamamayan sa kanayunan sa pamamagitan ng pagpapautang upang ang mga ito ay magkaroon ng puhunan at mapaunlad ang kanilang kabuhayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Specialized Government Banks</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga bangkong pag-aari ng pamahalaan na itinatag upang tumugon sa mga tiyak na layunin ng pamahalaan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Institusyong Hindi Bangko</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaaring ituring na nasa ilalim ng institusyon ng pananalapi ang mga ito sapagkat tumatanggap sila ng kontribusyon mula sa mga kasapi, pinalalago ito at muling ibinabalik sa mga kasapi pagdating ng panahon upang ito ay mapakinabangan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Kooperatiba</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kooperatiba ay isang kapisanan na binubuo ng mga kasapi na may nagkakaisang panlipunan o pangkabuhayang layunin. Para maging ganap na lehitimo ang isang kooperatiba, kailangan itong irehistro<br>
																							sa Cooperative Development Authority (CDA). Ang mga kasapi sa isang kooperatiba ay nag-aambag ng puhunan at nakikibahagi sa tubo, pananagutan, at iba pang benepisyong mula sa kita ng kooperatiba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang puhunang nakalap ay ipinauutang sa mga kasapi ng kooperatiba at sa takdang panahon, ang kinita ng kooperatiba ay pinaghahati-hatian ng mga kasapi. Iba-iba ang kita ng mga kasapi at ito ay base sa laki ng naiambag ng kasapi sa puhunan. May malaking kaibahan ang bangko at ang kooperatiba.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kooperatiba ay pag-aari at kontrolado ng mga kasapi nito. Ang mga patakaran ng kooperatiba at ang paraan ng pagpapatupad nito ay binubuo at pinagkakasunduan ng mga kasapi. Ang perang inambag ng mga kasapi ay kumakatawan sa shares at tumatayong pondo ng kooperatiba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Pawnshop o Bahay-Sanglaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag ito upang magpautang sa mga taong madalas<br>
																							mangailangan ng pera at walang paraan upang makalapit sa mga bangko. Ang mga indibidwal ay maaaring makipagpalitan ng mahahalagang ari-arian tulad ng alahas at kasangkapan (tinatawag na kolateral) kapalit ng salaping katumbas ng isinangla, kasama na ang interes. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sandaling hindi mabayaran o matubos sa takdang panahon ang alahas o kasangkapang ginawang kolateral, nireremata ang mga ito ng bahay-sanglaan at ipinagbibili upang mabawi ang salaping ipinautang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Pension Funds</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> </font><font face="Verdana" style="font-size: 13pt" color="#800080">Government Service Insurance System (GSIS)</font><font face="Verdana" style="font-size: 13pt" color="#990000"> </font><font face="Verdana" style="font-size: 13pt" color="#333333">ang ahensiyang nagbibigay ng seguro (life insurance) sa mga kawaning nagtatrabaho sa mga ahensiya ng gobyerno, lokal na pamahalaan, mga korporasyong pag-aari at kontrolado ng gobyerno, at mga guro sa mga pampublikong paaralan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#800080">Social Security System (SSS)</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang ahensiya ng gobyerno na nagbibigay ng seguro sa mga kawani ng pribadong kompanya at sa kanilang pamilya sa oras ng pangangailangan katulad ng kaniyang pagkakasakit, pagkabalda, pagretiro, pagkamatay, at pagdadalang-tao kung ang kawani ay babae. Ang segurong ito ay ibinibigay ng estado upang maiwasang maging pasanin ng lipunan ang kawaning nawalan ng hanapbuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#800080">Pag-IBIG Fund</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay itinatag upang matulungan ang mga kasapi nito sa panahon ng kanilang pangangailangan lalo na sa pabahay. Ang mga empleyado sa pamahalaan man o pribadong sektor ay kinakailangang maging kasapi rito. Ang mga taong may sariling negosyo at mga Overseas Filipino Workers (OFW) ay maaaring maging boluntaryong kasapi. Tulad ng mga kasapi ng GSIS at SSS, ang kasapi ng Pag- IBIG Fund ay may buwanang kontribusyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Registered Companies</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga rehistradong kompanya (registered companies) ay yaong mga kompanyang nakarehistro sa Komisyon sa Panagot at Palitan (Securities and Exchange Commisssion o SEC) matapos magsumite ng basic at additional documetary requirements, at magbayad ng filing fee. Magkaiba ang basic, additional requirements, at filing fee sa pagpaparehistro ng stock at non-stock corporations, at partnership.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5. Pre-Need Companies</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'pre-need companies' ay mga kompanya o establisimyento na rehistrado sa SEC na pinagkalooban ng nararapat na lisensiya na mangalakal o mag-alok ng mga kontrata ng preneed o pre-need plans.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga </font><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">'Regulators'</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Ang Bangko Sentral ng Pilipinas (BSP)</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag sa pamamagitan ng Republic Act No. 7653, ang BSP ay itinalaga bilang central monetary authority ng bansa. Ito ang pangunahing institusyong naglalayong mapanatili ang katatagan ng halaga ng bilihin at ng ating pananalapi. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Ang Philippine Deposit Insurance Corporation (PDIC)</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nasa ilalim ng Department of Finance (DOF), ang PDIC ang sangay ng pamahalaan na naatasang magbigay-proteksiyon sa mga depositor at tumulong na mapanatiling matatag ang sistemang pinansiyal sa bansa.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang PDIC ay nagsisilbi bilang tagaseguro ng deposito. Sakaling magsara ang isang bangko, dagliang sinusuri ng PDIC ang mga rekord patungkol sa mga deposito pati na rin ang mga rekord ukol sa assets ng bangko upang maihanda ang listahan ng mga insured deposits sa nagsarang bangko.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br>
																							Ang PDIC ay may kapangyarihan na suriin ang mga bangko sa pahintulot ng Monetary Board (MB) ng BSP. Ang PDIC ang namamahala sa mga nagsasarang bangko. Itinalaga ito ng batas na maging receiver at liquidator ng nagsarang bangko. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gawain ng PDIC bilang receiver na pamahalaan ang lahat ng transaksiyon at mga rekord ng bangko sa pamamagitan ng pisikal na pag-take-over sa isinarang bangko. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang receiver, kinakailangang magdesisyon ang PDIC nang hindi hihigit sa 90 araw kung ang nagsarang bangko ay maaari pang mabuksan muli o ilikida na lamang ang mga natira nitong ari-arian.</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagbebenta ng mga natirang ari-arian ng nagsarang bangko ay isinasagawa ng PDIC upang mabayaran ang mga pinagkakautangan (creditor) nito ayon sa pagkakasunod-sunod (preference of credit) na isinasaad sa Civil Code.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binigyan din ng batas ng kapangyarihan ang PDIC na mag-imbestiga sa mga anomalya sa bangko patungkol sa unsafe and unsound banking practices at magpataw ng karampatang multa batay sa tuntuning nakasaad sa batas. Maaari ding kasuhan ang mga opisyal at empleyado ng bangkong sangkot sa anomalya.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; <br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">3. Securities and Exchange Commission (SEC)</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nasa ilalim ng DOF, ang SEC ang nagtatala o nagrerehistro sa mga kompanya sa bansa. Nagbibigay ito ng mga impormasyon ukol sa pagbili ng mga panagot at bono. Nag-aatas din ito sa mga kompanya na magsumite ng kanilang taunang ulat. Nagbibigay din ang SEC ng mga impormasyon upang maging gabay sa matalinong desisyon sa pamumuhunan.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br>
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">4. Insurance Commission (IC)</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br>
																							Sa bisa ng Presidential Decree No. 63 na ipinatupad noong Nobyembre 20, 1972, ang IC ay itinatag bilang ahensiya na mangangasiwa at mamamatnubay sa negosyo ng pagseseguro (insurance business) ayon sa itinalaga ng Insurance Code. Ang ahensya ay nasa ilalim ng pamamahala ng DOF. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Layunin ng IC na panatilihing matatag ang mga kompanyang nagseseguro ng buhay ng tao, kalusugan, mga ari-arian, kalikasan at iba pa upang mabigyan ng sapat na proteksiyon ang publiko (insuring public) sa pamamagitan ng mabilisang pagtugon at pagbabayad ng kaukulang benepisyo at insurance claims ng mga ito. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; </font></td>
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
														Ang Bangko Sentral</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Pilipinas</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang tagapangasiwa ng salapi, pautang, at pagbabangko, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bangko Sentral ng Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay itinatag upang mapangalagaan ang kabuuang ekonomiya ng bansa. Nagpapatupad ito ng mga estratehiya na magsisiguro upang iwasan ang mga suliraning pang-ekonomiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pamamaraan na ginagamit ng BSP upang mapangasiwaan ang suplay ng salapi sa sirkulasyon ay ang sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Open Market Operation</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginagamit ng BSP ang 'securities' upang pangasiwaan ang dami ng salapi sa sirkulasyon. Bibili ang BSP kapag nais nito na magdagdag ng salapi sa sirkulasyon at magbebenta naman kapag nais magbawas ng supply sa ekonomiya. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'securities'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay papel na kumakatawan sa mga asset ng bansa at nagsisilbing garantiya sa transaksiyon na ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Pagtatakda ng Kinakailangang Reserba</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bahagi ng operasyon ng mga bangko ang pagtatabi sa bahagi ng idinepositong pera sa kanila at ang nalabing bahagi ay maaaring ipautang upang lumago at kumita. Ang BSP ang nagtatakda ng reserbang itinatabi ng bangko na ginagamit upang makontrol ang dami ng perang lalabas at maaaring ipautang ng mga bangko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ang layunin ng BSP ay magdagdag ng pera sa sirkulasyon, ibababa nito ang kinakailangang reserba ng mga bangko upang mas marami ang ipautang. Ang multiplier effect ay inaasahang makagpapasigla sa ekonomiya. Ngunit kung kinakailangan naman na bawasan ang sobrang dami ng salapi at maiwasan ang implasyon, itinataas ng BSP ang mga kinakailangang reserba ng mga bangko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Rediscounting Function</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bangko ay nakahihiram din ng pera sa BSP bilang pandagdag sa kanilang reserba. Discount rate ang tawag sa interes na ipinapataw sa pag-utang ng mga bangko sa BSP.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag nais ng BSP na mabawasan ang salapi sa sirkulasyon, itinataas nito ang discount rate. Sa ganitong sitwasyon, iiwas ang mga bangko na manghiram sa BSP at magtago ng mas malaking reserba na lamang kaya hindi madaragdagan ng salapi sa ekonomiya. Ngunit kung nais ng BSP na maging masigla ang ekonomiya, ibinababa nito ang interes ng pagpapautang sa mga bangko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Moral Suasion </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paraang ito, hinihikayat ng BSP ang mga bangko na gumawa at kumilos ayon sa layunin ng BSP. Ginagawa ito upang mapatatag ang kalagayang pananalapi ng bansa nang hindi gumagamit ng anumang patakaran.</font></td>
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