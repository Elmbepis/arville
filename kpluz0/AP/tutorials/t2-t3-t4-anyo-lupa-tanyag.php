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
<title>Mga Tanyag na Anyong Lupa sa Pilipinas - Araling Panlipunan sa KPluz.com</title>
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
										Mga Tanyag na Anyong</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Lupa sa Pilipinas</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa pagiging kapuluan ng bansa, ito ay binubuo ng 
																							maraming pulo. Sa mga pulo sa bansa makikita ang mga 
																							pangunahing anyong lupa. Kinabibilangan ito ng kapatagan, 
																							bundok, burol, talampas, at iba pa.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kapatagan </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kapatagan ay malawak na lupain na patag 
																							at mababa. Angkop ang kapatagan sa pagtatanim ng 
																							gulay, mais, at palay. Maraming tao ang naninirahan 
																							sa kapatagan. Isa sa mga kilalang kapatagan ng 
																							bansa ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Gitnang Kapatagan ng Luzon</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Bundok </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bundok ang pinakamataas na anyong lupa. Nabiyayaan 
																							ng maraming bundok ang Pilipinas. Makikita sa Ilomavis, 
																							Lungsod ng Kidapawan sa Hilagang Cotabato ang pinakamataas 
																							na bundok sa bansa - ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Apo</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bundok-apo.jpg" width="380" height="150"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bundok Apo</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamahabang hanay ng bundok sa Pilipinas ay ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Sierra Madre</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Matatagpuan ito sa Gitnang Luzon ngunit ang 
																							kahabaan nito ay umaabot hanggang sa Timog Luzon. Nasasakop 
																							nito ang mga lalawigan ng Cagayan, Isabela, Nueva Vizcaya, 
																							Nueva Ecija, Quirino, Aurora, at Quezon. Ang pinakamataas na 
																							tuktok na nararating sa Sierra Madre ay mga 2,000 metro mula 
																							sa pantay-dagat. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan 
																							din sa Gitnang 
																							Luzon ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok 
																							Arayat</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Pampanga, 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Caraballo</font><font face="Verdana" style="font-size: 13pt" color="#333333">, at 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Cordillera</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							May mga bundok din 
																							sa katimugang bahagi ng Bataan. Kabilang dito ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok 
																							Samat</font><font face="Verdana" style="font-size: 13pt" color="#333333">, </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Mariveles</font><font face="Verdana" style="font-size: 13pt" color="#333333">, at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Natib</font><font face="Verdana" style="font-size: 13pt" color="#333333">. </font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bundok-arayat.jpg" width="259" height="149"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bundok A</font><font face="Verdana" color="#800080">rayat</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan 
																							naman sa Nueva Vizcaya ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Pulag</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na pinakamataas 
																							sa Luzon o ikalawang pinakamataas sa bansa, sumusunod sa 
																							Bundok Apo. Makikita naman sa pulo ng Negros ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok 
																							Silay</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Mandalangan</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sa Mindanao naman naroroon 
																							ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bundok Diwata</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Burol </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang burol ay isang mataas na lupa ngunit mas mababa sa 
																							bundok. Pabilog ang hugis ng itaas nito. Madaling makapagpalago 
																							ng damo sa burol kaya 
																							mainam ditong mag-alaga ng 
																							hayop.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinakatanyag sa mga 
																							burol sa bansa ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Chocolate 
																							Hills</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na matatagpuan sa 
																							Carmen, Bohol. Bukod sa 
																							Bohol mayroon ding mga 
																							burol sa mga lalawigan ng 
																							Rizal, Batangas, Samar, 
																							Leyte, at sa Gitnang Luzon.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/chocolate-hills.jpg" width="246" height="156"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Chocolate Hills</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify">&nbsp;</p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Talampas </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang talampas o 'plateau' ay mataas na bahaging lupa na nagtataglay ng patag na 
																							ibabaw. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lungsod ng Baguio</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Benguet na matatagpuan 
																							sa gawing hilaga ng Luzon ang 
																							pinakatanyag na talampas sa 
																							bansa. Dinarayo ito ng mga 
																							turista lalo na sa panahon ng 
																							tag-araw. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Malawak din ang 
																							mga talampas sa Lanao at 
																							Bukidnon sa Mindanao.</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Bulkan 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang bulkan ay katulad ng bundok. Ang pagkakaiba lamang 
																							ay ang pagkakaroon nito ng bunganga sa tuktok nito. May mga panahong nagiging 
																							aktibo ang isang bulkan at ito ay pumuputok. Kumukulong 
																							putik, abo, lahar, at malalaking bato ang ibinubuga ng 
																							bulkan.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bulkang Mayon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> 
																							ang pinakatanyag sa 
																							mga bulkan sa 
																							Pilipinas. Ito ay may 
																							halos perpektong kono. 
																							Matatagpuan sa Albay 
																							sa rehiyon ng Bicol ang 
																							bulkang ito.  
																							</font>
																							<p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bulkang-mayon.jpg" width="350" height="178"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bulkang Mayon</font></p>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Matatagpuan 
																							naman sa Zambales 
																							ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Bulkang Pinatubo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na 
																							may taas na 1,790 metro. Itinuring itong patay na 
																							bulkan ngunit naging 
																							aktibo at pumutok nang napakalakas noong 
																							1991. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Taal, Batangas 
																							naman naroroon ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Bulkang Taal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> na 
																							napapaligiran ng isang 
																							lawa. Ang Bulkang Taal 
																							ang pinakamaliit na 
																							bulkan sa Pilipinas.</font><p style="margin-left:30px; margin-right:30px; margin-top:30px; margin-bottom:5px" align="justify"><img border="0" src="../modules/images/kalikasan/bulkang-taal.jpg" width="300" height="199"><p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify"><font face="Verdana" style="font-size: 12pt" color="#800080">Bulkang Taal</font></p>
																							<p style="margin-left: 30px; margin-right: 30px; margin-top: 5px; margin-bottom: 0" align="justify">&nbsp;</p>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Lambak </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lambak o 'valley' ay patag na lupa sa pagitan ng dalawang bundok. Ang 
																							</font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Lambak ng Cagayan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa Hilagang Luzon ay isang halimbawa 
																							nito. Ang lambak na ito ay 
																							binubuo ng mga lalawigan 
																							ng Cagayan, Isabela, Nueva 
																							Vizcaya, at Quirino. Ito ay 
																							nasa pagitan ng Bundok 
																							Sierra Madre sa baybay 
																							ng Karagatang Pasipiko 
																							at Bundok Cordillera sa 
																							kanluran. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinaguriang </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Palabigasan 
																							ng Mindanao'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lambak ng Cotabato</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lambak ng La 
																							Trinidad</font><font face="Verdana" style="font-size: 13pt" color="#333333"> naman sa Benguet ang tanyag na taniman ng gulay sa 
																							bansa. Mainam ang pagtatanim ng tubo at bulak sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Lambak ng 
																							Koronadal</font><font face="Verdana" style="font-size: 13pt" color="#333333"> dahil magaspang na pasigan ang lupa rito.</font></td>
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