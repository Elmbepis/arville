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
<title>Kasarinlan ng Pilipinas mula sa Estados Unidos - Araling Panlipunan sa 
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:50px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kasarinlan ng Pilipinas</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										mula sa Estados 
										Unidos</font></span>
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
														<p align="center"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Batas ng Pilipinas<br>
														ng 1902 o Batas Cooper</font></b><font face="Arial" style="font-size: 18pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1902, itinaguyod ni Kongresista Henry Allen Cooper ang panukalang 
																							Batas na nagtatadhana sa pagpapadala ng dalawang residenteng komisyonado. 
																							Ito ay tinawag na 'Batas Cooper' at nakilala rin bilang 'Batas ng Pilipinas ng 1902' o 'Philippine Bill of 1902'.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bibigyan sila ng karapatang makilahok sa mga debate o sesyon ng Mababang 
																							Kapulungan sa Kongreso ng Estados Unidos ngunit walang karapatang bumoto sa 
																							anumang isyu o batas ng Kapulungan. Ang unang dalawang komisyonadong ipinadala 
																							ay sina Pablo Ocampo at Benito Legarda bilang kinatawan ng Pilipinas.</font></td>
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
														Ang Asembleya Filipina</font></b></font>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagtatatag ng Asembleya Filipina (1907)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Pilipinas 1902 o Batas Cooper ay nagtakda ng probisyon tungkol sa 
																							pagtatatag ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Asembleya Filipina</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kaya noong Hulyo 30, 1907 ay naganap ang isang 
																							halalan ng mga kagawad ng Asembleya Filipina.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay pinasinayaan noong Oktubre 16, 
																							1907 sa Manila Grand Opera House. Nahalal si Sergio Osmena Sr. bilang ispiker at si 
																							Manuel L. Quezon bilang Lider ng Mayorya. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pakikibahagi ng mga Pilipino</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">sa Pamamahala</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban sa pagkakaroon ng Asembleya Filipina, marami pang napatunayan ang 
																							mga Pilipino sa kanilang kahusayan sa pamamahala. Ilan dito ay ang pagkahirang kay 
																							Gregorio Araneta bilang Kalihim ng Pananalapi at Katarungan at kay Cayetano 
																							Arellano bilang Punong Mahistrado ng Korte Suprema.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumawak din ang pakikibahagi 
																							ng mga Pilipino sa Pamahalaang Lokal at Serbisyo Sibil. Noong 1918, tinatayang 4% o 
																							apat na porsyento na lamang ng mga posisyon sa pamahalaan ang hawak ng mga 
																							Amerikano. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Batas na Ginawa ng Asembleya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming Batas na nagawa ang Asembleya. Ang Batas Gabaldon 1907 ay 
																							tungkol sa pagtatayo ng mga paaralan sa buong Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napagtibay din ang mga 
																							batas tungkol sa pagpapaunlad ng sistema ng transportasyon at komunikasyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama rin ang batas tungkol sa sakahan tulad ng patubig at bangkong pansakahan. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pagsalungat ng Komisyon</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">ng Pilipinas sa Asembleya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabila ng pagsisikap ng mga Pilipino sa Mababang Kapulungan na 
																							patunayang may kakayahan sila sa pamamahala ay sinalungat pa rin sila sa maraming isyu ng mga 
																							Amerikanong nagsisilbing Mataas na Kapulungan sa Komisyon ng Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hinadlangan ng mga Amerikano ang pagpapawalang-bisa ng mga batas na mapanupil ng mga Amerikano tulad ng Batas Sedisyon ng 1901, Batas Panunulisan ng 1902, at Batas sa Bandila ng 1907. Maging ang paggamit ng 
																							wikang lokal o dayalekto sa pagtuturo ay hinadlangan ng Komisyon ng Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit ang mga pagsasalungatang ito ay natapos din noong 1916, nang 
																							pagtibayin ang Batas Jones na nagtatadhana sa pagkakaroon ng Senado bilang 
																							Mataas na Kapulungan na siyang papalit sa Komisyon ng Pilipinas.</font></td>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Batas Jones ng 1916</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1916, napagtibay ang batas na nagbigay ng pag-asa sa mga Pilipino sa 
																							pagkakamit ng kalayaan kung mapapatunayan nilang may kakayahan na sila sa 
																							pagsasarili.  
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ni Kinatawan William Atkinson Jones ng Virginia ay 
																							nilagdaan ni Pangulong Woodrow Wilson ang batas noong Agosto 29, 1916. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Batas Jones, kailangang masanay ang mga Pilipino sa kanilang sariling 
																							pamamahala lalo na sa paggawa ng batas. Subalit nanatiling Amerikano pa rin ang may 
																							hawak ng Sangay Tagapagpaganap at sila pa rin ang tutukoy sa kahandaan ng mga 
																							Pilipino. Samakatuwid, walang katiyakan ang kalayaan sa ilalim ng Batas Jones.</font></td>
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
														Paligsahan ng mga 
														Pilipino</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														sa Pulitika</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng pagsisikap ng mga Pilipino ay umigting din ang labanang pulitikal sa 
																							pagitan ng mga Pilipino. Noong 1916, kinilalang lider ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Partido Nacionalista</font><font face="Verdana" style="font-size: 13pt" color="#333333"> si Sergio 
																							Osmena ngunit hindi matanggap ni Quezon dahil siya ang Pangulo ng Senado o ang 
																							Mataas na Kapulungan.  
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag naman si Teodoro Sandico ng hiwalay na Partido 
																							Democrata Nacional, na ikinatuwa naman ng mga Progresista, kaya nagsanib ang 
																							dalawang partido sa ilalim ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Partido Democrata</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinamunuan nina Claro M. Recto, 
																							Pio Valenzuela, at Jose Alejandro. Sila ang naging oposisyon ng Partido Nacionalista. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit sinikap pa rin ng mga Pilipino lalo na nina Quezon at Osmena na maayos 
																							ang kanilang sigalot. Sa haba ng mga tunggalian nila ay nabuo pa rin ang Consejo 
																							Supremo Nacional upang itaguyod ang kalayaan ng Pilipinas.</font></td>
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
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Batas 
														Hare-Hawes-Cutting</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" size="5" color="#800080">
														at Batas 
														Tydings-McDuffie</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Sinasaad ng Dalawang Batas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing ang Batas Tydings-Mc Duffie ay halos kopya lamang ng Batas Hare-Hawes-Cutting. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang parehong Batas ay nagsasaad ng mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagbabago ng 
																							Kumbensyong Konstitusyonal na bubuo ng Saligang Batas para sa Pilipinas, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp; paglagda ng Pangulo ng Estados Unidos sa 
																							nabuong Saligang Batas ng Pilipinas,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagdaraos ng isang plebisito upang maiharap at mapagtibay ng sambayanan ang Saligang Batas, at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Pagpapahayag ng Kalayaan ng Pilipinas matapos ang 10 taong 
																							transisyon sa pamamahala. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagtutol ni Quezon sa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Batas Hare-Hawes-Cutting</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon kay Quezon, hindi mainam ang ilang probisyon ng Batas Hare-Hawes-Cutting tulad ng:  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pananatili ng mga base-militar sa Pilipinas, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. hindi patas na 
																							kalakalan sa pagitan ng Pilipinas at Estados Unidos, at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagkakaroon ng makapangyarihang Komisyonado mula sa Amerika.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">OSROX Laban kay Quezon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging magkaiba ang pagtanggap nina Quezon at OSROX tungkol sa Batas 
																							Hare-Hawes-Cutting kaya nahati ang Partido Nacionalista.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang laban sa batas ay pinamunuan ni 
																							Quezon at ang sang-ayon naman dito ay pinamunuan nina Osmena at Roxas (OSROX). Dahil dito, 
																							sinikap nina Osmena at Roxas na iharap sa isang plebesito ang Batas Hare-Hawes-Cutting subali't sinalungat ito ni Quezon sa dahilang magastos.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa halip ay inayos niya 
																							ang Lehislatura sa pamamagitan ng pagpapalit kina Osmena bilang Pangulong 
																							Protempore ng Senado at Roxas bilang Ispiker ng Kapulungan ng mga Kinatawan. 
																							Inilagay din niyaang mga kaalyado niya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagtanggi ng Lehislatura sa Batas Hare-Hawes-Cutting ay kinailangan ni 
																							Quezon na maghanap ng mas mabuting batas para sa pinakahihintay na kalayaan ng 
																							Pilipinas.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagpalit ng Batas Tydings-Mc Duffie</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">sa Batas Hare-Hawes-Cutting</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagdating ni Quezon sa Estados Unidos ay lubha siyang nahirapan sa kanyang 
																							misyong pangkalayaan dahil may mabigat na isyung pangkabuhayan sa Estados 
																							Unidos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit sa kabila noon ay nagsikap si Quezon na makakuha ng suporta mula 
																							kina Senador Millard Tydings at Kinatawan John Mc Duffie. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Marso 24, 1934, 
																							nilagdaan ni Pangulong Roosevelt ang Batas Tydings-Mc Duffie.</font></td>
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
														<p align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Saligang Batas ng 
														1935</font></b></font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang mapagtibay ng Lehislatura ng Pilipinas ang Batas Tydings-Mc Duffie, 
																							kaagad itinatag ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Kumbensyong Konstitusyonal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong Hulyo 10, 1934. Naganap 
																							ang halalan para sa dalawandaan at dalawang (202) delegado. Napili na Pangulo ng 
																							Kumbensyong Konstitusyonal si 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Claro M. Recto</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga nilalaman ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Saligang Batas ng 1935</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay halos mula sa Saligang Batas ng Estados Unidos maliban sa pagkakaroon ng isang Kapulungan sa Lehislatura 
																							(Unicameral National Assembly).  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinikap ng mga Pilipino na makabuo ng Saligang 
																							Batas na katanggap-tanggap sa Pangulo ng Estados Unidos dahil ito ay isang proseso 
																							na dapat mangyari upang makalaya ang Pilipinas. Pinagbatayan din ang mga Saligang Batas ng Biak-na-Bato at Malolos, ang mga nagawa ng Komisyong 
																							Schurman at Taft, ang Batas Jones, at iba pang batas na nabuo ng mga Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karamihan sa kasapi ng Kumbensyong Konstitusyonal ay mga nag-aral bilang 
																							pensionados sa Estados Unidos at nagnais na makaranas ng pagsasarili sa 
																							pamahalaan.  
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Marso 8, 1935 natapos ang Saligang Batas ng 1935. Pinirmahan 
																							ito ni Pangulong Franklin Delano Roosevelt noong Marso 23, 1935, at napagtibay sa 
																							pamamagitan ng plebisito noong Mayo 14, 1935. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natapos ang mahaba at matiyagang paghihintay ng mga Pilipino at sa kaunaunahang 
																							pagkakataon ay nakapaghalal ang sambayanang Pilipino ng Pangulo at 
																							Ikalawang Pangulo para sa Pamahalaang Komonwelt.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pamahalaang 
														Komonwelt</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Nobyembre 15, 1935, pinasinayaan ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaang Komonwelt</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa 
																							Gusali ng Lehislatura. Sa harap ng halos kalahating milyong Pilipino na nagtipon sa 
																							Sunken Garden sa Maynila ay nanumpa bilang Pangulo si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Manuel L. Quezon</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sumumpa rin si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sergio Osmena</font><font face="Verdana" style="font-size: 13pt" color="#333333">, bilang Pangalawang Pangulo. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagwagi si Quezon sa naganap 
																							na halalan laban kina Emilio Aguinaldo (pinuno ng Himagsikan at Unang Pangulo ng 
																							Republika ng Pilipinas), Gregorio Aglipay (nagtatag ng Iglesia Filipina Independiente), 
																							at Pascual Racuyal (nagtatag ng National Medical Hospital sa Mandaluyong). </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinuligsa 
																							ng ilan ang muling pagsasanib o koalisyon nina Quezon at Osmena, subalit tulad ng 
																							inaasahan ay nagwagi ang dalawa sa halalan noong Setyembre 17, 1935. Naging 
																							hudyat ito sa pagsasarili ng mga Pilipino tungo sa kalayaan.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:-5px; margin-bottom:0" align="center"><font face="Arial" style="font-size: 18pt; font-weight:700" color="#800080">Mga Nagawa ng Pamahalaang </font>
														<p style="margin-left:30px; margin-right:30px; margin-top:-5px; margin-bottom:0" align="center">
														<font face="Arial" style="font-size: 18pt; font-weight:700" color="#800080">
														Komonwelt Tungo sa 
														Kasarinlan </font>
																																		</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga matagumpay na naisagawa ng mga Pilipino sa panahon ng Komonwelt tungo sa kalayaan ng bansa ay ang mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Ekonomiya</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Itinatag ang Sanggunian ng Pambansang Kabuhayan upang tumugon sa 
																							suliraning pangkabuhayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Lumaganap ang industriya ng pagmimina, tela, tabako, langis ng niyog, 
																							bigas at mais na pinangasiwaan ng National Rice and Corn Corporation. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Napabuti rin ang suplay ng kuryente at tubig. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pagbibigay ng sapat na sahod sa mga manggagawa, pagtatakda sa 8 oras na 
																							paggawa, at pagbuo ng hukumang lilitis sa pang-aabuso sa mga manggagawa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagbabahagi ng lupain sa mga magsasaka ngunit hindi nagtagumpay ang 
																							programa dahil sa mga hacienderong tumulong kay Quezon sa halalan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Itinaguyod ang Kagandahang Asal o Code of Ethics ni Pangulong Quezon. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Pulitika</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Paghihiwalay ng Simbahan at Estado. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagkakaroon ng mga sangay, kagawaran at ahensya ng pamahalaan na 
																							tumitiyak sa maayos na serbisyong publiko tulad ng pananalapi, katarungan, 
																							pangangalakal, paggawa, at edukasyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pagpapatatag ng sistemang prudensyal at demokrasya. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Relihiyon</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pagdating ng Protestantismo o ang pagiging malaya sa pagpili ng 
																							relihiyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagpapatuloy ng Katolisismo sa bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Kultura</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Malawak ang impluwensyang naiwan ng mga Amerikano sa ating sining sa 
																							sayaw tulad ng mga sayaw na rhumba, jazz, samba, at polka. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Kundiman at banyagang musika sa mga komposisyon nina Nicanor Abelardo 
																							at Felipe Buencamino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Mga pinta nina Fernando Amorsolo at Fabian Dela Rosa. Tungkol sa 
																							pamumuhay sa nayon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Nakilala si Guillermo Tolentino sa larangan ng iskultura. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Sa larangan ng arkitektura ay naging bantog sina Juan Napkil at Juan Arellano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Sa panitikan ay nakilala sina Lope K. Santos, Severino Reyes, at Rafael 
																							Palma. Dumami rin ang mga manunulat dahil sa kalayaang tinatamasa ng mga 
																							Pilipino. Dumami ang mga pahayagan at magasin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Pagkahilig natin sa mga artistang mula sa Hollywood. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Libangan</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Larong baseball, football, bowling, volleyball, bilyar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagsikat ng kinagigiliwan ng maraming Pilipino basketball. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Edukasyon</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Tumaas ang karunungan (literacy) sa pamamagitan ng malawakang 
																							edukasyon sa elementarya, adult education, bokasyonal, at paghihikayat sa 
																							mga pribadong paaralan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Paggamit ng wikang Ingles sa paaralan at pang-araw-araw na pakikipag-usap. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Pampulitika</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Kauna-unahang pagkakataon na nakaboto ang mga babae na dating gawain 
																							ng mga lalaki lamang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Noong Disyembre 14, 1937 ay nahalal na unang Konsehal ng Maynila si 
																							Carmen Planas, at si Elisa Ochoa naman bilang kinatawan sa Mababang 
																							Kapulungan. </font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>&nbsp;Tanggulang Pambansa</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Sa pamamagitan ng Batas Komonwelt Blg. 1 ay itinadhana na ang mga 
																							mamamayang may gulang 21 pataas na nasa maayos na kondisyon ang 
																							pangangatawan ay dapat maglingkod sa Tanggulang Pambansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ginawang Tagapayong Militar si Gen. Douglas McArthur upang bumuo at 
																							magsanay ng mga sundalong Pilipino (Ang paghahanda ay nagamit sa 
																							Ikalawang Digmaang Pandaigdig). 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Binatikos ang malaking pasahod kay Gen. Douglas Mc Arthur na nakatira pa sa 
																							Manila Hotel. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Wikang Pambansa</b> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Naitatag ang Surian ng Wikang Pambansa noong Nobyembre 13, 1936 sa 
																							pamamagitan ng Batas Blg. 184 na nagsasagawa ng pag-aaral tungkol sa 
																							Pambansang Wika. Dahil dito itinuring na 'Ama ng Wikang Pambansa' si 
																							PangulongQuezon at nagdiriwang tayo ng Araw ng Wika tuwing Agosto. 
																							(Ngayon ay Buwan ng Wika.) 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Naging batayan ang Tagalog sa pagbuo ng Pilipino bilang Wikang Pambansa 
																							noong Hulyo 4, 1946 ayon sa Batas Blg. 570. 
																							</font>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Transportasyon at Komunikasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Lumaganap ang paggamit ng tren, mga sasakyang pandagat, panlupa at 
																							panghimpapawid. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Mayroon na ring telepono, radyo at pinalaganap ang sistema ng koreo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Totoong malawak at maraming nagawa ang Pamahalaang Komonwelt , subalit 
																							naiwan din ito ng malalim na tatak sa ating kaisipan na kung tawagin ay Colonial 
																							Mentality o ang pagkahilig natin sa mga dayuhang produkto lalo na iyong 'State-side'.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pagkamit ng Kasarinlan</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Hulyo 4, 1946, lumagda ang mga kinatawan ng Estados Unidos at Republika ng Pilipinas sa isang 'Treaty of General Relations' sa pagitan ng dalawang pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tratadong ito ang kumilala sa pagiging malaya na ng Republika ng Pilipinas simula Hulyo 4, 1946. </font></td>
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