<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Elements and Compounds - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">
											Elements and Compounds</font></span><br/><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are two types 
															of pure substances 
															that make up matter: 
															elements and 
															compounds.&nbsp; An
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															element</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is a substance that 
															can not be broken 
															down into simpler 
															substances.&nbsp; A
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															compound</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															on the other hand,&nbsp; 
															is a substance 
															that's composed of 
															two or more kinds of 
															elements.&nbsp; An 
															element is therefore 
															simpler than a 
															compound.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Let's explore the&nbsp; 
															differences between 
															elements and 
															compounds.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											What is an</font></span><p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											element?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															An </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															element</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is a substance that 
															is in matter's
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															simplest</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															form.&nbsp; This 
															means that elements cannot 
											be broken down into simpler 
											substances.&nbsp; No other 
															substances are 
															simpler than an 
															element.&nbsp; There 
															are more than a 
															hundred kinds of 
															elements, some of 
															which are familiar 
															to people.&nbsp; 
															Many of them, 
															however, are rarely 
															heard in our 
															everyday lives.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															If you take a chunk 
															of an element and 
															try to break it down 
															into smaller parts, 
															you'll find that its 
															smaller parts will 
															have exactly the 
															same properties as 
															the original chunk 
															of that element.&nbsp; 
															Breaking down the 
															smaller parts&nbsp; 
															into smaller and 
															smaller parts will 
															yield the same 
															results.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Any piece of 
															element, no matter 
															how small it is, 
															will have the same 
															properties as any 
															other bigger chunk 
															of the same element.&nbsp; 
															If we don't stop 
															breaking down an 
															element into smaller 
															parts,&nbsp; we will 
															reach a point when 
															we'll just have a 
															single atom of that 
															element.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
															atom</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the smallest part 
															that you can have of 
															an element.&nbsp; A 
															single atom will 
															still have the same 
															properties as a 
															bigger piece of the 
															same element, but 
															breaking it down 
															further will just 
															give you some very 
															small particles that 
															are very different 
															from what we would 
															consider as a 
															'substance'.&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The particles that 
															make up an atom are 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															sub-atomic particles</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															These particles are 
															the negatively 
															charged </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															electron</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															the positively 
															charged </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															proton</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															and the neutrally 
															charged </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															neutron</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The protons and the 
															neutrons are 
															clustered together 
															in the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															nucleus</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															the central part of 
															the atom.&nbsp; The 
															electrons move 
															around this nucleus. 
															In its natural 
															state, an atom has 
															equal numbers of 
															electrons and 
															protons. We will 
															discuss in a 
															separate tutorial 
															how they make up an 
															atom of an element.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Each element 
															consists of only one 
															kind of atom.&nbsp; 
															Gold, which is an 
															element that's 
															familiar to people, 
															consists of nothing 
															but gold atoms. 
															Silver consists of 
															nothing but silver 
															atoms.&nbsp; Iron 
															consists of nothing 
															but iron atoms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Each kind of atom 
															differs from every 
															other kind of atom.&nbsp; 
															No two elements have 
															the same kind of 
															atom.&nbsp; If two 
															substances have 
															exactly the same 
															atoms, then they are 
															made up of the same 
															element.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
															Examples of Elements</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Each kind of element 
															has its own unique 
															set of physical and 
															chemical properties. 
															Here are 
															examples of elements 
															and some of their 
															characteristics:</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="808" cellspacing="0" cellpadding="0" style="margin-left: 45">
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-sodium.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Sodium (Na)</span></font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">1</span></font></span><font face="Arial" style="font-size: 24pt" color="#0033CC"><span style="font-weight: 700">1</span></font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															soft, silvery white, 
															highly reactive 
															metal with a good 
															electrical 
															conductivity</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100"><p style="margin-top: 10px; margin-bottom: 10px">
														<img border="0" src="images/elem-aluminum.jpg" style="margin-top: 40; margin-bottom: 40"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Aluminum (Al)</span></font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">13</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															silvery white, 
															ductile metal with a 
															low density and a 
															high chemical 
															reactivity</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-sulfur.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Sulfur (S)</span></font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">16</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															bright yellow 
															crystalline 
															non-metal that can 
															oxidize most metals</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-iron.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Iron (Fe)</span></font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">26</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															soft, lustrous 
															silvery gray
															metal with a 
															relatively low 
															melting point and a 
															high reactivity to 
															water and oxygen</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-nickel.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Nickel (Ni)</span></font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">28</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															hard, ductile, 
															silvery white 
															lustrous metal with 
															a slight golden 
															tinge</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-copper.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Copper (Cu)</span></font><font face="Arial" style="font-size: 24pt" color="#333333"> &nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">29</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															soft, ductile, 
															malleable, reddish 
															orange 
															metal 
															with high electrical 
															and thermal 
															conductivities</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-silver.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt" color="#800080">
															<span style="font-weight: 700">
															Silver (Ag)</span></font><font face="Arial" style="font-size: 24pt" color="#333333"> &nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">47</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															shiny, silvery, 
															and non-tarnishing 
															metal that's soft 
															and extremely 
															conductive</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-gold.jpg"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt; font-weight:700" color="#800080">
															Gold (Au)</font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">79</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															yellowish, shiny, 
															and non-tarnishing 
															metal that's dense, 
															soft, malleable, and 
															ductile</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-lead.jpg" width="102" height="100"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt; font-weight:700" color="#800080">
															Lead (Pb)</font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">
															82</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															a soft, malleable 
															heavy metal that 
															turns from bluish 
															white to dull gray 
															when exposed to air</font></p>
														</td>
													</tr>
													<tr>
														<td align="center" height ="100">
														<p style="margin-top: 40px; margin-bottom: 40px">
														<img border="0" src="images/elem-bismuth.jpg" width="115" height="104"></p>
														</td>
														<td width="590" align="center">
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" style="font-size: 24pt; font-weight:700" color="#800080">
															Bismuth (Bi)</font><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333">
															<span style="font-size: 24pt">Atomic Number:
															</span>
															</font>
															<span style="font-weight: 700">
															<font face="Arial" color="#0033CC">
															<span style="font-size: 24pt">
															83</span></font></span><font face="Arial" style="font-size: 24pt" color="#333333">&nbsp; </font></p>
														<p sizset="false" sizcache04484763431941159="59 130 57" style="margin:0 20px; " align="justify">
															<font face="Arial" color="#333333" size="5">
															a brittle, 
															silvery white, 
															diamagnetic poor 
															metal with a low 
															thermal conductivity</font></p>
														</td>
													</tr>
													</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Compounds</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											compound</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a pure substance that is composed 
											of two or more elements.&nbsp; 
											Compounds are formed by </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chemical reactions</font><font face="Arial" style="font-size: 13pt" color="#333333">
											between elements. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A compound may have properties that 
											are very different from its 
											constituent elements' properties.&nbsp; 
											For instance, water is formed from 
											the chemical reaction of two gases: 
											hydrogen and oxygen.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The basic 
											building blocks of compounds are not 
											atoms, but molecules.&nbsp;&nbsp;A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											molecule</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a group of atoms that are 
											chemically bonded to each other. The 
											molecule of a compound always has 
											two or more different kinds of 
											atoms.</font></p>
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
														atoms bonded with one 
														oxygen atom.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Chemical bonds</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are attractive forces that hold 
											atoms together in a molecule.&nbsp; 
											The three most common types of 
											chemical bonds are the ionic bond, 
											covalent bond, and metallic bond. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The type of chemical bond formed 
											between two atoms depends on the 
											kinds of atoms being bonded.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When a metal atom is bonding with 
											another metal atom, a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											metallic bond</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is formed. In a metallic type of 
											bonding, the electrons are 'free' to 
											move among the different atoms in 
											the material.&nbsp; The high 
											mobility of electrons in atoms 
											bonded by metallic bonds is the 
											reason why metals have a high 
											thermal and electrical conductivity.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ionic bond</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is formed between an atom that 
											accepts one or more electrons from 
											another atom that donates them.&nbsp; 
											The atom that accepted the electrons 
											becomes negatively charged, while 
											the atom that donated them becomes 
											positively charged.&nbsp; Their 
											opposite charges create the 
											attractive force between the atoms. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											covalent bond</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is formed between two non-metal 
											atoms that share electrons.&nbsp; 
											The most familiar compound whose 
											molecules have covalent bonds is 
											water.</font></p>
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