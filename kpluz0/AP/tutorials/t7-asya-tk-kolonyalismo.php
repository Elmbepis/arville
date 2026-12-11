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
<title>Kolonyalismo sa Kanluran at Timog Asya - Araling Panlipunan sa KPluz.com</title>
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
										Kolonyalismo sa Kanluran</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										at Timog Asya</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang mga 'British' sa 
														India</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Labanan ng Britanya at Pransiya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ang pagsisimula ng panggagalugad ng mga bansang Europeo ang nagtulak 
																							upang magkaroon ng pagkakataon ang Britanya na kontrolin ang kalakalan sa India.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Sa pamamagitan ng pagtatatag ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							East India Company</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ay nakontrol ng mga British ang 
																							kalakalan ng ruta tungo sa India. Ito ang naging dahilan sa pagiging mayaman ng 
																							nabanggit na kumpanya at nagdala ng malaking kita sa imperyo at sa mga 
																							mangangalakal na naging bahagi ng kalakalan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Dahil sa malaking kita na tinatanggap 
																							ng kompanyang British sa kalakalan ay nagkaroon ito ng ka-kumpetensiyang bansa ang 
																							Pransiya. Itinatag ng Pransiya ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							French East India Company</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							nguni't ito'y hinadlangan 
																							ng mga British sa pamamagitan ng 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							Battle of Plassey</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							noong 1757 na kung saan natalo ang mga Pranses.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Hindi lamang ang kalakalan ang kinontrol ng mga British 
																							kundi nagpasimula na rin silang magpasok at magturo ng mga kultural na pagbabago 
																							sa India.  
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Rebelyong Sepoy (1857-1858)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bansang India ay dumaan sa mahabang panahon 
																							ng pakikihamok na nagbigay-daan sa mga pag-aalsa, rebolusyon, at reporma nang 
																							lumaon. Naging kilala sa kanilang kasaysayan ang Pag-aalsa ng mga Sepoy noong 
																							1857-1858.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga 'sipahi' o mga 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Sepoy'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay mga sundalong Hindu at Muslim na 
																							naging kabilang sa mga sundalong Ingles sa panahon ng pananakop ng mga huli sa 
																							India. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pangunahing dahilan ng kanilang pag-aalsa ay dahil sa kawalan ng 
																							pampulitikang kalayaan ng mga mamamayan, sapilitang pang-aagaw ng mga lupain ng 
																							mga Hindu ng mga awtoridad na Ingles at ang di pag-respeto sa kanilang mga 
																							kinagisnang kaugalian at tradisyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Nguni't may mga datos ding nakalap na ang nagbunsod 
																							ng pag-aalsa ng mga Sepoy ay ang paniniwala nilang ang grasa sa kanilang mga baril ay hinaluan ng langis na mula sa baka at 
																							baboy. Nang panahon na iyon ang pagkakasa ng baril ay di sa kamay lamang kundi 
																							kinakagat pa ito bago maikasa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Samakatwid sa kanilang pagkagat ay mapupunta ito sa 
																							kanilang mga bibig at ang baka para sa mga Hindu ay sagrado samantalang ang baboy 
																							ay pinagbabawal na kainin sa mga Muslim kaya ito'y taliwas sa kanilang mga 
																							pananampalatayang Hinduismo at Islam. Kaya ang nasabing usapin sa pag-aalsa ay 
																							ukol sa pananampalataya at panlipunang pamumuhay ng mga taga-India. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsanib ng lakas at tapang ang mga Hindu at Muslim na Sepoy na 
																							pinangunahan nina Nana Saheb, Tantia, Tapi, at Rani Lakshmi ng Jhansi na naging 
																							kilala bilang 'Mandirigmang Prinsesa'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang rebelyon ng mga Sepoy ay di nagtagumpay dahil sa maraming kadahilanan. Kabilang dito ang pagtulong ng mga 'Hindu collaborators', Sikhs, Gurkhas, at mga katutubong prinsipe sa mga sundalong Ingles. Ito ay umabot ng dalawang 
																							taon bago tuluyang nasugpo at naging daan sa lalong 
																							paghihigpit ng pamahalaang Britanya sa India. </font></td>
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
																							Dahil sa Rebelyong Sepoy, tinanggal ng mga British ang East India Company sa India noong 1858. Naglagay na lang ng isang 'viceroy' o gobernador dito na itinalaga ng hari ng Britanya 
																							upang maging kinatawan sa pamumuno ng teritoryo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1877 ay binigyan si Reyna Victoria ng Britanya ng titulong&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							'Empress of India'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang nagproklama nito ay&nbsp; ang Punong Ministro noon ng Britanya na si Benjamin Disraeli. </font></td>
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Paglulunsad ng mga Reporma</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maliban sa mga pag-aalsa ay gumamit din ang mga nasyonalistikong Hindu ng 
																							mga reporma upang makamit ang kalayaan. Gumamit sila ng mga peryodiko at 
																							pahayagan upang pagsulatan ng kanilang mga opinyon, hinaing at perspektiba ukol sa 
																							pananakop ng mga Ingles.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">llan sa mga babasahing ito ay ang Hindoo Patriot, Amritza 
																							Bazar Patrika, at Bengalee na nalathala noong 1870. Isinulong ng mga repormistang 
																							mamamahayag ang kanilang adhikain na magkaroon ng sariling pamahalaan laban sa 
																							pamamahala ng mga Ingles.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Batay sa isang repormistang Hindu na si Gopal Krishna 
																							Gokhale, nakikita nila ang India bilang isang bansang industriyalisado, malaya sa 
																							panlipunang aspeto at may sariling pamahalaan. Samakatwid ang kalayaan ng India ay 
																							lubusang nakasalalay sa pagkakaroon ng sariling pamahalaan at tuluyang paghiwalay 
																							sa pamamalakad ng mga Ingles. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang marubdob na paghahangad ng kalayaan ay naisakatuparan noong 1907 sa 
																							pamamagitan ng pagkakaroon ng mga repormang pampulitika. Noong 1909, sa 
																							pamamagitan ng Indian Council Act,&nbsp; nagkaroon ng mga indirektong paghawak ng 
																							posisyon ang mga Hindu sa Kongreso. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangyayaring ito ang naging daan sa 
																							hidwaan sa pagitan ng mga Hindu at Muslim sa dahilang natakot ang mga Muslim na 
																							maapektuhan ang kanilang mga katutubo at panrelihiyong kalinangan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Ahimsa at Satyagraha sa India 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Mohandas Karamchand Gandhi</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng India ay unang tinawag na 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'Mahatma'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'dakilang kaluluwa' noong 1914 sa Timog Aprika, kung saan siya naglilingkod bilang isang 'expatriate lawyer'. Mula noon, sa bansag na ito na siya nakilala sa buong mundo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang bumalik siya sa India noong 1915, agad niyang sinumulan ang mga pagkilos upang iprotesta ang mga pang-aaping nararanasan ng kanyang mga kababayan sa ilalim ng mga dayuhang mananakop.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ang isa sa naging pangunahing tagapagsulong ng pagtutol sa 
																							pamamahala ng mga Ingles sa India. Tinuligsa niya ang kawalan ng pagkakapantaypantay 
																							ayon sa turo ng Hinduismo gaya ng pag-aalis sa iba't ibang porma ng 
																							diskriminasyon sa mga untouchables at sa sistema ng pagpapatiwakal ng mga babaing 
																							biyuda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala si Mahatma sa puwersa o lakas ng kaluluwa o 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'ahimsa'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang labanan 
																							ang puwersa ng armas. Isinulong niya ang 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'passive resistance'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o  
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 
																							'satyagraha'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ang hindi pagsunod sa mga maykapangyarihan sa isang mapayapang paraan. Ang salitang 'satyagraha' ay nangangahulugang 'paghawak sa katotohanan'. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ilalim ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'satyagraha'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, naniwala ang mga Hindu na kung sila'y saktan ng mga mananakop, ang 
																							mga ito ay di patutulugin ng kanilang mga konsensiya hanggang mapagtanto nilang 
																							mali at di mabuti ang kanilang mga ginawa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gumamit din si Gandhi ng pagpepenetensiya at pag-aayuno upang matawag 
																							ang pansin ng mga dayuhan. Hinikayat din niya ang mga taga-lndia na huwag 
																							tangkilikin ang mga produktong Ingles lalo na ang tela.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangunahan niya ang 
																							panawagan ukol sa 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'civil disobedience'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang maparalisa ang mga negosyo ng mga 
																							Ingles. Ang mga pamamaraang ito ay naging daan sa pagpayag ng Britanya sa 
																							kanilang mga kahilingan gaya ng karapatan at kalayaan sa pamamahayag at higit na 
																							partisipasyon sa pamahalaan. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pagpapalaya sa India at Pakistan</font></span><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto ng 1947, ibinigay ng Britanya ang hinahangad na kalayaan ng India. Nguni't hinati nito ang bansa sa dalawang bahagi: ang bahaging sakop ng mga Hindu na tinawag pa ring India, at ang bahaging sakop ng mga Muslim na tinawag na Pakistan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit nagtagumpay man sila sa kanilang pagnanais na paglaya sa mga 
																							mananakop na Ingles ay di pa rin napag-isa ang mga Hindu at Muslim. Ninais ng mga 
																							Muslim na magkaroon ng isang estadong hiwalay sa India. Si Muhammad Ali Jinnah, 
																							ang itinuturing na tagapagtatag ng bansang Pakistan ang naging unang Gobernador-Heneral ng bansa matapos ang pagkakamit ng kalayaan sa mga Ingles at si Jawaharlal 
																							Nehru naman ang naging unang Punong Ministro ng India. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagnanais ni Gandhi na pagkasunduin ang nahating India ay naging daan 
																							ng kanyang kamatayan sa dahilang isang panatikong tagasunod ni Hindu Mahasabla na nagngangalang Nathuram Godse 
																							ang bumaril sa kanya dahil tutol ito sa kanyang adhikain. Ang kanyang pilosopiya at 
																							mga aral ay nagsisilbi pa ring inspirasyon sa mga Indian kahit siya'y matagal nang 
																							namayapa.</font></td>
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
														Kolony</font></b><font face="Arial"><b><font color="#800080" style="font-size: 18pt">alismo sa</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Timog-Kanlurang Asya</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Imperyong Ottoman 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga nakapagtatag ng isang malawak na imperyo sa Timog-Kanlurang Asya ay ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Turkong Ottoman</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na naging makapangyarihan noong panahong 1350-1683. Halos tatlong kontinente ang kanilang nasakop, 
																							ang dating Asya Minor, Aprika at Silangang Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang dumating ang ika-13 
																							siglo ay binigyan ng mga Seljuks ng pagkakataon na mag-angkin ng mga lupain 
																							ang mga pinuno ng mga tribo sa Asya Minor. Ang mga Seljuks ay pangkat ng mga 
																							taong nagmula sa Sentral Asya na nakapasok sa mga lupaing pag-aari ng mga Muslim 
																							at nakonberto sa pananampalatayang Islam.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nasakop nila noon ang Iran (Persia), Syria, at Palestine at inagaw ang 
																							pamamahala sa Asya Minor mula sa Imperyong Byzantine sa Turkey. Ang 
																							kapangyarihan ng mga Seljuks ay inabot noong ikalabing-isang siglo lamang at ang 
																							mga dating nasakop ay naging mga maliliit na estado na lamang.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinundan sila ng mga Ottoman na ang naging pinunong mandirigma ay si 
																							Osman. Sa pamamagitan ng kanyang pamumuno ay halos ang kabuuan ng Asya Minor 
																							at Balkan Peninsula ay naging kabahagi ng kanilang imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1453 ay sinakop 
																							nila ang Constantinople at ito ang naging dahilan ng pagwawakas ng Imperyong 
																							Byzantine. Narating nila ang rurok ng kanilang tagumpay sa panahon ng pamumuno ni 
																							Sultan Suleiman noong 1520-1566. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakabilang sa kanilang teritoryo ang bahagi ng 
																							pangkasalukuyang mga bansa ng Austria, Hungary, Poland, at Russia. Nabuo nila ang 
																							isang epektibong sistema ng pamamahala kaya nanatili ito hanggang noong ikadalawampung 
																							siglo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Sultan Abdul Hamid Il, na naging pinuno noong 1876-1909 ay naging daan sa 
																							pagbubuo at pagsusulong ng bagong Saligang-Batas sa Turkey. Sa kanyang 
																							pamumuno ay nagkaroon ng isang parliamento na binubuo ng Senado at Mababang 
																							Kapulungan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Senado ay mga taong pinili ng Sultan samantalang ang Mababang 
																							Kapulungan ay inihalal ng mga taong-bayan. Ang Saligang-Batas na ito ay 
																							sinuportahan nang lubos ng mga kabataang Turko sa dahilang sila'y natakot na ang di pagpapatupad nito ay maaaring maging daan sa pakikialam o pananakop sa kanilang bansa ng mga panlabas na puwersa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napagtagumpayan ng mga kabataan ang kanilang nais 
																							ngunit naragdagan ang kanilang samahan ng elementong militar at panrelihiyon kaya 
																							nang lumaon ay kinatakutan ang kanilang lakas. Si Sultan Abdul Hamid II naman ay 
																							napatalsik sa puwesto at siya'y napalitan ng kanyang kapatid na si Mehmed V.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Mga Europeong Mananakop</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at si Kemal Ataturk 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bansang Alemanya noon pa mang una ay may malaki nang interes sa 
																							aspetong pangkabuhayan ng Turkey. Ito ang tumulong sa pagtatayo ng mahusay na 
																							sistema ng daang riles para magamit sa mabllis na pagpapalitan ng mga kalakal at 
																							ugnayang-panloob. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang mga sundalong Turko ay sinanay ng isang heneral na 
																							Aleman na si Otto Liman von Sanders. Ang pagsasanay na ginawang ito ng mga 
																							Aleman sa mga Turko ay naging daan sa kanilang pag-aalyansa noong panahon ng 
																							Unang Digmaang Pandaigdig. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ngunit natalo ng mga alyansang Europeo ang Imperyong 
																							Ottoman noong 1918 at ito ang pagsisimula ng kanilang paghina sa mga dating 
																							kolonya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanilang mga dating kolonya sa Balkan Peninsula ay naging mga 
																							malayang bansa samantalang ang iba ay naging mga protektadong lupain ng Britanya, 
																							Pransiya at Gresya. Ang mga nasyonalistikong Turko sa pamumuno ni Mustafa Kemal 
																							ay nagsulong ng pagkakaroon ng isang republika.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang sultanato ng Ottoman ay tinanggal ng 'Grand National Assembly of Turkey' (GNAT) noong Nobyembre 1, 1922. Ito ang tumapos sa Ottoman Empire na tumagal mula taong 1299. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng paglagda at 
																							pagpapatibay sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kasunduang Lausanne</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 1923 ay isinilang ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Republika ng 
																							Turkey</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Naging unang pangulo si Mustafa Kemal. Ginamit niya ang pangalang Ataturk 
																							na nangangahulugang Ama ng mga Turko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong niya ang mga pagbabago at reporma sa Turkey gaya ng mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. paghihiwalay 
																							ng pamahalaan at ng relihiyong Islam,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagbuwag sa opisyal na posisyong hinahawakan 
																							ng isang caliph bilang pangunahing lider na Muslim sa mundo, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagbabago sa sistema 
																							ng edukasyon at pagpapababa ng antas ng mga di nakapag-aral, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagpapalit ng 
																							inskriptong Arabe sa alpabetong Romano, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagbibigay ng karapatang bumoto at 
																							humawak ng posisyon sa pulitika ang mga kababaihan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. pagtatanggal ng praktis ukol sa 
																							maraming pag-aasawa ng mga Muslim na lalaki, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. paggamit at pagsusuot ng mga 
																							Kanluraning kasuotan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. unti-unting pag-aalis sa pagkontrol ng mga dayuhan sa 
																							kanilang industriya at kalakalan sa pamamagitan ng pagpapatayo ng mga bangko, 
																							kooperatiba at mga sanayang pag-aari ng Estado.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagpapatatag ng Pamumuno</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at Pamahalaan sa Iran 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bansang Iran ay dating kontrolado at pinamahalaan ng Gran Britanya at 
																							Russia. Ang mga balon ng langis ay pinanatiling kontrolin ng Gran Britanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 
																							1921 nang isang nasyonalistikong taga-Iran ang naghangad na palayain ang Iran sa 
																							kamay ng mga Europeong mananakop sa pamamagitan ng kanyang adhikain na 
																							mapalakas at patatagin ang estado at patalsikin ang mga dayuhan. Siya ay si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Reza 
																							Shah Pahlavi</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang naging unang Premier at nang lumaon ay naging monarko ng Iran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">llan sa kanyang mga pagbabagong isinulong ay:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagpapatayo ng mga daanan 
																							at tulay, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pag-aayos ng sistemang postal, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagbubuo ng mga programang magpapabuti 
																							sa industriya at kalakalan ng bansa, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. pagpapabuti sa sektor ng medisina at kalusugan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. pagbubukas ng pampublikong paaralan, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. paggamit ng kasuotang Kanluranin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 
																							taong 1935 ay ibinalik ang pangalang Iran na nangangahulugang Lupain ng mga Aryan 
																							at hanggang sa kasalukuyan ay ito pa rin ang pangalang ginagamit.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang di nakipag-alyansa ang Iran sa mga puwersa ng Gran Britanya at Russia 
																							noong Ikalawang Digmaang Pandaigdig ay pinuwersa siya ng tropa na umalis sa 
																							kanyang posisyon at ibigay ang pamamahala sa kanyang anak na si Muhammad Shah 
																							Reza Pahlavi. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pagbabagong pangkabuhayan at panlipunang kanyang ginawa 
																							ay di lubusang tinangkilik ng mga tao sa dahilang siya'y naging awtokratiko sa kanyang 
																							pamamahala.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng isang Rebolusyong Islamiko at paglalagay kay Ayatollah 
																							Ruhollah Khoemeini, isang pinuno ng sektang Shiite Muslim ay napaalis siya bilang 
																							monarko sa Iran. Hinangad pa ng mga Muslim na ibalik ang kanilang mga tradisyon at 
																							paniniwala at patakbuhin ang pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangyayaring ito'y patuloy na nagbigay 
																							ng mga kaguluhan at mga pagtutol sa iba't ibang sektor ng tao na magpahanggang 
																							ngayon ay ipinakikita na di lubusang maganda ang ibinunga ng pananakop ng mga 
																							Kanluranin sa mga Muslim. Nais ng mga Muslim na patuloy na pahalagahan ang 
																							kanilang mga paniniwala, kalinangan at mga pagpapahalaga. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masasalamin na ang mga 
																							pundamentalistang Muslim na ito ay nasa ganito pa ring mga perspektiba kaya ang 
																							kanilang pagtutol sa mga ideyang Kanluranin ay sa pamamagitan ng paglulunsad ng 
																							terorismo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Nasyonalismo sa Peninsulang Arabe </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa matagal na panahon ay kinontrol ng mga Europeong mananakop ang 
																							peninsulang Arabe dahil sa mga mineral na yaman nito gaya ng langis. Ninais ng mga 
																							Arabe na magtatag ng isang buong kaharian na pamumunuan ni Haring Husein Ibn Ali, 
																							Hari ng Hejaz. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang adhikaing ito ay tinutulan ng mga Ingles sa pamamagitan ng 
																							Deklarasyon ng Balfour. Ginamit niya ang titulong caliph upang mapatunayan na siya 
																							ang pinakamakapangyarihang Sultan sa buong kaharian ng mga Muslim. Siya ay 
																							pinatalsik ni Abdul Aziz Ibn Saud, Sultan ng Nadj, ng Sentral Arabia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Abdul Aziz Ibn 
																							Saud ay pinuno ng mga Wahhabis, isang pundamentalistang sekta ng mga Muslim. 
																							Taong 1900 nang pasimulan niyang kontrolin ang Nadj hanggang siya ang naging hari 
																							ng Saudi Arabia noong 1932-1953 ayon sa proklamasyon ng pang-lslamikong 
																							pakikipagkaibigan at kapatiran ng mga Arabe. Siya ay napatalsik sa puwesto ng 
																							kanyang kapatid na si Faisal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtatag siya ng isang absolutong pamumuno sa 
																							panahon ng kanyang pamamahala ngunit di rin niya napagtagumpayan na buuin ang 
																							mga kahariang Arabe dahil sa pagtutol ng mga Kurds, mga grupong di-Arabe at ang 
																							paghahati ng mga Muslim sa dalawang sekta: Sunni at Shiite. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay nabaril at 
																							napatay ng kanyang pamangkin noong 1975 at pinalitan siya ng kanyang kapatid sa 
																							ama na si Prinsipe Khalid Ibn Abdul. Ngunit si Prinsipe Khalid ay palagiang maysakit 
																							kaya ang lubusang namahala ng kaharian ay si Prinsipe Fahd na nang lumaon ay 
																							naging hari. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kaharian ng Saudi Arabia ay patuloy na tumutol sa pagkakaroon ng 
																							bansang Israel ngunit dahil na rin sa pagdidiin ng Gran Britanya, Estados Unidos at ng 
																							U.N. ay napilitan itong sumang-ayon na rin. Kahit sa kasalukuyan ay patuloy pa rin ang 
																							iringan sa pagitan ng mga Arabe at ng mga Israelite dahil sa mga pampulitikang 
																							ugnayan.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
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