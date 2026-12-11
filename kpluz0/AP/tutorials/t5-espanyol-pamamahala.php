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
<title>Pamamahala ng mga Espanyol sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Pamamahala ng mga</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Espanyol sa Pilipinas</font></span>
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
														Pamahalaang Sentral at 
														Lokal</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang masakop ng mga Espanyol ang malaking bahagi ng Pilipinas noong ika-16 siglo, 
																							nagtatag sila ng pamahalaang sentral upang madali ang pamamahala sa buong 
																							bansa. 
&nbsp;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaang sentral ang namahala sa buong kapuluan maliban sa 
																							ilang lugar sa Mindanao at sa rehiyong Cordillera ng Luzon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ihahambing natin sa kasalukuyan, ang Gobernador-Heneral ay 
																							katumbas ng Pangulo ng Pilipinas ngayon. Ang Alcalde-Mayor ay katumbas 
																							naman ng Gobernador ng isang lalawigan. Ang Gobernadorcillo ay katumbas ng 
																							Mayor ng isang munisipyo o lungsod at ang Cabeza de Barangay ay katumbas 
																							naman ng Punong Barangay ngayon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang gobernador-heneral ang pinakamataas na opisyal sa bansa sapagkat 
																							siya ay hinirang ng Hari ng Espanya. Siya ang kinatawan ng hari at may titulong 
																							Vice royal patron.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamahalaang Sentral </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaang sentral ay pinamumunuan ng Gobernador Heneral. Ang 
																							Gobernador Heneral ang siyang pinuno ng Royal Audiencia. Ang kanyang mga 
																							kilos ay sinusubaybayan ng Residencia at Visitador.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Gobernador Heneral</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang  
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">gobernador heneral</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tumatayong kinatawan ng hari ng Espanya 
																							sa Pilipinas. Bilang pinuno, siya ang tagapangasiwa ng pamahalaang sentral at 
																							lokal sa Pilipinas. Siya rin ang pinuno ng hukbong militar, Royal Audiencia at 
																							vice real patron.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang vice real patron, siya ang may kapangyarihang 
																							magtalaga ng pinunong prayle sa mga parokya sa bansa. Ang kapangyarihan ng 
																							gobernador heneral ay nililimitahan ng hari ng Espanya.  
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga tungkulin ng isang gobernador-heneral ay:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. magpatupad ng 
																							mga batas at kautusan ng hari ng Espanya, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. mamuno sa sandatahang 
																							lakas ng bansa, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. humirang at mag-alis ng mga iba pang pinuno sa bansa 
																							maliban sa mga hinirang ng hari, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. magrekomenda ng mga pari para 
																							mangasiwa sa mga parokya, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. mamagitan sa mga alitan at hindi pagkakasundo 
																							ng mga pinuno ng simbahan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. gumawa ng sariling batas sa pamamagitan 
																							ng dekreto superior na ang bisa ay parang tunay na batas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang gobernador-heneral ang tagapangulo ng Audencia o mataas na 
																							hukuman. Ang paggawa ng batas ay nasa kamay ng gobenador-heneral at hari 
																							ng Espanya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang gobernador-heneral ay may karapatang pigilin ang pagpapatupad ng 
																							mga batas mula sa Espanya kung talagang kinakailangan. Ang pribilehiyong ito ay tinawag na 
																							 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'cumplase'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><span style="text-decoration: underline"><font face="Verdana" style="font-size: 13pt" color="#990000">R</font></span><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">esidencia</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">residencia</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay hinirang ng hari ng Espanya upang suriin ang mga 
																							ginawang pamamahala ng gobernador heneral pagkatapos ng kanyang 
																							paglilingkod. Sinisiyasat din nito ang mga opisyal at kawani ng pamahalaan sa pagtatapos ng 
																							kanilang panunungkulan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga pagsusuring ito nalalaman kung may karaingan laban sa gobernador heneral at mga opisyal nito 
																							at parurusahan ang sinumang may kasalanan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung gobernador heneral ay gumawa ng labag sa batas at 
																							pagtitiwala ng publiko, maaari siyang pagmultahin. Maaaring kumpiskahin ang 
																							kanyang ari-arian, ipakulong siya, o ipataw ang lahat ng parusang nabanggit. 
																							Ang residencia ay tumagal sa Pilipinas hanggang 1799. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Visitador</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">visitador</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay may tungkuling gaya ng sa residencia. Subali't palihim, pabigla-bigla, 
																							at walang tiyak ang oras ng kanyang pagpunta sa Pilipinas upang mahuli niya sa akto ang gobernador heneral.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag nahuli niya na gumagawa ng 
																							anomalya ang gobernador heneral, maaari niyang patawan ng parusa ang 
																							gobernador heneral na kapareho ng ibinibigay ng residencia. Maaring ring suspendihin o pagmultahin ang 
																							sinumang opisyal na mapapatunayang nagkasala.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamahalaang Lokal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaang lokal ay nahahati sa panlalawigan o corregidor, 
																							panlunsod, pambayan at pambarangay.</font><p style="margin: 20px 30px" align="justify"><u><font face="Verdana" style="font-size: 13pt" color="#990000">Alcalde Mayor at Corregidor</font></u></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">alcalde mayor</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">corregidor</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay may kapangyarihang mamahala at 
																							maging hukom sa mga lalawigan. May pribilehiyo din sila ng indulto de 
																							comercio o ang pribilehiyo na makipagkalakalan sa kalakalang Galleon. Ang 
																							posisyong ito ay pinag-aagawan ng mga Kastila dahil sa indulto de comercio. 
																							Ang pribilehiyong ito ay kanilang natamasa mula 1751 hanggang 1844.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ayuntamiento</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">ayuntamiento</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o mga lungsod ay pinamumunuan ng dalawang 
																							alcalde ordinario na inihahalal ng mga kastilang residente. Kasama nila ang 6-12 
																							konsehal o regidores at alguacil mayor o hepe ng pulisya, na namamahala sa 
																							mga lungsod. Ang kalihim ang siyang nagsusulat at nagtatago ng mga 
																							mahahalagang libro ng lunsod. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Gobernadorcillo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">gobernadorcillo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay maaring Pilipino o Tsino, may 25 taong gulang, 
																							nakapag-aral sa mababang paaralan, at naging cabeza de barangay nang 
																							humigit kumulang na apat na taon. Ito ang pinakamataas na posisyon na 
																							maaaring makamtan ng isang Pilipino ngunit kadalasang ito ay nasa kamay ng 
																							mga Kastila.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makapangyarihan ang gobernadorcillo sapagkat siya ang 
																							namamahala sa pamahalaang pambayan. Siya rin ang naghahanda ng listahan 
																							ng dapat magbayad ng buwis, nagtatalaga ng mga Pilipinong puwersahang 
																							nagsisilbi bilang trabahador o polo y serbisyo, sundalo at kartero. Hukom din 
																							siya sa mga kasong kinasasangkutan ng hindi tataas sa P44.00. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang gobernadorcillo ay tinutulungan ng mga teniente: teniente de 
																							justicia na mamamahala sa mga kaso; teniente de policia na namamahala sa 
																							kapayapaan ng bayan; at teniente de agricultura na namamahala sa mga 
																							pananim at hayop. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><span style="text-decoration: underline"><font face="Verdana" style="font-size: 13pt" color="#990000">C</font></span><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">abeza de Barangay</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamakapangyarihang tungkulin ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">cabeza de barangay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay 
																							mangolekta ng buwis. Sila naman ay libre sa pagbabayad ng buwis.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang cabeza 
																							de barangay ay namamahala sa kapayapaan at kaayusan ng mga barangay at 
																							sa pagtitipon-tipon ng mga manggagawa sa ilalim ng polo y servicio. Ang mga 
																							datu sa sinaunang pamayanan ang siyang nahirang na cabeza de barangay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samakatuwid, nawalan ng karapatan ang mga Pilipino sa kanilang sariling 
																							bayan sapagkat diniktahan lamang sila ng mga pinunong Kastila. Kung may 
																							Pilipino mang namuno, ang mga masang Pilipino ay inabuso rin nila tulad ng 
																							pang-aabusong ginawa ng mga Kastila.</font></td>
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
														Pagbabago sa Pama</font></b></font><b><font face="Arial" size="5" color="#800080">halaang</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Lokal noong Ika-17 Siglo</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Alcaldia at Corregimiento</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong kalagitnaan ng ika-17 dantaon, binuwag ang mga encomienda at itinatag 
																							ang iba-ibang yunit ng pamahalaang lokal. Nagkaroon ng mga lalawigan at ang bawa't 
																							lalawigan ay may hangganan.  
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang uri ang lalawigan. 
																							 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Alcaldia'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa 
																							lalawigang payapa at 'corregimiento' naman ang lalawigang may nagaganap pang 
																							pag-aalsa o kaguluhan.  
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga naunang alcaldia ay Ilocos, Nueva Segovia o Cagayan, Bulacan, 
																							Pampanga at Camarines. Ang mga corregimiento naman ay Mindoro, Masbate at Aklan. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Alcaldia</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang alcaldia ay pinamunuan ng 
																							 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'alcalde-mayor'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at siya ang kinatawan ng 
																							gobernador-heneral. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga tungkulin ng alcalde-mayor ay: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(1) mangolekta ng buwis; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(2) magpanatili ng katahimikan at kaayusan; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(3) magbigay ng lisensya sa kalakalan; at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(4) mangasiwa sa mga gawaing panrelihiyon. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagama't maliit ang sweldo ng alcalde-mayor, may karapatan siyang 
																							makipagkalakalan o magnegosyo. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Corrigimiento</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang corrigimiento ay pinamunuan ng isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'corregidore'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at ang tungkulin niya ay 
																							magpatahimik ng mga pook na may kaguluhan. Siya ay kinatawan din ng gobernador heneral.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pueblo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bawa't lalawigan ay hinati-hati sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">'pueblo'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o bayan. Ang bawa't pueblo o 
																							bayan ay may </font><font face="Verdana" style="font-size: 13pt" color="#990000">'poblasyon'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o kabisera na sumasakop sa ilang baryo o sityo. Makikita sa 
																							poblasyon ang simbahan at kumbento, ang tribunal o audiencia, paaralang publiko, at 
																							mga pook-tirahan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Gobernadorcillo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pueblo o bayan ay pinamunuan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'gobernadorcillo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Municipio'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang 
																							tawag sa kanyang tanggapan. Ang gobernadorcillo ang pinakamataas na posisyon na 
																							maaaring gampanan ng mga Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga unang bahagi ng pananakop, inihahalal ng mga Pilipinong may-asawa ang 
																							gobernadorcillo hanggang sa napalitan ang sistema. Ang paghalal sa kanila ay ginawa ng 
																							12 na cabeza de barangay na mga apo o kamag-anak ng mga datu. Tatlo ang pinipiling 
																							kandidato para sa tungkuling ito at ang gobernador-heneral ang hihirang ng 
																							gobernadorcillo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tungkulin ng gobernadorcillo ay: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(1) mangolekta ng buwis at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">(2) pangasiwaan ang mga gawaing pambayan gaya ng pagpapagawa ng mga tulay at daan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang karapatan naman niya ay hindi pagbabayad ng buwis at pagiging kabilang sa 
																							principalia o pangkat ng matataas na tao sa kolonya.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Barangay</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pueblo ay nahahati sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">barangay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinamumunuan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'cabeza de 
																							barangay'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang cabeza de barangay ay maaaring dati nang datu o di kaya ay pinuno ng 
																							isang tribu. Sila ang nangangasiwa sa kapakanan ng mga nasasakupang pamilya. 
																							Kabilang sila sa principalia kaya hindi sila nagbabayad sa buwis at hindi sila sumasali ng 
																							polo o sapilitang paggawa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bayang may malalaking populasyon at naging aktibo sa pulitika, 
																							kabuhayan at kalinangan ay binigyan ng tanging karta o charter para maging lungsod.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Ayuntamiento'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa pamahalaang lungsod na pinamunuan ng isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'cabildo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ay may </font><font face="Verdana" style="font-size: 13pt" color="#990000">konseho</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinamunuan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'alcalde-ordinario'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, anim hanggang 12 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'regidores'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o konsehal, isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'escribano'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o kalihim at isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'alguacil-mayor'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o punong 
																							konstable.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga naunang lungsod ay Maynila, Cebu, Nueva Caceres o Naga, Arevalo 
																							(ngayo'y sakop ng siyudad ng Iloilo) at Villa Fernandina o Vigan. 
																							Ang Lungsod ng Maynila ang pinagkalooban ng opisyal na escudo ng Hari ng 
																							Espanya. Ito ang naging kabiserang lungsod ng kolonya noong ika-19 ng Nobyembre 
																							1595.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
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