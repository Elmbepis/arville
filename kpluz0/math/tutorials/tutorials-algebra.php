<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Algebra Tutorials - MathPluz.com</title>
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
						<img border="0" src="images/tutorials-algebra-top.jpg" width="800" height="188"></td>
					</tr>
					<tr>
						<td background="images/tutorials-hs-left.jpg" valign="top" width="75">
						&nbsp;</td>
						<td background="images/tutorials-hs-middle.jpg" height="566" valign="top" width="656">
						<div align="center">
							<table border="0" width="655" cellspacing="0" cellpadding="0" id="table116">
								<tr>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-real-numbers.php">
											<img border="0" id="real-home12"  src="../tutorials/images/alg-reala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'real-home12', /*url*/'images/alg-realb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'real-home12', /*url*/'images/alg-reala.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
											<a href="../tutorials/alg-tutor-variables.php">
											<img border="0" id="variables-home13"  src="../tutorials/images/alg-variablesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'variables-home13', /*url*/'images/alg-variablesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'variables-home13', /*url*/'images/alg-variablesa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-add-terms.php">
											<img border="0" id="add-terms-home14"  src="../tutorials/images/alg-add-termsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'add-terms-home14', /*url*/'images/alg-add-termsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'add-terms-home14', /*url*/'images/alg-add-termsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-polynomials.php">
											<img border="0" id="polynomials-home15"  src="../tutorials/images/alg-polynomialsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'polynomials-home15', /*url*/'images/alg-polynomialsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'polynomials-home15', /*url*/'images/alg-polynomialsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-mult-mono.php">
											<img border="0" id="mult-terms-home15"  src="../tutorials/images/alg-mult-termsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mult-terms-home15', /*url*/'images/alg-mult-termsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mult-terms-home15', /*url*/'images/alg-mult-termsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-div-mono.php">
											<img border="0" id="div-terms-home16"  src="../tutorials/images/alg-div-termsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'div-terms-home16', /*url*/'images/alg-div-termsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'div-terms-home16', /*url*/'images/alg-div-termsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-exp-mono.php">
											<img border="0" id="exp-terms-home17"  src="../tutorials/images/alg-exp-termsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'exp-terms-home17', /*url*/'images/alg-exp-termsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'exp-terms-home17', /*url*/'images/alg-exp-termsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-mult-mono-bi.php">
											<img border="0" id="mult-mono-bin-home16"  src="../tutorials/images/alg-mult-mono-bina.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mult-mono-bin-home16', /*url*/'images/alg-mult-mono-binb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mult-mono-bin-home16', /*url*/'images/alg-mult-mono-bina.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-dist-mult.php">
											<img border="0" id="mult-dist-home14"  src="../tutorials/images/alg-mult-dista.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mult-dist-home14', /*url*/'images/alg-mult-distb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mult-dist-home14', /*url*/'images/alg-mult-dista.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-sq-bi.php">
											<img border="0" id="squaring-binomials-home15"  src="../tutorials/images/alg-squaring-binomialsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'squaring-binomials-home15', /*url*/'images/alg-squaring-binomialsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'squaring-binomials-home15', /*url*/'images/alg-squaring-binomialsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-mult-bi.php">
											<img border="0" id="mult-binomials-home19"  src="../tutorials/images/alg-mult-binomialsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mult-binomials-home19', /*url*/'images/alg-mult-binomialsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mult-binomials-home19', /*url*/'images/alg-mult-binomialsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-mult-bi-tri.php">
											<img border="0" id="mult-bi-tri-home17"  src="../tutorials/images/alg-mult-bi-tria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mult-bi-tri-home17', /*url*/'images/alg-mult-bi-trib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mult-bi-tri-home17', /*url*/'images/alg-mult-bi-tria.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-dist-div.php">
											<img border="0" id="div-dist-home18"  src="../tutorials/images/alg-div-dista.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'div-dist-home18', /*url*/'images/alg-div-distb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'div-dist-home18', /*url*/'images/alg-div-dista.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-common-mono.php">
											<img border="0" id="common-monomials-home16"  src="../tutorials/images/alg-common-monomialsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'common-monomials-home16', /*url*/'images/alg-common-monomialsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'common-monomials-home16', /*url*/'images/alg-common-monomialsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-diff-sq.php">
											<img border="0" id="diff-sq-home17"  src="../tutorials/images/alg-diff-sqa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'diff-sq-home17', /*url*/'images/alg-diff-sqb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'diff-sq-home17', /*url*/'images/alg-diff-sqa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-perf-sq-tri.php">
											<img border="0" id="perf-sq-tri-home18"  src="../tutorials/images/alg-perf-sq-tria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'perf-sq-tri-home18', /*url*/'images/alg-perf-sq-trib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'perf-sq-tri-home18', /*url*/'images/alg-perf-sq-tria.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-quad-tri.php">
											<img border="0" id="quadratic-tri-home17"  src="../tutorials/images/alg-quadratic-tria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'quadratic-tri-home17', /*url*/'images/alg-quadratic-trib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'quadratic-tri-home17', /*url*/'images/alg-quadratic-tria.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-rational.php">
											<img border="0" id="rational-home16"  src="../tutorials/images/alg-rationala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'rational-home16', /*url*/'images/alg-rationalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'rational-home16', /*url*/'images/alg-rationala.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-radicals.php">
											<img border="0" id="radicals-home17"  src="../tutorials/images/alg-radicalsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'radicals-home17', /*url*/'images/alg-radicalsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'radicals-home17', /*url*/'images/alg-radicalsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-cubing.php">
											<img border="0" id="cubing-home20"  src="../tutorials/images/alg-cubinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'cubing-home20', /*url*/'images/alg-cubingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'cubing-home20', /*url*/'images/alg-cubinga.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-equations.php">
											<img border="0" id="equations-home18"  src="../tutorials/images/alg-equationsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'equations-home18', /*url*/'images/alg-equationsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'equations-home18', /*url*/'images/alg-equationsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											<a href="../tutorials/alg-tutor-solving-1-var.php">
											<img border="0" id="solve-1-var-home16"  src="../tutorials/images/alg-solve-1-vara.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'solve-1-var-home16', /*url*/'images/alg-solve-1-varb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'solve-1-var-home16', /*url*/'images/alg-solve-1-vara.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
											<a href="../tutorials/alg-tutor-solving-2-var.php">
											<img border="0" id="solve-2-var-home18"  src="../tutorials/images/alg-solve-2-vara.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'solve-2-var-home18', /*url*/'images/alg-solve-2-varb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'solve-2-var-home18', /*url*/'images/alg-solve-2-vara.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											<a href="../tutorials/alg-tutor-solving-quadratic.php">
											<img border="0" id="solve-quadratic-home18"  src="../tutorials/images/alg-solve-quadratica.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'solve-quadratic-home18', /*url*/'images/alg-solve-quadraticb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'solve-quadratic-home18', /*url*/'images/alg-solve-quadratica.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px; margin-left:20px">
											&nbsp;</td>
									<td width="320" align="center">
									<p style="margin-top:20px; margin-bottom:30px">
											<a href="tutorials-high.php">
											<img border="0" id="back-hs-home19"  src="../tutorials/images/back-hsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'back-hs-home19', /*url*/'images/back-hsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'back-hs-home19', /*url*/'images/back-hsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px; margin-right:20px">
											&nbsp;</td>
								</tr>
								<tr>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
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