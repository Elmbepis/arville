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
<title>Pagpasok ng mga Hapones sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Pagpasok ng mga</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Hapones sa Pilipinas</font></span>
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
														Mga Motibo ng Hapon sa</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														P</font></b></font><b><font face="Arial" size="5" color="#800080">agsakop 
														sa Pilipinas</font></b>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pananaw ng Hapon para sa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Dulong Silangang Asya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay paunlad na nang paunlad, lalo na sa kabuhayan, nang 
																							sumiklab ang ikalawang digmaang pandaigdig at sakupin ito ng mga Hapones. 
																							Nang mapabagsak ang Bataan at Corregidor, nagtatag ng isang pamahalaan ang 
																							mga Hapon sa Maynila. Nabanggit na, sa sinundang modyul, ang paghirang nila 
																							kay Jose Vargas bilang tagapangulo ng itinatag na Komisyong Tagapagpaganap 
																							ng Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong mga unang buwan ng 1943, ipinahayag ng mga Hapon na nais 
																							nilang mabigkis ang lahat ng mamamayan ng Dulong Silangang Asya upang 
																							magkaroon ng kasaganaan at kaunlaran sa bahaging ito ng daigdig. Upang 
																							matamo ito, bubuo ang Hapon ng mga programang pang-ekonomiya upang 
																							magkaroon ng pagkakaisa ang mga rehiyon sa Pasipiko, mula sa Burma hanggang 
																							Australia. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangakuan nila ang mga Pilipino na bibigyan ng kasarinlan kung sila ay 
																							tutulong sa pagbuo ng 'Samasamang Kasaganaan sa Higit na Malaking Silangang 
																							Asya'. Tinawag ito sa Ingles na 'Greater East Asia Co-Prosperity Sphere.' Lumalabas na ang layunin nila sa pananakop ay ang paunlarin ang Dulong 
																							Silangang Asya na kinabibilangan ng Pilipinas. Lumalabas din na isang paanyaya 
																							ang pagmumungkahing sumali ang Pilipinas sa kalipunang ito. Ngunit kung 
																							susuriin, mangyayari lamang ang sinasabing kasaganaan kung ilalagay ang mga 
																							bansa sa ilalim ng kanilang pamumuno at kapangyarihan.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Mga Tunay na Layunin sa</b></font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Pananakop ng Hapon</b></font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod sa 'paanyaya' ng Hapon sa Pilipinas na lumahok sa kanyang 
																							programa, maraming salik na nagtulak sa bansang Hapon upang palawakin ang 
																							kaniyang teritoryo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga salik na to ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Lumalaki ang populasyon ng Hapon at kailangan na nila ng mas 
																							malaking teritoryo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Lumalaki ang kanilang produksyon at kinakailangang 
																							magkaroon ng pamilihan ang kanilang mga kalakal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang bansang Hapon 
																							ay naghahanap ng makukuhanan ng mga likas na yaman upang gamitin sa 
																							paggawa ng mga makabagong teknolohiya at mga kagamitang pandigma. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang madaling matamo ang kanilang mga layunin, pinag-aralan ng mga 
																							Hapon kung paano kukumbinsihin ang mga opisyal na Pilipino. Batid ng mga 
																							Hapon ang kasaysayan ng pakikipaglaban ng mga Pilipino upang makuha ang 
																							kalayaan sa mga Espanyol at Amerikano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batid nila na pinagpilitan ng mga 
																							Pilipinong makuha ang kalayaan upang mapasakamay nila ang pagpapatakbo ng 
																							pamahalaan. Walang ninanais ang mga Pilipino kundi ang pamunuuan ang sarili 
																							nilang bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, pinangakuan nila ng kasarinlan ang mga Pilipino. Upang 
																							isulong diumano ang kasarinlang ito, nangako ang pamahalaang militar ng Hapon 
																							na magtatatag ito ng isang Republika na pamumunuan ng mga Pilipino.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Paglusob ng Hapon sa 
														Pilipinas</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">USAFFE</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa nakaambang panganib ng pagsalakay ng mga Hapon mga ilang taon 
