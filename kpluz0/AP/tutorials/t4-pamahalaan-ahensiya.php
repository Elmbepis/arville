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
<title>Mga Ahensiya ng Pamahalaan - Araling Panlipunan sa KPluz.com</title>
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
										Mga Ahensiya ng Pamahalaan</font></span>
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
														Ang mga Namumuno</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa 
														Bansa</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sangay na Tagapagpaganap </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sangay na tagapagpaganap ay binubuo ng Pangulo, 
																							Pangalawang Pangulo, at gabinete ng bansa. Pinamumunuan ng 
																							Pangulo ang sangay na ito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang Pangulo, siya ang tumatayong 
																							pinuno ng estado, pinuno ng pamahalaan, at punong kumander 
																							ng Sandatahang Lakas. Bilang puno naman ng estado, 
																							kinakatawan niya ang bansa sa iba pang mga bansa sa daigdig. 
																							Ang opisyal na tanggapan ng Pangulo ay sa Malacañang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangalawang pangulo naman ay maaaring pumalit 
																							sa Pangulo kung ito ay mamatay o hindi na karapat-dapat sa 
																							kaniyang tungkulin. Sa paghalili sa Pangulo, ang pangalawang 
																							pangulo ang gumaganap ng mga tungkulin na iniwan ng 
																							Pangulo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Ahensiya sa Ilalim ng Sangay na Tagapagpaganap </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ilalim ng sangay na tagapagpaganap na pinamumunuan 
																							ng Pangulo ay ang gabinete na binubuo ng iba't ibang ahensiya 
																							o kagawaran. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bawat kagawaran ay pinamumunuan ng 
																							isang Kalihim na katulong ng Pangulo sa pagpapatupad ng mga 
																							pambansang programa at proyekto. Narito ang mga kagawaran 
																							ng pamahalaan:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">1. Kagawaran ng Agrikultura</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Agriculture, DA)</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333"> Ito ang nangangasiwa sa mga usapin at programa hinggil sa 
																							agrikultura ng bansa. </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">2. Kagawaran ng Edukasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Education, DepEd) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nangangasiwa at nagpapatupad ng mga programa sa 
																							edukasyon sa bansa maging publiko man o pribadong paaralan. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>3. Kagawaran ng Paggawa at Empleyo</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Labor and Employment, DOLE)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tungkulin ng kagawarang ito na 
																							pangalagaan ang kapakanan ng mga manggagawa sa loob o 
																							labas man ng bansa. Gayundin ang pagpapatupad ng mga batas 
																							sa paggawa. 
																							</font>
																							<p style="margin: 20px 30px"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>4. Kagawaran ng Pananalapi</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Finance, DOF) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nangangasiwa sa mga usaping may kinalaman sa pananalapi 
																							ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>5. Kagawaran ng Katarungan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Justice, DOJ) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nangangasiwa sa mga usaping may kaugnayan sa 
																							hustisya gaya ng pagkakaloob ng payong legal sa mga usapin 
																							sa pamahalaan, at pagkakaloob ng parole o ang pansamantala o 
																							lubos na paglaya ng isang bilanggo. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>6. Kagawaran ng Ugnayang Panlabas</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Foreign 
																							Affairs, DFA)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng mga usapin sa ugnayang panlabas ng 
																							bansa maging ang kapakanan ng mga mamamayang Pilipino sa 
																							labas ng bansa ay pinangangasiwaan ng kagawarang ito. </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>7. Kagawaran ng Pagawaing Pambayan at Lansangan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							(Department of Public Works and Highways, DPWH) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							pangangasiwa sa mga programang impraestruktura tulad ng 
																							mga gusali, daan, at tulay ay nasa ilalim ng kagawarang ito. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>8. Kagawaran ng Tanggulang Pambansa</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of 
																							National Defense, DND)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang naatasang manguna sa 
																							pangangasiwa at pangangalaga sa seguridad ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>9. Kagawaran ng Kalusugan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Health, DOH)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;Ang ahensiyang ito ang nangunguna sa pangangalaga sa 
																							kapakanang pangkalusugan ng mga mamamayan ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>10. Kagawaran ng Industriya at Kalakalan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Trade and Industry, DTI)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga usapin hinggil sa pagpapaunlad 
																							ng kalakalan at industriya ng bansa ay pinamumunuan ng 
																							ahensiyang ito. Maging ang pagtiyak sa tamang presyo ng mga 
																							bilihin ay pinangangasiwaan nito. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>11. Kagawaran ng Panlipunang Paglilingkod at Pagpapaunlad</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							(Department of Social Welfare and Development, 
																							DSWD)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ahensiyang ito ang nangangasiwa at nagkakaloob 
																							ng iba't ibang serbisyong panlipunan lalo na sa mga kapuspalad 
																							na mamamayan. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>12. Kagawaran ng Repormang Pansakahan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Agricultural Reform, DAR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinatutupad ng ahensiyang ito 
																							ang mga programa ng pamahalaan tungkol sa mga repormang 
																							agraryo. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>13. Kagawaran ng Likas na Yaman at Kapaligiran</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department 
																							of Environment and Natural Resources, DENR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga 
																							gawain ng ahensiyang ito ang pagtiyak na napangangalagaan 
																							ang mga likas na yaman ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>14. Kagawaran ng Interyor at Lokal na Pamahalaan</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							(Department of the Interior and Local Government, DILG)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							ahensiyang ito ang namamahala sa mga usaping may kinalaman 
																							sa mga lokal na pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><u>Kagawaran ng Turismo</u> (Department of Tourism, DOT)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang 
																							ahensiyang nangangasiwa sa mga usapin kaugnay ng turismo 
																							o pagpapakilala tungkol sa Pilipinas sa loob at labas man ng 
																							bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>15. Kagawaran ng Transportasyon at Komunikasyon</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							(Department of Transportation and Communication, DOTC) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagtutuunan ng ahensiyang ito ang pagpapaunlad ng 
																							sistema ng transportasyon at komunikasyon sa bansa. Ito 
																							ang nangangasiwa sa pagkakaloob ng prangkisa sa mga 
																							komunikasyon at telekomunikasyon gayundin ng mga kagamitan 
																							na may kaugnayan dito. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>16. Kagawaran ng Enerhiya</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of Energy, DOE). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang kagawaran na nangangasiwa sa tiyak na pagkakaroon ng 
																							sapat na tustos ng koryente sa bansa. Minamatyagan din nito 
																							ang presyo ng langis sa pandaigdigang pamilihan. 
																							</font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>17. Kagawaran ng Badyet at Pamamahala</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> (Department of 
																							Budget and Management, DBM)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamamahala sa tamang 
																							paggastos ng pamahalaan sa kaban nito ang pangunahing 
																							gawain ng ahensiyang ito. Nababatay ang gawaing ito sa 
																							batas sa pambansang gastusin ng pamahalaan o ang General 
																							Appropriations Act.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sangay na Tagapagbatas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang kapulungan ang sangay na tagapagbatas 
																							ng bansa. Ito ang Senado at Kapulungan ng mga Kinatawan. 
																							Binubuo ang Senado ng 24 na senador. Kalahati sa mga ito ay 
																							tuwirang inihahalal tuwing ikatlong taon at manunungkulan sa 
																							loob ng anim na taon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dalawang beses lamang sila maaaring 
																							maihalal. Pinamumunuan ang Senado ng pangulo ng Senado 
																							na kadalasang nanggagaling sa mayorya o partido ng nakararaming 
																							miyembro sa Senado. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kapulungan ng mga Kinatawan ay binubuo naman 
																							ng mga kinatawan ng mga distrito sa buong bansa at ng mga 
																							miyembro ng partylist ng iba't ibang sektor. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maninilbihan sila 
																							sa distritong kanilang kinabibilangan sa loob ng tatlong taon, 
																							at maaari silang mahalal muli sa ikalawang pagkakataon. Ang 
																							mga kinatawan ay pinamumunuan ng isang Ispiker na inihalal 
																							din ng mga kinatawan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sangay na Tagapaghukom </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sangay na tagapaghukom ay pinamumunuan ng Korte 
																							Suprema o Kataas-taasang Hukuman. Binubuo ito ng isang 
																							Punong Mahistrado at 14 na katulong na mahistrado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaaring 
																							manungkulan ang mga mahistrado hanggang sumapit sila sa 
																							gulang na 70. Ang Court of Appeals o Sandiganbayan ay isang 
																							espesyal na hukuman para sa mga opisyal ng pamahalaan na 
																							may kaso ng korapsyon.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Pinuno ng mga</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lokal na Pamahalaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga lokal na pamahalaan ay pinamumunuan ng mga 
																							alkalde ng bawat lungsod o bayan na direktang inihalal ng mga 
																							nasasakupang lungsod o bayan. Inihahalal sila tuwing ikatlong 
																							taon at maaaring manungkulan hanggang tatlong termino.</font></td>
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
														Pagpili at 
														Kapangyarihan 
														ng</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														mga Namumuno ng Bansa</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagka-Pangulo at</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangalawang Pangulo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Saligang Batas, ang sinumang nais kumandidato 
																							sa pagkapangulo ay kailangang taglay ang sumusunod na mga 
																							kuwalipikasyon: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Marunong bumasa at sumulat </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Katutubong mamamayan ng Pilipinas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Apatnapung taong gulang sa araw ng halalan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Nakapanirahan sa Pilipinas sa loob ng sampung taon bago 
																							ang araw ng halalan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Rehistradong botante 
																							Pareho lamang ang kuwalipikasyon ng pangulo at 
																							pangalawang pangulo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gaya ng nabanggit na sa naunang aralin, 
																							ang termino ng pangulo ay anim na taon lamang at hindi na 
																							siya maaaring kumandidatong muli sa pagkapangulo. Ang 
																							pangulo at pangalawang pangulo ay tuwirang inihahalal ng mga mamamayan sa pamamagitan ng isang pambansang halalan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kapangyarihan ng Pangulo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taglay ng Pangulo ang sumusunod na mga kapangyarihan: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pumili ng mga puno ng iba't ibang kagawaran ng sangay 
																							na tagapagpaganap, embahador, konsul, may ranggong 
																							koronel sa sandatahang lakas, komisyoner ng komisyong 
																							konstitusyonal, at iba pang opisyal na isinasaad sa 
																							Konstitusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pangangasiwa sa iba't ibang kagawaran, tanggapan, at 
																							mga opisina sa ilalim ng sangay na tagapagpaganap. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Bilang punong kumander ng Sandatahang Lakas, maaari 
																							niyang utusan ang sandatahang lakas na supilin ang 
																							karahasan, pananakop, o pag-aalsa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Suspendihin ang writ of habeas corpus sa panahon ng 
																							rebelyon at pananakop at isailalim ang bansa sa batas 
																							militar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Alisin sa tungkulin ang sinuman sa kaniyang mga hinirang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Pumili ng mahistrado mula sa mga inirekomenda ng 
																							Judicial Bar Council. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Pagpapawalang-bisa ng mga multa, pagsamsam, at 
																							pangwakas na hatol maliban sa kasong impeachment, 
																							patawarin ang mga nahatulan, at pababain ang parusa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. Aprubahan o payagan ang isang kontrata o garantiya ng 
																							isang pag-utang ng pondo sa ibang bansa na may pahintulot 
																							ng Monetary Board ayon sa itinatadhana ng batas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. Pumasok sa isang kasunduan sa ibang bansa na may 
																							pagsang-ayon ng 2/3 kaanib ng Senado. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. May veto power o kapangyarihan na tanggihan ang isang 
																							buong batas o bahagi ng batas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangalawang pangulo ay katuwang ng Pangulo sa 
																							pagpapatupad ng mga kapangyarihan ng Pangulo sakaling 
																							wala ito. Siya ang kapalit ng Pangulo kung ito ay magbitiw, 
																							na-impeach, o namatay. Ang pangalawang pangulo ay kasapi 
																							ng gabinete ng Pangulo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Mambabatas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mambabatas ay nahahati sa dalawa: ang mga 
																							senador at mga kinatawan. Ang mga senador ay inihahalal ng 
																							mga botante sa buong bansa samantalang ang mga kinatawan ay 
																							inihahalal ng mga botante sa distrito na kanilang kinakatawan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga senador ay kabilang sa mataas na kapulungan o 
																							Senado at ang mga kinatawan ay sa mababang kapulungan o 
																							Kapulungan ng mga Kinatawan. Ang mga senador ang pumipili 
																							ng presidente ng Senado at ang Kapulungan ng mga Kinatawan 
																							naman ang pumipili ng kanilang Ispiker. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama sa kuwalipikasyon ng kakandidatong senador 
																							ang pagiging katutubong mamamayan ng Pilipinas, edad na 
																							tatlumpu't limang taong gulang sa araw ng halalan, rehistradong 
																							botante, nakababasa at nakasusulat, at nakapanirahan sa 
																							Pilipinas sa loob ng dalawang taon bago ang halalan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para naman sa mga kinatawan, ang kandidato ay kailangang 
																							katutubong inianak sa Pilipinas, nasa dalawampu't limang taong 
																							gulang sa panahon ng halalan, nakababasa at nakasusulat, at 
																							nakapanirahan sa distritong kaniyang kakatawanin sa loob ng 
																							isang taon sa panahon ng halalan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kandidato sa pagka-Senador ay tuwirang inihahalal 
																							ng mga botante sa isang pambansang halalan. Ang mga 
																							kinatawan naman ay inihahalal ng mga botante sa distritong 
																							kanilang kinabibilangan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kapangyarihan ng Mambabatas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taglay ng mga mambabatas ang sumusunod na mga 
																							kapangyarihan: paggawa ng batas, pagsisiyasat para makatulong 
																							sa paggawa ng batas, pagpapahayag ng pag-iral ng kalagayang 
																							pandigma nang may pagsang-ayon ng 2/3 kaanib nito, at 
																							pagpapatibay ng badyet ng pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May espesyal na kapangyarihan ang bawat kapulungan. Ang 
																							senado ang may saklaw sa pagpapatibay ng mga kasunduang 
																							panlabas ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Saklaw naman ng mababang kapulungan 
																							ang paghahain ng panukalang batas tungkol sa pambansang 
																							badyet, mga buwis, mga panukalang batas na panlokal, at mga 
																							kasong impeachment. Ang Senado ang may kapangyarihang 
																							lumitis ng mga kasong impeachment.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Mahistrado ng Korte Suprema </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga kapangyarihan ng Pangulo ang pagpili ng mga 
																							mahistrado para sa Kataas-taasang Hukuman o Korte Suprema. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga katangiang dapat taglay ng irerekomendang 
																							mahistrado ang sumusunod:  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- katutubong mamamayan ng 
																							Pilipinas,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- nasa apatnapung taong gulang,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- isang abogado sa 
																							Pilipinas sa loob ng 15 taon at naging hukom sa mababang 
																							hukuman,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- nagtataglay ng subok na kakayahan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- malinis 
																							ang budhi, may integridad, at may kalayaan sa paggawa ng 
																							desisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kataas-taasang Hukuman ay binubuo ng isang Punong 
																							Mahistrado at labing-apat na katulong na mahistrado. Sila ay 
																							hinihirang ng Pangulo batay sa rekomendasyon ng Judicial Bar 
																							Council.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kapangyarihan ng Korte Suprema </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay sa isinasaad sa Konstitusyon, ang sangay na 
																							tagapaghukom ay nagtataglay ng mga kapangyarihan para sa: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. paghawak sa mga kasong kinasasangkutan ng mga 
																							embahador, konsul, at iba pang mga opisyal; at mga petisyon 
																							at apela gaya ng habeas corpus 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. muling pag-aaral, pagrerebisa, pagbabaliktad, pagbabago, 
																							o pagpapatibay ng isang apela ayon sa isinasaad ng batas 
																							at mga patakarang panghukuman at mga pangwakas na 
																							pagpapasiya at kautusan ng mababang hukuman sa mga 
																							kasong pinagtatalunan kung may nagawang paglabag sa 
																							Konstitusyon gaya ng:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">a. anumang pandaigdigan o pang-ehekutibong kasunduan, batas, mga atas ng pangulo, proklamasyon, kautusan, instruksiyon, ordinansa, at regulasyon, </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">b. lahat ng uri ng buwis na ipinapataw at mga multa kaugnay ng mga buwis na ito, </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">c. hurisdiksiyon ng mababang hukuman sa isang kaso, </font>
																							<p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">d. parusang kamatayan o habang buhay na pagkabilanggo, at</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">e. katanungan tungkol sa pagpapatupad ng isang batas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagtatalaga ng pansamantalang hukom sa ibang hukuman 
																							nang hindi hihigit ng anim na buwan nang walang pahintulot 
																							ng hukom, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pag-atas sa paglilipat ng paglilitisang lugar upang hindi 
																							maisakripisyo ang paggagawad ng katarungan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagpapatupad ng mga alintuntunin na may kinalaman 
																							sa pangangalaga at pagpapatupad ng mga karapatang 
																							konstitusyonal, pleadings, praktis, alituntunin sa lahat ng 
																							hukuman, pagtanggap ng mga bagong abogado para masanay 
																							ang kaniyang propesyon, integrated bar, at pagkakaloob ng 
																							tulong-legal sa mga kapuspalad, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. paghirang ng mga empleyado sa hukuman ayon sa mga 
																							pamantayan ng serbisyo sibil, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. pangangasiwa sa lahat ng hukuman at mga empleyado nito, at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. paglikha ng Judicial Bar Council.</font></td>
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
														Mga Simbolo at Sagisag 
														ng</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Kapangyarihan ng 
														Pamahalaan</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Simbolo at Sagisag </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ano ang kaibahan ng simbolo sa sagisag? Ang simbolo ay pananda na nakikita sa pamamagitan ng paglalarawan ng anumang bagay na kumakatawan sa nais isagisag nito. Ang sagisag ang nagbibigay-kahulugan sa mga natatanging pananda o sa mga simbolo ng inilarawan o iginuhit.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sagisag ng Pangulo ng Bansa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang opisyal na sagisag ng Pangulo ng bansa ay may tatlong bituin sa taas na bahagi nito, na sumisimbolo sa tatlong bahagi ng bansa, ang Luzon, Visayas, at Mindanao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makikita rin dito ang sagisag ng araw na sumisimbolo sa hangarin ng bansa na maging malaya at may kasarinlan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang leon ay sumisimbolo ng labis na pagkaranas ng ating bansa ng impluwensiya ng mga dayuhang Espanyol na kung saan naging bahagi rin sila ng bansang Pilipinas lalo na sa larangan ng pananampalataya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang agila ay sumisimbolo sa kasaysayan na ang ating bansa ay naimpluwensiyahan ng pananakop ng mga Amerikano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang opisyal na selyo na makikita sa bahaging ibaba nito ay nangangahulugan na ang ating bansa ay may kalayaan at may soberanya.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sagisag ng Tanggulang Pambansa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasagisag ng simbolo ng Tanggulang Pambansa ang kapayapaan at kaayusan sa ating bansa. Sinasagisag din nito ang pagtatanggol sa bansa laban sa dayuhang mananakop at anumang himagsikang panloob. Ang Tanggulang Pambansa ay sakop ng kapangyarihan ng Pangulo.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sagisag ng Pangalawang</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangulo at Gabinete </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pangalawang Pangulo at Gabinete ang mga katulong ng Pangulo sa pagsasakatuparan ng mga tungkulin at gawain ng pambansang pamahalaan. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sagisag ng Tagapagbatas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sagisag ng Tanggapan ng Senado ay halos katulad ng sa Pangulo maliban sa selyo. May dagdag din itong mga sampaguita sa magkabilang gilid na kumakatawan sa mga rehiyon ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasagisag din ng mga sampaguita ang dangal at dignidad ng mga mambabatas. Sa ilalim ng sagisag ay makikita ang mga katagang &quot;Legis servitae Pax Fiat&quot; na nangangahulugang &quot;Law serves peace, let it be done.&quot; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga bituin din na nakapalibot sa sagisag na kumakatawan sa 24 na kasapi ng Senado. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sagisag ng Kapulungan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng mga Kinatawan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gaya ng sagisag ng Pangulo ng bansa, may pagkakahawig ang mga simbolo rito maliban sa opisyal na selyo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May nakapalibot din ditong 74 na mga bituin na sumasagisag sa mga kinatawan ng bansa noong 1987. Ang taon sa ibaba ng sagisag ay ang taon kung kailan ibinalik ang Kongreso o nagkaroon muli nito ang pamahalaang Pilipinas. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Sagisag ng Tagapaghukom</b></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sagisag ng Tagapaghukom ay tulad din ng sa Pangulo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasagisag ng espada rito ang kapangyarihan sa pagbibigay ng hustisya. Ang timbangan ang sumasagisag na walang sinuman ang higit na mataas kaysa batas dahil lahat ay pantay-pantay sa batas. Ang tablet sa ibaba nito ay sumasagisag sa sampung utos.</font></td>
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