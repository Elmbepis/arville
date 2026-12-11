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
<title>Pangunguwalta at Katiwalian - Araling Panlipunan sa KPluz.com</title>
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
										Pangunguwalta at Katiwalian</font></span></p>
										<p align="center" style="margin:0 140px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										(Graft and Corruption) </font></span></p>
										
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
														Kahulugan ng Pangungu-</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														walta
														at Katiwalian</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">katiwalian</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'corruption'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa paggamit ng kapangyarihan o katungkulan sa pamahalaan&nbsp; o pagkakanulo ng isang pampublikong opisyal ng pagtitiwala ng publiko para matugunan ang isang personal na pangangailangan o pribadong interes. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pangunguwalta</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'graft'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay tumutukoy sa pagkuha ng pera o anumang kapakinabangan sa isang paraang masama o kahina-hinala. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samakatuwid, ang katiwalian ay tumutukoy sa mga mapanlinlang na gawain&nbsp; sa loob ng gobyerno habang ang pangunguwalta ay tumutukoy sa mga masasamang gawain upang kumita ng pera o makakuha ng kapakinabangan sa pangkalahatan, kabilang na ang pribadong sektor. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil kadalasan ay may kasabwat na pribadong tao o mga tao ang isang taga-gobyerno kung gumagawa ito ng katiwalian, ang pangunguwalta at katiwalian ay karaniwang na ring magkasama sa mga pananalita ukol dito. Ito ang dahilan kung bakit madalas nating marining ang katagang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'graft and corruption'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
														Iba't Ibang Anyo ng 
														Pangu-</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														nguwalta at Katiwalian</font></b>											</div>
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
																							<p style="margin:0 30px; " align="center">&nbsp;<p style="margin:0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pang-aabuso sa Kapangyarihan</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pang-aabuso sa diskresyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang hindi angkop na paggamit ng kapangyarihan ng isang tao upang gumawa ng isang desisyong hindi katanggap-tanggap o hindi makatarungan. Isang halimbawa nito ang pagpapa-walang-sala ng isang hukom sa isang kriminal na nagbayad sa kanya kahit malakas ang ebidensiya laban dito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">paglalako ng impluwensiya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang ilegal na paggamit ng kapangyarihan ng isang tao sa pamahalaan upang magkaloob ng mga pabor sa ibang tao nang may kapalit na kabayaran. Ang mga tiwaling pinuno ay nagtatakda rin ng mga kautusan o atas na ang layunin ay makinabang ang sarili, mga kamag-anak, o ilang pinapaborang indibidwal.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pakikipagsabwatan</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">kolusyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">pakikipagsabwatan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang paggawa ng kasunduang lihim at ilegal sa pagitan ng dalawa o higit pang mga partido.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginagawa ito upang limitahan ang bukas na kompetisyon sa pamamagitan ng pandaraya, pagliliko, o panloloko ng iba sa mga karapatan nito o magkamit ng isang layuning ipinagbabawal ng batas na tipikal sa pamamagitan ng pandaraya o pagkakamit ng hindi patas na kalamangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay kasunduan sa mga kompanya o indibidwal na hatiin ang pamilihan, magtakda ng mga presyo, limitahan ang produksiyon o limitahan ang mga oportunidad. Ito ay maaaring kasangkutan ng pagtatakda ng sahod, mga kickback o maling pagkakatawan sa indepediyensiya ng relasyon sa pagitan ng mga magkakasabwat na partido. Sa mga terminong legal, ang lahat ng mga akto na naapektuhan ng kolusyon ay itinuturing na walang bisa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pagmamanipula ng presyo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'price fixing'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang kasunduan sa pagitan ng mga kalahok sa parehong panig ng isang pamilihan na bumili o magbenta lamang ng isang produkto o 'commodity' sa isang itinakdang presyo o panatilihin ang mga kondisyon ng pamilihan sa gayong ang presyo ay napapanatili sa isang ibinigay na lebel sa pamamagitan ng pagkokontrol ng suplay at pangangailangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pagmamanipula ng alok</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'bid rigging'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang anyo ng pandaraya kung saan ang isang kontratang pangkalakalan ay ipinangangako sa isang kasabwat na partido kahit may iba pang mga partidong nagtatanghal din ng alok na maaaring mas maganda pa kaysa sa alok ng kasabwat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang anyo ng pakikipagsabwatang ito ay ilegal sa karamihan ng mga bansa. Ito ay isang anyo ng pagtatakda ng presyo at pagtatalaga ng pamilihan na karamihan ay sinasanay kung saan ang mga kontrata ay tinutukoy ng isang pagtawag sa mga nag-aalok halimabawa sa kaso ng mga kontratang konstruksiyon ng pamahalaan.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pagnanakaw sa Kabang Yaman ng Bansa</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagnanakaw sa kabang-yaman ng bansa ay tumutukoy sa paglustay ng mga pondong pampublikong ipinagkatiwala sa pamahalaan. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">paglustay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang aktong paggastos ng pera ng bayan sa isang bagay na hindi pinag-ukulan nito. </font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang simpleng kahulugan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">pandarambong</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'plunder'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ganito: pagkakamit ng sinumang pampublikong opisyal ng tinipon o kabuuang halagang hindi bababa sa limampung milyong piso (P50,000,000.00) mula sa pera ng bayan. </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ilan sa mga paraang ginagamit sa pagkakamit ng 'ill-gotten wealth' ay:</font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. tuwirang pagnanakaw ng pondong pampubliko,</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. paglustay, paglipat, o hindi angkop na paggamit ng mga pondong pampubliko,</font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. direkta o hindi direktang pagtanggap ng salapi o anumang serbisyo, regalo, o pakinabang mula sa anumang entidad na may kaugnayan sa anumang kontrata o proyekto ng pamahalaan,</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. ilegal na pagpapadala o pagbibigay kaninuman ng anumang pag-aari ng pamahalaan,</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. ilegal na pagkakamit o pagtanggap,&nbsp; direkta man o hindi, ng anumang stock, ekwidad, o&nbsp; interes sa anumang negosyo, at</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. paglikha ng agrikultural, industriyal, o komersyal na mga monopolyo upang makinabang ang mga partikular na tao o mga espesyal na interes.</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Panunuhol at Pagtanggap ng Suhol</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">panunuhol</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa pagbibigay ng salapi o regalo na nagpapabago ng pag-aasal ng tumanggap nito. Ang salapi o regalo na ibinibigay sa tumatanggap ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'suhol'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.&nbsp; Ang kadalasang binibigyan ng suhol ay mga taong may kapangyarihang gumawa ng isang mahalagang desisyon o magpatupad ng isang proseso o proyekto sa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'kickback'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang uri ng suhol na may anyong komisyon mula sa isang pinagkakitaang proyekto. sa gawaing ito, ang tiwaling opisyal ay tutulong sa pagpapatupad ng isang proyektong mapagkakakitaan ng isang ngeosyante. Palihim na makakakuha ng 'kickback' ang tiwaling opisyal kapag nabayaran na ang negosyante.</font></td>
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
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 20px; margin-bottom: 0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pagtangkilik o Pagpapadrino</font></span></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pagtangkilik</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">pagpapadrino</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang pagbibigay ng isang opisyal ng anumang suporta sa isang taong naghahangad makakuha ng puwesto, proyekto, o serbisyo sa pamahalaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang halimbawa ng pagpapadrino ang pagrerekomenda ng isang tao sa isang puwesto sa pamahalaan. Ang gawaing ito ay maaaring maging katanggap-tanggap kung ang naluklok sa puwesto ay ang taong pinakaangkop malagay sa puwestong iyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay itinuturing na korupsiyon kung ang mga walang kakayahan ang nailuluklok sa puwesto bilang kabayaran sa pagsuporta niya sa nagluklok sa kanya sa puwesto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagbibigay ng isang opisyal ng mga trabaho o puwesto sa pamahalaan sa kanyang mga kapamilya o kamag-anak ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'nepotismo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpabor ng isang opisyal sa mga kaibigan nito lalo na sa larangan ng pagnenegosyo ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'kronyismo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pangingikil</font></span><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangingikil o 'extortion' ay ang paghingi ng pera ng mga may katungkulan sa pamahalaan sa isang taong natatakot sa kanilang kapangyarihang magpataw ng anumang kaparusahan o pumigil sa isang serbisyo.</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kalimitan, ang taong kinikikilan ay may atraso sa pamahalaan, may serbisyong kailangang-kailangan, o binintangan ng isang mabigat na krimen.&nbsp; Napipilitan siyang magbigay ng pera upang hindi maparusahan o di kaya'y makatanggap pa rin ng serbisyong kanyang kinakailangan.</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagama't nahahawig sa isa't isa, ang pangingikil ay iba sa panunuhol dahil ito ay isang gawain kung saan ang tiwaling opsiyal ang pasimuno.</font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangingikil ay pinakalaganap&nbsp; rampant in agencies issuing clearances, and other documents, those involved in the recruitment of personnel, or those performing services that directly favor ordinary citizens.</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p></td>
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
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 20px; margin-bottom: 0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pandaraya sa Halalan</font></span></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pandaraya sa halalan o ang ilegal na panghihimasok sa proseso ng isang halalan ay maituturing din na isang anyo ng katiwalian. Ang mga akto ng pandaraya ay nakaaapekto sa mga bilang ng boto upang manalo sa halalan ang isang taong hindi karapat-dapat maupo sa puwesto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kabilang sa mga pandarayang ito ang pagsupil at pagpaslang ng mga katunggali, pagsabotahe ng mga balota, at pagbili o panunuhol ng mga botante.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag nanalo na ang kandidatong nandaya, maaaring paboran na nito ang lahat ng mga taong tumulong sa kanyang pandaraya.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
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