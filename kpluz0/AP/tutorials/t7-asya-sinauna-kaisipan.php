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
<title>Mga Kaisipang Nabuo sa Sinaunang Asya - Araling Panlipunan sa KPluz.com</title>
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
										Mga Kaisipang Nabuo</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										sa Sinaunang Asya</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;</span></font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Relihiyong Nagsimula 
														sa India</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Hinduismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang India ay nagdaan sa estado ng matinding relihiyosong pagkilos sa 
																							nakaraang milenyo. Nagpakita ang relihiyon ng India, ang Hinduismo, ng extraordinaryong 
																							pasensya sa ibang pananampalatayang dinala sa bansa, kung saan ang 
																							Hinduismo ay naimpluwensiyahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Hindu ay naniniwalang ang mundo ay 
																							bahagi ng walang simula at walang katapusang prosesong sumusunod sa siglo na 
																							tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'araw ni Brahma.'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> Bawat araw ni Brahma ay nagtatagal ng apat at kalahating bilyong taon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naniniwala ang mga Hindu sa isang 'trinity' (tatlo 
																							sa iisang diyos), na tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Trimutri'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang Trimutri ay binubuo nina Brahma - ang tagapaglikha, Vishnu - ang tagapagpanatili, at Shiva - ang tagasira. Hindi sila magkakahiwalay kundi 
																							ibat-ibang aspeto at manipestasyon ng iisang banal na kaisahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Hindu ay 
																							naniniwala na ang Trimutri ay patuloy na naglilikha at nagbabago sa mundo, na sa 
																							katapusan ng bawat siglo ng 'araw ni Brahma', ang lumang mundo ay sinisira ni Shiva, 
																							si Brama naman ay lumilikha ng panibagong mundo at si Vishnu ay nagpapakita sa 
																							mundo sa iba't-ibang anyo upang panatilihin ang mundo at gabayan ang mga tao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa pinakamahalagang bahagi ng Hinduismo ang Sistemang Caste o ang paguuri-uri ng mga tao sa India batay sa propesyon o tungkulin. Ang sistemang caste ay 
																							binubuo ng mga: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Brahmin</font><font face="Verdana" style="font-size: 13pt" color="#333333">s - mga pari at pantas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Kshatriyas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - mga hari at mandirigma </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Vaishyas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - mga mangangalakal at mga manggagawang may kasanayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sudras</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - mga magsasaka, alipin, at manggagawang walang kasanayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Untouchables'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'outcasts' </font><font face="Verdana" style="font-size: 13pt" color="#333333">naman ay ang tawag sa mga taong di kabilang 
																							sa alinmang pangkat at gumagawa ng pinakamababang uri ng gawain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bawat pangkat 
																							ay may kani-kaniyang patakaran at kaasalang sinusunod. 
																							Ang Hinduismo ay ang tanging relihiyon na naniniwala sa sistemang caste. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon 
																							sa kanilang paniniwala si Brahma ay naglikha ng unang tao na pinangalanang Manu. 
																							Mula sa ulo ni Manu ay nagmula ang mga pinakamagaling at pinakabanal na tao na 
																							tinawag na Brahmin. Mula naman sa kamay ni Manu ang mga mananakop at 
																							mandirigma na tinawag na Ksatriyas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa binti ni manu ay lumabas ang mga manggagawa sa mundo na tinawag na Vaisyas. At sa paa ni Manu ay nagmula ang iba 
																							pang tao na tinawag na Sudras. Kung ganoon si Brahma na tagapaglikha ang siyang 
																							nagtalaga ng apat na caste ng tao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Hindu ay naniniwalang ang tao ay hindi namamatay kundi 
																							nagkakaroon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">reinkarnasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa mga susunod na generasyon, kung saan ang 
																							kaluluwa ay palipat-lipat ng katawan o 'Samsana' dala-dala ang gatimpala o parusa ng 
																							nakaraan nyang buhay, ayon sa batas ng Karma. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kaluluwa ay nalilinis at nagiging 
																							dalisay sa paggawa ng kabutihan hanggang ito ay makawala sa tanikala ng 
																							reinkarnasyon ng katawan at ang kaluluwa ay makakaisa ni Brahman sa habang 
																							panahon sa estado na tinatawag na Nirvana. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang matulungang makamit ang Nirvana 
																							may disiplinang nabuo ng sa gayon ay mapatindi ang konsentrasyon sa paghahangad 
																							na matularan si Brahman. Ang disiplinang Ito ay ang tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Yoga'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Liban dito may 
																							batas ding dapat sundin upang madiskobre ng isang indibidwal ang kanyang sarili. Ito 
																							ay ang batas ng moral na kaayusan o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Dharma'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang iba't-ibang sekta ng Hinduismo ay may kanya-kanyang pinaniniwalaan, 
																							subalit karamihan sa kanila ay naniniwala sa mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Brahman</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang eternal na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Trimutri</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o tatlo sa iisang Diyos: si Brahma, ang 
																							manlilikha; si Vishnu, ang tagapagpanatili; at si Shiva, ang taga sira </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Sistemang Caste</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - ito ay naitadhana ng batas ni Manu, mula sa 
																							kapanganakan ang tao ay may itinadhana ng pwesto at tungkulin sa lipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Batas ng Karma</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - na nagmumula sa mabuti ang mabuti at sa masama ang 
																							masama </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Reinkarnasyon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - ang kadena ng muling pagsilang kung saan ang bawat 
																							kaluluwa ay maaring umangat ng estado sa pamamagitan ng mabuting 
																							pamumuhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Nirvana</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - ang huling antas na maaabot ng kaluluwa kung saan ito ay 
																							napapalaya sa kadena ng muling pagsilang</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Yoga </font><font face="Verdana" style="font-size: 13pt" color="#333333">- ang disiplina kung saan nakokontrol ng isang individual ang kanyang katawan 
																							at emosyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Dharma</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - ang batas ng moral na kaayusan na dapat sundin ng isang indibidwal upang marating ang nirvana</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Buddhismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Buddismo ay sumibol mga 2500 taon na ang nakararaan sa India sa 
																							panahong ang mga tao ay may malalim ng pagkabagot sa Hinduismo dahil sa 
																							paglaganap ng sistemang caste at lumalaking bilang ng mga 'outcasts'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nawalan ang 
																							mga tao ng tiwala sa reinkarnasyon. Nakita nila ang kanilang kapalaran bilang isang 
																							malungkot at mahabang proseso ng reinkarnasyon na nakawawala ng pag-asa. Kaya 
																							marami sa kanila ang tumalikod at nanampalataya sa mga hayop. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito, taong 563 B.C., isinilang si Buddha, anak ng haring 
																							Suddhodhana at reynang Maya sa kaharian ng Sakyas sa kanlurang India. Siddhartha 
																							Gautama ang ipinangalan sa batang magiging si Buddha. Bilang isang prinsipe siya'y 
																							lumaki sa tradisyon ng Hinduismo at nakapag-asawa na napapalibutan ng kagandahan 
																							at karangyaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang araw, matapos magkaroon siya ng anak na lalaki, si prinsipe Gautama ay 
																							naharap sa apat na pangyayari na nakapagbago sa kanyang buhay. Ang una ay 
																							nakakita siya ng isang tao na nakasalagmak sa lupa at namimilipit sa sakit. Ang ikalawa ay nakakita siya ng isang matandang lalaki, nakukuba na ang likod, nanginginig ang 
																							mga kamay at hirap ng lumakad. Ang ikatlo ay nakakita siya ng taong ililibing na kung 
																							saan ang mga naulila ay nag iiyakan. Ang ika-apat ay nakakita siya ng isang manlilimos 
																							na monghe, payapa at tahimik na nagpapalimos ng kanyang makakain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa mga 
																							nakita ni Siddharta, iniwan nya ang asawa't anak at naging monghe upang mapagisipan 
																							nya ng husto ang kondisyon ng tao, ng sakit, ng pagtanda at ng kamatayan. Ang 
																							gabing iniwan nya ang lahat upang hanapin ang kaliwanagan ay tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'gabi ng 
																							dakilang Renunsasyon.'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpalaboy-laboy ang prinsipe bilang isang manlilimos na monghe hanggang sa 
																							isang araw sa lilim ng isang puno habang nagninilay ipinangako niya sa sarili na di siya 
																							aalis sa lugar na iyon hanggang di niya nakukuha ang kasagutan at ang karunungang 
																							kanyang inaasam. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpatuloy siya sa kanyang meditasyon hanggang sa maunawaan 
																							nya ang unang batas ng buhay na, 'mula sa mabuti kailangang magmula sa mabuti at 
																							sa masama ay kailangang magmula ang masama. Ito ang susi sa karunungan'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Alam 
																							ni Siddhartha Gautama na hindi bago ito sapagkat ito ang batas ng Karma ng 
																							Hinduismo, subalit iba naman ang konklusyon na hinugot niya mula rito. 
																							Mula sa ilalim ng puno pumunta siya sa lalawigan ng Banares, nangalap ng mga 
																							monghe at tagasunod at nangaral ng una nyang sermon na tinaguriang 'Ang sermon sa 
																							Banares'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang matapos syang mangaral tinagurian na syang 'ang naliwanagan o ang 
																							nagising' o Buddha ng kanyang mga tagapakinig at tagasunod. Nag-organisa si 
																							Buddha ng misyon ng pagtuturo sa buong India at lahat ng makarinig sa kanya na 
																							nawalang gana na sa tradisyonal na relihiyon ay naging tagasunod nya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang mamatay si Buddha, sa edad na walumpu, ang Buddhismo ay nagkaugat 
																							na at naging epektibong pwersang moral sa India. Kahit pa nagkaroon ng reporma sa 
																							Hinduismo na nakabawas sa impluensya ng Buddismo sa India, ito naman hindi 
																							nakapigil sa Buddhismo dahil ito ay naikalat na ng tagasunod kay Buddha sa Ceylon, Burma, Thailand, China, Korea, Tibet at Japan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing pananampalataya ng Buddismo sa kasalukuyan ay bumabalik 
																							sa matalinong prinsipe ng Sakyas at ang simula ng kanyang pagkilala sa apat na 
																							dakilang katotohanan. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ang Apat na Dakilang Katotohanan</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">ng Buhay ayon kay Buddha 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang dakilang katotohanan ay ang katotohanang, 'ang buhay ay puno ng 
																							pagdurusa.' Ang ikalawa ay ang katotohanang, 'ang pagdurusa ay nagmumula sa 
																							pagnanasa.' Ang ikatlo ay ang katotohanang, 'ang pagdurusa ay maaring mawala sa 
																							pamamagitan ng pagwaksi ng pagnanasa' at ang ikaapat na katotohanan ay 'ang pagnanasa ay maaring iwaksi sa pamamagitan ng pagsunod sa walong tamang landas 
																							ng buhay.' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag naiwaksi na ang paghahangad at pagnanasa mawawala na rin ang 
																							pagdurusa. 
																							Matutunghayan mo sa ibaba kung anu-ano ang walong tamang landas ng buhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ang Walong Tamang Landas ng Buhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Tamang paniniwala - ang katotohanan ay ang gabay ng tao </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Tamang disposisyon/resolve-laging maging kalmado at huwag mananakit ng kahit 
																							anong may buhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Tamang pananalita - huwag magsisinungaling, magmumura o gagamit ng 
																							masamang pananalita 
																							Ang buhay ng tao ay puno ng 
																							pagdurusa paghihirap. 
																							Ang paghihirap ng tao ay sanhi 
																							ng kanyang pansariling 
																							pagnanasa 
																							Mawawala ang paghihirap at 
																							pagdurusa ng tao kung 
																							masusupil niya ang pansariling 
																							pagnanasa 
																							Kapag nagawa nya ito, 
																							makakamit nya ang Nirvana sa 
																							pamamagitan ng pagsunod sa 8 
																							Tamang Landas ng Buhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Tamang pag-uugali-huwag magnanakaw, papatay, gagawa ng anumang 
																							pagsisisihan o ikakahiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Tamang trabaho- huwag pipili ng trabahong masama</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Tamang pagpupunyagi- laging magtiyaga para sa kabutihan at iwasan ang 
																							anumang kasamaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Tamang kontemplasyon- ng apat na dalisay na katotohanan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. Tamang konsentrasyon-ay susunod na upang ituro ang daan tungo sa perpektong 
																							kapayapaan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga hindi naman maaring magkamaling gabay tungo sa perpektong 
																							kapayapaan ay ang sampung kautusan at sampung perpeksyon ng Buddismo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ang Sampung Kautusan ng Budismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Huwag sisira ng buhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Huwag kukunin ang anumang hindi binibigay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Huwag mangangalunya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Huwag magsisinungaling o manloloko ng iba </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Huwag maglalasing </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Kumain ng katamtaman at huwag kakain sa hapon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Huwag manonood ng sayaw o makikinig sa kanta o dula </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. Huwag magsusuot ng bulaklak na kwintas, pabango o anumang borloloy </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. Huwag matutulog sa mamahaling kama </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. Huwag tatangap ng ginto o pilak </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ang Sampung Perpeksyon sa Budismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Pagbibigay- ang pagbibigay na walang pasubali </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Tungkulin- ang pagtupad sa tungkulin </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pagtatangi-ang pagwawalang bahala sa mundo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Panloob na kaalaman/Insight- ang pagsaliksik ng karunungan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Katapangan-ang pagiging matatag at matapang </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Pasensya- ang pagtangap ng maluwag sa loob </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Katotohanan-ang pananatili sa tamang daan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. Resolusyon-ang pagkakaroon ng paninindigan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. Mapagmahal na kabaitan-ang pagmamahal sa kaibigan o sa kaaway man 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. Serenidad- ang pagiging payapa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang higit na maunawaan ang Buddhismo ating ilatag ang mga pinaniniwalaan 
																							nito. Ito ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Sa kabutihan ay kailangan magmula ang kabutihan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang dasal at alay sa mga diyos ay walang saysay. Tanging ang pag unawa sa 
																							walong tamang daan sa buhay, ang pagsasakatuparan ng sampung kautusan at 
																							ng sampung perpeksyon ang daan tungo sa tunay na karunungan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang Vedas ay hindi mga banal na aklat dahil itinuturo nito na ang tao ay dapat 
																							magdasal at mag-alay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang mundo ay dati na at laging mamamalagi </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Hindi nilikha ni Brama ang tao sa isang caste mula kay Manu. Mayroon at 
																							laging magkakaroong ng dalawang uri lamang ng tao: ang mga mabubuti at 
																							ang masasama </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Ang saysay ng buhay ay hindi kaligayahan kundi ang katapusan ng indibidwal 
																							na eksistensya kundi ang ang pagsasagawa ng sampung perpeksyon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Ang sinumang magkaroon ng perpektong karunungan ay papasok sa Nirvana at 
																							para sa kanya ang kadena ng reinkarnasyon ay napuputol na. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Jainismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang si Buddha ay nabubuhay at nagtatayo ng bagong relihiyon, may isa 
																							pang guro na nagturo laban sa sistemang caste sa India at nangarap ng reporma sa 
																							Hinduismo. Siya si prinsipe Varhhamana, anak ng haring Sreyama at reynang Trisala 
																							ng kahariang Magadah sa norte ng India. Ang prinsipe ay nakilala bilang si Mahavira, 
																							na ang ibig sabihin ay ang dakilang bayani. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Mahavira ay nagtatag ng bagong relihiyon na kinilalang Jainismo: ang 
																							relihiyon ng mga mananakop. Ang mga Jains ay hindi nagturo ng pananakop ng iba 
																							kundi ang pagsakop sa kanilang mga sarili. Ang kanilang guro ay tinuruan sila na nasa 
																							loob nila ang kanilang kaligtasan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Katulad ni Buddha, tinangap ni Mahavira ang batas ng Hinduismo sa karma na 
																							nagsasaad na mula sa mabuti ay mabuti at mula sa masama ay masama. 
																							Katulad din ni Buddha, tinangap ni Mahavira ang paniniwala sa reinkarnasyon at 
																							ang huling hantungan na pagkalas sa tanikala nito na tinaguriang Nirvana. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subalit naghiwalay si Buddha at Mahavira sa Hinduismo ng pareho nilang itakwil 
																							ang pagiging sagrado ng sistemang caste; ang kaligtasan na nagmumula sa dasal; at 
																							ang ng lubusang katotohanan ng mga Vedas o banal na mga aklat. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag kaiba naman ang dalawa ng piliin ni Buddha ang Gitnang Daan o 
																							moderasyon at piliin naman ni Mahavira ang asetisismo. 
																							Naniniwala si Mahavira na ang mabuting buhay ay maisasakatuparan lamang sa 
																							pagtangi sa sarili, na ang kaluluwa ng tao ay eternal, na ito ay lagi na at lagi pang 
																							mananatili, subalit hindi nya sinangayunan ang paniniwala ni Buddha na ang kaluluwa 
																							ng tao ay bahagi ng Mundong-Kaluluwa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuro niya na ang kaluluwa ng tao ay 
																							indibidwal, kaya ang tao ay dapat sakupin ang kanyang sarili. Magagawa niya ito sa 
																							pamamagitan ng pagtangi sa sarili, asetisismo, pagwaksi sa paghahangad at ambisyon 
																							sa mga bagay na di naman totoo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kapag nasakop mo na ang sarili, ayon kay Mahavira, 
																							ay nasakop mo na ang lahat 
																							Ang konsiderasyon sa lahat ng bagay na buhay ay buod at sentro ng paniniwala 
																							ni Mahavira at ng kanyang turo. Tinagurian nya itong 'Ahimsa', na ang ibig sabihin ay kawalan ng 
																							pananakit. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinaayos ni Mahavira ang kahihinatnan ng Ahimsa sa isang doktrina. Itinuro niya 
																							na ang kaluluwa ay nalilinis at nagiging magaan kapag sumusunod ito sa banal na 
																							batas ng buhay. Kapag ang kaluluwa ay naging napakagaan na, umaakyat ito sa mas 
																							mataas pa sa ikadalawamput-anim na langit hanggang sa makarating sa Nirvana. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantalang ang makasalanang kaluluwa ay nahuhulog sa impiyerno, at kung 
																							napakalaki at napakarami ng kasalanan nito, ito ay babaksak sa ikapitong impiyerno. Itinuro ni Mahavira ang doktrina sa mga tao ng tatlumpung taon. Matapos 
																							mamatay si Mahavira, ang mga disipulo nya ay inipon ang kanyang sermon sa 
																							apatnapu't anim na libro na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'agamas' </font><font face="Verdana" style="font-size: 13pt" color="#333333">at ito ang naging banal na aklat ng 
																							Jainismo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maibubuod natin ang paniniwala ng mga Jains sa pamamagitan ng limang 
																							kautusan para sa kaluluwa na ibinigay ni Mahavira. Ito ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Huwag kang papatay ng anumang may buhay; huwag mananakit ng 
																							anumang may buhay sa salita, sa isip at gawa kahit pa ito ay dahil sa 
																							pagtatangol sa sarili; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Huwag kang magnanakaw; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Huwag magsisinungaling; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Huwag mamuhay ng hindi malinis na pamumuhay. Huwag maglalasing </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Huwag maghahangad o magnanasa ng anu pa man. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Nirvana ayon sa mga Jains ay makakamit sa pamamagitan ng tatlong hiyas 
																							ng kaluluwa. Ang mga ito ay ang tamang kumbiksyon, tamang karunungan at tamang 
																							pag-uugali. 
																							Ang turo ni Mahavira ay hindi nagkaroon ng ugat sa labas ng India. Kahit sa 
																							India hindi ito naging matagumpay at sa ngayon ay papaunti na ang mga tagasunod 
																							nito. May natitira na lamang sa India ng mahigit kumulang ng isa't kalahating milyong 
																							Jains sa kasalukuyan.</font></td>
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
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Relihiyong Nagsimula</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa </font></b>
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Malapit na Silangan</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Hudaismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang pinakamatandang relihiyon na naniniwala sa iisang Diyos. Ang pook-tagpuan 
																							ng pagdarasal ay ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'synagogue'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Rabbi'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang tawag sa kanilang 
																							pinuno na nag-aaral sa mga aral upang ituro naman sa mga tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Kosher'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag nila 
																							sa pagsunod sa nararapat na pagkain ng mga Hudyo. 
																							Ayon kay Philo ng Alexandria ( 20 B.C.- A.D. 50), ang Hudaismo ay may limang 
																							pangunahing konsepto at paniniwala. Ito ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang paniniwala sa Diyos, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang paniniwala na mayroon lang iisang Diyos, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang paniniwalang ang Diyos ang may likha ng mundo at ang mundo 
																							ay may katapusan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang paniniwala na mayroon lang iisang kalawakan o sanlibutan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Ang paniniwalang ang Diyos ay nagmamahal sa mundo at lahat ng 
																							nilikha dito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga buhay na relihiyon, ang Hudaismo ay nanatiling maliit sa paglipas ng mga 
																							daang siglo, kahit ito pa ang nagsilang sa dalawa 
																							pang relihiyon, ang Kristiyanismo at Islam. 
																							Ang limitadong paglago ng Hudaismo ay matutunton sa kasaysayan ng kanyang 
																							simula. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit na ang paniniwala ng Hudaismo ay katulad ng pangkalahatang relihiyon, 
																							ang kasaysayan nito ay nakaugat lamang sa iisang grupong nasyonal- mga Hebreo o 
																							Israel sa kasalukuyan, na may iisang linguahe at may iisang lupang tinubuan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Hudaismo ay naitalang nagsimula noong apat na libong taon nang nakaraan 
																							sa isang chaldean na nagngangalang Abram o Abraham. Si Abram ay tumalikod sa 
																							nakagisnang paniniwala ng mga chaldean sa maraming diyos at imahen at naniwala na 
																							mayroon lang iisang Diyos na may likha ng lahat, na naghahari sa langit at lupa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa kwento, ang Diyos ay nag utos kay Abram na iwanan ang kanyang 
																							bansa at dalhin ang buong sambahayan niya patungo sa lupang pangako, ang Canaan, 
																							at doon itatatag ng Diyos ang isang nasyon mula sa kanyang mga supling. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang matanda ni si Abram ay nakipagkasundo ang Diyos sa kanya na 
																							tinaguriang 'walang hanggang tipan' kung saan ang Diyos ay ipinangako ang Canaan 
																							bilang pag-aari ng lahat na henerasyong magmumula kay Abraham at ang kapalit nito 
																							ay ang Diyos lamang ang kanilang magiging Diyos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang gawing sagrado ang tipanan 
																							sinimulan ang ritual ng serkumsisyon na hanggang ngayon ay isinasagawa pa ng lahat 
																							ng mga angkan ni Abraham. Ang mga sumunod na pangyayari ay maibubuod natin sa 
																							maikling kasaysayan, na kapag ang mga angkan ni Abraham ay hindi nagiging tapat sa 
																							kasunduan sila ay dumaranas ng kahirapan at parusa bagay na nag-uudyok sa mga 
																							hebreo na magbalik loob sa Diyos at maging tapat sa kasunduan, ang Diyos naman ay 
																							magpapatawad at ililigtas ang kanyang bayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga apat na daang taon pagkatapos ni Abraham, ang kanyang kaapo-apuhang 
																							si Moises ay namuno upang palayain ang mga Hebreo sa pagkaalipin sa kamay ng 
																							Ehipto. Dito napatatag ng husto ang paniniwala ng mga Hebreo sa iisang Diyos at 
																							pagkilala sa kasunduan ng Diyos at ng kanilang amang si Abraham. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ibinigay din sa mga 
																							Hebreo, sa may bundok Sainai, ang sampung utos ng Diyos na naging sentro ng mga 
																							batas na Hebreo. 
																							Karamihan sa kasaysayan ng bayang Hebreo at paniniwala ng Hudaismo ay 
																							matatagpuan sa Lumang Tipan. Ang mga aral naman na bukambibig at mga 
																							kumentaryo sa kanilang paniniwala ay matatagpuan sa Talmud. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Pagkakaligtas mula 
																							sa kamay ng mga Persyano </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga paniniwala ng Hudaismo ay dumaan sa maraming pagbabago sa 
																							simula hanggang sa kasalukuyan. Subalit may mga paniniwala na hindi nagbago kahit pa 
																							nagpalit ang mga ritual at tradisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pangunahing pinaniniwalaan ng 
																							Hudaismo na nananatili hanggang sa kasalukuyan ay ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. na may iisang Diyos na eternal, manlilikha, at tagapagpanatili ng 
																							sanglibutan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. na ang Diyos ay walang katawan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. na ang Diyos, na manlilikha, ay huwis at tagapasya ng kahahatungan ng 
																							bawat isa,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. na ang tao ay nilalang na may mortal na katawan at immortal na kaluluwa,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. na ang tao ay may dalawang kalikasan at pinaghaharian ng dalawang 
																							kagustuhan, isang mabuti, isang masama,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. na ang tao ay ipinanganak na may kalayaan at kailangang mamili sa 
																							masama o mabuti,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. aa ang tao ay ipinanganak na inosente at habang napipigil nya ang 
																							kasamaan nananatili syang inosente,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. na lahat ng buhay ay dapat igalang, dahil ito'y mula sa Diyos,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. na ang hustisya ay isang pangunahing virtud at kapag wala nito, walang 
																							magagawa,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. na ang katotohanan ay isang pangunahing virtud&nbsp; dahil kapag wala nito walang 
																							hustisyang magagawa,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">11. na ang kapayapaan ay di maaring mawala sapagkat ang mundo ay nakasalalay 
																							sa katotohanan, hustisya, at kapayapaan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">12. na ang sampung utos ay ibinigay kay Moises bilang isang batas para sa lahat 
																							ng sangkatauhan. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kristiyanismo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kristiyanismo ang pinakamalaking relihiyon sa buong mundo. Itinuturo nito 
																							ang birtud ng kabutihan, kagandahang-loob, katotohanan, pag-ibig sa kapwa at maging 
																							sa kaaway. 
																							Ang Kristiyanismo ay nagmula sa kasaysayan ng kanyang tagpagtatag na si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Jesu-Kristo</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Hesus ay isinilang noong 7-5 B.C. sa Judea, isang maliit na bansa sa 
																							Asya minor, ng panahong ito ay nasasakupan ng Roma at nasa estado ng matinding 
																							kaguluhan. Ang kalagayang ito ang nagtulak sa maraming Hebreo na umasa sa 
																							pagdating ng ipinangakong Misias, ang magliligtas sa lahat ng mga Hebreo sa kamay 
																							ng mang-aapi at magdadala ng kapayapaan sa buong mundo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito na malaki ang paghahangad sa Mesias, isinilang si Hesus sa 
																							Bethlehem at lumaki sa Nazareth, isang bayan sa mababang bahagi ng Galilea, mga 
																							limampung kilometro sa Jerusalem. 
																							Ang kasaysayan ni Hesus ay mababasa sa apat na ebanghelyo na sinulat ni Juan, Marcos, Lukas at Mateo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa ebanghelyo si Hesus ay nagturo ng pagmamahal sa kapwa at sa Diyos, 
																							gumawa ng mga milagro at kababalaghan at nagbigay pag-asa sa mga Israelita sa 
																							pagdating ng kaharian ng Diyos. Sa huli siya ay ipinako sa krus sa di maunawaang 
																							paratang ng mga kaparian, namatay at pagkaraan ng tatlong araw ay nabuhay muli. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namuhay at nangaral siya kasama ng mga apostoles at makaraan ang apatnapung 
																							araw ay umakyat sa langit. Ayon sa pananampalatayang Kristiyano, siya ay muling 
																							babalik sa wakas ng panahon upang maghusga sa lahat. Pinaniniwalaan ng mga 
																							Kristiyano na ang pag-aalay ng buhay ni Hesus sa krus ay ang nagligtas at nagtubos sa 
																							lahat ng kasalanan ng sanlibutan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa mga Apostoles, sa pamumuno ni Pedro, kumalat ang Kristiyanismo sa 
																							buong mundo. Ang bagong relihiyong ito ay hinadlangan at marami sa 
																							mananampalataya nito ay ipinapatay ng mga Romanong mananakop. Subalit nang 
																							maging emperador si Constantino ng Roma, natapos ang pang-aapi sa mga Kristiyano at 
																							ito'y lumago at kumalat sa buong mundo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinama ng Kristiyanismo sa mga pinaniniwalaan nito ang marami sa 
																							pinaniniwalaan ng Hudaismo. Isinama rin nito ang mga banal na kasulatan ng Hebreo 
																							bilang bahagi ng kanyang banal na kasulatan at nang maging bahagi ito ng 
																							dominanteng mundo ng mga Romano at Griyego ay isinama nito ang iba pang aspeto 
																							ng mga katutubong relihiyon, kaya lalo pa itong lumago. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan, ang Kristiyanismo ay binubuo ng maraming sekta, subalit 
																							mayroong mga pangunahing paniniwala na tinatangap ng nakararami. Ang mga ito ay 
																							ang mga sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. paniniwalang ang Diyos ang may lalang ng lahat ng nakikita man o hindi,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. na si Hesus ang Mesias, ang Kristo, ang Anak ng Diyos (maaring simbolikal 
																							o literal),</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. paniniwala sa banal na Trinidad: Ang Diyos Ama, Ang Diyos Anak at Ang Diyos Espiritu 
																							Santo,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. na ang tao ay ipinanganak na makasalanan at nangangailangan ng 
																							kaligtasan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. na si Hesu-Kristo ay bumaba mula sa langit upang iligtas ang sangkatauhan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. na ang tao ay may immortal na kaluluwa, na mananagot sa Diyos, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. na ang Bibliya (Bago at Lumang Tipan) ay ang tanggap na tagagabay sa 
																							buhay,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. na ang ebanghelyo ay historical, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. na ang baptismo ay nakakapagpatawad sa kasalanan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. paniniwala sa kapatawaran ng mga makasalanan,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">11. paniniwala sa buhay na walang hanggan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">12. na ang sumusunod sa kay Hesu-Kristo at nagsisisi sa kanilang kasalanan ay 
																							papasok sa Kaharian ng Langit. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Islam </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Pagsuko ng sarili kay Allah'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang ibig sabihin ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Islam</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 'Ang isang 
																							isinuko ang sarili kay Allah' ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Muslim'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahalaga para sa isang Muslim 
																							ang makapaglakbay sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mecca</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang 'Banal na Lungsod'. Para sa Muslim ito ay isang 
																							obligasyon. Sa Mecca matatagpuan ang Dambana ng Kaaba na kinaroroonan ng 
																							Batong Itim na dinarayo nila. </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Hadji'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa taong nakarating na sa Mecca. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">'Jihad'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ang tawag nila sa kanilang Banal na Digmaan. Ang kanilang pagsamba ay 
																							isinasagawa sa loob ng Mosque. </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Salat'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa pagdarasal ng isang Muslim nang 5 beses sa 
																							isang araw. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'zakah'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman ay pagbibigay ng limos sa mga kapus-palad at ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'sawm'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang tawag sa pag-aayuno.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Islam ay gumagalang sa ala-ala ni Abraham at Ismael. Ayon sa kwento, si 
																							Abraham ay nanirahan noon sa disyerto kasama ang kanyang dalawang asawa na si 
																							Sarah at si Hagar. Si Sarah ay walang anak subalit si Hagar ay nagkaanak na 
																							pinangalanang Ismael. Matapos ang sampung taon si Sarah ay nagkaroon din ng anak 
																							na pinangalanang Isaac. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa takot ni Sarah na kunin ni Ismael ang mana ng unang 
																							anak sa pag-aari ni Abraham, pinaki-usapan niya si Abraham na palayasin si Hagar at 
																							Ismael. Kahit labag sa kagustuhan ni Abraham ito nga ang nangyari. 
																							Nagpalaboy-laboy sa disyerto sina Hagar at Ismael. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa tindi ng init ng araw, 
																							napaupo si Hagar sa isang lugar at napaiyak sa takot na mamatay silang dalawa sa 
																							uhaw, sinipa ni Ismael ang mainit na buhangin sa kaniyang kinatatayuan at mula rito 
																							dumaloy ang tubig at nagkaroon ng bukal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang malaman ito ni Abraham ginawan nya 
																							ito ng templong kubiko o kaaba at sa timog na sulok nito inilagay nya ang itim na bato 
																							na minana nya pa kay Adan na nagdala nito mula sa hardin ng Eden. Mula noon sino 
																							mang nananampalataya at nanalangin ay humaharap tungo sa batong ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malapit sa 
																							templong ito nanirahan si Hagar at Ismael. Nang lumaki na si Ismael nag-asawa ito at 
																							nagkaroon ng malaking pamilya hanggang ang mga anak nito ay dumami at naging 
																							isang nasyon. At sa palibot ng templo ay naitayo ang isang malaking lungsod na 
																							tinawag na Mecca, ang naging banal na lungsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subalit ang mga anak at angkan ni 
																							Ismael ay nagkaroon din ng pagsamba sa mga iba't-ibang Diyos na nagpahina sa 
																							pananampalataya at nagpasama sa mga ito. 
																							Nang taong 570 A.D. sa lungsod ng Mecca ay isinilang si Kutam Mohammed. 
																							Nang si Kutam ay lumaki na, nagkaroon siya ng mga bisyon at nakarinig ng tinig na 
																							nagsabi na siya ay ang sugo ni Allah, kaya siya ay nangaral, subalit walang naniwala sa 
																							kanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtiyaga siyang sa pangangaral. Ang mga aral naming ito ay sinulat naman ni 
																							Abu Bekr. Nang gabi ng Hunyo 20, A.D. 622 kinailangang tumakas ni Mohammed sa 
																							Mecca patungong Yathrib upang iwasan ang planong pagpatay sa kanya. Ito ay naging 
																							makasaysayan sa mga muslim. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Yathrib na pinalitan ng pangalang Medina nag-organisa si Mohammed ng kanyang hukbo upang kumbinsihin ang mga tao sa bagong 
																							pananampalataya na tinawag niyang Islam, ibig sabihin ang pagsuko sa Diyos. 
																							Matapos ang walong taon bumalik si Mohammed sa Mecca upang sirain ang mga 
																							estatwa ng mga diyos-diyosan at upang palaganapin ang Islam. Matapos pa ang dalawang taon hindi lamang ang mga taga Mecca ang kanyang nakumbinse kundi 
																							buong Arabia. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa edad na animnaput dalawa namatay si Mohammed at si Abu Bekr ang 
																							humalili at naging unang kalip. Inipon ni Abu Bekr ang lahat na talumpati at pangangaral 
																							ni Mohammed at ito ang naging banal na aklat ng Islam, ang Koran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang higit pang maunawaan ang Islam, ating ilatag ang mga 
																							pinaniniwalaan ng Islam. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Isang Diyos </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang pinaniniwalaan ng Islam ay ang pagkakaroon ng 
																							iisang Diyos, ang nagkakaloob ng lahat ng kabutihan sa buhay ng tao. 
																							Samakatwid ang Diyos ay dapat laging nasa puso at isip ng tao at ang tunay 
																							na nananampalataya ay kailangang magdasal sa Diyos ng limang beses sa 
																							isang araw. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Banal na Lupa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lahat ng mundo ay kay Allah at kung saan man ang tao 
																							ay nananalangin ito ay banal na lugar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Pagkakapantay-pantay sa mata ng Diyos </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi kailangan ng tao ng 
																							tagapamagitan kay Allah. Lahat ng tao ay pantay-pantay kay Allah. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Buhay pagkatapos ng kamatayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pisikal na katawan ay namamatay, 
																							samantalang ang kanyang kaluluwa ay patuloy na mabubuhay. Pagkatapos 
																							mamatay ng tao ang kaluluwa ay pumupunta sa langit o sa empyierno na 
																							nakabatay sa uri ng kanyang pamumuhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Pagbabawal sa paglalasing</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinapalagay ng Islam na ang paglalasing ay ang 
																							ina ng lahat ng lahat ng kasamaan kaya kasalanan ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Pagiging makatutuhanan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang magsabi ng tutuo sa lahat ng oras at lahat ng 
																							pagkakataon ay utos ng Diyos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">7. Pagbabawal sa pangangalunya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Walang higit na kinamumuhian si Allah 
																							kaysa sa pangangalunya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">8. Pagiging Mapagbigay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hadith, ang pagbibigay ay hindi lamang maipapakita 
																							sa paglilimos kundi sa kabaitan at pagkalinga sa ibang tao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">9. Tungkulin sa mga hayop</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kabaitan ay kailangang ibigay kahit sa mga 
																							hayop.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">10. Limitadong Poligamiya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang isamg Muslim ay pinapayagang mag-asawa hanggang sa apat kung ito ay kaya niyang pangalagaan.</font></td>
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
														Mga Relihiyon sa Silangang A</font></b></font><b><font face="Arial" color="#800080" style="font-size: 18pt">sya</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">&nbsp;Confucianismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Confucianismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang pilosopiya at relihiyong nagmula sa Tsina. Si 
																							Confucius ang kinikilalang tagapagtatag nito. Ang pangunahing turo ni Confucius ay 
																							Etikal. Naniniwala si Confucius na kapag ang tao ay sumusunod sa batas moral 
																							ay ginagawa niya ang kagustuhan ng langit. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Confucianismo ay may anim na prinsipyong pinaniniwalaan. Ito ang mga 
																							sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang natura ng tao ay mabuti at anumang kasamaan ay hindi natural. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang tao ay malayang kumilos ayon sa kanyang kagustuhan at siya ang 
																							panginoon ng kanyang pagpipili. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang birtud ay ang sariling gantimpala ng isang tao. Kung ang isang tao ay gumawa ng 
																							mabuti dahil sa gantimpala o umiwas sa masama dahil sa takot sa parusa nito, ito ay 
																							hindi isang birtud. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang batas para sa pansariling pagkilos ay: &quot;huwag mong gagawin sa kapwa mo 
																							ang ayaw mong gawin nila sa iyo.&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Ang tao ay may limang tungkulin: sa kanyang hari, sa kanyang ama, sa kanyang 
																							asawa, sa kanyang nakatatandang kapatid, sa kanyang kaibigan, at higit sa lahat, 
																							ang kanyang katungkulang sa mga kapatid. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Ang tao ay kailangang magsumikap na maging superyor na tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mayroon din silang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Limang Birtud'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na kailangang isabuhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. benebolensya o 'Jen', na pag-iisip lagi ng kabutihan ng mamamayan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. kabutihan o 'Yi', na di paggawa sa kapwa ng ayaw mong gawin nila 
																							sa iyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. 'propriety' o 'Li', na pagkilos nang laging may paggalang at kurtisiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. karunungan o 'Chin',&nbsp; ang laging mapatnubayan ng kaalaman at pag-unawa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. 'sincerity' o 'Hsin', ang pagiging tapat at makatotohanan sa lahat ng ginagawa. </font>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Taoismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing paniniwala ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Taoismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay matatagpuan sa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Tao Teh King</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isang klasikong kasulatang inakda sa Tsina ng isang matalinong pilosopong nagngangalang Lao Tzu. Si Lao Tzu ang kinikilalang tagapagtatag ng relihiyong Taoismo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Taoismo ay nagbibigay ng mataas na paggalang sa iba't ibang 
																							diyos tulad ni T'ai I (ang kaisahan), T'ien I (langit), at Ti I (mundo). Mayroon din silang 
																							panlabas na diyos katulad ng diyos sa kusina at diyos ng timog kanlurang bahagi ng 
																							belay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang opisyal na pagkilala sa Taoismo bilang isang relihiyon ay nangyari noong 165 A.D. sa utos ng Emperador Huan ng ikalawang dinastiyang Han nang ipag-utos nitong mag-alay ng opisyal na parangal at magpatayo ng templo para kay Lao Tzu. 
																							Subalit hindi ito gaanong sumikat hanggang sa ikalimang siglo nang ang emperador Tai Wu 
																							Ti ay nagbigay ng pagkilala rito sa buong hilaga ng emperyong Wei.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakatanyag na panahon sa Taoismo ay nangyari nang ang dinastiyang T'ang ay napag-isa ang 
																							Tsina at ang emperador na si Li-Shi-Min (627-649 A.D.) ay nagbigay ng kautusan na 
																							kailangang pumasa sa pagsusulit sa teksto ng Taoismo ang sinumang gustong 
																							maglingkod sa serbisyong sibil.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito ay kumalat sa hilaga at timog Tsina, sa Tibet 
																							at Japan ang Taoismo. 
																							Sa kasalukuyan ang Taoismo ay langanap sa Taiwan, lalo na ng lumipat dito 
																							ang ang master ng simbahang Taoismo mula sa Tsina nang ang kumunista ay umupo 
																							sa kapangyarihan, sa mga Tsino sa Malaysia, Thailand at Singapore. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Shintoismo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ang mga Hapon ay isa pang primitibong kalipunan ng iba't-ibang lahi at 
																							wala pang linguaheng nasusulat, ang kanilang relihiyon ay simpleng pagsamba sa 
																							kalikasan. Ang kalawakan ay pinaniniwalaang pinaninirhan ng mga ga-taong diyos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito ang mga Hapon ay wala pang pangalan sa kanilang relihiyon. 
																							Nang tinipon nila ang una sa magiging banal na kasulatan noong A.D. 712 na tinawag 
																							nilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Kojiki'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o talaan ng makalumang bagay, kung saan isinama nila ang kasaysayan 
																							ng unang emperador at ang kanyang pinagmulang ga-taong diyos sa langit. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang makasalamuha na ng Hapon ang mga Tsino, natutunan nila ang mga 
																							kasulatang Tsino, Buddhismong Tsino, Confucianismo at marami pang elementong 
																							cultural mula sa Tsina. Tinangap din ng mga Hapon ang relihiyon ng mga Tsino at 
																							sinamahan nila ito ng kanilang katutubong ritwal at paniniwala na umusbong bilang 
																							isang bagong relihiyon na tinawag ng mga Tsino na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Shin-Tao'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o ang daan ng mga 
																							diyos. Nakilala ang relihiyong ito bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Shintoismo'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kakaiba sa ibang buhay na relihiyon, liban sa Hudaismo, ang Shintoismo ay 
																							bahagi ng kasaysayan ng isang lahi. Ang isang Shinto ay kailangang magkaroon ng 
																							walang alinlangang katapatan sa emperador ng Japan bilang isang nagmula sa angkan 
																							ng diyos ng araw. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa relihiyong ito, lahat ng ipinanganganak na Hapon ay kailangang maging tapat sa paniniwala at gawa upang siya ay maituring na mabuting Hapon. Hindi 
																							niya ito pinili, ito ay kanyang obligasyon. 
																							Ang Shintoismo ay maraming templo kung saan maaring manalangin ang mga 
																							nananampalataya subalit wala silang mga imahin at idolo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kagandahan ay 
																							kailangang manahan sa pang araw-araw na pamumuhay sapagkat ayon sa Shintoismo 
																							ang kagandahan na nasa kalikasan ay banal. Mayroon din silang mga ritwal kagaya ng 
																							ritwal sa pag-aani, sa diyos na araw, at sa paglilinis. 
																							Ang Shintoismo ay nagwawaksi sa pagnanakaw at pagsisinungaling. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mayroon 
																							silang batas sa pag-uugali o batas ng mga mararangal. Ito ay binubuo ng mga 
																							sumusunod: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Katapangan, ang una sa mga birtud </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tapang na mabuhay kung 
																							ito ay nararapat at mamatay kung ito ay nararapat. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Pagwaksi sa karuwagan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lahat ng kasalanan, maliit man o 
																							malaki ay maaring patawarin liban sa karuwagan at pagnanakaw. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Katapatan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang katapatan ay sa emperador, sunod ay 
																							sa pamilya, komunidad, at sa susunod na henerasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Kalinisan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaking oras sa ritwal nila ang ginugugol sa paglilinis. 
																							Ang karumihan ay isang kasalanan sa diyos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa alamat ng Shintoismo, isang araw ay may dalawang diyos na bumisita sa 
																							mundong balot pa noon sa tubig. Ito ay si Izagani at ang kanyang nakababatang 
																							kapatid na babaeng si Izanami. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang ang dalawa ay nasa tulay ng langit, kinuha 
																							nila ang sibat at itinusok sa tubig. Nang kanilang inangat ang sibat may tubig na 
																							pumatak sa dulo nito at ito ang naging isla ng Onogoso. Sa islang ito nanirahan ang 
																							dalawa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa pagniniig ng dalawa ay isinilang ang islang tinawag na Futa-na. 
																							Matapos nito, marami pang isla ang sumunod. Pagkatapos isinilang naman ang mga 
																							diyos at sa huli ay ang tatlong anak: ang diyos ng araw (Amaterasu-Omikami), ang 
																							diyos ng buwan at ang diyos ng bagyo (Susa-No-Wo). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula kay Amaterasu-Omikami 
																							(diyos ng araw) ay ang apong si Jimmu-Tenno na naging unang emperador o Mikado 
																							ng Japan at dito na nagsimula ang kasaysayan ng Japan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan, kahit pa maraming naging sekta ang Shintoismo, karamihan 
																							ay naniniwala sa mga sumusunod na aral: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. ang maging matapang, tapat at malinis, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. na ang ama at ina ng mga Hapon ay nagmula kay Izagani at Izanami, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. na ang buhay ay mabuti, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. na ang mundo ay naghahayag ng kagandahan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. na ang gawa ay mas mahalaga kaysa argumento.</font></td>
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