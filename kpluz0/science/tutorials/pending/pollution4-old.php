<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['SPCardID_my_site']) and isset($_COOKIE['SPCardKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['SPCardID_my_site']; 
	$pass = $_COOKIE['SPCardKey_my_site'];
	$validpass0 = ord(substr($username,0,1))*ord(substr($username,2,1))*1216+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+12345678;
	$validpass1 = ord(substr($username,0,1))*ord(substr($username,2,1))*89+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+11234567;
	$validpass2 = ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+13456789;
	$validpass3 = ord(substr($username,0,1))*ord(substr($username,2,1))*1113+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+14567890;
	$validpass4 = ord(substr($username,0,1))*ord(substr($username,2,1))*825+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+15678901;
	$validpass5 = ord(substr($username,0,1))*ord(substr($username,2,1))*115+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+16789012;
	$validpass6 = ord(substr($username,0,1))*ord(substr($username,2,1))*712+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+17890123;
	$validpass7 = ord(substr($username,0,1))*ord(substr($username,2,1))*1216+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+18901234;
	$validpass8 = ord(substr($username,0,1))*ord(substr($username,2,1))*89+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+19012345;
	$validpass9 = ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+10123456;
	$validpass10 = ord(substr($username,0,1))*ord(substr($username,2,1))*1113+ord(substr($username,1,1))*ord(substr($username,3,1))*765+substr($username,4,1)*substr($username,4,1)*345+substr($username,4,1)*substr($username,5,1)*567+substr($username,6,1)*substr($username,6,1)*789+substr($username,7,1)*substr($username,7,1)*543+21234567;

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
	if ($pass != $validpass0 and $pass != $validpass1 and $pass != $validpass2 and $pass != $validpass3 and $pass != $validpass4 and $pass != $validpass5 
		and $pass != $validpass6 and $pass != $validpass7 and $pass != $validpass8 and $pass != $validpass9 and $pass != $validpass10) 
	{
	header("Location: /logout.php"); 
	}
}
//if there is no cookie, require a log-in
else
	{
	header("Location: /login.php"); 
	}
session_start();
if ($_SESSION['level']=="")
{$_SESSION['level']="Easy";}

?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Pollution - Tutorials - SciencePluz.com</title>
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

<body bgcolor="#333333" background="../bg-home.jpg" onload="FP_preloadImgs(/*url*/'button5.jpg',/*url*/'button6.jpg',/*url*/'../../images/lessons-12-bottomd.jpg',/*url*/'images/backb.jpg',/*url*/'../images/3c.jpg',/*url*/'../images/3b.jpg',/*url*/'../images/4c.jpg',/*url*/'../images/4b.jpg',/*url*/'../images/5c.jpg',/*url*/'../images/5b.jpg',/*url*/'../images/6c.jpg',/*url*/'../images/6b.jpg',/*url*/'../images/inner-logout-2c.jpg',/*url*/'../images/inner-logout-2b.jpg')">

<div align="center">
	<div align="center">
		<table border="0" width="800" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table114">
					<tr>
						<td width="263" valign="top">
						<img border="0" src="../images/1.jpg"></td>
						<td>
						<img border="0" src="../images/2.jpg"><table border="0" width="100%" cellspacing="0" cellpadding="0" id="table115">
									<tr>
										<td width="145">
										<a href="../home.php">
										<img border="0" id="img1" src="../images/3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../images/3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../images/3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../images/3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../images/3b.jpg')"></a></td>
										<td width="140">
										<a href="../what-is-sciencepluz.php">
										<img border="0" id="img2" src="../images/4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../images/4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../images/4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../images/4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../images/4b.jpg')"></a></td>
										<td width="139">
										<a href="../join-sciencepluz.php">
										<img border="0" id="img3" src="../images/5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../images/5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../images/5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../images/5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../images/5b.jpg')"></a></td>
										<td>
										<a href="../contact.php">
										<img border="0" id="img4" src="../images/6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../images/6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../images/6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../images/6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../images/6b.jpg')"></a></td>
									</tr>
								</table>
						</td>
					</tr>
				</table>
				</td>
			</tr>
			<tr>
				<td valign="top">
			<img border="0" src="../images/7.jpg" width="800" height="16"></td>
			</tr>
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table116">
					<tr>
						<td width="264" valign="top" background="../images/inner-left-spacer.jpg">
			<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table117">
				<tr>
					<td>
					<img border="0" src="../images/inner-left-top-2.jpg" width="264" height="47"></td>
				</tr>
				<tr>
					<td>
					<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table118">
						<tr>
							<td width="67">
							<img border="0" src="../images/inner-logout-left-2.jpg" width="67" height="40"></td>
							<td width="143">
							<a href="../logout.php">
							<img border="0" id="img5" src="../images/inner-logout-2a.jpg" height="40" width="143" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../images/inner-logout-2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../images/inner-logout-2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../images/inner-logout-2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../images/inner-logout-2b.jpg')" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></td>
							<td>
							<img border="0" src="../images/inner-logout-right-2.jpg" width="54" height="40"></td>
						</tr>
					</table>
					</td>
				</tr>
				<tr>
					<td background="../images/inner-logout-bottom-2.jpg" height="83">
					&nbsp;</td>
				</tr>
				</table>
						</td>
						<td valign="top" background="../images/inner-right-spacer.jpg">
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table119">
				<tr>
									<?php
				if ($grd<=6){
					echo "<td background='../images/inner-main.jpg' height='170'>";
					echo "&nbsp;</td>";
					}
				else{
					echo "<td background='../images/high-header.jpg' height='170'>";
					echo "&nbsp;</td>";
					}
				?>

				</tr>
				</table>
						</td>
					</tr>
				</table>
				</td>
			</tr>
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table32">
					<tr>
						<td>
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table51">
							<tr>
								<td height="82" valign="bottom">
								<img border="0" src="../images/lessons-12-top.jpg"></td>
							</tr>
							<tr>
								<td  valign="top" background="../images/lessons-12-content.jpg">
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:120px; margin-right:100px" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Comic Sans MS" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Comic Sans MS" color="#990000" style="font-size: 18pt">
								What is pollution</font><font face="Comic Sans MS" size="5" color="#990000">?</font></span></td>
												</tr>
												<tr>
													<td >
<font face="Comic Sans MS" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											Pollution</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											means making our surroundings dirty.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											If a bus or car gives off a lot of 
											black smoke as it runs, it is 
											polluting the air that we breathe.&nbsp; 
											When a man throws an empty bottle 
											into a river, he is polluting that 
											river.&nbsp; When people leave their 
											trash on the ground after a picnic, 
											they are polluting that piece of 
											land. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Pollution happens in many ways.&nbsp; 
											It happens all the time.&nbsp; We 
											must all try to stop pollution.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Pollution is bad because dirty 
											surroundings can make people sick.&nbsp; 
											In fact, pollution can also make 
											plants and animals sick.&nbsp; In 
											some cases, pollution becomes so bad 
											that plants and animals start dying 
											because of it.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											For example, fishes living in a 
											river that is polluted by poisonous 
											wastes can die at once.&nbsp; The 
											poison in the river will have no 
											other place to go, so no fish can 
											live in that river for a long time.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="513" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/pollution1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Making our surroundings 
														dirty is called 
														'pollution'.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Before we continue learning about 
											pollution, let us first learn two 
											long words: 'environment' and 
											'contaminate'.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'Environment'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											means surroundings.&nbsp; Your 
											environment includes the places 
											where you go.&nbsp; Your home, 
											school, and neighborhood are all 
											part of your environment.&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Sometimes, 'environment' may also 
											mean everything on Earth. When 
											somebody says that we must take care 
											of the environment, he means that we 
											must take care of the land, bodies 
											of water, and air here on Earth.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											To </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'contaminate'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											something means to make it dirty or 
											impure.&nbsp; If you put a harmful 
											substance into something, you are 
											contaminating it.&nbsp; 
											Contaminating our environment means 
											the same as polluting it.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="224" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<p style="margin-top: 0; margin-bottom: 0">
													<font face="Comic Sans MS" style="font-size: 13pt">
													<img border="0" src="../images/note-top2.jpg" width="224" height="37"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle2.jpg" width="370">
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Types of Pollution</font></span></td>
												</tr>
												<tr>
													<td >
<p style="margin-top: 0; margin-bottom: 0">
<font face="Comic Sans MS" style="font-size: 13pt">
<img border="0" src="../images/note-bottom2.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											There are four common types of 
											pollution: land pollution, water 
											pollution, air pollution, and noise 
											pollution.&nbsp; Let's learn what 
											each of them means.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Land Pollution</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Land pollution means making land 
											dirty.&nbsp; It is the contamination 
											of any part of land.&nbsp; </font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Examples of causes of land pollution 
											are:</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) improper mining activities, which 
											leave toxic chemicals behind</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											2) deforestation and erosion of land</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											3) overcrowded landfills</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											1. Deforestation and soil erosion: 
											Deforestation carried out to create 
											dry lands is one of the major 
											concerns. Land that is once 
											converted into a dry or barren land, 
											can never be made fertile again, 
											whatever the magnitude of measures 
											to redeem it are. Land conversion, 
											meaning the alteration or 
											modification of the original 
											properties of the land to make it 
											use-worthy for a specific purpose is 
											another major cause. This hampers 
											the land immensely. Also there is a 
											constant waste of land. Unused 
											available land over the years turns 
											barren; this land then cannot be 
											used. So in search of more land, 
											potent land is hunted and its 
											indigenous state is compromised 
											with.<br>
											<br>
											2. Agricultural activities: With 
											growing human population, demand for 
											food has increased considerably. 
											Farmers often use highly toxic 
											fertilizers and pesticides to get 
											rid off insects, fungi and bacteria 
											from their crops. However with the 
											overuse of these chemicals, they 
											result in contamination and 
											poisoning of soil.<br>
											<br>
											3. Mining activities: During 
											extraction and mining activities, 
											several land spaces are created 
											beneath the surface. We constant 
											hear about land caving in; this is 
											nothing but nature’s way of filling 
											the spaces left out after mining or 
											extraction activity.<br>
											<br>
											4. Overcrowded landfills: Each 
											household produces tonnes of garbage 
											each year. Garbage like aluminum, 
											plastic, paper, cloth, wood is 
											collected and sent to the local 
											recycling unit. Items that can not 
											be recycled become a part of the 
											landfills that hampers the beauty of 
											the city and cause land pollution.<br>
											<br>
											5. Industrialization: Due to 
											increase in demand for food, shelter 
											and house, more goods are produced. 
											This resulted in creation of more 
											waste that needs to be disposed of. 
											To meet the demand of the growing 
											population, more industries were 
											developed which led to 
											deforestation. Research and 
											development paved the way for modern 
											fertilizers and chemicals that were 
											highly toxic and led to soil 
											contamination.<br>
