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
<title>Ang Sektor ng Paglilingkod - Araling Panlipunan sa KPluz.com</title>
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
										Ang Sektor ng Paglilingkod</font></span></p>
										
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
														<b>Panimula</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabing ang kaunlarang pang-ekonomiya ay nasasalamin sa paglawak at
																							pag-unlad ng kakayahan ng mga kasapi sa lipunan na lumilikha ng iba't ibang kalakal
																							at paglilingkod na tumutugon sa mga pangangailangan ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagdami ng kalakal at
																							paglilingkod sa lipunan ay hudyat na ang mga tao ay makalilikha ng produktong hindi
																							lamang para sa pangkasalukuyang gamit bagkus ay para na rin sa hinaharap.
																							Kaalinsabay ng kaunlarang pang-ekonomiya ay ang karagdagang
																							pangangailangan para sa mga taong nasa sektor ng paglilingkod.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang sektor
																							na nagbibigay-paglilingkod sa pamahalaan, transportasyon, komunikasyon, media, pangangalakal,
																							pananalapi, at turismo. Ito rin ang sektor na
																							umaalalay sa buong yugto ng produksiyon, distribusyon, kalakalan, at pagkonsumo ng
																							mga produkto sa loob o labas ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala rin ito bilang tersarya o ikatlong sektor
																							ng ekonomiya matapos ang agrikultura at industriya.&nbsp; Gayunpaman, kailangang pansinin na mas malaki na ang naiaambag ng sektor ng paglilingkod sa GDP ng Pilipinas kaysa sa agrikultura at industriya. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ekonomiya ng isang bansa, hindi lamang mga produkto tulad ng mga
																							damit, kasangkapan, gamot, at pagkain ang pinagkakagastusan at kinokonsumo ng
																							mga mamamayan. May mga pangangangailangan din sila bukod sa mga produktong
																							agrikultural at industriyal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sektor ng paglilingkod ay binubuo ng sub-sektor sa
																							pananalapi, insurance, komersiyo, real estate, kalakalang pakyawan at pagtitingi,
																							transportasyon, pag-iimbak, komunikasyon, at mga paglilingkod na pampamayanan,<br>
																							panlipunan, at personal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga sektor na nabanggit ay may mahalagang papel
																							sa kabuuang ekonomiya ng bansa. Importante ang sektor ng kalakalan ng pagtitingi
																							(retail) at pamamakyaw (wholesale) upang tiyaking makararating sa mga mamimili ang
																							mga produkto mula sa sakahan o pagawaan. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki rin ang naiaambag ng sektor ng
																							paglilingkod sa GDP ng Pilipinas. Kapansin-pansin din ang patuloy na pagtaas ng
																							porsiyento ng paglago ng sektor ng paglilingkod sa Pilipinas na nagkaroon lamang ng
																							bahagyang pagbaba noong 2001.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa datos ng World Bank noong 2014, 11.5% lamang ng GDP ng Pilipinas ang mula sa agrikultura habang 31% naman ang naiambag ng inudustriya. Ang sektor ng paglilingkod ay nag-ambag ng 57.5% ng ating GDP.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga kilalang nakatutulong sa ekonomiya ngayon ay ang paglakas ng
																							business process outsourcing lalo na ang call center companies na nagkakaloob ng
																							trabaho sa maraming Pilipino. Sa pangkalahatan, ang paglilingkod ay ang pagbibigay
																							ng paglilingkod sa halip na bumuo ng produkto.</font></td>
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
														<b>Mga Sekondaryang 
														Sektor</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>ng&nbsp; Paglilingkod</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sektor ng paglilingkod ay nahahati sa mga sumusunod na sekondaryang sektor: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Transportasyon, Komunikasyon, at mga Imbakan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binubuo ito ng mga
																							paglilingkod na nagmumula sa pagbibigay ng publikong sakayan, mga
																							paglilingkod ng telepono, at mga pinapaupahang bodega.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Kalakalan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binubuo ito ng mga gawaing may kaugnayan sa pagpapalitan ng iba't-ibang
																							produkto at serbisyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Pananalapi</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang dito ang mga paglilingkod na ibinibigay ng iba't ibang
																							institusyong pampinansiyal tulad ng mga bangko, bahay-sanglaan, remittance
																							agency, foreign exchange dealers at iba pa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Paupahang Bahay at Real Estate</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang dito ang pagpapaupa ng mga paupahang tahanan tulad ng mga apartment at pagbuo ng mga subdibisyon, town house, at condominium.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5. Paglilingkod na Pampribado</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng mga paglilingkod na nagmumula sa
																							pribadong sektor ay kabilang dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">6. Paglilingkod na Pampubliko </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng paglilingkod na ipinagkakaloob ng
																							pamahalaan ay kabilang dito.</font></td>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang mga Manggagawang 
														Pilipino</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa Sektor ng 
														Paglilingkod</font></b></p>
																									</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga manggagawang Pilipino na kabilang sa sektor ng paglilingkod ay
																							hindi pahuhuli sa nasabing larangan. Taglay nila ang mataas na antas na katangian
																							ng isang mahusay na tagapaglingkod. Sila ay masipag, malikhain, matiyaga, at
																							nakatutulong nang malaki upang umangat sa larangang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa akdang 'A Moral
																							Recovery Program: Building a People-Building a Nation' ni Patricia Licuanan, inilahad
																							na ang pagiging malikhain, at mapamaraan ng mga Pilipino ay naipakikita sa kanilang
																							kakayahang iangkop ang kanilang pamumuhay saan mang panig ng mundo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bukod
																							pa rito, ang kanilang pagiging bukas at handa sa pagkatuto sa iba't ibang kasanayan
																							ang isa pa sa mga katangian ng mga Pilipino na labis na hinahangaan, hindi lamang
																							dito sa loob ng bansa kundi lalo't higit pa sa ibang panig ng mundo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang matinding pagmamahal ng mga Pilipino sa kanilang pamilya kung saan
																							kabilang hindi lamang ang kanilang mga anak at asawa kundi maging sa kanilang
																							mga lolo, lola, tiyuhin, tiyahin, pinsan, at mga pamangkin ang nagtutulak sa kanilang
																							harapin ang anumang pagsubok alang-alang sa kanila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagmamalasakit ng mga
																							manggagawang Pilipino sa kanilang pamilya ang nagtutulak sa kanila na pumunta
																							sa ibang bansa upang doon magtrabaho. Sa katunayan, ayon sa pinakahuling datos
																							ng National Statistical Coordination Board (NSCB) mahigit 2.04 milyong Overseas
																							Filipino Workers (OFWs) o tinatayang 2% ng kabuuang populasyon ng Pilipinas ang
																							umalis ng bansa noong taong 2010 para magtrabaho.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami nang parangal ang inani ng maraming Pilipino sa iba't ibang panig ng
																							daigdig na kumilala sa kanilang kahusayan sa larangan ng caregiving, bartending,
																							entertainment, healthcare, at pati ang pamamahala sa tahanan bilang kasambahay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lamang ang mga Pilipino sa pag-unawa at pagsasalita ng wikang Ingles kompara sa
																							ibang mga nasyonalidad kaya naman mas tinatangkilik ng mga banyagang employer
																							ang mga Pilipino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa katunayan, nangingibabaw ang Pilipinas pagdating sa business
																							process outsourcing (BPO). Ang mataas na antas ng kasanayan at kasipagan ng mga
																							Pilipino ang nagbibigay-daan sa de kalidad na paggawa na siya namang gustonggusto
																							ng mga mamumuhunan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ring Pilipino ay may mataas na pinag-aralan at bihasa sa paggamit
																							ng mga makabagong teknolohiya. Sila ay computer literate at bihasa sa iba't ibang
																							larangan ng pagbibigay ng paglilingkod na nagpapatunay ng kanilang kahandaang
																							makipagsabayan sa pandaigdigang larangan ng paglilingkod.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Katarungang Panlipunan 
														at mga</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Karapatang Pantao sa 
														Paggawa</font></b></p>
																									</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat magkaloob ang Estado ng lubos na proteksyon sa paggawa, sa lokal
																							at sa ibayong dagat, organisado at di organisado, at dapat itaguyod ang puspusang
																							employment at pantay na mga pagkakataon sa trabaho/empleyo para sa lahat.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat nitong garantiyahan ang mga karapatan ng lahat ng mga manggagawa
																							sa pagtatatag ng sariling organisasyon, sama-samang pakikipagkasundo at
																							negosasyon, mapayapa at magkakaugnay na pagkilos, kasama ang karapatang
																							magwelga nang naaayon sa batas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat na may karapatan sila sa katatagan sa trabaho, sa makataong mga kalagayan sa trabaho, at sa sahod na sapat ikabuhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat din silang lumahok sa mga proseso
																							ng pagbabalangkas ng patakaran at desisyon na
																							may kinalaman sa kanilang mga karapatan at
																							benepisyo ayon sa maaaring itadhana ng batas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat itaguyod ng Estado ang
																							prinsipyong hatiang pananagutan ng mga
																							manggagawa at mga employer at ang
																							preperensiyal na paggamit ng boluntaryong mga
																							pamamaraan ng pagsasaayos sa mga hidwaan,
																							kabilang ang konsilyasyon, at dapat ipatupad
																							ang pagtalima rito ng isa't isa upang maisulong
																							ang katiwasayang industriyal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dapat regulahin ng Estado ang ugnayan ng mga manggagawa at mga
																							employer, dahil sa pagkilala sa karapatan ng paggawa sa karampatang bahagi nito sa
																							mga bunga ng produksiyon at sa karapatan ng mga negosyo sa makatwirang tubo sa
																							mga pamumuhunan, at sa paglawak at paglago</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, isa sa pinakamabigat na suliranin ng mga manggagawang Pilipino
																							sa sektor na ito kagaya ng ibang sektor ay ang lumalalang kontraktuwalisasyon sa
																							paghahanapbuhay. Isa itong patakaran kung saan ang isang manggagawa ay nakatali
																							sa kontrata na mayroon siyang trabaho sa loob ng 5 buwan lamang. Nagbunsod ito
																							ng kawalan ng seguridad sa trabaho at pagkait sa mga benepisyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay dulot na
																							rin ng pabago-bagong polisiya ng pamahalaan ukol sa paggawa, pagpayag sa mga
																							kompanya na gamitin ito bilang iskema sa pagtanggap ng mga empleyado at pagabuso
																							sa probisyon ng 'labor-only contracting' na pinagtibay sa Artikulo 106 ng Atas<br>
																							ng Pangulo Blg. 442 o Kodigo sa Paggawa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Karapatan ng mga Manggagawa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa 'International Labor Organization'
																							(ILO) ang pinakamahalagang karapatan ng manggagawa ay ang sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang mga manggagawa ay may karapatang sumali sa mga unyon nang
																							malaya mula sa paghihimasok ng pamahalaan at tagapangasiwa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang mga manggagawa ay may karapatang makipagkasundo bilang
																							bahagi ng grupo sa halip na mag-isa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Bawal ang lahat ng mga anyo ng sapilitang trabaho, lalo na ang mga mapang-aliping
																							trabaho at mga trabahong pangkulungan. Dagdag pa rito, bawal ang trabaho
																							bunga ng pamimilit o 'duress'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Bawal ang mabibigat na anyo ng trabahong pangkabataan.
																							Samakatuwid mayroong 'minimum' na edad at mga kalagayang pantrabaho
																							para sa mga kabataan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Bawal ang lahat ng mga anyo ng diskrimasyon sa trabaho: pantay na
																							suweldo para sa parehong trabaho.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Ang mga kalagayan ng pagtatrabaho ay dapat ligtas at walang panganib para sa mga manggagawa. Pati kapaligiran at oras ng pagtatrabaho ay
																							dapat walang panganib at ligtas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Ang suweldo ng manggagawa ay sapat at karapat-dapat para sa
																							makataong pamumuhay.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagpapaunlad ng Sektor</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Paglilingkod</font></b></p>
																									</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan ay bumuo ng Philippine
																							Development Plan 2011-2016 bilang pagpapalakas sa ekonomiya ng bansa. Sa
																							nasabing plano, ang sumusunod na aspekto ay tututukan: 1) mas maayos at akmang
																							kondisyon sa pagnenegosyo, 2) mataas na produktibidad at maayos na paggawa, at 3) mas mabuting kalagayan para sa mga mamimili.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang nasabing plano ng pamahalaan ay isang pagsisikap upang mapaunlad
																							ang sektor ng industriya. Malinaw ang layuning nakasaad sa nasabing plano. Subalit
																							tulad sa mga nakaraang panahon, ang katatagang maipatupad ang mga plano ang
																							pinakamalaki pa ring balakid upang masiguro ang pangmatagalang benepisyo mula
																							rito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa direksyon ng pamahalaan ay pagsasaayos ng ilang mga polisiya upang
																							masigurong ang mga ito ay magpapatatag ng industriya. Inaasahan ding ang mga
																							pagbabagong ito ay magbibigay ng isang maayos at kaaya-ayang kondisyon sa
																							pagnenegosyo para sa lokal at dayuhang mamumuhunan. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga pagbabago sa mga patakarang inaasahang maipapatupad ay ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pagsusog (amendments) sa Executive Order (EO) No. 226 o ang Omnibus
																							Investment Code of 1987 upang mapalakas ang pagtataguyod sa pamumuhunan
																							at paglinang ng mga bagong industriya ng Board of Investment (BOI)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagpapatibay sa anti-trust/competition law upang malabanan ang mga gawaing
																							hindi patas pagdating sa kalakalan, maiwasan ang kartel at monopolyo, at
																							maparusahan ang mga opisyal ng mga kompanyang hindi sumusunod sa
																							patas na pagnenegosyo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pagsusog sa Tariff and Customs Code ng Pilipinas bilang suporta
																							sa patas na pakikipagkalakan at pagpigil sa patuloy na paglaganap ng
																							smuggling sa bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Pagsusog sa Local Government Code upang masiguro na ang kapaligiran sa
																							bansa ay magiging kaaya-aya sa pagnenegosyo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Reporma sa buwis bilang insentibo sa pribadong sektor kaugnay sa kanilang
																							mga R and D na isinasagawa batay sa RA 8424</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Pagsusog sa Intellectual Property Code bilang proteksiyon sa mga sariling likha ng mga negosyante </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Pagsusog sa Barangay Micro Business Enterprises (BMBEs) Act bilang
																							suporta sa pagpapalawig at pagpapalakas sa mga maliliit na negosyo</font></td>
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