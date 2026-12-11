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
<title>Ang Ikalawang Digmaang Pandaigdig - Araling Panlipunan sa KPluz.com</title>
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
										Ang Ikalawang</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Digmaang Pandaigdig</font></span></p>
										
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
														Mga Sanhi ng Ikalawang</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi pa man lubusang nakababangon sa mga pinsala ng digmaan ang mga bansa sa daigdig, muling umigting ang mga hidwaan sa pagitan ng mga bansa. Dala na rin ito ng nasimulang ambisyon ng mga makapangyarihang bansa na maipagpatuloy ang pananakop at pagpapalawak ng kanilang teritoryo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pangyayarig naganap at nagpasiklab ng ikalawang Digmaang Pandaigdig ay ang mga sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">1. Pag-agaw ng Japan sa Manchuria</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 1931, inagaw ng Japan ang lungsod ng Manchuria. Kinundena ng Liga ng mga Bansa ang Japan at sinabing ang ginawang ito ay paglusob. Kasunod ng pagkundena, itiniwalag sa Liga ng mga Bansa ang Japan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">2. Pag-alis ng Germany sa Liga ng mga Bansa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Germany naman ay tumiwalag sa Liga noong 1933 sapagka't ayon sa mga Aleman, ang pag-aalis at pagbabawal ng Liga sa pagsasandata ng Germany ay isang paraan ng pag-aalis ng karapatang mag-aarmas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matapos tumiwalag, pinasimulan ni Adolf Hitler, ang lider ng Nazi, ang muling pagtatatag ng sandatahang lakas ng bansa. Layon ni Hitler na labagin ang kasunduan sa Versailles na naglagay sa Germany sa kahiya-hiyang kondisyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang makabangon sa pagkagapi sa Unang Digmaang Pandaigdig, pinagbalakang mabuti ni Hitler ang mulng pananakop.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bilang sagot ng mga bansa sa paghahanda ng Germany, ang France ay nakipag-alyansa sa Rusya laban sa Germany.
																							Pinalilimitahan naman ng Inglatera ang bilang o laki ng puwersa ng Germany. Ngunit sa kabila nito'y nagpadala pa rin ng tropa sa SONA ang Germany.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">3. Pagsakop ng Italya sa Ethiopia</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa pamumuno ni Benito Mussolini, sinakop ng Italya ang Ethiopia noong 1935. Tuwirang nilabag ng Italya ang Kasunduan sa Liga (Covenant of the League).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">4. Digmaang Sibil sa Spain</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsimula ang digmaang sibil sa Spain noong 1936 sa pagitan ng dalawang panig: ang pasistang Nationalist Front at ang sosyalistang Popular Army. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nanalo ang mga Nasyonalista. Marami ang nadamay sa digmaang sibil ng Spain dahil sa pakikialam ng ibang bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt; text-decoration:underline" color="#990000">5. Pagsasanib ng Austria at Germany (Anschluss)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nais ng mga mamamayang Austriano na maisama ang kanilang bansa sa Germany. Ngunit ang pagsisikap na ito ay sinalungat ng mga bansang kasapi sa Allied Powers (Pransya, Gran Britanya at Estados Unidos). </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa kasunduan sa pagitan ng Italya at Germany na kinalabasan ng Rome -Berlin Axis noong 1936, ang pagtutol ni Mussolini sa nasabing unyon ng Austria at Germany ay nawalan ng bisa noong 1938.</font></td>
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
														Pagsiklab ng Ikalawang</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b></p>											</div>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagbabalik ni Hitler</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong tag-araw ng 1939, sinalakay ni Hitler at ng kanyang hukbo ang Austria at Czechoslovakia upang gawing teritoryo ang mga ito.Tinangka rin niyang kunin mula sa Poland ang Baltic Port at ang Polish Corridor.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tumanggi ang Poland kayat nagkakrisis. Unang araw ng Setyembre 1939 nang ang puwersa ng Nazismo sa lupa at himpapawid ay sumalakay sa Poland. Ipinaglaban ng magigiting na taga-Poland ang kanilang kalayaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang mabatid ito ng Britain at France, sila ay nagpahayag ng pakikidigma sa Germany. Noong ika-17 ng Setyembre, ang Russia na may lihim na kasunduan kay Hitler ay sumalakay rin sa Poland sa gawing Silangan.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Digmaan sa Europa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kanlurang Europe, ang mga hukbong Pranses at Ingles ang nag-abang sa likod ng Maginot Line. Hindi kaagad sumalakay dito ang mga Aleman pagkatapos nilang masakop ang Poland. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Abril 1940, ang Phony War ay biglang natapos sapagkat sinimulan ni Hitler ang kanyang 'blitzkrieg'. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'blitzkrieg'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'lightning war' ay isang taktikang militar kung saan biglaang sinusugod ang mga kalaban gamit ang mga tropang mabibilis gumalaw at mataas na konsentrasyon ng 'firepower'. Layunin nitong malito ang mga kalaban upang agad silang matalo o sumuko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga taga-Norway ay lumaban subalit madaling natalo samantalang ang mga taga-Denmark ay hindi lumaban. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-10 ng Mayo 1940, biglang sinalakay ng mga Nazi ang neutral na mga bansa ng Belhika, Holland at Luxembourg. Binomba ng mga eroplanong Aleman ang mga bansang ito na kung tawagin ay Low Countries at sinira ang mga paliparan, pahatiran, at tulay.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umurong sa tabing-dagat ng Dunkirk ang Hukbong Pranses. Sa ganitong gipit na kalagayan, ipinasya ng Punong Ministro ng Inglatera na si Winston Churchill na umurong na ang hukbo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kagitingang ipinamalas ng mga sundalo laban sa mga Aleman ay itinuring na Epiko ng Dunkirk.
																							Samantala, ang France na umasa sa Maginot Line bilang kanilang tanggulan
																							ay nabigla nang dumating na lamang sa pintuan ng Paris ang mga Aleman noong ika-10 ng Hunyo, 1940. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bumagsak ang Paris at ang pamahalaan ay inilipat sa Bordeaux.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Estados Unidos at ang Digmaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagkapanalo ng Nazi sa Europe ay nagdulot ng pangamba sa mga Amerikano. Nabahala sila sa kaligtasan ng Inglatera pati na ng layuning demokrasya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinagtibay ng Kongreso ang batas na 'Lend Lease' na nagsabing ang Estados Unidos ay magbibigay ng kagamitang pandigma sa lahat ng lalaban sa mga kasapi ng Axis Powers. Naging miyembro ng puwersang Alyado ang Estados Unidos noong 1941.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong Agosto 1941, sa may baybayin ng Newfoundland ay nagpulong sina Pangulong Roosevelt ng America at Winston Churchill, punong ministro ng Inglatera. Doon, isinagawa nila ang isang kasunduan na kilala sa tawag na Atlantic Charter. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinitiyak ng kasunduan na 'pagkatapos wasakin ang tiraniya ng Nazi, lahat ng mga bansa ay mabubuhay sa kapayapaan, malaya sa takot, at di na muling gagamit ng puwersa.'</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Digmaan sa Pasipiko</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, habang namiminsala ang Hukbong Nazi sa Europa, ay naghahanda naman ang Hukbong Hapon sa pagsalakay sa Pasipiko. Upang ito ay masugpo, pinatigil ng Estados Unidos ang pagpapadala ng langis sa Japan mula Estados Unidos.<br>
																							<br>
																							Noong ika-7 ng Disyembre 1941, biglang sinalakay ng Japan ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pearl Harbor</font><font face="Verdana" style="font-size: 13pt" color="#333333">, isa sa mga himpilan ng hukbong dagat ng Estados Unidos sa Hawaii. Ang pataksil na pagsalakay na ito sa Amerika ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Day of Infamy'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagpahayag ng pakikipagdigma sa Japan ang Estados Unidos at Britanya. Ang Germany at Italy ay pumanig sa Japan at nagpahayag din ng pakikipagdigma laban sa Estados Unidos noong ika-11 ng Disyembre, 1941. Samantala, nakapaghanda ang Austria at nabigo ang Japan na masakop ito.<br>
																							<br>
																							Kasabay ng pananalakay sa Pilipinas ang pagsalakay at pagsakop ng mga Hapones sa Thailand, British Malaya, Hongkong, Guam, at Wake Islands. Narating ng Hapon ang tugatog ng tagumpay sa pananakop sa Pasipiko nong 1942 at nagtatag sila ng Greater East Asia Co-Prosperity Sphere.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Unti-unti namang nakabangon ang Estados Unidos mula sa pagkatalo sa Pearl Harbor at sa Pilipinas. Gumawa agad ang mga Amerikano ng mga kagamitang pandigma bilang kapalit sa mga nawasak ng Hapon. Tinipon nila ang mga puwersang Alyado na pinamumunuan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Heneral Douglas MacArthur</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na nakatakas mula sa Corregidor. Nangako sa MacArtur sa mga Pilipinong babalik siya gamit ang mga katagang &quot;I shall return.&quot;</font></td>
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
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Pagwawakas ng Ikalawang</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b></p>											</div>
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
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Tagumpay ng mga Alyadong Bansa</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">sa Europe at Hilagang Africa</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 1943 nang magsimulang magbago ang ihip ng digmaan para sa Alyadong Bansa. Noong ika-6 ng Hunyo 1944, ang mga hukbong Alyado ay lumapag at dumaong sa Normandy sa Pransiya upang palayain ang Kanlurang Europa mula sa mga Nazi.&nbsp; Ang araw na ito ay tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'D-day'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Umabot ng Agosto, 1944 ang labanan sa Normandy bago natalo ng 'Allied Powers' ang mga Nazi.&nbsp; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, sa Silangang Europe naman ay nilumpo ng mga Ruso ang mga hukbong Nazi at nasakop ang Berlin. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagsimula sa pagkakapanalo ng Allied Powers sa Hilagang Africa noong ika-13 ng Mayo, 1945, na sinundan ng pagkabihag sa Sicily noong ika-11 ng Hunyo, at ang pagsuko ng Italya noong ika-3 ng Setyembre.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Habang nilalabanan ni Heneral Montgomery ang mga Nazi sa Egypt, sinalakay naman ng mga puwersang Anglo-Amerikano sa pamumuno ni Heneral Dwight Eisenhower ang Morocco at Algeria. Pagkaraan ng matinding labanan noong ika-13 ng Mayo, ang Hilagang Africa ay napasakamay ng mga Alyadong Bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Hilagang Africa at Sicily, ang pagkatalo ng mga hukbong Italyano ay nauwi sa pagbagsak ni Mussolini. Napaalis siya ni Pietro Badoglio. Si Mussolini ay nakatakas mula sa bilangguan at nagtungo sa hilagang Italya. Nagtatag siya ng bagong pamahalaang Fascista, ngunit di ito tinangkilik ng mga tao. Doon siya nahuli at pinatay kasama ng kanyang kinakasamang babae na si Clara Peracci noong ika-2 ng Abril, 1945.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-2 ng Mayo, nabihag ng mga Ruso ang Berlin. Noong ika-7 ng Mayo, tinanggap ang walang pasubaling tadhana ng pagsuko ng mga Aleman sa Rheims at nang sumunod na araw sa Berlin, sa wakas ay sumapit din ang tinatawag na V-E Day (Victory in Europe).</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pagbagsak ng Germany</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-6 ng Hunyo, 1944 (D-DAY), lumapag sa Normandy, Pransya ang pwersa ni Heneral Eisenhower. Pagkaraan ng ilang linggong paglalaban, natalo nila ang mga Nazi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Setyembre 1944 nang palayain ng mga Alyado ang Belhika. Nakipagsapalaran si Hitler at sinalakay ang mga alyado na malapit sa Luxembourg noong ika-6 ng Disyembre. Tinawag na Battle of the Bulge ang labanang ito kung saan natalo ang mga Nazi.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa huling araw ng Abril 1945, bumagsak ang Germany dahil sa pag-atake ng mga Alyado sa kanluran at ng mga Ruso sa Silangan. Napagtanto ni Hitler mula sa pinagtataguan ang kanyang kakampi at noong umaga ng ika-30 ng Abril, hinirang niya si Admiral Karl Doenitz bilang kahalili. Noong hapon ding iyon, siya at ang kanyang kinakasamang babaeng si Eva Brawn, ay nagpakamatay.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Tagumpay sa Pasipiko</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ika-20 ng Oktubre, 1944 nang bumalik sa Leyte si Heneral Douglas MacArthur sa gitna ng pagbubunyi ng mga Pilipino. Pagkatapos ng mahigit sa ilang buwang pakikipaglaban ng mga Pilipino sa Hapones, idineklara ni Heneral McArthur ang kalayaan ng Pilipinas mula sa mga Hapon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-6 ng Agosto, 1945, ang unang bomba atomika ay ibinagsak sa Hiroshima. Sinalakay naman ng Russia ang Manchuria, Korea at Timog Sakhalin. Noong ika-9 ng Agosto, muling nagbagsak ng bomba atomika sa Nagasaki ang mga Amerikano. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagimbal ang Hapon, kaya tinanggap nito ang ultimatum ng mga Alyado noong ika-15 ng Agosto at pagkatapos ay tuluyan nang sumuko.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong huling araw ng Agosto nang lumapag sa bansang Hapon si Heneral MacArthur bilang SCAP o Supreme Commander of the Allied Powers. Noong ika- 2 ng Setyembre, 1945, nilagdaan ng bansang Hapon ang mga tadhana ng pagsuko sa sasakyang US Missouri sa Tokyo Bay.</font></td>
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
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Mga Bunga ng Ikalawang</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Digmaang Pandaigdig</font></b></p>											</div>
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang Ikalawang Digmaang Pandaigdig ay nagdulot ng mga malalaking pagbabago sa daigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Malaking ang bilang ng mga namatay at nasirang ari-arian. Tinatayang halos
																							60 bansa ang naapektuhan ng digmaan at higit na mas marami ang namatay
																							kaysa Unang Digmaang Pandaigdig.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Natigil ang pagsulong ng ekonomiyang pandaigdig dahil sa pagkawasak ng
																							agrikultura, industriya, transportasyon at pananalapi ng maraming bansa.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Bumagsak ang pamahalaang totalitaryang Nazi ni Hitler, Fascismo ni
																							Mussolini, at Imperyong Hapon ni Hirohito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4. Napagtibay ang simulaing command responsibility para sa pagkakasalang
																							nagawa ng mga opisyal ng bayan at mga pinunong militar.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">5. Naging daan ito ng pagsilang ng malalayang bansa - ang Silangan
																							Germany, Kanlurang Germany, Nasyonalistang Tsina, Pulahang Tsina,
																							Pilipinas, Indonesia, Malaysia, Ceylon, India, Pakistan, Israel, Iran, Iraq at iba
																							pa.</font></td>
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