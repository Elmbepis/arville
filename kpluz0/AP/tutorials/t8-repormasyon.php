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
<title>Ang Repormasyon - Araling Panlipunan sa KPluz.com</title>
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
										Ang Repormasyon</font></span></p>
										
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
														Paglakas </font></b>
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng Simbahang</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt">
														<font color="#800080">
														<b>Katoliko sa 
														Europa</b></font>&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagkilala ng mga Barbaro</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Kristyanismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghina ng Imperyong Romano ay nagsimula sa pagkakahati nito sa kanluran at silangang bahagi. Ito ay lalo pang pinalubha ng pagsalakay ng mga
																							tribong Aleman na Franks, Saxon, Burgundian, Visigoth, Ostrogoth, Sueve, Olan, Vandal sa
																							kanlurang Europa na humantong sa pagbagsak ng Roma sa kamay ng mga Goths noong
																							476 AD. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito, nagsimula na ang tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Panahong Midyibal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Panahon
																							ng Kadiliman</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sa yugtong ito ng kasaysayan ng kanlurang Europa, lubhang naging 
																							mahalaga ang papel na ginampanan ng Simbahang Katoliko sa paglakas ng Europa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkakatatag ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Banal na Imperyong Romano</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'Holy Roman Empire' sa panahon ni Papa Leo III (Papa 795-816), hindi nagpabaya ang Simbahang Kristiyano sa pagpapalagnap ng kanilang
																							relihiyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hinirang nila si Charlemagne, ang hari ng mga Frank upang maging emperador
																							nito. Ang mga Frank sa pamumuno ni Charlemagne ang maagang yumakap sa
																							pananampalatayang Kristiyanismo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagpatuloy ito ni Haring Clovis at sa sumunod na
																							dantaon, dumami na ang mga tagasunod ng pananalig na ito. Mula hilaga hanggang
																							silangang Alemanya, dinala nila ang pananampalatayang ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong Midyibal, nagtatag ang simbahan ng makapangyarihang instrumento sa
																							pagpapalaganap ng Kristianismo: ang monasteryo. Sa loob ng monasteryo, hindi lamang
																							pagdarasal at pagmumuni-muni ang ginagawa ng mga monghe. Naging repositoryo o
																							tagapag-ingat ng mga lumang kasulatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matiyaga nilang kinopya ang mga sulatin ng mga bantog 
																							na gurong Kristyano at maging ng mga Romano. Nagsilbi din ang monasteryo na paaralan
																							ng mga artisano, ospital, pahingahan ng mga manlalakbay at kanlungan sa panahon ng
																							kaguluhan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag din ang simbahan ng mga paaralan tulad ng paaralang pamparokya
																							para sa pagbabasa, pagsulat, at doktrina ayon sa doktrina ng simbahan. Mayroon din
																							paaralan sa pag-awit at paaralang episkopal para sa gawaing pansimbahan. 
																							&nbsp;</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagkasangkot ng Simbahan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa mga Pambansang Suliranin</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong una, nakikialam lamang ang simbahan sa suliraning ispiritwal ng mga tao. Nagsimula ang suliranin sa usaping pangnonomina sa mga Obispong mangangasiwa sa 
																							mga kahariang nakapaloob sa Emperyo. Naging madalas ang hidwaan sa pagitan ng Papa 
																							at Emperador. Ang isyu tungkol sa mga pribilehiyo ng simbahan tulad ng hindi pagbabayad 
																							ng buwis, eksempsyon ng mga taong-simbahan sa kumukupkop sa mga umiiwas sa 
																							kaparusahan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagbawal agad ni Pope Gregory VII (1073 - 1085) sa mga emperador at hari ang paghirang ng sarili nilang 
																							mga kandidato sa pagkaobispo na tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'lay investiture'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ang layunin lamang ay 
																							makihati sa nakokolektang buwis ng Simbahan. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinahayag ni Papa Gregory VII na lahat 
																							ng taong-simbahan ay dapat igalang at sundin bilang alagad ng Diyos, at ang Papa ay may 
																							kakayanang magpaalis ng mga emperador o hari. 
																							Maraming hari, isa na rito si Henry IV, ang hindi sumunod sa kautusan ng Papa na 
																							alisin ang 'lay investiture'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatawag si Emperador Henry IV ng pagpupulong ng 
																							Simbahan na ang layunin ay para patalsikin si Papa Gregory VII. Dahil dito, bilang ganti, 
																							inekskomunika ng Papa si Henry. Napilitang humingi ng tawad si Henry sa Papa para 
																							lamang matapos ang gusot na ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinatawad siya ng Papa pagkatapos paghintayin siya sa 
																							labas ng palasyo ng tatlong araw na nakapaa sa niyebe. Makalipas ang ilang taon, si Henry naman ang 
																							nanggipit kay Papa Gregory na nauwi sa tuluyang pagbibitiw ng huli. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natapos ang alitan sa pagitan ng mga emperador at papa sa kasunduang 'Concordat of Worms' noong 1122. Sa ilalim nito, ang mga pari na 
																							ang pipili ng Obispo at abbot ngunit kailangang may pagsang-ayon ang emperador dito.</font></td>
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
														Repormasyong Protestante</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kahulugan ng Repormasyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Repormasyon'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang katawagan sa mga kaganapan na yumanig sa kakristyanuhan mula ika-14 
																							hanggang ika-17 na dantaon na humantong sa pagkakahati ng simbahang Kristyano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito 
																							nagsimula ang paghihiwalay ng mga Protestante sa simbahang Katoliko Romano. Gayunpaman hindi nagpabaya ang mga Katoliko Romano, sinimulan nila ang pagbabago 
																							sa sariling relihiyon nang hindi binabago ang kanilang doktrina. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa pumuna sa simbahan ay isang Ingles na nagngangalang </font><font face="Verdana" style="font-size: 13pt" color="#990000">John Wycliffe</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1320-84). Naging 
																							bahagi ng mga doktrina ng mga Protestante ang kanyang paniniwala na ang tao ay 
																							maaaring makipag-usap ng tuwiran sa Diyos at hindi na kailangan ng simbahan at mga 
																							pari. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">doktrina ng transubstiation</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o pagtanggap ng 
																							ostiya at alak bilang katawan at dugo ni Kristo ay kanya ring kinuwestyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si John Huss (1369-1415) naman ay isang Bohemian na naging tagasunod at 
																							nagtuloy sa ipinanukala ni Wycliffe. Binansagan niyang 'Institusyon ni Satanas' ang 
																							institusyon ng pagka-Papa. 
																							Inatake naman ng Italyanong si Girolano Bonarola (1452 - 1528) ang karangyaan 
																							ng simbahan at Estado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuloy ni 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Erasmus</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (1466- 1536) sa kanyang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'In Praise of Folly'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Papuri 
																							sa Kamangmangan) ang paghingi ng reporma sa mag masasamang gawain ng mga pari. 
																							Bagamat malungkot ang sinapit ng mga repormistang ito (sinunog sila bilang erehe) 
																							ang kanilang nasimulan ay ipinagpatuloy at binigyang kaganapan sa katauhan ng isang 
																							Aleman na si Martin Luther. 
																							</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Martin Luther</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Martin Luther</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang mongheng Augustinian at naging Propesor ng Teolohiya sa Unibersidad ng 
																							Wittenberg. Nabagabag siya at nagsimulang magduda ng mabasa niya ang kaibahan ng 
																							katuruan ng simbahan sa katuruan ng Bibliya tungkol sa kaligtasan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-aalinlangan at pagdududa ni Martin Luther sa bisa at kapangyarihan ng 
																							mga relikya ay kanyang napatunayan sa pagdalaw niya sa Roma noong 1571. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpasiklab 
																							ng galit ni Luther ang kasuklam-suklam na gawain ng simbahang pagbebenta ng mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">indulhensya</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang indulhensya ay isang kapirasong papel na nagbibigay ng kapatawaran ng Diyos at pag-aalis ng kaparusahan para sa mga kasalanan ng isang tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para kay Luther ang 
																							tanging daan tungo sa kaligtasan ay ang buong pusong pananampalataya sa Diyos at hindi ang pagbili ng indulhensya.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napag-alaman ni Luther na isinagawa ni John Tetzel, isang Prayleng Dominikano, ang 
																							pagbebenta ng indulhensya na iniutos ni Pope Juluis II, na ipinagpatuloy ni Pope Leo X, 
																							para sa pagapapagawa ng mas lalong pinagandang simbahan na St Peter's Basilica. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang hindi pagsang-ayon ni Luther sa patakaran ng simbahan tungkol sa pagkamit 
																							ng indulhensya, ang nagtulak sa kanya para ipaskil sa pintuan ng simbahan, noong ika-31 
																							ng Oktubre, 1517 ang kanyang 'Siyamnapu't limang Proposisyon' (Ninety-five theses).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod sa hindi pagkilala sa proposisyon ni Luther, binalaan pa si Luther ng 
																							ekskomunikasyon at pagpapalabas ng Papal Bull noong Hulyo 1520, binigyan siya ng 
																							animnapung araw na palugit para pabulaanan ang kanyang mga tuligsa sa Simbahang 
																							Katoliko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsunog sa dokumento sa harap ng maraming tao ang naging kasagutan ni 
																							Luther na nagresulta sa pagdeklara sa kanya bilang erehe. Kinupkop siya ng mga 
																							makapangyarihang tagapagtanggol, mga prinsipe at haring nagnanais na makalaya ang 
																							lokal na simbahan sa mga panghihimasok ng Roma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dinala siya sa 
																							palasyo ng Wartburg na pag-aari ni Haring Elector Frederick ng Saxony. Sa panahong ito, 
																							nagkakaroon siya ng pagkakataon na isalin ang Bibliya sa Aleman na lalong nagpatingkad sa kanyang katanyagan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanyang pagbabalik sa Wittenberg noong 1522, sinimulan niyang itatag ang 
																							simbahang Luther. 
																							Nagbigay ng maling interpretasyon ang pag-atake ni Luther sa simbahan. Sa udyok 
																							ng mga panatikong tagasunod ng relihiyon, nagkaroon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Digmaan ng mga Pesante</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 
																							1524 na tumagal ng dalawang taon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat walang kinalaman si 
																							Luther dito, siya ang naging tampulan ng sisi. Dahil dito, ang Lutherianismo sa Timog Alemanya 
																							ay hindi nagtagal at nagbalik-sigla ang Katolisismo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinasaad ang mga paniniwala at aral ng Lutherianismo sa Augsburg Confessions na inihanda nina Luther at Philip Melanethon. Binigyang diin ng 
																							dokumentong ito ang mga kredo at katuruang Lutherian, na ang tao ay naililigtas sa 
																							pamamagitan ng pagtanggap at pananalig kay Jesus lamang at hindi sa mga sakramento 
																							ng simbahan o paggawa ng kabutihan. Ang tanging awtoridad para sa buhay ispiritwal ng 
																							tao ay nasa Bibliya lamang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kumalat sa iba't-ibang bayan ng Alemanya ang kapangyarihan ni Luther. Noong 
																							taong 1529, nagbigay ang mga sumusuportang estado at bayang Aleman ng isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'protestasyon'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Emperador ng Banal na Emperyong Romano bilang pagsuporta kay Luther. Ang protestasyong ito ang pinagmulan ng salitang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Protestante'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ngayon ay tawag sa mga sumasalungat sa mga Katoliko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkatapos ng ilang taong alitan ng 
																							Protestante at Katoliko Romano, tinapos ni Charles V 
																							ang panrelihiyong digmaan sa pamamagitan ng paglagda sa 'Kapayapaang Augsburg' noong 1555. Nasasaad sa kasunduan na kilalanin ang kapangyarihan ng mga hari o 
																							namumuno na malayang pumili ng relihiyonang kanilang nasasakupan. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Calvimismo at iba pang</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">mga Simbahang Protestante </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Geneve, Switzerland ang kilusang Repormista ay pinamumunuan nina Jean 
																							Corin (1509-64) tunay na pangalan John Calvin. Noong 1536, ipinalabas ni Calvin ang 
																							kanyang aklat na The Institute of Christian Religion. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Katipunan ito ng mga paniniwala ng 
																							mga Protestante na kung tawagin ay 'predestination'. Ayon sa kanyang paniniwala sa 
																							kapalaran, bago pa man isilang ang tao ay nakaguhit na sa kanyang palad kung anong uri ng buhay dito ang mapapasakanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaya ang bawat tao, bago pa isilang, ay nakatakda nang 
																							mabuhay sa loob o sa labas ng biyaya ng Diyos. Isa pang prinsipyo ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Calvinism</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang 
																							payak na pamumuhay. Naniniwala sila na ang mundo ay seryosong lugar at ang tao ay 
																							nabubuhay dito hindi upang magsaya. Ang lahat ng kamunduhan at iba pang luho sa 
																							buhay ay mga bagay na nagmula kay Satanas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kalaunan, lumitaw sa buong Europa ang iba't-ibang sekta ng Calvinism. Isang 
																							disipulo ni John Calvin, si John Knox, ang nagtatag ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Simbahang Presbyteria</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Scotland. Nang makarating ito sa Inglatera, tinawag itong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Puritanismo</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mayroon ding isang grupo na hindi kasing dami at kasing tanyag ng mga tagasunod 
																							ng Lutheranism at Calvinism, ang tawag sa sektang ito ay </font><font face="Verdana" style="font-size: 13pt" color="#990000">Anabaptist</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na ang ibig sabihin 
																							ay 'Binyagang Muli'. Naniniwala ang grupong ito na ang sakramento ng binyag ay nararapat 
																							lamang ibigay sa taong nasa wastong gulang na para gumawa ng sariling desisyon kung 
																							talagang gusto nilang sumapi sa sektang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang sangay pa ng Protestantismo ay ang 
																							Socinian. Naniniwala silang si Kristo ay isang dakila at mahusay na guro at hindi dapat 
																							na ituring na Diyos. Ang mga Armenian naman, na bagamat naging tagasunod ng Calvanism, 
																							ay naniniwalang ang tao ng malayang piliin ang kanyang landasin sa buhay, taliwas sa mga 
																							aral ng Calvanism na itinakda na ng Diyos ang kasasapitan ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang sekto 
																							ng Protestantismong nabanggit ang nagbigay daan sa mga kasalukuyang Simbahang 
																							Protestante. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Repormasyon sa Inglatera </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging pinuno ng Repormasyon si Haring Henry VIII (1509-1547). 
																							Dati siyang tagapagtanggol ng Katolisismo laban sa mga Lutheran noong 1520, kaya 
																							iginawad sa kanya ng Papa ang titulong 'Tagapagtanggol ng Katolisismo'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsimula ang 
																							paglaganap ng Protestantismo sa Inglatera nang hindi sinasang-ayunan ng Papa Clement VII 
																							ang pagpawalang-bisa ng kanyang kasal kay Catherine ng Aragon. Ang itinitibok ng puso niya 
																							noon at gustong pakasalan ay si Anne Boleyn. Naniniwala siyang mabibigyan siya nito 
																							ng anak na lalaki upang maging tagpamana ng trono na hindi naipagkakaloob sa kanya ni 
																							Catherine ng Aragon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit walang permiso ang Papa, pinakasalan ni Henry si Anne Boleyn. Dahil dito, 
																							inekskomunikado siya ng Papa. Ito ang naging mitsa sa paghihiwalay ng Simbahang 
																							Inggles sa Roma.</font></td>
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
														Mga Epekto ng 
														Repormasyon</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang pagbabagong naganap sa Simbahang Katoliko noong ika-14 
																							hanggang 17 dantaon , kung saan maraming mga gawi at turo ng simbahan ang 
																							tinuligsa ng mga repormista, partikular sa imoralidad at pagmamalabis ng simbahan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging tanyag ang pangalang Martin Luther bilang 'Ama ng Himagsikang 
																							Protestante' na siyang namuno sa paglaban sa mga depekto ng simbahan. Ang 
																							kanilang layunin ay hindi upang sirain ang Simbahang Katoliko kundi upang maging 
																							bukas ang simbahan sa mga pagbabago o reporma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nagustuhan ng Papa at ng 
																							mga kawani ng simbahan ang pagtatagumpay ni Luther kaya't tinapatan nila ito ng 
																							Council of Trent, Inquisition, at Society of Jesus na naglalayong pabutihin ang 
																							pananampalatayang Katoliko. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang walang tigil na iringan sa pagitan ng Simbahang Katoliko at Protestante at patuloy na pagpapalaganap ng kanya-kanyang mga paniniwala at adhikain ay nagdulot ng mga sumusunod 
																							na epekto: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Nagkaroon ng dibisyong panrelihiyon sa Europa kung saan ang hilaga ay 
																							naging mga Protestante samantalang ang timog naman ay nanatiling 
																							Katoliko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Sa kadahilanang maraming mga turo ng Simbahang Katoliko ang taliwas sa 
																							tunay na aral ni Kristo, at iba pang pagmamalabis ng mga pari, marami ang 
																							humiwalay sa Simbahang Katoliko at nagtatag ng mga sekta ng Protestante 
																							tulad ng Calvinism, Lutheranism, Methodist, Anglican, Presbyterian at iba. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Gumawa ng aksyon ang Simbahang Katoliko hinggil sa mga depekto ng 
																							kanilang relihiyon upang muling mapanumbalik ang dating tiwala ng mga 
																							tagasunod nito at pagbutihin ang pananampalatayang Katoliko. Ang ilan sa 
																							mga repormang kanilang mga ginawa ay ang pagpapawalang bisa ng 
																							seremonya na tumutukoy sa pagbenta at pagbili ng mga opisyo ng simbahan; at ang pagbabawal sa pagtatalaga ng mga hari o karaniwang 
																							pinuno sa simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang taliwas na ideya ng dalawang malaking relihiyon sa Europa (Katoliko at 
																							Protestante) ay nagresulta sa mahabang panahon ng digmaang panrelihiyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Nagresulta rin ang repormasyon sa panunumbalik ng ispiritwalidad sa Kristiyanismo at paglaganap ng paniniwalang ang 
																							kaligtasan ay makakamit hindi sa pagsapi sa simbahan kundi sa 
																							pagtanggap at paniniwala kay Kristo.</font></td>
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