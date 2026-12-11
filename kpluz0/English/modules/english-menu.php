<?php
// Unified English menu for grades 0-10 – built from database
session_name('KPLUZ_SESSION');
session_start();

$base = rtrim(dirname(dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: $base/login.php");
    exit();
}

$grade = (int)($_SESSION['user_grade'] ?? 0);
if ($grade < 0 || $grade > 10) $grade = 0;

$db = new mysqli("localhost", "root", "AcadeV25!", "kpluz0");
if ($db->connect_error) die("Database connection failed: " . $db->connect_error);

$subject = 'english';
$sql = "SELECT * FROM modules WHERE subject = ? AND grade = ? AND is_active = 1 ORDER BY section_order ASC, module_order ASC";
$stmt = $db->prepare($sql);
$stmt->bind_param("si", $subject, $grade);
$stmt->execute();
$result = $stmt->get_result();

$sections = [];
while ($row = $result->fetch_assoc()) {
    $sectionName = $row['section'];
    if (!isset($sections[$sectionName])) $sections[$sectionName] = ['section_order' => $row['section_order'], 'modules' => []];
    $sections[$sectionName]['modules'][] = $row;
}
$db->close();

// Relative paths (../images/...) work from English/modules/ — left unchanged
$sectionHeaders = [
    'phonics'            => '../images/topics-phonics.jpg',
    'vocabulary'         => '../images/topics-vocabulary.jpg',
    'parts-of-speech'    => '../images/topics-parts-speech.jpg',
    'nouns'              => '../images/subtopics-nouns.jpg',
    'adjectives'         => '../images/subtopics-adjectives.jpg',
    'verbs'              => '../images/subtopics-verbs.jpg',
    'pronouns'           => '../images/subtopics-pronouns.jpg',
    'adverbs'            => '../images/subtopics-adverbs.jpg',
    'others-pos'         => '../images/subtopics-others.jpg',
    'phrases-sentences'  => '../images/topics-phrases-sentences.jpg',
    'grammar'            => '../images/topics-grammar.jpg',
    'comprehension'      => '../images/topics-comprehension.jpg',
    'literature'         => '../images/topics-literature.jpg',
    'others'             => '../images/topics-others.jpg'
];
$partOfSpeechSubs = ['nouns', 'adjectives', 'verbs', 'pronouns', 'adverbs', 'others-pos'];

$topBanner = $base . '/English/images/grd' . $grade . '-top.jpg';
if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $topBanner)) {
    $topBanner = $base . '/English/images/grd-top.jpg';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
    <title>Grade <?= $grade ?> English Skills Enhancement Program</title>
    <link rel="stylesheet" href="<?= $base ?>/app/css/style.css">
    <link rel="stylesheet" href="<?= $base ?>/app/css/app.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { margin: 0; padding: 0; padding-top: 20px; line-height: 1; background: url('<?= $base ?>/images/bluetop-bg.jpg') repeat-x top left; }
        table, tr, td, div { margin: 0; padding: 0; line-height: 0; border-spacing: 0; border-collapse: collapse; }
        img { display: block; border: 0; }
        .content-table td { line-height: normal; padding: 0 5px; }
        .content-table p { line-height: normal; margin: 0; padding: 0; }
        .content-table img { display: inline-block; }
    </style>
    <script>
        function FP_swapImg() { var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length; n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm; elm.$src=elm.src; elm.src=args[n+1]; } } }
        function FP_preloadImgs() { var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array(); for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; } }
        function FP_getObjectByID(id,o) { var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id); else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el; if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c) for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; } f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements; for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } } return null; }
        window.onload = function() {
            FP_preloadImgs(
                '<?= $base ?>/images/header1c.jpg','<?= $base ?>/images/header1b.jpg',
                '<?= $base ?>/images/header2c.jpg','<?= $base ?>/images/header2b.jpg',
                '<?= $base ?>/images/header3c.jpg','<?= $base ?>/images/header3b.jpg',
                '<?= $base ?>/images/header4c.jpg','<?= $base ?>/images/header4b.jpg',
                '<?= $base ?>/images/header5c.jpg','<?= $base ?>/images/header5b.jpg',
                '<?= $base ?>/images/header6c.jpg','<?= $base ?>/images/header6b.jpg'
            );
            <?php
            $hoverImages = [];
            foreach ($sections as $section) foreach ($section['modules'] as $mod) $hoverImages[] = $mod['image_hover'];
            if (!empty($hoverImages)) {
                echo 'FP_preloadImgs(';
                $first = true;
                foreach ($hoverImages as $img) { if (!$first) echo ','; echo "'" . addslashes($img) . "'"; $first = false; }
                echo ');';
            }
            ?>
        };
    </script>
