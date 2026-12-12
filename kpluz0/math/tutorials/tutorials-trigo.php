<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Trigonometry Tutorials - MathPluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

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
		<table border="0" width="800" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="800" cellspacing="0" cellpadding="0" id="table61">
					<tr>
						<td colspan="3" width="800">
						<img border="0" src="images/tutorials-trigo-top.jpg"></td>
					</tr>
					<tr>
						<td background="images/tutorials-hs-left.jpg" valign="top" width="75">
						&nbsp;</td>
						<td background="images/tutorials-hs-middle.jpg" height="566" valign="top" width="656">
						<div align="center">
							<table border="0" width="655" cellspacing="0" cellpadding="0" id="table116">
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-angles.php">
											<img border="0" id="post-11-home17"  src="../tutorials/images/trigo-anglesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home17', /*url*/'images/trigo-anglesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home17', /*url*/'images/trigo-anglesa.jpg')"></a></td>
									<td width="218" align="center">
											<a href="trigo-angles-rel.php">
											<img border="0" id="post-11-home32"  src="../tutorials/images/trigo-angle-rela.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home32', /*url*/'images/trigo-angle-relb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home32', /*url*/'images/trigo-angle-rela.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-right: 15px; margin-left:5px">
											<a href="trigo-triangles.php">
											<img border="0" id="post-11-home33"  src="../tutorials/images/trigo-trianglesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home33', /*url*/'images/trigo-trianglesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home33', /*url*/'images/trigo-trianglesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-triangle-congruences.php">
											<img border="0" id="post-11-home34"  src="../tutorials/images/trigo-triangle-conga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home34', /*url*/'images/trigo-triangle-congb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home34', /*url*/'images/trigo-triangle-conga.jpg')"></a></td>
									<td width="218" align="center">
											<a href="trigo-pythagorean.php">
											<img border="0" id="post-11-home18"  src="../tutorials/images/trigo-pythagoreana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home18', /*url*/'images/trigo-pythagoreanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home18', /*url*/'images/trigo-pythagoreana.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-left: 5px; margin-right: 15px">
											<a href="trigo-functions.php">
											<img border="0" id="post-11-home20"  src="../tutorials/images/trigo-functionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home20', /*url*/'images/trigo-functionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home20', /*url*/'images/trigo-functionsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-solving-right-tri.php">
											<img border="0" id="post-11-home21"  src="../tutorials/images/trigo-solv-rtria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home21', /*url*/'images/trigo-solv-rtrib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home21', /*url*/'images/trigo-solv-rtria.jpg')"></a></td>
									<td width="218" align="center">
											<a href="trigo-angle-elev-dep.php">
											<img border="0" id="post-11-home22"  src="../tutorials/images/trigo-elev-depa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home22', /*url*/'images/trigo-elev-depb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home22', /*url*/'images/trigo-elev-depa.jpg')"></a></td>
									<td width="219" align="center">
											<a href="trigo-radian.php">
											<img border="0" id="post-11-home27"  src="../tutorials/images/trigo-radiana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home27', /*url*/'images/trigo-radianb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home27', /*url*/'images/trigo-radiana.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-arc-length.php">
											<img border="0" id="post-11-home25"  src="../tutorials/images/trigo-arc-lengtha.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home25', /*url*/'images/trigo-arc-lengthb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home25', /*url*/'images/trigo-arc-lengtha.jpg')"></a></td>
									<td width="218" align="center">
									<a href="trigo-sector-area.php">
											<img border="0" id="post-11-home26"  src="../tutorials/images/trigo-sector-areaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home26', /*url*/'images/trigo-sector-areab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home26', /*url*/'images/trigo-sector-areaa.jpg')"></a></td>
									<td width="219" align="center">
											<a href="trigo-linear-angular.php">
											<img border="0" id="post-11-home28"  src="../tutorials/images/trigo-linear-angulara.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home28', /*url*/'images/trigo-linear-angularb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home28', /*url*/'images/trigo-linear-angulara.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-circular-functions.php">
											<img border="0" id="post-11-home29"  src="../tutorials/images/trigo-circ-funca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home29', /*url*/'images/trigo-circ-funcb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home29', /*url*/'images/trigo-circ-funca.jpg')"></a></td>
									<td width="218" align="center">
									<a href="trigo-func-common-angles.php">
											<img border="0" id="post-11-home30"  src="../tutorials/images/trigo-circ-commona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home30', /*url*/'images/trigo-circ-commonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home30', /*url*/'images/trigo-circ-commona.jpg')"></a></td>
									<td width="219" align="center">
											<a href="trigo-identities.php">
											<img border="0" id="post-11-home31"  src="../tutorials/images/trigo-identitiesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home31', /*url*/'images/trigo-identitiesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home31', /*url*/'images/trigo-identitiesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-sum-diff-identities.php">
											<img border="0" id="post-11-home38"  src="../tutorials/images/trigo-sumdiff-ida.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home38', /*url*/'images/trigo-sumdiff-idb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home38', /*url*/'images/trigo-sumdiff-ida.jpg')"></a></td>
									<td width="218" align="center">
											<a href="trigo-double-identities.php">
											<img border="0" id="post-11-home39"  src="../tutorials/images/trigo-double-angle-ida.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home39', /*url*/'images/trigo-double-angle-idb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home39', /*url*/'images/trigo-double-angle-ida.jpg')"></a></td>
									<td width="219" align="center">
											<a href="trigo-half-identities.php">
											<img border="0" id="post-11-home40"  src="../tutorials/images/trigo-half-angle-ida.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home40', /*url*/'images/trigo-half-angle-idb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home40', /*url*/'images/trigo-half-angle-ida.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">
											<a href="trigo-sine-law.php">
											<img border="0" id="post-11-home23"  src="../tutorials/images/trigo-sine-lawa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home23', /*url*/'images/trigo-sine-lawb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home23', /*url*/'images/trigo-sine-lawa.jpg')"></a></td>
									<td width="218" align="center">
									<a href="trigo-cosine-law.php">
											<img border="0" id="post-11-home19"  src="../tutorials/images/trigo-cosine-lawa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home19', /*url*/'images/trigo-cosine-lawb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home19', /*url*/'images/trigo-cosine-lawa.jpg')"></a></td>
									<td width="219" align="center">
									<a href="trigo-solving-oblique-tri.php">
											<img border="0" id="post-11-home24"  src="../tutorials/images/trigo-solv-otria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home24', /*url*/'images/trigo-solv-otrib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home24', /*url*/'images/trigo-solv-otria.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 25px">&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 25px; margin-bottom: 25px">
											<a href="tutorials-high.php">
											<img border="0" id="back-hs-home19"  src="../tutorials/images/back-hsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'back-hs-home19', /*url*/'images/back-hsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'back-hs-home19', /*url*/'images/back-hsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="218" align="center">
									&nbsp;</td>
									<td width="219" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="998" align="center" colspan="3">
									<p style="margin-top:0; margin-bottom:0">
									<img border="0" src="images/tutorials-hs-bottom.jpg" width="655" height="68"></td>
								</tr>
							</table>
						</div>
						</td>
						<td background="images/tutorials-hs-right.jpg" height="566" valign="top" width="69">
						&nbsp;</td>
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