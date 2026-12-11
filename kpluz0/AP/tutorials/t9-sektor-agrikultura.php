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
<title>Ang Sektor ng Agrikultura - Araling Panlipunan sa KPluz.com</title>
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
										Ang Sektor ng Agrikultura</font></span></p>
										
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Humigit kumulang na 7,100 isla ang bumubuo sa Pilipinas. Dahil sa lawak at dami ng mga lupain, napabilang ang Pilipinas sa mga bansang agrikultural dahil malaking bahagi nito ang ginagamit sa mga gawaing pang-agrikultura. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa katunayan, malaking bilang ng mga mamamayan ang nasa sektor na ito ng ekonomiya. Noong taong 2010, nasa mahigit 12 milyong Pilipinong manggagawa ang kabilang dito, pangalawa sa sektor ng paglilingkod na nakapagbibigay ng hanapbuhay sa mga Pilipino.<br>
																							<br>
																							Malaking bahagi ng ekonomiya ay nakadepende sa sektor ng agrikultura. Sinasabing ito ang nagtataguyod sa malaking bahagdan ng ekonomiya dahil ang lahat ng sektor ay umaasa sa agrikultura upang matugunan ang pangangailangan sa pagkain at mga hilaw na sangkap na kailangan sa produksiyon.</font></td>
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
														<b>ng Agrikultura</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sektor ng agrikultura ay nahahati sa apat na sekondaryang sektor: paghahalaman, paghahayupan, pangingisda, at paggugubat.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paghahalaman</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming mga pangunahing pananim ang bansa tulad ng palay, mais, niyog, tubo, saging, pinya, kape, mangga, tabako, at abaka. Ang mga pananim na ito ay karaniwang kinokonsumo sa loob at labas ng bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa 'National Statistical Coordination Board' (NSCB), tinatayang umabot ang kabuuang kita ng sekondaryang sektor na ito sa Php797.731 bilyon noong 2012. Ito ay nagmula sa mga produktong palay, mais, at iba pang pangunahing pananim ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama rin dito ang produksiyon ng gulay, halamanggubat, at halamang mayaman sa hibla (fiber). Gayundin ang mani, kamoteng kahoy, kamote, bawang, sibuyas, kamatis, repolyo, talong, at kalamansi.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paghahayupan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghahayupan naman ay binubuo ng pag-aalaga ng<br>
																							kalabaw, baka, kambing, baboy, manok, pato at iba pa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghahayupan ay nakatutulong sa pag-supply ng ating mga pangangailangan sa karne at iba pang pagkain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paghahayupan ay gawaing pangkabuhayang kinabibilangan ng ating mga tagapag-alaga ng hayop. Mayroon ding mga pribadong korporasyon na nasa ganitong hanapbuhay.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangingisda </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuturing ang Pilipinas bilang isa sa mga pinakamalaking tagatustos ng isda sa buong mundo. Isa sa pinakamalalaking daungan ng mga huling isda ay matatagpuan sa ating bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang pangingisda ay nauuri sa tatlo:&nbsp; komersiyal, munisipal at aquaculture. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Komersyal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">komersyal na pangingisda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa uri ng pangingisdang gumagamit ng mga bangka na may kapasidad na hihigit sa tatlong tonelada para sa mga gawaing pangkalakalan o pagnenegosyo. Sakop ng operasyon ay 15 kilometro sa labas ng nasasakupan ng pamahalaang bayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Munisipal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">munisipal na pangingisda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagaganap sa loob ng 15 kilometro sakop ng munisipyo at gumagamit ng bangka na may kapasidad na tatlong tonelada o mas mababa pa na hindi nangangailangan na gumamit ng mga fishing vessel. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Aquaculture</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangisdang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'aquaculture'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay tumutukoy sa pag-aalaga at paglinang ng mga isda at iba pang uri nito mula sa iba’t ibang uri ng tubig pangisdaan - fresh (tabang), brackish (maalat-alat) at marine (maalat) (BOI, 2011).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga ito, ang aquaculture ang pinakamalaki ang naitala sa kabuuang produksiyon ng pangisdaan na umabot sa Php92,289.9 bilyon noong 2012. Kasunod nito ang pangisdaang munisipal na may Php79,527.4 bilyon at komersyal na may Php65,894.2 bilyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bahagi din ng gawaing pangingisda ay ang panghuhuli ng hipon, sugpo, at pag-aalaga ng mga damong dagat na ginagamit sa paggawa ng gulaman.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paggugubat</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paggugubat ay isang pangunahing pang-ekonomikong gawain sa sektor ng agrikultura. Patuloy na nililinang ang ating mga kagubatan bagamat tayo ay nahaharap sa suliranin ng pagkaubos ng mga yaman nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga itong pinagkukunan ng plywood, tabla, troso, at veneer. Bukod sa mga nabanggit na produkto, pinagkakakitaan din ang rattan, nipa, anahaw, kawayan,<br>
																							pulot-pukyutan at dagta ng almaciga.</font></td>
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
														Kahalagahan ng 
														Agrikultura</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-unlad ng isang bansa ay nakabatay sa laki at taas ng kita ng mga sektor ng ekonomiya. Mahalagang mapagtuunan ng pansin ng pamahalaan ang lahat ng sektor, partikular ang agrikultura sapagkat dito nagmumula ang mga pagkain na tumutugon sa pangangailangan ng mamamayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, ang agrikulura ay nararapat na bigyang-pansin upang mapalakas at maging katuwang ng pamahalaan sa pagkakamit ng kaunlaran. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kahalagahan ng agrikultura ay ipinapakita ng mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Ang agrikultura ang pangunahing pinagmumulan ng pagkain</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lupain ng Pilipinas ay akma na tamnan ng mga produktong tulad ng palay, mais, tubo, patatas, at iba pa. Mayroon ding inaaning mga prutas tulad ng mangga, pinya, kopra, at saging. Mainam din ang temperatura dito bilang lokasyon sa pag aalaga ng mga hayop na ginagamit sa mga pang-araw-araw na pangangailangan ng mga tao. Mayroon ding sapat na mapagkukunan ng mga pagkaing mula sa katubigan. Ang agrikultura ay isang napakahalagang sektor sa bansa dahil ito ang pinagmumulan ng mga pagkain ng mamamayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Ang agrikultura ang pinagkukunan ng materyal para makabuo ng bagong produkto.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagmumula sa sektor na ito ang mga hilaw na sangkap mula sa kagubatan, kabukiran, at karagatan na maaaring gamitin sa produksiyon. Halimbawa, ang puno na pinagmumulan ng goma ay gamit para sa paggawa ng gulong; bulak at halamang mayaman sa hibla para sa tela at sinulid; kahoy para sa mga muwebles; at dahon at ugat para sa pagkain, kemikal, o gamot.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Ang agrikultura ang pinagkukunan ng kitang panlabas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang mahalagang pinagkukunan ng dolyar ng Pilipinas ay mula sa mga produktong agrikultural na naibebenta sa pandaigdigang pamilihan. Kabilang sa mga iniluluwas ng bansa na pinagmumulan ng kitang dolyar ang kopra, hipon, prutas, abaka, at iba pang mga hilaw na sangkap na ginagamit sa pagbuo ng iba’t ibang produkto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Ang agrikultura ang pangunahing nagbibigay ng trabaho sa mga Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa National Statistics Office (NSO) para sa taong 2012, 32% ng mga Pilipinong may trabaho ay nabibilang sa sektor ng agrikultura. Karaniwan silang nagtatrabaho bilang mga magsasaka, mangingisda, minero, o tagapagalaga sa paghahayupan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5. Ang agrikultura ang pinagkukunan ng sobrang manggagawa para sa industriya at paglilingkod.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa patuloy na pagunlad ng teknolohiya na ginagamit sa agrikultura at ang patuloy na pagliit ng lupa para sa pagtatanim dahil sa paglaki ng populasyon, ang mga sobrang manggagawa ay pinakikinabangan ng sektor ng industriya at paglilingkod batay sa laki ng demand sa mga ito.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sektor ng agrikultura ay isang mahalagang tagapagtaguyod ng ekonomiya ng bansa. Katuwang ito ng pamahalaan sa pagpapalakas at pagtugon sa mga pangunahing pangangailangan ng mamamayan mula sa mga pagkain hanggang sa mga sangkap ng produksiyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kasiguraduhang sapat ang kalakasang pisikal at kasaganaan sa bawat tahanan ay maaaring may positibong epekto sa isang bansa. Samantala, kung hihigit sa pangangailangan ng bayan ang magagawa, maaari itong maging mga produkto na ikakalakal sa labas ng bansa. Sa gayon, ang sektor ay magiging isang matibay na sandigan ng bayan upang makamit ang inaasam nitong kaunlaran.</font></td>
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
														Mga Suliranin sa Sektor</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Agrikultura</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang kontribusyon ng agrikultura sa ating pambansang ekonomiya. Para sa taong 2012, ang 11% ng kabuuang kita ng ekonomiya ay nagmula sa sektor na ito. Sa pangkalahatan, ang naging kontribusyon ng agrikultura sa kita ng bansa sa iba’t ibang panahon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayumpaman, kapuna-puna rin ang mabagal na pag-unlad ng agrikultura kung ikukumpara sa sektor ng paglilingkod. Ito ay dahil sa iba't ibang suliraning kinakaharap nito.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Suliranin sa Pagsasaka</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Pagliit ng lupang pansakahan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang patuloy na paglaki ng populasyon, paglawak ng panirahan, komersiyo, at industriya ay nagdudulot ng pagliit ng mga takdang lupain para sa pagsasaka. Dahil dito, kinakailangang mapalakas ang pagiging produktibo ng mga natitirang lupain sa agrikultura upang makaagapay sa patuloy na paglobo ng populasyon ng bansa na umabot na sa 100 milyon noong 2014 pa lamang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaakibat ng suliraning ito ang conversion o pagpapalit ng mga kagubatan at kabundukan upang maging pansakahan na nagiging dahilan sa pagkasira ng natural na tahanan (natural habitat) ng mga hayop at halaman (Adler, 2002). Ang ganitong sistema ay nakapagdudulot<br>
																							ng higit pang mga suliranin kung hindi magkakaisa ang mamamayan at pamahalaan na mapabuti ang kalagayan ng ating kapaligiran.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Paggamit ng teknolohiya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kakayahang mapataas ang produksiyon ng lupa ay higit na makakamit sa pamamagitan ng paggamit ng teknolohiya. Ang makabagong kaalaman sa paggamit ng mga pataba, pamuksa ng peste, at makabagong teknolohiya sa pagtatanim ay magiging kapaki-pakinabang lalo sa hamon ng lumalaking populasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon kay Cielito Habito (2005), ang kakulangan ng pamahalaan na bumalangkas ng isang polisiya na magbibigay-daan sa kapaligirang angkop sa pagpapalakas ng ating agrikultura ang isa sa mga kahinaang dapat matugunan. Dahil dito, ang pagpapatatag sa antas ng teknolohiya sa sektor ng agrikultura ay nangangailangan ng agarang atensiyon ng pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Kakulangan ng mga pasilidad at imprastruktura sa kabukiran</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa rin sa mga dapat na mabigyan ng atensiyon ay ang kakulangan sa mga imprastrukturang magagamit ng ating mga magsasaka. Isa ito sa mga nakita nina Dy (2005), at Habito at Bautista (2005) batay sa isinulat nina Habito at Briones (2005) na kinakailangang matugunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Batas Republika 8435 (Agriculture and Fisheries Modernization Act of 1997) ay naghahangad ng modernisasyon sa maraming aspekto ng sektor upang masiguro ang pagpapaunlad dito. Inaasahang sa wastong pagpapatupad ay matutugunan ang ilang suliranin sa irigasyon, farm-to-market-road, at iba pa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Kakulangan ng suporta mula sa iba pang sektor</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagtutulungan sa loob at labas ng sektor ay magtutulak upang higit na maging matatag ang agrikultura. Ayon sa Batas Republika 8435, ang pagtutulungan ng iba’t ibang ahensiya ng pamahalaan ay binigyang-diin bilang suporta sa implementasyon ng modernisasyon sa agrikultura.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsusulong sa batas na ito ay isang pagkilala sa napakaraming pangangailangang maaaring hindi kayanin ng departamento nang mag-isa. Ang suliranin sa irigasyon, enerhiya, komunikasyon, impormasyon, at edukasyon ay mga tungkulin na maibibigay ng mga ahensyang ang pangunahing responsibilidad ay tungkol sa mga nabanggit.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">5. Pagbibigay-prayoridad sa sektor ng industriya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga nagpahina sa kalagayan ng agrikultura ayon kina Habito at Briones (2005) ay ang naging prayoridad ng pamahalaan sa pagbibigay ng proteksiyon sa mga favored import sa pandaigdigang pamilihan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kawalan at pagbibigay ng bigat sa industriya ang nagpahina sa agrikultura. Mas binibigyan ng pamahalaan ng maraming proteksiyon at pangangalaga ang industriya. Dahil dito, nawawalan ng mga manggagawa at mamumuhunan sa sektor ng agrikultura. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">6. Pagdagsa ng mga dayuhang kalakal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang malaking kompetisyon ang kasalukuyang hinaharap ng bansa dulot ng pagdagsa ng mga dayuhang kalakal. Maraming magsasaka ang nahihirapang makipaglaban sa presyo ng mga murang produkto mula sa ibang bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bunga ito ng pagpasok ng pamahalaan sa World Trade Organization (WTO) kung saan madaling makapasok ang mga produktong mula sa mga miyembro nito. Dahil dito, maraming magsasaka ang naapektuhan, huminto, at sa kalaunan ay ipinagbili na lamang ang kanilang mga lupa upang maging bahagi ng mga subdibisyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">7. Climate Change</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang patuloy na epekto ng Climate Change ay lubhang nakaaapekto sa bansa tulad ng pagdating ng bagyong Yolanda na may pambihirang lakas noong 2013. Milyon - milyong piso ang halaga ng mga nasirang kabuhayan at personal na mga gamit. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Suliranin sa Pangisdaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Mapanirang operasyon ng malalaking komersiyal na mangingisda</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa aklat nina Balitao et al (2012), ang malalaki at komersiyal na barko na ginagamit sa paghuli ng mga isda ay nakaaapekto at nakasisira sa mga korales. Bunga ito ng pamamaraang thrawl fishing na kung saan ang mga mangingisda ay gumagamit ng malalaking lambat na may pabigat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay hinihila upang mahuli ang lahat ng isdang madaanan, maliit man o malaki. Dahil dito, pati ang mga korales na nagsisilbing itlugan at bahay ng<br>
																							mga isda ay nasisira. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Epekto ng polusyon sa pangisdaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binanggit din sa aklat nina Balitao et al (2012) ang patuloy na pagkasira ng Laguna de Bay at Manila Bay dahil sa mga polusyon na nagmumula sa mga tahanan, agrikultura, at industriya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga dumi ng tao, mga kemikal na sangkap sa mga abono o pataba na gamit sa<br>
																							pagtatanim, at mga kemikal na mula sa mga pabrika ay pumapatay sa mga anyong-tubig ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa polusyon, ang mga yamang-tubig ay naaapektuhan at maaaring makaapekto rin sa mga mamamayan sa pagdating ng panahon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Lumalaking populasyon sa bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang patuloy na pagtaas sa bilang ng mga mamamayang Pilipino ay nagdudulot ng mataas na pressure sa yamang tubig ng bansa at sa lahat ng yamang-likas, sa kabuuan. Kung hindi magkakaroon ng patuloy na pag-unlad, halimbawa sa teknolohiya, mahihirapang makaagapay ang bansa sa lumalaking pangangailangan ng mamamayan dulot ng pagdami ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung magkagayon, maaaring maganap ang sapantaha ni Thomas Malthus na ang patuloy na paglaki ng populasyon ay maaaring magdulot ng kahirapan na sa kalaunan ay kakulangan sa pagkain. Dahil habang lumalaki ang bilang ng populasyon, unti-unti rin ang pagbaba sa bilang ng mga yamang-dagat at lahat ng likas na yaman dahil sa dami ng kumokonsumo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Kahirapan sa hanay ng mga mangingisda</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga magsasaka at mangingisda ay isa sa may pinakamababang sahod na natatanggap. Dahil dito, sila ay nabibilang sa mga pangkat na hikahos sa buhay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon kay Jose Ramon Albert (2013), &quot;hindi katakataka<br>
																							na sa lahat ng sektor, ang mga mangingisda (41.4%) at magsasaka (36.7%) ang may pinakamataas na poverty incidence noong 2009. Ito ay kapansin-pansin na mas mataas nang bahagya sa kabuuang populasyon ng mahihirap sa ating bansa (26.5%).&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mababang kita sa uri na ito ng hanapbuhay ay hindi naghihikayat sa mga batang miyembro ng kanilang pamilya na manatili sa sektor. Dahil dito, karaniwan ng makikita ang kanilang pagpunta sa mga kalunsuran upang makipagsapalaran.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Suliranin sa Paggugubat</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mabilis na pagkaubos ng mga likas na yaman lalo na ng kagubatan ang pangunahinh suliranin sa sektor ng paggugubat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malawakan ang paggamit sa ating mga likas na yaman. Mabilis na nauubos ito dahil sa mga pangangailangan sa mga hilaw na sangkap sa produksiyon tulad ng mga troso at mineral.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, nababawasan ang suplay ng mga hilaw na sangkap na ginagamit ng mga industriya. Sa pagkawala ng mga kagubatan, nawawalan ng tirahan ang mga hayop kaya hindi sila makapagparami.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagiging sanhi rin ito ng pagbaha na sumisira sa libo-libong ektaryang pananim taon-taon. Naapektuhan din ng pagkaubos ng mga watershed ang suplay ng tubig na ginagamit sa irigasyon ng mga sakahan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkaubos ng kagubatan ay nagdudulot din ng pagguho ng lupa. Dahil sa kawalan ng mga puno, natatangay ng agos ng tubig ang lupa sa ibabaw, kasama ang sustansiya nito. Hindi nagiging produktibo ang mga pananim na itinatanim dito.</font></td>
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
														Pagpapaunlad ng Sektor</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng Agrikultura</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming batas at programa ang pamahalaan na ginawa upang mapalakas ang sektor ng agrikultura. Hindi maitatanggi ang kasalukuyang kalagayan ng agrikultura<br>
																							at ng mga mamamayang dito umaasa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga suliraning kinakaharap nito ay bunga ng mga nakaraan at kasalukuyang desisyon na ginawa ng mga mamumuno ng bayan, gayundin ng mga mamamayan na naging mapang-abuso sa likas na yaman ng bansa. Dahil dito, dapat nang mapag-ibayo ang implementasyon ng mga batas at programa upang masiguro ang kaayusan sa sektor ng agrikultura.<br>
																							<br>
																							Sa pagdaan ng mga taon, mapupuna ang unti - unting pagbaba sa kita ng sektor bunsod ng mga suliraning kinakaharap nito. Nagkaroon lamang ng pag-angat kamakailan dahil na rin sa pagsusumikap na makamit ang progreso. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa isang banda, ang papel ng pamahalaan ay napakahalaga dahil malaki ang magagawa nito upang mapabuti ang kalagayan ng bansa. Ang mga polisiya at mga programa na maaari nitong maging prayoridad ay isa sa makapagpapatatag sa isang sektor. Ang maling desisyon at prayoridad ng pamahalaan ay makapagdudulot ng epekto sa takdang kakayahan nito.<br>
																							<br>
																							Sa kabilang banda, ang mga mamamayan mismo ay may kritikal na pananagutan bilang mga kumokonsumo ng likas na yaman. Sila ang dapat na manguna sa pag-iingat ng mga yamang ito sa pamamagitan ng likas-kayang paggamit upang masigurong mayroon pang magagamit ang susunod na mga salinlahi.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </span></font></p>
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