</head>
<body>
<div align="center" style="margin:0; padding:0; line-height:0;">
    <table width="900" cellspacing="0" cellpadding="0" style="margin:0; padding:0; border-collapse:collapse;">
        <tr><td style="padding:0; margin:0; line-height:0;">
            <div align="center" style="margin:0; padding:0; line-height:0;">
                <table border="0" width="900" cellspacing="0" cellpadding="0" style="margin:0; padding:0; border-collapse:collapse;">
                    <tr>
                        <td width="193" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/app/menu.php"><img border="0" src="<?= $base ?>/images/header-logo.jpg" alt="KPluz Logo" style="display:block;"></a></td>
                        <td width="133" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/how-to-use-kpluz.php"><img border="0" id="img1" src="<?= $base ?>/images/header1a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img1','<?= $base ?>/images/header1b.jpg')" onmouseout="FP_swapImg(0,0,'img1','<?= $base ?>/images/header1a.jpg')" onmousedown="FP_swapImg(1,0,'img1','<?= $base ?>/images/header1c.jpg')" onmouseup="FP_swapImg(0,0,'img1','<?= $base ?>/images/header1b.jpg')"></a></td>
                        <td width="133" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/bluebars_student.php"><img border="0" id="img2" src="<?= $base ?>/images/header2a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img2','<?= $base ?>/images/header2b.jpg')" onmouseout="FP_swapImg(0,0,'img2','<?= $base ?>/images/header2a.jpg')" onmousedown="FP_swapImg(1,0,'img2','<?= $base ?>/images/header2c.jpg')" onmouseup="FP_swapImg(0,0,'img2','<?= $base ?>/images/header2b.jpg')"></a></td>
                        <td width="133" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/programs.php"><img border="0" id="img3" src="<?= $base ?>/images/header3a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img3','<?= $base ?>/images/header3b.jpg')" onmouseout="FP_swapImg(0,0,'img3','<?= $base ?>/images/header3a.jpg')" onmousedown="FP_swapImg(1,0,'img3','<?= $base ?>/images/header3c.jpg')" onmouseup="FP_swapImg(0,0,'img3','<?= $base ?>/images/header3b.jpg')"></a></td>
                        <td width="134" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/community.php"><img border="0" id="img4" src="<?= $base ?>/images/header4a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img4','<?= $base ?>/images/header4b.jpg')" onmouseout="FP_swapImg(0,0,'img4','<?= $base ?>/images/header4a.jpg')" onmousedown="FP_swapImg(1,0,'img4','<?= $base ?>/images/header4c.jpg')" onmouseup="FP_swapImg(0,0,'img4','<?= $base ?>/images/header4b.jpg')"></a></td>
                        <td width="134" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/contact.php"><img border="0" id="img5" src="<?= $base ?>/images/header5a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img5','<?= $base ?>/images/header5b.jpg')" onmouseout="FP_swapImg(0,0,'img5','<?= $base ?>/images/header5a.jpg')" onmousedown="FP_swapImg(1,0,'img5','<?= $base ?>/images/header5c.jpg')" onmouseup="FP_swapImg(0,0,'img5','<?= $base ?>/images/header5b.jpg')"></a></td>
                        <td width="134" valign="top" style="padding:0; margin:0; line-height:0;"><a href="<?= $base ?>/logout.php"><img border="0" id="img6" src="<?= $base ?>/images/header6a.jpg" style="display:block;" onmouseover="FP_swapImg(1,0,'img6','<?= $base ?>/images/header6b.jpg')" onmouseout="FP_swapImg(0,0,'img6','<?= $base ?>/images/header6a.jpg')" onmousedown="FP_swapImg(1,0,'img6','<?= $base ?>/images/header6c.jpg')" onmouseup="FP_swapImg(0,0,'img6','<?= $base ?>/images/header6b.jpg')"></a></td>
                    </tr>
                </table>
            </div>
        </td></tr>
    </table>
