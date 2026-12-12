<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Atoms and Molecules - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">Atoms and Molecules</font></span><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levelr.jpg" width="144" height="105"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Look at the objects around you.&nbsp; 
											All of them are made up of smaller 
											parts.&nbsp; And all of their 
											smaller parts are also made up of 
											smaller parts, which are also made 
											up of smaller parts, and so on.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If we keep on breaking these smaller 
											parts into its smaller parts, at 
											what point will we get a part that 
											can no longer be broken into a 
											smaller part, without ending up with 
											a part that's different from the 
											larger part? </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											
											
											
											
											
											&nbsp;
															&nbsp;
															</font>
															</p>
											<div align="left">
												<table border="0" width="318" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/matter1.jpg" width="205" height="179"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														All objects are made up 
														of smaller parts, which 
														are also made up of 
														smaller parts, and so 
														on.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A material is either an element or a 
											compound. The smallest part or 
											building block that makes up a 
											material is either an atom or a 
											molecule, depending on whether it is 
											an element or a compound.&nbsp;
											Atoms and molecules are very, very 
											tiny particles, so a small block of 
											matter may contain trillions of 
											trillions (1 followed by 24 zeroes) 
											of them!</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If the material is an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											element</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											such iron, gold, or silver, then its 
											smallest building block is an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											atom</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											This means that each element is made 
											up of atoms, all of which are of the 
											same kind.&nbsp; Thus, a block of
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											copper</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(copper is an element) will be made 
											up of nothing but copper atoms. A single atom of an element has the 
											same properties as the bigger chunk 
											of element where it came from.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											
											
											
											
											
											&nbsp;
															&nbsp;
															</font>
															</p>
											<div align="left">
												<table border="0" width="318" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/elements1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Elements are made up of 
														a single kind of atoms. 
														Iron, gold, and silver 
														are examples of 
														elements.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If the material is a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											compound</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											such as water or salt, then its 
											smallest building block is a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											molecule</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											A compound is a material that is 
											composed of two or more elements.&nbsp; 
											For example, water is a compound of 
											the elements hydrogen and oxygen. 
											Table salt, or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sodium chloride</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											is a compound of the elements sodium 
											an chlorine. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											
											
											
											
											
											&nbsp;
															&nbsp;
															</font>
															</p>
											<div align="left">
												<table border="0" width="363" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/compounds1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Compounds are made up of 
														molecules. Salt and 
														vinegar are two examples 
														of common compounds.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">The molecule of a compound is just a 
											group of atoms from two or more 
											different elements, bonded to each 
											other in a certain way.&nbsp; The 
											molecule of water, for example, 
											consists of two hydrogen atoms 
											bonded to one oxygen atom.&nbsp; 
											This is why water's chemical formula 
											is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											H<sub>2</sub>O</font><font face="Arial" style="font-size: 13pt" color="#333333">. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">A 
											single molecule of a compound has 
											the same properties as the bigger 
											chunk of compound where it came 
											from.&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											
											
											
											
											
											&nbsp;
															&nbsp;
															</font>
															</p>
											<div align="left">
												<table border="0" width="318" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/molecule-water.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The water molecule 
														consists of two hydrogen 
														atoms bonded to one 
														oxygen atom.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															All objects are 
															therefore made 
															up of either atoms or 
															molecules.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/leveln.jpg" width="144" height="105"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															All matter is made 
															up of either atoms or 
															molecules.&nbsp; A
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															molecule</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is just a group of 
															atoms that are 
															chemically bonded to 
															each other.&nbsp;&nbsp;
															Thus, atoms are 
															the basic building 
															blocks of matter.&nbsp; However, an atom is 
															made up of even 
															smaller particles.&nbsp; 
															What does an atom 
															really look like?</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Nobody has actually 
															seen an atom yet 
															because it is too 
															small.&nbsp; 
															However, many 
															special instruments 
															have allowed 
															scientists to come 
															up with models that 
															describe atoms.&nbsp; 
															One basic model that 
															is still widely used 
															today is the Bohr 
															model of the atom, 
															which was developed 
															by Niels Bohr in 
															1915.&nbsp;&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
															</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<span style="text-decoration: underline">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											The Bohr</font></span><font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080"> 
											Model of the Atom</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The Bohr Model of the atom is a 
											'planetary model' that presents the 
											atom as being composed of a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nucleus</font><font face="Arial" style="font-size: 13pt" color="#333333">
											at the center, around which 
											negatively charged particles called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrons</font><font face="Arial" style="font-size: 13pt" color="#333333">
											orbit in much the same way as 
											planets revolve around the sun. <br>
&nbsp;&nbsp; <br>
											The nucleus is the dense part of the 
											atom. It consists of positively 
											charged particles called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											protons</font><font face="Arial" style="font-size: 13pt" color="#333333">
											and neutrally 
											charged particles called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											neutrons</font><font face="Arial" style="font-size: 13pt" color="#333333">. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											
											
											
											
											
											&nbsp;&nbsp;&nbsp;
															</font>
															</p>
											<div align="left">
												<table border="0" width="374" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/bohr-model.jpg" width="275" height="264"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The </font>
														<font face="Arial" style="font-size: 11pt; font-weight:700" color="#800080">
														Bohr Model of the Atom</font><font face="Arial" style="font-size: 11pt" color="#444444">
														shows negatively charged 
														electrons orbiting the 
														positively charged 
														nucleus.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The picture of the 
											Bohr model shown above is not drawn 
											to scale, since in reality the 
											diameter of an atom's nucleus is 
											about 100,000 times smaller than 
											that of the whole atom. Furthermore, 
											the electrons are 
											so small that they can be 
											practically just considered as point 
											particles.<br>
&nbsp; <br>
											The electrons can only orbit the nucleus 
											at certain distances from the 
											nucleus. Thus, the distance of any 
											electron from the nucleus can not 
											take any value. An electron is only 
											allowed to take one of specific 
											values of allowed distances.&nbsp; 
											The allowed distance of an electron 
											from the nucleus is said to be </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'quantized'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											i.e., it can only have a discrete 
											numerical value.<br>
&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp; <br>
											The distance of the electron from 
											the nucleus is a measure of its 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">energy</font><font face="Arial" style="font-size: 13pt" color="#333333">, i.e., electrons with high 
											energies are farther away from the 
											nucleus. The energy of 
											an electron can not be any value, 
											just like the electron's distance 
											from the nucleus. It can only take 
											one of specific values allowed for 
											its atom.&nbsp; Electron energy, 
											therefore, is also </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'quantized'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Electrons can transfer from 
											one allowed orbit radius to another.&nbsp; To go 
											farther away from the nucleus, an 
											electron must first absorb energy.&nbsp; 
											To go nearer the nucleus, it must 
											first release some of its energy.&nbsp;&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The amount of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											energy</font><font face="Arial" style="font-size: 13pt" color="#333333">
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											absorbed</font><font face="Arial" style="font-size: 13pt" color="#333333">
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											released</font><font face="Arial" style="font-size: 13pt" color="#333333">
											by the electron
											depends on which orbit radius the 
											electron is transferring to and 
											which orbit radius it is 
											transferring from.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The Bohr Model is not adequate to 
											accurately describe the atom as we 
											know it today, but it is good enough 
											to allow young students to imagine 
											what an atom is.&nbsp; </font></p>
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