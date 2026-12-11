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
<title>Paikot na Daloy ng Ekonomiya - Araling Panlipunan sa KPluz.com</title>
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
										Paikot na Daloy ng Ekonomiya</font></span></p>
										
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
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kahulugan ng</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Makroekonomiks</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">makroekonomiks</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang larangan ng ekonomiks na nag-aaral ng gawi ng kabuuang ekonomiya. Sinusuri ng makroekonomiks ang malawakang pangyayaring pang-ekonomiya tulad ng pagbabago sa kawalan ng trabaho, pambansang kita, gross domestic product, implasyon, at antas ng presyo.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Pinagtutuunan ng</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pansin ng Makroekonomiks</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May apat na pangunahing pinagtutuunan ng pansin ang makroekonomiks:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1) Binibigyang pansin ng makroekonomiks ang kabuuang antas ng presyo. Ang pagtaas ng kabuuang presyo ay pangunahing pinagtutuunan ng pansin ng mga gumagawa ng batas o patakaran na nakaaapekto sa mga mamamayan sa kabuuan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2) Ang makroekonomiks ay nagbibigay rin ng pansin sa kabuuang produksiyon o sa dami ng kalakal at paglilingkod na nagawa sa ekonomiya. Ito rin ang nagiging batayan sa pagsukat sa kakayahan ng isang ekonomiya kung papaano matutugunan ang pangangailangan ng lipunan at ng buong bansa sa kabuuan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3) Binibigyang pansin ng makroekonomiks ang kabuuang empleyo. Mahalaga ito para sa mga nagpaplano ng ekonomiya at bumubuo ng mga patakarang pangkabuhayan upang matiyak na may mapagkukunan ng ikabubuhay ang bawat pamilya sa lipunan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4) Tinitingnan din ang ibang bahagi ng mundo at ang relasyon nito sa panloob na ekonomiya. Hindi maihihiwalay ang mga pangyayaring pandaigdigan sa kalagayan ng ekonomiya sa loob ng bansa. May malaking epekto ang kalagayang pang-ekonomiya ng ibang bansa sa ekonomiya ng iba't ibang bansa sa buong daigdig.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang modelong paikot na daloy ng ekonomiya ay ang modelo ng ekonomiya kung saan ang mga pangunahing palitan ay kinakatawan ng pagdaloy ng salapi at mga produkto't serbisyo sa pagitan ng mga ahenteng pang-ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paikot na daloy ng kita at paggasta ay naglalarawan ng dalawang pangunahing gawain ng ekonomiya: ang produksyon at pagkonsumo. Ang pagdaloy ng salapi at pagdaloy ng produkto't serbisyo ay nangyayari sa magkapantay na halaga nguni't sa magkasalungat na direksyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang modelong paikot na daloy ng ekonomiya ang batayan ng macroeconomics.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Mga Modelo ng Pam-</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>bansang </b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ekonomiya</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Unang Modelo -</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Simpleng Ekonomiya</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang modelo ng pambansang ekonomiya ay naglalarawan ng simpleng ekonomiya. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">sambahayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">bahay-kalakal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay </font><font face="Verdana" style="font-size: 13pt" color="#990000">iisa</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang lumilikha ng produkto ay siya ring konsyumer. Ang 'supply' ng bahay-kalakal ay 'demand' nito kapag kabilang na ito sa sambahayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kita sa simpleng ekonomiya ay ang halaga ng produksiyon sa isang takdang panahon. Inaasahan na ang halaga ng produksiyon ay siya ring halaga ng pagkonsumo sa produkto. Upang lumago ang ekonomiya, kinakailangang maitaas ng kaukulang aktor ang kanyang produksiyon at pagkonsumo.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ikalawang Modelo - Simpleng Sistemang</font></span><p style="margin-left:30px; margin-right:30px; margin-top:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamilihan ng Sambahayan at Bahay-Kalakal</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-iral ng sistema ng pamilihan sa pambansang ekonomiya ang tuon ng ikalawang modelo. Ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">sambahayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">bahay-kalakal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang mga pangunahing sektor dito. Sila ay binubuo ng iba't ibang aktor. Sa puntong ito masasabing </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">magkaiba</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang sambahayan at bahay-kalakal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang uri ng pamilihan sa pambansang ekonomiya. Ang unang uri ay ang pamilihan ng mga salik ng produksiyon o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'factor markets'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Kabilang dito ang pamilihan para sa kapital na produkto, lupa, at paggawa. Ang ikalawang uri ay pamilihan ng mga tapos na produkto o commodity. Kilala ito bilang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'goods market'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'commodity markets'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ikalawang modelo, ipinapalagay na may dalawang aktor sa isang ekonomiya - ang sambahayan at bahay-kalakal. Ang sambahayan ay may demand sa produkto ngunit wala itong kakayahang lumikha ng produkto. Ang bahay-kalakal ang tanging may kakayahang lumikha nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago makalikha ng produkto ang bahay-kalakal, kailangan muna nitong bumili o umupa ng mga salik ng produksiyon. At dahil tanging ang sambahayan ang may supply ng mga salik ng produksiyon, makikipag-ugnayan ang bahay-kalakal sa sambahayan sa pamamagitan ng mga pamilihan ng mga salik ng produksiyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paggamit ng mga kapital na produkto, kailangang magbayad ng interes ang bahay-kalakal, halimbawa sa paggamit ng lupa, magbabayad ang bahay-kalakal ng renta o upa at sa paggamit ng paggawa, magbibigay ito ng pasahod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa sambahayan din nagmumula ang entreprenyur, may kita itong nakukuha mula sa pagpapatakbo ng negosyo. At ang kita ng entreprenyur ay nabibilang na kita ng sambahayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Apat ang pinagmumulan ng kita ng sambahayan. Kumikita ang sambahayan sa interes, kita ng entreprenyur, renta o upa, at pasahod sa paggawa. Sa pananaw naman ng bahay-kalakal, ang interes, kita ng entreprenyur, renta o upa, at mga pasahod sa paggawa ay mga gastusin sa produksiyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos ang produksiyon, makikipag-ugnayan ang bahay-kalakal sa sambahayan sa pamilihan ng kalakal at paglilingkod. Dito bibili ang sambahayan ng produkto na pantugon sa pangangailangan o kagustuhan nito. Gagamitin ng sambahayan ang natanggap na kita upang makabili ng produkto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pananaw ng sambahayan, ito ay gumagastos sa pagbili ng produkto. Kung saan gumagastos ang sambahayan, doon kumikita ang bahay-kalakal. Mamamalas dito ang interdependence ng sambahayan at bahay-kalakal. Ang dalawang aktor ay umaasa sa isa't isa upang matugunan ang kanilang mga pangangailangan at kagustuhan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mapapansin din na kumikita ang isang sektor sa bawat paggastos ng kabilang sektor. Dahil dito, may dalawang pagsukat sa kita ng pambansang ekonomiya. Ang isa ay sa pamamagitan ng halaga ng gastusin ng sambahayan at bahay-kalakal. Ang isa naman ay sa pamamagitan ng kabuuang kita ng sambahayan at bahay-kalakal. Ang kabuuang kita ay naglalarawan din ng produksiyon ng pambansang ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ikalawang modelo, ang paglago ng ekonomiya ay nakabatay sa pagtaas ng produksiyon. Upang maitaas ang produksiyon, kailangang marami ang magagamit na salik ng produksiyon. Bukod dito, kailangang maitaas din ang antas ng produktibidad ng mga salik. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samakatuwid, kailangan ng paglago ng kapital. Kailangang dumami ang oportunidad sa trabaho. Kailangang malinang ang produktibidad ng lupa. Kailangang mapag-ibayo ng entreprenyur ang kanyang kaalaman sa pagpapatakbo ng negosyo.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ikatlong Modelo - Sambahayan,</font></span><p style="margin-left:30px; margin-right:30px; margin-top:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;Bahay-Kalakal, at Pamilihang Pinansiyal</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ikatlong modelo ne ekonomiya ay nagpapakita rin ng dalawang pangunahing sektor - ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">sambahayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">bahay-kalakal</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang&nbsp; kaibahan nito sa ikalawang modelo ay kasali na sa ekonomiyang ito ang tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'pamilihang pinansyal'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa modelong ito, isinasaalang-alang na ng sambahayan at bahay-kalakal ang kanilang mga desisyon sa panghinaharap. Hindi ginagamit ng sambahayan ang lahat ng kita para sa pamimili. Hindi lang pangkasalukuyang produksiyon ang iniisip ng bahay-kalakal. Bukod sa pamimili at paglikha ng produkto, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pag-iimpok</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">pamumuhunan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagiging mahahalagang gawaing pang-ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagaganap ang mga nasabing gawain sa mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">pamilihang pinansiyal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (financial market). Tatlo ang pamilihan sa ikatlong modelo. Ang mga pamilihan ay para sa: 1) mga salik ng produksiyon, 2) 'commodities' o mga tapos na produkto, at 3) mga pinansiyal na kapital.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-iimpok ang mamimili bilang paghahanda sa hinaharap. Hindi nito gagastusin ang isang bahagi ng natanggap na kita. Ang bahagi ng kita na hindi ginastos ay tinatawag na impok (savings). Ito ang inilalagak sa pamilihang pinansiyal. Kabilang sa naturang pamilllihan ang mga bangko, kooperatiba, insurance company, pawnshop, at stock market. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala sa pagtagal ng panahon, hindi lamang pagtubo ang iniisip ng bahay-kalakal. Ninanais din nitong mapalawak ang negosyo sa iba't ibang panig ng bansa. Maaaring hindi sapat ang puhunan nito sa pagpapalawak ng negosyo. Ngunit maaaring patuloy namang gaganda ang negosyo nito kung lalawak ang sakop ng produksiyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, maaaring manghiram ang bahay-kalakal ng karagdagang pinansiyal na kapital. Ito ang gagamitin na puhunan sa nasabing plano ng produksiyon. Hihiram ang bahay-kalakal sa sambahayan sa pamamagitan ng pamilihang pinansiyal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghiram ng bahay-kalakal ay may kapalit na kabayaran. Babayaran nito ng interes ang hiniram na puhunan. Sinisingil ang bahay-kalakal dahil may kapakinabangan itong matatamo sa paghiram ng puhunan. Ito ay ang pagtaas ng kita kapag lumawak na ang negosyo nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang isang bahagi ng interes na binabayaran ng bahay-kalakal ay magiging kabayaran sa sambahayan. Kumikita ng interes ang sambahayan mula sa pag-iimpok. Ito ay dahil nagagamit ang inilagak nitong ipon bilang puhunan ng mga bahay-kalakal. Para sa sambahayan, ang interes ay kita. Para sa bahay-kalakal, ito ay mahalagang gastusin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-iimpok at pamumuhunan ay hindi orihinal na mga gawaing pang-ekonomiya. Ang mga ito ay nagaganap dahil nagkakaroon ng pagpaplano para sa hinaharap ang mga naturang aktor. Kung walang pagpaplano sa hinaharap ang mga aktor, walang pagiimpok at pamumuhunan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ikatlong modelo, ang kita ng pambansang ekonomiya ay maitatakda ng kabuuang gastusin ng sambahayan at bahay-kalakal. Kasama na rito ang gastusin sa pamumuhunan ng bahay-kalakal. Ang isa naman ay sa pamamagitan ng kabuuang kita ng sambahayan at bahay-kalakal. Kabilang dito ang kita ng sambahayan sa pagiimpok. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglago ng pambansang ekonomiya ay nakabatay sa pagtaas ng produksiyon. Mahalagang punto rin sa ikatlong modelo ang mga nabanggit sa ikalawang modelo. Ngunit may mga karagdagang dala ang pagsulpot ng mga gawaing pag-iimpok at pamumuhunan. Ang paglago ng ekonomiya ay nakabatay rin sa paglaki ng pamumuhunan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maging matatag ang ekonomiya, kailangang may sapat na ipon ang sambahayan. Kailangan din na may sapat na dami ng bahay-kalakal na handang mamuhunan. Inaasahan na sa pamumuhunan ng bahay-kalakal, tataas ang produksiyon ng mga kapital na produkto. Inaasahan na darami rin ang mabubuksang trabaho para sa paggawa.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ikaapat na Modelo - Sambahayan, Bahay-</font></span><p style="margin-left:30px; margin-right:30px; margin-top:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;Kalakal, Pamilihang Pinansiyal, at Pamahalaan</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ikaapat na modelo ay ang modelo ng ekonomiya kung saan ang pamahalaan ay lumalahok sa sistema ng pamilihan. Maaaring maliit at mabagal ang gampanin ng pamahalaan dito. Maaari namang malaki rin at aktibo ang pamahalaan dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ang unang gampanin ang pagbabatayan, ang pamahalaan ay kabilang sa politikal na sektor. Labas ang pamahalaan sa usapin ng pamilihan. Ngunit kung sa ikaapat na modelo ang pagbabatayan, papasok ang pamahalaan bilang ikatlong sektor. Ang naunang dalawang sektor ay ang sambahayan at ang bahay-kalakal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod sa pag-iimpok at pamumuhunan, ang pagbabayad ng buwis ay nagiging karagdagang gawain sa ekonomiya.&nbsp; Ang pagbabayad ng buwis ay takdang gawain ng sambahayan at bahay-kalakal sa isang pamilihan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumisingil ng buwis ang pamahalaan upang kumita. Ang kita mula sa buwis ay tinatawag na public revenue. Ito ang ginagamit ng pamahalaan upang makalikha ng pampublikong paglilingkod. Ang mga pampublikong paglilingkod ay nauuri sa pangangailangan ng sambahayan at ng bahay-kalakal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ikaapat na modelo, ang kita ng pambansang ekonomiya ay maitatakda ng kabuuang gastusin ng sambahayan, bahay-kalakal, at pamahalaan. Maitatakda rin ang pambansang kita sa pamamagitan ng kabuuang kita ng sambahayan, bahaykalakal, at pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglago ng pambansang ekonomiya ay may tatlong pinagbabatayan: 1) ang pagtaas ng produksiyon, 2) ang produktibidad ng pamumuhunan, at 3) ang produktibidad ng mga gawain ng pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maging matatag ang ekonomiya, mahalagang makalikha ng positibong motibasyon ang mga gawain ng pamahalaan. Mahalagang maihatid ang mga pampublikong paglilingkod na ipinangakong isasakatuparan sa pagsingil ng buwis. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hangad ng bawat sektor na makita ang kinahinatnan ng kanilang pagbabayad ng buwis. Sa pagsingil ng buwis, mahalagang hindi mabawasan ang produktibidad ng<br>
																							bawat sektor. Hindi maiiwasan na magtaas sa pagsingil ng buwis. Ngunit mahalaga na hindi makaramdam ng paghihirap ang mga sektor sa pagtataguyod ng mga pangangailangan at kagustuhan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aspekto ng gastusin ng pamahalaan, mahalagang mapag-ibayo ang mga kaalaman at kakayahan ng sambahayan at bahay-kalakal. Ang mga pampublikong paglilingkod ay dapat maging produktibo. Hindi dapat maging palaasa ang mga tao sa tulong na ibibigay ng pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi rin dapat makipagkompetensiya ang pamahalaan sa pamumuhunan ng pribadong bahay-kalakal. Sa oras na maganap ito, marami ang magtatanggal ng puhunan sa bansa.&nbsp; </font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Ikalimang Modelo - Sambahayan, </font></span>
																							<p style="margin-left:30px; margin-right:30px; margin-top:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Bahay-Kalakal, Pamilihang Pinansiyal,</font></span><p style="margin-left:30px; margin-right:30px; margin-top:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan, at Kalakalang Panlabas</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa naunang apat na modelo, ang pambansang ekonomiya ay sarado. Ang saradong ekonomiya ay hindi nakikipag-ugnayan sa mga dayuhang ekonomiya. Ang tuon lamang ng mga naunang talakayan ay ang panloob na takbo ng ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang perspektiba sa saradong pambansang ekonomiya ay domestik. Iba pang usapin kapag ang pambansang ekonomiya ay bukas. May kalakalang panlabas ang bukas na ekonomiya. Ang kalakalang panlabas ay ang pakikipagpalitan ng produkto at salik ng pambansang ekonomiya sa mga dayuhang ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga sambahayan at bahay-kalakal ang dayuhang ekonomiya. Pareho rin sila na may pinagkukunang-yaman. Maaaring magkaiba ang kaanyuan at dami ng mga ito. Maaaring kailangan nila ang ilan sa mga ito bilang salik ng produksiyon. Ang pangangailangan sa pinagkukunang-yaman ay isang basehan sa pakikipagkalakalan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga pinagkukunang-yaman na ginagamit bilang sangkap ng produksiyon na kailangan pang angkatin sa ibang bansa. Lumilikha ng produkto mula sa pinagkukunang-yaman ang pambansang ekonomiya. Gayundin ang dayuhang ekonomiya. Maaaring magkapareho ang kanilang produkto. Maaari rin namang magkaiba. Nakikipagpalitan ang dalawang ekonomiya ng produkto sa isa't isa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bahay kalakal ay nagluluwas (export) ng mga produkto sa panlabas na sektor samantalang ang sambahayan ay nag-aangkat (import) mula rito.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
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