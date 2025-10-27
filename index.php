<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Лабораторная работа №11 — Динамическое формирование контента</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
  // Параметры
  $html_type = (isset($_GET['html_type']) && in_array($_GET['html_type'], ['TABLE','DIV'])) ? $_GET['html_type'] : 'TABLE';
  $content   = (isset($_GET['content']) && ctype_digit($_GET['content']) && (int)$_GET['content']>=2 && (int)$_GET['content']<=9) ? (int)$_GET['content'] : null;

  function makeMainLink($type) {
    $base = '?html_type='.$type;
    if (isset($_GET['content'])) { $base .= '&content='.urlencode($_GET['content']); }
    return $base;
  }
  function makeSideLink($n = null) {
    $params = [];
    if ($n !== null) { $params[] = 'content='.$n; }
    if (isset($_GET['html_type'])) { $params[] = 'html_type='.urlencode($_GET['html_type']); }
    return '?'.implode('&', $params);
  }
  function outNumAsLink($x) {
    if ($x >= 2 && $x <= 9) { return '<a href="?content='.$x.'">'.$x.'</a>'; }
    return (string)$x;
  }
  function outRow($n) {
    $out = '';
    for ($i=2; $i<=9; $i++) { $out .= outNumAsLink($n).'×'.outNumAsLink($i).'='.outNumAsLink($n*$i).'<br>'; }
    return $out;
  }
  function outTableForm($content) {
    if ($content === null) {
      echo '<table class="mul-table"><tbody><tr>';
      for ($n=2; $n<=9; $n++) { echo '<td class="col"><div class="col-title">×'.$n.'</div>'.outRow($n).'</td>'; }
      echo '</tr></tbody></table>';
    } else {
      echo '<table class="mul-table single"><tbody><tr>';
      echo '<td class="col single"><div class="col-title">×'.$content.'</div>'.outRow($content).'</td>';
      echo '</tr></tbody></table>';
    }
  }
  function outDivForm($content) {
    if ($content === null) {
      echo '<div class="mul-grid">';
      for ($n=2; $n<=9; $n++) { echo '<div class="col"><div class="col-title">×'.$n.'</div>'.outRow($n).'</div>'; }
      echo '</div>';
    } else {
      echo '<div class="mul-grid single"><div class="col single"><div class="col-title">×'.$content.'</div>'.outRow($content).'</div></div>';
    }
  }

  echo '<header class="site-header"><div class="container">';
  echo '<nav class="main-menu">';
  echo '<a href="'.htmlspecialchars(makeMainLink('TABLE')).'" class="'.($html_type==='TABLE'?'selected':'').'">Табличная верстка</a>';
  echo '<a href="'.htmlspecialchars(makeMainLink('DIV')).'" class="'.($html_type==='DIV'?'selected':'').'">Блочная верстка</a>';
  echo '</nav>';
  echo '<h1>Лабораторная работа №11 — Таблица умножения</h1>';
  echo '</div></header>';

  echo '<main class="site-main container">';
  echo '<aside class="side-menu card">';
  echo '<div class="menu-title">Содержание</div>';
  $selAll = !isset($_GET['content']) ? 'selected' : '';
  echo '<a href="'.htmlspecialchars(makeSideLink(null)).'" class="'.$selAll.'">Всё</a>';
  for ($i=2; $i<=9; $i++) {
    $sel = (isset($_GET['content']) && (int)$_GET['content']===$i) ? 'selected' : '';
    echo '<a href="'.htmlspecialchars(makeSideLink($i)).'" class="'.$sel.'">'.$i.'</a>';
  }
  echo '</aside>';

  echo '<section class="content card">';
  if ($html_type === 'TABLE') outTableForm($content); else outDivForm($content);
  echo '</section>';

  echo '</main><footer class="site-footer"><div class="container">';
  date_default_timezone_set('Europe/Moscow');
  $typeName = ($html_type==='TABLE') ? 'Табличная верстка' : 'Блочная верстка';
  $titleName = ($content===null) ? 'Полная таблица умножения' : ('Таблица умножения на '.$content);
  echo '<span>'.$typeName.'</span> <span class="sep">•</span> <span>'.$titleName.'</span> <span class="sep">•</span> <span>'.date('d.m.Y H:i:s').'</span>';
  echo '</div></footer>';
?>
</body>
</html>