&nbsp;</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											There are many causes of land 
											pollution. The main cause of land 
											pollution are landfills. Landfills 
											are full of garbage. As we all know, 
											garbage is a big effect on land 
											pollution. Imagine a giant hill of 
											garbage. How much land pollution 
											would that cause? A LOT OF LAND 
											POLLUTION!<br>
											Some other causes of land pollution 
											are runoff oil, petroleum leaks, 
											acid rain, sewage discharged into 
											rivers, and excess application of 
											pesticides and deforestation.<br>
											Another cause of land pollution is 
											cutting down trees. Trees have not 
											only oxygen, but they also contain 
											fertile soil. When people cut down 
											trees, they remove this soil. 
											Without this soil the Earth can't 
											grow.<br>
											Land pollution can be very harmful 
											to your body. Land pollution can 
											cause various kinds of cancers, 
											respiratory problems, birth defects, 
											and skin problems.<br>
											Another cause of land pollution is 
											mining. When people mine, they pick 
											or drill holes into the Earth. When 
											people do this, they are wearing 
											away the Earth little by little.<br>
											Land pollution is not always caused 
											by manmade things. For example, when 
											volcanoes erupt, sulfric acid is 
											poured out into the atmosphere. This 
											causes acid rain. When it rains, 
											this acid gets into the droplets, 
											hits the ground, and effects the 
											soil. When the soil gets affected by 
											this acid, it doesn't let plants and 
											trees grow.<br>
											When people throw their garbage on 
											the ground, it seeps in and causes 
											soil erosion. Soil erosion effects 
											the Earth and doesn't let it grow. 
											Land pollution is terrible.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Water Pollution</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Water pollution means making bodies 
											of water dirty.&nbsp; It is the 
											contamination of any body of water.&nbsp; </font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											<br>
											<span style="background-color: #FFFF99">
											All that dirty water from our house 
											drains through the pipes into river, 
											oceans dirtying the water. Can you 
											imagine all those chemicals from 
											factories draining into the river? 
											And that is the water that you 
											drink. Think about all the diseases 
											that you can get from drinking such 
											water.<br>
											&nbsp;</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Examples of causes of water pollution 
											are:</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) burning</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<ul>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												throwing of garbage into the 
												body of water</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												oil spill</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												dynamite fishing</font></span></li>
											</ul>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<span style="background-color: #FFFF99">
											The effects of soil erosion go 
											beyond the loss of fertile land. It 
											has led to increased pollution and 
											sedimentation in streams and rivers, 
											clogging these waterways and causing 
											declines in fish and other species. 
											And degraded lands are also often 
											less able to hold onto water, which 
											can worsen flooding. Sustainable 
											land use can help to reduce the 
											impacts of agriculture and 
											livestock, preventing soil 
											degradation and erosion and the loss 
											of valuable land to desertification.</span></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<span style="background-color: #FFFF99">
											Contaminants may include organic and 
											inorganic substances.<br>
											A garbage collection boom in an 
											urban-area stream in Auckland, New 
											Zealand.<br>
											<br>
											Organic water pollutants include:<br>
											<br>
											Detergents<br>
											Disinfection by-products found in 
											chemically disinfected drinking 
											water, such as chloroform<br>
											Food processing waste, which can 
											include oxygen-demanding substances, 
											fats and grease<br>
											Insecticides and herbicides, a huge 
											range of organohalides and other 
											chemical compounds<br>
											Petroleum hydrocarbons, including 
											fuels (gasoline, diesel fuel, jet 
											fuels, and fuel oil) and lubricants 
											(motor oil), and fuel combustion 
											byproducts, from stormwater 
											runoff[17]<br>
											Tree and bush debris from logging 
											operations<br>
											Volatile organic compounds (VOCs), 
											such as industrial solvents, from 
											improper storage.<br>
											Chlorinated solvents, which are 
											dense non-aqueous phase liquids (DNAPLs), 
											may fall to the bottom of 
											reservoirs, since they don't mix 
											well with water and are denser.<br>
											Polychlorinated biphenyl (PCBs)<br>
											Trichloroethylene<br>
											</span>
											<span style="background-color: #FFFF99">
											Perchlorate</span><span style="background-color: #FFFF99"><br>
											Various chemical compounds found in 
											personal hygiene and cosmetic 
											products<br>
											Drug pollution involving 
											pharmaceutical drugs and their 
											metabolites<br>
											<br>
											</span>
											<span style="background-color: #FFFF99">
											File:Pollution.ogg <br>
											Macroscopic Pollution in Parks 
											Milwaukee, WI<br>
											<br>
											Inorganic water pollutants include:<br>
											<br>
											Acidity caused by industrial 
											discharges (especially sulfur 
											dioxide from power plants)<br>
											Ammonia from food processing waste<br>
											Chemical waste as industrial 
											by-products<br>
											Fertilizers containing 
											nutrients--nitrates and 
											phosphates—which are found in 
											stormwater runoff from agriculture, 
											as well as commercial and 
											residential use[17]<br>
											Heavy metals from motor vehicles 
											(via urban stormwater 
											runoff)[17][18] and acid mine 
											drainage<br>
											Silt (sediment) in runoff from 
											construction sites, logging, slash 
											and burn practices or land clearing 
											sites.<br>
											<br>
											Macroscopic pollution—large visible 
											items polluting the water—may be 
											termed &quot;floatables&quot; in an urban 
											stormwater context, or marine debris 
											when found on the open seas, and can 
											include such items as:<br>
											<br>
											Trash or garbage (e.g. paper, 
											plastic, or food waste) discarded by 
											people on the ground, along with 
											accidental or intentional dumping of 
											rubbish, that are washed by rainfall 
											into storm drains and eventually 
											discharged into surface waters<br>
											</span>
											<span style="background-color: #FFFF99">
											Nurdles, small ubiquitous waterborne 
											plastic pellets<br>
											Shipwrecks, large derelict ships.<br>
