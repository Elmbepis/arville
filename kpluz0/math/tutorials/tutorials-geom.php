<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Geometry Tutorials - MathPluz.com</title>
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
						<img border="0" src="images/tutorials-geom-top.jpg"></td>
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
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 25px">
									<img border="0" src="images/note-postulates.jpg" width="236" height="102"></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="geom-postulate-01.php">
											<img border="0" id="post-1-home12"  src="../tutorials/images/geom-post-1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-1-home12', /*url*/'images/geom-post-1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-1-home12', /*url*/'images/geom-post-1a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="geom-postulate-02.php">
											<img border="0" id="post-2-home13"  src="../tutorials/images/geom-post-2a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-2-home13', /*url*/'images/geom-post-2b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-2-home13', /*url*/'images/geom-post-2a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="geom-postulate-03.php">
											<img border="0" id="post-3-home14"  src="../tutorials/images/geom-post-3a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-3-home14', /*url*/'images/geom-post-3b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-3-home14', /*url*/'images/geom-post-3a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="geom-postulate-04.php">
											<img border="0" id="post-4-home14"  src="../tutorials/images/geom-post-4a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-4-home14', /*url*/'images/geom-post-4b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-4-home14', /*url*/'images/geom-post-4a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="geom-postulate-05.php">
											<img border="0" id="post-5-home15"  src="../tutorials/images/geom-post-5a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-5-home15', /*url*/'images/geom-post-5b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-5-home15', /*url*/'images/geom-post-5a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="geom-postulate-06.php">
											<img border="0" id="post-6-home16"  src="../tutorials/images/geom-post-6a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-6-home16', /*url*/'images/geom-post-6b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-6-home16', /*url*/'images/geom-post-6a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="geom-postulate-07.php">
											<img border="0" id="post-7-home14"  src="../tutorials/images/geom-post-7a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-7-home14', /*url*/'images/geom-post-7b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-7-home14', /*url*/'images/geom-post-7a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="geom-postulate-08.php">
											<img border="0" id="post-8-home15"  src="../tutorials/images/geom-post-8a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-8-home15', /*url*/'images/geom-post-8b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-8-home15', /*url*/'images/geom-post-8a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="geom-postulate-09.php">
											<img border="0" id="post-9-home16"  src="../tutorials/images/geom-post-9a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-9-home16', /*url*/'images/geom-post-9b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-9-home16', /*url*/'images/geom-post-9a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="geom-postulate-10.php">
											<img border="0" id="post-10-home14"  src="../tutorials/images/geom-post-10a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-10-home14', /*url*/'images/geom-post-10b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-10-home14', /*url*/'images/geom-post-10a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="geom-postulate-11.php">
											<img border="0" id="post-11-home15"  src="../tutorials/images/geom-post-11a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home15', /*url*/'images/geom-post-11b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home15', /*url*/'images/geom-post-11a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="geom-postulate-12.php">
											<img border="0" id="post-12-home16"  src="../tutorials/images/geom-post-12a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-12-home16', /*url*/'images/geom-post-12b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-12-home16', /*url*/'images/geom-post-12a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="geom-postulate-13.php">
											<img border="0" id="post-13-home13"  src="../tutorials/images/geom-post-13a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-13-home13', /*url*/'images/geom-post-13b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-13-home13', /*url*/'images/geom-post-13a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="geom-postulate-14.php">
											<img border="0" id="post-14-home14"  src="../tutorials/images/geom-post-14a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-14-home14', /*url*/'images/geom-post-14b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-14-home14', /*url*/'images/geom-post-14a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 25px">
									<img border="0" src="images/note-theorems.jpg"></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="theorem-001.php">
											<img border="0" id="post-11-home17"  src="../tutorials/images/geom-th-001a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home17', /*url*/'images/geom-th-001b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home17', /*url*/'images/geom-th-001a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="theorem-002.php">
											<img border="0" id="post-11-home23"  src="../tutorials/images/geom-th-002a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home23', /*url*/'images/geom-th-002b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home23', /*url*/'images/geom-th-002a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="theorem-003.php">
											<img border="0" id="post-11-home24"  src="../tutorials/images/geom-th-003a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home24', /*url*/'images/geom-th-003b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home24', /*url*/'images/geom-th-003a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="theorem-004.php">
											<img border="0" id="post-11-home25"  src="../tutorials/images/geom-th-004a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home25', /*url*/'images/geom-th-004b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home25', /*url*/'images/geom-th-004a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="theorem-005.php">
											<img border="0" id="post-11-home20"  src="../tutorials/images/geom-th-005a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home20', /*url*/'images/geom-th-005b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home20', /*url*/'images/geom-th-005a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="theorem-006.php">
											<img border="0" id="post-11-home21"  src="../tutorials/images/geom-th-006a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home21', /*url*/'images/geom-th-006b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home21', /*url*/'images/geom-th-006a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="theorem-007.php">
											<img border="0" id="post-11-home26"  src="../tutorials/images/geom-th-007a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home26', /*url*/'images/geom-th-007b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home26', /*url*/'images/geom-th-007a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="theorem-008.php">
											<img border="0" id="post-11-home22"  src="../tutorials/images/geom-th-008a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home22', /*url*/'images/geom-th-008b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home22', /*url*/'images/geom-th-008a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="theorem-009.php">
											<img border="0" id="post-11-home27"  src="../tutorials/images/geom-th-009a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home27', /*url*/'images/geom-th-009b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home27', /*url*/'images/geom-th-009a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="theorem-010.php">
											<img border="0" id="post-11-home18"  src="../tutorials/images/geom-th-010a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home18', /*url*/'images/geom-th-010b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home18', /*url*/'images/geom-th-010a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="theorem-011.php">
											<img border="0" id="post-11-home28"  src="../tutorials/images/geom-th-011a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home28', /*url*/'images/geom-th-011b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home28', /*url*/'images/geom-th-011a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="theorem-012.php">
											<img border="0" id="post-11-home29"  src="../tutorials/images/geom-th-012a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home29', /*url*/'images/geom-th-012b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home29', /*url*/'images/geom-th-012a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 20px; margin-bottom:20px">
									<a href="theorem-013.php">
											<img border="0" id="post-11-home30"  src="../tutorials/images/geom-th-013a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home30', /*url*/'images/geom-th-013b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home30', /*url*/'images/geom-th-013a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-bottom: 20px">
									<a href="theorem-014.php">
											<img border="0" id="post-11-home31"  src="../tutorials/images/geom-th-014a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home31', /*url*/'images/geom-th-014b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home31', /*url*/'images/geom-th-014a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-bottom: 20px">
									<a href="theorem-015.php">
											<img border="0" id="post-11-home32"  src="../tutorials/images/geom-th-015a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home32', /*url*/'images/geom-th-015b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home32', /*url*/'images/geom-th-015a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="218" align="center">
									<p style="margin-left: 20px; margin-bottom: 20px">
									<a href="theorem-016.php">
											<img border="0" id="post-11-home33"  src="../tutorials/images/geom-th-016a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home33', /*url*/'images/geom-th-016b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home33', /*url*/'images/geom-th-016a.jpg')"></a></td>
									<td width="218" align="center">
									<p style="margin-bottom: 20px">
									<a href="theorem-017.php">
											<img border="0" id="post-11-home34"  src="../tutorials/images/geom-th-017a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home34', /*url*/'images/geom-th-017b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home34', /*url*/'images/geom-th-017a.jpg')"></a></td>
									<td width="219" align="center">
									<p style="margin-bottom: 20px">
									<a href="theorem-018.php">
											<img border="0" id="post-11-home35"  src="../tutorials/images/geom-th-018a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'post-11-home35', /*url*/'images/geom-th-018b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'post-11-home35', /*url*/'images/geom-th-018a.jpg')"></a></td>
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