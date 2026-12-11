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
<title>Mga Katangiang Pisikal ng Daigdig - Araling Panlipunan sa KPluz.com</title>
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
										Mga Katangiang Pisikal ng Daigdig</font></span></p>
										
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
														<font face="Arial" color="#800080" style="font-size: 18pt">
														<b>Istruktura ng Daigdig</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa ang daigdig sa walong planetang umiinog sa isang malaking bituin, ang araw. Bumubuo sa tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">sistemang solar</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang mga ito. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">araw</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nagsisilbing pangunahing pinagmumulan ng enerhiya ng buong sistema.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binubuo ang pisikal na katangian ng daigdig ng kalawakan, kalupaan, katubigan, klima, buhay-halaman, buhay-hayop, at mga mineral. Nakaiimpluwensiya ang bawat katangian sa isa't isa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sistema ng halaman o behetasyon, halimbawa, ay nakasalalay hindi lang sa tubig, hangin, at araw, kundi pati na rin sa mga hayop na tumutulong sa kanilang reproduksyon. Ang mga hayop naman ay nabubuhay sa pamamagitan ng pagkain ng halaman o ibang hayop.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang lalong maunawaan ang kaugnayan ng mga buhay na nilalang sa isa't isa, mahalagang maintindihan muna ang mga pisikal na katangian ng daigdig.&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Patong o 'Layers' ng Daigdig </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang daigdig ay binubuo ng tatlong patong o 'layers': ang crust, ang mantle, at ang 'core'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'crust'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang matigas, mabato, at pinakaibabaw na bahagi ng planetang ito. Dito nakatira ang mga tao. Umaabot ang kapal nito nang higit sa 30 kilometro (km) palalim mula sa mga kontinente. Subalit sa mga karagatan, ito ay may kapal lamang na 5-7 km.<br>
																							<br>
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'mantle'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang patong ng mga batong napakainit kaya malambot at natutunaw ang ilang bahagi nito.<br>
																							<br>
																							Ang tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'core'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang kaloob-loobang bahagi ng daigdig na binubuo ng mga metal tulad ng iron at nickel.&nbsp; Ito ay binubuo ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'outer core' </font><font face="Verdana" style="font-size: 13pt" color="#333333">na likido at </font><font face="Verdana" style="font-size: 13pt" color="#990000">'inner core'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na solido.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'crust' at ang bahaging ibabaw ng 'mantle' ang bumubuo ng tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'lithosphere'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng daigdig.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mahahalagang Kaalaman </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Tungkol sa Daigdig</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">&nbsp;</font><div align="center">
																								<table border="1" width="473" cellspacing="0" cellpadding="0" bordercolor="#C7D7EF" style="margin-left: 0; margin-bottom: 30">
																									<tr>
																										<td width="262" align="center"><font FACE="Verdana" style="font-size: 11pt" color="#800080">
																										<p style="margin-top: 5px; margin-bottom: 5px">Tinatayang Bigat (mass) </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Verdana" style="font-size: 11pt" color="#333333">
																										5.972 x 10<sup>24</sup> kg.</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center"><font FACE="Verdana" style="font-size: 11pt" color="#800080">
																										<p style="margin-top: 5px; margin-bottom: 5px">Tinatayang Edad </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Verdana" style="font-size: 11pt" color="#333333">
																										4.6 bilyong taon</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Lawak ng Ibabaw ng Daigdig</font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">510,066,000 sq. km.</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Lawak ng Kalupaan </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">148,258,000 sq. km.</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Lawak ng Karagatan&nbsp; </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">335,258,000 sq.km.</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Kabuuang Lawak ng Katubigan&nbsp; </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">361,419,000 sq. km.</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Diyametro sa Equator </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">12,753 km</font></td>
																									</tr>
																									<tr>
																										<td width="262" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#800080">Diyametro sa Poles </font></td>
																										<td width="205" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Verdana" style="font-size: 11pt" color="#333333">12,710 km</font></td>
																									</tr>
																								</table>
																							</div></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kalupaan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Humigit-kumulang sa 29% ng ibabaw ng daigdig ang kalupaan. Tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'kontinente'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang mga pinakamalalawak na masa ng lupa sa ibabaw ng daigdig. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pakahulugan ng mga siyentipiko, mayroon lamang apat na kontinente. Subalit dahil sa nakasanayan na ng tao, may itinuturing na pitong kontinente sa daigdig. May mga kontinenteng magkakaugnay samantalang ang iba ay napapalibutan ng katubigan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pinagmulan ng mga Kontinente </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung susuriin ang isang mapa, mapapansing ang mga baybayin ng silangang bahagi ng South America at kanlurang bahagi ng Africa ay tila lapat at akma sa isa’t isa na parang mga piraso ng isang malaking 'jigsaw puzzle'. Ito ay sa kadahilanang dating magkaugnay ang dalawang lupaing ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Theory of Continental Drift'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, noong may 200 milyong taon na ang nakaraan, ang mga kalupaan sa daigdig ay magkakadugtong at bumubuo ng isang dambuhalang kontinente sa gitna ng dagat Panthalassa. Ang tawag sa kontinenteng ito ay 																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Pangaea'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkaraan ng 100 milyong taon nahati ang Pangaea sa dalawang malalaking sub-kontinente sa hilagang hemispero. Ang ikalawang bahagi ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Gandwana Land'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na napaanod naman sa timog hemispero at nahati sa mga kontinente ng Timog Amerika at Aprika.</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Nang lumaon, dahil sa patuloy na pag-kakaanod at pagkakahiwalay ng mga kontinente, pito (7) ang nabuong kontinente na siya ngayong tinitirhan ng iba't ibang lahi at nasyon sa daigdig.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Kontinente ng Daigdig </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pitong kontinente ng daigdig ay ang mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Asya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Asya ang pinakamalaking kontinente sa daigdig. Halos sakop nito ang ikatlong bahagi ng tuyong kalupaan ng mundo. Sa bandang hilaga nito ang Karagatan ng Arctic at inihihiwalay ito ng Reef Sea sa kontinente ng Aprica. Ang pinakamalaking Karagatan ng Pacific ang yumayakap sa kalakhan nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Europa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit na maliit at hindi regular ang korte ng Europa kaysa Asya. Matatagpuan din ito sa Hilagang Hemispero. Mayroon itong tatlong pangunahing peninsula sa silangan: ang Iberian Peninsula (binubuo ng Espanya at Portugal), Italya, at ang Balkan Peninsula. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Aprica </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pangalawang pinakamalaking kontinente sa daigdig ang Aprica. Nakalatag ito nang halos pantay ang distribusyon ng lupain sa magkabilang bahagi ng ekwador. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Hilagang Amerika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malawak ang Hilagang Amerika mula silangan patungong kanluran. Mahaba rin ito mula hilaga hanggang timog dahil sa mga pulo ng Arctic. Binubuo ito ng malalaking bloke ng lupain na may sukat na 6,437 kilometre mula silangan patungong kanluran kung magmumula sa Cape Race, Newfoundland hanggang Cape Prince of Wales sa Alaska. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Timog Amerika</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tulad ng Aprica, nakalatag din ang Timog Amerika sa ekwador. May sukat itong 7,725 km. mula hilaga hanggang timog. Mula silangan naman hanggang kanluran, ito ay may sukat na 5,150 km. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Australia at Oceania</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binubuo ito ng mga lupain ng Australia, New Zealand, at mga pulo sa mga karagatan sa silangan. Nahahati ito sa Micronesia, Polynesia, at Melanesia. Ang Australia ay itinuturing ding isang bansang kontinente. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Antarctica</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tila isang madahon subalit baluktot na puno ang korte ng Antartica. Hindi nakasentro ang Timog Polo. Mayroon din itong hugis baywang na may sukat na 1,609 km. sa Palmer Peninsula na nasa 63°S at sa dalawang Dagat ng Ross at Weddell.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ilang Datos ukol sa mga Kontinente</font><div align="center">
																								<table border="1" width="473" cellspacing="0" cellpadding="0" bordercolor="#C7D7EF" style="margin-left: 0; margin-bottom: 30">
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#800080">
																										<p style="margin-top: 5px; margin-bottom: 5px">Kontinente</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 12pt" color="#800080">Lawak (km²)</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 12pt" color="#800080">Populasyon(2009)</font></td>
																										<td width="105" align="center"><font FACE="Arial" style="font-size: 12pt" color="#800080">
																										<p style="margin-top: 5px; margin-bottom: 5px">Bilang ng Bansa</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">
																										<p style="margin-top: 5px; margin-bottom: 5px">Asya&nbsp;&nbsp; </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">44,614,000</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">4,088,647,780</font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">44</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">Africa&nbsp; </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">30,218,000</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">&nbsp;990,189,529</font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">53</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">Europe&nbsp;&nbsp; </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">10,505,000</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">728,227,141</font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">47</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">North America&nbsp; </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">24,230,000 </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">534,051,188</font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">23</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">South America&nbsp; </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">12,814,000 </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">392,366,329</font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">12</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">Antarctica </font></td>
																										<td width="104" align="center"><font FACE="Arial" style="font-size: 11pt" color="#333333">14,245,000</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font face="Arial" style="font-size: 11pt" color="#333333">--- </font></td>
																										<td width="105" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">0</font></td>
																									</tr>
																									<tr>
																										<td width="156" align="center"><font FACE="Arial" style="font-size: 12pt" color="#000080">Australia at Oceania</font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">8,503,000 </font></td>
																										<td width="104" align="center">
																										<p style="margin-top: 5px; margin-bottom: 5px"><font FACE="Arial" style="font-size: 11pt" color="#333333">34,685,745</font></td>
																										<td width="105" align="center"><font FACE="Arial" style="font-size: 11pt" color="#333333">14</font></td>
																									</tr>
																								</table>
																							</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang 'Pacific Ring of Fire' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang malawakang hangganan ng Asya, North America, at South America ay matatagpuan sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Pacific Ring of Fire'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Saklaw nito ang kanlurang hangganan ng South America at North America patungong hilaga sa Aleutian Islands ng Alaska, pababa sa silangang hangganan ng Asya hanggang New Zealand sa Timog Oceania. </font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/geography/ring-of-fire.jpg" width="300" height="211"><p style="margin-left:30px; margin-right:30px; margin-top:5px; margin-bottom:20px" align="justify"><font face="Arial" style="font-size: 12pt" color="#800080"><b>Ang 'Pacific Ring of Fire'</b> (ipinakikitang kulay dilaw)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinatawag itong 'Ring of Fire' dahil matindi ang pagputok ng mga bulkan at paglindol sa rehiyong ito bunga ng pag-uumpugan ng mga 'tectonic plates' o tipak ng 'crust' ng daigdig kung saan nakapatong ang mga naturang kontinente.<br><br>Sa kasaysayan, tinatayang may 540 bulkan na ang pumutok at 75% sa mga ito ay nasa Pacific Ring of Fire. Ilan sa mga bulkan sa Pacific Ring of Fire na pumutok at nagdulot ng malaking pinsala ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. ang Tambora noong 1815 kung saan 70,000 ang namatay,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. ang Krakatoa noong 1883 kung saan 36,000 ang namatay, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Mt. Pelee noong 1902 kung saan 30,000 ang namatay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ilan sa mga bansang labis na napinsala ng malalakas na lindol ang China noong 1556 (830,000 ang namatay) at 1976 (242,000 ang namatay), Japan noong 1923 (143,000 ang namatay), Sumatra noong 2004(227,898 ang namatay), at Haiti noong 2010 (222,570 ang namatay).</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Katubigan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matagal ding panahong apat na karagatan lamang ang kinilala sa daigdig: Pacific, Atlantic, Indian, at Arctic.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 2000 lamang itinakda ng International Hydrographic Organization ang isang panibagong karagatan na pumapalibot sa Antarctica: ang Southern Ocean na umaabot hanggang 60 degrees S latitude.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Karagatan ng Daigdig</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#800080">1. Pacific Ocean</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lawak</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (kuwadrado kilometro): 155,557,000</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Average na Lalim</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (talampakan): 12,926</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakamalalim na Bahagi</font><font face="Verdana" style="font-size: 13pt" color="#333333">: Mariana Trench,</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">35,840 talampakang lalim</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#800080">2. Atlantic Ocean</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lawak</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (kuwadrado kilometro): 76,762,000</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Average na Lalim</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (talampakan): 11,730</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakamalalim na Bahagi</font><font face="Verdana" style="font-size: 13pt" color="#333333">: Puerto Rico Trench,<br>
																							28,232 talampakang lalim</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#800080">3. Indian Ocean</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lawak</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (kuwadrado kilometro): 68,556,000</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Average na Lalim</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (talampakan): 12,596</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakamalalim na Bahagi</font><font face="Verdana" style="font-size: 13pt" color="#333333">: Sunda Trench, 25,344<br>
																							talampakang lalim</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#800080">4. Arctic Ocean</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lawak</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (kuwadrado kilometro): 14,056,000</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Average na Lalim</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (talampakan): 3,407</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakamalalim na Bahagi</font><font face="Verdana" style="font-size: 13pt" color="#333333">: Eurasia Basin, 17,881<br>
																							talampakang lalim</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#800080">5. Southern Ocean</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lawak</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (kuwadrado kilometro): 20,327,000</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Average na Lalim</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (talampakan): 13,100</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakamalalim na Bahagi</font><font face="Verdana" style="font-size: 13pt" color="#333333">: katimugang dulo ng South Sandwich Trench, 23,737 talampakang lalim,</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan sa mga karagatan ang ilang pinakamalalim na bahagi ng daigdig. Pangunahin sa talaan ang Challenger Deep sa Mariana Trench na nasa kanlurang bahagi ng Pacific Ocean. Iba pang malalim na 'trenches' ang Puerto Rico Trench sa Atlantic Ocean, Java Trench sa Indian Ocean, at Eurasia Basin sa Arctic Ocean.</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Marami pang dagat na matatagpuan sa daigdig na kadalasang bahagyang napaliligiran ng mga lupain. Pinakamalalaking dagat sa daigdig ang West Philippine Sea, Caribbean Sea, at Mediterranean Sea.</font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Epekto ng Heograpiya</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Pamumuhay ng Tao</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kaugnayan ng Heograpiya sa Kultura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May malaking impluwensiya sa kultura ng tao ang kanilang kinalalagyan sa 																							ibabaw ng daigdig. Halimbawa, dapat magsuot ang mga Eskimo sa Alaska ng 																							makakapal na damit at tumira sa igloo upang malabanan nila ang lamig sa bahaging ito 																							ng daigdig. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kailangan namang magsuot ng makakapal na putong sa ulo ang mga Indian 																							sa mainit na lugar sa Kapatagan ng Deccan at mga tao sa Arabia upang malabanan 																							ang init dahil sa mainit na klima sa kanilang lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga istilo ng mga bahay sa pook 																							na nagyeyelo kung taglamig ay kakaiba sa mga tahanan ng mga tao sa tropikal na mga 																							bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pangingisda ang ikinabubuhay ng maraming nakatira sa mga peninsula o hindi 																							kaya ay paglalayag o pakikipagkalakalan sa ibayong dagat. Higit na maunlad ang kabuhayan ng mga bansang sagana sa likas na yaman kaysa mga bansang salat dito. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May kinalaman din ang heograpiya sa paniniwala o relihiyon ng mga tao. 																							</font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kaugnayan ng Heograpiya sa Pag-unlad </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging mahalaga ang heograpiya sa pagtatatag at pagbagsak ng mga bansa. 																							Naging makapangyarihan ang Carthage noong sinaunang panahon dahil nasa teritoryo 																							nito ang Dagat Mediterranean. Subalit nang mapasakamay ng mga Romano ang 																							nabanggit na dagat, bumagsak ang Carthage, nawalan ito ng halaga sa daigdig at 																							naging matatag naman ang Imperyong Roma.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga ang Dagat Mediterranean 																							sapagkat ito ang nag-uugnay sa mga bansa sa Europa, Asya, at Aprica. 																							Ang mga bansang nakatuklas ng ibang lupain sa ibang kontinente, gaya ng 																							Espanya at Portugal noong ika-14 na siglo, ay nakaungos sa ibang bansa dahil sa 																							kaalaman sa heograpiya at naging mga mananakop at maunlad na bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga 																							bansa ring naging maunlad dahil pinag-aralan nila ang paggamit ng mga yamang-likas 																							ng kanilang teritoryo o kaya'y tumuklas at gumamit ng mga yamang-likas ng ibang 																							lupain upang manguna sa kalakalan at mga gawaing pampulitika sa buong daigdig, 																							kagaya ng Inglatera at Amerika. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaiba ang lupa na nabubuo sa malapit na bundok sa mga kapatagan kaysa doon sa 																							malapit sa dagat. Dahil dito, iba rin ang sistema ng pagtatanim, at mga gawaing 																							pang-ekonomiya sa bawat lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga lupang sagana sa mineral ay 																							nakapagbibigay ng ginto, pilak, tanso, at iba pang uri ng mineral na magagamit at 																							nagpapaunlad sa mga pamayanan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bulubunduking may minahan ng mga 																							ginto at mineral ay matatag na sandigan ng maunlad na ekonomiya. Dahil dito, 																							maraming mga lupaing mayaman sa mineral ang nasakop noong panahon ng 																							kolonyalismo at pagpapalawak ng teritoryo. 																							</font></td>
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
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kaugnayan ng Heograpiya sa mga</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Malalaking Pandaigdigang Pangyayari </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kaugnayan ng heograpiya sa mga pandaigdigang penomena tulad ng 																							El Niño, global warming, greenhouse effect, bagyo, sandstorm, tornado, lindol, tsunami, 																							La Niña at iba pa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May iba't ibang epekto ang pagkakaiba-iba ng klima, elebasyon, 																							porma ng kalupaan, katubigan, behetasyon o sistema ng halaman, uri ng lupa, at mineral. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang porma o elebasyon ng lupa ay nakakaimpluwensiya sa klima. Naaapektuhan ng 																							elebasyon ang temperatura at patak ng ulan, ang epektong tinatawag na rain 																							shadow sa mga bulubundukin, ang pababang pag-agos ng malamig na hangin sa 																							gabi, mga ihip ng hangin sa lambak at kabundukan, ang lakas at direksyon ng 																							hangin, at iba pa. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naaapektuhan din ng porma at elebasyon ng lupa ang mga katubigan. Ang 																							presipitasyon, distribusyon ng katubigan, pagkawala ng tubig sa mababang lugar, 																							distribusyon ng karagatan, ilog at mga lawa ay nakasalalay sa taas o baba at anyo 																							ng lupa. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May epekto rin ang porma ng lupa sa behetasyon o sistema ng halaman. Dahil sa 																							epekto nito sa lupa at klima, iba-iba ang uri ng mga halamang tumutubo sa bawat 																							lugar. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang klima ay may malaking epekto sa pag-iiba-iba ng 																							temperatura, pagkatuyo o pagkabasa ng lupa, at sa pagkabuo at pagkasira nito. 																							Reponsable ang klima sa sukat ng ulan at dami ng tubig na nasa kalupaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa 																							klima, iba-iba ang uri ng lupa sa maiinit at malalamig na lugar. Iba-ibang halaman 																							ang tumutubo sa iba’t ibang lugar batay sa lamig o init ng panahon. Dahil dyan, iba’t 																							iba rin ang uri ng mga kalakal na ipinagbibili ng mga bansa sa pandaigdigang 																							pamilihan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">llan lamang ang mga nabanggit na halimbawa sa mga nagiging kaugnayan ng 																							bawat salik ng heograpiya sa isa't isa at sa mga pandaigdigang penomena. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan, nararanasan natin ang tindi ng init o global warming. Sinasabing matindi 																							ang init na nararanasan sa kasalukuyan kaysa naranasan ng mga tao 50 taon na ang 																							nakaraan.</font></td>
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