&nbsp;</span></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Air Pollution</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Air pollution means making the air 
											dirty.&nbsp; It is the contamination 
											of the air around us.&nbsp; </font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Examples of causes of air pollution 
											are:</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) burning</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											Air pollution occurs when gases, 
											dust particles, smoke or odor are 
											introduced into the air in a way 
											that makes it harmful to humans, 
											animals and plant.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											<br>
											Harmful gases and tiny particles 
											when released into the air pollute 
											the air. The smoke released from 
											burning fuel, from factories and not 
											to forget the motor cars are the 
											major sources of air pollution.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											<br>
											Air pollution is one of the major 
											cause of that funny cough, asthma 
											and burning eyes that you develop.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<ul>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												burning of plastic, rubber and 
												other garbage</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												exhaust from vehicles that gives 
												off smoke</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												smoking</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												cutting of trees without 
												replacing it</font></span></li>
											</ul>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											There are various locations, 
											activities or factors which are 
											responsible for releasing pollutants 
											into the atmosphere. These sources 
											can be classified into two major 
											categories.<br>
											<br>
											Anthropogenic (man-made) sources:<br>
											<br>
											These are mostly related to the 
											burning of multiple types of fuel.<br>
											<br>
											Stationary Sources include smoke 
											stacks of power plants, 
											manufacturing facilities (factories) 
											and waste incinerators, as well as 
											furnaces and other types of 
											fuel-burning heating devices. In 
											developing and poor countries, 
											traditional biomass burning is the 
											major source of air pollutants; 
											traditional biomass includes wood, 
											crop waste and dung.[6][7]<br>
											<br>
											Mobile Sources include motor 
											vehicles, marine vessels, and 
											aircraft.<br>
											<br>
											Chemicals', dust and controlled burn 
											practices in agriculture and forest 
											management'. Controlled or 
											prescribed burning is a technique 
											sometimes used in forest management, 
											farming, prairie restoration or 
											greenhouse gas abatement. Fire is a 
											natural part of both forest and 
											grassland ecology and controlled 
											fire can be a tool for foresters. 
											Controlled burning stimulates the 
											germination of some desirable forest 
											trees, thus renewing the forest.<br>
											<br>
											Fumes from paint, hair spray, 
											varnish, aerosol sprays and other 
											solvents<br>
											<br>
											Waste deposition in landfills, which 
											generate methane. Methane is highly 
											flammable and may form explosive 
											mixtures with air. Methane is also 
											an asphyxiant and may displace 
											oxygen in an enclosed space. 
											Asphyxia or suffocation may result 
											if the oxygen concentration is 
											reduced to below 19.5% by 
											displacement.<br>
											<br>
											Military resources, such as nuclear 
											weapons, toxic gases, germ warfare 
											and rocketry<br>
											<br>
											Natural sources:<br>
											<br>
											Dust from natural sources, usually 
											large areas of land with few or no 
											vegetation<br>
											Methane, emitted by the digestion of 
											food by animals, for example cattle<br>
											Radon gas from radioactive decay 
											within the Earth's crust. Radon is a 
											colorless, odorless, naturally 
											occurring, radioactive noble gas 
											that is formed from the decay of 
											radium. It is considered to be a 
											health hazard. Radon gas from 
											natural sources can accumulate in 
											buildings, especially in confined 
											areas such as the basement and it is 
											the second most frequent cause of 
											lung cancer, after cigarette 
											smoking.<br>
											<br>
											Smoke and carbon monoxide from 
											wildfires<br>
											Vegetation, in some regions, emits 
											environmentally significant amounts 
											of VOCs on warmer days. These VOCs 
											react with primary anthropogenic 
											pollutants—specifically, NOx, SO2, 
											and anthropogenic organic carbon 
											compounds—to produce a seasonal haze 
											of secondary pollutants.[8]<br>
											Volcanic activity, which produces 
											sulfur, chlorine, and ash 
											particulates<br>
