<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Names of Plants - Tutorials - SciencePluz.com</title>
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
<style>
<!--
body{behavior:url("/w/static-1.23wmf8/skins/vector/csshover.min.htc")}-->
</style>
</head>

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/science-menu.php">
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
								<td  valign="top" background="../../images/lessons-gen-content.jpg">
								<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">Names of Plants</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/banana.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/coconut.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/papaya.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/mango.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/rice.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/corn.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/eggplant.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/okra.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cucumber.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/tomato.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/ampalaya.jpg" width="192" height="286"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/potato.jpg" width="248" height="231"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/carrot.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/garlic.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/onion.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cabbage.jpg" width="248" height="250"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/lettuce.jpg" width="214" height="258"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/turnip.jpg" width="232" height="279"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/pineapple.jpg" width="248" height="233"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/string-beans.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/guava.jpg" width="197" height="284"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/peanut.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/pumpkin.jpg" width="259" height="233"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/orange.jpg" width="192" height="282"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/apple.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cherry.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/water-lily.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/rose.jpg" width="191" height="260"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/gumamela.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/daisy.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/fern.jpg" width="242" height="227"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/tulip.jpg" width="181" height="258"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/levela.jpg" width="144" height="105"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/broccoli.jpg" width="266" height="223"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/oregano.jpg" width="197" height="279"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/rosemary.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cauliflower.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/chili.jpg"></td>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/turmeric.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/calamansi.jpg" width="207" height="278"></td>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/water-lotus.jpg" width="249" height="235"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/water-hyacinth.jpg"></td>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/plants/mint.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/thyme.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/basil.jpg" width="236" height="224"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/bromeliad.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/conifer.jpg" width="189" height="271"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/strawberry.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/sampaguita.jpg"></td>
													</tr>
													
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" >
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
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>