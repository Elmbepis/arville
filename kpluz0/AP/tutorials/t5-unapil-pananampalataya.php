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
<title>Pananampalataya ng mga Unang Pilipino - Araling Panlipunan sa KPluz.com</title>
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
										Pananampalataya ng</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										mga Unang Pilipino</font></span></p>
										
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Pananampalataya sa</font></b></font><p align="center" style="margin-top: 0; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														mga Unang Barangay</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Paniniwala sa Animismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang Pilipino ay naniniwala sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">'animismo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">animismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang paniniwalang mayroong puwersang hindi materyal na nagpapakilos sa kapaligiran at mga bagay-bagay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang naniniwala sa animismo ay naniniwalang may dakilang lumikha. Naniniwala rin itong may mga kaluluwa hindi lamang ang mga tao kundi pati na rin ang mga hayop, halaman, at bagay-bagay</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang Pilipino ay may iba't ibang katawagan sa pinaniniwalaan nilang 'Dakilang Lumikha' batay sa lugar o
																							pangkat-etniko.</font><div align="left">
																								<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#C0C0C0" style="margin-left: 30; margin-top:25; margin-bottom:25">
																									<tr>
																										<td align="center">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Pangkat Etniko</font></td>
																										<td align="center">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Dakilang Lumikha</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Tagalog</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Bathala</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Bisaya</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Laon o Abba</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Zambal</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Ikasi</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Bikolano</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Gugurang</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Ilokano/Ifugao</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Kabunian</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Bagobo</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Manana o Kalayagan</font></td>
																									</tr>
																								</table>
																							</div>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala ang mga animismo sa kapangyarihan ng kalikasan kung kaya't ang
																							bawat pook tulad ng dagat, ilog, kapatagan, lambak, bundok, batis, burol at gubat ay may
																							kanya-kanyang Diyos tulad nina </font><font face="Verdana" style="font-size: 13pt" color="#990000">Agni</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na Diyos ng apoy at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Balangaw</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na diyos ng
																							bahaghari.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga ritwal o seremonyang ginaganap kung saan naghahandog ng kanilang
																							ani at hayop bilang pasasalamat, pagmamakaawa para maalis ang kamalasan o
																							masamang kapalaran sa buhay, o paghingi ng tulong sa mga gawain o pangyayari tulad ng
																							mga sumusunod:</font><div align="left">
																								<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#C0C0C0" style="margin-left: 30; margin-top:25; margin-bottom:25">
																									<tr>
																										<td align="center">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Gawain o Pangyayari</font></td>
																										<td align="center">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Tawag sa Diyos</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Pagsasaka</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Idiyanale</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Pag-aani</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Lalahon</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Kamatayan</font></td>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Sidapa</font></td>
																									</tr>
																									</table>
																							</div>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga seremonya ay pinamumunuan ng mga babaylan sa mga Bisaya o
																							catalonan sa mga Tagalog. Sila ang pinaniniwalaang nakakausap ng mga diyos at espiritu
																							o anito ng mga Tagalog at diwata naman ng mga Bisaya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga espiritu ay maaaring
																							mabuti o masama. Ang mga mabuting espiritu ay mga namatay na nilang kamag-anak at
																							ang masamang ispiritu ay yaong mga kaaway nila. Ang mga mabuting espiritu ay
																							nakatutulong samantalang ang masasama ay nagdadala ng sakit at kamalasan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Paniniwalang Pagano</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang Pilipino ay mga paganong gumagawa ng mga imahen o rebulto ng kanilang mga diyos o
																							anito. Ang mga imaheng ito ay tinawag na</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'bul-ol'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga taga Cordillera,</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'likha'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga
																							Tagalog at </font><font face="Verdana" style="font-size: 13pt" color="#990000">'tawo-tawo' </font><font face="Verdana" style="font-size: 13pt" color="#333333">ng mga Bisaya. Ang mga ito ay hugis tao na nililok sa kahoy at
																							napapalamutian ng ginto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Cordillera, ang bul-ol ay karaniwang estatwang
																							nakatalungko at nakalagay sa bungad ng mga kamalig o pinaglalagyan ng palay.
																							Naniniwala ang mga taga-Cordillera na ang bul-ol ay magbibigay ng masaganang ani.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang isa pang paniniwala ng mga pagano ay hindi ganap na namamatay ang isang
																							tao. Para sa matapang at mabuting tao, may buhay na naghihintay pagkatapos nilang
																							pumanaw sa daigdig. Naniniwala sila na ang mga kaluluwa ay bumababa sa halip na
																							umaakyat sa langit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga namatay ay inililibing kasama ang kanilang mga
																							kayamanan, damit, pagkain, ginto at porselana. Ang mga pinuno ay inililibing din na
																							kasama ang kanilang mga alipin upang maglingkod sa kanila sa kabilang buhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala rin sila sa mga aswang, kapre, tikbalang, tiyanak, nuno sa punso,
																							duwende, manananggal at kulam. Naniniwala silang may taong may kapangyarihang
																							mag-ibang anyo. Ang aswang ay maaaring maging ibon, aso o kaya'y mabangis na hayop
																							at kumakain ng atay at bituka ng maysakit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang manananggal ay putol ang kalahati ng
																							katawan sa gabi, ngunit pagdating ng araw ay buo na namang muli. Ang tikbalang ay
																							may mukha ng kabayo na kapag may nakatuwaang isang tao ay inililigaw ito. Ang kulam
																							ay nakapagdudulot ng lagnat at sakit sa isang tao sa pamamagitan lamang ng salita.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Pamahiin</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga paniniwala at mga pamahiin ay may malaking kinalaman sa buhay ng
																							mga unang Pilipino. Binigyan nila ng kahulugan ang ilang mga pangyayari tulad ng ipinakikita sa ibaba.</font><div align="left">
																								<table border="1" width="88%" cellspacing="0" cellpadding="0" bordercolor="#C0C0C0" style="margin-left: 30; margin-top:25; margin-bottom:25">
																									<tr>
																										<td align="center">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Pangyayari</font></td>
																										<td align="center" width="241">
																										<p style="margin: 3px 5px"><font face="Arial" color="#990000" style="font-size: 11pt; font-weight: 700">Pamahiin</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Humuni ang uwak sa gabi</font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">May masamang mangyayari</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Naghilamos ang pusa</font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">May darating na ulan</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Humuni ang butiki </font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">May bisitang darating</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Pagbahing bago manaog ng bahay</font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Mamalasin ang lakad</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Nanaginip na nalagas ang ngipin</font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">May mamamatay na kamag-anak o
																							kaibigan</font></td>
																									</tr>
																									<tr>
																										<td align="left">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Nasalubong ang itim na pusa</font></td>
																										<td align="left" width="241">
																										<p style="margin: 3px 10px"><font face="Arial" style="font-size: 11pt" color="#333333">Mamalasin ang lakad</font></td>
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
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Relihiyong Islam sa</font></b></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														mga Sinaunang Barangay</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagdating ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Islam sa Pilipinas 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pakikipagkalakalan ng mga Arabeng Muslim at Tsino na 
																							dumaraan sa malapit sa Palawan, unti-unting napansin ng mga ito ang Pilipinas. 
																							Nagsimula silang makipagkalakalan sa Sulu at kainalaunan, ito ay umunlad. Dahil dito, 
																							umunlad at naging sentro ng kalakalan ang Sulu. Dumami ang mangangalakal na 
																							Arabe na nakarating dito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Islam ay pinaniniwalaang nakarating sa Pilipinas noong mga kalagitnaan ng 
																							ika-14 na siglo. Ito ang panahon ng pagtatatag at pagpapalawak ng Islam sa Malay 
																							Peninsula. Ang mga mangangalakal at mga gurong Arabe ang nagpakilala ng Islam sa 
																							mga Malayo. Sinasabi na ang pangangalakal ang siyang nagbigay-daan upang 
																							mapalaganap ang pananampalatayang Islam sa Pilipinas at sa iba pang bahagi ng 
																							Asya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Mukdum, na isang Iskolar na Muslim, ang pinaniniwalaang nagdala nito sa 
																							Sulu. Siya rin ang pinaniniwalaang unang nagtayo ng moske sa Buansa at sa Pulong 
																							Simunol. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkatapos ng sampung taon, dumating sa Sulu ang pinuno ng Menangkabaw, 
																							Sumatra na nagngangalang Rajah Baguinda. Siya ang nanghikayat sa mga katutubong 
																							Pilipino na maging Muslim. Ang mga gawain ni Rajah Baguinda ay ipinagpatuloy naman 
																							ni Abu Bakr na naging asawa ng anak ni Rajah Baguinda na si Paramisuli.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang yumao si Raha Baguinda, si Abu Bakr na ang naging sultan. Itinatag niya ang 
																							pamahalaang sultanato at sinunod niya ang sistema ng pamamahala sa Arabia. Sa 
																							pamamagitan nito, mabilis na lumaganap ang Islam sa lahat ng bahagi ng Sulu. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa kasaysayan, muling dumating ang isang pangkat ng mga 
																							mangangalakal na Muslim sa Cotobato at Malembang noong huling mga taon ng ikalabinlimang 
																							siglo. Ito ay pinamunuan nina Sharif Auliya at Sharif Maharajah na nagmula 
																							naman sa Malacca. Si Sharif Auliya ay nakapag-asawa ng isang anak ng pinuno ng 
																							Pulangi. Ang anak nitong babae ang naging kabiyak naman ni Sharif Maharajah. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ilang bahagi ng Mindanaw, ang Islam ay itinatag at pinalaganap naman ni 
																							Sharif Muhammad Kabungsuwan, anak ng isang prinsesa ng Malacca. Ayon sa mga 
																							salaysay, nagdaan sila sa Brunei, Cagayan de Zulu at Zamboanga kung saan nagawa niyang hikayatin ang mga katutubong tribo na tanggapin ang relihiyong Islam.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay 
																							nakapag-asawa ng isang nagmula sa makapangyarihang pamilya sa Mindanaw. Ang 
																							ilan sa mga alagad niya ay nakapag-asawa rin ng mga katutubo. Ito ang naging dahilan 
																							kayat matagumpay niyang napalaganap ang Islam sa Mindanaw na mula noon ay 
																							kumalat naman sa Kabisayaan at Luzon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa kasaysayan, ang pagdating at paglaganap ng Islam sa ating bansa ay 
																							mayroong pinagdaanang hakbang na katulad ng naganap sa ibang bansang Asyano: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagkakaroon ng pamayanang Muslim na nanggaling sa ibang bansa, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagdating ng mga misyonerong Islam sa Pilipinas, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagiging Muslim ng mga opisyal ng pamahalaan, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagpapapakilala ng mga institusyong pang Muslim, at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagpapatindi ng pakikipag-ugnayan sa ibang bansang Muslim.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Aral ng Relihiyong Islam 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tunay na maraming magaganda at mahahalagang aral ang relihiyong Islam. Ang 
																							Islam ay nangangahulugan ng 'lubos na pagsuko ng sarili sa kagustuhan ng Diyos na 
																							si Allah.' 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsasagawa nito ay napapaloob sa mahalagang aral ng Islam na 
																							tinaguriang Limang Haligi ng Katotohanan na nasusulat sa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Koran</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang banal na aklat 
																							ng mga Muslim. Isa-isahin natin ang mga ito: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Sahada 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Allah lamang ang Diyos at 
																							si Mohammed ang propeta. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Salat o Salah 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang regular na pagdarasal ay bahagi ng nakagawiang buhay. 
																							Itinuturo sa Islam na kailangang magdasal ng limang beses sa loob ng isang 
																							araw. Kung araw ng Biyernes, sama-samang nagtutungo ang mga Muslim sa 
																							moske o masjid at nagdarasal ng Janna-ah. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salat ay isang ritwal ng mga iniuutos na 
																							dasal na sinasabayan ng maindayog na pagkilos, 
																							pagyuko, pagpapatirapa at pag-upo. Kapag nasa 
																							moske, sama-sama ang pagdarasal sa 
																							pamumuno ng imam. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para sa mga Muslim, sagrado at dapat 
																							igalang ang moske. Mapupuna na walang anumang imahen o estatwa sa 
																							loob nito. Bilang tanda ng paggalang, kailangang bawat papasok na 
																							magdarasal ay maglilinis ng kanilang sarili sa pamamagitan ng 
																							paghihilamos ng mukha, paghuhugas ng mga kamay, tainga, bibig, mata, 
																							at ilong. Iniiwan din nila sa may pintuan ang mga sapin sa paa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Zakat o Sakah 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay tumutukoy sa pagbibigay ng tulong sa mga nangangailangan, 
																							gaya ng mga sinalanta ng bagyo, lindol, maysakit, naulila at naghihikahos. 
																							Ang pagtulong ay sa pamamagitan ng pagbibigay sa sambahan ng dalawa't kalahating bahagdan ng kanilang sahod sa buong taon sa tuwing 
																							sasapit ang Ramadan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Saum 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang pag-aayuno kung buwan ng Ramadan. Ito'y isa sa 
																							pinakabanal na pagdiriwang ng mga Muslim. Ang sinumang nasa 
																							hustong gulang na ay inaasahang magsasagawa ng saum. 
																							Ang pag-aayuno ay ginagawa mula sa pagsikat ng araw hanggang 
																							sa paglubog nito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga oras na sakop nito, ipinagbabawal ang sobrang 
																							kasayahan at iniiwasan ang gawaing mabigat. Pagkalubog ng araw, 
																							maaari na silang kumain at gawin ang pangkaraniwang gawain sa araw 
																							araw. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagwawakas ng pagdiriwang o 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Hariraya Puasa'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, nagkakaroon ng 
																							masaganang pagdiriwang at nag-aabot ng mga tulong pananalapi para 
																							sa mahihirap. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Haj</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay paglalakbay sa banal na lupain ng Mecca na dapat isagawa 
																							minsan man lamang sa kanilang buhay. Ang sinumang nakapaglakbay na 
																							ay tinatawag na Hadji, isang tawag ng paggalang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming inaasahan sa isang Muslim na nananampalataya. 
																							Kinakailangang magsagawa siya ng mga bagay na 
																							makatutulong upang lalong maging matatag ang pagkakaisa ng 
																							kanilang pamayanan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinakailangang siya ay kakitaan ng 
																							mga nalinang na katangiang Islam tulad ng katapangan, 
																							kalinisan, tiyaga, katapatan, karangalan, pakikiramay at 
																							kagandahang asal. Mahalaga sa isang muslim na isabuhay ang 
																							mga aral ng Koran.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagsamba at mga Ritwal sa Moske</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng barangay, ang moske ay hindi lamang 
																							lugar dalanginan kundi sentrong pampulitika at panlipunan ng mga debotong Muslim. Ang istruktura nito ay naaayon sa salat o panalanging Islam. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming ritwal na isinasagawa rito tulad ng pagsasagawa ng tagubiling dasal na 
																							binubuo ng mga maindayog na pagkilos tulad ng pagtayo, pagyukod, pag-upo at 
																							pagpapatirapa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama rin dito ang pangkatang pagsamba. Ayon sa mga Muslim, 
																							nilikha ni Allah ang komunidad at ang moske ang nagsisilbing daan sa pagkakaisa ng 
																							mga Muslim at sa paniniwala sa kaisahan ni Allah.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Impluwensya ng Islam sa Pilipinas 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagdating ng mga Arabeng Muslim sa Pilipinas dala ang relihiyong Islam ay 
																							isang malaking impluwensya sa pagkakabuo ng ating kultura at pamamahala. 
																							Maraming bagay ang naibahagi nila sa mga sinaunang Pilipino lalo na sa ating mga 
																							kapatid na Muslim. Sa kasalukuyan, nananatiling buhay at may malaking impluwensya 
																							ang relihiyong Islam sa ating lipunan lalung-lalo na sa pamamala at pamumuhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Sistemang Sultanato</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sistemang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">sultanato</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay dinala dito nina Sharif Kabungsuwan at Abu Bakr 
																							noong ika 15-siglo. Dahil sa paniniwalang inapo ni Mohammed ang Sultan, hindi 
																							lamang kinikilalang pinunong tagapagpaganap ang sultan kundi pinunong pangrelihiyon 
																							din.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sistemang ito, ang pamahalaang sultanato at relihiyong Islam ay itinuturing na 
																							iisa. Ang posisyon ng sultan ay namamana, di tulad ng datu. Ganoon pa man, maaari 
																							siyang pumili ng papalit sa kanya subalit pagtitibayin muna ito ng mga datu. 
																							. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang si Sharif Abu Bakr ay naging datu, hinikayat niya ang mga tao na 
																							manampalataya sa Islam. Ipinakilala niya ang Shari'a o banal na kautusan. Siya ang 
																							naging kauna-unahang sultan ng Sulu. Dahil sa impluwensya ng islam, nagkaroon ng 
																							bagong istruktura upang mapanatili ang pamumuno sa iisang tao.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging mahigpit 
																							ang batayan sa pagpili ng datu na papalit sa sultan. Kailangang galing sa angkan ni 
																							Mohammed ang pangkat na kinabibilangan na kung tawagin ay lider pampulitika 
																							(panglima), lider panrelihiyon (imam), ang mga timawa at alipin. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki rin impluwensya ng Islam sa kaugaliang pangkalinangan. Makikita 
																							ito sa mga sumusunod na aspeto.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Edukasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Madrasah ang tawag sa sistema ng edukasyon ng mga Muslim. 
																							Nakatuon ito sa pagtuturo ng Koran at ng kulturang Muslim. Bukas ang pag-aaral 
																							sa elementarya sa lalaki at babaeng Muslim ngunit para lamang sa lalaki 
																							ang pag-aaral sa mataas na antas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">madrasahs</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay mga paaralang Qu'raniko 
																							kung saan sinasanay ang mga Muslim na nagnanais magturo ng mga aral ng 
																							Islam. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Sining </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpapakita ng kanilang paniniwala ukol sa pinagmulan ng mundo ang 
																							sining ng Islam.Nauuri ang sining ng mga Muslim sa mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">a. pag-ukit ng kahoy </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">b. paggawa ng metal 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">c. paghahabi at pagbuburda </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">d. paggawa ng banig at basket</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa nakaraang panahon, iniwasan ng mga Muslim ang paggamit ng mga 
																							imahen o larawan ng tao o hayop. Sa kasalukuyan, bagaman at heometriko ang 
																							disenyo ng mga inukit may mga gumagamit din ng modelo ng hayop o tao. 
																							Makikita ito sa kanilang okir at sarimanok. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang okir ay isang magandang lapida na inihahandog sa isang mahal sa 
																							buhay na namatay na. Maaring ito'y okir-a-dato (yari sa metal, kahoy o matitigas 
																							na bagay) at okir-a-bai (yari sa banig o tela). Batay sa kalikasan ang kanilang 
																							ginagawa at kinukulayan ng pula, berde, dilaw o asul.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakapaloob sa okir ang 
																							elementong tulad ng matilak (bilog), dapal (dahon), naga (anyong ahas na 
																							pigura), onga (prutas), piomas (buto ng bunga), piako (pako) at obodobid 
																							(disenyong tulad ng lubid). 
																							30 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Musika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Iniuugnay ng mga Muslim ang kanilang musika sa kanilang sayaw na 
																							inaangkop sa kanilang mga ritwal at pagdiriwang. Maaring instrumental o inaawit 
																							ang kanilang musika. May iba't iba rin silang instrumentong pangmusika tulad ng 
																							kulintang, kudyapi, at kubing. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Sayaw </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Katatampukan ang kanilang sayaw ng mga galaw ng katawan at mga 
																							kamay na nagbabadya ng isang kasaysayan o pakikipagsapalaran ng mga 
																							bayani sa mga epiko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pagliligawan / Pag-aasawa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag may ang lalaking Muslim, nakikipagkasundo siya sa pamilya ng 
																							babae sa pamamagitan ng isang kamag-anakan. Nagbibigay siya ng bigay-kaya 
																							sa babae at nangangakong bubuhayin ang babae hanggang kamatayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangagasiwaan ng ama, ina at mga pinunong pangrelihiyon ang seremonya ng 
																							kasal. 
																							Pinapayagan ang isang lalaking Muslim na magkaroon ng hanggang apat 
																							na asawa kung kakayanin niyang buhayin ang mga ito.</font></td>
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