&nbsp;</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Noise Pollution</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Noise pollution is the presence of 
											too much noise in a place. </font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											Sound is essential to our daily 
											lives, but noise is not. Noise is 
											generally used as an unwanted sound, 
											or sound which produces unpleasant 
											effects and discomfort on the ears.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">&nbsp;
											<br>
											You want to listen to head banging 
											rock music and your parents orbit 
											into the space. But have you thought 
											about your dear little sensitive 
											ears? How much can they take?</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">&nbsp;
											<br>
											Not much and the effect is seen 
											within a few years when you can't 
											hear what people say. You land up 
											becoming deaf. Not to mention other 
											problems like high blood pressure 
											and other diseases that you develop.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333"><br>
&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Examples of causes of noise 
											pollution are:</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) burning</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<ul>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												loud speakers</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												shouting</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												blowing of horns during traffic</font></span></li>
											</ul>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Other Types of Pollution</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											The major forms of pollution are 
											listed below along with the 
											particular contaminant relevant to 
											each of them:<br>
											<br>
											<br>
											Light pollution:- includes light 
											trespass, over-illumination and 
											astronomical interference.<br>
&nbsp;</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											Radioactive contamination, resulting 
											from 20th century activities in 
											atomic physics, such as nuclear 
											power generation and nuclear weapons 
											research, manufacture and 
											deployment. (See alpha emitters and 
											actinides in the environment.)</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											<br>
											Thermal pollution, is a temperature 
											change in natural water bodies 
											caused by human influence, such as 
											use of water as coolant in a power 
											plant.</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											<br>
											Visual pollution, which can refer to 
											the presence of overhead power 
											lines, motorway billboards, scarred 
											landforms (as from strip mining), 
											open storage of trash, municipal 
											solid waste or space debris.</span></font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<table border="0" width="224" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<p style="margin-top: 0; margin-bottom: 0">
													<font face="Comic Sans MS" style="font-size: 13pt">
													<img border="0" src="../images/note-top2.jpg" width="224" height="37"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle2.jpg" width="370">
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Stopping Pollution</font></span></td>
												</tr>
												<tr>
													<td >
