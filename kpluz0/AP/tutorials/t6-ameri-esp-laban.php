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
<title>Labanan ng Estados Unidos at Espanya - Araling Panlipunan sa KPluz.com</title>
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
										Labanan ng Estados Unidos</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										at Espanya</font></span>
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
														Ang Estados Unidos at 
														Espanya</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-19 na siglo, bumangon ang Estados Unidos mula sa digmaang sibil 
																							at naging isa sa pinakamalakas na bansa sa mundo sa larangan ng industriya at 
																							kalakalan. Nakita ang kanyang kapangyarihan sa pakikipagtunggali sa malalakas na 
																							bansang nakikipagkalakalan sa Timog Amerika. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito sumali na rin ang Estados 
																							Unidos sa Europa sa kanilang pananakop ng mga 
																							bansa sa Asya at Aprika upang magkaroon sila ng 
																							bentahan ng kalakal, lagakan ng kanilang puhunan, 
																							at pinagkukunan ng hilaw na materyales. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkataon naman na ang Espanya, na isa 
																							sa pinakamalakas na bansa simula noong ika-15 
																							siglo, ay nagsimula nang bumagsak. Nagsisimula 
																							nang maghimagsik sa kanyang pananakop ang 
																							mga kolonya nito.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ay sinamantala ng Estados 
																							Unidos at nagkaroon ng digmaan sa pagitan ng 
																							Estados Unidos at Espanya. Noong 1898, nanalo ang Estados Unidos, at lahat ng 
																							nalalabing kolonya ng Espanya ay napasailalim sa pamamahala nito. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pagtatapos ng ika-19 na siglo, ang Estados Unidos ay hinog na sa larangan 
																							ng ekonomiya at pulitika upang maging isa sa pinakamalakas na bansa sa buong 
																							daigdig. Ito ay isa nang ganap na mananakop.</font></td>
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
														Ang Estados Unidos at 
														Cuba</font></b></font><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Cuba sa Ilalim ng Espanya 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kalayaan sa Espanya ay mahigit isang daang taon nang hinihingi ng mga 
																							Cubano bago pa ang digmaan sa pagitan ng Espanya at Estados Unidos.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 
																							panahon ng pananakop ng Britanya sa Havana noong Hunyo 1762, matapos 
																							magdeklara ang Britanya ng digmaan laban sa Espanya, nagkaroon ng pagkakataon 
																							ang mga magsasakang Cubano na ibenta ang kanilang mga pananim sa isang bukas na pamilihan sa unang pagkakataon.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dito, ang presyo ay naging mas mataas dahil sa 
																							kompetisyon. Ang sitwasyong ito ay higit na paborable sa mga Cubano sapagkat bago 
																							ito, napilitan silang ibenta ang kanilang mga anis sa pamahalaan sa presyong idinikta 
																							nito. Ibinenta naman ng pamahalaang Espanya sa bukas na pamilihan ang produkto 
																							ng Cuba sa mataas na halaga, at pagkatapos ay kanilang sinarili. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakita ng mga mga Cubano na mas maganda ang kanilang kita kung ibebenta 
																							nila ang kanilang mga produkto sa mas maraming mamimili. Noong 1763, 
																							sumakamay ng mga Kastila ang Cuba.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Florida, na dating nasasakupan ng 
																							Espanya, ay napasakamay naman ng Britanya bilang kapalit ng Cuba. Bumalik sa dati 
																							ang buhay at kalagayan ng mga Cubano. Gaya ng Pilpinas, dinanas nila ang isang 
																							mapang-aping sistema sa ilalim ng Espanyol. Dito nagsimula ang paghibik nila para 
																							sa kalayaan ng kanilang bansa. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1825, lahat halos ng kolonya ng Espanya sa bagong mundo ay 
																							nakalaya na maliban sa Cuba at Puerto Rico. Binalak ng Mexico at Colombia na 
																							magsama sa isang ekspedisyong militar upang tulungang lumaya ang Cuba at Puerto 
																							Rico noong 1824.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Subali't, nagpadala ang Estados Unidos na kaalyansa ng Britanya, 
																							ng mga mensahe sa Mexico at Colombia na ang nilalaman ay: &quot;Mas gugustuhin ng 
																							bansang ito (ng Estados Unidos) na manatiling nasa ilalaim ng Espanya ang Cuba at 
																							Puerto Rico. Nais ng pamahalaang ito na walang magiging pagbabagong pulitikal sa 
																							sitwasyong ito.&quot; 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Sampung Taong</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Digmaan sa Cuba</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1868, isinigaw ng 
																							Cubanong si Carlos Manuel de Céspedes 
																							ang makasaysayang 'Grito de Yara' 
																							(Sigaw ng Yara). Kasabay nito pinawalan 
																							niya ang kanyang mga itim na mga alipin 
																							at sinimulan ang unang pakikidigma para 
																							sa kalayaan ng Cuba. Tumagal ito at 
																							tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Ang Sampung Taong 
																							Digmaan'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'The Ten-Year War'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinangunahan ang digmaang ito mga 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Mambises</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang itinawag ng mga espanyol sa mga rebeldeng Cubano. Nagkaroon ng maraming tagumpay at hitik sa suporta ng mga tao, ang hukbong gerilyang Mambises 
																							ay naging malaking pwersa ng mga manghihimagsik.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang katawagang mambises ay 
																							galing sa pangalan ni Juan Erminus Mamby, isang itim na Espanyol na sumama sa 
																							mga Dominikano ng Sto. Domingo sa kanilang himagsikan noong 1846. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kalaunan, di rin nagtagumpay ang mga 
																							Mambises. Hindi organisado ang ilang aspeto ng 
																							rebolusyon at binigyan ng Estados Unidos ng mga 
																							makabagong armas ang Espanya. Noong 1878 nagkaroon 
																							ng Pakto ng Zanjon. Tinapos ang digmaan at binigyan ng 
																							kapatawaran ang mga itim na alipin na nakipaglaban. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1880, naghanda na ang Estados Unidos para 
																							sa pagpapalawak ng kanyang kapangyarihan. Kasabay ng 
																							pagtatapos ng giyera sibil sa bansa, lumakas ang kanyang 
																							hukbong pandagat.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mabilis ding lumaki ang kanyang 
																							pamumuhunan sa Cuba. Habang anim na porsyento (6%) ng eksport ng Cuba ay 
																							napunta sa Espanya, walumput-anim na porsyento (86%) naman ay napunta sa 
																							Amerika.  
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ang Maliit na Digmaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa panahong ito ang La Guerra Chiquita na nangangahulugang 'Ang Maliit na Digmaan' ay naganap. Ito ay pinamunuan ni Major Calixto Garcia, isang 
																							kilalang beterano ng Sampung Taong Digmaan. Ngunit 
																							ang bagong paghihimagsik na ito para sa kalayaan ng 
																							Cuba ay mabilis na nasupil sa loob lamang ng ilang buwan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1894, wala pang dalawampung porsyento 
																							ang Cubanong nagmamay-ari ng mga kabyawan (sugar 
																							mill) sa Cuba. Samantala, siyamnapu't limang porsyento 
																							(95%) ng lahat ng eksport ng asukal ng bansang ito ay 
																							napupunta sa mga Amerikano. 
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
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Paghihimagsik para sa Kalayaan</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">ng Cuba </font><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">(1895-1898)</font></span><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naglunsad muli ng himagsikan si Marti, kasama ang mga beterano 
																							ng Sampung Taong Digmaan na sina Antonio Maceo, Calixto Garcia, Maximo Gomez 
																							at iba pa. Sa ilalim ng patnubay ni Marti, ang mga rebelde ay may pagkakaisa at 
																							Calixto Garcia Jose Marti nagbalak na may kasamang isang pamahalaang sibil ang siyang hahalili kapag sila ay 
																							nagtagumpay na. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa mga naunang buwan ng taong 1892, itinuon ni Marti ang pansin sa 
																							paghahanda para sa pakikipaglaban sa mga Espanyol. Humingi at tumanggap siya ng 
																							tulong pinansyal mula sa mga Cubanong ipinatapon. Pinagplanuhan niya ang bawat 
																							detalye ng itinatag niyang Partido ng mga Rebolusyonaryong Cubano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagsapit ng taong 1894, nagmadali at pinagpunyagian ni Marti ang mabilis na 
																							paglulunsad ng rebolusyon. Ito ay dahil sa kanyang obserbasyong may bagong 
																							direksyon ng kolonyalismong umuusbong ng panahong iyon - ang pagpapalawig ng 
																							kapangyarihan at imperyo ng Estados Unidos. Natakot siya na baka maunang 
																							masakop ng Estados Unidos ang Cuba bago pa man magwagi ang kanilang 
																							rebolusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa araw na nakatakda ang paglalakbay ng rebolusyunaryong pangkat ni Marti 
																							mula Florida, noong 25 Enero 1895, kinumpiska ng Estados Unidos ang tatlong 
																							bangkang may lamang mga armas at iba pang mga pangangailangan. Ipinaalam ito 
																							ng Estados Unidos sa Espanya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi pinanghinaan si Marti at ang mga kasamang rebolusyunaryo. Noong 
																							Marso 25, 1895, ibinaba niya ang Proklamasyon ng Montecristi (Manifesto de 
																							Montecristi) na bumabalangkas ng mga patakaran ng pakikidigma ng Cuba para sa 
																							kalayaan nito: 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Ang digmaan ay ilulunsad ng parehong mga itim at puti; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang partisipasyon ng lahat ng itim ay kailangan para sa tagumpay; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang mga Espanyol na hindi tutol sa nasabing pakikidigma ay hindi 
																							sasalingin; 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Ang mga pag-aaring pribado sa mga lugar na rural ay di nararapat na 
																							masira; at 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Ang rebolusyon ang bubuhay sa ekonomiya ng Cuba. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1895 ay bumalik sina Antonio Maceo, Maximo Gomez at Marti sa Cuba 
																							upang ilunsad na ang rebolusyon. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang magsimula ang digmaan noong unang bahagi ng 1895, bumilang ng 
																							80,000 ang puwersa ng mga Espanyol. 20,000 dito ang bahagi ng regular na&nbsp; puwersa samantalang ang 60,000 ay mga boluntaryong Espanyol at Cubano. Ang 
																							mga mayayamang nagmamay-ari ng lupa ay nagboluntaryo naman ng kanilang mga 
																							alipin.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pagdating ng Disyembre 98,412 ang ipinadalang regular na tropa at ang mga 
																							boluntaryo naman ay naging 63,000. Nang taong 1897, umabot na sa 240,000 ang 
																							regular at 60,000 ang di-regular na Espanyol sa isla. Sa usapin ng bilang, lamang na 
																							lamang ang puwersang Espanyol. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang naging problema ng mga rebelde ay ang lubhang kakulangan nila sa 
																							sandata at amyunisyon. Nang matapos ang Sampung Taong Digmaan, hindi na 
																							pinayagan na magkaroon ng armas ang mga pribadong mamamayan kaya't ang mga 
																							may armas lamang ay ang mga Espanyol at sundalong Espanyol.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil dito, walang 
																							nagawa ang mga rebelde kundi gumamit ng estilong gerilya. Ginamit ang kapaligiran, 
																							elemento ng gulat, mabibilis na kabayo, at maliliit na palakol.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Karamihan ng mga 
																							armas at amyunisyon na kanilang ginamit ay nakuha nila sa mga Espanyol sa 
																							kanilang mga pag-atake sa mga hukbo nito. May matatag na hukbong pandagat din 
																							ang Espanya noon kaya hindi rin makapagpasok ng mga armas ang mga rebelde. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula Hunyo 11, 1895 hanggang Nobyembre 30, 1897 ay may animnapung 
																							ekspedisyon para madalhan ang mga rebelde ng mga armas at amyunisyon Subalit 
																							isa lamang ang nagtagumpay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa unang pakikipaglaban niya sa puwersa ng mga Espanyol sa Dos Rios, si 
																							Marti ay sinawimpalad na napatay. Sinikap ng mga rebelde na bawiin ang kanyang 
																							bangkay subalit hindi sila nagtagumpay. Inilibing ng mga Espanyol si Marti. Ngunit sa 
																							halip na panghinaan ng loob ay lalo namang nag-alab ang damdamin ng mga Cubano 
																							upang ipaglaban ang kanilang kalayaan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang supilin ang pag-aalsa, si Heneral Martinez Campos (na kinilala sa 
																							pagkakasupil ng mga Espanyol sa naunang pag-aalsa ng mga Cubano) ay muling 
																							naatasang tapusin ang pag-aalsa. Subalit sa dami ng suportang nakuha ng mga 
																							rebelde, hindi na siya nagtagumpay. Dahil sa kahihiyan, napilitan siyang magbitiw sa 
																							kanyang tungkulin. Ang ipinalit sa kanya ay si Heneral Valeriano Weyler na kilala 
																							bilang The Butcher. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Disyembre 1896, si Antonio Maceo naman ang namatay sa 
																							pakikipaglaban. Subalit hindi naging dahilan ito para umatras o di kaya ay matalo ang 
																							mga mambies.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakialam ang Estados Unidos noong Enero 1898, at tuluyan itong sumali sa digmaan noong Abril 1898. Lubhang malaki na ang pinsala sa puwersa ng 
																							mga Espanyol at sigurado na sana ang panalo ng mga Cubano. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang taong ding ito ay nagdeklara ang Pilipinas ng kanyang kalayaan mula sa 
																							Espanya. Nakaamba din ang pag-aalsa ng mga taga-Puerto Rico. Dahil dito lubusang 
																							humina ang noon ay di na matatag na ekonomiya ng Espanya. 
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Tratado ng Paris</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Abril 25, 1898 ay nagdeklara ng digmaan ang Estados Unidos laban sa 
																							Espanya. Ibinintang nito sa Espanya ang paglubog ng USS Maine noong Pebrero ng 
																							taong ding iyon kahit walang sapat na ebidensya.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil lubha nang mahina ang 
																							Espanya, tinanggap na nito ang mga termino ng kapayapaan na inalok ng Estados 
																							Unidos at nakasaad sa Tratado ng Paris. Ayon dito, sasailalim sa kontrol ng Estados 
																							Unidos ang Cuba, Guam, Pilipinas, at Puerto Rico.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bagama't nasa kasunduan na 
																							ibibigay na ang kalayaan ng Cuba, ang bandila pa rin ng Estados Unidos ang 
																							iwinagayway sa Havana at hindi ang sa Cuba. Tumanggap ang Espanya ng 
																							dalawampung milyong dolyar sa kasunduang ito. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Salungat sa napagkasunduan, hindi nakamit ng Cuba ang kalayaan nito. Sa 
																							halip ang mga Amerikano ay nagtatag ng isang pamahaalaang militar sa Cuba.</font></td>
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
														Ang Estados Unidos at 
														Pilipinas</font></b></font><font face="Arial" style="font-size: 18pt">&nbsp;
														</font>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang si McKinley ay muling tumakbo bilang pangulo 
																							ng Estados Unidos, ang kanyang plataporma ay nagbigay 
																							diin sa 'responsibilidad na moral' ng Amerika na gawing 'sibilisado' ang mga mapapasailalim sa kanyang 'awtoridad'. Kasama ang iba pang mga sinakop, ang 
																							Pilipinas ay isa sa mga kinailangan nilang gawing 'sibilisado'. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga rebeldeng Pilipino na nakipaglaban sa 
																							Espanya ay napaniwala na kakampi nila ang Estados Unidos 
																							at naroroon ito upang tutulungang makamit ng mga Pilipino 
																							ang kalayaan nila. Subalit, gaya ng pangyayari sa Cuba, ninais ng Estados Unidos na 
																							maging kolonya ang Pilipinas.  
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos ang kasunduan sa Paris, iginiit ng Estados Unidos ang awtoridad nito 
																							sa Pilipinas. Ang pakiramdam ng mga Pilipino, sila ay dinaya at ipinagkanulo. Dahil 
																							dito, sila ay naglunsad ng panibagong pakikilaban sa bagong mananakop sa ilalim ni 
																							Heneral Emilio Aguinaldo  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kahit na maraming Amerikano mismo ang bumatikos sa balak na pag-angkin 
																							ng Estados Unidos sa Pilipinas, itinuloy pa rin nito ang pagsakop sa Pilipinas. Sagana 
																							kasi sa likas na yaman ang ating bansa. Maaari rin itong maging daanan patungo sa 
																							Tsina at bansang Hapon. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago matapos ang 1898, ipinadala ni Pangulong Emilio 
																							Aguinaldo si Felipe Agoncillo sa Paris upang makilahok sa mga talakayan ukol sa 
																							magiging katayuan ng Pilipinas sa Tratado o Kasunduan ng Paris.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi pinansin si Agoncillo bilang kinatawan ng Pilipinas. Gayunpaman, isinangguni niya kay 
																							Pangulong McKinley na gawing isang protectorate ang Pilipinas ng Estados Unidos. 
																							Subalit para sa mga Amerikano, ang Pilipinas ay isang kolonya. 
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-21 ng Disyembre, 1898, ipinahayag ni McKinley ang patakaran ng 
																							Estados Unidos sa Pilipinas sa 'asimilasyong batay sa kagandahang loob.' </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samakatuwid, maliwanag na gagawing kolonya ng pamahalaang Amerikano ang 
																							Pilipinas, kagaya ng ginawa nito sa Cuba. Dito natambad sa mata at isipan ng mga 
																							Pilipino ang tunay na layunin ng Estados Unidos.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font>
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