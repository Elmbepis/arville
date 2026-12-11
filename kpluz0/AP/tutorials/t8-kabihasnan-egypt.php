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
<title>Ang Klasikal na Kabihasnan ng Ehipto - Araling Panlipunan sa KPluz.com</title>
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
										Ang Sinaunang</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kabihasnan ng Ehipto</font></span></p>
										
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Larawan ng Sinaunang</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kabihasnan ng Ehipto</font></b><font face="Arial" style="font-size: 18pt">
														</font><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakalatag ang Ehipto sa mainit na lupain ng Aprica at halos binubuo ng disyerto maliban sa mga oasis. Dahil sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Nile</font><font face="Verdana" style="font-size: 13pt" color="#333333">, nagkaroon ng pag-asa ang mga taga-Ehipto na ang kanilang lupain ay magbibigay-buhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang mahalagang aspeto ng Ilog Nile ay ang hanging umiihip dito na tinatawag na 'Hanging Etesian' o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Etesian winds'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ang hangin na nanggagaling sa Dagat Mediterranean at umiihip patimog at pasalungat sa agos ng ilog. Ito ang nagpapalamig sa kabuuan ng lupain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa magandang klima at matabang lupa, umunlad ang sinaunang sibilisasyon ng Ehipto. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lipunan at Kultura</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang mga sinaunang Ehipsyano ay sumasamba sa mga diyos at diyosa tulad nina Amn Re, diyos ng araw; Osiris, diyos ng Nile; Isis, asawa nito; at iba pa.<br><br>2. May apat na uri ng tao sa lipunan: a) ang mga maharlika, pari, at pantas, b) mga sundalo, c) mga karaniwang mamamayan, at d) mga alipin.<br><br>3. Naniniwala sa buhay pagkatapos ng kamatayan na pinagmulan ng dalawa sa dakilang pamana nila sa kabihasnan, ang pag-eembalsamo at ang piramide.<br><br>4. Umusbong ang gitnang uri ng tao sa lipunan sa panahon ng Gitnang Kaharian. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ekonomiya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Dalubhasa sa mga gawang-kamay ang mga sinaunang Ehipsyano. Sila ay mga platero, manggagawa ng palayok, manghahabi, at karpintero.<br><br>2. Pagsasaka at pagpapastol ang mga pangunahing hanapbuhay sa sinaunang Ehipto. Nagtanim sila ng barley, trigo, at mga gulay. Nagmina rin sila ng tanso at ginto.<br><br>3. Nagkaroon ng palitan ng kahoy na cedar mula sa Phoenician at olive oil mula sa Crete para sa flax, papyrus, inasnang isdang alabaster at ginto ng Ehipto. Ang kalakalang ito ay nagdala ng karangyaan sa mga mangangalakal.<br><br>4. Nagkaroon ng bugso ng pagtatayo ng mga kanal at daan.<br><br>5. Mga ani at paglilingkod ang uri ng buwis na kinokolekta mula sa mga mamamayan. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ambag sa Kabihasnan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang kalendaryong may 365 araw sa isang taon na hinati sa 12 buwan ay mula sa mga sinaunang Ehipsyanong astronomo noong 424 B.C. Ginawa nila ito upang masubaybayan ang pagbaha ng Nile.<br><br>2. Nabuo ang sistemang panulat ng mga sinaunang Ehipsyano na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'hieroglyphics'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o hiroglipiko noong 3000 B.C. Ito ay binubuo ng mga salitang hiero, isang salitang Griyego na nangangahulugang sagrado o banal, at glype na ang ibig sabihin ay paglililok. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Unang ginamit ng mga pari sa mga ritwal ang hiroglipiko. Binubuo ito ng mga ideogramo at ponogramo. Mayroon itong 24 simbolo at ang bawat isa ay may tig-isang titik ng katinig. Bukod sa 24 simbolo, mayroon pang 80 simbolo na may tig-dalawang katinig.<br><br>3. Ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">piramide</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang kauna-unahang monumentong bato na nananatili pa hanggang sa kasalukuyan. Ang pinakamalaking piramide ay ang piramide ni Khufu o Cheops na nasa Giza.<br><br>4. Ang pagkakaimbento ng papel mula sa dahon ng halamang </font><font face="Verdana" style="font-size: 13pt" color="#990000">papyrus</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagmula rin sa mga sinaunang Ehipsyano.<br><br>5. Ang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'mummification'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o proseso ng pag-eembalsamo ay nagsimula noong 2600 B.C. sa ilalim din ng pamumuno ni Khufu. Natagpuan ang pinakalumang mummy sa Medum ni Sir Flinders Petrie na tinatayang inembalsamo noong panahong iyon.<br><br>6. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">mastaba</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay mga naunang bersyon ng piramide. Una itong itinayo sa panahon ni Haring Djer noong 2900 B.C.<br><br>7. Naimbento rin ang araro sa panahong ito.<br><br>8. Galing din sa sinaunang Ehipto ang pagtatayo ng malaking imbakan ng tubig na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'faiyum'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nagtustos ng tubig sa panahon ng tagtuyot. Ginagamit pa rin hanggang ngayon ang sistemang ito ng irigasyon.<br><br>9. Ang Amarna art ay nakita noong panahon ni Ikhnaton na nagpapahalaga sa pagiging makatotohanan ng mga bagay na inilalarawan.</font></td>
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
														Mga Kaharian sa 
														Sinaunang</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kabihasnan ng Ehipto</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lumang Kaharian (2686 B.C. - 2181 B.C.)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Tinawag itong panahon ng piramide. Sa panahong ito nagsimula ang pagtatayo ng mga piramide sa Ehipto na nagsilbing libingan ng mga paraon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Hindi malinaw kung ilan at sinu-sino ang mga namuno. Gayunpaman, ang ilan sa mga tanyag na paraon noong panahong iyon ay ang sumusunod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Zoser</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (2750 B.C.) - sa panahon niya itinayo ang kauna-unahang piramide sa Ehipto, ang step pyramid na may anim na patung-patong na mastaba noong 2780. Idinesenyo ni Imhotep, ang punong tagapayo ni Zoser at isang magaling na arkitekto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Khufu o Cheops</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (2650) - sa kanyang panahon itinayo ang Great Pyramid sa Giza na itinuturing na isa sa Seven Wonders of the Ancient World. Sa sukat na 70 metro kwadrado ang base at 147 talampakan ang taas, ito ang pinakamalaking istruktura na itinayo ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Unis</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - sa piramide niya natagpuan ang Pyramid Texts o ang kalipunan ng Hieroglyphics na naglalarawan ng mga tradisyon ng paglilibing sa paraon at ang kanyang kahahantungan sa kabilang buhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Pag-aalsa ng mga mamamayan laban sa mataas na buwis.<br><br>- Mahina at walang kakayahan sa pamumuno ang mga sumunod na hari. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Gitnang Kaharian (1991 B.C. - 1786 B.C.)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Pinamunuan ng 14 na paraon na ang mga pinakamahalaga ay ang sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Amenemhet I</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1991-1962 B.C.) - Binuo niyang muli ang Ehipto mula sa kaguluhan na namayani pagbagsak ng Lumang Kaharian. Binuhay niya ang pakikipagkalakalan sa Palestina at Syria. 16 </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Amenemhet III</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1842-1797 B.C.) - Siya ang nagpagawa ng sistema ng irigasyon sa Faiyum na ginagamit pa hanggang ngayon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Pag-aalsa ng mga maharlikang galit sa mga pribilehiyo ng mga bagong-yaman na gitnang uri.<br><br>- Pagsalakay ng mga Hyksos mula sa Arabia at Syria noong 1700 B.C. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Bagong Kaharian (1570-1090 B.C.)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Itinuturing na </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Panahon ng Imperyo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> dahil dito nagsimula ang pananakop ng mga sinaunang Ehipsyano. Pinamunuan ng 33 paraon na ang mga may mahalagang ambag ay ang mga sumusunod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ahmose</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - itinaboy ang mga Hyksos palabas ng Ehipto at sinimulan ang Bagong Kaharian. Itinatag niya ang kauna-unahang magaling na hukbong pandigma gamit ang natutuhan mula sa mga Kyksos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Thutmose II</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1512 B.C.) - idinagdag sa imperyo ang Nubia, Syria, at Palestina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Hatshepsut</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - asawa ni Thutmose II; unang babaing namuno sa daigdig; nagpatayo siya ng mga templo at nagpaigting ng masiglang kalakalan kaysa pananakop ng lupain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Thutmose III</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - itinuturing na magaling na mandirigma; napalawak ang imperyo hanggang sa mga baybayin ng Euphrates. Nagpatayo siya ng magagarang templo sa panahong ito. Ang pinakamagara ay ang mga templo sa Kamak at ang apat na Obelisk na kinauukitan ng mga tagumpay niya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Amenhotep IV</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ikhnaton</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1300 - 1358 B.C.) - nagpasimula ng monoteismo o pagsamba sa iisang diyos, Aton, na itinuturing niyang pinakamataas at pinakamagaling. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Tutankhamen</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1358 - 1353 B.C.) - ang kanyang piramide ang itinuturing na pinakamahalagang labi ng sinaunang kabihasnan ng Ehipto dahil kumpleto ang laman nito nang matuklasan. Ibinalik niya ang polyteismo o paniniwala sa maraming diyos sa panahon niya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rameses II</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1304 -1237 B.C.) - Ipinagtanggol niya ang imperyo laban sa mga sumasalakay na Hittite mula sa Gitnang Asya. Nag-iwan siya ng maraming sariling monumento.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- Pagpapabaya sa ekonomiya ng kaharian.<br><br>- Pagsalakay ng mga Hittite sa mga kolonya ng Ehipto na nagdulot ng pagkawala ng mga buwis ni kinukolekta mula rito.<br><br>- Pag-aalsa sa loob ng kaharian.<br><br>- Pagsakop ng mga Assyrian noong 570 B.C., ng mga Persiano noong 525 B.C., at ni Alexander the Great ng Macedonia noong 332 B.C. </font></td>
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