<p style="margin-top: 0; margin-bottom: 0">
<font face="Comic Sans MS" style="font-size: 13pt">
<img border="0" src="../images/note-bottom2.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											Everyone, including you, can help 
											prevent further pollution of the 
											environment.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											of </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
											<span style="background-color: #FFFF99">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											What can you do?</font></span></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
											<span style="background-color: #FFFF99">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Okay, you can't go out into the 
											world and clean up the mess and stop 
											all the damage all on your own. But 
											you can certainly can do plenty of 
											things to help. And remember, kids 
											like you all around the world are 
											waking up to what's going on -- you 
											are not alone!</font></span></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
											<span style="background-color: #FFFF99">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Here are some things you can do to 
											help prevent or at least lessen the 
											pollution:</font></span></p>
											<ul>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												You can join a group who are 
												trying to stop pollution.</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												Recycle as much 'waste' as you 
												can. Or don't buy stuff which 
												becomes waste (like packaging 
												from takeaway food).</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
												You can use real plates made of 
												china and forks made of steel 
												thousands of times. Plastic 
												plates and cutlery last once and 
												then become waste.</font></span></li>
												<li>
												<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">
												<a href="http://www.youtube.com/watch?v=YBzTLVTg70Y&feature=rec-r2" style="text-decoration: none">
												<span style="background-color: #FFFF99">
												<font face="Comic Sans MS, Arial, sans-serif" style="font-size: 13pt" color="#333333">
												G</font></span></a><font id="yui_3_14_0_1_1397026242804_146" color="#0000ff" face="Comic Sans MS, Arial, sans-serif"><a rel="prettyPhoto" "=" href="http://www.youtube.com/watch?v=YBzTLVTg70Y&feature=rec-r2" style="text-decoration: none"><span style="font-size: 13pt; background-color: #FFFF99"><font color="#333333">row 
												your own vegetables</font></span></a></font><font color="#333333"><font id="yui_3_14_0_1_1397026242804_146" face="Comic Sans MS, Arial, sans-serif"><span style="font-size: 13pt; background-color: #FFFF99">. 
												Believe it or not, this can be 
												fun too! You don't need much 
												space. You can even grow things 
												in pots on the window ledge or 
												in a sunny spot inside.</span></font></font></li>
											</ul>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											<span style="background-color: #FFFF99">
											Pollution control is a term used in 
											environmental management. It means 
											the control of emissions and 
											effluents into air, water or soil. 
											Without pollution control, the waste 
											products from consumption, heating, 
											agriculture, mining, manufacturing, 
											transportation and other human 
											activities, whether they accumulate 
											or disperse, will degrade the 
											environment. In the hierarchy of 
											controls, pollution prevention and 
											waste minimization are more 
											desirable than pollution control. In 
											the field of land development, low 
											impact development is a similar 
											technique for the prevention of 
											urban runoff.<br>
											Practices<br>
											<br>
											recycling<br>
											reusing<br>
											Waste minimisation<br>
											mitigating<br>
											preventing<br>
											compost<br>
											<br>
											Pollution control devices<br>
											<br>
											Dust collection systems<br>
											Baghouses<br>
											Cyclones<br>
											Electrostatic precipitators<br>
											Scrubbers<br>
											Baffle spray scrubber<br>
											Cyclonic spray scrubber<br>
											Ejector venturi scrubber<br>
											Mechanically aided scrubber<br>
											Spray tower<br>
											Wet scrubber<br>
											Sewage treatment<br>
											Sedimentation (Primary treatment)<br>
											Activated sludge biotreaters 
											(Secondary treatment; also used for 
											industrial wastewater)<br>
											Aerated lagoons<br>
											Constructed wetlands (also used for 
											urban runoff)<br>
											Industrial wastewater treatment<br>
											API oil-water separators[16][39]<br>
											Biofilters<br>
											Dissolved air flotation (DAF)<br>
											Powdered activated carbon treatment<br>
											Ultrafiltration<br>
											Vapor recovery systems<br>
											Phytoremediation<br>
											</span>&nbsp;&nbsp;
											</font></p>
											<table border="0" width="224" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<p style="margin-top: 0; margin-bottom: 0">
													<font face="Comic Sans MS" style="font-size: 13pt">
													<img border="0" src="../images/note-top2.jpg" width="224" height="37"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle2.jpg" width="370">
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Global Warming</font></span></td>
												</tr>
												<tr>
													<td >
