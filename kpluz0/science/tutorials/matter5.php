<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>


<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Matter and its Properties - Tutorials - SciencePluz.com</title>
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
		<table border="0" width="800" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table61">
					<tr>
						<td colspan="3">
						<img border="0" src="../images/tutorials-top.jpg"></td>
					</tr>
					<tr>
						<td background="../images/tutorials-left.jpg" valign="top" width="94">
						&nbsp;</td>
						<td background="../images/tutorials-middle.jpg" height="644" valign="top" width="613">
						<div align="center">
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 45px">
									<img border="0" src="images/note-matter.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:42px">
											<a href="matter-what-is3.php">
											<img border="0" id="matter-home25"  src="../tutorials/images/mattera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'matter-home25', /*url*/'images/matterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'matter-home25', /*url*/'images/mattera.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<a href="matter-states3.php">
											<img border="0" id="states-home26"  src="../tutorials/images/statesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'states-home26', /*url*/'images/statesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'states-home26', /*url*/'images/statesa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<a href="matter-state-changes4.php">
											<img border="0" id="state-changes-home27"  src="../tutorials/images/state-changesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'state-changes-home27', /*url*/'images/state-changesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'state-changes-home27', /*url*/'images/state-changesa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:42px">
											<a href="matter-properties1.php">
											<img border="0" id="properties-home29"  src="../tutorials/images/propertiesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'properties-home29', /*url*/'images/propertiesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'properties-home29', /*url*/'images/propertiesa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="matter-elements-compounds.php">
											<img border="0" id="elements-compounds-home31"  src="../tutorials/images/elements-compoundsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elements-compounds-home31', /*url*/'images/elements-compoundsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elements-compounds-home31', /*url*/'images/elements-compoundsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="matter-elements-mixtures.php">
											<img border="0" id="mixtures-home30"  src="../tutorials/images/mixturesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mixtures-home30', /*url*/'images/mixturesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mixtures-home30', /*url*/'images/mixturesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:42px">
											<a href="matter-atoms-molecules4.php">
											<img border="0" id="atom-home30"  src="../tutorials/images/atoma.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'atom-home30', /*url*/'images/atomb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'atom-home30', /*url*/'images/atoma.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<a href="matter-periodic-table.php">
											<img border="0" id="periodic-table-home31"  src="../tutorials/images/periodic-tablea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'periodic-table-home31', /*url*/'images/periodic-tableb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'periodic-table-home31', /*url*/'images/periodic-tablea.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<a href="matter-base-acid.php">
											<img border="0" id="acid-home32"  src="../tutorials/images/acida.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'acid-home32', /*url*/'images/acidb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'acid-home32', /*url*/'images/acida.jpg')"></a>&nbsp;</a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:42px">
											<a href="matter-chemical-bonds.php"><img border="0" id="bonding-home30"  src="../tutorials/images/bondinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'bonding-home30', /*url*/'images/bondingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'bonding-home30', /*url*/'images/bondinga.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<img border="0" id="reactions-home32"  src="../tutorials/images/reactionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'reactions-home32', /*url*/'images/reactionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'reactions-home32', /*url*/'images/reactionsa.jpg')"></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 42px">
											&nbsp;</a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									&nbsp;</td>
									<td width="204" align="center">
									<p style="margin-top: 10px; margin-bottom: 40px">
									<a href="home-tutorials.php">
											<img border="0" id="backt-home32"  src="../tutorials/images/backta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'backt-home32', /*url*/'images/backtb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'backt-home32', /*url*/'images/backta.jpg')"></a></td>
									<td width="205" align="center">
									&nbsp;</td>
								</tr>
								</table>
						</div>
						</td>
						<td background="../images/tutorials-right.jpg" height="644" valign="top" width="93">
						&nbsp;</td>
					</tr>
					<tr>
						<td colspan="3">
						<img border="0" src="../images/tutorials-bottom.jpg"></td>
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