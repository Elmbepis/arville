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
<title>Mga Pagbabago sa Kultura ng Kolonyang Pilipinas - Araling Panlipunan sa 
KPluz.com</title>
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
										Mga Pagbabago sa Kultura</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										ng Kolonyang 
										Pilipinas</font></span>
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
														Mga Pagbabagong 
														Panlipunan</font></b></font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pagbabagong panlipunan sa buhay ng mga Pilipino noong 
																							panahon ng Kastila ay makikita sa mga sumusunod na larangan: edukasyong 
																							kolonyal, sining, wika, panitikan, paglilimbag ng aklat, agham, libangan at laro. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subali't kahit maraming pagbabago sa ganyang mga larangan, nadama ng ating 
																							mga ninuno ang higit na pagbaba ng kanilang kalagayan sa lipunan lalung-lalo 
																							na ang mga kababaihan. Isa-isahin natin ang mga nangyaring pagbabago.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Edukasyong Kolonyal </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Ika-17 ng Hulyo, 1550, ipinalabas ni Haring Carlos V ang dikreto 
																							ukol sa edukasyon ng mga Pilipino. Laman ng dikreto ang pagtuturo ng wika, 
																							alpabeto, doktrinang Kristiyano, mga kultura, at patakarang Kastila upang gawing 
																							Kristiyano ang mga batang Pilipino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga anak na lalaki ng mga gobernadorcillo at cabeza de barangay 
																							ang pinagtuunan ng pansin ng mga Kastila. Itinatag noong 1596 ang Colegio de 
																							Ninos na sangay ng Colegio de Manila. Nguni't limang taon lamang ito nagtagal 
																							sapagkat naubusan ng pondo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Samahan ni Hesus ang unang nagtatag ng mga paaralang kolehiyo 
																							at mataas na paaralan para sa mga lalaki. Itinatag nila ang Colegio Maximo de San Ignacio noong 1589 at ang Colegio de San Ildefonso (ngayon ay 
																							Pamantasan ng San Carlos) sa Cebu noong 1595. Binuksan din ang 
																							Colegio de San Jose noong 1601 na noon ay may 13 mag-aaral lamang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Escuela Pia ay itinatag ng mga Heswita para sa mga mahihirap na 
																							nang lumaon ay naging Ateneo Municipal de Manila noong 1865. Itinatag naman 
																							ng mga Dominikano ang Colegio De Nuestra Senora Del Santisimo Rosario 
																							noong 1611. Ito ngayon ang Pamantasan ng Sto. Tomas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Colegio de San 
																							Juan de Letran na dating Seminario de Ninos Huerfanos de San Pedro y San 
																							Pablo ay itinatag din para sa mga ulilang batang lalaking Kastila noong 1640. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami pang mga paaralan ang itinatag nguni't pawang para sa mga 
																							kalalakihan lamang. Ang mga kababaihan ay walang karapatang makapag-aral, 
																							at kung mayroon man ay para lamang sa mga anak na babae ng mga 
																							mayayaman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kurikulum sa mga beateryong itinatag para sa mga 
																							kababaihang ito ay binubuo lamang ng pagsasanay sa mga kababaihan na 
																							maging madre de familia, magluto, gumawa ng mga gawaing pambahay, at 
																							maglingkod sa mga simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga ito ay ang Beaterio de la Compania 
																							de Jesus (1684) na ngayon ay Religious of the Virgin Mary, Sta. Catalina de 
																							Sena (1696), San Sebastian de Calumpang (1719, ngayon ay Sta. Rita College), 
																							Colegio de Immaculada Concepcion Concordia (1892); Assumption (1892), at 
																							Escuela Normal Superior de Maestras.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kulturang Pilipino-Kastila </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nahaluan ng kulturang Kastila ang kulturang Pilipino dahil sa pang-arawaraw 
																							na ugnayan ng bawat isa. Ang kulturang ito ay nasa larangan ng sining, 
																							wika, panitikan, paglilimbag ng aklat , agham, libangan at laro. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Wika </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming salitang Kastila ang naidagdag sa wikang Filipino. Kabilang dito 
																							ang mga tawag sa mga salaping ginagamit natin hanggang ngayon (piso, sentimo); mga tawag sa mga gamit 
																							sa bahay (silya, mesa, plato, baso, kutsara, tinidor, at iba pa); at mga salita sa pamamahala at 
																							pamahalaan (alkalde, teniente, munisipyo, cedula, at iba pa). 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Panitikan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga katutubong salawikain, alamat, epiko, at kwentong bayan ay 
																							naragdagan ng teosentrikong panitikang kagaya ng sa Kastila. Ang mga ito ay 
																							ang awit at korido, mga salaysay na patula tulad ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ibong Adarna</font><font face="Verdana" style="font-size: 13pt" color="#333333">, pasyon, 
																							moro-moro, senakulo, komedya at sarsuela. Kinahiligang panoorin ng mga 
																							Pilipino, lalo na sa kapistahan, ang mga dula at sarsuela.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglilimbag ng Aklat </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga ang mga palimbagan sa paglaganap ng kulturang Kastila. 
																							Madaling naikalat ang mga aklat sa iba't ibang panig ng kapuluan. Naging 
																							moderno ang limbagan sa Pilipinas noong dakong 1604.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumaganap ang mga kasulatan tungkol sa 
																							relihiyon. Ang mga naunang aklat na nilimbag ay ang Doctrina Christiana en 
																							Lengua Espanola y Tagala; Wu-chi T'ienchu Chen-Chiao Chen-C'huan 
																							Shih-iu (Sanaysay ng Totoong Tradisyon sa Pagpapalaganap ng Totoong 
																							Relihiyon) ni Padre Cobo, at ang Doctrina Christiana en Letra y Lengua 
																							China. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sining </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumaganap din ang Kastilang sining sa larangan ng pagpipinta at 
																							iskultura. Karaniwang tema ng mga ito&nbsp; ang relihiyon, tulad ng 'Sedes 
																							Sapientes' at 'San Jose na Kasama si Santo Nino' ni Faustino Quitang noong 
																							1820, mga dibuho nina Damian Domingo, Juan Arceo, Juan Transfiguracion 
																							Nepomuceno, Severino Flavier, at marami pang iba. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami ring nagtagumpay na Pilipinong pintor, na nagsipag-aral sa 
																							Academia de Dibujo y Pintura. Isa sa pinakamagaling na obra maestra ay ang 
																							Spoliarium ni Juan Luna. Si Felix Resurreccion Hidalgo na may obra maestrang 
																							Virgines Cristianas Expuestas Al Populacho (Virtuous Women Exposed to the 
																							Mob), 1885, ay may malaki ring ambag sa larangan ng pagpipinta. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang iskulturang Kastila ay hindi lamang matatagpuan sa mga simbahan 
																							kundi pati na rin sa mga alahas, payneta, at iba pang bagay na pandekorasyon 
																							sa katawan at mga tahanan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa larangan ng sayaw at musika, naidagdag ang carinosa, pandango, 
																							surtido, La Jota at marami pang iba. Lumaganap din sa buong bansa ang mga 
																							musikang pangrelihiyon.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Agham</b> 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa kontribusyon sa agham ay ang Aklat ng mga Halaman sa 
																							Pilipinas ni Padre Blas de Madre De Dios noong 1611. Inilathala naman ni 
																							Padre Manuel Blanco ang iba't ibang uri ng mga bulaklak noong 1837. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga uri 
																							ng kemikal ang ambag naman nina Anacleto del Rosario, Antonio Lim, at 
																							Mariano Del Rosario. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang obserbatoryo sa Pilipinas (Observatorio Meteorologico de Manila) ay itinatag ng mga Heswita sa ilalim ni Padre 
																							Faura. Layunin nitong mahulaan ang pagdating ng mga bagyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang 'sundial' ay itinatag ni Padre Juan Sorolla. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong panahon din ng mga Espanyol napalitan sa Pilipinas ang sinaunang 'Julian Calendar' ng 'Gregorian Calendar'.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Libangan at Laro </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga larong Kastila gaya ng karera ng kabayo, juego de toro, at 
																							loterya ay kinawilihan din ng mga Pilipino. Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">sabong</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay larong Pilipino na 
																							nagustuhan ng mga Kastila bilang pampalipas oras kayat ito ay ginawang legal 
																							noong 1861. Ang mga larong ito ay libangan ng mga kalalakihan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinawilihan naman ng mga matatanda ang mga laro sa baraha. Harana, 
																							santacruzan, at 'Flores de Mayo' naman ang kinahiligan ng mga dalaga't binata. Ang mga bata naman ay nahilig sa patintero, pagpapalipad ng saranggola, 
																							habulan, taguan at iba pa.</font></td>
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
														Pagwawaksi ng Espanya sa</font></b></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														mga Karapatan ng 
														Pilipino</font></b></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabuuan, napakalaki ng pagbabago sa kalagayang panlipunan ng mga 
																							Pilipino noong panahon ng Kastila. Ang mga Pilipino ay nawalan ng 
																							kapangyarihan sa sariling bayan. May mangilan-ngilan na napasali sa mataas na 
																							antas ng lipunan nguni't lahat halos ay nawalan ng karapatan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Pilipinong napasali sa mataas na lipunan ay ang mga nasa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'principalia'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sila ang mga Pilipinong naging aktibo sa pulitika at kalakalan. Ang 
																							kanilang kapangyarihan ay nagsimula nang maging cacique (o katiwala) ang 
																							kanilang mga ninuno sa mga lupain na inagaw ng mga Kastila sa mga katutubo. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang naging hacienda ang sistema ng pagsasaka, naiiwan naman sa mga 
																							inquilino ang mga lupain sa malalayong lugar. Ang mga 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'inquilino'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang siyang 
																							namahala at nagpasaka ng mga lupain. Sila ay nagpayaman sa pamamagitan ng 
																							pagbebenta ng mga produkto sapagkat hindi naman alam ng mga may-ari ng 
																							lupa sa kabayanan kung gaano karami ang naani sa mga malalayong lugar.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila 
																							rin ang nangolekta ng mga buwis sa mga magsasaka. Kadalasang kinukunan na 
																							nila ng porsiyento ang mga buwis na ito. Dahil sa sila'y yumaman, nakaya ng 
																							mga inquilinong ito na magpaaral ng kanilang mga anak sa mga pamantasan sa 
																							Pilipinas at Europa. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, ang masang Pilipino ay nanatiling magsasaka, manggagawa, 
																							utusan, at mistulang alipin sa sariling bayan. May mga Pilipinong hindi 
																							matanggap ang pang-aalipusta sa kanila kaya't sila ay namuhay na lamang sa 
																							mga kabundukan. Marami din sa kanila ang tinugis ng mga sundalo kayat sila ay 
																							nangasawi.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nguni't sa kabila nito, marami rin ang nakipaglaban. Ang higit na 
																							masakit, ang mga sundalong tumutugis ay mga Pilipino rin na naging bayaran ng 
																							mga Kastila upang tumugis sa kapwa Pilipino. </font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung maraming karapatan ang inalis sa mga kalalakihan, mas maraming 
																							karapatan ang naalis sa mga kababaihan. Ang dating pantay na karapatan na 
																							tinatamasa ng mga Pilipinong babae at lalaki bago dumating ang mga Kastila ay 
																							lubhang nabawasan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginawang pambahay lamang ang mga babae samantalang 
																							ang mga kalalakihan ay maaring mag-aral, magmay-ari at, mangasiwa ng mga 
																							lupa, maghanapbuhay, at maging testigo sa mga korte.</font></td>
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
											<span style="font-size: 13pt">&nbsp;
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