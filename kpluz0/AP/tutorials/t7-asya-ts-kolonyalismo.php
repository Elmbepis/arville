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
<title>Kolonyalismo sa Timog-Silangang Asya - Araling Panlipunan sa KPluz.com</title>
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
										Kolonyalismo sa</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Timog-Silangang Asya</font></span></p>
										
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
														Kolonyalismo sa</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Timog-Silangang Asya</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Timog Silangang Asya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay binubuo ng dalawang bahagi: ang 
																							tinatawag na Mainland na binubuo ng mga bansang Thailand, Laos, 
																							Vietnam, Cambodia, at Myanmar, at ang mga kapuluang gaya ng 
																							Indonesia, Malaysia, at Pilipinas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang 
																							mga 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Olandes</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ang unang nagtatatag 
																							ng kalakalan sa 'East Indies' na 
																							Indonesia sa kasalukuyan. Sa 
																							panahong iyon ay napakinabangan 
																							ang mga hilaw na materyales na 
																							matatagpuan sa arkipelago gaya ng kape, paminta, 'cinnamon', asukal, tsaa, mga 
																							yamang mineral gaya ng copper at tin, at ang mga matitigas na kahoy sa mga 
																							kagubatan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Upang lalong pakinabangan ang mga produktong ito ay itinatag ng Olandiya 
																							ang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Dutch East Indies Company'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							sa bahagi ng Timog Silangang Asya. Pinamunuan ng mga Olandes ang 'East Indies' sa mahabang panahon sa 
																							pamamagitan ng pagpapatupad ng puwersahang pagtratrabaho sa 
																							mga mamamayan sa mga plantasyon nila at karaniwang 
																							binabayaran sa mababang pasahod lamang. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pulitikal na pamamamalakad ay patuloy pa ring ibinigay sa mga 
																							lokal na pinuno ngunit ang mga Olandes ay nagsilbing mga tagapayo lalo na sa 
																							paggawa at pagpapatupad ng mga batas.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatupad din ng sistema ukol sa sapilitang pagbibigay ng 
																							ikalimang bahagi o mas malaki pa ng taniman ng mga magsasaka sa mga 
																							produktong nais ipatanim ng mga Olandes. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paggamit ng mga lupain para sa mga pananim na iniluluwas ng mga Olandes upang pagkakitaan ay naging sanhi ng kakulangan ng makakaing bigas ng mga Indones 
																							at nagresulta sa malawakang taggutom sa lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Isang katutubong prinsipe ng isla ng Java na 
																							nagngangalang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Diponegoro</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nagpasimula ng isang pag-aalsa 
																							laban sa mga Olandes. Tumagal ng sampung taon ang 
																							labanan nguni't di ito nagtagumpay na pigilan ang pananakop 
																							ng Olandiya sa 'East Indies', ang isla ng Java sa kasalukuyan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Pilipinas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay sinakop naman ng mga </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Kastila</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							na 
																							naglalayon ng pagpapalaganap ng Katolisismo at pangangalap ng mga yamang likas sa 
																							mga isla. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang sistemang sapilitang paggawa ay pinatupad din at ang mga malalaking 
																							lupain ay inari ng mga Kastilang mayayaman na nanunungkulan sa Simbahan at 
																							pamahalaang Kolonyal. Hindi lamang ang pangkabuhayan ang pinakinabangan ng mga 
																							Kastila kundi ipinakilala rin nito ang kabihasnang Europeo na nagpabago sa 
																							pamumuhay ng mga Pilipino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang kanilang pananakop ay hinadlangan ng mga 
																							Propagandista na naglalayon ng mga reporma at kapantayan sa mga karapatan ng 
																							mga Pilipino sa mga Kastila. Nguni't ang mga Katipunero o rebolusyonaryong Pilipino 
																							ang nagpatuloy ng paghahangad na lumaya sa mga Kastila kaya isang malawakang 
																							rebolusyon ang inilunsad noong 1896.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sina 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Dr. Jose Rizal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Andres Bonifacio</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang mga bayaning Pilipino na 
																							nagpasimula ng pag-iisip sa kalayaan ng mga Pilipino laban sa mga Kastilang 
																							mananakop. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang namagitang labanan sa Espanya at Amerika ay naging dahilan sa 
																							pagwawakas ng pananakop ng mga Kastila sa Pilipinas sa loob ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">333 taon</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang 
																							Amerika na nangakong tutulong sa Pilipinas upang maging malayang bansa ang naging 
																							panibagong mananakop naman nito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatatag ng mga pabrika, industriya at 
																							pamilihan ang Amerika sa Pilipinas upang makasiguro sa matatag na kalakalan sa 
																							dalawang bansa. Maging ang mga batas at ang pamahalaan ay inimpluwensiyahan din 
																							upang sa kapakinabangan ng mananakop. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Mainland Asia'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay sinakop naman ng Pransiya at Britanya na gaya rin ng 
																							kapwa mga bansang Europeo ay pinakinabangan ang yaman likas ng mga bansa dito 
																							at nagsilbing tagapagluwas ng mga hilaw na materyal na kailangan sa kanilang mga 
																							bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangkabuhayan, pulitika at lipunang pamumuhay ng mga tao ay 
																							inimpluwensiyahan nila na kapwa may positibo at negatibong idinulot.</font></td>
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
														Nasyonalismo sa</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Timog-Silangang Asya</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Nasyonalismo sa Indonesia</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Olandes ay matagal na naging mananakop sa 'Dutch East Indies' o 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Indonesia</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa kasalukuyan. Matagal nilang kinontrol ang ekonomiya ng bansa at 
																							nagtatag ng kompanyang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Dutch East India Company'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang patuloy na pakinabangan 
																							ang mga likas na yaman, hilaw na materyales, at mga panlasa (spices) na marami sa 
																							nasabing lugar.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkaroon ng taggutom sa Indonesia nang ipagamit ng mga Olandes ang ikalimang bahagi ng mga lupain ng mga magsasaka sa mga pananim na ipanluluwas nila.&nbsp; Dahil dito, si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Prinsipe Diponegoro</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng 
																							Java, isa sa malaking isla ng Indonesia, ay nanguna sa isang pag-aalsa na 
																							nagpasimula noong 1825-1830. Tinagurian siyang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Prince Liberator'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay 
																							sinuportahan ng mga magsasaka at ng mga mayayaman na nawalan ng pagkakataon 
																							na mag-ari ng mga lupa dahil sa batas kolonyal na pinatupad ng mga Olandes. Ang 
																							batas kolonyal na ito ukol sa pag-aari ng lupa ay pumabor lamang sa mga Tsino at 
																							mga Europeo sa pag-aari ng lupa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang pakikihamok ay naging daan sa paghina ng sandatahang panlakas 
																							ng mga dayuhan ngunit ito'y nasugpo ng mga Olandes noong 1830 hanggang sa siya'y 
																							mapilitang sumuko sa mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay ipinatapon sa isla ng Makassar sa Celebes at 
																							doon na namatay nang taong 1855. Hanggang sa kasalukuyan ay pinararangalan pa rin 
																							ng mga Indones ang kagitingan ni Prinsipe Diponegoro sa pamamagitan ng isang 
																							pamantasan na ipinangalan sa kanya sa Semarang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Acehnese</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng Hilagang Sumatra ay naglunsad din ng pakikidigma laban 
																							sa mga Olandes noong 1873-1908 sa pangunguna ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Teuku Umar</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Malaki ang naging 
																							gastos ng mga Olandes upang pigilan ang nasabing digmaan ngunit natalo man ang 
																							mga Indones ay hindi naman nito napigilan ang pagkalat pa ng iba't ibang kilusan sa 
																							paghahangad ng kalayaan dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga paaralang itinayo rin ng mga Olandes ay 
																							naging kasangkapan upang ang malaking bahagi ng populasyon ng Indonesia ay 
																							makapag-aral at marami sa kanila ang nakakamit ng mataas na posisyon sa 
																							pamahalaan. Sa mga nakapag-aral na ito ay mayroong naging kasangkapan sa 
																							pagnanais na panatilihin ang kanilang mga tradisyon at paniniwala laban sa kulturang 
																							dinala ng mga dayuhang mananakop. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagtatatag ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sarekat lslam</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa pangunguna nina Haji Samanhudi at Umar Said 
																							Tjokroaminoto sa Java ay naging daan upang pahinain ang monopolyo ng mga Tsino 
																							sa kalakalan sa Indonesia. Noong 1919 ay maraming bilang pa ng mga mangangalakal 
																							na Indones ang sumapi sa samahan na labis na ikinabahala ng mga Olandes kaya ito 
																							ay kanilang nilansag. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang layunin ng samahan ay ang mga sumusunod: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagpapatanyag ng mga 
																							pangkomersyong ginawa ng mga Indones,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pangkabuhayang suporta at pagtulong sa 
																							mga kasapi,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagpapataas ng pangkaisipan at materyal na pangangailangan ng mga 
																							Indones, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. proteksiyon sa relihiyong Islam.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Kilusang Propaganda</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at Himagsikang Pilipino</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Kaalinsabay ng pagpasok ng mga kaisipang liberal sa Pilipinas ay ang 
																							pagsisimula ng pag-usbong ng dalawang nasyonalismo. Unti-unting nagising ang 
																							kaisipan ng mga Pilipino ukol sa diskriminasyong pinairal sa bansa ng mga mananakop 
																							na nagresulta sa mga di makatarungan at makataong mga patakarang pinatupad. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Pinasimulan at nabuo ang </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Kilusang Propaganda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ng mga ilustrado at edukadong mga 
																							Pilipino na ang mga naging layunin ay ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. paghiling sa pagkakapantay-pantay ng mga 
																							Pilipino sa mga Kastila, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. maging lalawigan ang Pilipinas ng bansang Espanya, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. 
																							pagbabago sa pamamaraan ng pamamahala ng mga Kaslita. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pangunahin nilang 
																							ginamit ang papel at pluma, mga talumpati, at pamamahayag upang maiparating sa 
																							Espanya ang tunay na sitwasyon sa Pilipinas at humiling ng mga reporma. Naging kilala 
																							at tanyag sa kanilang mga sulatin at pamamahayag sina Jose Rizal, Marcelo H. Del 
																							Pilar, at Graciano Lopez Jaena. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinahayag nila sa kanilang mga sulatin ang kabulukan 
																							at kanser ng pamahalaang kolonyal at ang malabis na pang-aabuso ng mga prayle sa 
																							mga Pilipino. Isinulong din ng mga Pilipinong pari sa pangunguna ng tatlong paring 
																							martir ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipinisasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sekularisasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga parokya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sinasapantaha nilang 
																							paghawak ng mga parokya ay di tuluyang naisakatuparan sa dahilang tumutol ang 
																							Simbahang Katoliko na ang maaaring paghawak ng mga Pilipino sa mga parokya ay 
																							maaaring magpasimula ng kanilang pagbubuklod at pagkukuwestiyon sa 
																							kapangyarihan ng Simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mapangahas na mga nobelang Noli Me Tangere at 
																							El Filibusterismo na isinulat ni Jose Rizal ay naging mabisang instrumento upang 
																							pukawin ang damdaming makabansa ng mga Pilipino.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanilang kahilingan na reporma para sa Pilipinas ay naisantabi lamang. Kaya ang 
																							tunay na kahulugan ng kalayaan ay isinakatuparan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Katipunan</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang Katipunan noong 
																							una ay nagsilbing sikretong organisasyon laban sa pamumuno ng mga Kastila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamumuno ng Supremo na si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Andres Bonifacio</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay minithi ng mga Katipunero ang 
																							tuluyang separasyon at paglaya sa pamahalaang kolonyal. Gumamit sila ng 
																							pakikihamok at himagsikan upang makamtan ang minimithing kalayaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rebolusyong 1896</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay lumaganap sa buong kapuluan at nagsilbing repleksiyon sa mga 
																							Kastila sa nais na paglaya ng mga Pilipino. Taong 1898 ay lumaya ang mga Pilipino sa 
																							mga Kastila at naging daan sa pagbubuo ng nasyon-estado.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kilusang nasyonalismo ay nagpatuloy pa rin maging sa ilalim ng 
																							pananakop ng mga Amerikano. Ito'y karaniwang makikita sa aspeto ng panitikan at 
																							literatura gaya ng mga dula at kuwentong makabayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagamat nakipagtulungan ang 
																							ibang lider na Pilipino, ninais pa rin ng nakararaming lumaya at makitang tuwirang 
																							pinatatakbo ang pamahalaan ng mga Pilipino. Ang Pilipinas ang pinakaunang bansa sa 
																							Asya na lumaya sa kamay ng mga mananakop pagkatapos ng Ikalawang Digmaang 
																							Pandaigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ipinakitang pagtutol at paglaban ng mga Pilipino sa mga mananakop ay 
																							lubhang napakahalaga sa kasaysayan ng nasyonalismo sa Asya. Naging modelo sa 
																							mga bansang sakop na kumilos at labanan ang mga mananakop.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Nasyonalismo sa Vietnam</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at si Ho Chih Minh</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Naging kabilang sa teritoryong French Indo-Tsina ang mga kasalukuyang bansa 
																							ng Cambodia, Laos, at Vietnam. Sa Vietnam o sa kahariang Annam umusbong ang 
																							marubdob na paghahangad ng kalayaan laban sa mga dayuhang Pranses.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nagsilbing 
																							inspirasyon sa mga Vietnamese ang Rebelyong Boxer sa Tsina na ang naging 
																							pangunahing layunin ay ang paalisin ang mga dayuhan at hadlangan ang pagpasok ng 
																							Kristiyanismo. Nagnais silang lumaya sa pamamahala ng mga Pranses na sa 
																							mahabang panahon ay pinakinabangan ang kanilang natural na kapaligiran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pagtatatag ng Partido Kuomintang sa Tsina at pagbabago ng sistema ng 
																							pamumuhay nila tungo sa Komunismo ay nagbigay muli ng lakas ng loob sa mga 
																							Vietnamese upang tahakin ang landas sa paglaban sa mga dayuhang mananakop. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pagtatatag ng Partido ng mga Nasyonalistikong Annamite noong 1927 ay 
																							naging pasimula sa kanilang paghahangad ng kalayaan. Isa sa naging kilala at 
																							rebolusyonaryong lider ng kilusan ay si Nguyen-Ai-Quoc o Ho Chi Minh. Nang lumaon, si 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Ho Chih Minh  
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay naging punong ministro (1945-55) at pangulo (1945-69) ng 'Democratic Republic of Vietnam'. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Sinalamin ni Ho Chih Minh ang 
																							kalayaan sa pamamagitan ng pagtanggap sa pamamaraang komunismo. Nilayon nito 
																							ang pagbabawas ng pagbubuwisan, redistribusyon ng mga lupa, at pag-alis ng 
																							pwersahang pakikilahok sa lakas-militar ng mga Vietnamese sa pwersa ng Pransiya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Pinalakas ni Ho Chih Minh ang kilusan dahil nais nitong muling kunin ang Hanoi at 
																							Saigon sa mga dayuhang mananakop at isunod ang deklarasyon ukol sa Repubilka ng 
																							Vietnam. Naging isang malaking pagkabigla sa panig ng pwersang Pranses ang 
																							ipinakitang pakikihamok ng mga Vietnamese sa ilalim ng pamumuno ni Ho Chih Minh. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Dahil dito ay dagliang nagpatawag ng isang pagpupulong ang Pransiya sa Potsdam, 
																							Alemanya kasama ang kanyang mga kaalyansang bansa. Ang ginawang ito ng 
																							Pransiya ay di nagdulot ng mabuti para sa paningin ng mga Vietnamese. Bumangon 
																							ang digmaang sibil sa Timog at Hilagang Vietnam.  
																							</font>
																							<div style="position: absolute; top: -1999px; left: -1988px;" id="stcpDiv">
																								<font face="Verdana" style="font-size: 13pt">Vietnam would become an independent nation, formally ending 75 years of French colonialism. The former French colonies Cambodia and Laos would also given their independence - See more at: http://alphahistory.com/vietnamwar/geneva-accords-of-1954/#sthash.PwZAZ24B.dpuf</font></div>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1954 sa Geneva, nagkaroon ng kasunduang palalayain na ng Pranses ang Vietnam, Cambodia at Laos.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Iba-iba man ang pamamaraang ginamit ng mga bayani at punong 
																							tagapagpasunod ay masasalamin natin ang marubdob na paghahangad ng kalayaan.</font></td>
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