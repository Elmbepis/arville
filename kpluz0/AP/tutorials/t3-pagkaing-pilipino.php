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
<title>Mga Pagkaing Pilipino - Araling Panlipunan sa KPluz.com</title>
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
										Mga Pagkaing Pilipino</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Pagkain sa
														Luzon</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Adobo</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">adobo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay itinuturing na pambansang pagkain ng Pilipinas. Ang pagkain na ito ay binubuo ng mga piraso ng manok o baboy na niluluto sa toyo, suka, bawang, at paminta.</font><p style="margin-left:30px; margin-right:30px; margin-top:10px; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food1.jpg" width="233" height="160" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Sinigang</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Buong Katagalugan)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">sinigang</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang lutuing Pilipinong may sabaw na maasim. Ang pangunahing sangkap nito ay maaaring karne, isda, o iba pang laman-dagat. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maging maasim, karaniwang sinasahugan at tinitimplahan ito ng mga maaasim na prutas tulad ng sampalok, kamyas, o bayabas.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food3.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="236" height="162"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Lechon</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(La Loma, Quezon Ciy)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">litson</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'lechon'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa isang buong baboy na inihaw hanggang sa maging malutong at mamula-mula. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang baboy, na maaaring bata o hindi, ay karaniwang nilalagyan ng mansanas sa bibig matapos itong maluto. Upang maluto, ang baboy ay itinituhog sa kawayan habang nakadarang sa nagbabagang mga uling.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food5.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="303" height="120"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Kare-kare</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Pampanga)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">kare-kare</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang lutuing Pilipinong may katas ng mani at mga laman at paa ng baboy o laman at buntot ng baka. Ito ay kadalasang may kasamang bagoong na&nbsp; sawsawan bilang pampaalat. Maaari ring gamitin ang paa ng baka. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food4.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pinakbet</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Ilocos)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pinakbet</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">pakbet</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang pagkaing Ilokano na sinangkapan ng mga hiwa ng talong, ampalaya, sitaw, okra, at kalabasa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karaniwang pinakukuluan ang mga sangkap na ito nang may kasamang bagoong bilang pampalasa. Maaari rin itong lagyan ng mga maliliit na hiwa ng baboy.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food6.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="260" height="149"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Sisig</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Pampanga)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sisig ay isang sikat na pagkain sa Pampanga. Ito ay maaaring maging pangunahing putahe o appetizer. Ito ay inimbento ng isang babaeng Kapampangan na nagngangalang Lucia Cunanan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sisig ay isang kilalang ulam sa Pilipinas. Gawa ito sa mga tinadtad na bahagi ng ulo at mukha ng baboy at atay ng manok. Pagkaluto, maaaring pigaan ito ng kalamansi at sili o lagyan ng itlog sa ibabaw.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food7.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></font></td>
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
																							<p style="margin: 0 30px" align="center">&nbsp;</p>
																							<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Dinengdeng</font></span></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Ilocos Norte)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">dinengdeng</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na tinatawag ding </font><font face="Verdana" style="font-size: 13pt" color="#990000">'inabraw'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ay madalas na inihahambing sa pinakbet dahil may magkakahawig ang dalawa. Mula rin ito sa rehiyon ng Ilocos gaya ng pinakbet.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito'y sinabawang gulay na pinaalat ng bagoong at nilalagyan ng inihaw na isda.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodc.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="195" height="150"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Kaldereta</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Timog Katagalugan)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">kaldereta</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang uri ng maanghang na putaheng Pilipino na niluluto sa isang kaldero. Sinasahugan ito ng karne ng kambing, tupa, baka, manok, o baboy. Ang kaldereta ay isang lutuin sa Pilipinas na kilala sa mga handaan sa pistahan.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food8.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="227" height="135"></font></td>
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
																							<p style="margin: 0 30px" align="center">&nbsp;</p>
																							<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Dinakdakan</font></span></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Ilocos Sur)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">dinakdakan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang Ilokanong lutuin. Ang pangunahing sangkap nito ay pinakuluan at inihaw na tainga, nguso, dila, at mukha ng baboy. Kinikilaw ang mga ito sa kalamansi, sibuyas, bawang, at iba pang pampalasa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodn.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="202" height="164"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Menudo</font></span></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">menudo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">minudo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang uri ng lutuing Pilipinong may sarsa. Ito ay may maliliit at parisukat na hiwa ng mga karne at atay ng baboy. May mga sahog din itong patatas at kamatis.&nbsp; Ang sarsa nito ay gawa sa 'tomato paste', toyo, at iba pang pampalasa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/food9.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="215" height="140"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mechado</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">mechado</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang uri ng lutuing Pilipino na ang pangunahing sahog ay karne ng baka. Gaya ng maraming lutuing Pilipinong may impluwensyang Kastila, mayroon itong sarsang gawa sa 'tomato sauce'. Ang sarsang ito ay lalo pang pinasarap ng toyo at kalamansi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/fooda.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="228" height="140"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Dinuguan </font></span><p style="margin: 0 30px; " align="left">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">dinuguan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang lutuing may sarsang gawa sa dugo at may sangkap na karne o laman-loob ng baboy. Malapot ang sarsa nito at maasim-asim. Madalas din itong ipinapares sa puto.</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming iba't ibang bersyon ng dinuguan ang makikita sa iba't ibang bahagi ng bansa.</font><p style="margin: 0 30px; " align="left">&nbsp;<p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodd.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="210" height="155"></font><p style="margin: 0 30px; " align="left">&nbsp;</td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Laing</font></span></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Bicol)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">laing</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang maanghang na pagkaing gawa sa gata at pinatuyong mga dahon ng taro. Ito ay nagmula sa rehiyon ng Bicol sa Pilipinas.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit marami nang bersyon nito ang lumabas, tatlong importanteng sangkap ang nananatili sa mga ito: gata, pinatuyong dahon ng taro, at siling labuyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foode.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="208" height="127"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Bicol Express</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Bicol)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gaya ng ipinahihiwatig ng pangalan nito, ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bicol Express</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang popular na ulam ng mga Pilipino, ay nagmula sa Bicol. Ito ay ipinangalan sa isang pampasaherong tren mula sa Maynila papuntang Bicol dahil sa taglay nitong anghang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay ay binubuo ng apat na mahahalagang sangkap: gata ng niyog, bagoong, karne ng baboy o manok, at maraming pulang siling labuyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maaaring timplahin ang anghang nito sa pamamagitan ng paglalagay ng sili ng paunti-unti hanggang sa makuha ang ninanais na anghang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodk.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="200" height="156"> </font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Pagkain sa </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Visayas</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Humba</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Cebu)</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">humba </font><font face="Verdana" style="font-size: 13pt" color="#333333">o </font><font face="Verdana" style="font-size: 13pt" color="#990000">pata humba</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang lutuing Cabuano na ang mga sangkap ay pata ng baboy, inasnang maitim na munggo, saging na saba, dahon ng laurel, kalamansi, bawang, kayumangging asukal, sili, mani, toyo, oregano, suka, itlog at tubig.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodf.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Batchoy</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Iloilo)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">batchoy</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng La Paz, Iloilo ay isang uri ng pagkaing may masarap na sabaw, 'noodles', itlog, at chicharon sa ibabaw. Masarap itong kainin lalo na kung maulan ang panahon. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodg.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="202" height="162"></font><p style="margin: 0 30px; " align="center">&nbsp;</td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Inubaran nga Manok</font></p>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Iloilo)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">inubaran nga manok</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang lutuin mula sa Iloilo kung saan ang manok ay niluluto sa ubad, tanglad, luya, bawang, at sibuyas. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ubad ay isang sangkap na nakukuha sa gitnang bahagi ng puno ng saging. Ang inubaran ay maaari ring lagyan ng gata.&nbsp; </font>
																							<p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodh.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="230" height="140"></font><p style="margin: 0 30px; " align="center">&nbsp;</td>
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
														Mga Pagkain sa </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mindanao</font></b>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Chicken Pianggang</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Timog Mindanao)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pianggang</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga Tausug ay nahahawig sa adobong manok ng mga Tagalog. </font>
																							<p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay inihaw na manok na niluto sa gata ng niyog at hinaluan ng pampalasang gawa sa pinulbos na sinunog na niyog at iba pang mga sangkap.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodm.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="188" height="160"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Sinuglaw</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Visayas/Mindanao)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">sinuglaw</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang popular na lutuin sa ilang mga bahagi ng Visayas at Mindanao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay kumbinasyon ng dalawang uri ng luto: ang 'sinugba' o inihaw at ang 'kinilaw' o pagkaing hilaw. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sinuglaw, ang sinugba o inihaw na sangkap ay karne ng baboy habang ang kinilaw na sangkap ay isda.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodj.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="251" height="150"></font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Tiyula Itum</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Sulu)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">tiyula itum</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga Tausug ay tinatawag ding 'black soup' dahil sa kulay ng sabaw nito. Ang karaniwang sangkap ng masabaw na lutuing ito ay karne ng baka o kambing.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maihahalintulad ito sa karaniwang nilagang baka ngunit nagiging espesyal ito dahil sa pulbos na hinahalo rito mula sa sinunog na niyog.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Law-uy</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Davao)</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">law-uy</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na isang popular na pagkain sa Mindanao, ay isang simpleng lutuin na ang sangkap ay iba't ibang mga gulay. Katumbas nito ang dinengdeng ng mga Ilokano.</font><p style="margin: 20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><img border="0" src="../modules/images/sari-sari/foodb.jpg" style="border: 1px solid #C0C0C0; margin-top: 10; margin-bottom: 10" width="228" height="140"></font></td>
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