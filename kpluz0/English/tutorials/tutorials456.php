<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
	require '../../school-access-check-school.php';
	if ($mpluzschool=="yes"){header("Location: /logout.php");}
	
 	require '../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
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
	
	if (
		$pass != $validpass0 and $pass != $validpass1 and $pass != $validpass2 and $pass != $validpass3 and $pass != $validpass4 and $pass != $validpass5 
		and $pass != $validpass6 and $pass != $validpass7 and $pass != $validpass8 and $pass != $validpass9 and $pass != $validpass10
		) 
		
	{
	header("Location: /logout.php"); 
	}
	
	
}
//if there is no cookie, require a log-in
else
	{
	header("Location: /login.php"); 
	}
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>English Tutorials for all Grade Levels - EnglishPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" style="background-repeat: repeat-x; background-position: top left;" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/context-cluesb.jpg', /*url*/'images/vowels-short-longb.jpg', /*url*/'images/compound-wordsb.jpg', /*url*/'images/root-wordsb.jpg', /*url*/'images/word-multiple-meaningsb.jpg', /*url*/'images/blends-digraphsb.jpg', /*url*/'images/analogiesb.jpg', /*url*/'images/nounsb.jpg', /*url*/'images/nouns-countableb.jpg', /*url*/'images/nouns-sing-plub.jpg', /*url*/'images/nouns-uncountableb.jpg', /*url*/'images/nouns-abstractb.jpg', /*url*/'images/nouns-gendersb.jpg', /*url*/'images/nouns-collectiveb.jpg', /*url*/'images/nouns-possessiveb.jpg', /*url*/'images/nouns-concreteb.jpg', /*url*/'images/verbsb.jpg', /*url*/'images/verbs-actionb.jpg', /*url*/'images/verbs-transitiveb.jpg', /*url*/'images/verbs-intransitiveb.jpg', /*url*/'images/verbs-linkingb.jpg', /*url*/'images/verbs-stativeb.jpg', /*url*/'images/verbs-dynamicb.jpg', /*url*/'images/adjectivesb.jpg', /*url*/'images/adj-typesb.jpg', /*url*/'images/adj-degreesb.jpg', /*url*/'images/adj-orderb.jpg', /*url*/'images/adverbsb.jpg', /*url*/'images/adverbs-frequencyb.jpg', /*url*/'images/adverbs-placeb.jpg', /*url*/'images/adverbs-intensityb.jpg', /*url*/'images/adverbs-mannerb.jpg', /*url*/'images/adverbs-timeb.jpg', /*url*/'images/pronouns-personalb.jpg', /*url*/'images/pronouns-possessiveb.jpg', /*url*/'images/prepositionsb.jpg', /*url*/'images/prepositional-phrasesb.jpg', /*url*/'images/sentences-simpleb.jpg', /*url*/'images/sentences-compoundb.jpg', /*url*/'images/courteous-expressionsb.jpg', /*url*/'images/writing-signal-wordsb.jpg', /*url*/'images/forming-sentences-permb.jpg', /*url*/'images/forming-sentences-reqb.jpg', /*url*/'images/tensesb.jpg', /*url*/'images/tenses-pastb.jpg', /*url*/'images/tenses-presentb.jpg', /*url*/'images/tenses-futureb.jpg', /*url*/'images/simple-presentb.jpg', /*url*/'images/simple-present-expressionsb.jpg', /*url*/'images/verbs-regular-past-formsb.jpg', /*url*/'images/verbs-irregular-past-formsb.jpg', /*url*/'images/simple-present-sentb.jpg', /*url*/'images/story-sequence-organizersb.jpg', /*url*/'images/story-elementsb.jpg', /*url*/'images/reality-fantasyb.jpg', /*url*/'images/facts-opinionsb.jpg', /*url*/'images/deno-connob.jpg', /*url*/'images/sequencingb.jpg', /*url*/'images/inferring-character-traitsb.jpg', /*url*/'images/facts-opinions-newsb.jpg', /*url*/'images/facts-opinions-informb.jpg', /*url*/'images/cause-effectb.jpg', /*url*/'images/news-report-writingb.jpg', /*url*/'images/informational-textb.jpg', /*url*/'images/editorialb.jpg', /*url*/'images/classifying-ideasb.jpg%27/*url*/%27images/making-generalizationsb.jpg', /*url*/'images/sentences-complexb.jpg', /*url*/'images/forming-sentences-quesb.jpg', /*url*/'images/forming-sentences-direcb.jpg', /*url*/'images/forming-sentences-opinb.jpg', /*url*/'images/forming-sentences-assertb.jpg', /*url*/'images/elements-narrativeb.jpg', /*url*/'images/comparison-contrastb.jpg', /*url*/'nouns-plural-formsb.jpg', /*url*/'images/nouns-properb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="/home-english.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/logout.php">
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
						<img border="0" src="images/tutorials-top.jpg"></td>
					</tr>
					<tr>
						<td background="images/tutorials-left.jpg" valign="top" width="94">
						&nbsp;</td>
						<td background="images/tutorials-middle.jpg" height="427" valign="top" width="613">
						<div align="center">
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 45px; margin-bottom: 45px">
									<img border="0" src="images/note-vocabulary.jpg"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="context-clues.php">
											<img border="0" id="context-clues-home39"  src="images/context-cluesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'context-clues-home39', /*url*/'images/context-cluesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'context-clues-home39', /*url*/'images/context-cluesa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="vowels-short-long.php">
											<img border="0" id="vowels-short-long-home40"  src="images/vowels-short-longa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'vowels-short-long-home40', /*url*/'images/vowels-short-longb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'vowels-short-long-home40', /*url*/'images/vowels-short-longa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="compound-words.php">
											<img border="0" id="compound-words-home41"  src="images/compound-wordsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'compound-words-home41', /*url*/'images/compound-wordsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'compound-words-home41', /*url*/'images/compound-wordsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="roots-root-words-affixes.php">
											<img border="0" id="root-words-home41"  src="images/root-wordsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'root-words-home41', /*url*/'images/root-wordsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'root-words-home41', /*url*/'images/root-wordsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="words-multiple-meanings.php">
											<img border="0" id="word-multiple-meanings-home42"  src="images/word-multiple-meaningsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'word-multiple-meanings-home42', /*url*/'images/word-multiple-meaningsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'word-multiple-meanings-home42', /*url*/'images/word-multiple-meaningsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="consonant-blends-digraphs.php">
											<img border="0" id="blends-digraphs-home43"  src="images/blends-digraphsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'blends-digraphs-home43', /*url*/'images/blends-digraphsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'blends-digraphs-home43', /*url*/'images/blends-digraphsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="word-analogies.php">
											<img border="0" id="analogies-home42"  src="images/analogiesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'analogies-home42', /*url*/'images/analogiesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'analogies-home42', /*url*/'images/analogiesa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								&nbsp;</td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 25px">
									<img border="0" src="images/note-parts-of-speech.jpg" width="243" height="116"></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 20px; margin-bottom: 20px">
									<img border="0" src="images/label-nouns.jpg" width="171" height="72"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns.php">
											<img border="0" id="nouns-common33"  src="images/nounsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-common33', /*url*/'images/nounsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-common33', /*url*/'images/nounsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns-common.php">
											<img border="0" id="nouns-common34"  src="images/nouns-commona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-common34', /*url*/'images/nouns-commonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-common34', /*url*/'images/nouns-commona.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="t-nouns-proper.php">
											<img border="0" id="nouns-proper35"  src="images/nouns-propera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-proper35', /*url*/'images/nouns-properb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-proper35', /*url*/'images/nouns-propera.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns-countable.php">
											<img border="0" id="nouns-countable35"  src="images/nouns-countablea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-countable35', /*url*/'images/nouns-countableb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-countable35', /*url*/'images/nouns-countablea.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns-singular-plural.php">
											<img border="0" id="nouns-sing-plu36"  src="images/nouns-sing-plua.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-sing-plu36', /*url*/'images/nouns-sing-plub.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-sing-plu36', /*url*/'images/nouns-sing-plua.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="t-nouns-uncountable.php">
											<img border="0" id="nouns-uncountable37"  src="images/nouns-uncountablea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-uncountable37', /*url*/'images/nouns-uncountableb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-uncountable37', /*url*/'images/nouns-uncountablea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns-abstract.php">
											<img border="0" id="nouns-abstract38"  src="images/nouns-abstracta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-abstract38', /*url*/'images/nouns-abstractb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-abstract38', /*url*/'images/nouns-abstracta.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-nouns-genders.php">
											<img border="0" id="nouns-genders39"  src="images/nouns-gendersa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-genders39', /*url*/'images/nouns-gendersb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-genders39', /*url*/'images/nouns-gendersa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="nouns-collective.php">
											<img border="0" id="nouns-collective40"  src="images/nouns-collectivea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-collective40', /*url*/'images/nouns-collectiveb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-collective40', /*url*/'images/nouns-collectivea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="nouns-possessive.php">
											<img border="0" id="nouns-possessive41"  src="images/nouns-possessivea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-possessive41', /*url*/'images/nouns-possessiveb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-possessive41', /*url*/'images/nouns-possessivea.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="nouns-concrete.php">
											<img border="0" id="nouns-concrete42"  src="images/nouns-concretea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-concrete42', /*url*/'images/nouns-concreteb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-concrete42', /*url*/'images/nouns-concretea.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="nouns-plural-forms.php">
											<img border="0" id="nouns-plural-forms40"  src="nouns-plural-formsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'nouns-plural-forms40', /*url*/'nouns-plural-formsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'nouns-plural-forms40', /*url*/'nouns-plural-formsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 20px; margin-bottom: 20px">
									<img border="0" src="images/label-verbs.jpg" width="171" height="72"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-verbs.php">
											<img border="0" id="verbs35"  src="images/verbsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs35', /*url*/'images/verbsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs35', /*url*/'images/verbsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-verbs-action.php">
											<img border="0" id="verbs-action36"  src="images/verbs-actiona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-action36', /*url*/'images/verbs-actionb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-action36', /*url*/'images/verbs-actiona.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="t-verbs-transitive.php">
											<img border="0" id="verbs-transitive37"  src="images/verbs-transitivea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-transitive37', /*url*/'images/verbs-transitiveb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-transitive37', /*url*/'images/verbs-transitivea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-verbs-intransitive.php">
											<img border="0" id="verbs-intransitive38"  src="images/verbs-intransitivea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-intransitive38', /*url*/'images/verbs-intransitiveb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-intransitive38', /*url*/'images/verbs-intransitivea.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-verbs-linking.php">
											<img border="0" id="verbs-linking39"  src="images/verbs-linkinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-linking39', /*url*/'images/verbs-linkingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-linking39', /*url*/'images/verbs-linkinga.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="t-verbs-stative.php">
											<img border="0" id="verbs-stative40"  src="images/verbs-stativea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-stative40', /*url*/'images/verbs-stativeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-stative40', /*url*/'images/verbs-stativea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-verbs-dynamic.php">
											<img border="0" id="verbs-dynamic41"  src="images/verbs-dynamica.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-dynamic41', /*url*/'images/verbs-dynamicb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-dynamic41', /*url*/'images/verbs-dynamica.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								&nbsp;</td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-bottom: 20px">
									<img border="0" src="images/label-pronouns.jpg"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="pronouns-personal.php">
											<img border="0" id="pronouns-personal-home35"  src="images/pronouns-personala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pronouns-personal-home35', /*url*/'images/pronouns-personalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pronouns-personal-home35', /*url*/'images/pronouns-personala.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="pronouns-possessive.php">
											<img border="0" id="pronouns-possessive-home35"  src="images/pronouns-possessivea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pronouns-possessive-home35', /*url*/'images/pronouns-possessiveb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pronouns-possessive-home35', /*url*/'images/pronouns-possessivea.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 20px; margin-bottom: 20px">
									<img border="0" src="images/label-adjectives.jpg" width="171" height="72"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-adjectives.php">
											<img border="0" id="adjectives44"  src="images/adjectivesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adjectives44', /*url*/'images/adjectivesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adjectives44', /*url*/'images/adjectivesa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-adjectives-types.php">
											<img border="0" id="adj-types45"  src="images/adj-typesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adj-types45', /*url*/'images/adj-typesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adj-types45', /*url*/'images/adj-typesa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="adj-degrees.php">
											<img border="0" id="adj-degrees46"  src="images/adj-degreesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adj-degrees46', /*url*/'images/adj-degreesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adj-degrees46', /*url*/'images/adj-degreesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="adj-order.php">
											<img border="0" id="adj-order47"  src="images/adj-ordera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adj-order47', /*url*/'images/adj-orderb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adj-order47', /*url*/'images/adj-ordera.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								&nbsp;</td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 20px; margin-bottom: 20px">
									<img border="0" src="images/label-adverbs.jpg" width="171" height="72"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-adverbs.php">
											<img border="0" id="adverbs43"  src="images/adverbsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs43', /*url*/'images/adverbsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs43', /*url*/'images/adverbsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="adverbs-manner.php">
											<img border="0" id="adverbs-manner44"  src="images/adverbs-mannera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs-manner44', /*url*/'images/adverbs-mannerb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs-manner44', /*url*/'images/adverbs-mannera.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="adverbs-time.php">
											<img border="0" id="adverbs-time45"  src="images/adverbs-timea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs-time45', /*url*/'images/adverbs-timeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs-time45', /*url*/'images/adverbs-timea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="adverbs-frequency.php">
											<img border="0" id="adverbs-frequency42"  src="images/adverbs-frequencya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs-frequency42', /*url*/'images/adverbs-frequencyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs-frequency42', /*url*/'images/adverbs-frequencya.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="adverbs-place.php">
											<img border="0" id="adverbs-place43"  src="images/adverbs-placea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs-place43', /*url*/'images/adverbs-placeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs-place43', /*url*/'images/adverbs-placea.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="adverbs-intensity.php">
											<img border="0" id="adverbs-intensity44"  src="images/adverbs-intensitya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'adverbs-intensity44', /*url*/'images/adverbs-intensityb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'adverbs-intensity44', /*url*/'images/adverbs-intensitya.jpg')"></a></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 20px; margin-bottom: 20px">
									<img border="0" src="images/label-prepositions.jpg" width="212" height="78"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="prepositions.php">
											<img border="0" id="prepositions-home35"  src="images/prepositionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'prepositions-home35', /*url*/'images/prepositionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'prepositions-home35', /*url*/'images/prepositionsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="prepositional-phrases.php">
											<img border="0" id="prepositional-phrases-home36"  src="images/prepositional-phrasesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'prepositional-phrases-home36', /*url*/'images/prepositional-phrasesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'prepositional-phrases-home36', /*url*/'images/prepositional-phrasesa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 45px">
									<img border="0" src="images/note-sentence-construction.jpg"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="simple-sentences.php">
											<img border="0" id="sentences-simple-home39"  src="images/sentences-simplea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sentences-simple-home39', /*url*/'images/sentences-simpleb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sentences-simple-home39', /*url*/'images/sentences-simplea.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sentences-compound.php">
											<img border="0" id="sentences-compound-home41"  src="images/sentences-compounda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sentences-compound-home41', /*url*/'images/sentences-compoundb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sentences-compound-home41', /*url*/'images/sentences-compounda.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="sentences-complex.php">
											<img border="0" id="sentences-complex-home42"  src="images/sentences-complexa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sentences-complex-home42', /*url*/'images/sentences-complexb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sentences-complex-home42', /*url*/'images/sentences-complexa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="writing-signal-words.php">
											<img border="0" id="writing-signal-words-home42"  src="images/writing-signal-wordsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'writing-signal-words-home42', /*url*/'images/writing-signal-wordsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'writing-signal-words-home42', /*url*/'images/writing-signal-wordsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sentences-ask-permission.php">
											<img border="0" id="forming-sentences-perm-home42"  src="images/forming-sentences-perma.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-perm-home42', /*url*/'images/forming-sentences-permb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-perm-home42', /*url*/'images/forming-sentences-perma.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="sentences-make-requests.php">
											<img border="0" id="forming-sentences-req-home42"  src="images/forming-sentences-reqa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-req-home42', /*url*/'images/forming-sentences-reqb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-req-home42', /*url*/'images/forming-sentences-reqa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sentences-ask-questions.php">
											<img border="0" id="forming-sentences-ques-home45"  src="images/forming-sentences-quesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-ques-home45', /*url*/'images/forming-sentences-quesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-ques-home45', /*url*/'images/forming-sentences-quesa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sentences-give-directions.php">
											<img border="0" id="forming-sentences-direc-home46"  src="images/forming-sentences-direca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-direc-home46', /*url*/'images/forming-sentences-direcb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-direc-home46', /*url*/'images/forming-sentences-direca.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="sentences-express-opinions.php">
											<img border="0" id="forming-sentences-opin-home47"  src="images/forming-sentences-opina.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-opin-home47', /*url*/'images/forming-sentences-opinb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-opin-home47', /*url*/'images/forming-sentences-opina.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sentences-make-assertions.php">
											<img border="0" id="forming-sentences-assert-home48"  src="images/forming-sentences-asserta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'forming-sentences-assert-home48', /*url*/'images/forming-sentences-assertb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'forming-sentences-assert-home48', /*url*/'images/forming-sentences-asserta.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="corteous-expressions.php">
											<img border="0" id="courteous-expressions-home41"  src="images/courteous-expressionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'courteous-expressions-home41', /*url*/'images/courteous-expressionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'courteous-expressions-home41', /*url*/'images/courteous-expressionsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 45px">
									<img border="0" src="images/note-grammar.jpg" width="243" height="116"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-tenses.php">
											<img border="0" id="tenses-home42"  src="images/tensesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tenses-home42', /*url*/'images/tensesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tenses-home42', /*url*/'images/tensesa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-tenses-past.php">
											<img border="0" id="tenses-past-home42"  src="images/tenses-pasta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tenses-past-home42', /*url*/'images/tenses-pastb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tenses-past-home42', /*url*/'images/tenses-pasta.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="t-tenses-present.php">
											<img border="0" id="tenses-present-home42"  src="images/tenses-presenta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tenses-present-home42', /*url*/'images/tenses-presentb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tenses-present-home42', /*url*/'images/tenses-presenta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="t-tenses-future.php">
											<img border="0" id="tenses-future-home42"  src="images/tenses-futurea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tenses-future-home42', /*url*/'images/tenses-futureb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tenses-future-home42', /*url*/'images/tenses-futurea.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="verbs-simple-present-tense.php">
											<img border="0" id="simple-present-home42"  src="images/simple-presenta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'simple-present-home42', /*url*/'images/simple-presentb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'simple-present-home42', /*url*/'images/simple-presenta.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="simple-present-time-expressions.php">
											<img border="0" id="simple-present-expressions-home42"  src="images/simple-present-expressionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'simple-present-expressions-home42', /*url*/'images/simple-present-expressionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'simple-present-expressions-home42', /*url*/'images/simple-present-expressionsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="verbs-regular-past-forms.php">
											<img border="0" id="verbs-regular-past-forms-home41"  src="images/verbs-regular-past-formsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-regular-past-forms-home41', /*url*/'images/verbs-regular-past-formsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-regular-past-forms-home41', /*url*/'images/verbs-regular-past-formsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="verbs-irregular-past-forms.php">
											<img border="0" id="verbs-irregular-past-forms-home41"  src="images/verbs-irregular-past-formsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'verbs-irregular-past-forms-home41', /*url*/'images/verbs-irregular-past-formsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'verbs-irregular-past-forms-home41', /*url*/'images/verbs-irregular-past-formsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="simple-present-subject-verb-agreement.php">
											<img border="0" id="simple-present-sent-home42"  src="images/simple-present-senta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'simple-present-sent-home42', /*url*/'images/simple-present-sentb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'simple-present-sent-home42', /*url*/'images/simple-present-senta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 45px">
									<img border="0" src="images/note-reading-comp.jpg" width="274" height="118"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="story-sequence-organizers.php">
											<img border="0" id="story-sequence-organizers-home39"  src="images/story-sequence-organizersa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'story-sequence-organizers-home39', /*url*/'images/story-sequence-organizersb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'story-sequence-organizers-home39', /*url*/'images/story-sequence-organizersa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="elements-story.php">
											<img border="0" id="story-elements-home40"  src="images/story-elementsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'story-elements-home40', /*url*/'images/story-elementsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'story-elements-home40', /*url*/'images/story-elementsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="elements-narrative.php">
											<img border="0" id="elements-narrative-home39"  src="images/elements-narrativea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elements-narrative-home39', /*url*/'images/elements-narrativeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elements-narrative-home39', /*url*/'images/elements-narrativea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="inferring-character-traits-feelings.php">
											<img border="0" id="inferring-character-traits-home41"  src="images/inferring-character-traitsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'inferring-character-traits-home41', /*url*/'images/inferring-character-traitsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'inferring-character-traits-home41', /*url*/'images/inferring-character-traitsa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="reality-fantasy.php">
											<img border="0" id="reality-fantasy-home41"  src="images/reality-fantasya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'reality-fantasy-home41', /*url*/'images/reality-fantasyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'reality-fantasy-home41', /*url*/'images/reality-fantasya.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="facts-opinions.php">
											<img border="0" id="facts-opinions-home39"  src="images/facts-opinionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'facts-opinions-home39', /*url*/'images/facts-opinionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'facts-opinions-home39', /*url*/'images/facts-opinionsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="denotation-connotation.php">
											<img border="0" id="deno-conno-home40"  src="images/deno-connoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'deno-conno-home40', /*url*/'images/deno-connob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'deno-conno-home40', /*url*/'images/deno-connoa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="cause-effect-relationship.php">
											<img border="0" id="cause-effect-home42"  src="images/cause-effecta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'cause-effect-home42', /*url*/'images/cause-effectb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'cause-effect-home42', /*url*/'images/cause-effecta.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="comparison-contrast.php">
											<img border="0" id="comparison-contrast-home44"  src="images/comparison-contrasta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'comparison-contrast-home44', /*url*/'images/comparison-contrastb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'comparison-contrast-home44', /*url*/'images/comparison-contrasta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="sequencing-events.php">
											<img border="0" id="sequencing-home41"  src="images/sequencinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sequencing-home41', /*url*/'images/sequencingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sequencing-home41', /*url*/'images/sequencinga.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="facts-opinions-news-reports.php">
											<img border="0" id="facts-opinions-news-home42"  src="images/facts-opinions-newsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'facts-opinions-news-home42', /*url*/'images/facts-opinions-newsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'facts-opinions-news-home42', /*url*/'images/facts-opinions-newsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="facts-opinions-informational-text.php">
											<img border="0" id="facts-opinions-inform-home43"  src="images/facts-opinions-informa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'facts-opinions-inform-home43', /*url*/'images/facts-opinions-informb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'facts-opinions-inform-home43', /*url*/'images/facts-opinions-informa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 45px">
									<img border="0" src="images/note-writing.jpg" width="246" height="114"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="writing-news-report.php">
											<img border="0" id="news-report-writing-home39"  src="images/news-report-writinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'news-report-writing-home39', /*url*/'images/news-report-writingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'news-report-writing-home39', /*url*/'images/news-report-writinga.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="writing-editorial.php">
											<img border="0" id="editorial-home39"  src="images/editoriala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'editorial-home39', /*url*/'images/editorialb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'editorial-home39', /*url*/'images/editoriala.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								<a href="elements-informational-text.php">
											<img border="0" id="informational-text-home39"  src="images/informational-texta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'informational-text-home39', /*url*/'images/informational-textb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'informational-text-home39', /*url*/'images/informational-texta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 45px">
									<img border="0" src="images/note-others.jpg"></td>
								</tr>
								<tr>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="classifying-related-ideas.php">
											<img border="0" id="classifying-ideas-home39"  src="images/classifying-ideasa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'classifying-ideas-home39', /*url*/'images/classifying-ideasb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'classifying-ideas-home39', /*url*/'images/classifying-ideasa.jpg')"></a></td>
									<td width="204" align="center">
								<p style="margin-bottom: 20px">
								<a href="making-generalizations.php">
											<img border="0" id="making-generalizations-home39"  src="images/making-generalizationsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'making-generalizations-home39', /*url*/'images/making-generalizationsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'making-generalizations-home39', /*url*/'images/making-generalizationsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-bottom: 20px">
								&nbsp;</td>
								</tr>
								</table>
						</div>
						</td>
						<td background="images/tutorials-right.jpg" height="427" valign="top" width="93">
						&nbsp;</td>
					</tr>
					<tr>
						<td colspan="3">
						<img border="0" src="images/tutorials-bottom.jpg"></td>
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
        	<a href="/home-english.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>