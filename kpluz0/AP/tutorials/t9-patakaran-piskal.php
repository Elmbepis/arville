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
<title>Patakarang Piskal ng Bansa - Araling Panlipunan sa KPluz.com</title>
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
										Patakarang Piskal ng Bansa</font></span></p>
										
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Konsepto ng</b></font><b><font face="Arial" color="#800080" style="font-size: 18pt"> 
														Patakarang Piskal</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa aklat nina Case, Fair, at Oster (2012), ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">patakarang piskal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tumutukoy sa 'behavior' ng pamahalaan patungkol sa paggasta at pagbubuwis ng pamahalaan. Sa madaling salita, ito ay tungkol sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">polisiya sa pagbabadyet</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito rin ang isinasaad sa aklat nina Balitao et. al (2014), na nagsabing ang patakarang ito ay &quot;tumutukoy sa paggamit ng pamahalaan sa pagbubuwis at paggasta upang mabago ang galaw ng ekonomiya&quot;. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon kay John Maynard Keynes (1935), ang pamahalaan ay may malaking papel na ginagampanan upang mapanatili ang kaayusan ng ekonomiya. Simula pa noong Great Depression, nabuo ang paniniwalang ang pamahalaan ay may kakayahan na mapanatiling ligtas ang ekonomiya tulad ng banta ng kawalan ng trabaho. Kaya ang interbensiyon ng pamahalaan, sa isang banda, ay may malaking kontribusyon upang masiguro ang pagsasaayos ng isang ekonomiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paggasta ng pamahalaan ayon kay Keynes, halimbawa, ay makapagpapasigla ng ekonomiya sa pamamagitan ng paggamit ng lahat ng resources ayon sa pinakamataas na matatamo mula sa mga ito na makapagdudulot ng full employment. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang banda, ang pakikialam ng pamahalaan sa pamamagitan ng mga polisiya sa paggasta at pagbubuwis ay makapagpapababa o makapagpapataas naman ng kabuuang output higit sa panahon ng recession o depression.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May dalawang paraan ang ginagamit ng pamahalaan sa ilalim ng patakarang piskal upang mapangasiwaan ang paggamit ng pondo nito bilang pangangalaga sa ekonomiya ng bansa - ang 'expansionary fiscal policy' at 'contractionary fiscal policy'.</font></td>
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
														<font color="#800080" face="Arial" style="font-size: 18pt">
														<b>Mga Uri ng</b></font><b><font face="Arial" color="#800080" style="font-size: 18pt"> 
														Patakarang Piskal</font></b><font face="Arial" style="font-size: 18pt">&nbsp;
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
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Expansionary Fiscal Policy </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang expansionary fiscal policy ay isinasagawa ng pamahalaan upang mapasigla ang matamlay na ekonomiya ng bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinapakita sa kondisyong ito na ang kabuuang output ay mababa ng higit sa inaasahan dahil hindi nagagamit ang lahat ng resources. Karaniwan ding mababa ang pangkalahatang demand ng sambahayan at walang insentibo sa mga mamumuhunan na gumawa o magdagdag pa ng produksiyon. Magdudulot ang ganitong sitwasyon ng mataas na kawalan ng trabaho at mababang buwis para sa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Upang matugunan ang ganitong sitwasyon, ang pamahalaan ay karaniwang nagpapatupad ng mga desisyon upang mapasigla ang matamlay na ekonomiya. Karaniwang isinasagawa ito sa pamamagitan ng paggasta sa mga proyektong pampamahalaan o pagpapababa sa buwis lalo sa panahong ang pribadong sektor ay mahina o may bantang hihina ang paggasta. Dahil dito, ang mamamayan ay nagkakaroon ng maraming trabaho at mangangahulugan ng mas malaking kita. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa bahagi ng bahaykalakal, lumalaki rin ang kanilang kita. Sa pagdagdag ng kita, nagkakaroon ng panggastos ang mamamayan at ang bahay-kalakal na makapagpapasigla sa ekonomiya. Sa bawat gastos ng pamahalaan, nagdudulot ito ng mas malaking paggasta sa buong ekonomiya kung kaya’t maaasahan ang mas malaking kabuuang kita para sa bansa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ganito rin ang epektong pagbaba ng buwis. Higit na magiging malaki ang panggastos ng mga sambahayan dahil sa nadagdag na kita mula sa bumabang buwis kaya asahang tataas ang kabuuang demand sa pagkonsumo.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Contractionary Fiscal Policy</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paraang ito naman ay ipinatutupad ng pamahalaan kung nasa bingit ng pagtaas ang pangkalahatang presyo sa ekonomiya. Karaniwang nagaganap ito kapag lubhang masigla ang ekonomiya na maaaring magdulot ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">'overheated economy'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na mayroong mataas na pangkalahatang 'output' at 'employment'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang ganitong kondisyon ay hihila pataas sa pangkalahatang demand sa sambahayan at insentibo naman sa mamumuhunan na patuloy na magdagdag ng produksiyon. Magdudulot ang sitwasyon na ito ng pagtaas sa presyo ng mga bilihin o implasyon. Sa ganitong pagkakataon, ang pamahalaan ay maaaring magbawas ng mga gastusin nito upang mahila pababa ang kabuuang demand. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Inaasahang sa pagbagsak ng demand, hihina ang produksiyon dahil mawawalan ng insentibo ang bahay kalakal na gumawa ng maraming produkto. Magdudulot ito ng pagbagal ng ekonomiya, liliit ang pangkalahatang kita na pipigil sa pagtaas ng presyo ng mga bilihin at makokontrol ang implasyon.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ganito rin ang sitwasyon na maaaring mangyari kapag nagtaas ang pamahalaan ng buwis. Mapipilitan ang mga manggagawa na magbawas ng kanilang gastusin sa pagkonsumo dahil bahagi ng kanilang kita ay mapupunta sa buwis na kukunin ng pamahalaan na makaaapekto sa kabuuang demand sa pamilihan. Ito ang dalawang paraan sa ilalim ng patakarang piskal ng pamahalaan upang maibalik sa normal na direksiyon ang ekonomiya.</font></td>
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
														Pambansang Badyet at</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Paggasta ng Pamahalaan</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Ang Pambansang Badyet</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">pambansang badyet</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang kabuuang planong maaaring pagkagastusan ng pamahalaan sa loob ng isang taon. Ito rin ang nagpapakita kung magkano ang inilalaang pondo ng pamahalaan sa bawat sektor ng ekonomiya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung ang revenue o kita ng pamahalaan ay pantay sa gastusin nito sa isang taon, masasabing balanse ang badyet. Ibig sabihin, ang salaping pumapasok sa kaban ng bayan ay kaparehong halaga ng ginastos ng pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, nagkakaroon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">depisit sa badyet</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'budget deficit'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kapag mas malaki ang paggasta ng pamahalaan kaysa sa pondo nito. Nangangahulugan na mas malaking halaga ng salapi ang lumalabas kaysa pumapasok sa kaban ng bayan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kung mas maliit naman ang paggasta kaysa sa pondo ng pamahalaan, nagkakaroon ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">surplus sa badyet</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'budget surplus'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Nangangahulugan ito na mas malaking halaga ng salapi ang pumapasok sa kaban ng bayan kaysa sa lumalabas.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang badyet ng bansa ay inihahanda ayon sa mga prayoridad ng pamahalaan. Ang pagbibigay ng serbisyo ang pangunahing pinaglalaanan ng pamahalaan ng pondo tulad ng edukasyon, pangkalusugan, social welfare, at iba pa. ang pagbabadyet ay maaaring ayon sa sumusunod:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- badyet ayon sa sektor<br>
																							- badyet ayon sa expense class<br>
																							- badyet ayon sa mga rehiyon<br>
																							- badyet ayon sa iba’t ibang kagawaran ng pamahalaan at special purpose fund</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Paggasta ng Pamahalaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi maisasakatuparan ng pamahalaan ang napakarami nitong tungkulin kung walang perang gagastusin. Upang lubos na maipagkaloob ng pamahalaan ang mga programa at proyektong makatutulong sa lahat, kinakailangang maayos na maipamahagi ang perang gagastusin sa mahahalagang aspekto ng pamamahala.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'expenditure program' </font><font face="Verdana" style="font-size: 13pt" color="#333333">ay tumutukoy sa ceiling o pinakamataas na gastusing nararapat upang matugunan ang mga pananagutan o obligasyon ng pamamahala sa loob ng isang taon. Ang nasabing ceiling ay suportado ng mga tinatayang pinagkukunang pinansiyal. Nahahati ito sa tatlo:</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">1. Current Operating Expenditures</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang nakalaang halaga para sa pagbili ng mga produkto at serbisyo upang maayos na maisagawa ang mga gawaing pampamahalaan sa loob ng isang taon. Kabilang dito ang Personal Services at ang Maintenance and Other Operating Expenses (MOOE).</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">2. Capital Outlays</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang panustos para sa pagbili ng mga produkto at serbisyo kung saan ang kapakinabangang makukuha mula rito ay maaaring magamit sa loob ng maraming taon at maaaring makadagdag sa mga asset ng gobyerno. Kabilang dito ang mga pamumuhunan sa capital stock ng mga GOCCs at mga subsidiyaryo nito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">3. Net Lending</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ito ang paunang bayad ng gobyerno para sa mga utang nito. Kabilang dito ang mga utang na nalikom mula sa mga programang kaugnay ng mga korporasyong pagmamay- ari ng gobyerno.</font></td>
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
																							<p style="margin-left:30px; margin-right:30px; margin-top:20px; margin-bottom:0" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Mga Pinagmumulan ng Kita</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">ng Pamahalaan</font><p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pamahalaan ay nangangailangan ng salapi upang maisakatuparan ang napakarami nitong gawain. Ang pamahalaan ay nakalilikom ng salapi sa pamamagitan ng buwis at iba pang pinagkukunan nito tulad ng kita mula sa interes ng salaping nakadeposito sa Bangko Sentral ng Pilipinas, mga kaloob at tulong mula sa mga dayuhang gobyerno at mga pribadong institusyon, at mga kinita mula sa pagbebenta ng ari-arian ng pamahalaan at mga kompanyang pag-aari at kontrolado ng pamahalaan.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang tinatanggap na kita ng pamahalaan ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'revenue'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Kung walang pondo ang pamahalaan, hindi ito makapagbibigay ng produkto at serbisyong kinakailangan ng taumbayan. Kabilang sa mga serbisyong ipinagkakaloob ng pamahalaan ang pagpapagawa ng mga imprastruktura, libreng edukasyon, pagpapanatili ng kapayapaan at kaayusan, at pagtulong sa mga mahihirap na mamamayan. Kaya mahalaga para sa pamahalaan na makalikom ng pondo upang makatugon sa mga pangangailangan nito at ng mamamayan.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Humigit-kumulang 81% ng kabuuang kita ng pamahalaan ay mula sa buwis na personal na kita at kitang pangnegosyo, pag-aari, sa mga produkto at serbisyo (VAT), sa mga pandaigdigang produkto at serbisyo (taripa) at iba pang buwis.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Samantala, 19% ay nagmumula sa kita ng pamahalaan mula sa mga korporasyong pag-aari o kontrolado ng pamahalaan, sa pagbibigay ng mga lisensya at sertipiko, at sa interes sa pagpapautang.<br>
																							<br>
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">buwis</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinakamalaking pinagkukunan ng pondo ng pamahalaan, ay tumutukoy sa sapilitang kontribusyon na kinokolekta mula sa mamamayan. Ito ay isang paraan upang makalikom ng salapi ang pamahalaan na gagamitin nito sa pagpapalakad ng mga gawaing pampamahalaan. Kung walang pagbubuwis, mahihirapan ang pamahalaan na ipatupad ang layunin tulad ng distribusyon ng kita, pagpapatatag ng ekonomiya, at pagsusulong ng pag-unlad ng ekonomiya.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp; </font></td>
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