bago nangyari ito, nagkaroon na ng mga paghahanda sa pakikipaglaban ang 
pamahalaang Komonwelt sa tulong ng pamahalaang Amerikano sa Estados Unidos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagsanib ni Pangulong Roosevelt ang Hukbong Pilipino at Hukbong Pilipino at 
ipinadala sa Pilipinas si Hen. Douglas MacArthur upang sanayin ang hukbo. 
Tinawag itong USAFFE (o United States Armed Forces in the Far East), at 
nagsagawa ng mga pagsasanay sa pakikidigma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May 130,000 kawal ang Hukbong 
Pilipino nang sumiklab ang digmaan. Nagbuo din si Pangulong Quezon ng Civilian 
Emergency Administration sa bawat bayan at nagsagawa ng mga pagsasanay militar 
para sa mga kabataan. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pambobomba 
sa Pilipinas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumiklab ang Digmaan sa Pasipiko nang bombahin ng mga Hapon ang Pearl Harbor noong Disyembre 7, 1941.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Disyembre 8, 1941</font><font face="Verdana" style="font-size: 13pt" color="#333333">, sumalakay ang mga Hapon sa Pilipinas. Mula sa 
himpapawid, sabay-sabay na binomba ang Aparri, Davao, Baguio, Tarlac at Iba. 
Nang gumabi, sinalakay ang base militar sa Clarkfield. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nawasak ang maraming 
eroplanong Amerikano, kayat namayani ang mga Hapon sa himpapawid. Naging 
malaya sila sa pagbomba sa maraming lugar sa kapuluan na ikinabigla at 
ikinagimbal ng lahat. Pinasabog maging ng mga imbakan ng gasolina ng Shell at 
Caltex. 
</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang umaga ng Disyembre 9, 
binomba ang Maynila. Nagdulot ito 
ng malaking pinsala sa mga ari-arian 
at pagkamatay ng maraming sibilyan. 
</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Disyembre 10, 
dumaong ang hukbong dagat ng 
Hapon sa Aparri at Vigan, sa hilaga. 
Nang sumunod na mga araw, patuloy 
na dumaong ang mga Hapon sa iba't 
ibang lugar ng bansa. Nasira ang 
maraming barko ng Hukbong dagat ng USAFFE at nawasak ang maraming eroplano 
sa mga base militar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakapunong puwersang panakop ng Hapon ay dumaong 
sa Leyte noong Disyembre 22 sa pamumuno ni Tinyente Heneral </font><font face="Verdana" style="font-size: 13pt" color="#990000">Masaharu Homma</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
Bagamat nakagigimbal ang malawakang pambobomba at pagdating ng mga 
Hapon, buong giting na nakihamok ang mga kawal Pilipinong kabilang sa USAFFE, 
kabalikat ang hukbong Amerikano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang dumadaong ang mga puwersang Hapon, 
binomba at dinurog ng mga eroplano nito ang US Navy Yard sa Cavite, ang Nichols 
Air Base, Fort Mckinley at ang Kampo Delgado sa Iloilo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Batangas Airfield,&nbsp; naipakita ng mga Pilipinong piloto na sina Kapitan Jesus Villamor, Tinyente 
Cesar 
Basa at Tinyente Geronimo Aclan ang kanilang kabayanihan sa pamamagitan ng 
pakikipaglaban sa himpapawid at pagpapabagsak ng mga eroplano ng mga 
Hapones.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sapagkat kulang na sa mga eroplano at kagamitang pandagat na 
nangawasak sa walang humpay na pambobomba ng mga Hapon, di na nila napigilan 
ang tuluyang pagpasok ng mga dayuhan sa loob ng kapuluan. Natupok ang mga 
kagamitan sa mga instalasyong militar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, lubos na humina ang kakayahan 
ng USAFFE na pigilan pa ang paglusob ng mga Hapon. Habang nalalapit ang Pasko, 
ang labanan at pambobomba ay nagpatuloy at lalong umigting. Hindi na naituloy 
ang 
tradisyunal na Misa de Gallo sa mga simbahan.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Maynila Bilang 'Open 
														City'</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pag-atras ng mga</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pilipino at Amerikano </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Maynila ay mahalaga sa mga kaaway sa dahilang ito ang kabisera ng Pilipinas noong panahon ng mga Amerikano. Ang pamahalaan ng bansa ay pinamumunuan mula sa Palasyo ng Malacanang sa siyudad na ito. Ito rin ang sentro ng komersiyo at edukasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga gusaling itinayo noong panahon pa ng Kastila at yaong mga itinayo ng panahon ng mga Amerikano ay sumasagisag sa kaunlaran ng Pilipinas na hindi na nalalayo sa ibang bansa sa Asya. Kaya nang sinimulang bombahin ng mga Hapon, nangamba ang pamahalaan sa maaaring pagkawasak nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahon ng mga pambobomba at paglusob ng mga Hapon, buong giting na lumaban ang mga USAFFE. Ngunit dahilan sa lakas ng puwersa nang papalapit nang hukbo ni Heneral Homma, napagtanto ni Hen. MacArthur na mawawalang saysay lamang ang pagtatanggol dito at maaaring matupok ito kung magpapatuloy sila sa paglaban. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinag-utos ni Hen MacArthur ang paglilipat ng mga kagamitang militar sa Corregidor at umurong ang USAFFE sa Corregidor kasama si Pangulong Quezon at ang kanyang pamilya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilipat ang pamahalaang Komonwelt sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Corregidor</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at noong Disyembre 30 ay pinasinayaan sa Malinta Tunnel sa Corregidor and pagkapangulo ni Quezon sa ikalawang Komonwelt. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala'y patuloy na umatras ang mga tagapagtanggol na Pilipino at Amerikano. Ang ibang puwersa ng USAFFE ay umurong sa Bataan at doon itinuloy ang pagtatanggol. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagdedeklara ng Maynila</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Bilang 'Open City' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang umaatras ang mga hukbong USAFFE, patungo naman sa Maynila ang puwersa ni Hen. Homma pagkaraang umahon ang mga ito sa Aparri at Lingayen. Naiwan sa Maynila bilang tagapamahala sina Kalihim Jose B. Vargas, Hukom Jose P. Laurel, at iba pang mataas na opisyal upang pangalagaan ang kapakanan ng mga mamamayan doon sa sandaling masakop ng Hapon ang Kamaynilaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kawalan ng pwersang panghimpapawid at pangdagat, tuluyang nawalan ng paraang ipagtanggol maging ng mga sibilyang tagapamahala ang siyudad. Noong </font><font face="Verdana" style="font-size: 13pt" color="#990000">Disyembre 26, 1941</font><font face="Verdana" style="font-size: 13pt" color="#333333">, idineklara ni Hen. MacArthur na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'open city' </font><font face="Verdana" style="font-size: 13pt" color="#333333">na ang Maynila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ibig sabihin ay maaari nang sakupin ito nang walang paglalaban upang maiwasan na ang pambobomba at tuluyang pagkasira ng lungsod. Sa kasamaang palad, binale-wala ito ng mga Hapon. Patuloy nilang binomba ang lungsod, nasira ang maraming gusali, at maraming napinsalang mamamayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagimbal ang buong bansa maging ang pamahalaan ng Amerika. Noong Disyembre 27, sa gitna ng ganitong kalagayan at kaguluhan, nagpalabas ng isang mensahe kay Hen. MacArthur si Pangulong Roosevelt ng Amerika: &quot;Ipinangangako ko sa bayang Pilipino na tutubusin ang kanilang kalayaan at ang kanilang kasarinlan ay itatatag at ipagtatanggol.&quot; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagsakop sa Maynila </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa hilaga at timog, malayang nakapasok ang mga tropang Hapon at nagsalikop sa Maynila. Tuluyan nilang napasok ang loob ng Maynila noong Enero 2, 1942. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanilang pagdating, nanalanta ang mga Hapon, pinaslang pati ang mga sibilyan at dinakip ang maraming kalalakihan. Ikinulong ang mga bihag sa Pwersa Santiago at iba't iba pang malalaking gusali na ginawa nilang mga garison o kulungan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang masakop na ng mga Hapon ang Maynila, hinirang nila si Jose Vargas bilang Tagapangulo ng Komisyong Tagapagpalaganap ng Pilipinas. Ang komisyong ito ang siyang tumayong pamahalaang sentral na ang gawain ay ipahayag sa sambayanan sa pamamagitan ng radyo ang mga patakaran ng mga Hapon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing naghasik ng lagim ang mga Hapon sa Maynila gayundin sa iba pang bahagi ng kapuluan. Iba't ibang pamamaraan ng pagpapahirap at pagpatay ang kanilang ginamit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahilan sa digmaan at sa paninikil ng mga Hapon, nagkaubos ang mga pagkain, maraming nagutom at namatay, at ang mga pamilya ay nagkahiwa-hiwalay. Mangyari pa, ang mga sundalong USAFFE ay nahiwalay sa kanilang mga pamilya sa kanilang pag-atras patungong Corregidor at Bataan.</font></td>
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
											&nbsp;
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