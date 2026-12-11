<?php
session_name('KPLUZ_SESSION');
session_start();
if (empty($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
function vh($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function vu($s, $id = null) { return 'videos.php?' . http_build_query(['subject'=>$s] + ($id === null ? [] : ['vidnum'=>$id])); }
$names = ['math'=>'Math','science'=>'Science','english'=>'English','filipino'=>'Filipino','ap'=>'Araling Panlipunan','mapeh'=>'MAPEH','tle'=>'TLE'];
$subject = is_string($_GET['subject'] ?? null) ? strtolower($_GET['subject']) : 'math';
if ($subject === 'epp') $subject = 'tle';
if (!isset($names[$subject])) { http_response_code(404); exit('Subject not found.'); }
$grade = filter_var($_SESSION['user_grade'] ?? null, FILTER_VALIDATE_INT);
if ($grade === false || $grade < 0 || $grade > 12) { http_response_code(400); exit('Grade level unavailable.'); }
try { $data = json_decode(file_get_contents(__DIR__.'/videos.json'), true, 512, JSON_THROW_ON_ERROR); }
catch (Throwable $e) { error_log('KPluz videos: '.$e->getMessage()); http_response_code(500); exit('Videos are temporarily unavailable.'); }
function vband($data,$subject,$grade) {
    foreach ($data['menus'][$subject] ?? [] as $band=>$sections) {
        [$lo,$hi] = array_map('intval',explode('-',$band));
        if ($grade >= $lo && $grade <= $hi) return $band;
    }
    return null;
}
$band = vband($data,$subject,$grade);
$sections = $data['menus'][$subject][$band] ?? [];
$label = $subject === 'tle' && $grade <= 6 ? 'EPP' : $names[$subject];
$id = $_GET['vidnum'] ?? null;
$video = null;
if ($id !== null) {
    $video = is_string($id) ? ($data['videos'][$subject][$id] ?? null) : null;
    if (!$video) http_response_code(404);
}
$gradeLabel = $band === '0-2' ? 'Prep to Grade 2' : ($band ? 'Grades '.str_replace('-', ' to ', $band) : 'Grade '.$grade);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= vh($label) ?> | KPluz Videos</title>
<style>
*{box-sizing:border-box}body{margin:0;background:white;font-family:Verdana,Arial,sans-serif;color:#444}main{width:1000px;max-width:100%;margin:20px auto;text-align:center}.banner{max-width:100%;height:auto;display:block;margin:auto}nav{display:flex;justify-content:center;flex-wrap:wrap}nav img{display:block;max-width:100%;height:auto}nav a,nav span{flex:0 1 111px}nav span{opacity:.45}h1{font-size:24pt;color:#c00;margin:45px 0 30px}h2{font-size:16pt;color:#00f;margin:30px 0}.section{width:90%;margin:35px auto}.divider{max-width:100%;height:auto}.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:32px 20px}.tile{font-size:11pt;color:purple;font-weight:bold;text-decoration:none;display:block;line-height:1.45}.tile img{max-width:100%;height:auto;display:block;margin:0 auto 8px}.publisher{font-size:10pt;color:#444;font-weight:normal;display:block}.player{width:560px;max-width:95%;aspect-ratio:16/9;border:0}.notice{max-width:650px;margin:24px auto;font:11pt/1.6 Arial,sans-serif;padding:0 12px}.back{display:inline-block;margin:20px;color:#00c}@media(max-width:600px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}h1{font-size:19pt}}
</style></head><body><main>
<img class="banner" src="../images/kpluz-videos-logo.jpg" width="999" height="154" alt="KPluz Videos">
<nav aria-label="Video subjects">
<?php $nav=['home'=>'../home-subj.php?subj='.rawurlencode($subject)]; foreach($names as $s=>$n) $nav[$s==='tle'?'epp':$s]=vband($data,$s,$grade)!==null?vu($s):null; $nav['logout']='../logout.php'; foreach($nav as $key=>$href): $base='../images/kvids-'.$key; ?>
<?php if($href!==null): ?><a href="<?=vh($href)?>"><img src="<?=vh($base.'a.jpg')?>" alt="<?=vh($key==='epp'?'EPP/TLE':ucfirst($key))?>" onmouseover="this.src=this.src.replace(/a\.jpg$/,'b.jpg')" onmouseout="this.src=this.src.replace(/b\.jpg$/,'a.jpg')"></a><?php else: ?><span><img src="<?=vh($base.'a.jpg')?>" alt="<?=vh(ucfirst($key))?>"></span><?php endif; endforeach; ?>
</nav>
<?php if($id!==null): ?>
<?php if($video): ?><h1><?=vh($video['title'])?></h1><p>by <?=vh($video['publisher'])?></p>
<?php $yt=$video['youtube_id']; if(preg_match('/^[A-Za-z0-9_-]{11}$/D',$yt)): $url='https://www.youtube.com/embed/'.$yt.(!empty($video['query'])?'?'.$video['query']:''); ?>
<iframe class="player" src="<?=vh($url)?>" title="<?=vh($video['title'])?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><?php endif; ?>
<p class="notice">The links placed by YouTube at the end of this video were not screened by KPluz. To watch other videos recommended by KPluz, please return to the video menu.</p><?php else: ?><h1>Video not found</h1><?php endif; ?><a class="back" href="<?=vh(vu($subject))?>">Back to <?=vh($label)?> Videos</a>
<?php else: ?><h1><?=vh($label)?> Videos for<br><?=vh($gradeLabel)?></h1>
<?php if(!$sections): ?><p>No videos are available for this grade level.</p><?php endif; ?>
<?php foreach($sections as $section): ?><section class="section"><img class="divider" src="images/divider.jpg" width="500" height="20" alt=""><h2><?=vh($section['title'])?></h2><div class="grid">
<?php foreach($section['videos'] as $entry): $v=$data['videos'][$entry['subject']][$entry['id']] ?? null; if(!$v) continue; ?><a class="tile" href="<?=vh(vu($entry['subject'],$entry['id']))?>"><img loading="lazy" src="<?=vh($entry['thumbnail'])?>" alt="<?=vh($v['title'])?>"><?=vh($v['title'])?><span class="publisher">by <?=vh($v['publisher'])?></span></a><?php endforeach; ?>
</div></section><?php endforeach; endif; ?>
</main></body></html>