<p style="margin-top: 0; margin-bottom: 0">
<font face="Comic Sans MS" style="font-size: 13pt">
<img border="0" src="../images/note-bottom2.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Maybe you've heard that the world is 
											getting warmer and warmer each year. 
											For the past many years, scientists 
											have been measuring the average air 
											temperature of different places 
											around the world.&nbsp; What they've 
											seen is that the average air 
											temperature for the last 10 years is 
											indeed higher than what have been 
											recorded before that.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											The Greenhouse Effect</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Some of the sun's rays that reach 
											the surface of Earth are reflected 
											back towards the atmosphere as heat.&nbsp; 
											This heat is absorbed by certain 
											gases in the atmosphere, called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'greenhouse gases'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											Greenhouse gases include water 
											vapor, carbon dioxide, methane, and 
											ozone.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											These greenhouse gases then emit the 
											heat that they've absorbed.&nbsp; 
											Some of the heat emitted by the 
											greenhouse gases go back to Earth 
											and makes Earth's surface and the 
											air close to it warmer.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The absorption by greenhouse gases 
											of heat from Earth's surface, and 
											their emission of the absorbed heat 
											is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'greenhouse effect'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The warming up of Earth's surface 
											due to the greenhouse effect 
											is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'global warming'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											Rapid global warming is harmful to 
											the environment.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The burning of fossil fuels (such as 
											coal and oil) by people has 
											increased the amount of carbon 
											dioxide in the atmosphere.&nbsp; 
											Since carbon dioxide is a greenhouse 
											gas, burning fossil fuels increases 
											the greenhouse effect and worsens 
											global warming. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="224" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<p style="margin-top: 0; margin-bottom: 0">
													<font face="Comic Sans MS" style="font-size: 13pt">
													<img border="0" src="../images/note-top2.jpg" width="224" height="37"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle2.jpg" width="370">
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Climate Change</font></span></td>
												</tr>
												<tr>
													<td >
