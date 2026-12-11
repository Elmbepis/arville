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
<title>Mga Natatanging Pilipino sa Iba't Ibang Larangan - Araling Panlipunan sa 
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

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
										Mga Natatanging Pilipino</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										sa Iba't Ibang 
										Larangan</font></span>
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
														Sa Ating Kasaysayan</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Jose Rizal</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Dr. Jose Rizal ang ating pambansang bayani. Isa siya sa mga lumaban sa mga Kastila noong sakop nila ang ating bansa. <br>
																							<br>
																							Ipinanganak si Rizal sa Calamba, Laguna noong Hunyo 19, 1861. Sina Francisco Mercado at Teodora Alonzo ang kanyang mga magulang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-aral siya ng medisina sa Pamantasan ng Santo Tomas sa Maynila. Nag-aral din siya sa Spain, France, at Germany. <br>
																							<br>
																							Maliban sa medisina, mahusay din siya sa pagpinta, pagguhit, paglilok at pag-ukit. Isa rin siyang makata, manunulat, at nobelista. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakatanyag sa kanyang mga gawa ay ang mga nobelang 'Noli Me Tangere' at 'El Filibusterismo'. Nakakaunawa rin si Rizal ng maraming wika.<br>
																							<br>
																							Itinatag ni Jose Rizal ang La Liga Filipina, isang samahang naging daan sa simula ng himagsikan laban sa Espanya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinatay siya ng mga Kastila sa Bagumbayan noong Disyembre 30, 1896.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Andres Bonifacio</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Andres Bonifacio ay isang Pilipinong makabayan at rebolusyonaryo. Ipinanganak siya noong Nobyembre 30,&nbsp; 1863 sa Tondo, Maynila.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binansagan siyang 'Ama ng Katipunan'. Siya ang nagtatag at naging Supremo ng kilusang Katipunan. Ang layon nito ay makamtan ang kasarinlan ng Pilipinas mula sa Espanya. Ang Katipunan ang nagpasimula ng Himagsikang Pilipino. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinikilala rin siya ng ilang mga dalubhasa sa kasaysayan bilang unang Pangulo ng Pilipinas, subalit hindi siya opisyal na kinikilala.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinatay siya noong Mayo 10, 1897 sa Cavite.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Emilio Aguinaldo</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Emilio Aguinaldo ay isang Pilipinong heneral, politiko, at pinuno ng kalayaan. Siya ang unang Pangulo ng Republika ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinanganak siya sa Cavite noong Marso 22, 1869. Isa siyang bayaning nakibaka para sa kasarinlan ng Pilipinas. Pinamunuan niya ang isang bigong pag-aalsa laban sa Espanya noong 1896. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makaraang magapi ng Estados Unidos ang Espanya noong 1898, ipinahayag niya ang kalayaan ng Pilipinas at umupo bilang unang pangulo ng Pilipinas noong Hunyo 1899. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Apolinario Mabini</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Apolinario Mabini ay kilala bilang 'Dakilang Paralitiko' at 'Utak ng Rebolusyon'. Isinilang siya sa Tanauan, Batangas noong 1893. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isa si Mabini sa mga nagtatag ng La Liga Filipina noong panahon ng mga Kastila.<br>
																							<br>
																							Noong taong 1896, nagkaroon siya ng matinding sakit na nagdulot sa kanya na maging paralitiko habambuhay. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Mabini ay naging punong tagapayo ni Emilio Aguinaldo.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Marcelo H. del Pilar</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Marcelo H. del Pilar ay ipinanganak noong Agosto 30, 1850 sa Bulacan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay isang ilustrado noong panahon ng mga Kastila at nakilala siya bilang 'Ang Dakilang Propagandista'. Pinalitan niya si Graciano Lopez Jaena bilang patnugot ng La Solidaridad. Ang kanyang pangalang ginamit sa dyaryo ay 'Plaridel'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namatay siya noong Hulyo 4, 1896 sa Espanya.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Muhammad Dipatuan Kudarat</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa ARMM)</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Si Sultan Muhammad Dipatuan Qudratullah Nasiruddin o Muhammad Dipatuan Kudarat (1581-1671) ay isang Sultan ng Maguindanao sa Mindanao. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Noong panahon ng kanyang pamumuno, matagumpay niyang nalabanan ang mga Kastila kaya hindi nasakop ng mga Kastila ang kanyang lupain. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Mula siya sa angkan ni Shariff Kabungsuwan, isang misyonaryong Muslim na nagdala ng Islam sa Pilipinas noong pagitan ng ika-13 hanggang ika-14 na dantaon. </font>
																							<p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Isinunod sa pangalan niya ang lalawigan ng Sultan Kudarat sa Pilipinas, pati ng bayan ng Sultan Kudarat, Maguindanao. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Juan Luna</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon I)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Juan Luna ay isang magaling na pintor at mahalagang bayani ng Pilipinas. Siya ay ipinanganak noong Oktubre 23, 1857 sa Badoc, Ilocos Norte.<br>
																							<br>
																							Si Luna ay itinalaga ni Heneral Aguinaldo noong 1898 bilang isang sugo sa Europa upang makamit ang pagkilala ng mga ibang bansa sa ating kalayaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay inatake sa puso at namatay noong Disyembre 7, 1899 sa Hong Kong.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Melchora Aquino</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Melchora Aquino ay ipinanganak noong Enero 6, 1812 sa Caloocan. Siya ay isang bayani dahil kinupkop niya ang mga Katipunerong inuusig ng mga Kastila.&nbsp; Tinagurian siyang 'Tandang Sora', sapagkat matanda na siya noong sumiklab ang himagsikang pinamumunuan ni Andres Bonifacio noong taong 1896.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto, 1896, ang kalupitan ng mga Kastila ay lalong tumindi dahil sa pagkakatuklas ng nalalapit na paghihimagsik ng mga katipunero ni Andres Bonifacio. Maraming mamamayan ang hinuli at pinahirapan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga nakatakas ay kinupkop ni Tandang Sora. Pinakain at pinabaunan din sila nito ng konting salapi. Lahat ng dumulog sa munting tahanan ni Tandang Sora ay kanyang inalagaan.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natunugan ng mga Kastila ang kabutihan ni Tandang Sora, lalo na sa mga katipunero kaya't siya ay hinuli at ipinatapon sa pulo ng Marianas. Nabuhay siyang isang dukha at namatay sa karalitaan noong Marso 2, 1919.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay nakahimlay sa kanyang bakuran sa Balintawak (na ngayon ay kinatatayuan ng Himlayang Pilipino, Tandang Sora, Lungsod ng Quezon).</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Gabriela Silang</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon I)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Gabriela Silang ay ipinanganak noong Marso 19, 1731 sa Ilocos Sur.&nbsp; Siya ang unang Pilipinong babaeng namuno sa isang paghihimagsik noong kolonisasyon ng mga Kastila sa Pilipinas. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang namatay ang asawa niyang si Diego Silang, ipinagpatuloy niya ang ipinaglalaban ng asawa. Subalit ang kanyang puwersa ay nawalan ng laban sa libu-libong mga Kastila. Si Gabriela ay dinakip at binitay noong Setyembre 20, 1763.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Benigno S. Aquino, Jr.</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Benigno S. Aquino, Jr. o Ninoy Aquino ay isang Pilipinong senador mula sa Tarlac na naging pangunahing kritiko ni Pangulong Ferdinand Marcos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinatay siya sa Paliparang Pandaigdig ng Maynila (NAIA na ngayon) noong umuwi siya mula sa Estados Unidos. Ang kanyang pagkamatay ang naging sanhi ng pagiging pangulo ng kanyang maybahay na si Corazon Aquino. Si Cory Aquino ang pumalit kay Marcos. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkamatay ni Ninoy noong Agosto 21, 1983 ang nagmulat at gumising sa natutulog na damdamin ng mga Pilipino.<br>
																							<br>
																							Nag-alsa ang milyung-milyong Pilipino at ito ay tinaguriang &quot;People Power.&quot; Napatalsik ang dating Pangulong Ferdinand Marcos at iniluklok ang maybahay ni Ninoy na si Corazon Aquino bilang pangulo ng bansa.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Pilipino</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">sa ating Kasaysayan</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Gomburza (Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pantawag na 'Gomburza' ay nabuo mula sa pangalan ng tatlong pari: sina Padre Jose Burgos, Padre Jacinto Zamora, at Padre Mariano Gomez.   
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ay binitay ng mga Espanyol noong Pebrero 17, 1873 dahil napagbintangan sila ng subersyon at pag-uugnay sa kanila sa nangyaring rebelyon sa Cavite noong 1872.  
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kanilang hindi makatarungang kamatayan, sumiklab ang damdamin ng mga Pilipino at nag-iwan ito ng matinding epekto, lalong-lalo na kay Jose Rizal. Inialay ni Rizal ang 'El Filibusterismo' sa kanila. 
																							
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Emilio Jacinto (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Emilio Jacinto ay isang Pilipinong rebolusyonaryo. Siya ay nakilala bilang 'Utak ng Katipunan'. Ipinanganak si Emilio sa Tondo, Maynila noong Disyembre 15, 1875.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi siya nakapagtapos sa kolehiyo. Sa gulang na 17, si Emilio Jacinto ang pinakabatang kaanib sa lihim na samahang 'Katipunan'. Naging tagapayo siya sa mga usaping pampiskalya at kalihim ni Andres Bonifacio. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa husay niya sa pagsulat ng mga kwentong tagalog ay mabilis niyang naakit na sumali ang iba sa Katipunan.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namatay sa sakit na malarya si Jacinto noong Abril 16, 1899 sa Laguna.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Antonio Luna (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Antonio Luna ay ipinanganak sa Maynila noong Oktubre 29, 1866 sa Binondo, Maynila. 
																							Isa siyang Pilipinong parmasiyotiko at heneral na lumaban sa Digmaang Pilipino-Amerikano.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya rin ang nagtatag ng kauna-unahang akademyang militar sa Pilipinas, na naitatag noong Unang Republika ng Pilipinas. Tinagurian siya bilang pinakamahusay na Pilipinong opisyal ng militar noong digmaan. </font></td>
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
														Sa Sining</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Juan Luna</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon I)</font><p style="margin: 20px 30px" align="justify"><font FACE="Verdana" style="font-size: 13pt" color="#333333">Bukod sa pagiging bayani noong panahon ng mga Kastila, si Juan Luna ay isa ring magaling na pintor. Siya ang nagpinta ng tanyag na larawang 'Spoliarium'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pumunta siya sa Barcelona, Espanya noong 1877 at doon siya naging propesyonal na pintor noong 1880. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang iba pa niyang nilikha ay ang 'Pacto de Sangre', 'Idilio', 'Espana y Filipinas', 'Lavandera', 'Escena Mariquina', 'Batalla de Lepanto', at iba pa. </font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Fernando Amorsolo</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Fernando Amorsolo ay isang mahalagang Pilipino sa kasaysayan ng sining sa ating bansa. Sa Paco, Maynila siya isinilang noon Mayo 30, 1892.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Amorsolo ay isang pintor ng mga larawan ng mga tao at tanawing pambaryo ng Pilipinas. Kilala siya sa kanyang pagiging malikhain at pagkadalubhasa sa paggamit ng liwanag sa aspeto ng sining. <br>
																							<br>
																							Bagaman nakapaglakbay sa ibang mga bansa, mas pinili niyang lumikha ng mga larawang makabayan at puno ng kasaysayan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kanyang mga nagawa, kinilala si Amorsolo bilang unang Pambansang Alagad ng Sining ng Pilipinas.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;</p>
																							<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt; " color="#990000">Guillermo Tolentino</font></b></p><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Si Guillermo Estrella Tolentino ay isang batikang iskultor ng Pilipinas at guro. Kaibigan siya ng pintor na si Fernando Amorsolo.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							Ipinanganak si Tolentino noong Hulyo 24, 1890 sa Malolos, Bulacan. Nagtapos siya sa Mataas na Paaralan ng Maynila. Dahil sa kanyang pagsisikap, nakapagtapos din siya ng kurso ng pinong sining sa Pamantasan ng Pilipinas noong 1915.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagkalooban siya ng iskolarsyip ni Bernard Baruch, isang Amerikanong milyonaryo, sa Paaralan ng Sining Beaux sa New York. Nakapagtapos siya roon nang may mga gawad noong 1921. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naglakbay din siya sa Europa kung saan gumawa siya ng pangalan. Sa isang paligsahang pang-iskultura, ang kanyang 'Apat na Mangangabayong Apokalipsis' ay nanalo ng ikalawang gantimpala. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umuwi si Tolentino sa Pilipinas noong 1924. Noong 1926, siya ay inatasan bilang guro sa Paaralan ng Pinong Sining ng Pamantasan ng Pilipinas. Kinalaunan, siya ay naging propesor, kalihim, at sa huli, tagapamahala. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namuno siya sa paaralang ito mula 1953 hanggang sa kanyang pagreretiro bilang Emeritong Propesor noong 1955. </font></p></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Napoleon Abueva</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Rehiyon VII)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Napoleon Abueva, na ipinanganak noong Enero 26,&nbsp; 1930 sa Bohol, ay isang tanyag na iskultor. Itinuring siyang 'Ama ng Makabagong Iskultura ng Pilipinas'. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ang lumilok ng malahiganteng anyo ng Christ's Transfiguration sa Eternal Gardens na isang libingan. Siya rin ang pinakabatang nabigyan ng parangal bilang 'Pambansang Alagad ng Sining' sa larangan ng 'visual arts'. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-aral siya sa Paaralan ng Pinong Sining ng Pamantasan ng Pilipinas, kung saan naging guro niya si Guillermo Tolentino. Pagkatapos ay kumuha siya ng dalubhasaang pantas sa Akademiya ng Sining ng Cranbrook sa Michigan. </font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsanay din siya sa iskultura at seramika sa Pamantasan ng Kansas at kumuha rin siya ng kurso sa Harvard noong 1956. </font></p></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Carlos 'Botong' Francisco</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Isinilang si Carlos 'Botong' Francisco sa Angono, Rizal noong Nobyembre 4, 1912. Si Botong ay isa sa mga modernistang pintor na nagpasok ng mga sariwang imahen at sagisag sa pagpipinta.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Botong ang naging pangunahing pintor ng 'murals' sa Filipinas. Ang 'mural' ay isang malaking larawan na ipinipinta sa dingding.</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Noong 1952, humamig ng pambihirang paghanga mula sa iba't ibang bansa ang kanyang higanteng mural para sa 'First International Fair' na ginanap sa Maynila. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Natatanging</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipino sa Sining</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Benedicto Cabrera (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Benedicto Reyes Cabrera o mas kilala bilang 'Bencab' ay isang pintor at Pambansang Alagad ng Sining sa Sining Biswal na kilala hindi lamang dito sa Pilipinas ngunit maging sa ibang bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Makikita sa kanyang mga obra ang masining niyang pagsasalarawan ng mga panlipunang isyu, lalong-lalo na ang tungkol sa mga Pilipino, nasaan man silang panig ng mundo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ramon Orlina (Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Ramon Orlina ay isang bantog na eskultor at arkitektong nakilala sa paggawa ng magaganda at mamahaling 'glass sculptures'.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																		</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Sa Sayaw at Musika</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Julian Felipe</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon IV-A)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Julian Felipe ang kompositor ng 'Lupang Hinirang', ang pambansang awit ng Pilipinas.&nbsp; Ito ay dating tinawag na 'Marcha Nacional Magdalo'.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinanganak si Julian Felipe sa Cavite. Isang mahusay na guro ng musika at kompositor, itinalaga siya ni Emilio Aguinaldo bilang Direktor ng Pambansang Banda ng Unang Republika ng Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Kilala si Julian Felipe sa kanyang tugtugin o kompositiong 'Himno Nacional Filipino.' Ipinalikha sa kanya ni Heneral Emilio Aguinaldo ang makabayang musikang ito para sa kalayaan ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Unang ipinarinig ang tugtuging ito noong Hunyo 12, 1898 sa Kawit, Cavite. Iyan ang pinagbatayan ng kasalukuyang pambansang awit. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Nicanor Aberlardo</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Nicanor Abelardo ay isang Pilipinong kompositor ng mga awitin sa pelikula at entablado. Magaling din siyang tumugtog ng mga instrumento gaya ng gitara, biyulin, 'cello', at piyano. Ipinanganak siya sa Bulacan noong Pebrero 7, 1893.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Lumikha siya ng mga awiting kung tawagin ay kundiman tulad ng 'Nasaan ka, Irog', 'Mutya ng Pasig', 'Bituing Marikit', at marami pang iba.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Abelardo ay namatay noong 1934 at nag-naiwan ng mahigit 140 na nilikha.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Francisca Reyes Aquino</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Francisca Reyes-Aquino ay isang Pilipinong edukador, guro, at nasyonalista. Siya ang naging unang babaeng Pilipinang ginawaran ng parangal na Pambansang Alagad ng Sining sa Sayaw sa Pilipinas. Ipinanganak siya noong Marso 9, 1899 sa Bulacan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gumawa siya ng malawak at masusing pag-aaral ng mga katutubong sayaw sa Pilipinas at dahil dito, malaki ang naiambag niya sa pagsulong ng kultura ng Pilipino sa larangan ng pagsayaw.
																							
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Natatanging</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipino sa Sayaw at Musika</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Cecille Licad (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala rin sa buong daigdig si Cecile Licad sa kanyang galing sa pagtugtog ng piyano. Nakamit niya ang Leventritt Award, isang pandaigdig na pagkilala sa larangang ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Lisa Macuja (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinilala rin sa iba't ibang panig ng mundo ang kahusayan at kagalingan ni Lisa Macuja-Elizalde bilang prima ballerina. Sinikap niyang ibahagi sa mga kapuwa Pilipino ang kanyang kaalaman sa pagsayaw ng ballet.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Lea Salonga (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinagmamalaki naman hanggang sa kasalukuyan ang 
																							kagalingan sa pagganap bilang 'Kim' ng 'Miss Saigon' si 
																							Lea Salonga. Tinanggap din niya ang mga pagkilala mula sa 
																							Laurence Olivier Awards sa United Kingdom at Tony Awards na 
																							ginanap naman sa Broadway sa New York.</font></td>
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
														Sa </font></b></font><b>
														<font face="Arial" size="5" color="#800080">
														Panitikan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Francisco Baltazar</font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Francisco Baltazar, na mas kilala bilang 'Francisco Balagtas', ay tinuturing bilang isa sa mga magagaling na Pilipinong manunulat. 'Florante at Laura' ang kanyang pinakakilalang obra maestra.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay ipinanganak noong Abril 2, 1788 sa Panginay, Bigaa, Bulacan. Tinatawag din siyang 'Kiko' at 'Balagtas'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpakadalubhasa si Francisco sa mga kursong Latin, Espanyol, humanidades, at batas. Nakapagtapos siya ng pag-aaral noong 1812. Malaki ang naging impluwensiya sa kanya ni Jose dela Cruz o 'Huseng Sisiw', isang kilalang makata mula Tondo. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lope K. Santos</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(NCR)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Lope K. Santos ay isang tanyag na manunulat sa wikang Tagalog noong kanyang kapanahunan, sa simula ng ika-1900 dantaon. Bukod sa pagiging manunulat, isa rin siyang abogado, kritiko, lider obrero, at itinuturing na 'Ama ng Pambansang Wika at Balarila' ng Pilipinas.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging dalubhasa siya sa larangan ng dupluhan, isang paligsahan ng mga manunula na maihahambing sa larangan ng balagtasan. Naging punong-tagapangasiwa rin si Santos ng Surian ng Wikang Pambansa. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Amado V. Hernandez</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon III)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Amado Vera Hernandez ay isang makata at manunulat sa wikang Tagalog. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala rin siya bilang 'Manunulat ng mga Manggagawa' sapagkat isa siyang pinuno ng mga Pilipinong manggagawa at sa kanyang mga pagpuna at pagsusuri sa mga kawalan ng katarungang naganap sa Pilipinas noong kanyang kapanahunan. 
																							
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Marami sa kanyang likha ay batay sa kanyang karanasan bilang isang gerilya, obrero ng manggagawa at prisonerong politikal. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt; " color="#990000">Nick Joaquin</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(NCR)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Nick Joaquin ay isang Pilipinong manunulat, mananalaysay ng kasaysayan, at mamamahayag. Kilala siya sa pagsusulat ng mga maikling kuwento at nobela sa wikang Inggles pagkatapos ng Ikalawang Digmaang Pandaigdig. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay ipinalalagay na isang higante sa larangan ng pagsusulat. Ang wika ng kanyang panulat ay malambing at masining.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi siya nagtapos ng mataas na paaralan. Tinuruan niya ang sarili sa pamamagitan ng malawakang pagbabasa sa Pambansang Aklatan ng Pilipinas at sa aklatan ng kanyang ama kung saan lumawak ang kanyang hilig sa pagsusulat. </font>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Natatanging</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipino sa Panitikan</font></span><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Severino Reyes (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinagurian namang 'Ama ng Sarsuwelang 
																							Tagalog' si Severino Reyes dahil sa taglay 
																							niyang kahusayan sa pagsulat ng mga dula 
																							at kuwentong pambata. Ginamit niya ang 
																							sagisag na Lola Basyang sa kanyang mga 
																							panulat.</font></p>
																							</td>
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
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Sa Agham at 
														Teknolohiya</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Mga Imbentor</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Gregorio Zara (Rehiyon IV-A)</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Gregorio Y. Zara ang bumuo ng 'law of electrical kinetic resistance' na tinatawag ngayong 'Zara Effect'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya rin ang imbentor ng maraming kagamitan para sa eroplano tulad ng 'Earth Induction Compass' at 'Vapor Chamber'. Nag-imbento rin siya ng mga kagamitang pinagagana ng init ng araw o 'solar devices'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-aral siya sa Unibersidad ng Pilipinas bago nagpatuloy sa Massachusetts Institute of Technology at nagtapos ng BS Mechanical Engineering. Kinuha niya ang kanyang Master's Degree sa Aeronautical Engineering sa University of Michigan at ang kanyang Doctorate Degree sa Sorbonne University of Paris. 
																							
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Rolando dela Cruz</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Rolando dela Cruz ang nakatuklas ng paraan ng paggamit ng katas ng kasoy&nbsp; para maging pantanggal ng nunal, kulugo, o butlig. Gumawa siya ng isang 'cream' na ipinapahid sa balat. Ito ay napatunayang mabisa. Kahit na malalalim na nunal o kulugo ay kayang alisin nang walang bahid o peklat na maiiwan.  
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Roberto Del Rosario</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Roberto L. del Rosario ang Pilipinong imbentor ng Sing-Along System na kilala bilang 'Minus-One' noong wala pang mga 'karaoke'. Naipaglaban niya sa Kongreso ng Pilipinas ang pagpasa ng panukala para sa insentibo sa mga imbensiyon ng mga Pilipino na kalaunan ay naging batas RA 7459 o Inventors and Invention Incentives Act noong 28 Abril 1992. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay nahalal bilang miyembro ng Executive Board ng International Federation of Inventors Association (IFIA). Siya ay ginawaran ng World Intellectual Property Organization (WIPO) Gold Medal sa kanyang natatanging imbensiyon noong 1985.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Edgardo Vasquez</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Edgardo G. Vazquez ang imbentor ng pre-fabricated fence na Vazbuilt na ginamit na pader sa ilang expressway sa Luzon. Nakatanggap ito ng parangal na World Intellectual Propert Organization Gold Medal noong 1995.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Vazbuilt ay madaling mabuo katulad ng laruang 'Lego'. Maaari rin itong kalas-kalasin at ilipat sa ibang lugar na titirhan. Higit pa rito, ang Vazbuilt, ayon kay Edgardo ay matibay laban sa anay, lindol, sunog, at bagyo. </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Julian Banzon (Rehiyon III)</u></font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Julian A. Banzon imbentor ng isang proseso upang makalikha ng gasolina mula sa niyog. Nakagawa rin siya ng teknolohiya ng pagproproseso ng niyog maging sa liblib na lugar. Siya ang nagpasimula ng Food Science and Technology sa Unibersidad ng Pilipinas. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos makapag-aral ay nagturo si Julian sa Kolehiyo ng Agrikultura sa UP. Siya ay nabigyan ng 'scholarship' sa University of Iowa, Estados Unidos para sa kanyang 'doctorate degree'.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kanyang mga ambag, siya ay pinarangalan bilang 'Outstanding Chemistry Graduate' ng UP Chemical Society noong 1970, 'Chemist of the Year' noong 1978, at 'Distinguished Alumnus Award ng Unibersidad ng Pilipinas' noong 1986.
																							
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sa Medisina</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Dr. Abelardo Aguilar (Rehiyon VI)</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Abelardo Aguilar ay isang doktor at siyentipikong Pilipino mula sa Iloilo. Siya ang nakatuklas ng antibiyotikong 'erythromycin'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinadala niya sa kanyang among si Eli Lily noong 1949 ang mga 'sample' ng lupa kung saan niya ito natuklasan at nagawang maihiwalay ng mga tagasaliksik ni Eli Lily ang erythromycin mula rito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1952, inilabas sa mga parmasiya sa Estados Unidos ang gamot bilang Ilosone, alang-alang sa lugar kung saan ito nagmula - sa Iloilo. Ang erythromycin ay dati ring kilala bilang Ilotycin.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Dr. Fe Del Mundo (NCR)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Dr. Fe del Mundo ay isa sa mga naging pinakamagagaling na manggagamot ng bata sa Pilipinas. Nanguna siya sa pangangalaga ng kalusugan ng mga bata at nagsimula ng Ospital na Pambata sa Pilipinas. Siya ay pinangarangalang Pambansang Siyentipiko noong 1980.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natapos ni Dr. Fe ang kursong Doctor of Medicine noong 1933 bilang class valedictorian. Limang taon siyang nagpakadalubhasa sa Pediatrics sa Unibersidad ng Harvard. Tinapos niya ang kursong Master of Arts in Bacteriology sa Unibersidad ng Boston.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Dr. Viligio Malang</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Virgilio 'Billy' L. Malang ay isang manggagamot na nag-imbento ng mga produkto o gamit para sa kalinisang pambabae 'feminine hygiene'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kanyang iba't ibang mga tuklas, makailang ulit na rin siyang pinarangalan sa mga exposition at forum na kanyang dinadaluhan sa iba't ibang panig ng mundo. 
</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Paulo Campos (Rehiyon IV-A)</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Si Paulo C. Campos ay kilala bilang 'Ama ng Medisinang Nukleyar'. Siya rin ay kilala dahil sa kanyang kontribusyon sa pananaliksik sa sakit na goiter. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Siya ang utak sa pagkakatayo ng mga laboratoryo at klinika para sa goiter sa Pilipinas. Sa kanyang paglathala ng iba't-ibang sulatin ukol sa sakit na goiter, siya ay pinarangalan bilang Pambansang Siyentipiko noong 1988.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Nakapagtapos siya ng pag-aaral sa Unibersidad ng Pilipinas noong 1945, sa Johns Hopkins School of Medicine (1953), at sa Oakridge Institute of Medicine (1958).
																							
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sa Agrikultura at Botanika</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Ramon Barba (Rehiyon I)</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Ramon Cabanos Barba ay nakaimbento ng paraan upang lalo pang mapamulaklak ang mga punong mangga sa pamamagitan ng mga kemikal na 'ethrel' at 'potassium nitrate'.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nahirang sila bilang isa sa Ten Outstanding Young Men in Agriculture noong 1974 at napagkalooban ng Horticultural Technology Award noong Hunyo, 1999.
																							
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Francisco Fronda</u></font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Francisco M. Fronda ay kinilalang 'Ama ng Agham ng Manukan sa Pilipinas' at kinilala ring 'Ama ng Industriyang Manukan sa Thailand' noong 1982. Nakapagsulat siya ng mahigit na 500 na artikulo ukol sa manukan at iba pang hayop. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang mga kontribusyon sa larangan ng agrikultura ang naging batayan ng paggawad sa kanya parangal bilang Pambansang Siyentipiko noong 1983.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Eduardo Quisumbing (Rehiyon IV-A)</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Dr. Eduardo Quisumbing ay kinikilala bilang isa sa mga eksperto sa medicinal plants sa Pilipinas. Siya ay kinilala ring 'Ama ng Pag-aaral ng mga Orkidya sa Pilipinas'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Dr. Quisumbing ay nag-aral ng iba't ibang uri 
																							ng halaman at bulaklak. Nakatuklas siya ng isang halamang 
																							gamot na nakatutulong sa pagsugpo ng pagkalat ng sakit na kanser. </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakapagsulat siya ng kauna-unahang publikasyon ukol sa mga halamang medisinal sa Pilipinas. Siya ay pinarangalang 'Pambansang Siyentipiko ' noong 1980.
																							
																							</font><p style="margin: 20px 30px" align="justify"><u><font face="Verdana" style="font-size: 13pt" color="#990000">Magdalena Cantoria</font></u><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Magdalena Cantoria ay isang Pilipinong botaniko. Kilala siya sa kanyang mga pagsasaliksik hinggil sa mga halamang-gamot.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nag-tapos si Cantoria sa Unibersidad ng Pilipinas sa kursong Agham sa Parmasiya noong 1947. Tinapos din niya sa parehong pamantasan ang Masterado ng Agham sa Botanika noong 1951. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masterado ng Agham sa Parmasiya naman ang kanyang tinapos noong 1955 sa Massachusetts College of Pharmacy. Tinapos niya ang kanyang Doktorado ng Botanika sa University of Chicago noong 1961.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Pedro Escuro (Rehiyon V)</u></font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pedro B. Escuro ay kilala sa kanyang kontribusyon ukol sa 'genes' ng mga halaman. Siya ay pinarangalang 'Pambansang Siyentipiko' para 'Genetic at Plant Breeding' noong 1994.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagtapos siya bilang magna cum laude sa kursong Bachelor of Science in Agriculture sa Unibersidad ng Pilipinas sa Los Baños noong 1959. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natapos niya ang kanyang Master's Degree mula sa Unibersidad ng Cornell noong 1964, at doctorate degree mula sa Unibersidad ng Minnesota noong 1969. Nagawaran siya ng Doctor of Science, Honoris Causa sa Unibersidad ng Pilipinas noong 1979.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilalang premyadong plant breeder si Dr. Escuro, iskolar at guro. </font><p style="margin: 20px 30px" align="justify"><u><font face="Verdana" style="font-size: 13pt" color="#990000">Carmen Intengan (Rehiyon I)</font></u><font color="#990000" face="Verdana" style="font-size: 13pt"> </font><font color="#333333" face="Verdana" style="font-size: 13pt"> &nbsp;</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Carmen C. Velasquez ang kauna-unahang Pilipinong nakapagtapos ng Ph.D. sa Fish Parasitology at nag-aral ukol sa Aquaculture. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kanyang pinag-aralan ang tungkol sa paglipat ng parasito mula sa hayop patungo sa tao. Kanya ring pinag-aralan ang mga algaw at epekto nito sa isda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay pinarangalang Pambansang Siyentipiko noong 1983.
																							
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sa Iba Pang Larangan ng</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Agham at Teknolohiy</font></span><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">a</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Josefino Comiso (Rehiyon I)</font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Josefino Cacas Comiso ay isang Pilipinong nagbigay ng kontribusyon sa paggawa ng atlas ng yelong takip ng dagat o 'sea ice cover'.&nbsp;
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Siya ay nakapagsulat ng higit 70 na pag-aaral ukol sa 'earth science'. Siya ay napagkalooban ng tatlong NASA at GSFC Special Awards (1987, 1991 at 1994), NASA Group Achievement Award. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang pangalan ay kabilang sa 'Who's Who in the World', 'Who's Who in North America', 'Who's Who in Frontiers of Science and Technology' at 'Who's Who in Electromagnetics'.
																							
																							</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Anacleto Del Rosario
																							</u></font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Anacleto del Rosario ay isang kimikong Filipino noong panahon ng Espanyol sa Filipinas. Siya ang kinikilalang ama ng agham at laboratoryo sa Filipinas.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakamit ni del Rosario ang unang premyo sa naganap noong 1881 World Fair sa Paris, dahil sa kanyang naimbentong pormula sa paggawa ng alkohol na gawa sa tuba. Nakahango rin siya ng langis mula sa katutubong halaman na kung tawagin ay 'palma christi'. </font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>Maria Orosa (Rehiyon IV-A)</u></font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Maria Orosa ay isang Pilipinang kemiko, makatao, at babaeng bayani sa digmaan.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gamit ang kanyang kaalaman ng lokal na mga katangian ng pagkain, si Orosa ay gumawa rin ng mga kontribusyon sa larangan ng pagluluto. Nagturo rin siya ng tamang pamamaraan ng pangangalaga sa mga katutubong pagkain tulad ng adobo, dinuguan, kilawin at escabeche.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paggunita, isang kalye sa Ermita, Manila, pati na rin ang isang gusali sa Kawanihan ng halaman at Industriya ay pinangalanan pagkatapos ng kanyang pagyao.</font></td>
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
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Sa Palakasan</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">RAFAEL 'PAENG' NEPOMUCENO</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa NCR)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Rafael 'Paeng' Nepomuceno ay isang Pilipinong 'bowler' na nasa unang hanay ng pandaigdigang manlalaro. Maibibilang siya sa mga matatagumpay na atletang nag-ambag nang malaki upang sumulong ang 'bowling' sa Pilipinas.  
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinikilala rin siya bilang pinakamagaling na bowler sa buong mundo nang makamit niya nang anim na ulit ang pandaigdigang kampeonato. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Naging isa sa mga Ten Outstanding Young Men (TOYM) si Paeng nang siya'y 20 taong gulang pa lamang.&nbsp; Pinarangalan din siya noong 1976 at 1980 bilang Sportsman of the Year.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">GABRIEL 'FLASH' ELORDE</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon VII)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Gabriel Elorde na lalong kilala bilang 'Flash' Elorde ay isang tanyag na boksingerong ipinanganak noong 25 Marso 1935 sa Bogo, Cebu. Siya ay nagmula sa isang mahirap na pamilya.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang pagiging boksingero ay nagsimula nang siya ay turuan ng kanyang kaibigang si Lucio Laborle na isa ring dating boksingero. Dahil sa masigasig na matuto at matupad ang mga pangarap, mabilis na natutuhan ni Flash ang mga natatanging paraan sa larangan ng boksing. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang pagsisikap ay nagbunga nang makamit niya ang unang karangalan noong 1951. Dito ay tinalo niya si 'Kid' Gonzaga sa ikaapat na duwelo sa pamamagitan ng desisyong 'Technical Knock-Out'. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 16 Marso 1960, tinalo naman niya si Harold Gomes sa ikapitong duwelo at dito niya nakamit ang korona sa pagiging 'Junior Lightweight.' Magmula noon ay sunud-sunod na ang kanyang pagwawagi bilang isang propesyonal na boksingero sa iba't ibang kategorya.
																							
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">EUGENE TORRE</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon VI)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Eugenio 'Eugene' Torre, na ipinanganak sa Iloilo noong 4 Nobyembre 1951, ay isang pandaigdigang granmaestro sa larangan ng ahedres. Itinuturing siya bilang pinakamatibay na manlalaro ng ahedres mula sa Pilipinas noong mga dekada ng 1980 at ng 1990. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naging natatangi si Torre dahil sa pagiging unang manlalarong Asyanong nakakamit ng pamagat na Pandaigdigang Granmaestro. Nakakuha na kuwalipikasyon si Torre para sa Labanan ng mga Kandidato para sa Pandaigdigang Kampeonato ng Ahedres noong 1984. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa paunang eksenang ito, naglalaban ang mga magkakatunggali upang malaman kung sino ang hahamon o lalaban sa kampeong pangdaigdig. Natanggal si Torre nang matalo siya ni Zoltan Ribli dahil sa puntos na 6-4.
																							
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><b><font face="Verdana" style="font-size: 13pt" color="#990000">Manny Pacquiao</font></b><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt" color="#990000">(Galing sa Rehiyon X)</font><b><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							</b>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Emmanuel 'Manny' Pacquiao ay isang Filipino propesyunal na boksingero at politiko. Siya ang kauna-unahang kampeon ng walong dibisyon at nanalo ng sampung titulo.<br>
																							<br>
																							Binansagan si Pacquiao ng 'Fighter of the Decade' noong dekada 2000. Siya rin ang naging 'Fighter of the Year' para sa mga taong 2006, 2008 at 2009.
																							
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Iba Pang Natatanging</font></span><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pilipino sa Palakasan</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa larangan ng palakasan, nariyan din sina Lydia de Vega-Mercado at Elma Muros Posadas sa pagtakbo, Eric Buhain at Akiko Thompson sa paglangoy, Efren 'Bata' Reyes sa bilyar, at sina Jennifer Rosales at Dorothy Delasin sa golf.</font></td>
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
														<font face="Arial" style="font-size: 18pt" color="#800080">
														<b>Sa Iba Pang Larangan</b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">Leandro Locsin</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuring na Pambansang Alagad ng Sining o National 
																							Artist sa larangan ng arkitektura si Leandro Locsin. Ang 
																							mga kahanga-hangang nagawa niya na lubos na nagpamalas 
																							ng kanyang galing at talino ay ang Cultural Center of the 
																							Philippines, Philippine Plaza, Catholic Chapel sa Unibersidad 
																							ng Pilipinas, at ang palasyo ng Sultan ng Brunei Darussalam. 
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">PABLO ANTONIO</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Pablo S. Antonio ay isang Pilipinong arkitekto. Bilang tagapagsimula ng makabagong arkitekturang Pilipino, kinikilala siya bilang isa sa mga natatanging arkitektong Pilipinong modernista noong kanyang kapanahunan.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Binigyan siya ng ranggo at pamagat na Pambansang Alagad ng Sining ng Pilipinas ni Pangulong Ferdinand Marcos noong 1976. Kabilang sa mga gusaling kanyang idinisenyo ang Far Eastern University at ang National Museum of the Philippines. </font>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000"><u>FERNANDO POE JR.</u></font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Ronald Allan Kelley Poe (Agosto 20, 1939 - Disyembre 14, 2004), higit na kilala bilang Fernando Poe, Jr., ay isang dating aktor, direktor, politiko sa Pilipinas na isang idolo at maraming nakakakilala. 
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kilala rin siya sa mga palayaw na 'FPJ' o 'Da King'. Ginagamit niya ang alyas na Ronwaldo Reyes sa mga pelikulang siya ang direktor.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinakasalan niya ang aktres na si Susan Roces noong Disyembre 1968.
																							
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Noong Mayo 2006, tinangghal ng Pambansang Komisyon sa Kultura at mga Sining ng Pilipinas si Poe bilang Pambansang Alagad ng Sining (National Artist) para sa pelikula. </font></td>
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