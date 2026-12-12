<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Primary, Secondary, Tertiary Colors - MathPluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/math-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900"cellspacing="0" cellpadding="0" id="table7">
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
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Primary, Secondary, Tertiary Colors</font></span>
								&nbsp;<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The
											</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
											primary</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											colors are red, blue, and yellow.&nbsp;&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<font face="Arial" style="font-size: 30pt; font-weight: 700" color="#990000">
													RED</font></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red13.jpg" width="200" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212" style="border: 1px solid #C0C0C0">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red04.jpg" width="162" height="200"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red15.jpg" width="200" height="177" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red19.jpg" width="200" height="174" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red02.jpg" width="187" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/red18.jpg" width="200" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#0000B3">
													BLUE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu02.jpg" width="178" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu10.jpg" width="200" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu13.jpg" width="200" height="199" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu11.jpg" width="200" height="133" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu07.jpg" width="163" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/blu20.jpg" width="200" height="138" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#F9C700">
													YELLOW</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel18.jpg" width="200" height="171" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel06.jpg" width="198" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel16.jpg" width="200" height="172" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel14.jpg" width="200" height="143" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel21.jpg" width="203" height="149" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/yel17.jpg" width="200" height="172" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											If you mix equal amounts of two 
											primary colors, you will get a 
											secondary color.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The
											</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
											secondary</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											colors are green, orange, and 
											purple.&nbsp;&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#005900">
													GREEN</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre12.jpg" width="200" height="124"></td>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre24.jpg" width="185" height="196" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre20.jpg" width="200" height="165" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre19.jpg" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre09.jpg" width="186" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/gre18.jpg" width="200" height="141"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#FF3300">
													ORANGE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora02.jpg" width="200" height="191" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora14.jpg" width="200" height="190" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora10.jpg" width="156" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora12.jpg" width="185" height="166" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora13.jpg" width="200" height="161" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/ora03.jpg" width="200" height="179" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#800080">
													PURPLE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio05.jpg" width="178" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio09.jpg" width="104" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio04.jpg" width="150" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio03.jpg" width="200" height="159"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio10.jpg" width="225" height="148" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/vio08.jpg" width="200" height="158"></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											If you mix equal amounts of a 
											primary color and a 
											secondary color, you will get a 
											tertiary color.
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The
											</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
											tertiary</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											colors are red-orange, 
											yellow-orange, yellow-green, 
											blue-green, blue-purple, and 
											red-purple.&nbsp;&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#FD1E23">
													RED-ORANGE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro03.jpg" width="200" height="183"></td>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro05.jpg" width="167" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro07.jpg" width="165" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro04.jpg" width="200" height="138" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro02.jpg" width="200" height="161" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/ro01.jpg" width="192" height="153"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#FF9900">
													YELLOW-ORANGE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo02.jpg" width="200" height="160" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo05.jpg" width="180" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo07.jpg" width="191" height="161" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo03.jpg" width="182" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo06.jpg" width="200" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yo04.jpg" width="200" height="160"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#00CC00">
													YELLOW-GREEN</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg05.jpg" width="169" height="187" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg03.jpg" width="206" height="171"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg02.jpg" width="200" height="125" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg06.jpg" width="200" height="196" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg01.jpg" width="193" height="192" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/yg07.jpg" width="159" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="660" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#036355">
													BLUE-GREEN</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="220">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg01.jpg" width="182" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="220">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg04.jpg" width="157" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="220">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg05.jpg" width="172" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="220">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg07.jpg" width="200" height="176" style="border: 1px solid #C0C0C0"></td>
													<td width="220">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg03.jpg" width="200" height="115"></td>
													<td width="220">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bg02.jpg" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#5503C9">
													BLUE-PURPLE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="213">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv03.jpg" width="200" height="185" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv07.jpg" width="180" height="163"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv02.jpg" width="180" height="180" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv05.jpg" width="141" height="200" style="border: 1px solid #C0C0C0"></td>
													<td width="213">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv06.jpg" width="200" height="133"></td>
													<td width="214">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/bv04.jpg" width="200" height="155" style="border: 1px solid #C0C0C0"></td>
												</tr>
											</table>
											<p>&nbsp;</p>
											<table border="0" width="640" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td colspan="3">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 30pt" color="#CC0099">
													RED-PURPLE</font></span></td>
												</tr>
												<tr>
													<td colspan="3">
													&nbsp;</td>
												</tr>
												<tr>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv08.jpg" width="179" height="183"></td>
													<td width="212">
													<p align="center" style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv01.jpg" width="192" height="144"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv03.jpg" width="178" height="200" style="border: 1px solid #C0C0C0"></td>
												</tr>
												<tr>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv05.jpg" width="200" height="128" style="border: 1px solid #C0C0C0"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv02.jpg" width="200" height="159"></td>
													<td width="212">
													<p style="margin-top: 10px; margin-bottom: 10px">
													<img border="0" src="../images/colors/tertiary/rv07.jpg" width="203" height="159"></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
										</div>
								<p>&nbsp;</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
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
        	<a href="../modules/math-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>