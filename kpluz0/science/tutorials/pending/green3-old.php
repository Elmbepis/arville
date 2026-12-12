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
<title>Green Living - Tutorials - SciencePluz.com</title>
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

<body bgcolor="#333333" background="../bg-home.jpg" onload="FP_preloadImgs(/*url*/'button5.jpg',/*url*/'button6.jpg',/*url*/'../../images/lessons-14-bottomd.jpg',/*url*/'images/backb.jpg',/*url*/'../images/3c.jpg',/*url*/'../images/3b.jpg',/*url*/'../images/4c.jpg',/*url*/'../images/4b.jpg',/*url*/'../images/5c.jpg',/*url*/'../images/5b.jpg',/*url*/'../images/6c.jpg',/*url*/'../images/6b.jpg',/*url*/'../images/inner-logoutc.jpg',/*url*/'../images/inner-logoutb.jpg')">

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
					<img border="0" src="../images/inner-left-top.jpg" width="264" height="47"></td>
				</tr>
				<tr>
					<td>
					<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table118">
						<tr>
							<td width="67">
							<img border="0" src="../images/inner-logout-left.jpg" width="67" height="40"></td>
							<td width="143">
							<a href="../logout.php">
							<img border="0" id="img5" src="../images/inner-logouta.jpg" height="40" width="143" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../images/inner-logoutb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../images/inner-logouta.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../images/inner-logoutc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../images/inner-logoutb.jpg')" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></td>
							<td>
							<img border="0" src="../images/inner-logout-right.jpg" width="54" height="40"></td>
						</tr>
					</table>
					</td>
				</tr>
				<tr>
					<td background="../images/inner-logout-bottom.jpg" height="83">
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
								<img border="0" src="../images/lessons-14-top.jpg"></td>
							</tr>
							<tr>
								<td  valign="top" background="../images/lessons-14-content.jpg">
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
								What </font>
								<font face="Comic Sans MS" size="5" color="#990000">
								is 'green' living?</font></span></td>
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
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											We only have one planet.&nbsp; Earth 
											is our only home.&nbsp; If we don't 
											take care of it, people someday 
											might not be able to live on it 
											anymore.&nbsp; We must take good 
											care of our planet.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'Green living'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											means living in a way that lets you 
											take good care of the environment.&nbsp; 
											Do you know what the word 
											'environment' means?</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											environment</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											is everything that surrounds us.
											Where we live and where we go, and 
											everything found there, are all part 
											of our environment.&nbsp; In fact, 
											we can say that all the land, water, 
											and air of Earth make up our whole 
											environment.&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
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
											Why Take Care of</font></span></p>
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											the Environment?</font></span></td>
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
											Why must we take care of our 
											environment?</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											If we don't take care of our 
											environment, it will become dirtier 
											and dirtier every day.&nbsp; People, 
											plants, and animals living in a 
											dirty environment can become sick, 
											or even die.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Not taking care of our environment 
											also means not properly using its 
											natural resources.&nbsp; A </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											natural resource</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											is anything that can be found in 
											nature and is useful to people. 
											Clean freshwater that people can 
											drink and fossil fuels are examples 
											of precious natural resources.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Fossil fuels are the underground 
											fuels that came from the remains of 
											plants and animals that died 
											millions of years ago. Coal and oil 
											are examples of fossil fuels.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											These natural resources will run out 
											sooner if we don't use them wisely.&nbsp; 
											Once they're gone, people will go 
											thirsty and might not have enough 
											energy to run factories.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Not taking care of our environment 
											also means not taking care of the 
											plants and animals living in it.&nbsp; 
											Destroying the places where plants 
											and animals live will reduce their 
											number.&nbsp; It can also make 
											certain species of plants and 
											animals </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											extinct</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											When a species of plant or animal 
											becomes extinct, it means that there 
											is no longer a single living member 
											of that species left on the planet. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											It is really important for us to 
											take care of our environment.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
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
											Keeping the</font></span></p>
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Environment Clean</font></span></td>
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
											keep the environment clean. You can 
											start in your own special 
											environment - your home, school, and 
											neighborhood.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											No to Littering</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The simplest thing that anyone can 
											do to keep the environment clean is 
											not to litter anywhere.&nbsp; If 
											everyone will throw their trash in 
											the trash can, then there will be 
											nothing to clean.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Never throw candy wrappers or empty 
											cans on the ground or in any body of 
											water even if there are no trash 
											cans around.&nbsp; Just hold on to 
											your trash until you find a trash 
											can.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Making a piece of land dirty is 
											called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'land pollution'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											Making a body of water dirty is 
											called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'water pollution'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											We must try to prevent land and 
											water pollution at all times.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/lava.jpg" width="205" height="150"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Lava flowing out of a 
														volcano's crater</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Cleaning Up</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Places get messy after a while.&nbsp; 
											It is important to clean up a place 
											regularly.&nbsp; That's why some 
											people's job is to clean places.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											But even if it is not your job to 
											clean a place, you can do it anyway.&nbsp; 
											To make it fun, you can ask your 
											friends, classmates, and neighbors 
											to join you in cleaning a certain 
											part of the park or the 
											neighborhood.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Cleaning up a place with your friend 
											is fun and easy. You can simply pick 
											up the sheets of paper, cans, 
											bottles, and other litter on the 
											ground. You can then reuse or 
											recycle those that can be reused or 
											recycled. The rest simply need to go 
											into the trash can. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											You can learn more about reusing and 
											recycling below.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Keeping the Air Clean</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Do you sometimes see cars, buses, 
											and jeepneys that give off a lot of 
											black smoke? Even if they are not 
											littering on the ground, they are 
											harming the environment.&nbsp; They 
											are making the air dirty!&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Smoke contains toxic gases and small 
											particles that can mix with the air 
											that we breathe.&nbsp; These can get 
											into our lungs and make us sick.&nbsp; 
											Making the air that we breathe dirty 
											is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'air pollution'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Smoke from the chimneys of factories 
											is also harmful.&nbsp; Even the 
											smoke from the burning of trash in 
											the backyard is harmful.&nbsp; All 
											of these cause air pollution.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Smoke from vehicles and factories 
											also increases the amount of 
											'greenhouse gases' in the 
											atmosphere.&nbsp; Let's see why this 
											is bad.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											When sunlight hits Earth, some of it 
											bounces back to the atmosphere as 
											heat.&nbsp; Greenhouse gases take in 
											some of this heat.&nbsp; They then 
											give off this heat again, some of 
											which go back to Earth. This is 
											called the </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'greenhouse effect'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The greenhouse effect warms up 
											Earth's surface.&nbsp; This is called
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'global warming'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											Rapid global warming is harmful to 
											the environment because it melts the 
											ice in the cold parts of Earth and 
											causes the sea levels to rise.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Keeping the air fresh and clean is 
											important not just to keep ourselves 
											healthy, but to prevent Earth from 
											warming up too fast.&nbsp; We must 
											avoid polluting the air at all 
											times.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/lava.jpg" width="205" height="150"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Lava flowing out of a 
														volcano's crater</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Keeping the Noise Down</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Sitting or walking in a peaceful and 
											quiet place is relaxing.&nbsp; On 
											the other hand, staying in a very 
											noisy place is very annoying and 
											stressful.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											It is easier to work or study in a 
											quiet place.&nbsp; It is hard to 
											focus on what you're doing if you 
											hear a lot of noise.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Too much noise disturbs the daily 
											lives of people.&nbsp; It prevents 
											people from doing their tasks or 
											jobs well.&nbsp; The presence of too 
											much noise in a place is called
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'noise pollution'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Noise pollution can be caused by 
											airplanes flying above, vehicle 
											horns honking, fireworks, or even 
											the loudspeakers of videoke 
											machines.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Noise pollution also disturbs the 
											animals living in a place.&nbsp; It 
											may change their behavior and affect 
											the way they normally interact with 
											plants and other animals.&nbsp; 
											Noise pollution is therefore harmful 
											to the environment.&nbsp; We must 
											try to keep the noise down at all 
											times.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/lava.jpg" width="205" height="150"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Lava flowing out of a 
														volcano's crater</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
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
											The 3 R's: Reusing,</font></span><p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Reducing, Recycling</font></span></td>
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
											To live 'green', you must know the 3 
											R's of green living.&nbsp; They are: 
											reducing, reusing, and recycling.&nbsp; 
											Each of these 3 R's provides a 
											certain way for people to use up 
											less natural resources.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Why do we need to use less natural 
											resources? Using less resources is 
											less harmful to the environment.&nbsp; 
											If we use less resources, we will 
											cut less trees and get less rocks 
											and minerals from the ground.&nbsp; 
											We will disturb the environment 
											less.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Reducing</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Reducing means taking steps to 
											decrease the amount of things that 
											we consume, especially our precious 
											natural resources.&nbsp; To 
											'consume' something means to use it 
											up.&nbsp; The act of consuming 
											something is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'consumption'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											All the things that we use in 
											everyday life are produced using 
											natural resources.&nbsp; By 
											reducing, we will use up less of 
											these things.&nbsp; This means that 
											we will also slow down the 
											consumption of our natural 
											resources.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Of course, reducing means not 
											wasting any portion or amount of 
											what we are consuming. We must 
											conserve all precious things, 
											especially our natural resources.&nbsp; </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'Conserving'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											means using something wisely or 
											protecting it properly so that none 
											of it is wasted.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Here are some examples of 
											'reducing':</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) Writing or drawing on both sides 
											of a sheet of paper instead of just 
											one side</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											2) Walking instead of driving your 
											car</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											3) Riding with a friend instead of 
											driving your car</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											4) Letting your friend ride with you 
											so he doesn't have to drive his car</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											5) Riding your bike instead of 
											driving your car</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											6) Turning off lights that you don't 
											need</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											7) Using real dishes instead of 
											paper plates</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											8) Using a washable cup instead of a 
											paper cup</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											9) Using a reusable bag for our 
											groceries instead of plastic bags</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											10) Buying a large bottle of orange 
											juice instead of buying several 
											smaller juice packs</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Reusing</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Reusing&nbsp; is finding another use 
											for an object instead of throwing it 
											away.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											When you are reusing an object, you 
											are not changing it into a 
											completely new object.&nbsp; You are 
											just using the same object for 
											another purpose.&nbsp; Reusing may 
											also mean cleaning, repairing, or 
											refinishing an old object so it can 
											be used again for its original 
											purpose. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Here are some examples of 'reusing':</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) Using an old drinking glass as a 
											pencil holder</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											2) Using a large biscuit can as a 
											water container</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											3) Using empty oil cans as flower 
											pots</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											4) Using old shirts as rags</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											5) Using an old mug as a pen holder</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											6) Using an old shoe box as a 
											container of crayons</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											7) Using an old basin as a feeding 
											dish for large pets</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											8) Repairing and repainting an old 
											chair so that it can be used again</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Recycling</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Recycling means creating new objects 
											from old objects instead of throwing 
											them away.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Here are some examples of 
											'recycling':</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											1) Making a new lampshade out of 
											empty water bottles</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											2) Making a new table out of broken 
											pieces of wood</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											3) Making paper mache decors out of 
											old newspapers</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											4) Making a new doormat out of old 
											slippers</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											5) Making bags out of empty juice 
											packs<br>
											6) Making toy cars out of empty 
											sardine cans</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											7) Making slippers out of old tires</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											8) Making toy boats out of broken 
											slippers</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The idea of recycling isn't new.&nbsp; 
											People have been recycling things 
											for thousands of years.&nbsp; 
											However, recycling has reached new 
											heights in this century.&nbsp; In 
											fact, there is now a big recycling 
											industry around the world.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Factories dedicated to recycling 
											things have been put up.&nbsp; 
											Almost all things can now be 
											recycled: paper, textiles, glass, 
											metals, plastics, and even old 
											electronic equipment.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Recycling on a large scale means 
											there must be a good way to collect 
											the wastes to be recycled.&nbsp; 
											Some companies have set up drop-off 
											centers and buy-back centers where 
											people can bring their junk for 
											recycling.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Recycling is made easier if people 
											will separate the items that can be 
											recycled from those that can't be 
											recycled.&nbsp; This is called
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'segregation'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											An important part of segregation is 
											separating biodegradable wastes from 
											non-biodegradable wastes.&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'Biodegradable'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											wastes are those that rot and decay, 
											such as plant and animal parts. 
											Banana peelings, dried leaves, 
											spoiled meat, and food leftovers are 
											examples of biodegradable wastes.&nbsp; 
											Biodegradable wastes break down on 
											their own and will become soil after 
											some time.&nbsp; This makes 
											biodegradable wastes easier to get 
											rid of. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'Non-biodegradable'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											wastes are those that don't decay in 
											a biological manner.&nbsp; Most of 
											them will not change even after 
											hundreds of years.&nbsp; Many 
											plastics, metals, stone, and&nbsp;&nbsp;&nbsp; 
											are non-biodegradable.&nbsp; 
											Non-biodegradable wastes are 
											difficult to get rid of so they are 
											great candidates for recycling.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Recycling facilities can melt glass, 
											plastics, and metals so that the 
											molten material can be used to 
											create something else.&nbsp; For 
											example, aluminum cans can be melted 
											so that the molten aluminum can be 
											used to make new aluminum cans, 
											cookware, vehicle parts, and the 
											like.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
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
											Planting Trees</font></span></td>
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
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Green living also involves restoring 
											a ruined environment back into its 
											original condition.&nbsp; For 
											example, many places that used to be 
											forests are now barren lands with no 
											trees.&nbsp; Their trees have been 
											cut down but not replaced.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											This bad practice of cutting down 
											trees in a forest without replacing 
											them will lead to the forest being 
											gone. It is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'deforestation'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The opposite of deforestation is
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'reforestation'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">. 
											Reforestation is the planting of new 
											trees to replace those that have 
											been cut down.&nbsp; Reforestation, 
											if done right, can restore a forest 
											after some time.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Trees are very important to the 
											environment.&nbsp; They give off 
											oxygen, which we breathe in.&nbsp; 
											They also take in carbon dioxide, 
											which we breathe out.&nbsp; Trees 
											also serve as home to many animals 
											such as birds, snakes, lizards, and 
											insects.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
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
											Renewable</font></span></p>
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Comic Sans MS" style="font-size: 14pt" color="#990000">
											Energy Sources</font></span></td>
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
											All people consume energy.&nbsp; 
											They consume energy whenever they 
											turn on lights, drive their cars, 
											use an appliance, or run a machine.&nbsp; 
											They consume energy to produce food 
											and other necessities.&nbsp; People 
											must consume energy.&nbsp; </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Some people consume much more energy 
											than other people.&nbsp; But all of 
											us must try to conserve energy at 
											all times. </font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Right now, most of our energy comes 
											from fossil fuels, such as coal and 
											oil.&nbsp; These fossil fuels came from the remains of 
											plants and animals that lived and died 
											millions of years ago.&nbsp; Since 
											it takes millions of years to come 
											up with fossil fuels, we will not be 
											able to replace them once they're 
											gone.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Sources of energy that can not be 
											replaced once they're gone are 
											called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'non-renewable'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.&nbsp; 
											Fossil fuels are therefore 
											non-renewable sources of energy.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Sources of energy that don't run out 
											or can be continuously replaced so 
											that they don't run out are called
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'renewable'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333"> 
											sources of energy.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											The sun is the best example of a 
											renewable source of energy.&nbsp; It 
											gives off tremendous amounts of 
											light and heat every second of the 
											day, all year round.&nbsp; It will 
											continue to shine for the next 4.5 
											billion years.&nbsp; Definitely, 
											people won't be able to use up all 
											of the sun's energy.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Solar Energy</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											Energy that comes from the sun is 
											called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'solar energy'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
											There are two basic ways to use 
											solar energy.&nbsp; The first is to 
											use it to directly heat up objects.&nbsp; 
											This is called </font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'solar thermal energy generation'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">. 
											The second way is to use it to 
											generate electricity using 
											photovoltaic panels. This is called
											</font>
											<font face="Comic Sans MS" style="font-size: 13pt" color="#800080">
											'photovoltaic power generation'</font><font face="Comic Sans MS" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Solar thermal energy 
															generation uses 
															solar heat 
															concentrators, such 
															as solar 
															parabolic troughs 
															or solar power 
															towers, that focus a 
															large amount of 
															sunlight into a 
															target, producing 
															tremendous heat.&nbsp; 
															This heat can 
															vaporize a liquid 
															to produce steam 
															that can drive a 
															turbine.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Photovoltaic power 
															generation employs 
															solar panels to 
															convert the energy 
															of sunlight into 
															direct current 
															electricity using 
															semiconductors that 
															exhibit the 
															photovoltaic effect. 
															With the increasing 
															demand for clean and 
															renewable energy 
															sources, the cost of 
															solar panel 
															production has been 
															decreasing while 
															photovoltaic 
															technology has been 
															advancing in recent 
															years. </font><p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="242" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/solar-panels.jpg" width="223" height="152"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Solar panels convert 
														sunlight 
														into electrical energy.&nbsp;
														</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Hydroelectric Energy</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Hydroelectricity 
															refers to 
															electricity produced 
															by the movement of 
															water.&nbsp; 
															Hydroelectric energy 
															is generated by 
															using the power of 
															flowing or falling 
															water to drive a 
															turbine directly.&nbsp; 
															This method accounts 
															for 16% of the 
															world's production 
															of electricity, 
															making it the most 
															widely used form of 
															renewable energy.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
															</font>
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333"><br>
															Large dams can 
															provide large 
															amounts of 
															hydroelectric power. 
															However, building 
															dams disrupts the 
															flow of rivers and 
															destroys habitats, 
															and can therefore 
															have negative 
															effects on an 
															ecosystem. </font>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="349" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/hydroelectric.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Hydroelectric power 
														systems convert the 
														mechanical energy of 
														moving water 
														into electrical energy.&nbsp;
														</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Tidal Energy</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Tidal energy is a 
															form of 
															hydroelectric energy 
															that converts the 
															energy of the ocean 
															tides into 
															electricity. Tides 
															are the regular 
															rising and lowering 
															of sea levels 
															created by the 
															gravitational 
															effects of the sun 
															and the moon on 
															Earth. Such tidal 
															movements of water 
															can be harnessed to 
															drive turbines.</font><p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Wind Energy</font></p>
											<p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Wind can be used to 
															drive wind turbines 
															that generate 
															electrical energy.<br>
&nbsp; <br>
															Large scale 
															harnessing of wind 
															energy may be 
															achieved through 
															wind farms. A wind 
															farm is a system of 
															hundreds of 
															individual 
															wind-driven turbines 
															connected to an 
															electric power 
															transmission 
															network. </font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">
															Offshore wind farms, 
															which are wind farms 
															constructed out in 
															the sea, offer 
															steadier and 
															stronger wind power 
															than onshore wind 
															farms.&nbsp; They 
															are, however, more 
															costly to construct.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 120px; margin-right: 100px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
															<br>
															Wind power is 
															abundant, renewable, 
															vastly distributed, 
															and clean, making it 
															a good alternative 
															to non-renewable 
															fossil fuels.</font><p style="margin-left: 120px; margin-right: 100px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="293" cellspacing="0" cellpadding="0" style="margin-left: 120; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/wind-turbines.jpg" width="213" height="167"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Wind turbines convert 
														mechanical energy from 
														the wind into electrical 
														energy.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:120px; margin-right:100px" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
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
								<img border="0" src="../images/lessons-14-bottom.jpg" width="800" ></td>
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