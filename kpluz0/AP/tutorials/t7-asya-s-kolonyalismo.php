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
<title>Kolonyalismo sa Silangang Asya - Araling Panlipunan sa KPluz.com</title>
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
										Kolonyalismo sa Silangang Asya</font></span></p>
										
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Kolonyalisamo sa Tsina</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglalagay ng Tsina sa Ilalim</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">ng</font></span><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 'Spheres of Influence'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Habang ang Britanya ay patuloy na pinatatatag ang Imperyo sa India ang ilang 
																							mga bansang Kanluranin ay nagpapatuloy naman ng paghahangad na mapasok ang 
																							kalakalan sa Tsina. Sa mahabang panahon ang Tsina ay pinamumunuan ng mga 
																							Emperador na nakatulong ng malaki upang mapatatag ang kabuhayan, lipunan at 
																							pulitika ng Tsina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Mayroon lamang limitadong kalakalan sa pagitan ng mga bansang 
																							Europeo at ng Tsina sa loob ng tatlong daang taon. 
																							Noong ika-18 siglo ay nakakita ng 
																							pagkakataon ang mga British na mapasok ang 
																							kalakalan sa Tsina at malaking kita ang ibinigay 
																							nito sa kanila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Sa pakikipagpalitan ng tsaa, silk, at porselana mula sa Tsina ay sinadya ng mga 
																							mangangalakal na British na huwag gumamit ng 
																							salapi sa palitan kundi nagpasimula silang magluwas ng opyo na nanggagaling sa India 
																							at Turkey. Nang ito'y malaman ng mga Tsino ay tinutulan nila ang patuloy na pagpasok 
																							ng opyo sa Tsina.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging daan ito sa pagsisimula ng isang digmaan 
																							noong 1839. Kinilala ang digmaang ito bilang 'Opium War'. Nanalo ang mga British sa 
																							nasabing digmaan nang kanilang binomba ang Canton (Guangzho). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa pagkatalo ng Tsina sa unang digmaang opyo, nabuo ang Tratado ng Nanking noong 1842 na nilagdaan ng mga representante ng Britanya at pinunong Qing ng 
																							Tsina. Sa kasunduang ito ibinigay sa mga British ang Hong Kong na naging bahagi ng 
																							kanilang imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pangyayaring ito'y naging daan para maghangad din ang iba 
																							pang mga bansa na magkaroon ng bahagi sa kalakalan sa Tsina. Sa pamamagitan ng 
																							mga di makatwirang kasunduan na ginawa ng iba't ibang bansa at pilitang pinalagdaan 
																							sa mga pinunong Tsino ay napagtibay na ang malaking bahagi ng Tsina ay mapailalim 
																							sa tinatawag na 'spheres of influence'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							'spheres of influence'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay nangangahulugan ng mga lugar na 
																							kung saan ang isang dayuhang bansa ay mayroong eksklusibong karapatan na 
																							mangalakal o gamitin sa pangangalakal. Ang mga bansang nakinabang dito ay ang 
																							Britanya, Pransiya, Alemanya, Rusya, at Hapon.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Boxer Rebellion</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pagkakalagay ng Tsina sa ilalim ng 'spheres of influence' ng iba't ibang bansa ay nakaapekto nang malaki kay Empress Dowager Cixi, ang ina ng batang Emperador ng Tsina. Dahil dito, minabuti niyang suportahan ang </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Yihetuan</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang sikretong kilusang naglalayong pabagsakin at patalsikin ang mga dayuhang mananakop. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Maraming mga 
																							nasyonalistikong Tsino ang sumama sa kilusan at naghangad ng paglaya sa mga 
																							dayuhang mananakop. Ginamit nila ang pamamaraan ng 'martial arts' tulad ng boksing sa nabuong 
																							kilusan skaya nakilala sila bilang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							'boxers'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Tinugis at pinatay nila ang mga dayuhan at maging ang mga 
																							Tsinong nakonberto sa pagiging Kristiyano.&nbsp; Nakilala ang pag-aalsang ito bilang 'Boxer Rebellion'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Mahabang panahon din ang nangyaring labanan at 
																							natalo lamang ang nasyonalistikong Tsino ng 
																							magsanib ng puwersa ang mga dayuhan upang 
																							sugpuin at lipulin sila noong </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							ika-14 ng Agosto, 1900</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Napilitang lumisan ang mga natira pang mga 
																							Tsinong boxers nguni't pinagbunyi naman sila ni Cixi sa kanilang ginawang 
																							katapangan. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Republika ng Tsina at si</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Dr. Sun Yat Sen</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nagpatuloy pa rin ang pamumuno ng Dinastiyang Qing nguni't ito'y sa 
																							suporta na ng mga dayuhan. Nakita at naramdaman ito ng malaking bahagi ng 
																							populasyon ng mga Tsino kaya inisip nila na di na makatwiran ang pamumuno ng 
																							Emperador Tsino. Naging sunud-sunuran na lamang ito sa mga dayuhan o nagsilbing 
																							papet ng mga dayuhan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Pinaniniwalaan ng mga Tsino na kailangan na ang pagtatatag ng isang bagong 
																							republika. Ito ang isinulong ng Tsinong doktor na si Sun Yat Sen na pinaniniwalaang 
																							makakamit lang ang tunay na pagbabago sa pamamagitan ng isang 
																							Republika at tapusin na ang rehimen ng mga dinastiya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang mga rebolusyonaryong Tsino na nagsusulong ng pagbabago 
																							ay bumuo ng isang kilusan na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Guomindang</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							(Kuomintang) o isang nasyonalistikong partido. Sila'y nagpasimulang makipaglaban sa mga pangkat na 
																							naniniwala pa rin sa pagpapatuloy ng dinastiya at sila'y natalo ng mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Taong 1908 
																							nang mamatay ang Empress Tsu Hsi (Ci Xi) kaya naiwan ang trono sa dalawang taon na 
																							Prinsipe Pu Yi, (Xuantong) pamangkin ng Empress Tsu Hsi. Humingi ng tulong 
																							pinansiyal si Sun Yat Sen sa Amerika upang 
																							maipagpatuloy ng Partido Guomindang ang layunin na 
																							tapusin ang rehimen ng Dinastiyang Qing ng kanyang 
																							nabalitaan na ang mga sundalo ng imperyo ay sumanib na 
																							sa mga rebolusyonaryo kaya dali-dali siyang umuwi. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Si </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Dr. 
																							Sun Yat Sen</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ang kauna-unahang naging pangulo ng 
																							Republika ng Tsina noong 1911.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Kolonyalismo ng </font></b></font>
														<b>
														<font face="Arial" size="5" color="#800080">
														Hapon</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Modernisasyon ng Hapon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pakikipag-ugnayan ng Hapon sa mga dayuhang Europeo ay halos 
																							nagpasimula kaalinsabay ng sa Tsina. Pareho sa kaisipan ang Hapon at Tsina na di 
																							nila kailangan ang mga produktong galing sa mga bansang Europeo kaya mula sa ika-15 hanggang sa unang bahagi ng ika-18 siglo ay walang kalakalang naitatag sa pagitan 
																							ng mga bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nguni't noong 1853, ang Amerikanong Commodore Matthew Perry ay 
																							dumaong sa Look ng Edo (Tokyo) at hiniling na magkaroon ng kalakalan sa pagitan ng 
																							Amerika at Hapon. Ang Hapon ay pinamumunuan noon ng 
																							Shogun. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Sa dahilang napag-alaman ng Shogun ang 
																							nangyaring digmaan sa pagitan ng Tsina at Britanya ay 
																							minabuti nito na pumayag na lamang sa mga kasunduan sa 
																							mga bansang Kanluranin. Kaya ang unang kasunduan na 
																							nilagdaan ng Shogun ay noong 1854 sa pagitan ng Hapon 
																							at Amerika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nagsunuran na rin ang ibang mga bansa gaya 
																							ng Britanya, Pransiya, Olandiya, at Rusya sa pagtatalaga ng 
																							mga kasunduan sa kalakalan nguni't ang nilalaman ng mga 
																							ito ay karaniwang pabor sa mga nabanggit na bansa. Isang pangkat ng mga samurai 
																							('warrior class') sa Hapon ang nagtalaga sa bagong Emperador na si Mutsuhito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Kinilala 
																							siya bilang Emperador Meiji o 'Enlightened' kaya ang mga naging pinuno ng panahon na 
																							iyon ay tinawag ding Meiji leaders. 
																							Sa pamumuno ni Emperador Meiji ay nagsimula ang pagsisikap ng mga 
																							Hapones na bigyang sigla ang kanilang ekonomiya, pagtatatag 
																							ng mga imprastraktura, at industriyalisasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nagpasimula rin 
																							silang magpatayo ng mga paaralan na ang kurikulum ay ukol sa 
																							pang-mundong pakikipag-ugnayan nguni't nagbibigay diin sa 
																							mga mag-aaral na mananatiling tapat sa kanilang pinagmulan at 
																							bayan. Lumaki ang populasyon ng Hapon noong 1880 at naging positibo ito sapagka't 
																							ang populasyon ay ginamit na lakas paggawa upang magpatakbo ng mga industriyang 
																							itinatag. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Imperyong Hapon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Natalo ng Hapon ang bansang Tsina sa Sino-Japanese War noong 1895 
																							at sa pamamagitan ng Kasunduan sa Shimonoseki ay ipinagkaloob sa Hapon bilang 
																							bahagi ng kanyang imperyo ang Korea, Taiwan, at mga isla ng Pescadores. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang 
																							pagkatalo ng Tsina sa Hapon ay pagpapakilala ng paghina ng lakas ng Dinastiyang 
																							Qing. Nangangamba rin ang Hapon na magpatuloy ang pagpapalawak ng teritoryo ng 
																							Rusya kaya noong 1904 ay sopresang nilusob ng hukbong mandaragat ng Hapon ang 
																							Port Arthur, base naval ng Rusya sa Manchuria. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Laking gulat ng marami nang manalo ang 
																							mga Hapon sa labanan kaya naipakita ng Hapon na kayang talunin ng isang Asyanong 
																							imperyo ang isang Kanluraning imperyo. Naging inspirasyon ito sa mga Asyanong 
																							nasyonalisitko na naghahangad ng kalayaan sa kamay ng mga dayuhang Europeo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Taong 1910 pa lang ay itinuturing na ang Hapon bilang isang industrialisadong bansa ng buong mundo. 
																							Kinilala ang lakas at kapangyarihan nito nang sinakop nito ang Korea. Naging kolonya ng Imperyong Hapon ang Korea hanggang 1945.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Nasyonalismo sa 
														Silangang Asya</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil ang pagtuturing ng Tsina sa kanyang kaharian noong panahon ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Dinastiyang Manchu</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay mas superyor ito kaysa sa mga dayuhang nasyon, ginawa niyang 
																							patakaran na ang mga bansang nagnanais na magkaroon ng pakikipagkalakalan sa kaharian ay dapat maging kabahagi ng sistemang tributo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga representante ng 
																							kaharian ng mga dayuhan ay kailangang sumunod sa mga naisin ng emperador upang 
																							maging maayos ang sistema ng kalakalan at may kinakailangang ritwal na dapat sundin 
																							lalo na sa pagbibigay-halaga sa emperador na Tsino. Ang popularidad ng produktong 
																							seda at tsaa ng Tsina sa Europa ay naging daan upang naisin ng Britanya na 
																							magkaroon ng matatag na pakikipagkalakalan sa Tsina.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang dumating si Lord 
																							McCartney bilang representante ng Hari ng Britanya sa Tsina ay nagkaroon ng di 
																							pagkakaunawaan sa pamamaraan ng pagpupugay na kailangang ibigay sa Emperador 
																							Tsino.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'kowtow' ay ang pagluhod sa dalawang tuhod ng isang dayuhan sa harapan 
																							ng Emperador Tsino ngunit isang tuhod lang ang kanyang ginawang pagluhod sapagkat 
																							para sa mga Ingles ganito ang kanilang pamamaraan ng pagpupugay sa kanilang Hari. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ikalawa, ang kanyang mga dalang regalo na karaniwang mga imbensiyon nila ay 
																							pinakahulugan ng Emperador na tributo at di regalo. Ipinakikita sa pangyayaring ito ang 
																							magkaibang perspektibo ng dalawang kaharian. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpadala ng sulat ang Emperador Tsino sa Hari ng Inglatera at binigyang-diin 
																							na di niya kailangan ang tributo sa dahilang ang Tsina ay biniyayaan na ng maraming 
																							yaman kaya ang ginagawa niya ay hatiin ito sa mga nagnanais na makipagkalakalan sa 
																							kanila. Ang kasikatan ng produktong Tsino sa Europa ay patuloy na naglunsad ng 
																							pangangailangan sa mga Europeong makabili ng mga ito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinakailangan nilang magkaroon ng maraming bilang ng silver upang 
																							maipambayad sa produktong Tsino. Kaya ang ginawa ng Britanya upang magkaroon 
																							siya ng maraming bilang ng silver ay nag-angkat ng opyo sa India at pinagbili sa Tsina. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kalakalang ito'y nalaman ng mga opisyales na Tsino kaya ito'y dagliang pinagbawal 
																							at tinutulan. Pinagsimulan ito ng labanan sa pagitan ng dalawang kaharian at ang 
																							pagkatalo ng mga pinunong Manchu sa nasabing 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Digmaang Opyo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay naging 
																							pasimula ng kanilang paghina sa kapangyarihan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito rin ang naging daan sa pagpasok sa mga di makatwirang kasunduan ng 
																							Tsina na naging daan ng pagkakaroon ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'spheres of influence'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng mga bansang 
																							Europeo sa kanyang teritoryo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaalinsabay nito ay may mga pangkat din ng mga Tsino na naghahangad na ng 
																							pagpapalit ng pamamalakad ng mga dinastiya tungo sa isang Republika. Ang paghahati 
																							at pagbubukas ng mga daungan sa Tsina ay naging daan din sa pagpasok ng mga 
																							ideyang liberal.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga sikretong kilusan ang itinatag upang bigyan ng solusyon ang 
																							problemang pulitikal ng Dinastiyang Manchu. Nabuo muna ang Kilusan ng mga Boxers 
																							na patuloy na naniniwala na ang Tsina ay di kailangang yumakap sa mga ideyang 
																							makabago at liberal. Nagtagumpay sila na palayasin ang mga dayuhan sa Tsina at ang 
																							mga Kristiyanong Tsino. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos ang pagtatagumpay ng kilusang ito laban sa mga dayuhan ay minabuti 
																							ng mga bansang Europeo na sama-samang labanan ang pwersa ng pinunong Tsino at 
																							kanilang pinagtagumpayan ito. Ang paghina ng kapangyarihan ng Emperador Tsino ay 
																							naging daan sa pagsilang naman ng Republika ng Tsina sa pangunguna ni Dr. Sun Yat 
																							Sen sa ilalim ng Partido Kuomintang.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatlong prinslpyo ang kanyang isinulong: 
																							nasyonalismo, demokrasya, at pagbabago sa pangkabuhayan ng mga tao.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">nasyonalismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nangangahulugan ng pag-usbong ng pambansang pagkakalsa at 
																							tuluyang pagpapaalis sa mga dayuhang kapangyarihan sa Tsina.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">demokrasya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay 
																							nagbibigay-diin sa pagbubuo ng isang pamahalaang konstltusyonal na pinagsama ang 
																							Kanluranin at tradisyunal na Tsino upang palitan ang absolutong monarkiya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">pagbabago</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman sa pangkabuhayan ng mga tao ay kumakatawan sa tamang 
																							pamamahagi ng lupa at ang pagtulong ng pamahalaan sa pagtatayo ng mga industriya 
																							na magbabawas sa pagiging depende ng mga Tsino sa dayuhang kalakal. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Panahon ng Tokugawa</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa pamumuno ni Shogun leyashu ng bansang 
																							Hapon ay nagbigay-daan sa pagpapatupad ng patakarang isolasyon nito sa mga 
																							bansang Kanluranin. Ang mga Shogun ng Tokugawa ay naghigpit sa pagpasok ng iba't 
																							ibang kaisipan at pananampalataya sa Hapon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Europeo ay nagkaroon lamang 
																							ng pagkakataon na makipagkalakalan sa bahagi ng isla ng Dejma sa may daungan ng 
																							Nagasaki. Taong 1720 nang nagkaroon ng pagsususog ang nasabing patakaran ng 
																							pinayagan ni Shogun Yosnimune ang pagpasok ng mga Europeong aklat sa bansa. Ito 
																							ang nagbukas ng kaisipan sa mga dayuhang bansa lalo na sa Estados Unidos na 
																							maghangad ng pagtatatag ng permanente at matatag na kalakalan sa pagitan ng 
																							Estados Unidos at Hapon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng Amerikanong Commodore na si 
																							Matthew Perry ay nagkaroon ng kasunduan ang dalawang bansa noong Marso 31,1854 
																							upang pasimulan ang kanilang kalakalan. Ngunit ang mga sumunod pang kasunduan 
																							na pinasukan ng mga Shogun na Hapon ay nagbukas lamang ng mas malaking 
																							pribelehiyong pang-kalakalan sa mga Kanluranin at pagpapakilala ng paghina ng 
																							pamumuno ng mga Shogun.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang pangkat ng mga kabataang Samurai mula sa Satsuma, Choshu ang 
																							nagbigay diin sa paghahangad ng pagbabalik ng Emperador na Hapon at motibasyon 
																							sa pag-atake sa mga militar at mga dayuhang barko. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang wakasan ang paglaganap ng kaguluhan sa Hapon ay naitalaga si 
																							Emperador Meiji o si dating Prinsipe Mutsuhito bilang puno ng pamahalaan. 
																							Pinasimulan niya ang modernisasyon ng bansang Hapon sa pamamagitan ng 
																							modipikasyon ng mga sistemang Kanluranin sa aspetong pangkabuhayan, pulitikal, at 
																							sosyo-kultural ng bansa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang naging pasimula ng ekspansyon ng Hapon sa kanyang 
																							teritoryo at pagpasok sa iba't ibang digmaan gaya ng Sino-Japanese War at Russo-Japanese War. Ang pagpapalakas ng kanyang hukbong-militar ay naging daan sa 
																							pagbubuo ng agresibong nasyonalismo sa kanyang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Panahong Showa</font><font face="Verdana" style="font-size: 13pt" color="#333333">, sa pamumuno ni Emperador Hirohito ay ipinagpatuloy ang 
																							mabilis na modernisasyon ng Hapon at nakasangkot din sa mga pangdaigdigang 
																							digmaan. Ngunit daan ito sa pagbubuo ng marubdob na pagmamahal ng mga Hapon sa 
																							kanilang bansa gaya ng ipinakitang kabayanihan ng mga piloto sa mga eroplanong 
																							Kamikaze noong Ikalawang Digmaang Pandaigdig.</font></td>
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