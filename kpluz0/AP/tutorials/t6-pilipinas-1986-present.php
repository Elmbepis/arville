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
<title>Ang Pilipinas Mula 1986 Hanggang Kasalukuyan - Araling Panlipunan sa 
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:50px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Ang Pilipinas Mula 1986</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Hanggang 
										Kasalukuyan</font></span>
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
														Ang Pag</font></b></font><b><font face="Arial" color="#800080" style="font-size: 18pt">-usbong</font><font face="Arial" color="#800080" style="font-size: 18pt"> 
														ng</font></b><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pambansang Pagkakaisa</font></b><font face="Arial" style="font-size: 18pt">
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Batas Militar Bilang</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Panahon ng Paniniil </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kalayaan ng mga Pilipino ay naagaw nang dumating ang mga dayuhang mananakop. Sa loob ng mahabang panahon, pinagpunyagian ng mga bayani ng ating lahi na 
																							muli itong makuha mula sa mga Kastila, sa 
																							mga Amerikano, at sa mga Hapon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang maabot ang kalayaan at lubos na 
																							napasakamay ng mga Pilipino ang pamamahala, nagkaroon ng katiwasayan at 
																							kapanatagan ng loob ang mga mamamayan. Nakaranas tayo ng demokrasya sa 
																							ilalim ng pamamahala mismo ng mga Pilipino.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subalit nang dumating ang 
																							panahon ng 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">batas militar</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa ilalim ni Pangulong Marcos, ang demokrasya sa ating bansa ay muling nagwakas. 
																							Ang masakit dito, kapwa Pilipino rin ang umagaw ng demokrasyang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong panahon ng batas militar, ang lahat ng kapangyarihan ng pamahalaan ay naipon kay 
																							Pangulong Marcos at sa mga taong nakapaligid sa kanya, unang-una na ang 
																							militar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga kalabang partido ay nawalan ng karapatang magbigay man lamang ng 
																							anumang puna. Ang mga lider ng 
																							oposisyong partido ay isa-isang minatyagan at pinagbintangang subersibo o 
																							kalaban ng pamahalaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lahat ng mga kritiko ng pamahalaan, manggagawa man o propesyonal, ay 
																							binansagang 'subersibo'. Sila'y tinugis at ikinulong nang walang paglilitis. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming manggagawa, intelektuwal, at propesyonal ang humiling ng 
																							pagbabago o kaya'y tumulong sa mga karaniwang mamamayan upang 
																							ipakipaglaban ang kanilang karapatan. Subalit marami sa kanila ang nakulong 
																							nang walang ebidensya, pinaslang ng militar, o naglahong parang bula.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga 
																							propesyonal at intelektuwal na 'ipinatapon sa ibang bansa' o inutusang lumabas 
																							ng bansa. Ang iba'y tumakas at nagkanlong sa ibang bansa upang makaiwas sa 
																							kapahamakan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Walang karapatan sa pamamahayag noong panahon ng batas militar. 
																							Sinumang mahulihan ng mga dokumentong tumutuligsa sa pamahalaan ay 
																							nalagay sa panganib. Isinara ang mga pahayagan, radyo at telebisyon, at ang 
																							mga itinira ay ipinailalim sa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gayundin, ang mga matataas na tao sa&nbsp; lipunan na iginagalang sa larangan ng negosyo at serbisyong publiko ay inalisan 
																							ng karapatan sa kanilang mga negosyo at korporasyon. Naisalin ang mga 
																							kapangyarihan sa pagmamay-ari ng mga korporasyon kay Pangulong Marcos, 
																							sa kanyang mga kaanak, at sa kanyang mga 'cronies' o alalay at kaibigan.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagbubuwis ng Buhay</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ni Ninoy Aquino 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang itinuring na pinakamabigat na puwersang maaaring magpabagsak 
																							kay Marcos sa isang malinis na halalan ay si Senador Benigno Aquino. Isa 
																							siyang matalinong pulitiko at mambabatas na naglingkod bilang isang 
																							mamamahayag at naging senador. Siya ang inaasahang mangunguna bilang 
																							kandidato ng oposisyon sa pagkapangulo kung hindi sana nagdeklara ng Batas 
																							Marsyal ang Pangulong Marcos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala bilang karibal sa Pangulong Marcos sa pwesto si Ninoy Aquino, 
																							nabigo siyang makipaglaban ng patas sa dahilang ginamit ni Pangulong Marcos 
																							ang lahat ng makinarya ng gobyerno upang mapanatili ang sarili sa puwesto. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakulong si Ninoy, kasama ng iba pang mga kilalang lider ng demokrasya sa 
																							bansa na sina Senador Jovito Salonga at Jose Diokno. Bukod sa kanila, di 
																							mabilang ang dami ng mga lider ng oposisyon ang nakulong o nawalan ng 
																							tungkulin sa pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa maraming taong pagkabilanggo, kahit sa loob ng kulungang militar ay 
																							nagawa ni Ninoy na magpahayag ng kanyang mga plataporma para sa bayan 
																							sakaling siya ay palayain. Maraming beses niyang hinamon si Marcos na ibalik 
																							ang mga prosesong demokratiko sa bansa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Unang-una dito ang pagtawag ng 
																							pambansang halalan upang mataya kung ang mga tao ay kuntento pa o hindi 
																							na sa kanyang liderato. Hiniling niya kay Marcos ang pagpapanumbalik ng 
																							pambansang pagkakaisa sa ilalim ng kanyang panukalang 'rekonsilyasyon' o 
																							pagkakaisa ng oposisyon at administrasyon, pagpapatigil ng paniniil at 
																							pagbubuwag ng batas militar.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subalit lahat ng ito'y nawalan ng saysay. Pitong 
																							taon at pitong buwang nakulong si Ninoy. Noong taong 1980, pinayagan siyang 
																							pumunta sa Amerika sa dahilang siya'y may karamdaman at doo'y 
																							magpapagamot. Tumanggap siya ng maraming banta na maaari siyang 
																							mapahamak kung itutuloy niya ang pagbalik. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 21, 1983, pagkaraan ng tatlong taong pamamalagi sa 
																							Amerika, nagpasyang umuwi si Ninoy alang-alang sa pinakamimithi niyang 
																							reskonsilyasyon sa bansa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Pilipinas ay nasadlak na sa malaking 
																							pagkakautang. Nagsisilisan na ang mga mamumuhunang dayuhan sa bansa. 
																							Ang mga mamamayan ay naghihirap, at ang pamahalaan ay bulag sa mga 
																							kinakailangang pagbabago.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanyang mga liham at mga isinulat bago siya 
																							lumulan ng eroplanong magdadala sa kanya sa Pilipinas, natanim sa isip ng mga 
																							Pilipino ang binitawan niyang mga salita. 'The Filipino is worth dying for.' Ang 
																							Pilipino ay karapat-dapat pagbuwisan ng buhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming tao ang nagpunta sa Manila International Airport o MIA. May 
																							mga dala silang dilaw na laso o kaya ay nakasuot ng damit na kulay dilaw. May 
																							mga banderang dilaw din na iwinawagayway. Sa mga plakard ay nakabandila 
																							ang malaking pangalan ni Ninoy. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanyang pagbaba sa MIA, sinalubong ng 
																							militar si Ninoy Aquino sa loob ng eroplano at muling inaresto. Dinala siya sa 
																							likod ng labasan at dumiretso sa Tarmac o babaan na hindi ipinagagamit sa 
																							sibilyan. Sa Tarmac ay binaril diumano ng isang assassin o bayarang kriminal si 
																							Ninoy Aquino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtangka diumano ang mga kasama niyang militar na iligtas siya 
																							at dahil doo'y nabaril at namatay ang taong bumaril kay Ninoy. Nagpalagay ang 
																							mga tao na walang hustisyang darating.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pag-usbong ng Diwa ng EDSA </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagkamatay ni Ninoy, umusbong ang diwa ng EDSA. Pinaglamayan 
																							ng bansa si Ninoy. Dinumog ang kanyang libing. Libu-libong tao ang naghatid sa 
																							kanya sa huling hantungan at nabuo ang islogang 'Hindi ka nag-iisa!' 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga sumunod na taon mula 1983 hanggang 1986, di mabilang na rally 
																							at martsa ang isinagawa ng iba't ibang grupong sibiko. Pinanguhanan ng 
																							kanyang asawang si Corazon Aquino, na kilala sa tawag na Cory, ang pagrarally 
																							sa Liwasang Bonifacio, simbahan ng Santo Domingo, sa Luneta at Quirino 
																							Grandstand upang alalahanin ang iba't ibang petsang may kinalaman kay Ninoy: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Agosto 21: Pagkamatay ni Ninoy, 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Setyembre 21, National Day of Sorrow (sa 
																							dahilang ito ang araw ng deklarasyon ng Batas Militar),</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nobyembre 27: 
																							Kapanganakan ni Ninoy.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging laman si Cory ng mga entablado at dininig ng 
																							mga tao ang kanyang mga panawagan. Libu-libong mamamayan mula sa iba't 
																							ibang antas ng buhay ang nagsidalo, nagsipagmartsa at di natakot sa mga 
																							militar. Kasabay ng paghiling ng hustisya para kay Ninoy, hinihiling nila ang pagalis 
																							ni Marcos sa puwesto at pagbabalik ng demokrasya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi naniwala ang pamahalaang Marcos na ayaw na sa kanya ng mga 
																							mamamayan. Samantala'y pinapayuhan na siya ng bansang Amerika kung saan 
																							may malaking pagkakautang ang bansa na ayusin ang lumalalang gulo sa 
																							Pilipinas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong buwan ng Nobyembre, 1985, nagpahayag si Pangulong Marcos na 
																							magaganap ang isang 'snap election' o biglaang halalan upang maipakitang nais pa rin 
																							ng mga Pilipino na siya ang mamuno. Inaasahan niyang sa muli niyang 
																							pagkakahalal ay mahihinto na ang maraming reklamo laban siya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong ng mga tao sa pangunguna ni G. Chino Roces, dating may-ari 
																							ng pahayagang ipinasara ni Marcos, ang kandidatura ni Cory Aquino. Nangalap 
																							siya ng isang milyong pirma upang makumbinsi si Cory na kailangan siya ng 
																							bayan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Pebrero 7, 1986, isinagawa ang 'snap elections'. Nagkaroon 
																							ng malawakang pananakot ng militar, pamimili ng boto, at pagpapalit ng balota. 
																							Nagkamatayan sa pangangalaga ng balota at maraming sibilyan ang nasaktan. 
																							Ipinroklama si Marcos bilang panalo sa halalan at nagsimula agad siyang maghanda sa 
																							kanyang inagurasyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malawakan ang mga kilos protestang sumunod sa Kalakhang Maynila at 
																							mga karatig-pook. Naglunsad si Cory Aquino ng 'civil 
																							disobedience' o hindi pagsunod sa mga patakaran ng pamahalaan at hindi 
																							pagtangkilik sa mga produktong pinamumuhunan ng mga 'cronies' ni Marcos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang 'mag-walk-out' o umalis ang mga nagsisipagkanbas ng boto sa halalan at 
																							ideklara nilang dinaya ang mga numero sa botohan, lalong lumakas ang 
																							puwersa ng mga taong nagsipagmartsa at nagkilos protesta.</font></td>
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
														Ang EDSA at ang 'People 
														Power'</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Ang Pag-aalsa ng Militar</b> 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa lumulubhang mga pangyayari noong panahon ng 'martial law', 
																							nagkaroon ng diskuntento sa ranggo ng mga militar. Nagbalak ang ilang pinuno nito ng isang coup 
																							d'etat o tangkang pag-agaw sa pamahalaan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Pebrero 22, 1986, 
																							isinagawa ng mga militar na kasangkot ang kanilang plano. Ang mga rebeldeng sundalo 
																							ay pinangunahan nina Kalihim Juan Ponce Enrile ng Tanggulang Pambansa at  
																							Fidel V. Ramos na Vice-Chief of Staff ng Hukbong Sandatahan ng Bansa at Pinuno ng Kampo Krame. Nagtipon sila sa Kampo Krame. Subali't habang sila ay 
																							naghahanda, napag-alaman ni Pangulong Marcos ang kanilang balak. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakakita ang mga mamamayan ng pag-asang mabago na ang 
																							pamahalaan. Sa dahilang maaring ikamatay ng mga sundalong rebelde ang 
																							kanilang pagbalikwas, dumagsa ang mga tao sa gitnang lansangan sa harap ng 
																							Kampo Krame upang kahit paano ay mabigyan ng proteksyon ang mga nagaalsang 
																							sundalo. Ang lansangang ito ay ang Epifanio Delos Santos Avenue o 
																							EDSA. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ninais ng simbahan sa pangunguna ni Cardinal Sin na maiwasan ang 
																							pagdanak ng dugo ng Pilipino kapwa Pilipino. Nanawagan din ang maybahay ni 
																							Ninoy na si Cory Aquino sa mga tao upang magsidalo sa EDSA at sama-samang 
																							manalangin tungo sa mapayapang solusyon sa nakasisindak na pangyayari.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Diwa ng EDSA </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Libu-libong mamamayan ang pumunta sa EDSA. Sinalubong nila nang 
																							walang takot ang mga tangke ng militar na nasa ilalim ng Chief of Staff ni Marcos na si Gen. Fabian Ver.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naghahanda ng pagsalakay sa Kampo Krame ang mga 
																							militar kung saan nagtipon ang mga sundalong rebelde. Hinihintay lamang nila 
																							ang utos ni Pangulong Marcos. Sa pamamagitan ng Radyo Veritas, Katolikong 
																							istasyon ng radyo, nakaabot sa mga tao ang mga panawagan at 
																							nakapagsagawa ng mga pagkilos ang mga rebeldeng militar at sibilyan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang ipaputol ni Marcos ang brodkast sa Veritas, humanap sila ng ibang istasyon ng 
																							radyo sa pangunguna ni June Keithley at naipagpatuloy ang pagkilos. Sa loob 
																							ng limang araw, nagkapit-bisig ang mga pari at madre, at mga karaniwang 
																							mamamayan upang manalangin, magbigay ng bulaklak sa mga kalabang militar, 
																							at himukin ang mga militar ng pamahalaan na ihinto ang pagsalakay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umabot ng apat na araw ang pagbabantay ng mga tao sa EDSA. Ang 
																							kahabaan ng EDSA ay napuno ng maraming tao. Nagdasal sila araw at gabi, 
																							nag-awitan, at ipinanalangin ang tahimik na pag-alis ni Marcos sa Malakanyang. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Pebrero 25, 1986, sinikap pa rin ni Marcos na siya ay mailuklok bilang 
																							Pangulo ng Pilipinas. Nanumpa siya sa harap ni Cesar Virata na noo'y Punong 
																							Ministro ng kanyang diktadurya. Samantala, nagkaroon din ng seremonya sa 
																							Club Filipino sa Makati.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Idineklara ang isang rebolusyonaryong pamahalaan at 
																							pinanumpa si Gng. Corazon Aquino sa harap naman ni Chief Justice Claudio 
																							Teehankee, upang kung sakaling bumagsak si Marcos, ay hindi maiiwang 
																							walang pangulo ang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumabas sa telebisyon ang panunumpa ni Marcos, subalit hindi natapos 
																							ang seremonya at naputol ang mga linya ng radyo at telebisyon ng gobyerno. 
																							Nang mangyari ito, tuluyan nang nawalan ng kapangyarihan si Pangulong 
																							Marcos. Kinailangang magdesisyon siya kung sasalakay ang mga militar sa 
																							EDSA o lisanin niya ang Malakanyang upang maiwasan ang pagdanak ng dugo. 
																							Pinili niya ang pangalawa.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong gabi ring iyon, siya at ang kanyang pamilya ay 
																							lumulan sa isang eroplanong naghatid sa kanya sa Hawaii, kung saan doon na 
																							siya inabot ng kamatayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang rebolusyong naganap sa EDSA ay kinilala sa buong mundo bilang 
																							halimbawa ng isang mapayapang rebolusyon na sa Pilipinas unang nasaksihan. 
																							Ang pag-aalsang naganap ay tinawag sa kasaysayan na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'EDSA people power.'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> Ang pagkakaisa at damdaming makabayan ang nagbunsod sa ganitong pag-aalsa. 
																							Ito ang diwa ng EDSA.</font></td>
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
														Ang 
														Panunumbalik ng</font></b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Demokrasya sa Pilipinas</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pamahalaang Aquino</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Panahon ng 
																							Pagbabago</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pangulong Corazon Aquino ang ika-7 
																							Pangulo ng Republika ng Pilipinas at siya ring 
																							kauna-unahang babae na naging Pangulo ng bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang makaalis ang mga Marcos, nagdiwang 
																							ang mga Pilipino. Nagsimulang manungkulan si 
																							Pangulong Aquino sa gitna ng maraming suliraning 
																							naiwanan ng tumakas na pangulo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag ng bagong pangulong Aquino ang tinatawag na Transitional 
																							Revolutionary Government sa ilalim ng isang Freedom Constitution na binuo 
																							pagkatapos niyang manumpa. Maraming ginawang proklamasyon ang 
																							Pangulong Aquino upang mapadali ang pagbabalik ng mga prosesong 
																							demokratiko. Ang Freedom Constitution ay batay sa Proklamasyon Blg. 3 at 
																							nagsilbing gabay sa pamamalakad ng pamahalaan habang wala pang pormal 
																							na Saligang-Batas. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Agad ding pinalabas ni Pangulong Aquino ang Proklamasyon Blg. 9 na 
																							bumuo ng CON-CON o Constitutional Convention o Kumbensyong 
																							Konstitusyonal na siyang naatasang bumuo ng Saligang-Batas ng 1987. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagkaraang mabuo ang Saligang-Batas na nabanggit, nagdaos ng isang 
																							plebisito o referendum noong Pebrero 2, 1987, kung saan sinangayunan ng 
																							mamamayan ang bagong Saligang-Batas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang napagtibay ang Saligang-Batas 
																							ng 1987, nagwakas ang pamahalaang rebolusyonaryo at naibalik ang mga 
																							prosesong demokratiko sa bansa.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Pagbabago sa Pamahalaan at</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ang Pagsibol Muli ng Demokrasya </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Muling gumawa ng re-organisasyon ang pamahalaan. Una'y binuwag ang sistemang 
																							parlyamentaryo at ibinalik ang sistemang presidensyal. Muling sumigla ang mga 
																							pulitiko at nagtatag ng iba't ibang partido pulitikal.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsulong at pinagtibay ang 
																							isang Kodigo ng Pamahalaang Lokal o Local Government Code na nagpalawak 
																							ng tungkulin sa sariling pamamahala ng mga pamahalaang lokal. Ito ay upang 
																							magbigay ng kakayahan at karapatang mamuno ang mga nasa mahihirap na 
																							lugar. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang panahon din ng panunungkulan ni Pangulong Aquino, isinulong 
																							naman ng nagkakaisang bansa o UN ang Education for All o Edukasyon Para sa 
																							Lahat. Ang mga reporma sa edukasyon ay umikot sa pandaigdigang hamon na 
																							paunlarin ang batayang edukasyon sa elementarya at sekundarya gayundin, sa 
																							pagbibigay ng oportunidad sa mga hindi nakakapag-aral pamamagitan ng 
																							sistemang non-formal o di pormal. Naging sentro ang Education for All ito ng 
																							programang pang-edukasyon ng administrasyong Aquino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinulong ni Pangulong Aquino ang mga usapang pangkapayapaan sa 
																							pagitan ng Communist Party of the Philippines, NPA, at MILF. Pinaimbestigahan 
																							din niya ang paglabag sa karapatang pantao noong panahon ni Marcos. 
																							Nagtalaga siya ng isang komisyon na naglayong maibalik ang mga ninakaw na 
																							yaman ng bansa noong panahon ni Pangulong Marcos. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ibinalik niya ang sistema ng paglilitis at pagdinig ng mga usapin sa korte. 
																							Ang mga naging biktima ng mga mapang-abusong militar ay binigyan ng 
																							oportunidad upang makapagsampa ng kaso at magkamit ng hustisya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagbuti ang sistema ng kuryente, transportasyon at komunikasyon. 
																							Binuksang muli ang mga pahayagan, istasyon ng radyo at telebisyon. Unti-unting 
																							bumalik ang malayang pamamahayag. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagbuti ang serbisyo at palatuntunang pangkalusugan. Pinagbuti ang 
																							komersiyo at sistema ng bangko at pagpapautang. Pinagbuti ang turismo at 
																							ipinagpatuloy ang paglinang ng sining at kultura. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit sa lahat, muling pinayagan ang malayang pamamahayag upang 
																							maiparating ang mga hinaing ng mga mamamayan sa pamahalaan. Sa panahon 
																							ng Pangulong Aquino, nagkaroon ng mahalagang papel ang civil society sa 
																							pagsusulong ng mga programa para sa mga manggagawa at mahihirap. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi lahat nang nangyari ay mabulaklak sa panahon ng Pangulong 
																							Aquino. Marami ring nagnais, sa hanay ng mga militar na halinhan si Pangulong 
																							Aquino at nagsagawa ng mga coup d'etat. Subalit dahil nasa likod ni Pangulong 
																							Aquino ang pamahalaan, ang simbahan, at mga mamamayan, naisulong din niya 
																							ang pagpapanumbalik ng demokrasya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noon at magpahanggang ngayon, kinikilala bilang 'Ina ng Bansa' si 
																							Pangulong Aquino at sa kanyang hudyat at hikayat, muling natitipon ang mga tao 
																							upang magkaisa sa mapayapang protesta laban sa mga tiwaling opisyal.</font></td>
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