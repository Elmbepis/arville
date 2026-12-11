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
<title>Ang Piyudalismo at Manoryalismo Noong Gitnang Panahon - Araling 
Panlipunan sa KPluz.com</title>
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
										Ang Piyudalismo at Manoryalismo</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Noong Gitnang Panahon</font></span></p>
										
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
														Ang Pag-usbong ng</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Sistemang </font></b>
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Piyudalismo</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagtatag ng Piyudalismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">piyudalismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sistemang panlipunan noong gitnang panahon sa Europa kung saan ang mga ordinaryong tao ay nagtatrabaho para sa mga maharlika o 'nobles' na nagbibigay sa kanila ng proteksyon at nagpapagamit sa kanila ng mga lupain. Umiral ito sa pagitan ng ika-9 hanggang ika-15 siglo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay nag-ugat sa pagkakahati-hati ng Banal na Imperyo ni Charlemagne batay sa kasunduan sa Verdum. Mahihinang tagapamahala ang mga tagapagmana ni Charlemagne kaya ang mga opisyal ng pamahalaan at mga may-ari ng lupain ay humiwalay sa pamumuno ng hari. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naibangon muli ang mga lokal na pamahalaan na ngayon ay pinatatakbo ng mga maharlikha katulad ng mga konde at duke.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sitwasyong ito pumasok ang mga barbarong Viking, Magyar, at Muslim. Sinalakay nila ang iba’t ibang panig ng Europa lalo na sa bandang Pransya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Viking na kilala rin sa tawag na Normans ay nabigyan ng lupain sa bandang Pransya kapalit ng pagtanggap nila ng Kristiyanismo. Ang lupaing napasakanila ay kilala ngayon sa tawag na Normandy.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang madalas na pagsalakay na ito ng mga barbaro ay nagbigay ligalig sa mga mamamayan ng Europa. Dahil dito, hinangad ng lahat ang pagkakaroon ng proteksyon<br>
																							kaya naitatag ang sistemang piyudalismo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Institusyong Piyudalismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang salitang 'piyudalismo' o 'feudalism' ay hango sa salitang 'feodus' or 'fief', ang salitang tumutukoy sa lupa na ibinigay sa unang basalyo (vassal). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang may-ari ng lupa o </font><font face="Verdana" style="font-size: 13pt" color="#990000">panginoon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay may pangakong bibigyan ng protesyon ang basalya at ipagtatanggol ang<br>
																							kanilang karangalan. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">basalyo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay may pangako ring magiging matapat sa panginoong piyudal at magbibigay ng suporta sa oras ng pangangailangan katulad ng pakikipaglaban sa digmaang kinasasangkutan ng panginoon at paminsan-minsang pagbibigay ng tirahan, aliw, at pagkain sa panginoong piyudal.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sistemang umiiral sa Europa, ang salitang basalyo at panginoon ay nagkakaugnay. Ang isang basalyo ay maaari ding tawaging panginoon kung siya ay magbibigay ng bahagi ng kanyang lupa sa isang tao na ngayon ay tatawagin niyang basalyo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Piyudalismo Bilang Pamahalaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sistemang piyudal, ang basalyo ay may layang pamahalaan ang lupang nasasakupan. Siya na ang nag-aayos ng usaping legal at namamahala sa sandatahang lakas, supply ng pagkain, at paniningil ng buwis.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sistemang Panlipunan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa sistemang piyudal, ang lipunan ay maaaring hatiin sa tatlo:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font><font face="Verdana" style="font-size: 13pt" color="#990000">maharlika</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - kinabibilangan ng hari, basalyo, at iba pang panginoon</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font><font face="Verdana" style="font-size: 13pt" color="#990000">pari </font><font face="Verdana" style="font-size: 13pt" color="#333333">o</font><font face="Verdana" style="font-size: 13pt" color="#990000"> clerigo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - kinabibilangan ng mga taong may katungkulan sa simbahan at ang tanging pangkat na nakapag-aral ng iba’t ibang asignatura, bukod pa sa pakikipagdigma </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font><font face="Verdana" style="font-size: 13pt" color="#990000">'peasants'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - ang may pinakamababang antas sa sistemang ito na kinabibilangan ng mga magsasaka at mga iba pang manggagawa sa fief </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga obispo at iba pang may matataas na ranggo sa clerigo ay namumuhay na parang mayayaman samantalang ang mga pari sa nayon ay mula sa mababang uri at hindi gaanong nakapag-aral.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ang Kabalyero sa Sistemang Piyudal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lalaki na mula sa mababang antas ng lipunan ay halos hindi nabibigyan ng pagkakataong maging kabalyero. Para makatiyak na ang mga magiging kabalyero ay manggagaling sa angkang maharlikha, ang pagsasanay sa pagkakabalyero ay mahigpit.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kabalyero ay mula sa salitang Pranses na 'Chevalier' na ang ibig sabihin ay mangangabayo. Ang nagnanais na maging kabalyero ay dumadaan sa pagsasanay ayon sa Codigo ng pagiging Kabalyero. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsasanay ay nagsisimula sa mga gulang na pitong taon kung saan siya ay nagsisilbi sa Corte ng kastilyo o palasyo bilang 'valet' (little vassal) o damoireau (little lord) habang natututo ng kagandahang asal at pagsasanay sa pakikidigma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagbibinata, siya ay magiging 'assistant' o 'squire' ng<br>
																							kabalyero. Maaari na siyang sumama sa digmaan at kung mapatunayan ang kanyang kasanayan sa kagandahang asal at pakikidigma, siya ay gagawin nang kabalyero sa pamamagitan ng isang seremonya kung saan siya ay bibigyan na ng damit at gamit pandigma.</font></td>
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
														Ang Sistemang 
														Manoryalismo</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang manoryalismo ay isang sistemang pang-ekonomiya noong Gitnang Panahon. Ang sistemang ito ay nakasalalay sa pagsasaka kung saan kinukuha ang panggastos para sa pagpapatakbo ng pamahalaang piyudal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang manor ay sentro ng lipunan at ekonomiya ng mga tao na nakatira dito. Sa manor nanggagaling ang halos lahat ng produkto at serbisyong kailangan ng mga tao.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagasasaka: Batayan ng</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sistemang Manor</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sistemang manor ang sentro ng lipunan at ekonomiya ng mga taong nakatira dito. Ang isang </font><font face="Verdana" style="font-size: 13pt" color="#990000">fief</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay maaaring binuo ng maraming manor na nakahiwalay sa isa’t isa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang manor ay isang malawak na lupaing may isang malaking tahanan na pagmamay-ari ng panginoon ng manor. Ito ay maaaring maihalintulad sa isang pamayanan kung saan ang mga naninirahan dito ay umaasa ng kanilang ikabubuhay sa pagsasaka sa manor. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang dako ang kanilang panginoon ay umaasa rin sa kita ng pagsasaka sa kanyang manor. Ang kastilyo ng panginoong piyudal ang pinakapusod ng isang manor. Maaari ring ang bahay sa manor ay isang malaking nababakurang gusali o kaya ay palasyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lupain sa loob ng manor ay nahahati ayon sa paggagamitan nito. Kumpleto sa mga kakailanganin ng magsasaka ang mga gamit sa manor. Para sa mga naninirahan doon, ang mga pangangailangan nila ay napapaloob na sa manor. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nandiyan ang kamalig, kiskisan, panaderya, at kuwadra ng panginoon. Mayroon ding simbahan, pandayan, at pastulan. Kung maibigan ng panginoon, ang mga kaparangan at kagubatan ay kanyang hinahati ngunit nag-iiwan siya ng pastulan na maaaring gamitin ng lahat.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamamahala sa Manor</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Sa mga pagkakataong wala ang panginoon ng isang manor, ang pamamahala rito ay ipinagkakatiwala sa mga piling opisyales. Halimbawa, ang mga pinagkakatiwalaan sa England ay tinatawag na steward, bailiff, at reeve. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">steward</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang may pinakamataas na ranggo. Siya ang legal na tagapamahala sa korte ng manor. Binibisita niya ang iba’t ibang manor para matingnan ang sitwasyon dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">bailiff</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang nangangasiwa sa mga gawain ng magbubukid at sa pagsasaka. Siya ang namamahala sa pagkukuwenta ng salapi at sa paniningil ng upa, multa, at iba pang bayarin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">reeve </font><font face="Verdana" style="font-size: 13pt" color="#333333">ay tumutulong sa bailiff. Maraming reeve ang kailangan kapag ang manor ay malaki. Sila ang namamahala sa pagpaparami ng dayami at sa pagtatago<br>
																							nito. Sila rin ang nag-aalaga ng kawan ng hayop at sa nag-aani ng mga pananim. Ang reeve din ang nagpapaabot sa panginoong piyudal ng reklamo ng mga magbubukid tungkol sa mga opisyales. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">magbubukid</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'peasants'</font><font face="Verdana" style="font-size: 13pt" color="#990000"> </font><font face="Verdana" style="font-size: 13pt" color="#333333">ay obligadong magtrabaho ng dalawa hanggang tatlong araw sa bawat linggo sa lupa ng panginoong piyudal. Bahagi ng kanilang ani ay kinukuha bilang buwis. Kung sila naman ay gumagawa ng tinapay o alak, halos lahat ng ito ay ibibigay din sa panginoon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga itinuturing na serf ay hindi malayang makaalis sa manor. Sila ay itinuturing na pag-aari ng panginoon. Hindi rin sila makapangaso sa gubat o makapangisda sa batis.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa walang pinag-aralan at itinuturing na tanga, ang mga magbubukid ay nakakita ng kasiyahan sa mga paniniwala tungkol sa mangkukulam, mahika, at halimaw. Kung minsan sila ay nagdaraos ng kasiyahan tulad ng piyesta, sayawan, at paligsahan.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Katayuan ng mga Babae sa Manor</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga babaeng nabibilang sa maharlikang angkan ay tinatawag na 'ladies'. Sila ay nagmamana ng lupain at maaaring humawak ng mahalagang posisyon. Kung nasa digmaan ang Panginoong Piyudal, ang mga asawa nito ang namamahala ng manor at nagtatanggol dito kapag nagkaroon ng mga pagsalakay. Kung sakaling ang panginoon ay nabihag, ang asawa nito ang nagtitipon ng pantubos upang siya ay mailigtas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga babaeng magbubukid naman ay gumagawa ng lahat ng trabaho sa bukid. Sila ang nagtatanim at nag-aani ng mga butil. Sila ang naggugupit ng balahibo ng tupa at naggagatas sa baka. Gumagawa din sila ng atip na pangbubong mula sa dayami.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maagang nag-aasawa noon ang babae. Sa gulang na labing-apat, siya ay maaari nang ipagkasundo. May mga pagkakataon na sanggol pa lang ang babae ay maaari na rin siyang ipagkasundo. Ang babae ay pwede lamang makasal kung siya ay mayroong dote na salapi, lupa, o produkto na kanyang dadalhin o babaunin sa pagpapakasal.</font></td>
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
														Ang Simula at Paglaganap</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														ng mga Lungsod</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Panahon ng ika-sampu hanggang ikalabing-isang siglo nang lumitaw ang mga bagong bayan at lungsod sa Europa. Ang pinakamabilis na pag-unlad ay naganap
																							noong ikalabintatlong siglo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lungsod ay lugar kung saan ang mga bagong uri ng tao ay yumaman at naging makapangyarihan. Ito rin ang nagsilbing sentro ng edukasyon, panitikan, at sining.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pakikipagkalakalan ng mga</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lungsod ng Italya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang krusada ay may malaking naidulot sa pag-unlad ng kalakalan sa pagitan ng mga lungsod sa Italya at Gitnang Silangan. Nagkaroon ng palitan ng mga produkto. Ang mga tao sa Kanlurang Europa, lalo na ang mga maharlika, ay nagustuhan ang mga pampalasa at telang seda mula sa Asya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kalakal na mula sa mga lungsod ng Venice, Genoa, at iba pang lungsod sa Italya ay dinadala rin patungong Inglatera at hilagang Europa. Dahil sa pag-unlad ng kalakalan sa pagitan ng Europa at Asya, lumawak ang kalakalan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglago ng mga Bayan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paglakas ng kalakalan ay naging malaking tulong sa paglago ng mga bayan. Nagkaroon ng pagbabago sa agrikultura bunsod ng pagtuklas ng mga bagong teknolohiya at mga bagong pamamaraan sa pagtatanim.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bunga nito, tumaas ang ani kaya nagkaroon ng magandang uri ng pamumuhay ang mga tao. Nakatulong din nang malaki ang pagsasaayos ng mga kalsada upang mapadali ang pagdala at pagbili ng mga produktong agrikultural. Marami ang nanirahan sa mga lugar na malapit sa pangunahing daan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paggamit ng Salapi</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa unang mga taon ng Gitnang Panahon, ang sistema ng kalakalan ay palitan ng produkto o barter. Dinadala ng mga magbubukid o kaya ng 'serf' ang mga produktong bukid o produktong gawa sa bahay sa mga lokal na pamilihan. Dito nagpapalitan ng produkto ang mga tao.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang local na pamilihan ay nagaganap lamang bawat linggo sa mga malalawak na lugar malapit sa palasyo o simbahan. Sa paglawak ng kalakalan kung saan maraming lugar na ang sumali, naisip ng panginoong piyudal na magtatag ng taunang perya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito sa peryang ito nagtatagpo ang mga mangangalakal. Sa peryang ito kumikita ang panginoong piyudal dahil siya ay naniningil ng buwis at multa dito. Dito rin nakita ang paggamit ng salapi ngunit iba-iba ang kanilang salaping barya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, nagsulputan ang mga namamalit ng salapi (money changer) na sa maliit na halaga ay namamalit ng iba’t ibang barya. Sa pagpapalit ng salapi na ito nasabing nagsimula ang pagbabangko. Natuklasan ng ilang mangangalakal na hindi delikado ang mag-iwan ng malalaking halaga sa mga namamalit ng salapi. Ang salaping ito ay ipinauutang din nang may tubo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang isang mangangalakal ay maari ring magdeposito ng salapi sa isang lungsod at bibigyan siya ng resibo. Itong dineposito niya ay maaari niyang kolektahin sa ibang lungsod. Sa ganitong paraan naging ligtas ang paglipat ng salapi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sistemang ito ng pagpapautang at pagbabangko ay nalinang sa hilagang Italya. Ang paggamit ng pera ay nakatulong sa paglalapit ng mga tao buhat sa iba’t ibang lugar.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paglitaw ng 'Bourgeoisie'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pag-unlad ng kalakalan at industriya at paglawak ng mga bayan, isang makapangyarihang uri ng tao ang lumitaw. Sila ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'burgis'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ('men of burg' o<br>
																							'burgers' o 'bourgeoisie'). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang interes ng grupong ito ay nasa kalakalan. Ang mataas na uri ng 'bourgeoisie' ay ang mga mauunlad na negosyante at mga bangkero. Ang kanilang mga anak ay nag-aaral sa mga magagaling na unibersidad. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mababa ang pagtingin sa 'bourgeoisie' ng panginoong piyudal dahil sila ay mga bagong yaman lamang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga burgis ay patuloy na umiral at sila ang nagtaguyod ng sining at nakalinang ng sariling uri ng pagkamaharlika. Mababa rin ang pagtingin nila sa mga dalubhasang manggagawa kaya nagkaroon ng pag-uuri ng tao sa lipunan batay sa yaman at hindi na sa angkan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Sistemang 'Guild'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'guild'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang samahang institusyunal na ang pangunahing layunin ay protektahan ang interes ng mga kasapi. Bawat 'guild' ay may sinusunod na patakaran.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 'guild' ng artisano ang nangangasiwa sa pagsasanay ng isang tao sa pamamagitan ng sistemang 'apprenticeship'. Bago tanghaling dalubhasa ang isang artisano, siya ay dumadaan sa dalawang antas ng pagsasanay: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. 'Apprentice' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'apprentice'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay kailangang tumira kasama ang isang dalubhasa o master sa gawaing nais niyang pag-aralan. Siya ay bibigyan ng damit at tuturuan ng kagandahang asal. Obligasyon ng apprentice ang sundin lahat ang utos ng master at kailangang manatiling lihim ang mga sikreto sa sining at paggawa na natutuhan niya sa master. Ang antas na ito ay 3 hanggang 12 taon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2) 'Journeyman'</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'journeyman'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang bihasang artisano na naglilingkod sa isang panibagong master at tumatanggap ng araw-araw na sahod. Ang gawa ng isang artisano na pumasa sa pamantayan ng 'guild' ay itinuturing na 'obra maestra'.</font></td>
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