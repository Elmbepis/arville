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
<title>Ang Klasikal na Kabihasnan ng Gresya - Araling Panlipunan sa KPluz.com</title>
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
										Ang Klasikal na </font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kabihasnan ng Gresya</font></span></p>
										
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Heograpiya ng Sinaunang 
														Gresya</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging sentro ng sinaunang Gresya ang mabundok na bahagi ng tangway ng Balkan sa timog at ilang mga pulo sa karagatan ng Aegean. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang karagatan ng Mediterranean ang naging tagapag-ugnay ng Gresya sa iba pang panig ng mundo. Sa mundo ng mga sinaunang Griyego, ang karagatan ang pinakamainam nadaanan sa paglalakbay. Dahil dito karamihan sa mga pamayanan nila ay matatagpuan 60 kilometro lamang mula sa baybay-dagat.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lupain ng Gresya ay mabato at bulubundukin. Ito ang pangunahing nagingsagabal sa mabilis na daloy ng komunikasyon sa mga pamayanan. Naging mabagalang paglago ng mga kaisipan at teknolohiya. Subalit ito rin ang naging dahilan upang ang bawat lungsod-estado ay magkaroon ng kani-kanilang natatanging katangian nanagpayaman sa kanilang kultura.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mainam na daungan na nakapaligid sa Gresya ay nagbigay daan sa maunlad na kalakalang pandagat na naging dahilan ng kanilang maunlad nakabuhayan. Ito rin ang nagbigay daan upang magkaroon sila ng kaugnayan sa iba't ibang uri ng tao na nakatulong naman upang mapayaman nila ang kanilang kultura at maibahagi ang kanilang mga naging tagumpay sa iba't ibang larangan ng pamumuhay sa sandaigdigan.</font></td>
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
														<b>Ang mga Minoans</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														at Mycaeneans</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Minoans</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa mga arkeologo, ang kauna-unahang sibilisasyong Aegean ay nagsimula sa Crete mga 3100 BC o bago isilang si Kristo. Tinawag itong </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Sibilisasyong Minoan'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> batay sa pangalan ni Haring Minos, ang maalamat na haring sinasabing nagtatag nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala ang mga Minoan bilang mahuhusay gumamit ng metal at iba pang teknolohiya. Nakatira sila sa mga bahay na yari sa laryo (bricks) at may sistema sila ng pagsulat. Magagaling din silang mandaragat.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di nagtagal, kinilala ang Knossos bilang isang makapangyarihang lungsod atsinakop nito ang kabuuan ng Crete. Dito matatagpuan ang isang napakatayog napalasyo na nakatayo sa dalawang ektarya ng lupa at napapaligiran ng mga bahay nabato. Ang palasyo ay nasira ng sunud-sunod na sunog at iba pang mga natural nakalamidad.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Paglipas ng ilan pang taon na tinatayang mula 1600 hanggang 1100 BC, narating ng Crete ang kanyang tugatog. Umunlad nang husto ang kabuhayan dito dulot na rin ng pakikipagkalakalan ng mga Minoan sa Gitnang Silangan at sa paligid ng Aegean. Dumarami ang mga bayan at lungsod at ang Knossos ang nagingpinakamalaki.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamayanang Minoan ay may apat na pangkat ng tao: ang mga maharlika, mga mangangalakal, mga magsasaka, at ang mga alipin. Sila ay masayahing mga taoat mahiligin sa mga magagandang bagay at kagamitan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging sa palakasan ay dinagpahuli ang mga Minoans. Sila na siguro ang unang nakagawa ng arena sa buongdaigdig kung saan nagsasagawa ng mga labanan sa boksing. Ang sibilisasyong Minoans ay tumagal hanggang mga 1400 BC. Nagwakas ito nang salakayin ang Knossos ng mga di nakikilalang mga mananalakay na sumira ng buong pamayanan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tulad ng inaasahan ang iba pang mga lungsod ng mga Minoan ay bumagsak at isa-isang nawala. Mga 1100 BC, ibang pangkat na naman ng mga mananalakay ang lumusob saCrete. Sila ay kinilala bilang mga Mycenaeans na nagmula sa Gitnang Gresya. Sa pamamagitan nila, nagkaroon ng tuwinang ugnayan ang Crete sa sibilisasyong umusbong sa Gresya.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font FACE="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Mycenaean</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Bago pa man salakayin at sakupin ng mga Mycenaean ang Crete, nasimulan nanilang paunlarin ang ilang pangunahing sibilisasyon sa Timog Gresya. Ang Mycenaea na matatagpuan 16 kilometro ang layo sa aplaya ng karagatang Aegean ang naging sentro ng </font><font FACE="Verdana" style="font-size: 13pt" color="#990000">sibilisasyong Mycenaean</font><font FACE="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ang mga lungsod dito ay pinag-ugnay ng maayos na daanan at mga tulay. Napapaligiran ng makapal na pader ang lungsod upang magsilbing pananggalang sa mga maaring lumusob dito.</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Pagdating ng 1400 BC, isa nang napakalakas na mandaragat ang mga Mycenaean at ito ay nalubos ng masakop at magupo nila ang Crete. Naiugnay nila ang Crete sa lumalagong sibilisasyon sa Gresya. Maraming mga salitang Minoan ang naidagdag sa wikang Griyego. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Ang sining ng mga Griyego ay naimpluwensyahan ng mga istilong Minoan. Ilan sa mga alamat ng Minoan ay naisama sa mga kwento atalamat ng mga Griyego. Bagamat walang naiwang mga nakasulat na kasaysayan, ang pagsasalin-salinng mga kwento ng mga hari at bayaning Mycenaean ay lumaganap. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Di naglaon ang mga kwentong ito ay nag-ugnay sa mga tao at sa mga diyos-diyosan. Ito ang sinasabing naging batayan ng mitolohiyang Griyego. Sa bandang huli, di nailigtas ng mga pader na kanilang ginawa ang mga Mycenaean sa paglusob ng mga mananalakay. Noong 1100 BC isang pangkat ng tao mula sa hilaga ang pumasok sa Gresya at iginupo ang mga Mycenaean. Sila ay kinilalang mga </font><font FACE="Verdana" style="font-size: 13pt" color="#990000">Dorian</font><font FACE="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Samantala, isang pangkat naman ng tao na mayroon din kaugnayan sa mga Mycenaean ang tumungo sa timog nga Gresya sa may lupain sa Asya Manor sa may hangganan ng karagatang Aegean. Nagtatag sila ng kanilang pamayanan at tinawag itong Ionia. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Nakilala sila bilang mga </font><font FACE="Verdana" style="font-size: 13pt" color="#990000">Ionian</font><font FACE="Verdana" style="font-size: 13pt" color="#333333">. Ang mga pangyayaring ito ay tinaguriang </font><font FACE="Verdana" style="font-size: 13pt" color="#990000">'dark age'</font><font FACE="Verdana" style="font-size: 13pt" color="#333333"> o madilim na panahon na tumagal din nang halos 300 taon. Naging palasak ang digmaan ng mga iba't ibang kaharian. Nahinto ang kalakalan, pagsasaka, at iba pang gawaing pangkabuhayan. Maging ang paglago ng sining at pagsulat nang unti-unti ay naudlot din.</font></td>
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
														<b>Ang Pag-usbong ng</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Sibilisasyong Heleniko</font></b><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa labi ng madilim na panahon, unti-unting umusbong sa Ionia ang isang bagong sibilisasyon na mabilis ding lumaganap sa kabuuan ng Gresya. Ilang pamayanan sa baybayin ng Gresya na tinatawag ang kanilang sarili na Hellenes o Greeks ang nagkaroon ng malaking bahagi sa sibilisasyong ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinilala ito sa kasaysayan bilang sibilisasyong Heleniko mula sa kanilang tawag sa Gresya na Hellas. Ito ay tumagal mula 800 BC hanggang 400 BC at naging isa sa mga pinakadakilang sibilisasyong naganap sa kasaysayan ng daigdig. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang mga Polis</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mga digmaan bago pa ang panahong Heleniko, nagtayo ng mga kuta ang mga Griyego sa mga lugar sa may gilid ng mga burol at sa mga taluktok ng bundok upang maprotektahan ang kanilang sarili sa pagsalakay ng iba't ibang pangkat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pook na ito ay naging pamayanan. Dito nagsimula ang mga lungsod-estado o </font><font face="Verdana" style="font-size: 13pt" color="#990000">polis</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kung saan hango ang salitang may kinalaman sa pamayanan tulad ng pulisya, pulitika, at pulitiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May malalaki at maliliit na polis. Ang pinakahuwarang bilang na dapat bumuo ng isang 5000 na kalalakihan dahil noon ay sila lamang ang nailalagay saopisyal na talaan ng populasyon ng lungsod-estado. Karamihan sa mga polis ay may mga pamayanang matatagpuan sa matataas na lugar na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">acropolis</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o mataas na lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng digmaan, ito ang naging takbuhan ng mga Griyego para sa kanilang proteksyon. Sa acropolis matatagpuan ang mga matatayog na palasyo at templo kung kaya't ito ang naging sentro ng pulitika at relihiyon ng mga Griyego.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang ibabang bahagi naman ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">agora</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o pamilihang bayan. Ito ay napapaligiran ng mga pamilihan at iba pang mga gusali na nagbigay daan sa malayang bilihan at kalakalan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga lungsod-estado, naramdaman ng mga Griyego na sila ay bahagi ng pamayanan. Ito ang dahilan kung bakit ipinagkaloob naman nila dito ang kanilang katapatan at paglilingkod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lahat ng mga nasa lungsod-estado ay mamamayan nito. Ang mga lehitimong mamamayan ay binigyang karapatang bumoto, magkaroon ngari-arian, humawak ng posisyon sa pamahalaan, at ipagtanggol ang sarili sa mga korte. Bilang kapalit, sila ay dapat na makilahok sa pamahalaan at tumulong sa pagtatanggolsa mga polis sa panahon ng digmaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lahat ng ito, dagdag pa ang paglago ng kalakalan, ay nagbigay daan sa pag-unlad ng mga lungsod-estado. Kasabay nito ang mabilis na paglaki ng populasyon na naging pangunahing dahilan naman kung bakit nangibang lugar ang mga Griyego. Ang iba ay napadpad sa paligid ng mga karagatang Mediterranean at Iton. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat napunta sila at nanirahan sa malalayong lugar, di nawala ang kanilang ugnayan sa pinagmulang lungsod-estado o metropolis. Mula sa pakikipagkalakalan sa iba't ibang panig ng daigdig, natutuhan ng mga Griyego ang mga bagong ideya at teknik. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Phoenician</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nakuha nila ang ideya ng alpabeto na naging bahagi naman ng kanilang sariling alpabeto. Ginamit din nila ang mga teknik ng mga Phoenician sa paggawa ng mas malalaki at mabibilis na barko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sumerian</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay namana nila ay ang sistema ng panukat. Mula naman at sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lydians</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay natutuhan nila ang paggamit ng sinsilyo at barya sa pakikipagkalakalan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sparta, ang Pamayanan ng mga Mandirigma</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang polis o lungsod-estado ng Sparta ay itinatag ng mga Dorian sa Peloponnesus na nasa timog na bahagi ng tangway ng Gresya. Sa lahat ng mga lungsod-estado, ang Sparta lamang ang hindi umasa sa kalakalan. Ito ay may magandang klima, sapat na patubig at matabang lupa na angkop sa pagsasaka.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinalawak ng mga Spartans ang kanilang lupain sa pamamagitan ng pananakop ngmga karatig na lupang sakahan at pangangangamkam nito. Ang mga magsasaka mula sa nasakop na mga lugar ay dinala nila sa Sparta upang maging mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">'helot'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o tagasakasa malawak nilang lupang sakahan. Samakatwid, naging alipin ng mga Spartans ang mga helot. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming pagkakataon na nag-alsa laban sa mga Spartans ang mga helot ngunit ni isa dito ay walang nagtagumpay. Dahilan sa palagiang pag-aalsa ng mga helot, nagdesisyon ang mga Spartan na palakasin ang kanilang hukbong militar at magtatag ng isang pamayanan ng mga mandirigma upang maging laging handa sa kahit anong pag-aalsang gagawin ng mga helot.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang naging pangunahing mithiin ng lungsod-estado ng Sparta ay magkaroon ng mga kalalakihan at kababaihang walang kinatatakutan at may malalakas napangangatawan. Ang mga bagong silang na sanggol ay sinusuri. Kapag nakitang ito'y mukhang mahina at sakitin ang isang sanggol ay dinadala ito sa paanan ng mgakabundukan at hinahayaang mamatay doon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang mga malulusog na sanggol ay hinahayaang lumaki at maglaro sa kani-kanilang bahay, hanggang sumapit ang ika-7 taon nila. Pagsapit ng pitong taon, ang mga batang lalaki ay dinadala na sa mga kampo-militar upang sumailalim sa mahigpit na disiplina at sanayin sa serbisyomilitar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malakas na pangangatawan, katatagan, kasanayan sa pakikipaglaban, at katapatan ang ilan sa pangunahing layunin ng pagsasanay. Tinitiis nila ang mga sakit at hirap nang walang reklamo. Pinapayagan lamang sila na makita ang kanilang pamilya sa panahon ng bakasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gulang na dalawampu, ang mga kabataang lalaki ay magiging sundalong mamamayan at ipinapadala na sa mga hangganan ng labanan. Sa edad na tatlumpu, sila ay inaasahang mag-aasawa na ngunit dapat na kumain atmanirahan pa rin sa kampo, kung saan hahati na sila sa gastos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa edad na animnapu, sila ay maaari nang magretiro sa hukbo.Sa lipunan ng mga Spartan, ang lahat ay nakikiisa upang mapigilan ang mga pag-aalsa ng mga helot. Maging ang mga kababaihan ay sinasanay na maging matatag. Di tulad ng mga kababaihang Griyego na limitado ang ginagampanan salipunan, ang mga kababaihang Spartan ay maraming tinatamasang karapatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ang mga nag-aasikaso ng lupain ng kanilang mga asawa habang ang mga ito ay nasa kampo militar. Nangunguna din sila sa mga palakasan at malayang nakikipaghalubilo sa mga kaibigan ng kani-kanilang mga asawa habang masaya silang nanonood ng mga palarong tulad ng pagbubuno o wrestling, boksing, at karera.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Sparta ang responsable sa pagkakaroon ng pinakamahusay na sandatahang lakas sa buong daigdig. Sa simula, labu-labo kung makipagdigma ang mga Griyego. Nang lumaon ang mga Griyego, lalo na ang mga Spartan, ay mas naging maparaan sa kanilang pakikipagdigma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa halip na lumusob ng isa-isa sa mga kalaban, sila ay nananatiling sama-sama sa pagkakatayo pasulong man o paurong sa labanan, hawak ang pananggalang sa kaliwang kamay at espada naman sa kanan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang hukbong ito na tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'phalanx'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay karaniwang binubuo ng hanggang 16 na hanay ng mga mandirigma. Kapag namatay ang mga sundalo sa unang hanay, ito ay mabilis na sinasalitan ng mga susunod pang hanay. Ang phalanx ay hindi mga bayarang mandirigma, sila ay tagapagtanggol ng kanilang polis.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mahabang pagsasanay-militar, ang sistemang phalanx, ang hukbong sandatahan, at ang paggamit ng mga helmet ay nagbigay-daan upang talunin ang mga Griyego ang mga kalabang mandirigma na halos doble nila ang bilang. At ang mga Spartan ang pinakamahusay sa kanilang lahat.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang patuloy na namumuhay sa pakikipagdigma, ang mga Spartan ay nakilala bilang mga simpleng tao at walang hilig sa luho. Hindi humikayat ng sining at iba pang gawaing pampagkatuto ang mga Spartan, kaya't walang pagbabagong naipakilala na nakapagdulot ng pag-unlad sa kanilang lipunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang naging mabilis ang pag-unlad ng ibang lungsod-estado, ang mga Sparta ay nanatiling agrikultural na lipunan nanakadepende sa aliping manggagawa at naging tagasunod sa paniniwalang pangmilitarng kanilang lungsod-estado.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Athens at ang Pag-unlad Nito</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa simula ng 600 BC, ang Athens ay isa lamang maliit na bayan sa gitnang tangway ng Gresya na tinatawag na Attica. Ang buong rehiyon ay hindi angkop sa pagsasaka kaya karamihan sa mga mamamayan nito ay nagtrabaho sa mga minahan, gumawa ng mga ceramics, o naging mangangalakal o mandaragat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nanakop ng mga kolonya ang Athens. Sa halip, pinalawak nito ang kanilang teritoryo na naging dahilan upang ang iba pang nayon sa Attica ay sumali sa kanilang pamamahala. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sinaunang kasaysayan, ang Athens ay pinamunuan ng mga tyrant na noon ay nangangahulugang mga pinunong nagsusulong ng karapatan ng karaniwang tao atmaayos na pamahalaan. Bagamat karamihan sa kanila ay naging mabubuting pinuno, may mangilan-ngilan din na umabuso sa kanilang posisyon na nagbigay ng bagong kahulugan sa katawagang 'tyrant' bilang malupit na pinuno sa kasalukuyan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa simula, ang Athens ay pinamunuan ng hari na inihalal ng asembleya ng mamamayan at pinapayuhan ng mga mga konseho ng maharlika. Ang asembleya ay binubuo naman ng mayayaman na may malaking kapangyarihan. Ang mga pinuno nito ay tinawag na Archon na pinapaburan naman ang mga maykaya sa lipunan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di nagtagal, nagnais ng pagbabago ang mga artisano at mga mangangalakal. Upang mapigil ang lumalalang sitwasyon ng mga di nasisiyahang karaniwang tao, nagpagawa ang mga mayayamang tao o aristokrata ng nakasulat na batas kay Draco, isang tagapagbatas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malupit ang mga batas ng Griyego at hindi ito binago ni Draco ngunit kahit na paano ang kodigong ginawa niya ay nagbigay ng pagkakapantay-pantay sa lipunan at binawasan ng mga karapatan ang mga namumuno. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa gitna ng pagbabagong ito nanatiling di kontento ang mga mamamayan ng Athens. Maraming Athenian ang nagpaalipin upang makabayad ng malaking pagkakautang. Marami rin sa kanila ang nagnais ng mas malaking bahagi sa larangan ng pulitika.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sumunod na pagbabago ay naganap noong 594 BC sa pangunguna ni Solon na mula sa mga pangkat ng aristokrata na yumaman sa pamamagitan ng pakikipagkalakalan. Kilala rin siya sa pagiging matalino at patas. Inalis niya ang mgapagkakautang ng mga mahihirap at ginawang ilegal ang pagkaalipin nang dahil sautang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gumawa rin siya ng sistemang legal kung saan lahat ng malayang kalalakihang ipinanganak mula sa mga magulang na Athenian ay maaring maging hurado sa mga korte. Ang mga repormang pampulitika na ginawa ni Solon ay nagbigay ng kapangyarihan sa mga mahihirap at karaniwang tao. Nagsagawa rin siya ng mga repormang pangkabuhayan upang maisulong ang dayuhang kalakalan at mapabuti ang pamumuhay ng mga mahihirap. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nalutas ng repormang pangkabuhayan ang mga ilang pangunahing suliranin ng Athens at napaunlad ang kabuhayan nito. Sa gitna ng malawakang repormang ginawa ni solon, di nasiyahan ang mga aristokrata. Para sa kanila, labis na pinaburan ni Solon ang mga mahihirap. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan, ginagamit ang salitang Solon bilang tawag sa mga kinatawan ng pambansang pamahalaan na umuugitng batas. Noong mga 546 BC, isang pulitikong nagngangalang Pisistratus, ang namuno sa pamahalaan ng Athens. Bagamat mayaman siya, nakuha niya ang suporta at pagtitiwala ng mga karaniwang tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mas radikal ang mga pagbabagong ipinatupad niya tulad ng pamamahagi ng malalaking lupang sakahan sa mga walang lupang mga magsasaka. Nagbigay siya ng pautang at nagbukas ng malawakang trabaho sa mga malalaking proyektong pampubliko. Pinagbuti niya ang sistema ng patubig sa lungsod ng Athens, at nagpatayo ng magagandang templo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinakita rin niya ang kanyang interes sa sining at kultura sa pamamagitan ng pagbibigay suporta sa mga pintor at samga nangunguna sa drama. Ang pagsusulong niya sa sining ang nagbigay-daan upangtanghalin ang Athens na sentro ng kulturang Griyego.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 510 BC, naganap muli ang pagbabago sa sistemang pulitikal ng Athens sa pamumuno ni Cleisthenes. Hinati niya ang Athens sa sampung distrito. Limampung kalalakihan ang magmumula sa bawat distrito at maglilingkod sa konseho ng tagapayo upang magpasimula ng batas sa Asembleya ang tagagawa ng mga pinaiiral na batas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kauna-unahang pagkakataon, nakaboto sa asembleya ang mga mamamayan, may-ari man ng lupa o wala. Upang mapanatili ang kalayaan ng mga mamamayan ipinatupad ni Cleisthenes ang isang sistema kung saan bawat taon ay binibigyan ng pagkakataon ang mga mamamayan na ituro ang taong nagsisilbing panganib sa Athens. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag ang isang tao ay nakakuha ng mahigit 6,000 boto, siya ay palalayasin sa Athens ng 10 taon. Dahil sa ang pangalan ay isinusulat sa pira-pirasong palayok na tinatawag na Ostrakon, ang sistema ng pagpapatapon o pagtatakwil sa isang tao ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'ostracism'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat kaunti lamang ang naipatapon ng sistemang ito, nabigyan ng mas malakingkapangyarihan ang mga mamamayan. Sa pagsapit ng 500 BC, dahil sa lahat ng mga repormang naipatupad sa Athens, ang pinakamahalagang naganap ay ang pagsilang ng demokrasya sa Athens, kung saan nagkaroon ng malaking bahagi ang mga mamamayan sa pamamalakad ng kanilang pamahalaan.</font></td>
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
														Panahon ng Pagpapalawak</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng mga Nasasakupan</font></b><font face="Arial" style="font-size: 18pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang humigit kumulang na 50 lungsod-estado ng Gresya ay may magkakatulad nawika at kasaysayan bagamat sila ay nahati sa maliliit na lungsod-estado. Nagsumikap silang maging matapang ang kani-kanilang sarili at lumaban para sa kadakilaan ng kani-kanilang polis. Tinatawag nilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'barbaro'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o mga taong may paurong na sibilisasyon ang mga di Griyego.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala ang mga kapwa Griyego ay itinuturing nilang edukado at sibilisado. Naging mapagmataas sila at laging nakikipaglaban kung kaya't di nila nakasundo ang mga tao sa labas ng kani-kanilang lungsod-estado.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging palasak ang mga tunggalian. Ang pakikipagtunggalian at pakikipaglaban ay karaniwan nang naglalabas sa kagalingan ng bawat isa, ngunit ang labis nito ay maaari rin maging salik sa pagbagsak ng isang bansa at ng kanyang sibilisasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaring nagkakaisa ang Athens at Sparta sa ilang mga bagay na magkakatulad sila ngunit hindi lamang sa larangan ng pulitika. Ang pangamba lamang ng pananakop ng Imperyo ng Persia ang nagbigay daan sa kanilang pansamantalang pagsasanib-pwersa upang labanan ang sunod-sunod na digmaan mula 490-479 BC na tinawag na mga</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Digmaang Persyano'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Persian Wars'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Unang Digmaang Persyano</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para kay </font><font face="Verdana" style="font-size: 13pt" color="#990000">Darius I</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang dakilang hari ng Imperyong Persia, ang mga lungsod-estado ay maliliit at hiwa-hiwalay para makagawa ng malawakang paglaban sa kanyang gagawing pananakop. Bukod dito di minabuti ni Daruis I ang ginagawang pagtulong ng Athens sa mga ilang kolonya ng Persia, na noon ay nagrerebelde na.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago ito tuluyang lumakas, naglunsad ng pag-atake si Darius I noong 490 BC sa Marathon mga 26 na milya mula Athens. Kasama ang humigit-kumulang 25,000 sundalo at ilang barko sinalubong sila ng mga naghihintay na Athenian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat mas kaunti, himalang natalo ang mga Persian sa digmaang ito na tinawag na</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Digmaan sa Marathon'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Dahil sa labis na kagalakan inutusan ng mga heneral ang kanilang pinakamabilis na mensaherona si Philippides upang balita ang tagumpay sa Athens. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa loob ng 48 oras ay tinakbo ni Philippides ang humigit kumulang na 150 milya. Pagsapit sa Athens, isinigaw niyaang 'Magdiwang! Tayo ay nagwagi!' at siya ay biglang bumagsak at tuluyan nang namatay. Sa kasalukuyang panahon ang marathon ay isang uri ng karera sa pagtakbong di kukulangin sa 26 milya ang ang layo. </font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ikalawang Digmaang Persyano</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi naging madali para sa mga Persian na tanggapin ang kanilang pagkatalo. Paglipas ng 10 taon, si Xerxes na anak ni Darius I, ay bumuo ng mas malaki at mas malakas na hukbo upang balikan at sakupin ang Gresya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ay dumaan sa katubigan ng Hellespont. Pagkatapos ay tinalunton nilaang makitid na daan sa kabundukan ng Thermopylae. Dito nila nakasagupa ang mga Griyego na noon ay pinamumunuan ng mga Spartan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos ang tatlong araw nalabanan na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Digmaan sa Thermopylae'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, natalo at walang awang napatay ang mga Griyego. Narating ng mga Persian ang Athens at sinunog ang acropolis. Maaaring nasira nila ang Athens ngunit hindi sumuko ang mga Griyego. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamumuno ng mga Athenian, sinagupa ng mga Griyego ang pwersang Persian sa look ng Salamis. Dito ay naganap ang isa sa pinakanatatanging digmaan sa karagatan. Sa pagkakataong ito, natalo ang mga Persian at tuluyan na silang umatras sa labanan.</font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa patuloy na banta ng panganib, kahit na natalo ng mga Griyego ang mga Persian ay sinikap pa nilang palakasin ang kanilang sandatahan. Nagtatag sila ngalyansa noong 478 BC na may humigit-kumulang na 150 lungsod-estado kasama naang Sparta at Athens at ilang lungsod-estado sa Asya Manor at sa mga isla sa Aegean.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkasundo ang alyansa na mag-ambag ng barko, sundalo at salapi sa kanilangalyansa na kinilala bilang Delian League dahilan sa ang naging sentro nito ay ang islang Delos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Athens na siyang pinakamayaman at may pinakamalakas na hukbo ayunti-unting namuno sa Delian League. May mga lungsod-estado na nagnais tumiwalagsa alyansa ngunit di sila pinayagan ng Athens. Ito ang nagbigay daan sa pagkakatatagng Imperyong Athenian.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging napakahalaga ng sumunod na mga pangyayari pagkatapos matalo angmga Persian ng mga Griyego. Nagsimula ng umunlad hindi lamang sa larangan ngpulitika kundi maging sa kultura at ang Athens ang naging sentro nito.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ginintuang Panahon ng Athens</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 461 BC, si Pericles, isang strategos o heneral na inihalal ng mgakalalakihang mamamayan sa ang namuno sa Athens. Taun-taon ay nahahalal si Pericles hanggang sa sumapit ang kanyang kamatayan noong 429 BC.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa loob ng mahabang panahon ng kanyang panunungkulan, maraming ipinairalna mga programang pampubliko si Pericles. Lahat ay naglalayong gawingpinakamarangyang estado ang Athens. Nais ni Pericles na lumawak pa ang umiiral na demokrasya sa Athens kung kaya't dinagdagan niya ang bilang ng mga manggagawa sa pamahalaan at sinuwelduhan niya ang mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng mamamayan ay nagkaroon ng pagkakataong makapagtrabaho sa pamahalaan, mayaman man o mahirap. Kaya di nagtagal mga ikatlong bahagi ng populasyon ng Athens ay bahagi na ng mga gawain ng pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit hindi lahat ay nasiyahan sa mga repormang ipinatupad ni Pericles. Para sa mga mayayaman ang ginawa niyang mga pagbabago ay magdudulot ng pagkalugi sa pamahalaan at maghihikayat ng katamaran sa mga ordinaryong mamamayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagtanggol niya ang kanyang mga ginawang pagbabago sa pamamagitan ng pagbibigay ng isang pahayag na naitala naman ni Thucydides, na isang historyador. Ayon kay Pericles &quot;Ang ating konstitusyon ay isang demokrasya sapagkat ito ay nasamga kamay ng nakararami at hindi ng iilan.&quot;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga ang edukasyon para sa mga Athenian. Ang mga lalaki ay pinag-aaralsa mga pribadong paaralan kung saan sila ay natuto ng pagbasa, matematika, musika,at mga obra ni Homer na Iliad at Odyssey. Hinikayat din silang talakayin ang sining, pulitika at iba pang usapin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang palakasan ay bahagi rin ng kanilang pag-aaral. Sa edad na 18 taong gulang, ang mga lalaki ay nagsasanay sa militar ng 2 taon at pagkatapos ay maaari nang maging mamamayan ng Athens at makibahagi sa pamahalaan nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang mga kababaihan ay itinuring na mas mababa sa mgakalalakihan. Hindi sila nabigyan ng pagkamamamayan at hindi maaaring makibahagi sapamahalaan. Hindi rin sila maaaring magmay-ari ng kahit ano at walang karapatangmag-aral. Ang kanilang buhay ay umiikot sa mga gawaing bahay at pag-aalaga ng mgaanak. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa edad na 14-16 sila ay ipinakakasal sa mga lalaking napili ng kanilang mgamagulang. Pagsasaka ang karaniwang ikinabubuhay ng mga Athenian. Ang mga ani aykanilang kinakain. Ang mga sobrang produkto ay ipinapalit nila ng iba pang kagamitangpambahay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat marangya at magarbo ang ang mga gusaling pampubliko, ang mga tahanan naman ang simple lamang, maging ito ay pag-aari ng mayayaman o karaniwang tao. Sa kabuuan, simple lamang ang naging pamumuhay sa sinaunang Gresya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit mula sa simpleng pamumuhay na ito ay lumitaw ang pinakamahuhusay na artista, manunulat, at mga pilosopo na tinitingala sa sandaigdigan hanggang sa atingmakabagong panahon. Ang mga akda ng mga natatanging pilosopong Griyego sa larangan ng pulitika ay kinilala sa mundo tulad ng 'The Republic' ni Plato at 'Politics' ni Aristotle.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging sa larangan ng arkitektura ay nakilala ang mga Griyego. Kahangahanga ang arkitektura ng mga templo. Ang ilan dito ay matatagpuan sa Athens, Thebes, Corinth, at iba pang syudad. Ang tatlong natatanging istilo na Ionian, Doric, at Corinthian ay naperpekto nila nang husto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamagandang halimbawa ay ang Parthenon, isang marmol na templo sa Acropolis sa Athens. Ito ay itinayo nina Ictinus at Calicrates at inihandog kay Athena, ang diyosa ng karunungan at patrona ng Athens.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga labi ng iskulturang Griyego ay matatagpuan din sa mga templo ng Crete, Mycenaea, at Tiryus. Ang pinakadakilang Griyegong iskultur ay si Phidias. Ang istatwa ni Athena sa Parthenon at ni Zeus sa Olympia ay ilan lamang sa mga obramaestra niya. Ilan pang mga natatanging iskultura ay ang Collossus of Rhodes ni Chares at Scopas ni Praxiteles na parehong itinanghal na Seven Wonders of the Ancient World.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinilala rin ang kontribusyon ni Herodotus sa larangan ng kasaysayan. Ang kanyang mga paglalakbay sa Asya at Spuka ay nakatulong upang maging obra maestraniya ang Kasaysayan ng Digmaang Persian. Tinawag siyang Ama ng Kasaysayan. Sinundan ito ng isa pang historyador, si Thucydides.&nbsp; Ilan sa mga isinulat niya ay ang Anabis, isang kwento ng sikat na martsa ng mga Griyego mula sa Babylonia hanggang Dagat na Itim at Memorabilia na kalipunan ng mga kwento ng guro niyang si Socrates.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkaroon din ng kaalaman sa makabagong medisina sa sinaunang Gresya. Ang pinakadakilang Griyegong manggagamot ay si Hippocrates na kinilala bilang Amang Medisina. Itinaas niya ang larangan ng medisina bilang agham at hindi bunga ngmahika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ring Griyego ang kinilala at dinakila dahil sa kanilang naging ambag sa larangan ng agham at pilosopiya. Ang kauna-unahang pilosopiya ay ipinakilala ni Thales ng Militus. Ayon sa kanya ang sandaigdigan ay nagmula sa tubig, ang pangunahing elemento ng kalikasan. Samantala, si Pythagoras naman ang nagpasikat ng doktrina ng mga numero kung saan sinasabi niya na ang bilang na tatlo, lima, at pito ay maswerteng mga numero.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilang dekada matapos ang Digmaang Persian, isang pangkat ng mga guro na tinatawag na mga Sophist ang sumikat sa Athens. Nagpakilala sila ng pagbabago samga umiiral na pilosopiya. Ayon sa kanila maaaring turuan ang mga tao na gumawa ng magagandang batas, makapagsalita, at makipagdebate sa mga Asembleya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming Athenian ang tumuligsa sa mga pilosopiya ng mga Sophist. Isa na rito ay si Socrates. Ayon sa kanya mahalaga na kilalanin mo ang iyong sarili (know thyself. Ayon sa kanya, dapat na patuloy na magtanong ang mga tao hinggil sa mga bagay-bagay upangmatiyak kung sila ay may mga kasagutan sa mga katanungang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamamaraang ito ay kinikilala ngayon na Socratic Method. Di nagustuhan ng mga Athenian ang ginawang pagtatanong ni Socrates lalo na ang mga tungkol sa mga diyos-diyosan atilang patakaran ng Athens. Dahilan dito siya ay nakulong at nahatulan ng kamatayan. Ngunit bago pa siya naparusahan, siya ay nagpakamatay sa pamamagitan ng paglason sa sarili. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lahat ng mga ideya ni Socrates ay hindi niya naisulat. Si Plato, ang kaniyang pinakasikat na mag-aaral, ang nagsumikap na maitala ang lahat ng dayalogosa pagitan ng dalawa o mas higit pang tauhan. Ang pinakatanyag ay ang 'Republic', isang talakayan tungkol sa katangi-tanging polis at ang uri ng pamahalaan namakapagbibigay ng kaligayahan sa mga mamamayan nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, si Aristotle, ang pinakamahusay na mag-aaral ni Plato, ay nagpakadalubhasa sa pag-aaral ng halaman, hayop, astronomiya, at pisika na pawingnangangailangan ng masusing pagmamasid. Ayon sa kanya, ang alinmang teorya aymaari lamang tanggapin kung ito ay batay sa masusing pagmamasid ng mgakatotohanan. Kinilala si Aristotle na Ama ng Biyolohiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ni Aristotle narating ng pilosopiyang Griyego ang kanyangtugatog. Naimpluwensyahan ni Aristotle di lamang ang kanyang mga mag-aaral kundimaging mga pilosopo at siyentipiko ng mga sumunod na henerasyon.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Digmaang Peloponnesian</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nais ni Pericles na manatili ang kapayapaan di lamang sa Athens kundi maging sa mga kalapit nitong mga lungsod-estado at maging sa Persia. Habang umuunlad ang Athens, lumawak din ang kanilang kapangyarihan sa kalakalan. Ito ang naging dahilan kung bakit sa panahon ng Delian league ay naging isang imperyo ang Athens.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lahat ng lunsod-estado ay sumang-ayon sa ginawa ng Athens napagkontrol sa Delian League subalit wala silang nagawa upang umalis sa alyansa. Kayat ang mga lungsod-estado na kasapi sa Delian League tulad ng Sparta, Corinth, at iba pa ay nagtatag ng sarili nilang alyansa sa pamumuno ng Sparta at tinawag itong Peloponnesian League.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 431 BC nilusob ng Sparta ang mga karatig-pook ng Athens na naging simula ng Digmaang Peloponnesian. Batid ni Pericles na mahusay na mandirigma sa lupa ang mga Spartan kung kayat iniutos niya ang pananatili ng mga Athenian sa pinaderang lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, inatasan niya ang sandatahang lakas ng Athens na lusubin sa karagatan ang mga Spartan. Ngunit may lumaganap na sakit na ikinamatay ng libu-libong tao, kasama na si Pericles, noong 429 BC. Lahat ng mga pumalit kay Pericles ay hindi nagtagumpay dahilan sa mga mali nilang mgadesisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa na rito si Alcibiades. Matapos siyang akusahan ng mga Athenian na lumalabag sa paniniwalang pangrelihiyon, tumakas siya patungong Sparta upang iwasan ang pag-uusig sa kanya. Doon siya ay naglingkod laban sa kanya mismong mga kababayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Di naglaon bumalik din si Alcibiades sa Athens at siya ay pinatawad at binigyang muli ng pagkakataong pamunuan ang sandatahang lakas ng Athens. Bagamat naipanalo niya ang ilang laban nila sa Sparta, lubhang malakas ang mga Sparta at noong 404 BC, sumuko ang mga Athenian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang ganti, ipinapatay ng mga Spartan si Alcibiades. Ang dalawampu't pitong taong Digmaan ng Peloponnesian ay isang malaking trahedya para sa Gresya. Nagkaroon ng malawakang pagkawasak ng ari-arian at pagkamatay ng mga tao. Lumala rin ang suliranin sa kawalan ng hanapbuhay, pagtaas ng presyo ng mga bilihin, at kakulangan sa pagkain.</font></td>
																						</tr>
																					</table>
																				</div>
																				&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Macedonia at si Alexander</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Patuloy na pinangambahan ng mga Griyego ang pananakop ng Imperyong Persian. Lingid sa kanilang kaalaman, may isang bagong kaharian, ang Macedonia, na nasa hilagang bahagi ng tangway ng Gresya, ay unti-unting lumalakas at nagiging makapangyarihan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 359 BC isang pinuno sa katauhan ni Philip ang naging hari ng Macedonia. Siya ay nagtatag na malakas na sandatahan na naging daan upangmakuha niya ang suporta ng mga lungsod-estado na kalaban ng Athens. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat noong panahong iyon na nagbigay babala na si Demosthenes, isang kilalang orador sa Gresya, sa napipintong panganib, di pa rin nagkaisa ang mga magkakalabang lungsod-estado upang pigilan ang darating na mga mananakop.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng 338 BC sa lupain ng Chaeronea, nilupig ng hukbo ni Philip ang Gresya at inagaw ang pinakamamahal nilang kalayaan. Di nagtagal, noong 336 BC, napatay si Haring Philip at ang kanyang dalawampu't dalawang taong gulang na anak na si Alexander ang humalili sa kanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinilala sa kasaysayan si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Alexander, ang Dakila</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Mula sa kanyang ama ay nakuha niya ang husay sa pakikidigma at pamumuno. Pangarap niya na dumating ang araw namapasailalim niya ang Imperyong Persian. Mula naman kay Aristotle natutunan niyaang pagmamahal sa kulturang Griyego, at paghanga sa mga epikong isinulat ni Homer.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangarap niya na matulad sa mga bayani ng Iliad at Odyssey. Dinakila sa kasaysayan ang talino at pagkakaroon ng matatag na loob ni Alexander sa pakikidigma. Noong 334 BC, mula sa Helespont pinalaya niya ang ilang kolonya ng Griyego sa Asia Minors. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nagtagal, maging ang lupain ng Phoenicia ay nasakop niya. Nang masakop niya ang Ehipto, itinatag niya roon ang lungsod ng Alexandria. Pagsapit ng 331 BC, maging ang Mesopotamia ay napasakamay ni Alexander. Nang talunin niya si Darius III, hari ng Persia, napalawak niya ang kanyang kapangyarihan hanggang sa Hilagang India. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagitan ng 334 BC hanggang 326 BC, tuluyan nang nakuha ng puwersa ni Alexander ang mga lupain sa Ehipto hanggang sa India na di man lang natalo sa kahit na isang digmaan. Dala marahil ng pagod sa walang tigil at aktibo niyang pamumuhay, isang umaga ay nilagnat ng mataas si Alexander habang siya ay nasa Babylon na ikinasawi niya. Inilagay ang kanyang labi sa isang ginintuang kabaong at dinala sa Alexandria. </font></td>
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
														<b>Pamumulaklak ng</b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Sibilasyong Helenistiko</font></b><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lungsod ng Alexandria, noong panahon ng pamumuno ni Ptolemy ay naging sentro ng makabagong karunungan at kaalaman. Nagpatayo si Ptolemy ng magarangsilid-aklatan at sentro ng pananaliksik na kinilala sa buong daigdig. May mga museo, zoo, at obserbatoryo upang mapag-aralan ang mga bituin sa kalangitan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang silid-aklatan ay naglaman ng humigi't kumulang na 500,000 aklat na nakasulat sa mgapapyrus. May mga sipi ito ng mga akda ni Homer, mga dula na isinulat ng mga Athenian, mga aklat sa medisina mula sa paaralan ni Hippocrates, at mga banal naaklat ng mga Hebreo na isinalin sa wikang Griyego. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inanyayahan din sa aklatan angmga natatanging iskolar, at sinuportahan ang kanilang mga pangangailangan upang magsaliksik at magsulat.</font><p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Alexandria: Sentro ng Sibilisasyong Helenistiko</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakawatak-watak ng imperyong itinayo ni Alexander ay di naiwasan matapos siyang pumanaw, ngunit ang mga naging bunga ng kanyang pananakop aynagpatuloy sa mahabang panahon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panahon mula sa pagkamatay ni Alexander hanggang sa mapasailalim ang Ehipto sa Roma ay panahon ng pamumulaklak ng Sibilisasyong Helenistiko. Noong panahong Heleniko ay nahati ang Gresya sa dalawang pangkat ng tao, ang Griyego at ang Barbaro, na salitang ginamit upang tawagin ang sinumang di-Griyego. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panahong ito ay inilarawan bilang pinagsamang sibilisasyon ng Heleniko o Griyego at Asya. Sa madaling salita, ito ay Sibilisasyong Graeco-Oriental kung saan ang Alexandria sa Ehipto, Antioch sa Syria, at Pergamum sa Asya Manor ang nagsilbing mga pangunahing lungsod.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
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