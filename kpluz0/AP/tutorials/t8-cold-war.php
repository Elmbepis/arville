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
<title>Ang Kasaysayan ng 'Cold War' - Araling Panlipunan sa KPluz.com</title>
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
										Ang Kasaysayan ng 'Cold War'</font></span></p>
										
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
														Simula ng 'Cold War'</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bansang Estados Unidos at Unyong Sobyet ang naging makapangyarihang 																							bansa matapos ang Ikalawang Digmaang Pandaigdig. Hindi naging mabuti ang 																							ugnayan ng mga bansang ito na tinatawag na superpower. Ang matinding kompetensyang naganap sa pagitan ng 																							mga bansang ito noong 1940's&nbsp; ay nauwi sa 'Cold War' na tumagal mula 1947 hanggang 1991. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lamang tunggalian ng kapangyarihan 																							kundi ideolohiya ang kinatawan ng bawat bansa. Ang Estados Unidos ang nagtaguyod 																							ng demokrasya at kapitalismo samantalang ang Unyong Sobyet ay kumatawan sa 																							sosyalismo at komunismo. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malaki ang papel sa muling pag-aayos ng daigdig ng Estados Unidos bilang 																							pinakamalakas na kapangyarihang kapitalista. Upang mapigil nito ang paglaganap ng 																							sosyalismo at komunismo ng USSR, gumawa ito ng iba’t ibang hakbang. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng Marshall Plan, tiniyak ng Estados Unidos ang pagbangon ng 																							kanlurang Europa bilang kapanalig sa kanluran. Sa silangan, tiniyak din nito ang 																							pagbangon ng Hapon sa pamamahala ni Heneral Douglas MacArthur. 																							</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Tunay na Sanhi ng 'Cold War' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Estados Unidos at Unyong Sobyet ay magkakampi at kasama sa mga 																							bansang nagtatag ng 'Nagkakaisang mga Bansa'. Dumating ang pagkakataon na sila’y 																							nagkaroon ng 'Cold War' o tunggaliang hindi tuwirang labanan kundi magkaribal na 																							militar at pagkawala ng tiwala sa isa’t isa. 																							May mga pangyayaring namagitan sa kanila na lumikha ng tension dahil sa 																							paglalaban ng ideolohiyang kanilang pinaniniwalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Estados Unidos ang 																							pangunahing bansang demokratiko, samantalang ang Unyong Sobyet ay komunista. 																							Ang kanilang sistemang pulitikal ay nakaapekto sa maraming bansa. 																							Upang mapanatili ng Unyong Sobyet ang kapangyarihan sa Silangang Europa, 																							pinutol nito ang pakikipag-ugnayan sa mga kanluraning bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naputol ang kalakalan, 																							limitado ang paglalakbay, bawal ang pahayagan, magasin, aklat, at programa sa radio.&nbsp; 																							Ito ay tinagurian ni Winston Churchill na Iron Curtain o pampulitikang paghahati sa 																							pagitan ng Soviet Bloc at taga-Kanluran. Lalo pang umigting ang di pagkakaunawaan 																							dahil sa hindi pagkakaroon ng bukas na kalakalan ng mga ito. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1945, hiniling ni Stalin na magtayo ng base military sa ilang bahagi ng Black 																							Sea at Aegean Sea. Bahagi ito ng pagpapalawak ng Unyong Sobyet. 																							Bilang pagtugon sa isinasagawang pagpapalawak ng Unyong Sobyet, 																							nagpalabas noong 1947 ng isang patakaran si Harry S. Truman, pangulo ng Estados 																							Unidos, ng Truman Doctrine. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Layunin ng 'Truman Doctrine' na ito ang magbigay ng ayudang pulitikal, militar, at pang-ekonomiko sa lahat ng demokratikong bansang nanganganib sa mga mapanakop na puwersa ng komunismo. Ito ay nagresulta sa pagpapadala ng mga hukbong Amerikano sa Gresya at Turkey upang hadlangan ang pagpapalaganap ng Komunismo sa mga bansang ito. </font></td>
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
														Mga Bansang Kasangkot</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa 'Cold War'</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dalawang bansa ang naging makapangyarihan pagkatapos ng Ikalawang 																							Digmaang Pandaigdig. Ito ay ang Estados Unidos at Unyong Sobyet. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga 																							pangunahing kaalyansa ng Estados Unidos noong panahon ng 'Cold War' ay ang 																							Britanya, Pransya, Kanlurang Alemanya, Hapon, at Canada. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Unyong Sobyet 																							naman ay ang mga bansa sa bahagi ng Silangang Europa tulad ng Bulgaria, 																							Czechoslovakia, Hungary, Poland, Silangang Alemanya, at Romania. Ang Cuba at 																							Tsina ay nasa kampo ng sosyalismo. 																							 																							</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Bansang Nasa Ilalim ng </font>
																							<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Impluwensya ng Amerika at Russia 																							 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkatapos mapasailalim sa impluwensya ng demokrasya at komunismo ang 																							mga bansa ay nanatiling tapat sa kanilang paniniwala. 																							Hindi natapos sa Silangan at Kanlurang Germany ang tunggalian ng dalawang 																							bansa. Napunta ang tagisan nila ng galing sa mga bansa sa Asya na nahati rin dahil sa 																							kanilang mga ideolohiya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa nito ay Korea. Ang mga Ruso ang namahala sa mga nakatalaga sa hilaga 38° latitud (38th parallel) sa Korea samantalang ang mga 																							Amerikano naman ang nasa timog. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago pa man nahati ang Korea, napagkasunduan 																							na ng Estados Unidos at Unyong Sobyet na gawin nilang isang malayang bansa ang 																							Korea at bigyan ito ng malayang halalan upang makapagtatag ng isang sentral na 																							pamahalaan. Ngunit ang kasunduang ito ay hindi sinunod ng mga Ruso at sa halip, 																							nagtayo pa sila ng komunistang pamahalaan sa Hilagang Korea. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Vietnam ay nahati sa Hilaga (17th parallel) sa pamumuno ng mga Ruso at 																							ang Timog sa pamumuno ng mga Amerikano. 																							Ang Tsina ay nahati rin sa dalawa. Ang isa ay sa pamumuno ni Dr. Sun Yat Sen 																							at ang isa ay sa pamumuno ni Mao Zedong. 																							 																							</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Kaganapan sa Bawat Bansa </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Kanlurang Alemanya, na binuo noong Mayo 23, 1949 mula sa mga estadong napasailalim sa mga puwersa ng Pransya, Gran Britanya, at Estados Unidos, ay tinawag na 'Federal Republic of Germany'. Ginamit nito ang parliyamentaryong uri 																							ng pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Silangang Alemanya naman na nabuo rin noong 1949 ay sumailalim sa komunistang 																							pamumuno ng Unyong Sobyet. Ito ay kinilala bilang 'German Democratic Republic'. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Laban sa nakibakang Tsino sa pamumuno ni Mao, sinuportahan ng Estados 																							Unidos ang pamahalaang Chiang-Kai-Shek. Ganoon din ang Vietnam, Cambodia, at 																							Laos. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Timog-Kanluran at Timog Asya, sinikap nitong magkaroon ng maiinit na 																							ugnayan sa Turkey, Iran, at India. 																							Malakas ang suportang ibinigay ng USSR sa mga pamahalaang sosyalista sa 																							Silangang Europa, Mongolia, at Hilagang Korea. Ganoon din sa Asya, Aprika, at Latin 																							Amerika.</font></td>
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
														Mga Epekto ng 'Cold War'</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kompetisyon sa Kalawakan ng USSR at USA 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naunahan ng USSR ang USA sa pagpapadala ng sasakyang pangkalawakan. 																							Binuksan ng paglipad ng Sputnik I noong Oktubre 1957 ang Panahon ng Kalawakan 																							(Space Age). Una ring nagpadala ng tao sa kalawakan ang USSR. Si Yuri Gagarin ang 																							unang cosmonaut na lumigid sa mundo, sakay ng Vostok I noong 1961. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naabutan at nahigitan pa ng USA ang USSR nang nakaikot sa mundo nang 																							tatlong beses noong 1962 si John Glenn Jr. sa sasakyang Friendship 7. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinundan pa ito ng matagumpay na misyon noong Hulyo 20, 1969 nang unang 																							makatapak sa buwan ang tao sa katauhan ng mga Amerikanong astronauts na sina Neil 																							Armstrong at Edwin Aldrin. Kasama rin sa biyaheng ito si Michael Collins.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naunahan din ng USA ang USSR sa paggamit ng puwersang atomika. 																							Nakagawa ito ng unang submarino na pinatatakbo ng puwersang nukleyar, ang USS 																							Nautilus. Hindi lamang sa gamit pandigma ginagamit ng USA ang lakas atomika kundi 																							pati sa panahon ng kapayapaan. Ginagamit ito sa medisina, agrikultura, transportasyon, 																							at komunikasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-10 ng Hulyo, 1962, pinalipad sa kalawakan ang Telstar, 																							isang pang-komunikasyong satellite. Nagulat ang buong mundo sa nagawang ito ng 																							USA. Sa pamamagitan nito, maaari nang makatanggap ng tawag sa telepono at 																							makakita ng palabas sa telebisyon mula sa ibang bansa. 																							</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Mabuting Epekto ng 'Cold War' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Estados Unidos at Unyong Sobyet ay nagpasikat sa pagpapalaganap ng 																							kanilang ideolohiya. Bukod sa larangan ng militar, tiniyak din ng Estados Unidos na maayos ang takbo ng ekonomiya ng pandaigdigang sistemang kapitalista. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binuo ang 																							International Monetary Fund (IMF) upang ayusin ang daloy ng malayang kalakalan sa 																							mundo. Kasabay ring inayos ang International Bank for Rehabilitation and 																							Reconstruction (IBRR) o World Bank upang tumulong sa gawaing rehabilitasyon at 																							rekonstruksyon. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkamatay ni Stalin ng USSR, hiniling ni Khrushchev ang Peaceful Coexistence 																							o Mapayapang Pakikipamuhay sa halip na pakikipaglaban sa digmaan. 																							Isinulong ni Mikhail Gorbachev ang glasnost o pagiging bukas ng pamunuan sa 																							pamayanan at perestroika o pagbabago ng pangangasiwa sa ekonomiya. 																							Nagkasundo sina Gorbachev ng Unyong Sobyet at Ronald Reagan ng Amerika 																							na tapusin na ang 'arms race' upang maituon ang badyet sa ekonomiya. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming imbensiyon ang naisagawa ng dalawang panig. Ang pagpapalipad ng 																							Sputnik I ng USSR, Vostok I, sakay si Yuri Gagarin, unang cosmonaut na lumigid sa 																							mundo. 																							Ang USA naman ang nagpalipad ng Friendship 7, Apollo 11, at mga puwersang 																							nukleyar na hindi lang ginamit sa digmaan kundi sa medisina at komunikasyon satellite. 																							</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Di-Mabuting Epekto ng 'Cold War' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa 'Cold War', umigting ang di pagkakaunawaan sa pampulitika, pangmilitar, 																							at kalakalan ng mga bansa. 																							Bumaba ang moral ng mga manggagawa ng Unyong Sobyet na nagdulot ng 																							malaking suliraning pang-ekonomiya. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa matinding sigalot bunga ng 'Cold War', pilit na iginiit ng dalawang puwersa 																							ang kanilang pamamalakad kaya’t nawalan ng tunay na pagkakaisa. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May banta ng digmaan nang magkaroon ng mga samahang pansandatahan 																							tulad ng North Atlantic Treaty Organization (NATO), WARSAW Treaty Organization o 																							Warsaw Pact, at 'Non-aligned Movement'.</font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagtatapos ng 'Cold War'</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">'Timeline' ng Pagwawakas ng 'Cold War' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1953 - Namatay si Marshal Joseph Stalin ng Soviet Union. 																							Pinalitan siya ni Nikita Khrushchev na nagtakda ng mga bagong 																							patakaran. Ito ay ang Peaceful Coexistence sa mga Kanluranin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1969 - Naging pangulo ng United States si Richard Nixon. 																							Pinaunlad niya ang relasyon ng US sa USSR sa pamamagitan ng Détente 																							o pagpapaluwag ng tensyon. 																							Inalis ang tropang Amerikano sa Vietnam. 																							Dinalaw ang China at USSR. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1972 - Nilagdaan ang SALT o Strategic Arms Limitation Treaty. Kasamang 																							lumagda si Leonid Breznev. Nakapagbigay ito ng malaking pag-asa na malimitahan na ang panganib 																							ng pagkakaroon ng digmaang nukleyar. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1974 - Nagbitiw sa tungkulin si Richard Nixon dahil sa Watergate Scandal. Nagkaroon uli ng tensyon sa pagitan ng dalawang bansa. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1985 - Naging pangulo ng Russia si Mikhail Gorbachev. Ipinatupad niya ang mga 																							bagong patakaran sa Russia tulad ng: 1) Glastnost o openness, pagiging transparent ng pamahalaan, 2) Perestroika o muling pagsasaayos ng ekonomiya, at 3) Democratizasiya o democratization, pagboto ng mga mamamayan ng kanilang 																							pinuno. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1987 - Nilagdaan nina Gorbachev at Reagan ang Intermediate Range Nuclear 																							Forces (INF) sa Wahington D.C. 																							Ito ang kauna-unahang kasunduan sa kasaysayan na nag-alis ng lahat ng 																							uri ng armas nukleyar. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1989 - Binuwag ang Berlin Wall na naghiwalay sa silangan at kanlurang bahagi ng Alemanya mula 1961. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1990 - Pinagsanib ang Silangan at Kanlurang Germany noong buwan ng 																							Oktubre. Noong buwan ng Nobyembre ay nilagdaan ang 'Charter of Paris for a New Europe' 																							na may 34 estado. Sila ang kumakatawan sa Silangan at Kanlurang 																							Europe. Ito na rin ang naging hudyat ng pagwawakas ng 'Cold War'. 																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1991 - Nawalan ng control ang Soviet Communist Party sa pamahalaan na 																							naging dahilan ng pagkabuwag ng Unyong Sobyet.</font></td>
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