</div>

<div style="height:30px; line-height:10px; font-size:0;">&nbsp;</div>

<div align="center" style="margin:0; padding:0; line-height:0;">
    <table border="0" width="800" cellspacing="0" cellpadding="0" id="table7" style="margin:0; padding:0; border-collapse:collapse;">
        <tr><td style="padding:0; margin:0;">
            <table border="0" width="100%" cellspacing="0" cellpadding="0" id="table61" style="margin:0; padding:0; border-collapse:collapse;">
                <tr><td valign="top" style="line-height:0; font-size:0; padding:0; margin:0;"><img border="0" src="<?= $topBanner ?>" alt="Grade <?= $grade ?> English" style="display:block; width:100%;"></td></tr>
                <tr><td style="padding:0; margin:0;">
                    <table border="0" width="100%" cellspacing="0" cellpadding="0" id="table62" style="margin:0; padding:0; border-collapse:collapse;">
                        <tr>
                            <td width="72" background="../images/grd-left.jpg" rowspan="2" style="padding:0; margin:0; line-height:0;">&nbsp;</td>
                            <td background="../images/grd-content.jpg" valign="top" width="656" style="padding-top:40px; padding-left:0; padding-right:0; padding-bottom:0; margin:0; line-height:normal;" class="content-table">
                                <div align="center" style="padding:0; margin:0;">
                                    <table border="0" width="585" cellspacing="0" cellpadding="0" id="table114" style="margin:0; padding:0; border-collapse:collapse;">
                                        <tr><td width="208" style="padding:0; margin:0;">&nbsp;</td><td width="208" style="padding:0; margin:0;">&nbsp;</td><td width="208" style="padding:0; margin:0;">&nbsp;</td></tr>
                                        <tr><td colspan="3" style="padding:0; margin:0;">
                                            <div align="center" style="padding:0; margin:0;">
                                                <table border="0" width="<?= $grade >= 7 ? 620 : 465 ?>" cellspacing="0" cellpadding="0" style="margin:0; padding:0; border-collapse:collapse;">
                                                    <tr>
                                                        <td width="150" align="center" style="padding:0; margin:0;"><p style="margin:0; padding:0; line-height:normal;"><a href="../../report-card.php?subject=english"><img border="0" id="reportcard-home1" src="../images/report-carda.jpg" onmouseover="FP_swapImg(1,0,'reportcard-home1','../images/report-cardb.jpg')" onmouseout="FP_swapImg(0,0,'reportcard-home1','../images/report-carda.jpg')" style="display:inline-block;"></a></p></td>
                                                        <?php if ($grade <= 2 || $grade >= 7): ?>
                                                        <td width="150" align="center" style="padding:0; margin:0;"><p style="margin:0; padding:0; line-height:normal;"><a href="../tutorials/tutorials<?= $grade === 0 ? 1 : $grade ?>.php"><img border="0" id="tutorials-home3" src="../images/tutorialsa.jpg" onmouseover="FP_swapImg(1,0,'tutorials-home3','../images/tutorialsb.jpg')" onmouseout="FP_swapImg(0,0,'tutorials-home3','../images/tutorialsa.jpg')" style="display:inline-block;"></a></p></td>
                                                        <?php endif; ?>
                                                        <?php if ($grade >= 3): ?>
                                                        <td width="150" align="center" style="padding:0; margin:0;"><p style="margin:0; padding:0; line-height:normal;"><a href="../books/g<?= $grade ?>/<?= $grade ?>toc.php"><img border="0" id="book-home4" src="../images/booka.jpg" onmouseover="FP_swapImg(1,0,'book-home4','../images/bookb.jpg')" onmouseout="FP_swapImg(0,0,'book-home4','../images/booka.jpg')" style="display:inline-block;"></a></p></td>
                                                        <?php endif; ?>
                                                        <td width="150" align="center" style="padding:0; margin:0;"><p style="margin:0; padding:0; line-height:normal;"><a href="<?= $base ?>/videos/videos.php?subject=english"><img border="0" id="videos-home4" src="../images/videosa.jpg" onmouseover="FP_swapImg(1,0,'videos-home4','../images/videosb.jpg')" onmouseout="FP_swapImg(0,0,'videos-home4','../images/videosa.jpg')" style="display:inline-block;"></a></p></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </td></tr>
                                        <tr><td colspan="3" style="height:20px; line-height:0;">&nbsp;</td></tr>

                                        <?php
                                        $shownMainHeaders = [];
                                        foreach ($sections as $sectionName => $sectionData):
                                            $modules = $sectionData['modules'];
                                            $headerImg = $sectionHeaders[$sectionName] ?? '../images/topics-generic.jpg';
                                            $isPartOfSpeechSub = in_array($sectionName, $partOfSpeechSubs);
                                            if ($isPartOfSpeechSub) {
                                                if (!in_array('parts-of-speech', $shownMainHeaders)) {
                                                    $shownMainHeaders[] = 'parts-of-speech';
                                                    ?>
                                                    <tr><td colspan="3" style="padding:0; margin:0;"><p align="center" style="margin:30px 0 30px 0; padding:0; line-height:normal;"><img border="0" src="../images/topics-parts-speech.jpg" width="212" height="99" style="display:inline-block;"></p></td></tr>
                                                    <?php
                                                }
                                                ?>
                                                <tr><td colspan="3" style="padding:0; margin:0;"><p align="center" style="margin:0 0 30px 0; padding:0; line-height:normal;"><img border="0" src="<?= $headerImg ?>" style="display:inline-block;"></p></td></tr>
                                                <?php
                                            } else {
                                                ?>
                                                <tr><td colspan="3" style="padding:0; margin:0;"><p align="center" style="margin:30px 0 30px 0; padding:0; line-height:normal;"><img border="0" src="<?= $headerImg ?>" width="212" height="99" style="display:inline-block;"></p></td></tr>
                                                <?php
                                            }
                                            $total = count($modules);
                                            for ($i = 0; $i < $total; $i += 3):
                                            ?>
                                            <tr>
                                                <?php for ($j = 0; $j < 3; $j++):
                                                    $idx = $i + $j;
                                                    if ($idx < $total):
                                                        $mod = $modules[$idx];
                                                        $imgId = 'mod-' . $mod['id'];
                                                ?>
                                                    <td width="208" align="center" valign="top" style="padding:0; margin:0;"><p style="margin:0 0 25px 0; padding:0; line-height:normal;"><a href="<?= htmlspecialchars($mod['url']) ?>"><img border="0" id="<?= $imgId ?>" src="<?= htmlspecialchars($mod['image_normal']) ?>" onmouseover="FP_swapImg(1,0,'<?= $imgId ?>','<?= htmlspecialchars($mod['image_hover']) ?>')" onmouseout="FP_swapImg(0,0,'<?= $imgId ?>','<?= htmlspecialchars($mod['image_normal']) ?>')" style="display:inline-block;"></a></p></td>
                                                <?php else: ?>
                                                    <td width="208" align="center" valign="top" style="padding:0; margin:0;">&nbsp;</td>
                                                <?php endif; endfor; ?>
                                            </tr>
                                            <?php endfor; endforeach; ?>

                                        <tr><td colspan="3" align="center" style="padding:15px 0 5px 0; margin:0;"><a href="<?= $base ?>/matatag-mapping.php?subject=english&grade=<?= $grade ?>"><img border="0" src="<?= $base ?>/images/matatag.jpg" style="display:inline-block;"></a></td></tr>
                                    </table>
                                </div>
                            </td>
                            <td width="72" background="../images/grd-right.jpg" rowspan="2" style="padding:0; margin:0; line-height:0;">&nbsp;</td>
                        </tr>
                        <tr><td background="../images/grd-content.jpg" valign="top" width="656" style="padding:0; margin:0; line-height:0;"><img border="0" src="../images/grd-bottom.jpg" style="display:block; width:100%;"></td></tr>
                    </table>
                </td></tr>
            </table>
        </td></tr>
        <tr><td bgcolor="#0086CE" style="padding:5px 0; margin:0;"><p align="center" style="margin:0; padding:0; line-height:normal;"><font style="font-size:10pt"><span style="mso-spacerun:yes"><font face="Arial" color="#FFFFFF">Copyright&nbsp; 2010</font> <b><font face="Arial" color="#365669"><a href="<?= $base ?>/home-english.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p></td></tr>
    </table>
</div>
</body>
</html>