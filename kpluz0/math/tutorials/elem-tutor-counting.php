<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Basic Addition - MathPluz.com</title>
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
								<td height="128" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 60px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Learning to Count</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="640" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="213">
														<img border="0" src="../images/objects/countobj1.jpg"></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj2.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj2.jpg"></td>
																</tr>
															</table>
														</div>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<div align="center">
															<table border="0" width="80%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj4.jpg" width="53" height="100"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj4.jpg" width="53" height="100"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj4.jpg" width="53" height="100"></td>
																</tr>
															</table>
														</div>
														</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<font face="Arial" style="font-size: 50pt; font-weight: 700" color="#800080">
														1</font></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<font face="Arial" style="font-size: 50pt; font-weight: 700" color="#800080">
														2</font></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<font face="Arial" style="font-size: 50pt; font-weight: 700" color="#800080">
														3</font></td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<div align="center">
															<table border="0" width="75%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj3.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj3.jpg"></td>
																</tr>
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj3.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj3.jpg"></td>
																</tr>
															</table>
														</div>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<div align="center">
															<table border="0" width="90%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj5.jpg" width="59" height="90"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj5.jpg" width="59" height="90"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj5.jpg" width="59" height="90"></td>
																</tr>
																</table>
														<div align="center">
															<table border="0" width="60%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj5.jpg" width="59" height="90"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj5.jpg" width="59" height="90"></td>
																</tr>
																</table>
														</div>
														</div>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<div align="center">
															<table border="0" width="75%" cellspacing="0" cellpadding="0">
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																</tr>
																<tr>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																	<td align="center">
																	<img border="0" src="../images/objects/countobj6.jpg"></td>
																</tr>
															</table>
														</div>
														</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 50pt">
														4</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 50pt">
														5</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 50pt">
														6</font></span></td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<table border="0" width="80%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
																<td align="center" width="67">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
															</tr>
															</table>
														<table border="0" width="65%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
															</tr>
															<tr>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
																<td align="center" width="66">
																<img border="0" src="../images/objects/countobj7.jpg"></td>
															</tr>
															</table>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<table border="0" width="80%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
															</tr>
															</table>
														<table border="0" width="65%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj12.jpg" width="53" height="80"></td>
															</tr>
															</table>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<table border="0" width="90%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj10.jpg"></td>
															</tr>
														</table>
														</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														7</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														8</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														9</font></span></td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">&nbsp;</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<table border="0" width="90%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
															</tr>
															</table>
														<table border="0" width="65%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj8.jpg"></td>
															</tr>
															</table>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<table border="0" width="90%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
															</tr>
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
															</tr>
															</table>
														<table border="0" width="60%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj11.jpg" width="55" height="54"></td>
															</tr>
															</table>
														</td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<table border="0" width="80%" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
															</tr>
															<tr>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
															</tr>
															<tr>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
															</tr>
															<tr>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
																<td align="center">
																<p style="margin-top: 2px">
																<img border="0" src="../images/objects/countobj9.jpg" width="35" height="50"></td>
															</tr>
															</table>
														</td>
													</tr>
													<tr>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														10</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="213">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														11</font></span></td>
														<td align="center" width="20">&nbsp;</td>
														<td align="center" width="214">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 50pt" color="#800080">
														12</font></span></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj13.jpg" style="border: 1px solid #C0C0C0" width="252" height="165"></td>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj14.jpg" style="border: 1px solid #C0C0C0" width="252" height="165"></td>
													</tr>
													<tr>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														13</font></span></td>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														14</font></span></td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320" valign="bottom">
														<img border="0" src="../images/objects/countobj15.jpg" style="border: 1px solid #C0C0C0"></td>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj16.jpg" width="250" height="216" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														15</font></span></td>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														16</font></span></td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj17.jpg" width="250" height="216" style="border: 1px solid #C0C0C0"></td>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj18.jpg" width="250" height="216" style="border: 1px solid #C0C0C0"></td>
													</tr>
													<tr>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														17</font></span></td>
														<td align="center" width="320">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														18</font></span></td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">&nbsp;</td>
														<td align="center" width="320">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj19.jpg" style="border: 1px solid #C0C0C0"></td>
														<td align="center" width="320">
														<img border="0" src="../images/objects/countobj20.jpg" style="border: 1px solid #C0C0C0" width="250" height="216"></td>
													</tr>
													<tr>
														<td align="center" width="320">
														<p style="margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														19</font></span></td>
														<td align="center" width="320">
														<p style="margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 45pt" color="#800080">
														20</font></span></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
										</div>
										</td>
							</tr>
							<tr>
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