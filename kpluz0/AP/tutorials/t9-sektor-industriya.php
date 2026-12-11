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
<title>Ang Sektor ng Industriya - Araling Panlipunan sa KPluz.com</title>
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
										Ang Sektor ng Industriya</font></span></p>
										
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas, ayon kay Norio Usui ng 'Asian Development Bank' (ADB), ay may malusog na sektor ng paglilingkod na sandigan ng ating ekonomiya. Subalit kailangan ng bansa na magkaroon ng ganoon ding kalakas na sektor ng industriya upang makapagbukas ng mas maraming pagkakataon na makahanap ng trabaho ang mga mamamamayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay isang pagpapatunay na ang sektor ng industriya ay isang mahalagang bahagi upang matamo ang kaunlaran. Pangunahing layunin nito ay maiproseso ang mga hilaw na materyal o sangkap na materyal upang makabuo ng mga produktong ginagamit ng tao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karaniwang nagmumula sa industriya ang mga hilaw na materyal upang mabuo ang mga produktong maaaring ipagbili sa mga mamimili o gamitin bilang bahagi ng isang produkto tulad ng tornilyo sa kotse. Bunga nito, nakapagbibigay ang sektor na ito ng trabaho sa maraming Pilipino.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ikatlo ang industriya sa nakapagbibigay ng trabaho sa mga mamamayan. Higit itong mababa kumpara sa agrikultura at paglilingkod. Ang karagdagang dami rin na napapabilang dito ay mas maliit kaysa sa potensiyal na kaya nitong tanggapin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Philippine Statistics Office, noong 2015 ay 16.5% lamang ng lakas-paggawa ng Pilipinas ang nasa sektor ng industriya habang 28% naman ang nasa agrikultura. Nasa sektor ng paglilingkod ang 55.5% ng lakas-paggawa ng ating bansa.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabila nito, kinakailangan pa ang ibayong pagtutok upang maging maayos at malusog ang sektor ng industriya. Kung magiging malakas ang sektor, higit na maraming tao ang magkakaroon ng hanapbuhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mataas na kita ng ekonomiya ay higit na mararamdaman kung ang halos lahat ng mamamayan ay<br>
																							mayroong pinagkakakitaan. Ang bansa na may mataas na pag-unlad sa kanilang kabuuang kita ay inaasahan na makapaghahatid ng mas maayos na buhay para sa mga mamamayan.</font></td>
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
														<b>ng&nbsp; Industriya</b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sektor ng industriya ay nahahati sa mga sumusunod na sekondaryang sektor: pagmimina, konstruksyon, pagmamanupaktura, at 'utilities'.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagmimina</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pagmimina </font><font face="Verdana" style="font-size: 13pt" color="#333333">ang sekondaryang sektor na kung saan ang mga metal, di-metal, at enerhiyang mineral ay kinukuha at dumadaan sa proseso upang gawing tapos na produkto (halimbawa ay hikaw na gawa sa ginto) o kabahagi ng isang yaring kalakal (halimbawa ay tornilyo para sa kotse). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mismong produkto, hilaw man o naproseso na, ang nagbibigay ng kita para sa bansa. Ang wastong paggamit ng mga yamang mineral ay maaaring magdala ng higit na kaunlaran sa bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagmamanupaktura </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa diksiyonaryong Macquarie, ang salitang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'pagmamanupaktura'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa paggawa ng mga produkto sa pamamagitan ng manual labor o ng mga makina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dagdag dito, inilarawan din ng Australian and New Zealand Standard Industrial Classification (ANZSIC) na nagkakaroon ng pisikal o kemikal na transpormasyon ang mga materyal o bahagi nito sa pagbuo ng mga bagong produkto.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama rito ang pagmamanupaktura ng pagkain, inumin, tela, damit, mga produktong gawa sa balat at goma, papel, muwebles, mga kemikal, mga makinarya, 'electronics', at marami pang iba.&nbsp; </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Konstruksyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa sekondaryang sektor na </font><font face="Verdana" style="font-size: 13pt" color="#990000">konstruksyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang mga gawaing tulad ng pagtatayo ng mga gusali, estruktura at iba pang land improvements gaya ng tulay, kalsada at iba pa bilang bahagi ng serbisyo publiko ng pamahalaan sa mga mamamayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama rin sa sekondaryang sektor na ito ang probisyon sa pagbibigay ng serbisyong teknikal at konstruksiyon tulad ng pagsasaayos at pagmimintina kasama na rin ang ang personal na konstruksiyon ng mga tirahan. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">'</font></span><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Utilities'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sekondaryang sektor na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'utilities'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay binubuo ng mga kumpanyang ang pangunahing layunin ay matugunan ang pangangailangan ng mga mamamayan sa tubig, kuryente, at gas. Sa sekondaryang sektor na ito, malaki ang papel ng pamahalaan upang masiguro ang maayos na serbisyo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasama sa mga tungkuling ito ang paglalatag ng mga imprastruktura at angkop na teknolohiya upang maihatid ang nararapat na serbisyo sa lahat ng tao. Ito ay bilang paninigurong ang bawat mamamayan ay maaabot ng mga nasabing serbisyo.</font></td>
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
														Kahalagahan ng&nbsp; 
														Industriya</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pangkalahatan, ang sektor ng industriya ay isang mahalagang bahagi ng ekonomiya ng bansa. Ang bansa, ayon sa artikulo mula sa Economy Watch, ay ikatatlumpu't dalawang (32) bansa na may pinakamalaking ekonomiya sa mundo at may GDP na US$188.719B noong 2010. Dahil dito, ang Pilipinas ay may napakalaking potensiyal upang maging ganap na industriyalisado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dagdag ni Ginoong Usui ng ADB, &quot;ang Pilipinas ay maaaring maging pangunahing lokasyon ng produksiyon sa Asya. Sa panahon na naghihigpit ang pamilihan ng manggagawa sa ibang mundo, at habang patuloy na bumabangon pa lamang mula sa mga kalamidad ang ibang bansa at sa gitna ng patuloy na pagtaas ng presyo ng Yen, ang Pilipinas ay may isang napakalaking pagkakataon upang makaakit ng mga dayuhang mamumuhunan. Inaasahang ang tagumpay ay hindi malayo para sa mga Pilipino&quot;.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit ang inaasahang paglaki ng papataas na kontribusyon ng sektor sa kabuuang kita ng bansa pagkalipas ng 2010 dahil na rin sa mataas na GDP ng bansa. Katulad ng nabanggit, ang sektor na ito, kung maisasaayos at mapalalakas, higit na maraming Pilipino ang mabibigyan ng trabaho, mula sa pinakamababa hanggang sa pinakamataas na mga posisyon. Sa gayon, asahang ang pagbuti ng ekonomiya ay mararamdaman ng nakararaming mamamayan dahil sa mga pagkakataong maibibigay sa kanila.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang paghahangad ng maraming bansa na matamo ang kaunlaran. Karaniwang iniuugnay ang industriyalisasyon sa kaunlaran ng isang bansa. Ito ay alinsunod sa modernization theory ni Walt Rostow batay sa artikulo ni Peter Kasanda na nagsaad na ang kaunlaran ay matatamo kung susundan ang mga dinaraanang na proseso ng mga mauunlad na bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon naman sa batayang aklat ng Araling Panlipunan IV nina Balitao et al. (2012) na kanilang hinalaw sa mga kanluraning ekonomista, ang kaunlaran ay maaaring maganap kung magkakaroon ng transpormasyon ang isang lipunan mula sa &quot;pagiging rural, agricultural, atrasado, at mapamahiin patungong urban, industriyal, progresibo, at modern&quot;. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paniniwalang ito ay naging isang mainit na paksa sa maraming panig ng mundo dahil sa magkakaibang paniniwala at kalagayan. Ang isang debate tungkol sa teorya ay batay sa hindi magkakaparehong katangian ng mga bansang papaunlad. Ngunit sa anumang kaparaanan, malinaw ang mensahe na ninanais ng bawat bansa, ito ang makamit ang kaunlaran na mayroon ang mayayamang bansa tulad ng Japan, Singapore, Switzerland, at iba pa.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon kina Balitao et al. (2012), may kaukulang kahulugan ang konsepto ng industriyalisasyon. &quot;Hindi lamang ito nangangahulugan ng paggamit ng mga makinarya at pag-unlad ng mga industriya. Higit sa lahat, tinutukoy nito ang pagbabagong teknolohikal na sinasabayan ng mga pagbabagong pangkultura, panlipunan, at pansikolohiya. Nagpapakita ito ng pagtanggap ng isang kaayusang teknolohikal sa halip na panatilihin ang isang kaayusang tradisyonal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinakatiyak na katibayan ng industriyalisasyon ang pag-ikot ng industriyal na pagawaan. Masasabing may kaunlarang pang industriya kung lubos na napakilos ang lahat ng mga pabrika at may mataas na bahagdan ng mga taong kabilang sa lakas-paggawa.&quot;</font></td>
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
														ng&nbsp; Industriya</font></b></p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Policy Inconsistency</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kahinaan ng pamahalaan sa pagpapatupad ng mga matatatag na polisiyang susuporta sa pagpapalakas ng sektor ng industriya ang isa sa mga dahilan sa pagkawala at pag-iwas ng mga mamumuhunan sa bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nangyari ito sa panahon na ang mga bansang China at Vietnam ay mayroong murang lakaspaggawa at mas madaling regulasyon sa pagnenegosyo. Dahil dito, mas maraming mga mamumuhunan ang naging interesadong magtayo ng kanilang mga negosyo sa dalawang bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Inadequate Investment</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamumuhunan ay mahalaga upang malinang ang teknolohiya at mapalakas ang kasalukuyang industriya. Kung may sapat na kakayahang pinansiyal, mas madali sa isang bansa na magbago ng negosyo at magpokus sa mga produktong may mataas na demand. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mababang antas ng pamumuhunan sa Pilipinas kumpara sa mga karatig bansa, naging mahirap para sa mga negosyante na mapalakas ang teknolohiya o magbago ng mga produktong ginagawa. Ito ay sa kabila ng pagkakaroon ng mataas na demand sa mga makabagong gadyet sa buong mundo. Nagdulot ito sa mabagal na pagtaas ng kita mula sa industriya.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Macroeconomic Volatility and</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Political Instability</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kahinaan ng mga elemento ng makroekonomiks at ang kaguluhang politikal sa bansa sa iba't ibang panahon ay nagtulak sa mga lokal at dayuhang mamumuhunan na huwag magnegosyo sa bansa. Bunga nito ang mababang antas ng pamumuhunan na nagresulta sa matamlay na industriya at mabuway na ekonomiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagiging sanhi rin ito ng pagbaha na sumisira sa libo-libong ektaryang pananim taon-taon. Naapektuhan din ng pagkaubos ng mga watershed ang suplay ng tubig na ginagamit sa irigasyon ng mga sakahan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkaubos ng kagubatan ay nagdudulot din ng pagguho ng lupa. Dahil sa kawalan ng mga puno, natatangay ng agos ng tubig ang lupa sa ibabaw, kasama ang sustansiya nito. Hindi nagiging produktibo ang mga pananim na itinatanim dito.</font></td>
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
														Epekto ng 
														Industriyalisasyon</font></b></p>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kaugnayan ng industriyalisasyon sa kaunlaran, ayon sa mga ekonomistang tulad nina Adam Smith (1776), Marx, Engels (1848) at John Willamson (1990), ang patuloy na motibasyon ng maraming bansa na mapataas ang produksiyon ng sektor ng ekonomiya. Ngunit ayon din sa kanila, sa kabila ng mga benepisyo na dala ng industriyalisasyon sa buhay ng mga mamamayan, marapat na makita rin ang epekto nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mangangailangan ng kritikal na pag-unawa at pagninilay upang mapagtimbang ang kahalagahan at epekto ng industriyalisasyon at ang pangmatagalang implikasyon nito sa lipunan at sa bawat isa.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa mga ekonomistang nabanggit sa itaas, ang industriyalisasyon ay nakapagdudulot ng mataas na antas ng polusyon, hindi pagkakapantay ng kalagayang pang-ekonomiko, at ang pagbaba ng pagkakaisa sa mga miyembro ng komunidad dahil sa paglakas ng kumpetisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nabanggit din sa batayang aklat na isinulat nina Balitao et al. (2012) na ang polusyon at pagkasira ng kapaligiran ay masyadong mabilis dulot ng industriyalisasyon. Samantala, batay naman kay Williamson (1999), na binanggit sa dyornal nina Federman at Levine (2005), ang industriyalisasyon ay maaari ring maging dahilan upang bumaba ang bilang ng mga mag-aaral sa paaralan dahil nahihikayat silang magtrabaho sa halip na tapusin ang kanilang pag-aaral.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mga masasamang epektong maaaring maidulot ng industriyalisasyon, dapat maging mapanuri at matalino ang pamahalaan. Totoong maraming benepisyo kapag nakamit ng bansa ang kalagayang industriyal na karaniwang nakaugnay sa kaunlaran. Ngunit kailangan ding maunawaan at makilala ang mga negatibong epekto nito, higit kung ang isang bansa ay may kahinaan sa mga regulasyon na ipinatutupad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan ay may responsibilidad na pangalagaan ang limitadong likas na yaman ng bansa upang masiguro na maiingatan ang mga ito. Gayundin naman, dapat na maikintal sa mga mamamayan na ang bawat isa ay katuwang ng pamahalaan sa pagtataguyod at pagiingat ng ating yamang likas dahil kapag napabayaan, maaaring wala nang magamit pa ang susunod na henerasyon ng mga Pilipino.</font></td>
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