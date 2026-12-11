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
<title>Imperyalismo (Ika-15 Hanggang Ika-20 Siglo) - Araling Panlipunan sa 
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Imperyalismo </font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										&nbsp;(Ika-15 Hanggang Ika-20 Siglo)</font></span></p>
										
										<div align="center">
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Pangkatubigang 
														Imperyo</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kasunduan ng Tordesillas</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay naglatag ng matatag na dahilan ng paghahati 
																							ng mundo sa pagitan ng Espanya at Portugal. Ang dalawang Europeong bansa lamang 
																							na ito ang kumilala sa nabanggit na kasunduan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Olandiya, Pransiya 
																							at Inglaterra ay mga bansang nagkaroon din ng interes na sumali sa 
																							paligsahan ukol sa panggagalugad ng mga kayamanan sa mga kalupaang nasa labas 
																							ng Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang pagbili at pagbebenta ng mga alipin ay 
																							naging bahagi na rin ng pakikipagkalakalan ng mga bansang Europeo. Ito'y sa kadahilanang 
																							dumami ang mga plantasyon ng iba't ibang produktong agrikultura at nangangailangan 
																							ng mga manggagawa na karamihan ay nanggaling sa mga lupaing naging kolonya ng 
																							mga bansang Europeo. 
																							 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Imperyo ng Portugal </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang interes ng Portugal sa Aprika at sa Asya ay nakatutok sa pakikipagkalakalan at hindi sa pananakop. Ang mga Portuges ang kauna-unahang mga 
																							Europeong nakapaglayag sa Karagatang Indian. Dito nila nakita na ang kabilang 
																							bahagi pala ng mundo ay matagal nang ginalugad ng mga Asyanong mandaragat at 
																							mangangalakal. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos ang ginawang ekspedisyon ni Vasco de Gama, noong ika-15 
																							siglo ay patuloy silang nagpadala ng mga sasakyang pandagat na manggagalugad sa 
																							iba pang mga katubigan at dito nakilala si Pedro Alvares Cabral. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Pedro Alvares Cabral</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pedro Alvares Cabral ay isang mandaragat na Portuges. Nalagpasan niya ang isang madugong 
																							pakikidigma sa mga Muslim na mangangalakal at tinalo ang isang malaking Arabeng 
																							sasakyang pandagat upang kanyang lubusang maitatag ang malaking kolonya ng 
																							Portugal sa mga islang nasa Karagatan ng Indian. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang naging dahilan ng paglalagay ng mga baseng pangkatubigan ng Portugal 
																							sa may Karagatan ng Indian, sa may Look ng Persiya at sa Timog Silangang Asya. Ito 
																							ang mga lugar na kung saan ay naglagay ang Portugal ng industriya ng paggawaan ng 
																							mga sasakyang pandagat na noong panahon na iyon ay malaking pera ang inakyat sa 
																							kanyang kabang yaman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasunod nito ay ang pagpapalawak ng bansa sa kanyang 
																							teritoryo sa silangang bahagi tungo sa Moluccas o ang kilala bilang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Isla ng mga 
																							Panlasa'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> hanggang sa magkaroon sila ng matatag na lugar para sa pakikipagkalakalan 
																							sa Tsina at Hapon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maging ang kasalukuyang bansang Brazil ay natuklasan at nasakop din ni Cabral para sa 
																							Portugal samantalang ang malaking bahagi ng Timog Amerika ay naging sakop ng 
																							Espanya. Ang mga Portuges ay naglagay dito ng mga plantasyon ng tubo, tabako, kape 
																							at bulak. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa dahilang ang lokal na populasyon ay di nakasasapat sa mga manggagawa 
																							na magtratrabaho sa mga plantasyon ay kinailangang magdala ng mga aliping itim na 
																							manggagawa mula sa Aprika. Isa sa natirang kolonya ng Portugal ang Brazil hanggang 
																							sa huling bahagi ng ika-15 siglo. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Imperyo ng Espanya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Espanyol conquistador o mananakop ay dumating sa Timog Amerika upang 'paglingkuran ang Diyos at ang hari ng Espanya'. Ito ang naging matibay niyang katwiran kung bakit nagpasimula ang Espanya sa kanyang pag-kolonya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration: underline" color="#990000">Hernan Cortes</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa sa mga kilalang Kastilang conquistador ay si Hernan Cortes na tumungo sa Mehiko upang maghanap ng yaman at gintong marami noong panahong iyon sa lugar na nabanggit. Siya ay dumaong sa Tenochtitlan, ang kabisera ng Kabihasnang Aztec. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang pagdaong sa Mehiko ay naging isang kababalaghan para sa mga taong nakakita ng kanyang hukbo sa dahilang ang akala ng mga katutubo ay naganap na ang propesiya ukol sa pagdating ng isang maalamat nilang diyos, si Quetzatcoatl. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinaniniwalaan ng mga Aztec na ang diyos nilang ito'y na-exile at balang-araw ay darating ito upang maghari sa Angkan ng Aztec. Kaya ang hari na si Montezuma II ay nagbigay sa kanya ng malaking bahagdan ng ginto at pilak bilang regalo sa kanyang pagdating.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kayamanang mayroon ang kabisera noong panahon ay isang malaking motibasyon para sa mga Kastila at isiping sakupin ito. Sa nangyaring labanan sa dalawang grupo ay mas maraming namatay sa mga Aztec na halos umabot sa 50,000 kaya matapos ang tatlong taon ay naghari sa Mehiko si Hernan Cortes.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Francisco Pizarro</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa pang Kastilang conquistador si Francisco Pizarro, ang sumakop sa Imperyo ng mga Inca na kasalukuyang bansa ng Peru. Hinuli niya at pinatubos ang pinunong si Atahualpa at pinatay ang 2,000 mga sundalong bantay nito. Matapos siyang bayaran ng ginto at pilak upang pakawalan ang kanilang pinuno ay minabuti pa rin niyang patayin ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa dahilang namatay na ang pinunong Inca, ang lakas ng kapangyarihan ng mga Kastila ay umigting at nakontrol nito ang 975,000 kilometro kuwadrado ng kalupaan sa Timog Amerika na may populasyon na 7 milyong tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Iba Pang Pananakop</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinundan pa ng mga Kastilang mananakop si Pizarro na ang naging pokus naman ay ang Hilagang Amerika gaya ni Hernando de Soto noong 1541 na narating ang Ilog ng Mississipi. Ginalugad naman ni Francisco Vasquez de Coronado ang Grand Canyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Kastila ay nagnais na magtayo ng mga kolonya di gaya ng mga Portuges na ang pinagbuti ay ang ukol sa kalakalan. Ang mga kolonya ng Espanya ay nakarating sa Kanlurang Indies, Sentral Amerika, Timog Amerika at ang ilang bahagi ng kasalukuyang Estados Unidos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Kastilang viceroy ang namuno sa mga nasakop niya at naging kolonya. Ang ginawang pamumuno ng mga Kastila sa kanyang kolonya ay may kahalong karahasan sa dahilang ang mga katutubo ay nais nilang sumunod sa mga batas na pinatutupad ng hari at makonberto sa Katolisismo. Pinuwersa nila ang mga katutubong magbigay ng libreng trabaho para sa Pamahalaang Kolonyal at sa pagtatayo ng mga Simbahan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagtatanim ng tubo at tabako ang mga pangunahing industriyang agrikultural ang kanilang itinatag at ang ikalimang bahagi ng matatagpuang ginto at pilak ay bahagi para sa Pamahalaang Kolonyal. Ang mga yamang ito ang nag-udyok din sa mga Espanyol ang maging tiwaling pinuno dahil sa paghahangad ng malaking kita. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kolonya ng Olandiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Olandiya ay nagpasimulang magkaroon ng malaking interes sa kalakalan simula noong ika-15 siglo matapos na makuha niya ang kanyang kalayaan sa mga Espanyol. Kaunti lamang ang mga yamang likas nito nguni't mayroon itong mayayamang mga mangangalakal na nakitang ang komersiyo ang maaring malaking pagkakikitaan nang paanhon na iyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ika-16 na siglo nang makamit nito ang Ginintuang Panahon sa komersiyo at kalakalan. Ang Amsterdam ang naging pinakamalaking siyudad sa komersiyo at ang mga Olandes ang mga Europeong nagtamasa ng mataas na antas ng pamumuhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1602 ay itinatag ng Olandiya ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Dutch East Indies Company'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> upang maging daan sa pagpapalawak ng kanyang komersiyo sa Asya. Ang pinakapunong himpilan nito ay inilagay sa Batavia, isla ng Java ng kasalukuyang bansa ng Indonesia. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lalo niyang napalakas ang pagiging makapangyarihan sa kalakalan ng mapaalis ang mga trade posts ng Ingles at Portuges sa Asya. Nang makuha niya ang Malaka sa mga Portuges ay tuluyan na nitong nakontrol ang kalakalan sa Spice Island. Gumamit din siya ng puwersa sa mga Muslim na mangangalakal upang di ito maging sagabal sa paglawak ng kanyang komersiyo at kalakalan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1621, sa tulong ng Ingles na nabigador na si Henry Hudson, nasakop ng mga Olandes ang baybayin ng Atlantiko ng Hilagang Amerika at ito rin ang naging simula ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Dutch West India Company'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inilagay ng kompanya ang kanyang himpilan sa Isla ng Manhattan na matatagpuan sa bunganga ng ilog ng Hudson. Ang mga Olandes ay nagtatatag din ng pamayanan sa Aprika sa pamamagitan ng mga Boers, mga magsasaka na nanirahan sa may Cape of Good Hope. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nguni't nang ika-17 siglo ay humina na ang kapangyarihang pangkomersiyo ng Olandiya at ito'y pinalitan ng Inglaterra bilang pinakamalakas na imperyong pangkatubigan ng Europa. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kolonya ng Pransiya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 1524 nang kinuha ng mga Pranses ang Italyanong nabigador na si Giovanni da Verrazano, upang hanapin ang Hilagang Kanluran daan mula sa Amerika tungo sa Asya. Nguni't di siya nagtagumpay sa ginawang panggagalugad at narating niya lamang ang Hilagang Carolina patungo sa Maine, ngayo'y estado ng Amerika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sampung taon ang nakaraan bago natagpuan ni Jacques Cartier ang kasalukuyang Montreal, Canada. Si Samuel de Champlain naman ang nakatagpo sa Quebec at si Robert Cavalier naman ang sumakop sa kabuuang bahagi ng Ilog ng Mississipi para sa Pransiya. Nagpadala rin sila ng mga Heswitang misyonero upang ikonberto ang mga katutubong Amerikano sa Katolisismo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakipagkalakalan sila sa mga katutubo sa pamamagitan ng pakikipagpalitan ng mga kumot, baril, alak para sa balat ng mga hayop at maging ang mga isda at kahoy na matatagpuan sa mga lugar na kanilang nasakop. Dinala rin ng mga Pranses ang mga aliping Aprikano sa mga islang kanilang sinakop sa Kanlurang Indies gaya ng St. Kitts, Martinique at Guadeloupe upang katulunging sila sa pagtatanim sa mga plantasyon ng tubo at tabako. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kolonya ng Inglaterra </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Inglaterra ay noong 1497 nagpasimulang magpakita ng interes sa pangkatubigang kalakalan. Si John Cabot na isang Italyanong nabigador ang nagbigay ng mga unang kolonya sa Inglaterra gaya ng Newfoundland, Nova Scotia at New England na kasalukuyan ay bahagi ng Canada at Amerika. Isang daan taon pa bago nakapagtayo ng permanenteng kolonya dito ang Inglaterra dahil sa mga panloob na alitan na nangyayari noon sa bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-15 siglo ang karamihang mga kapitan sa barko na Ingles ay naging pirata sa mga sasakyang pandagat ng mga Kastila at Portuges. Ito'y upang makapag-ipon ng ginto at pilak na napkahalaga noong panahon na iyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Francis Drake, isa sa kinilalang mahusay na nabigador noong panahon ng pamumuno ni Reyna Elisabeth I ng Inglaterra ay dating pirata. Siya ang kauna-unahang Ingles na nakalibot sa mundo. Makaraan ang anim na taon pinamunuan niya ang mga sasakyang pandagat ng mga Ingles na tumalo sa Spanish Armada. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagwasak sa Spanish Armada ay nagpahina sa kapangyarihang Espanya sa Europa. Naging bahagi ng teritoryo ng Inglaterra ang mga isla ng Jamaica, Bahamas at Barbados. Itinatag din nila ang English East India Company. Ipinakilala rin nila ang industriya ng tubo at tabako sa mga islang kanilang sinakop at pareho ng mga Pranses ay nagdala sila ng mga aliping Aprikano upang magtanim sa mga plantasyon. Malaki ang kanilang kinita sa mga patanimang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 1606 nang ang Virginia Company ng London ay nagpadala ng ekspedisyon sa Hilagang Amerika upang maghanap ng ginto at pilak. Itinatag ng kompanya ang isang permanenteng pamayanan sa Jamestown na sa kasalukuyan ay Virginia. Sinundan ito ng isang grupo ng mga mananampalatayang kabilang sa pilgrim na nagtatatag ng panibagong pamayanan sa Plymouth ngayon ay Massachusetts. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kalakalan ng Alipin o 'Slave Trade' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging malaking pangangailangan ng mga bansang Europeo ang mga manggagawa sa kanilang mga plantasyon. Dahil sa kakulangan ng mga magtatanim sa plantasyon ay naging kalakalan ang pakikipagpalitan ng mga produkto para sa mga aliping itim na magtratrabaho sa mga taniman. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ginawang hanapbuhay ng mga Europeo ang maghanap ng mga alipin sa Aprika maging gumamit man ng puwersa at pangaabuso sa mga ito. Napakahirap ng ginagawang paglalakbay ng mga alipin dahil mula sa kanilang pinanggalingan ang mga sasakyang ginagamit para magdala sa kanila sa pamilihan upang doon sila ipagbili ay hindi kondusibo para sakyan at napakatipid ang ginagawang pagpapakain sa kanila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga ganitong sitwasyon ay naging daan sa mga pag-aalsa ng malaking bilang ng mga aliping itim laban sa mga puting nangabuso sa kanila. Ang pinakamatagumpay na rebelyon na inilunsad ng mga alipin ay nangyari sa islang teritoryo ng Pransiya, ang Saint Domingue, noong 1793 at nagresulta sa pagiging malaya ng ngayon ay bansang Haiti noong 1804.</font></td>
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
														Epekto ng Panahon ng</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Eksplorasyon sa 
														Pamumuhay</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang panahon ng eksplorasyon ay nag-iwan ng malaking pagbabago sa 
																							pamumuhay ng lipunan at kabihasnan ng mundo. Ang pang-katubigang kalakalan at 
																							pananakop ng mga bansang Europeo ay naging daan sa pag-unlad ng ekonomiya ng 
																							Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamamaraan sa pakikipag-kalakalan at ang pagbabangko ay napaunlad 
																							kaya ito'y nagdulot ng malaking kita sa mga bansang Europeo. Ang pambansang 
																							ekonomiya na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Merkantilismo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay umusbong na binigyang diin ang kapangyarihan ng 
																							isang estado ay nakabatay sa yaman at dami ng ginto at pilak na mayroon ito. 
																							 
																							 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Rebolusyong Komersyal </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-16 na siglo ay pinalitan ng mga nasyon ang dating mga siyudad at 
																							pamayanan bilang pang-ekonomiyang yunit ng lipunan. Bawa't isang nasyon ay may 
																							iba't ibang pamamaraang ginagamit sa kanilang mga pamilihan at pakikipagkalakalan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pamamaraang ito ay naging dahilan para patuloy na mamuhunan ang mga 
																							mangangalakal at maghangad ng malaking tubo. Nagsilbi itong panimula sa 
																							pagkakaroon ng ekonomiyang pera o money economy. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang naging puhunang ibinibigay ng mga nagnanais na sumuporta sa 
																							panggagalugad kaya nangailangan ng mga taong maaring magpahiram o magpautang 
																							ng pera sa mga ilulunsad na mga ekspedisyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga mangangalakal noong una ay 
																							nanghiram sa mga mayayamang may banko gaya ng pamilya ng Medici sa Florence, 
																							Italya at ang Fuggers ng Ausburg, Alemanya. Naging mabisang instrumento sa pagaakyat 
																							ng malaking kita ang ganitong klase ng kalakalan kaya ang mga nabanggit na 
																							pamilya ay yumaman ng husto pagdating ng ika-15 siglo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila rin ang mga naging 
																							pangunahing patron ng iba't ibang larangan ng sining sa dahilang maari silang magpaaral 
																							ng isang mahusay na pintor o iskultor. Ito'y nagbigay daan sa mas mataas na uri ng 
																							pamumuhay at kultura sa mga Europeo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagdating ng ika-16 na siglo ang mga bankong pag-aari at pinamumuhunan na ng 
																							mga bansa ang pumalit sa mga pamilyang may banko. Naragdagan pa ang tungkulin 
																							ng nasabing mga government chartered banks dahil maari rin silang magpalit ng pera 
																							mula sa isang bansa kung gagamitin sa ibang bansa(money changer) at nagtatakda rin 
																							ito ng halaga upang maging kapalit ng pera ng isang bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga indibidwal naman 
																							na nais maragdagan ang kanilang mga kita ay pumasok sa tinatawag na joint stock 
																							companies. Ito'y mga organisasyon na nagbibili ng stocks o nakikihati sa mga kikitain 
																							mula sa eksplorasyon at nagbabakasakali sa maaring maging bunga ng mga 
																							ekspedisyong pinadadala sa Asya, Aprika at Timog Amerika. Kung magkaroon man ng 
																							mga pagkalugi ay madaling mapondohan muli sa dahilang marami ang namumuhunan 
																							at nagpapatakbo ng negosyong pagbabangko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga nakilalang joint stock 
																							companies ay ang Dutch East India Company at ang pamahalaan ng Olandiya na 
																							nagkaroon ng malaking pagkontrol sa mga kalakalan sa lupalop ng Aprika at East 
																							Indies. Nagbigay din ito ng kapangyarihan upang maglunsad ng mga digmaan, 
																							humadlang ng mga sasakyang pandagat, gumawa ng coin money at magtatag ng mga 
																							pangkomersyong kolonya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pamahalaan na kaugnay nila ay kumikita sa 
																							pamamagitan ng mga buwis na ibinabayad ng mga kompanya at mga mamahaling mga 
																							produkto na galing sa mga kolonya. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Merkantilismo</font><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000"> at </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagpaparami ng Pera </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang masimulang gamitin ang perang barya, ang mga ginto at pilak na 
																							dinadala sa mga bansang nangolonya ay lalong naging mahalaga hanggang ito ang 
																							naging dahilan ng pagtaas ng halaga ng pera. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming mga indibidwal ang 
																							nagpasimulang pagsamahin ang pera, ideya, hilaw na mga materyales, at paggawa na 
																							tinawag na mga entreprenyur. Ang mga taong ito ay kumita ng malaki na nagsilbing 
																							daan sa malakihang kalakalan at komesryo sa ibayaong dagat ng mga bansang 
																							Portugal, Espanya, Inglaterra at Olandiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito rin ang naging daan upang ang dating 
																							mga siyudad estado na maunlad gaya ng Venice at Genoa sa Italya ay unti-unting 
																							humina ang kalakalan sa ibayong dagat. 
																							Isinilang ang sistemang pangkabuhayan na Merkantilismo na kung saan ang 
																							kapangyarihan ng isang bansa ay nakasalalay sa yaman nitong taglay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang '</font><font face="Verdana" style="font-size: 13pt" color="#990000">merkantilismo'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang sistema kung saan nagpapayaman nang husto ang isang bansa sa pamamagitan ng pakikipagkalakan sa ibang bansa. Pinaniniwalaan 
																							ng mga Europeo na ang dami o bulyon ng ginto at pilak na pag-aari ng isang bansa ang nagpapakilala ng katatagan nito. 
																							 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-iisip ito ang lalong nagtulak sa mga bansang Europeo upang maghanap ng 
																							mga kolonya na maaring mapagkunan ng malaking bilang nga mga mineral gaya ng 
																							ginto at pilak. Ito ang naging pamamaraan ng Espanya ng sakupin nito ang malaking 
																							bahagi ng Kabihasnang Inca sa Peru at ng Aztec sa Mehiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang isa pang 
																							pamamaraan ay ang pakikipagkalakalan sa pamamagitan ng mas maraming bilang ng 
																							iniluluwas na produkto mula sa kanila tungo sa kanilang mga kolonya at maliit na 
																							bahagi lamang ang kanilang pinapapasok na produkto mula sa kolonya tungo sa 
																							kanilang mga bansa upang maiwasan ang kompetisyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging malaking gamit para sa mga bansang nangolonya ang mga hilaw na 
																							materyales at pagtatatag ng mga pamilihan sa kanilang mga kolonya. Ang pangunahing 
																							dahilan ng pagkakaroon ng mga kolonya ay para makatulong sa pagiging matatag ng 
																							pangkabuhayan ng mga bansang Kolonyal at pagtatayo ng mga Imperyo sa ibayong 
																							dagat. 
																							 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagbabagong Panlipunan at</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pang-relihiyong Kaisipan sa Europa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumaki ang mga populasyon sa Europa matapos ang Black Death at lumaki 
																							ang mga sentro ng kalakalan ng bawa't isang bansa dahil sa mga naging kolonya sa 
																							ibang lupalop. Bagong mga ideya, kaisipan at produkto ang pumasok sa Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							mga pagkaing gaya ng mais, tsokolate, at patatas at mga inuming gaya ng kape at tsaa 
																							ay naging mataas ang pangangailangan para sa mg Europeo. Ang mga ivory na galing 
																							sa Aprika, pabango, seda at mga alahas na galing sa Silangang Asya ay nakilala sa 
																							mga pamilihan ng Europa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nabuo rin ang panggitnang uri ng mga tao sa lipunan na karamihan ay mga 
																							mangangalakal na yumaman dahil sa kalakalan. Nakilala ang iba't ibang paniniwala at 
																							kultura ng Asya sa Europa at ng Europa sa Asya. Maging ang mga benepisyo ng mga 
																							manggagawa ay nabigyang tuon din sa dahilang kailangan ng mga malulusog na 
																							manggagawa sa mga agrikultural na plantasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ibayong dagat na kolonya ay 
																							naging laglagan din ng mga sobrang produkto nila at tapunan ng mga mahihirap, 
																							kriminal at outcasts sa kanilang lipunan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil din sa pang-ekonomiyang presyur at ibang pananampalataya ay 
																							maraming mga Europeo ang umalis sa kanilang mga bansa upang magpunta sa Timog 
																							Amerika. Karaniwan silang bumuo ng kanilang mga pamayanan sa mga teritoryong 
																							pag-aari ng Olandiya at Inglaterra. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mas naging bukas o tolerable ang mga nasabing 
																							bansang Europeo kaysa sa mga Kastilang pinapatay ang mga taong tiwalag sa 
																							Katolisismo o kaaway ng Simbahan sa pamamagitan ng Inquisition at ng mga Pranses 
																							sa kanilang ginawa sa mga Protestanteng Huguenots. 
																							 
																							 
																							 
																							</font></td>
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