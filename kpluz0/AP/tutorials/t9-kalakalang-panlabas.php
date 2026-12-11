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
<title>Konsepto ng Kalakalang Panlabas - Araling Panlipunan sa KPluz.com</title>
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
										Konsepto ng Kalakalang Panlabas</font></span></p>
										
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
														Mga Prinsipyo</font></b><font color="#800080" face="Arial" style="font-size: 18pt"><b> ng</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Kalakalang Panlabas</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isang batayang katootohanan na may mga produkto at serbisyong hindi
																							kayang matugunan sa loob ng isang lokal na pamilihan ng isang bansa. Kung kaya't
																							nagaganap ang tinatawag nating kalakalang panlabas sa pagitan ng mga bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa Oxford Dictionary of Economics, ang kalakalang panlabas ay tumutukoy sa
																							pagpapalitan ng mga produkto at serbisyo ng mga bansa. Pangunahing layunin nito
																							ay matugunan ang mga pangangailangan. Nagaganap ang ganitong ugnayan ng mga
																							bansa dulot ng kakapusan sa likas na yaman at iba pang mga salik upang maisagawa
																							ang produksiyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa, ang ating bansa ay sagana sa mga produktong
																							agrikultural gaya ng bigas, mais, gulay, at mga prutas subalit salat naman tayo sa
																							produktong langis at petrolyo kung kaya't tayo ay umaasa sa produksiyon ng ibang
																							bansa. Ang ganitong sitwasyon ang nagbibigay ng batayan kung bakit umiiral ang
																							kalakalang panlabas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaugnay nito, ang pag-iral ng sistema ng kalakalang panlabas ay hindi na bago.
																							Kung ating babalikan ang kasaysayan, bago pa man dumating ang mga Espanyol, ang
																							mga sinaunang Pilipino ay nakikipagpalitan na ng kalakal sa ilalim ng sistemang barter
																							sa mga Arabo, Tsino, Hapones, Indian, at iba pang dayuhan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ilalim ng sistemang
																							barter, ang batayan ng pagpapalitan ng kalakal o produkto ay nakabatay ayon sa kung
																							ano ang pangangailangan at kagustuhan ng isang bansa. Nang dumating ang mga
																							Espanyol, Amerikano, at Hapones kasabay ng kanilang pananakop sa Pilipinas, 
																							lumawak ang sistema ng ating pakikipagkalakalan sa ibang mga bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang dako, kaalinsabay ng pagbabago ng panahon at pag-unlad
																							ng disiplina ng pag-aaral ng ekonomiks ay sumibol ang iba't ibang mga teorya o
																							pananaw ng mga ekonomista tungkol sa kalakalang panlabas na siyang nagdulot
																							ng malawakang pagbabago mula sa sistemang barter noong sinaunang panahon.</font></td>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'export'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa
																							pagluluwas ng mga produkto o serbisyo sa pandaigdigang pamilihan, samantalang
																							ang</font><font face="Verdana" style="font-size: 13pt" color="#990000"> 'import'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa pagpasok sa lokal na pamilihan ng mga produkto o
																							serbisyo mula sa ibang bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga teorya ng 'absolute advantage' at 'comparative advantage' ang nagiging basehan ng
																							mga bansa para sumali sa pandaigdigang kalakalan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang teorya ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'absolute advantage'</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ipinanukala ni Adam Smith, ay nagsasaad na ang isang bansa ay may 'absolute advantage' kung nakalilikha ito ng mas maraming produkto o serbisyo kumpara sa mga karibal nito gamit ang parehong dami ng 'resources'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang dako, ang teorya ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'comparative advantage'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay nagsasaad na ang isang bansa ay may 'comparative advantage'
																							sa paggawa ng isang bagay o serbisyo kapag kaya niyang gawin ang mga produkto
																							o serbisyong ito sa mas mababang 'opportunity cost'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samakatwid, ang 'absolute advantage' ay nakabatay sa pagpapababa ng gastusin sa paglikha ng produkto o serbisyo habang ang 'comparative advantage' naman ay nakabatay sa paglikha ng mga produkto o serbisyong may pinakamababang 'opportunity cost'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga bansa ay dapat lumikha at magluwas ng mga produkto o serbisyo kung saan siya ay may 'comparative advantage' at mag-import na lamang ng mga produkto o serbisyo kung saan wala
																							siyang 'comparative advantage' sa pagpoprodyus.</font></td>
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
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Larawan ng Kalakalang</b></font><p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Panlabas ng Pilipinas</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maunawaan ang takbo ng kalakalang panlabas ng isang bansa ay
																							sinusuri ang tinatawag na 'balance of payment' (BOP), na siyang nagsisilbing sukatan
																							ng pandaigdigang gawaing pang-ekonomiya ng isang bansa. Ito rin ang nagpapakita
																							ng talaan ng transaksiyon ng isang bansa sa iba't ibang bahagi ng mundo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala,
																							ang 'balance of trade' (BOT) naman ay makukuha sa pamamagitan ng pagbabawas ng
																							halaga ng kalakal na inaangkat (import) sa halaga ng kalakal na iniluluwas (export).
																							Kaugnay nito, sa paglipas ng panahon, patuloy na lumalawak ang pakikipagugnayan
																							ng ating bansa sa larangan ng kalakalan. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangunahing 'Exports' ng Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa June 2014 na ulat na
																							inilabas ng Philippine Statistics Authority (PSA) o dating kilala bilang National Statistics
																							Office (NSO), tumaas ng 21.3% ang kabuuang kita ng Pilipinas mula sa pagluluwas
																							(export) ng mga produkto. Batay sa June 2014 tayo ay kumita ng $5.444 bilyong
																							dolyar kumpara sa $4.490 bilyong dolyar na kinita ng bansa noong June 2013. <br>
																							<br>
																							Ayon sa PSA, ang itinuturong kadahilanan ng pagtaas na ito ay dulot ng
																							paglaki at pagbuti ng kita ng bansa sa walong uri ng produktong iniluluwas. Kabilang dito ang 'machinery and transport equipment', saging, mga mineral, damit, at iba pa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa PSA, ang mga produkto ng 'electronics' ang siyang
																							nangungunang iniluluwas ng Pilipinas na nagrehistro ng $2.221 bilyon noong 2014. Ito
																							ay bumuo sa 40.8% ng kabuuang kita ng Pilipinas mula sa pagluluwas (export). Ito ay
																							nagtala ng 10.7% na bahagdan mula sa kabuuang $2.006 bilyon noong June 2013.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa PSA, ang Japan ang pinakanangungunang destinasyon ng mga produktong
																							Pilipino. Ito ay mayroong kabuuang $955.58 milyon o 17.6% ng kabuuang
																							kita ng ating bansa sa 'exports' noong June 2014. Pangalawa ang ang People's Republic
																							of China (PROC) na mayroong 15.8%. o katumbas na halagang $859.38 milyon.
																							Pangatlo naman ang United States of America na mayroong 13.8% o kabuuang $751.68
																							milyon sa kabuuang kita ng bansa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pangunahing 'Imports' ng Pilipinas</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa PSA, ang 'mineral fuels, lubricants and related materials' ang nanguna sa mga 'imports' ng Pilipinas noong June 2014. Ito ay nakapag-ambag ng
																							kabuuang 24.7% o may katumbas na halagang $1.167 bilyon. Ito ay nagtala ng pagtaas
																							na 9.4% kung ikukumpara sa $1.066 bilyon noong June 2013. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pumapangalawa
																							rito ay ang 'electronic products' na mayroong 18.1% at may halagang $1.097 bilyon. Ito ay bumaba ng 22% mula sa $1.097 bilyon noong June 2013.
																							Pangatlo naman ang 'transport equipment', na nagrehistro ng 10.2% sa kabuuang 'imports' ng bansa sa halagang $479.28 milyon. Ito ay may pagtaas ng 13.9% mula
																							sa dating $420.92 milyong dolyar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pang-apat naman ay ang 'industrial machinery and equipment' na nakapagtala ng 4.5% bahagi na may kabuuang halaga na $211.97
																							milyon.
																							Panlima ay ang 'other foods and live animals' na may 3.3% na bahagi sa kabuuang 'imports' ng ating bansa sa halagang $156.23 milyon. <br>
																							<br>
																							Nagkakaroon tayo ng pangunahing pag-aangkat sa People's Republic of
																							China. Ito ay nakapagtala ng 17.2% o kabuuang $809.64 milyon noong June 2014.
																							Nakapagtala ito ng pagtaas na 17.9% kung ihahambing sa $686.79 milyon noong
																							June 2013. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Republic of Korea naman ang pumangalawa na nakapagtala ng 6.8% ng ating kabuuang 'import' na may halagang $461.33 milyon. Ang Japan ang pumangatlo na mayroong 9.6% o katumbas na $451.71
																							milyong dolyar sa kabuuang 'import' ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pang-apat ay ang United States
																							of America na mayroong 7.6% o kabuuang $445.44 milyon at ang panlima ay ang
																							Singapore na nakapagtala ng 6.8% o katumbas na $319.54 milyong dolyar.</font></td>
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
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Ugnayan ng Pilipinas</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa WTO, APEC, at ASEAN</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
														</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakaroon ng ugnayan ng mga bansa sa daigdig ay mas higit na
																							pinagbubuti sa pamamagitan ng kalakalang panlabas. Ito ay nagsisilbing pamamaraan
																							upang ang bawat bansa ay magkaroon ng ugnayang internasyonal kasabay ng
																							mabilisang pagbabago sa lahat ng aspekto ng pamumuhay ng tao, maging ito ay
																							sa sistema ng edukasyon, komunikasyon, transportasyon, teknolohiya, at maging sa
																							industriyalisasyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyang panahon, ang pakikipagkalakalan ay higit na
																							ginawang sistematiko. Ito ay naging ganap sa pamamagitan ng pagtatatag ng mga
																							samahang pandaigdig o international organization na naglalayong palawakin ang
																							ugnayan ng mga bansa sa larangan ng kalakalang panlabas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa mga samahang pandaigdigang pang-ekonomiko na kabilang ang ating
																							bansa ay ang WTO, ASEAN, at APEC.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">World Trade Organization (WTO)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang WTO ay isang pandaigdigang samahang na pormal na pinasinayaan at nabuo noong
																							Enero 1, 1995. Ito ang naging kapalit ng General Agreement of Tariffs and Trade
																							(GATT). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkakatatag nito ay alinsunod sa naging resulta ng usapin sa Uruguay
																							Round sa pamamagitan ng paglagda sa Marrakech Agreement sa Marrakech,
																							Morroco noong Abril 15, 1944. 
																							Ang punong himpilan ng WTO ay matatagpuan sa Geneva, Switzerland.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang WTO ay kinikilala bilang samahang namamahala sa pandaigdigang patakaran
																							ng sistema ng kalakalan o global trading system sa pagitan ng mga kasaping estado
																							o member states. Maliban pa rito, ito rin ang siyang nagbibigay ng solusyon sa mga
																							problema, usapin, sigalot, o pagtatalo ng mga kasaping estado.
																							Sa kasalukuyan, ito ay binubuo ng 160 bansang kasapi.<br>
																							<br>
																							Ang mga pangunahing misyon ng World Trade Organization (WTO) ay ang mga
																							sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. pagsusulong ng isang maayos at malayang kalakalan sa pamamagitan
																							ng pagpapababa sa mga hadlang sa kalakalan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagkakaloob ng mga plataporma para sa negosasyon at nakahandang
																							magbigay tulong-teknikal at pagsasanay para sa mga papaunlad na
																							bansa (developing countries)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. mamagitan sa mga pagtatalo ng mga kasaping bansa kaugnay sa mga
																							patakaran o magpataw ng trade sanction laban sa isang kasaping hindi
																							umaayon sa desisyon o pasya ng samahan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagiging kasapi ng Pilipinas sa World Trade Organization (WTO) ay isang
																							malaking bagay upang magkaroon ng maayos at mabilis na pakikipag-ugnayan ang
																							ating bansa sa iba pang kasapi ng naturang samahan. Ito ay magdudulot sa ating
																							bansa ng maayos na takbo ng sistema ng kalakalang panlabas at makatutulong
																							upang magkaroon ng mababang taripa o buwis sa produktong ating iniluluwas sa
																							mga bansang kasapi nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa aklat na 'Ekonomiks: Konsepto at Aplikasyon' nina Balitao et. al. (2012) ang World Trade Organization upang maging maayos ang
																							sistema ng pakikipagkalakalan ay ipinasusunod ang sumusunod na prinsipyo:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Nararapat na ang sistemang pangkalakalan ay walang bahid ng
																							diskriminasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Mas kaaya-aya kung magiging malaya ang sistemang pangkalakalan sa
																							pamamagitan ng pagbabawas ng mga hadlang-pangkalakalan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Nararapat na matiyak ang kalalabasan ng sistemang pangkalakalan,
																							partikular kung tiyak ang mga dayuhang kompanya at pamahalaan na
																							hindi daragdagan ang mga hadlang pang-ekonomiko at manatiling bukas
																							ang pamilihan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang sistemang pangkalakalan ay nararapat maging mas kompetetibo.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Ito ay nararapat na mas katanggap-tanggap sa mga bansang hindi
																							gaanong maunlad.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">6. Ang larawan sa ibaba ay nagpapakita ng mapa ng mga bansang kabilang,
																							hindi-kabilang, observer status, at mga bansang nasa representasyon ng
																							European Union sa WTO.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Association of Southeast</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Asian Nations (ASEAN)</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;&nbsp; </font></span>
																							<p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag ang ASEAN noong August 8, 1967. Ang samahang ito ay naglalayong paunlarin ang
																							ugnayan ng mga bansa sa Timog-Silangang Asya. Ito ay binuo ng mga bansang
																							Indonesia, Malaysia, Pilipinas, Singapore, at Thailand na kinilala bilang mga 'founding countries' sa bisa ng dokumentong tinawag na 'Bangkok Declaration'.</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan
																							ito ay binubuo ng 10 bansang kasama ang Brunei, Cambodia, Laos, Myanmar, at Vietnam.
																							Ang pagkakatatag ng samahang ito ay naglayong pagbuklurin at magkaroon ng
																							pagkakaisa ang mga bansa sa Timog-Silangang Asya. Idagdag pa rito ang pagnanais
																							na labanan ang pagkalat ng komunismo sa Asya at magkaroon ng kaunlarang pangekonomiko.</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang punong-himpilan nito ay matatagpuan sa Jakarta, Indonesia. Upang
																							mas mapaghusay at tuluyang makamit ang layunin ng samahan ay napagkasunduan<br>
																							ng mga kasaping bansa ang pagtatag ng tatlong community na binubuo ng ASEAN
																							Political-Security Community, ASEAN Economic Community at ASEAN Socio-Cultural
																							Community.</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa aspektong pang-ekonomiko, ang samahang ito ay naglalayong paunlarin
																							at isulong ang malayang kalakalan sa bawat kasapi ng ASEAN pati ang mga bansang
																							dialogue partner nito. Kabilang sa dialogue partners nito ay ang Australia, China,
																							Estados Unidos, European Union, Japan, New Zealand, Russia, at South Korea.</font><p style="margin-left:30px; margin-right:30px; margin-top:0; margin-bottom:20px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang maging ganap ang pagnanais na ito, ay nagkaroon ng kasunduang tinawag na
																							ASEAN Free Trade Area (AFTA) na nilagdaan noong January 28, 1992 sa Singapore.
																							Ito ay nakabatay sa konsepto ng Common Effective Preferential Tariff (CEPT) o ang
																							programang nagsusulong ng pag-aalis ng taripa at quota upang maging ganap ang
																							pagdaloy ng produkto sa mga bansang kasapi ng ASEAN. </font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Asia Pacific Economic Cooperation (APEC)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang APEC ay isang samahang may layuning isulong ang kaunlarang pang-ekonomiya
																							at katiwasayan sa rehiyong Asia-Pacific kaugnay na rin ng pagpapalakas sa mga
																							bansa at pamayanan nito. Ang mga bansang nasa rehiyon ng Pasipiko ay nagkakaroon
																							ng ugnayan sa mga usaping pang-ekonomiya at nagsusulong ng kaunlarang<br>
																							pangkabuhayan, kooperasyon, kalakalan, at pamumuhunan. Ito ay itinatag noong
																							Nobyembre 1989 at ang punong himpilan nito ay matatagpuan sa Singapore.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ating bansa ay isa sa mga orihinal na kasapi nito kabilang ang Australia,
																							Brunei, Canada, Indonesia, Japan, South Korea, Malaysia, New Zealand, Singapore,<br>
																							Thailand, at United States. Samantala, noong Nobyembre 1991 ay sumapi rin ang
																							China, Hongkong, at Taiwan. Noong Nobyembre 1993, ang Mexico at Papua New
																							Guinea ay nakabilang din. Ang bansang Chile ay sumali noong Nobyembre 1994 at
																							ang Peru, Russia, at Vietnam naman ay noong Nobyembre 1998. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kasalukuyan, ito
																							ay binubuo ng 21 bansa. Ang samahang ito ay nagsasagawa ng taunang pagpupulong
																							o economic forum upang pag-usapan ang iba't ibang isyu partikular na ang kalakalan
																							at pamumuhunan. Ang APEC ay kaiba sa WTO sapagkat walang kasunduan itong<br>
																							pinipilit sa mga kasapi o sa mga member economy. Ang desisyon ng samahan sa mga
																							isyu o usapin ay ibinabatay ayon sa consensus</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa aklat na 'Ekonomiks; Konsepto at Aplikasyon' nina Balitao, et al, ang
																							samahang ito ay mayroong tinatawag na 'Three Pillars' na siyang sinusunod ng mga<br>
																							kasapi:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Liberalisasyon ng pakikipagkalakalan at pamumuhunan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay nakapokus
																							sa pagpapalawak ng pambansang pamilihan upang makahikayat at magkaroon
																							ng karagdagang pamumuhunan at negosyo mula sa kasaping bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Pagpapabilis at pagpapadali ng pagnenegosyo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng
																							itatayong imprastrukturang kailangan sa pagnenegosyo at mga kapital o
																							puhunang ilalaan sa operasyon, ito ay nagpapabilis at nagiging episyente
																							ang bawat gawaing pangkaunlaran. Ang mga nagluluwas at nag-aangkat
																							ng mga produkto at serbisyo ay makikinabang dahil sa magiging epekto nito
																							tulad ng mas mababang gastos pamproduksiyon, karagdagang trabaho, at
																							pagkakaroon ng mas malawak na pamilihan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Pagtutulungang pang-ekonomiya at teknikal</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay may layuning
																							maglunsad ng mga pagsasanay upang malinang, mapahusay, at mapalawig
																							ang kaalamang teknikal ng lahat ng kasaping bansa.
																							Ang mga bansang kasapi ng APEC ay makikita sa larawan na nasa ibaba.</font></td>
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
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" size="5" color="#800080">
														Mga Epekto</font></span><font face="Arial" style="font-size: 18pt; font-weight:700" color="#800080">
														ng 
														Kalakalang
														Panlabas</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mabubuting Epekto</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kalakalan bilang isang mahalagang gawaing pang-ekonomiya ay
																							nagdudulot ng iba't ibang epekto sa isang bansa. Ang mga sumusunod ay mga kabutihang nakukuha mula rito: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Dumarami ang mga uri ng produkto o serbisyong maaaring
																							pamilian o tangkilikin ng mga tao upang matugunan ang kanilang mga kagustuhan
																							at pangangailangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Mas pinaghuhusay o pinaaangat nito ang antas ng
																							produksiyon upang mas maging mahusay ang kalidad ng mga produkto.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang mga
																							produkto ng mga bansa gaya na lamang ng Pilipinas ay nabibigyan ng pagkakataong
																							makilala at tangkilin sa ibang bansa dulot sa husay at nagiging pagkakakilanlan din ng
																							ating bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang kalakalang panlabas ay nakakatulong upang mas maging
																							matibay ang ugnayan o relasyon ng mga bansa at maging episyente ang pamilihan
																							para sa mga produkto at serbisyo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Masasamang Epekto</font><p style="margin:20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kalakalang panlabas ay nagdudulot din ng mga hindi
																							magagandang epekto. Ilan sa mga ito ay: </font>
																							<p style="margin:20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Nalilinang ang kaisipang kolonyal ng
																							mga mamamayan sapagkat nagkakaroon sila ng pag-uugaling mas tinatangkilik ang
																							mga produktong banyaga kaysa sa mga produktong lokal.</font><p style="margin:20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Nagiging palaasa
																							ang mga mamamayan sa produkto ng ibang bansa kaysa lumikha o tumuklas ng
																							paraan para makabuo ng sariling gawang produkto. </font>
																							<p style="margin:20px 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Humihina ang ilang lokal
																							na negosyo o industriya dahil sa mahigpit na kompetisyon laban sa mga dayuhang
																							produkto at kompanya. Ang pangyayaring ito ay maaaring magdulot ng malaking
																							epekto gaya na lamang ng pagkawala ng trabaho ng mga tao.</font></td>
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
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt; font-weight:700" color="#800080">
														Kalakalang Panlabas ng 
														Pilipinas:</font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial" color="#800080" style="font-size: 18pt; font-weight: 700">
														mga Patakaran at 
														Programa</font></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"><br>
																							May mga programa at patakarang ipinatutupad ang pamahalaan ng Pilipinas ayon sa aklat na 'Ekonomiks: Mga Konsepto at
																							Aplikasyon' nina Balitao, et.al. Ang ilan sa mga ito ay ang mga sumusunod:</font><p style="margin: 20px 30px" align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Liberalisasyon sa Sektor ng Pagbabangko (R.A. 7721)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay isinabatas
																							upang mapalawak ang operasyon ng mga dayuhang bangko sa pamamagitan
																							ng pagtatayo ng mga sangay nito. Sa ilalim ng batas na ito, pinayagan ang
																							pagpasok, pangangasiwa, at pamamahala ng kanilang mga sangay sa ating
																							bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Foreign Trade Service Corps (FTSC)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay ahensiyang naglulunsad
																							ng iba't ibang estratehiyang pamilihan upang lubusang makilala at
																							mapatanyag ang produktong gawa ng sariling bansa. Sumasabay
																							sila sa kasalukuyang kalakaran sa pagnenegosyo sa pamamagitan
																							ng pagsali sa mga trade exposition o trade exhibit. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pangunahing
																							layunin nito ay maglunsad ng kaalaman o impormasyon tungkol sa
																							kalakarang pangnegosyo sa bansa at sa imprastruktura at pakinabang
																							na dulot nito sa mga nais mamuhunan o investors.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Trade and Industry Information Center (TIIC) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nangangasiwa
																							sa operasyon ng Bureau Research Center na nagpapalaganap ng
																							mga datos, statistics, impormasyon tungkol sa ekonomiya, kalakalan,
																							industriya, pamahalaan, at kapakanan ng mga mamimili.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">4. Center for Industrial Competitiveness (CIC)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang CIC ay naglulunsad ng mga
																							programang magtataas sa antas o kalidad at produktibidad ng mga
																							manggagawa upang sila ay maging kompetitibo sa pandaigdigang
																							pamilihan ng manggagawa, produkto, at serbisyo. Sa tulong ng
																							pamahalaan ay naglulunsad ng mga training center upang mas
																							lalong mapaghusay ang kakayahan at pagiging produktibo ng mga
																							manggagawa.</font></td>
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