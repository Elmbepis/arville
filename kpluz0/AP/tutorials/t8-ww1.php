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
<title>Ang Unang Digmaang Pandaigdig - Araling Panlipunan sa KPluz.com</title>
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
										Ang Unang Digmaang Pandaigdig</font></span></p>
										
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
														Mga Sanhi ng Unang</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Nasyonalismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang damdaming nasyonalismo ay nagbubunsod ng pagnanasa ng mga tao upang maging malaya ang kanilang bansa. Kung minsan, ito ay lumalabis at nagiging panatikong pagmamahal sa bansa. Halimbawa, ang mga Junker, ang aristokrasyang militar ng Germany, ay naniwalang sila ang nangungunang lahi sa Europe. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga bansang masidhi ang paniniwalang karapatan nilang pangalagaan ang mga kalahi nila kahit nasa ilalim ng kapangyarihan ng ibang bansa. Isang halimbawa ay ang pagnanais ng Serbia na angkinin ang Bosnia at Herzegovina na nasa ilalim ng Austria. Kabilang pa rito ay ang pagkamuhi ng mga Serbian dahil sa mahigpit na pamamahala ng Austria. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Marami rin sa mga estado ng Balkan na Greek Orthodox ang relihiyon, at ang pananalita ay tulad ng mga Ruso. Itong dahilan ng Russia upang makialam sa Balkan. Gusto ring maangkin ng Russia ang Constantinople upang magkaroon siya ng daungang ligtas sa yelo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang dako, nais angkinin ng Italya ang Trent at Triste na sakop din ng Austria. Ang France naman ay nagnais ding maibalik sa kaniya ang Alsace-Lorraine na inangkin ng Germany noong 1871 bunga ng digmaan ng France at Prussia. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Imperyalismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">imperyalismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang kaisipan at gawain ng isang bansa kung saan nang-aangkin ito ng mga kolonya upang mapalawak ang teritoryo nito at mapalawig nito ng pambansang kapangyarihan at pag-unlad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-uunahan ng mga makapangyarihang bansa na sumakop ng mga lupain at magkaroon ng kontrol sa pinagkukunang-yaman at kalakal ng Africa at Asia ay lumikha ng samaan ng loob at pag-aalitan ng mga bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, sinalungat ng Britanya ang pag-angkin ng Germany sa Tanganyika (East Africa) sapagkat balakid ito sa kanyang balak na maglagay ng transportasyong riles mula sa Cape Colony patungong Cairo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinangka namang hadlangan ng Germany ang pagtatatag ng French Protectorate sa Morocco sapagkat naiinggit ito sa mga tagumpay ng France sa Hilagang Aprika. Sa gitnang silangan, nabahala ang Inglatera sa pagtatatag ng Berlin-Baghdad Railway sapagkat ito'y panganib sa kaniyang lifeline patungong India. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagpapalawak ng hangganan ng Austria sa Balkan ay tumawag ng pansin at mahigpit na pagsalungat ng Serbia at Russia. Naging kalaban din ng Germany ang Britanya at Hapon sa pagsakop sa Tsina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi nasiyahan ang Germany at Italya sa pagkakahati-hati ng Aprika sapagkat kaunti lamang ang kanilang nasakop samantalang malaki ang nabahaging nakuha ng Inglatera at France.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Militarismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mapangalagaan ang kani-kanilang teritoryo, kinakailangan ng mga bansa sa Europe ang mahuhusay at malalaking hukbong sandatahan sa lupa at karagatan, gayundin ang pagpaparami ng armas. Ito ang naging ugat ng paghihinalaan at pagmamatyagan ng mga bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsimulang magtatag ng malalaking hukbong pandagat ang Germany. Ipinalagay na ito'y tahasang paghamon sa kapangyarihan ng Inglatera bilang Reyna ng Karagatan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagbuo ng mga Alyansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa inggitan, paghihinalaan, at lihim na pangamba ng mga bansang makapangyarihan, dalawang magkasalungat na alyansa ang nabuo - ang Triple Entente at ang Triple Alliance. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Triple Entente</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang alyansang binuo ng Russia, France, at Great Britain noong 1907. Ang kahulugan ng 'triple entente' ay &quot;pagkakaibigan, pagkakaunawaan, at pakikipagsunduan.&quot; Sa ilalim ng alyansa, nangako ang bawat kasapi na magtutulungan sakaling may magtangkang sumalakay sa kanilang bansa. Nais din ng alyansang pantayan ang lakas ng Triple Alliance. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Triple alliance</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay isang lihim na alyansang binuo ng Germany, Austria-Hungary, at Italy noong 1882. Dati nang magkakampi ang Germany at Austria-Hungary. Nais ding mapigilan ng Germany ang impluwensiya ng karibal nitong Russia sa mga teritoryong Balkan. Sumapi ang Italya sa kanila upang makakuha ng suporta laban sa France. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Hague Court of Arbitration ay itinatag noong 1899 upang mabawasan ang tensyon sa pagitan ng mga magkakalabang bansa nguni't hindi ito naging mabisa dahil hindi naman obligado ang anumang bansang mapasailalim dito. Ang pangalawang pagpupulong sa Hague ay noong 1907 na iminungkahi ni Pangulong Theodore Roosevelt ay nabigo rin.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Verdana" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Verdana" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagsiklab </font></b>
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														ng </font></b></font><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Unang</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang 
														Pandaigdig</font></b></p>											</div>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Simula ng Unang</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Digmaang Pandaigdig</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Hunyo 28, 1914, pinatay ng Bosnian na si Gavrilo Princip si Archduke Franz Ferdinand ng Austria-Hungary at ang asawa nitong si Sophie&nbsp; habang sila ay naglilibot sa Bosnia. Ang Bosnia ay sakop noon ng Imperyong Austria-Hungary.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagalit ang Austria-Hungary at humingi ng pagpapaliwanag sa Serbia.&nbsp; Hindi naging katanggap-tanggap ang tugon ng Serbia kaya't nagdeklara ng digmaan ang Austria-Hungary laban dito noong Hulyo 28, 1914.&nbsp; Agad na kumilos ang Russia upang ipagtanggol ang Serbia.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang pagtatanggol sa Austria-Hungary, binalaan ng Germany ang Russia na huwag makialam. Hindi nagpapigil ang Russia kaya nagdeklara rin ng digmaan ang Germany laban dito noong Agosto 1, 1914. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagdeklara rin ng digmaan ang Germany laban sa France noong Agosto 3. Noong Agosto 4, nagdeklara naman ng digmaan ang United Kingdom laban sa Germany. Agosto 6 nang magdeklara ng digmaan ang Austria-Hungary laban sa Russia.&nbsp; Nagdeklara rin ng digmaan ang Serbia laban sa Germany noong araw na iyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dumami na nang dumami ang mga bansang sumali sa digmaan hanggang tuluyan nang lumaki ang Unang Digmaang Pandaigdig. Bagama't nanatiling 'neutral' ang Estados Unidos noong una, napasali na rin ito sa digmaan noong Abril 6, 1917 upang tumulong sa mga kaalyado nito.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Digmaan sa Kanluran</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito naganap ang pinakamainit na labanan noong Unang Digmaang Pandaigdig. Ang bahaging nasakop ng digmaan ay mula sa hilagang Belgium hanggang sa hangganan ng Switzerland. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumusob sa Belgium ang hukbong Germany at ipinagwalang-bahala nitong huli ang pagiging neutral na bansa nito. Ito ang paraang ginamit nila upang malusob ang France. Ngunit sila'y inantala ng magiting na pagsasanggalang ng mga Belgians sa Leige.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Digmaan sa Silangan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumusob ang Russia sa Prussia pangunguna ni Grand Duke Nicholas, pamangkin ni Czar Nicholas II. Ngunit nang dumating ang saklolo ng Germany, natalo ang hukbong Ruso sa Digmaan ng Tannenberg. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtagumpay ang Hukbong Ruso sa Galicia. Ngunit hindi nagtagal ang tagumpay nila. Sila ay pinahirapan ng mga Aleman sa Poland. Dito tuluyang bumagsak ang hukbong sandatahan ng Russia. Ang sunod-sunod nilang pagkatalo ang naging dahilan ng pagbagsak ng dinastiyang Romanov noong Marso 1917 at ang pagsilang ng Komunismo sa Russia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang makaiwas ang Russia sa patuloy na pakikidigma, nakipagkasundo si Lenin sa mga kalaban nila sa pamamagitan ng paglagda sa Treaty of Brest-Litovsk noong 1918 na nagbigay-daan sa isang 'armstice'.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Digmaan sa Balkan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumapi ang Bulgaria sa Central Powers noong Oktubre, 1915. Nagdeklara ito ng digmaan laban sa Serbia noong Oktubre 14, 1915. Nagdeklara ng digmaan ang United Kingdom at France laban sa Bulgaria sa mga sumunod na araw.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa taong 1916, karamihan sa mga estado ng Balkan ay napasailalim na ng Central Powers. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Italy naman ay hindi agad pumasok sa digmaan. Abril 26, 1915 na nang sumali ito rito.&nbsp; Imbes na kampihan ang mga kasapi nito sa Triple Alliance na Germany at Austria-Hungary, sumapi ito sa Triple Entente ng Russia, France, at Britain. Ginawa ito ng Italy matapos itong pangakuan ng Britain ng malawak na teritoryo.&nbsp; Sa kasamaang-palad, hindi nasunod ang lahat ng ipinangako rito kahit na napakalaking pinsala ang natamo nito sa digmaan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Digmaan sa Karagatan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa unang bahagi ng digmaan ay nagkasubukan ang mga hukbong pandagat ng Germany at Britanya. ang Naitaboy ng mga barkong pandigma ng Germany mula sa Pitong Dagat (Seven Seas) lakas pandagat ng Britanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dumaong ang bapor ng Germany sa Kanal Kiel at naging mainit ang labanan. Makapangyarihan ang hukbo ng mga alyado sa dagat. Sa kabilang dako, ang mabibilis na raider at mga submarinong U-boats ng kanilang kalaban ay nakagawa ng malaking pinsala sa kalakalang pandagat ng mga Alyado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamabagsik na raider ng Germany ay ang Emden. Sa dakong huli, napalubog ito ng Sydney, isang Australian cruiser.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagtatapos ng Digmaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pormal na sumuko ang Germany noong Nobyembre 11, 1918. Nagkasundo ang lahat ng bansang itigil ang digmaan upang maisagawa ang mga negosasyon para sa kapayapaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Hunyo 28, 1919, lumagda ang Germany at ang Allied Nations (na kinabibilangan ng Britain, France, Italy, at Russia) sa Tratado ng Versailles. Ito ang tuluyang nagwakas sa Unang Digmaang Pandaigdig.</font></td>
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
														Mga Bunga ng Unang</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kabuuang Pinsala</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matinding pinsala ang naidulot ng Unang Digmaang Pandaigdig sa buhay at ari-arian. Tinatayang umabot sa 8,500,000 katao ang namatay sa labanan. Nasa 22,000,000 naman ang tinatayang nasugatan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, 18,000,000 na sibilyan ang namatay sa gutom, sakit at paghihirap. Napakaraming ari-arian ang nawasak at naantala ang kalakalan, pagsasaka at iba pang gawaing pangkabuhayan. Ang nagastos sa digmaan ay tinatayang umabot sa 200 bilyong dolyar.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Epekto sa mga Bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sadyang nabago ang mapa ng Europe nang dahil sa digmaan. Nag-iba rin ang kalagayang pampolitika sa buong daigdig. Ang Austria at Hungary ay nagkahiwalay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bansang Latvia, Estonia, Lithuania, Finland, Czechoslovakia, Yugoslavia at Albania ay naging malalayang bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Apat na imperyo sa Europe ang nagwakas: ang Hohenzollern ng Germany, Hapsburg ng Austri-Hungary, Romanov ng Russia at Ottoman ng Turkey. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nabigo ang mga bansa sa pagkakaroon ng pangmatagalang kapayapaaan sa daigdig. Ang mga itinalaga ng kasunduan sa Versailles ay nagtanim ng hinanakit sa Germany. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lubhang marahas ang mga parusang iginawad sa Germany. Ang pagkapahiya ng Germany ang dahilan ng muli nilang paghahanda upang muling makipaglaban sa mga bansang Alyado.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kasunduang Pangkapayapaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umisip ng paraan ang mga nanalong bansa upang maiwasan ang digmaan na pinaniniwalaan nilang salot sa kapayapaan. Bumalangkas sila ng kasunduang pangkapayapaan sa Paris noong 1919-1920. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pagpupulong na ito ay pinangunahan ng tinatawag na Big Four:&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pangulong Woodrow Wilson ng US </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Punong Ministro David Llyod George ng Great Britain</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Vittorio Emmanuel Orlando ng Italy</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Punong Ministro Clemenceau ng France. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing nilalaman ng mga kasunduan ay ibinatay sa Labing-apat na Puntos (Fourteen Points) ni Pangulong Wilson. Kabilang dito ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. katapusan ng lihim na pakikipag- ugnayan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. kalayaan sa karagatan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagbabago ng mga hangganan ng mga bansa at paglutas sa suliranin ng mga kolonya ayon sa sariling kagustuhan ng mga mamamayan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagbabawas ng mga armas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagbabawas ng taripa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. pagbuo ng Liga ng Mga Bansa</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Liga ng Mga Bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakaroon ng isang pandaigdigang samahan ng mga bansa ay matagal nang pangarap ni Pangulong Wilson. Sa wakas, nagtagumpay siya sa panghihikayat sa mga pinuno ng mga bansang alyado naitatag at sumapi sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Liga ng mga Bansa</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang konstitusyon nito ay napaloob sa kasunduan sa Versailles na may sumusunod na mga layunin:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">1. maiwasan ang digmaan</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">2. maprotektahan ang mga
																							kasaping bansa sa pananalakay ng
																							iba</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">3. lumutas sa mga usapin at hindi
																							pagkakaunawaan ng mga kasapi</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">4. mapalaganap ang pandaigdigang
																							pagtutulungan, at</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">5. mapalaganap ang mga
																							kasunduang pangkapayapaan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga nagawa ng Liga ng mga Bansa ang sumusunod:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Napigil nito ang ilang maliliit na
																							digmaan sa pagitan ng Finland at Sweden noong 1920, Bulgaria at Greece noong 1925, at Colombia at peru noong 1934.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pinangasiwaan nito ang iba’t
																							ibang mandato.</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pinamahalaan nito ang
																							rehabilitasyon ng mga sundalo pagkatapos ng digmaan.</font></td>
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