<p style="margin-top: 0; margin-bottom: 0">
<font face="Comic Sans MS" style="font-size: 13pt">
<img border="0" src="../images/note-bottom2.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Climate change is a change in the 
											over-all climate of the world.&nbsp; 
											It is probably related to global 
											warming, but they are not the same.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Global warming only means that 
											Earth's surface and the air near it 
											are getting warmer.&nbsp;&nbsp;&nbsp; 
											Climate change means a change in the 
											strengths of weather disturbances as 
											well as how often they happen.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; background-color: #FFFF99" color="#333333">
											Climate change is a significant and 
											lasting change in the statistical 
											distribution of weather patterns 
											over periods ranging from decades to 
											millions of years. It may be a 
											change in average weather 
											conditions, or in the distribution 
											of weather around the average 
											conditions (i.e., more or fewer 
											extreme weather events). Climate 
											change is caused by factors such as 
											biotic processes, variations in 
											solar radiation received by Earth, 
											plate tectonics, and volcanic 
											eruptions. Certain human activities 
											have also been identified as 
											significant causes of recent climate 
											change, often referred to as &quot;global 
											warming&quot;.[1]<br>
											<br>
											Scientists actively work to 
											understand past and future climate 
											by using observations and 
											theoretical models. A climate record 
											— extending deep into the Earth's 
											past — has been assembled, and 
											continues to be built up, based on 
											geological evidence from borehole 
											temperature profiles, cores removed 
											from deep accumulations of ice, 
											floral and faunal records, glacial 
											and periglacial processes, 
											stable-isotope and other analyses of 
											sediment layers, and records of past 
											sea levels. More recent data are 
											provided by the instrumental record. 
											General circulation models, based on 
											the physical sciences, are often 
											used in theoretical approaches to 
											match past climate data, make future 
											projections, and link causes and 
											effects in climate change.<br>
											<br>
											The most general definition of 
											climate change is a change in the 
											statistical properties of the 
											climate system when considered over 
											long periods of time, regardless of 
											cause.[2] Accordingly, fluctuations 
											over periods shorter than a few 
											decades, such as El Niño, do not 
											represent climate change.<br>
											<br>
											The term sometimes is used to refer 
											specifically to climate change 
											caused by human activity, as opposed 
											to changes in climate that may have 
											resulted as part of Earth's natural 
											processes.[3] In this sense, 
											especially in the context of 
											environmental policy, the term 
											climate change has become synonymous 
											with anthropogenic global warming. 
											Within scientific journals, global 
											warming refers to surface 
											temperature increases while climate 
											change includes global warming and 
											everything else that increasing 
											greenhouse gas levels will 
											affect.[4]<br>
											<br>
											On the broadest scale, the rate at 
											which energy is received from the 
											sun and the rate at which it is lost 
											to space determine the equilibrium 
											temperature and climate of Earth. 
											This energy is distributed around 
											the globe by winds, ocean currents, 
											and other mechanisms to affect the 
											climates of different regions.<br>
											<br>
											Factors that can shape climate are 
											called climate forcings or &quot;forcing 
											mechanisms&quot;.[5] These include 
											processes such as variations in 
											solar radiation, variations in the 
											Earth's orbit, mountain-building and 
											continental drift and changes in 
											greenhouse gas concentrations. There 
											are a variety of climate change 
											feedbacks that can either amplify or 
											diminish the initial forcing. Some 
											parts of the climate system, such as 
											the oceans and ice caps, respond 
											slowly in reaction to climate 
											forcings, while others respond more 
											quickly.<br>
											<br>
											Forcing mechanisms can be either 
											&quot;internal&quot; or &quot;external&quot;. Internal 
											forcing mechanisms are natural 
											processes within the climate system 
											itself (e.g., the thermohaline 
											circulation). External forcing 
											mechanisms can be either natural 
											(e.g., changes in solar output) or 
											anthropogenic (e.g., increased 
											emissions of greenhouse gases).<br>
											<br>
											Whether the initial forcing 
											mechanism is internal or external, 
											the response of the climate system 
											might be fast (e.g., a sudden 
											cooling due to airborne volcanic ash 
											reflecting sunlight), slow (e.g. 
											thermal expansion of warming ocean 
											water), or a combination (e.g., 
											sudden loss of albedo in the arctic 
											ocean as sea ice melts, followed by 
											more gradual thermal expansion of 
											the water). Therefore, the climate 
											system can respond abruptly, but the 
											full response to forcing mechanisms 
											might not be fully developed for 
											centuries or even longer.<br>
											<br>
											n the context of climate variation, 
											anthropogenic factors are human 
											activities which affect the climate. 
											The scientific consensus on climate 
											change is &quot;that climate is changing 
											and that these changes are in large 
											part caused by human 
											activities,&quot;[52] and it &quot;is largely 
											irreversible.&quot;[53]<br>
											<br>
											<br>
											<br>
											“Science has made enormous inroads 
											in understanding climate change and 
											its causes, and is beginning to help 
											develop a strong understanding of 
											current and potential impacts that 
											will affect people today and in 
											coming decades. This understanding 
											is crucial because it allows 
											decision makers to place climate 
											change in the context of other large 
											challenges facing the nation and the 
											world. There are still some 
											uncertainties, and there always will 
											be in understanding a complex system 
											like Earth’s climate. Nevertheless, 
											there is a strong, credible body of 
											evidence, based on multiple lines of 
											research, documenting that climate 
											is changing and that these changes 
											are in large part caused by human 
											activities. While much remains to be 
											learned, the core phenomenon, 
											scientific questions, and hypotheses 
											have been examined thoroughly and 
											have stood firm in the face of 
											serious scientific debate and 
											careful evaluation of alternative 
											explanations.”<br>
											<br>
											— United States National Research 
											Council, Advancing the Science of 
											Climate Change<br>
											<br>
											Of most concern in these 
											anthropogenic factors is the 
											increase in CO2 levels due to 
											emissions from fossil fuel 
											combustion, followed by aerosols 
											(particulate matter in the 
											atmosphere) and the CO2 released by 
											cement manufacture. Other factors, 
											including land use, ozone depletion, 
											animal agriculture[54] and 
											deforestation, are also of concern 
											in the roles they play – both 
											separately and in conjunction with 
											other factors – in affecting 
											climate, microclimate, and measures 
											of climate variables.<br>
											<br>
											<br>
											evidence<br>
											<br>
											<br>
											<br>
											Evidence for climatic change is 
											taken from a variety of sources that 
											can be used to reconstruct past 
											climates. Reasonably complete global 
											records of surface temperature are 
											available beginning from the 
											mid-late 19th century. For earlier 
											periods, most of the evidence is 
											indirect—climatic changes are 
											inferred from changes in proxies, 
											indicators that reflect climate, 
											such as vegetation, ice cores,[55] 
											dendrochronology, sea level change, 
											and glacial geology.<br>
											Temperature measurements and proxies<br>
											<br>
											The instrumental temperature record 
											from surface stations was 
											supplemented by radiosonde <br>
											<br>
											balloons, extensive atmospheric 
											monitoring by the mid-20th century, 
											and, from the 1970s on, with global 
											satellite data as well. The 18O/16O 
											ratio in calcite and ice core 
											samples used to deduce ocean 
											temperature in the distant past is 
											an example of a temperature proxy 
											method, as are other climate metrics 
											noted in subsequent categories.<br>
											<br>
											<br>
											Climate change in the recent past 
											may be detected by corresponding 
											changes in settlement and 
											agricultural patterns.[56] 
											Archaeological evidence, oral 
											history and historical documents can 
											offer insights into past changes in 
											the climate. Climate change effects 
											have been linked to the collapse of 
											various civilizations.[56]<br>
											<br>
											<br>
											Glaciers<br>
											<br>
											Glaciers are considered among the 
											most sensitive indicators of climate 
											change.[57] Their size is determined 
											by a mass balance between snow input 
											and melt output. As temperatures 
											warm, glaciers retreat unless snow 
											precipitation increases to make up 
											for the additional melt; the 
											converse is also true.<br>
											<br>
											Glaciers grow and shrink due both to 
											natural variability and external 
											forcings. Variability in 
											temperature, precipitation, and 
											englacial and subglacial hydrology 
											can strongly determine the evolution 
											of a glacier in a particular season. 
											Therefore, one must average over a 
											decadal or longer time-scale and/or 
											over a many individual glaciers to 
											smooth out the local short-term 
											variability and obtain a glacier 
											history that is related to climate.<br>
											<br>
											A world glacier inventory has been 
											compiled since the 1970s, initially 
											based mainly on aerial photographs 
											and maps but now relying more on 
											satellites. This compilation tracks 
											more than 100,000 glaciers covering 
											a total area of approximately 
											240,000 km2, and preliminary 
											estimates indicate that the 
											remaining ice cover is around 
											445,000 km2. The World Glacier 
											Monitoring Service collects data 
											annually on glacier retreat and 
											glacier mass balance. From this 
											data, glaciers worldwide have been 
											found to be shrinking significantly, 
											with strong glacier retreats in the 
											1940s, stable or growing conditions 
											during the 1920s and 1970s, and 
											again retreating from the mid-1980s 
											to present.[58]<br>
											<br>
											The most significant climate 
											processes since the middle to late 
											Pliocene (approximately 3 million 
											years ago) are the glacial and 
											interglacial cycles. The present 
											interglacial period (the Holocene) 
											has lasted about 11,700 years.[59] 
											Shaped by orbital variations, 
											responses such as the rise and fall 
											of continental ice sheets and 
											significant sea-level changes helped 
											create the climate. Other changes, 
											including Heinrich events, Dansgaard–Oeschger 
											events and the Younger Dryas, 
											however, illustrate how glacial 
											variations may also influence 
											climate without the orbital forcing.<br>
											<br>
											Glaciers leave behind moraines that 
											contain a wealth of 
											material—including organic matter, 
											quartz, and potassium that may be 
											dated—recording the periods in which 
											a glacier advanced and retreated. 
											Similarly, by tephrochronological 
											techniques, the lack of glacier 
											cover can be identified by the 
											presence of soil or volcanic tephra 
											horizons whose date of deposit may 
											also be ascertained.<br>
											<br>
											Arctic sea ice loss<br>
											Main articles: Polar ice packs and 
											Climate change in the Arctic<br>
											<br>
											The decline in Arctic sea ice, both 
											in extent and thickness, over the 
											last several decades is further 
											evidence for rapid climate 
											change.[60] Sea ice is frozen 
											seawater that floats on the ocean 
											surface. It covers millions of 
											square miles in the polar regions, 
											varying with the seasons. In the 
											Arctic, some sea ice remains year 
											after year, whereas almost all 
											Southern Ocean or Antarctic sea ice 
											melts away and reforms annually. 
											Satellite observations show that 
											Arctic sea ice is now declining at a 
											rate of 11.5 percent per decade, 
											relative to the 1979 to 2000 
											average.[61]<br>
											<br>
											Vegetation<br>
											<br>
											A change in the type, distribution 
											and coverage of vegetation may occur 
											given a change in the climate. Some 
											changes in climate may result in 
											increased precipitation and warmth, 
											resulting in improved plant growth 
											and the subsequent sequestration of 
											airborne CO2. A gradual increase in 
											warmth in a region will lead to 
											earlier flowering and fruiting 
											times, driving a change in the 
											timing of life cycles of dependent 
											organisms. Conversely, cold will 
											cause plant bio-cycles to lag.[62] 
											Larger, faster or more radical 
											changes, however, may result in 
											vegetation stress, rapid plant loss 
											and desertification in certain 
											circumstances.[63][64] An example of 
											this occurred during the 
											Carboniferous Rainforest Collapse (CRC), 
											an extinction event 300 million 
											years ago. At this time vast 
											rainforests covered the equatorial 
											region of Europe and America. 
											Climate change devastated these 
											tropical rainforests, abruptly 
											fragmenting the habitat into 
											isolated 'islands' and causing the 
											extinction of many plant and animal 
											species.[63]<br>
											<br>
											Satellite data available in recent 
											decades indicates that global 
											terrestrial net primary production 
											increased by 6% from 1982 to 1999, 
											with the largest portion of that 
											increase in tropical ecosystems, 
											then decreased by 1% from 2000 to 
											2009.[65][66]<br>
											<br>
											Precipitation<br>
											<br>
											Past precipitation can be estimated 
											in the modern era with the global 
											network of precipitation gauges. 
											Surface coverage over oceans and 
											remote areas is relatively sparse, 
											but, reducing reliance on 
											interpolation, satellite data has 
											been available since the 1970s.[72] 
											Quantification of climatological 
											variation of precipitation in prior 
											centuries and epochs is less 
											complete but approximated using 
											proxies such as marine sediments, 
											ice cores, cave stalagmites, and 
											tree rings.[73]<br>
											<br>
											Climatological temperatures 
											substantially affect precipitation. 
											For instance, during the Last 
											Glacial Maximum of 18,000 years ago, 
											thermal-driven evaporation from the 
											oceans onto continental landmasses 
											was low, causing large areas of 
											extreme desert, including polar 
											deserts (cold but with low rates of 
											precipitation).[71] In contrast, the 
											world's climate was wetter than 
											today near the start of the warm 
											Atlantic Period of 8000 years 
											ago.[71]<br>
											<br>
											Estimated global land precipitation 
											increased by approximately 2% over 
											the course of the 20th century, 
											though the calculated trend varies 
											if different time endpoints are 
											chosen, complicated by ENSO and 
											other oscillations, including 
											greater global land precipitation in 
											the 1950s and 1970s than the later 
											1980s and 1990s despite the positive 
											trend over the century 
											overall.[72][74][75] Similar slight 
											overall increase in global river 
											runoff and in average soil moisture 
											has been perceived.[74]<br>
											<br>
											Sea level change<br>
											Main articles: Sea level and Current 
											sea level rise<br>
											<br>
											Global sea level change for much of 
											the last century has generally been 
											estimated using tide gauge 
											measurements collated over long 
											periods of time to give a long-term 
											average. More recently, altimeter 
											measurements — in combination with 
											accurately determined satellite 
											orbits — have provided an improved 
											measurement of global sea level 
											change.[80] To measure sea levels 
											prior to instrumental measurements, 
											scientists have dated coral reefs 
											that grow near the surface of the 
											ocean, coastal sediments, marine 
											terraces, ooids in limestones, and 
											nearshore archaeological remains. 
											The predominant dating methods used 
											are uranium series and radiocarbon, 
											with cosmogenic radionuclides being 
											sometimes used to date terraces that 
											have experienced relative sea level 
											fall. In the early Pliocene, global 
											temperatures were 1–2&#730;C warmer than 
											the present temperature, yet sea 
											level was 15–25 meters higher than 
											today.[81]</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 15px; margin-bottom: 0" align="justify">&nbsp;</p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Comic Sans MS" style="font-size: 13pt"><a href="tutorials1.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
								<img border="0" src="../images/lessons-12-bottom.jpg" width="800" ></td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
				<img border="0" src="../images/footer.jpg"></td>
			</tr>
			<tr>
				<td height="33">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#C2EBC2">
            Copyright © 2013
        </font><b><font face="Arial" color="#365669">
        	<a href="http://sciencepluz.com"><font color="#FFFF99">SciencePluz.com</font></a></font></b><font face="Arial" color="#C2EBC2">. 
			All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>