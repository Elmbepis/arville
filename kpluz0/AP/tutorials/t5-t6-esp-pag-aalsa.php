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
<title>Pag-aalsa Laban sa mga Espanyol - Araling Panlipunan sa KPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Pag-aalsa Laban sa mga Espanyol</font></span></p>
										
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
														Ang Katipunan</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt" color="#990000"><b>Pagsabog ng Kinikimkim na Galit 
																							</b></font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagwakas ang kilusang propaganda sa pagkamartir ni Dr. Jose Rizal sa Luneta noong 
																							1896. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang galit sa mga opisyal na Kastila at sa mga prayle, na matagal nang 
																							kinikimkim ng mga Pilipino, ay unti-unting umabot sa sukdulan noong huling bahagi ng 
																							ika-19 na siglo. Noong panahong aktibo ang kilusang propaganda, nagkaroon din ng 
																							depresyong ekonomiko na higit na nagpahirap sa mga Pilipinong manggagawa at 
																							nakaapekto kahit na sa mga nakatataas na antas sa lipunan noong 1891-1895. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naragdagan pa ito ng pag-atake ng mga pesteng balang sa mga palayan ng Gitnang 
																							Luzon noong 1896. Idagdag mo pa rito ang tagtuyot na sumira rin sa iba pang pananim. 
																							Ang lahat ng ito ay nagdulot ng krisis pang-ekonomiko na nagpasidhi ng miserableng 
																							pamumuhay ng lahat ng Pilipino. Kinailangang kumilos ang lahat at humanap ng mga 
																							paraan upang mapabuti ang kalagayan ng bansa! 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang araw na ipatapon si Rizal sa Dapitan, isinilang ang Katipunan. 
																							Nagpapahiwatig ito ng paglilipat ng pamumuno mula sa mga kamay ng mga 
																							asimilistang ilustrado tungo sa mga kamay ng isang separatistang lider na kabilang sa 
																							mahihirap. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang madakip si Rizal, ang mga kasapi ng repormistang La Liga Filipina ay 
																							nahati sa dalawa. Ang una ay ang Cuerpo De Compromisarios na nagpatuloy na 
																							sumuporta sa La Solidaridad. Ang ikalawa ay binuo ng mga radikal na pinamunuan ni 
																							Andres Bonifacio, isang tagasunod ni Dr. Jose Rizal na kabilang sa mga mahihirap. 
																							Itinatag ni Bonifacio ang Katipunan upang makipaglaban sa mga Kastila at matamo ang 
																							kalayaan sa kamay ng mga mananakop sa pamamagitan ng madugong rebolusyon.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pilosopiya ni Andres Bonifacio </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Katipunan ang siyang tagapagmana ng rebolusyonaryong tradisyon ng mga 
																							Pilipino, ang tradisyon ng maliliit laban sa mga Kastila sa loob ng tatlong daang taong 
																							pananakop ng Espanya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinatag ito ni Andres Bonifacio, isang mahirap na taga-tondo, 
																							na walang naabot kundi ika-apat na baytang sa elementarya. Sa pamamagitan ng 
																							sariling pagsisikap ay natuto siyang bumasa ng Kastila at Tagalog. Masipag siya, 
																							matiyaga, at mahilig magbasa kaya't mataas ang isip. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang madakip si Dr. Jose Rizal, umigting ang paniniwala ni Bonifacio na isang 
																							sandatahang pag-aalsa, at hindi reporma lamang, ang makapagbabago sa kalagayan 
																							ng bansa. Higit sa lahat, ninais niya na tuluyang lumaya sa kamay ng mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinasabi sa aklat ni Teodoro Agoncillo na: &quot;Mula nang itatag niya ang Katipunan 
																							hanggang sa sumiklab ang himagsikan, si Bonifacio ang tunay na Supremo at kaluluwa 
																							ng kilusang may layong hanguin ang bayan sa kaalipinan. Utang sa kanya ang 
																							pagkakaroon ng himagsikan na sa kasaysayan ng Pilipinas ay siyang pinakamakulay at 
																							pinakamahalaga.&quot;</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Katipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Hulyo 7, 1982, matapos hulihin ng mga Kastila si Dr. Jose Rizal 
																							nagpulong sa isang maliit na bahay sa Daang Azcarraga ngayo'y Claro M. Recto, sina 
																							Andres Bonifacio, Ladislao Diwa, Deodato Arellano, at ilan pang kasama. Itinatag nila 
																							ang Kataas-taasan Kagalang-galangang Katipunan ng mga Anak ng Bayan o KKK ito 
																							ang Katipunan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa simula ng pagkatatag nito, ang Katipunan ay naglayong pukawin ang 
																							damdaming nasyonalismo at ibalik ang kalayaan ng mga Pilipino. Naniwala din ang 
																							mga Katipunero na kailangan ng pagkakaisa upang makamit ang minimithing kalayaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaya naman pinagyaman nila ang pagtutulungan, pagmamahal sa bayan, ang 
																							pagkakapantay-pantay, at pagkakapatiran ng mga Pilipino. Ngunit higit sa lahat, 
																							itinaguyod ng samahan ang pamamaraang mabagsik at pangahas - ang pag-aalsa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong una'y isang lihim na samahan ang Katipunan. Ang mga miyembro ay 
																							palihim kung magpulong. Ang pagpaparami ng miyembro ng samahan ang unang 
																							pinagtuunan ng mga gawain ng mga Katipunero. Pangalawa ang pagtatalakay at 
																							pagpaplano ng mga gawaing nagpapakita ng pagtutulungan, pagmamahal sa bayan at 
																							pagkakapatiran.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tatlong layunin ang isinulong: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. kasarinlan para sa bayan, </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. pagtuturo ng kagandahang-asal sa pag-iisip at paggawa, pagtatakwil sa mga bulag na 
																							paniniwala, at </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. pagtatanggol sa maralita at mahihina. Nakapaloob ang mga ito sa 
																							Kartiya ng Katipunan na binuo ni Emilio Jacinto, ang tinaguriang Utak ng Katipunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paraan ng pagsapi ay masalimuot ngunit mabisa. Ang isang kasapi ay 
																							kukuha ng dalawang bagong kasapi na hindi magkakilala. Ang kumuha lamang ang 
																							may kilala sa kanila. Bawat isa sa dalawang bagong kasapi ay kukuha rin ng 
																							tigdalawang bagong kasapi, kaya't parami nang parami ang mga naging miyembro. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang malaunan, hinayaan nang kumuha ang mga kasapi ng kahit anong dami. Kaya't 
																							lalong lumaki ang mga miyembro at nagtatag na ng lupong pamunuan. Si Andres 
																							Bonifacio ay tumangging maging pangulo at naging interbentor o tagapamagitan 
																							lamang. Kaya't iba't iba ang naging pangulo ng Katipunan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bawat kasapi ay nagdaraan sa mahigpit na pagsubok na nagtatapos sa paghiwa 
																							sa may pulso ng kaliwang bisig at gagamitin ang sariling dugo sa pagpirma ng pagiging 
																							kasapi. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gaya ng mga repormista, nagtatag din ng lihim na diyaryo ang Katipunan, ang &quot;Kalayaan.&quot; Ito ay naglayong mapalaganap ang mga simulain at mithiin ng samahan.</font></td>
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
														<p align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Sigaw ng Pugadlawin</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagkakabunyag ng Katipunan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Imposibleng maitago at manatiling lihim ang mabilis na lumalagong samahan. 
																							Ang mga miyembro nito ay gabi-gabing nagpupulong. Nagsimulang maghinala at 
																							kumalat ang mga balita na mayroong lihim na samahan laban sa mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 19, 1896 natiyak ng mga Kastila ang katotohanan ng Katipunan. 
																							Nabunyag ito dahil sa galit ng dalawang katipunerong empleyado ng Diaryo de Manila. 
																							Ibinunyag ni Teodoro Patino (isa sa mga katipunero), ang lihim sa kanyang kapatid na 
																							si Honoria na nagtrabaho sa isang bahay-ampunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sinabi ni Honoria sa isang madre, 
																							si Sor Teresa, ang tungkol sa samahan. Sinabi ni Sor Teresa ang natuklasan kay Padre 
																							Mariano Gil na siyang nagsumbong sa mga opisyal na Kastila. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, nilusob and 
																							Diaryo de Manila at kinumpiska ang mahahalagang ebidensya tungkol sa Katipunan, 
																							tulad ng mga dokumento at armas. Nagkaroon ng maraming pag-aresto sa mga 
																							katipunero.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sigaw sa Pugadlawin </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga katipunerong nakatakas ay nagtungo sa Balintawak, isang nayon sa 
																							Kalookan, at nagtipon sa Pugadlawin noong Agosto 23, 1896. Dito ay nagpulong sila sa 
																							bahay ng anak ni Melchora Aquino, kilala bilang &quot;Tandang Sora&quot; at &quot;Ina ng Katipunan&quot;. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkasundo ang mga katipunero sa panahon na upang lantarang lumaban sa mga 
																							Kastila. Pinangunahan ni Bonifacio ang pagpunit ng kanilang mga sedula, bilang tanda 
																							ng pagsuway sa pamahalaang Espana. Kanilang itinaas ang mga sandata at sabaysabay 
																							na sumigaw ng &quot;Mabuhay ang Pilipinas&quot;. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Sigaw sa 
																							Pugadlawin'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na naging hudyat ng pagsisimula ng unang himagsikang Pilipino. Bagamat 
																							pinagpayuhan ni Dr. Jose Rizal si Andres Bonifacio na huwag munang mag-alsa dahil 
																							hindi pa sila handa, isinulong din niya ang pag-aalsa ng Katipunan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lagablab ng Himagsikan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang sagupaan ng mga magkalabang tropa ng Kastila at Katipunan ay 
																							nangyari sa 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">San Juan Del Monte</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Agosto 29, 1896</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Pinamunuan ang mga 
																							katipunero nina Bonifacio at Jacinto. Ngunit napilitang umatras ang mga katipunero 
																							nang dumating ang mga dagdag na kawal ng mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Wari'y isang hudyat ang paglalabang iyon. Nang mga sandali ring iyon, sabaysabay 
																							na nag-alsa at nakipaglaban ang mga rebelde sa Santa Mesa, Pandacan, 
																							Pateros, Taguig, San Pedro Makati, Caloocan, Balik-Balik, San Francisco de Malabon, 
																							Kawit, at Noveleta sa Cavite.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa dakong hilaga, ang mga rebelde ng San Isidro, Nueva 
																							Ecija, Pampanga at Tarlac ay nakipaghamok din. Sa Laguna, Batangas at Cavite, ang 
																							mga rebelde ay panabay na sumalakay sa mga garison ng mga Kastila na pawang 
																							nagitla sa mga pagsalakay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang si Bonifacio at iba pang lider tulad ni Jacinto, Macario Sakay, Apolonio 
																							Samson, Faustino Guillermo at Heneral Lucino ( alyas Payat) ay nagtayo ng kampo sa 
																							may Marikina matapos ang digmaan sa San Juan, marami ang dumating upang 
																							sumapi sa rebolusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagitla ang noo'y Gobernador Heneral na si Ramon Blanco nang makitang nagaalsa 
																							ang buong Katagalugan kasama ang Kapampangan at Tarlac. Kinabibilangan ito 
																							ng walong lalawigan: Batangas, Cavite, Laguna, Maynila, Bulacan, Nueva Ecija, Tarlac 
																							at Pampanga. Ang mga lalawigang ito ang bumubuo ng walong sinag ng araw sa ating 
																							pambansang bandila.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Batas Militar </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang mapigil ang paglaganap ng rebolusyon, inilagay ng mga Kastila ang walong lalawigang ito sa ilalim ng batas militar. Hinalughog ang mga bahay at ari-arian ng mga pinaghihinalaang tumutulong sa mga rebelde. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga sumukong rebelde ay ikinulong sa Fort Santiago at pinahirapan. Ang iba naman ay itinapon sa malalayong lugar. Marami ring pinatay tulad ng ginawang masaker sa labintatlong pari sa Cavite na tinaguriang &quot;Trece Martires&quot;. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Higit sa lahat, hinatulan ng kamatayan si Dr. Jose Rizal at binaril sa Bagumbayan noong Disyembre 30 1896. Ang pagka-martir ni Dr. Rizal ay nagsilbing gatong na lalo pang nagpaalab ng damdaming nasyonalismo upang isulong pang lalo ang rebolusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang &quot;paghahasik ng lagim&quot; na ipinatupad ni Gobernor Heneral Ramon Blanco ay hindi nagpahina ng loob ng mga Pilipino. Bagkus pinalakas pa nito ang pwersa ng rebolusyon. Sumali na rin kalaunan sa pag-aaklas ang Bataan, Zambales, Camarines Sur at Camarines Norte. Ang rebolusyon ay nakarating hangang Puerto Princesa sa Palawan at lumaganap sa buong kapuluan.</font></td>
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
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pag-aagawan sa</font></b></font></p>
														<p style="margin-top: -5px; margin-bottom: 0" align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Liderato ng Rebolusyon</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagsikat ni Emilio Aguinaldo 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang sumiklab ang himagsikan si Emilio Aguinaldo ay alcalde ng Kawit. Kagaya 
																							ni Bonifacio nanguna rin siya sa pag-aalsa sa iba't ibang parte ng Cavite. Nagtamo ng 
																							maraming panalo si Aguinaldo sa kanyang pakikipaglaban kaya ang kanyang 
																							popularidad ay umangat.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, si Andres Bonifacio ay nagtamo naman ng sunudsunod 
																							na pagkatalo sa pakikipaglaban, bagay na nagpababa sa kanyang popularidad. 
																							Sanhi ng pangyayaring ito, hindi naiwasan ang pagkakaroon ng mga alinlangan, 
																							salungatan, at tunggalian sa pamunuan ng Katipunan. Ito ay nagbunga ng pagkakaroon 
																							ng dalawang pangkat at liderato sa samahan. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Magdiwang at ang Magdalo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Katipunan ay nagkaroon ng dalawang magkaribal na konseho sa Cavite: 
																							ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Magdiwang</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinamunuan ng tiyo sa asawa ni Bonifacio na si Mariano Alvarez at 
																							ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Magdalo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinamunuan ni Baldomero Aguinaldo, pinsan ni Emilio Aguinaldo.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga indikasyon na sa simula pa lamang ay mayroon ng balak ang Magdalo na 
																							magtatag ng bagong pamunuan at gobyerno na papalit sa Katipunan.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay makikita sa 
																							dalawang manipesto na inilabas ni Emilio Aguinaldo noong Oktubre 31, 1896 na 
																							nagpapahayag sa layunin ng rebolusyon na maging malaya ang Pilipinas at 
																							naghihikayat sa lahat ng mga Pilipino na sundin ang halimbawa ng mga taga-Europa at 
																							Amerika sa pakikipaglaban tungo sa kalayaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang unang manipesto ay nagpahayag na ang Magdalo ay nagtatag na ng 
																							gobyernong probisyonal sa mga bayan na kanilang nasakop. Hiniling sa lahat ng 
																							Pilipino na mag-alsa at kilalanin ang bagong Gobyerno ng Rebolusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ikalawang manipesto ay nagbuo sa kumiteng sentral ng rebolusyon at 
																							nagtalaga ng mga hukbo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamamagitan ng dalawang manipestong ito, naunahan ni Aguinaldo si 
																							Bonifacio sa pamunuan ng rebolusyon. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagpatay kay Bonifacio</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang tapusin na ang alitan sa pamunuan, nagkaroon ng pagpupulong sa Imus, 
																							Cavite noong Disyembre 31, 1896. Walang nakapagbigay ng solusyon, bagkus ay 
																							pinag-usapan kung nararapat pa bang pamunuan ng Katipunan ang rebolusyon o 
																							palitan na ito ng bagong rebolusyunaryong gobyerno.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Magdalo ay 
																							nagpanukala ng konstitusyon na inihanda ni Edilberto Evangelista para sa 
																							iminungkahing gobyerno. Nahati ang asembliya at lalong lumalim ang alitan nina 
																							Bonifacio at Aguinaldo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Marso 22, 1897, ang Magdalo at Magdiwang ay muling nagpulong. Sa 
																							ginanap na kumbensyong ito sa Tejeros, Cavite, pinagkasunduan na magtatag ng 
																							rebolusyunaryong pamahalaan sa halip na Katipunan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkaroon ng eleksyon at sa 
																							posisyong pagkapangulo ay nanalo si Emilio Aguinaldo at nahalal naman bilang direktor 
																							ng interior at lokal na pamahalaan si Andres Bonifacio. Tinutulan ni Daniel Tirona ang 
																							pagbibigay ng posisyon kay Bonifacio sa dahilang hindi ito isang abogado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagalit si 
																							Bonifacio, iniwan ang kumbensiyon at nagtatag din siya ng sariling pamahalaan. Bunga 
																							nito, ipinadakip siya ni Emilio Aguinaldo at nilitis sa kasong pagtataksil sa bayan at 
																							sedisyon. Nahatulan siya ng kamatayan, tinugis hanggang sa mapatay kasama ng 
																							kanyang kapatid na si Ciriaco sa Bundok Buntis, Maragondon, Cavite noong Mayo 10, 
																							1897.</font></td>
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
														<p align="center"><b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Ang Kasunduan sa Biak-na-Bato</font></b>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Kasunduan sa Biak-na-Bato </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit nanghina at nawalan ng sigla ang mga rebolusyonaryo sanhi ng 
																							pagkamatay ni Andres Bonifacio, buong giting pa rin nilang hinarap ang mga Kastila. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Masigasig ding nakipaglaban ang mga Pilipino sa maraming probinsya dahil sa 
																							hiling ni Aguinaldo na ipagpatuloy ang pakikipaglabang gerilya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang pinaplano ni Hen. Aguinaldo na magtatag ng Republika ng Biak-na-Bato, 
																							may mga lumutang na mungkahing pakikipag-usap sa pamahalaang Kastila para sa 
																							kapayapaan. Nag-alok na ang Pamahalaang Kastila ng pagpapatawad. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkusang loob si Pedro Paterno, isang mestisong Intsik na mamagitan sa 
																							dalawang panig upang isulong ang pagkakasundo para sa kapayapaan. Dito nabuo ang 
																							Kasunduan sa Biak-na-Bato sa pagitan ni Heneral Emilio Aguinaldo at Gobernador 
																							Heneral Primo de Rivera.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Parehong may hiniling na mga kondisyon ang mga Kastila at 
																							Pilipino. Mula sa mga Pilipino, humiling ang mga Kastila na umalis sa bansa si 
																							Aguinaldo at ang mga lider na Pilipino. Kailangan ding isuko ang mga armas at sumuko 
																							ang mga rebelde.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Kastila ay magbabayad ng P800,000 sa liderato ng 
																							himagsikan. Ang P400,000 ay babaunin ni Emilio Aguinaldo at mga kasama sa 
																							pagtungo sa Hong Kong. Ang P200,000 ay ibibigay kapag isinuko na ng mga rebelde 
																							ang mga armas; at ang P200,000 ay ibibigay para sa mga naulila at nasira ng digmaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit napatunayan ng masang Pilipino na kaya nilang makipaglaban ng walang 
																							lider, kahit hindi ganap maunawaan ng masang Pilipino ang implikasyon ng pagsuko ng 
																							kanilang lider sa Biak na Bato maluwag nilang tinanggap ang pamumuno ni Aguinaldo 
																							na walang pasubali at nagpatuloy sa kanilang pakikibaka.</font></td>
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Pagkabigo ng Kasunduan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Biak-na-Bato </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa dahilang walang tiwala ang mga Pilipino at Kastila sa isa't isa, hindi natupad 
																							ang Kasunduan. Nasa Hongkong na si Emilio Aguinaldo nang nabalitaan niyang 
																							nabigo ang Kasunduan. Hindi ibinigay ng mga Kastila ang kapupunan ng halagang 
																							kanilang ipinangako. Nagplano siyang bumalik upang magtatag ng sariling pamahalaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Namili siya ng armas, nagpagawa ng bandila kay Marcela Agoncillo, at nakipag-usap sa 
																							Amerikanong si Spencer Pratt na noo'y Konsul sa Singapore. Hinimok siya ni Pratt na 
																							bumalik sa Pilipinas at ipagpatuloy ang rebolusyon. Nahikayat si Aguinaldo sa pangako 
																							ng Amerikano na tutulungan ang Pilipinas laban sa Espanya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bumalik ng Pilipinas si 
																							Aguinaldo sakay ng Amerikanong barkong McCulloch noong Mayo 19, 1898. Naratnan 
																							niya ang mga Pilipino na patuloy pa ring nakikipaglaban sa mga Kastila. Nakubkob na 
																							sana ng mga rebolusyonaryo ang Intramuros at mapapasubo na ang mga Kastila nang 
																							magsidaong ang mga Amerikano sa pampang ng Maynila.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Ang Pagpapatuloy ng 
														Rebolusyon</font></b></font><font face="Arial" style="font-size: 14pt">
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-alis at pagpunta ni Aguinaldo sa Hong Kong ay hindi nangahulugang 
																							pagtigil ng pag-aalsa ng mga Pilipino. Nagkaroon ng mga biglaan at sabay-sabay na 
																							pag-aalsa sa iba't ibang probinsya. May mga bagong pinuno na lumitaw sa iba't ibang 
																							lugar.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Bulacan ay nag-alsa muli sa pamumuno ni Isidro Torres. Si Heneral 
																							Francisco Makabulos Soliman ay namuno naman sa Gitnang Luzon. Ang La Union at&nbsp; Ilocos Sur ay pinamunuan naman ni Isabelo Abaya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkaroon din ng pag-aalsa sa 
																							Daet, Camarines Norte at sa Maynila. Si Feliciano Jhocson, isa sa tutol sa Kasunduan 
																							ng Biak-na-Bato, ay nagtungo sa Pugadlawin sa Caloocan at ipinagpatuloy ang 
																							himagsikan. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuturing ng mga Kastila ang mga labanang ito bilang isang bandidong 
																							operasyon. Subalit ang mga pagkilos na ito ay mga gawaing nagpapakita ng pagbuhay 
																							na muli ng Katipunan at ng mga layunin nito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang dokumentong Sangguniang Hukuman 
																							na isinulat ni Jacinto noong Pebrero 1898 ay nagpapatunay na abala siya sa muling 
																							pagbubuo ng samahan sa Laguna. Isa pang dokumento na nagpapatunay sa 
																							pagpapatuloy ng Katipunan at rebolusyon ay ang &quot;Konstitusyon ng Heneral 
																							Ehekutibong Kumite ng Gitnang Luzon. Pinagtibay ito noong Abril 1898, at may 
																							apatnaput-limang pumirma kabilang sina Makabulos at Valentin Diaz. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pag-aalsa ng mga Cebuano noong 1898 ay pinamunuan naman ni 
																							Francisco Llamas. Ang Panay ay nagsimulang mag-alsa noong Marso 1898. Kaya kahit 
																							na sumuko na sina Aguinaldo at nagtungong Hongkong, ang mga Pilipino ay patuloy na 
																							nakipaglaban at nakibaka tungo sa kanilang inaasam na kalayaan.</font></td>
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