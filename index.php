<?php
// Duolingo Clone: save as index.php in C:\xampp\htdocs\duolingo-clone\
$schema = <<<'SQL'
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS duolingo_clone_v2 CHARACTER SET utf8mb4;
USE duolingo_clone_v2;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('learner','admin') NOT NULL DEFAULT 'learner',
  xp INT NOT NULL DEFAULT 0,
  streak INT NOT NULL DEFAULT 0,
  last_active DATE NULL);
CREATE TABLE courses(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL,
  description VARCHAR(160) NOT NULL);
CREATE TABLE lessons(
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(60) NOT NULL,
  FOREIGN KEY(course_id) REFERENCES courses(id) ON DELETE CASCADE);
CREATE TABLE questions(
  id INT AUTO_INCREMENT PRIMARY KEY,
  lesson_id INT NOT NULL,
  prompt VARCHAR(200) NOT NULL,
  options VARCHAR(255) NULL COMMENT 'choices split by |, NULL = typed answer',
  answer VARCHAR(100) NOT NULL,
  explanation VARCHAR(200) NOT NULL,
  FOREIGN KEY(lesson_id) REFERENCES lessons(id) ON DELETE CASCADE);
CREATE TABLE attempts(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  lesson_id INT NOT NULL,
  score INT NOT NULL,
  total INT NOT NULL,
  earned INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(lesson_id) REFERENCES lessons(id) ON DELETE CASCADE);

INSERT INTO courses VALUES
(1,'Spanish','Greetings and everyday words'),
(2,'French','Your first polite phrases');
INSERT INTO lessons VALUES
(1,1,'Greetings'),(2,1,'Food and drink'),(3,2,'Greetings'),(4,2,'Family');
INSERT INTO questions(lesson_id,prompt,options,answer,explanation) VALUES
(1,'Translate "Hello"','Hola|Gracias|Adiós','Hola','Hola means hello.'),
(1,'What does "Gracias" mean?','Please|Thank you|Sorry','Thank you','Gracias is thank you.'),
(1,'Translate "Goodbye"','Hola|Adiós|Sí','Adiós','Adiós means goodbye.'),
(1,'Type the Spanish word for "Yes"',NULL,'Sí','Sí means yes.'),
(2,'Translate "Water"','Agua|Pan|Leche','Agua','Agua is water.'),
(2,'What does "Pan" mean?','Rice|Bread|Fish','Bread','Pan is bread.'),
(2,'Translate "Milk"','Queso|Leche|Jugo','Leche','Leche is milk.'),
(2,'Type the Spanish word for "Apple"',NULL,'Manzana','Manzana means apple.'),
(3,'Translate "Hello"','Bonjour|Merci|Salut à demain','Bonjour','Bonjour means hello.'),
(3,'What does "Merci" mean?','Thank you|Please|No','Thank you','Merci is thank you.'),
(3,'Translate "Goodbye"','Oui|Au revoir|Bonsoir','Au revoir','Au revoir means goodbye.'),
(3,'Type the French word for "Yes"',NULL,'Oui','Oui means yes.'),
(4,'Translate "Mother"','Mère|Père|Sœur','Mère','Mère is mother.'),
(4,'What does "Frère" mean?','Sister|Brother|Uncle','Brother','Frère is brother.'),
(4,'Translate "Father"','Fils|Père|Fille','Père','Père is father.'),
(4,'Type the French word for "Sister"',NULL,'Soeur','Sœur (or soeur) means sister.');
INSERT INTO courses VALUES (3,'German','Start speaking German');
INSERT INTO lessons VALUES (5,3,'Greetings'),(6,3,'Numbers');
INSERT INTO questions(lesson_id,prompt,options,answer,explanation) VALUES
(5,'Translate "Hello"','Hallo|Danke|Nein','Hallo','Hallo means hello.'),
(5,'What does "Danke" mean?','Please|Thank you|Bye','Thank you','Danke is thank you.'),
(5,'Type the German word for "Yes"',NULL,'Ja','Ja means yes.'),
(6,'Translate "One"','Eins|Zwei|Drei','Eins','Eins is one.'),
(6,'What does "Drei" mean?','Two|Three|Four','Three','Drei is three.'),
(6,'Type the German word for "Two"',NULL,'Zwei','Zwei means two.'),
(1,'Listen: Buenos días','Good morning|Good night|See you','Good morning','Buenos días means good morning.'),
(2,'Listen: Café','Tea|Coffee|Juice','Coffee','Café is coffee.'),
(3,'Listen: Bonsoir','Good evening|Good morning|Goodbye','Good evening','Bonsoir means good evening.'),
(4,'Listen: Famille','Friend|Family|Home','Family','Famille is family.'),
(5,'Listen: Guten Morgen','Good morning|Good night|Thank you','Good morning','Guten Morgen means good morning.'),
(6,'Listen: Vier','Five|Four|Nine','Four','Vier is four.');
SQL;

$more = <<<'SQL'
INSERT INTO courses VALUES
(4,'Italian','Say ciao like a local'),
(5,'Japanese','Hello, thanks and more (romaji)'),
(6,'Dutch','Friendly phrases for beginners'),
(7,'Russian','First words in romanized Russian'),
(8,'Urdu','Everyday words in Roman Urdu');
INSERT INTO lessons VALUES
(7,4,'Greetings'),(8,4,'Basics'),(9,5,'Greetings'),(10,5,'Basics'),(11,6,'Greetings'),(12,6,'Basics'),
(13,7,'Greetings'),(14,7,'Basics'),(15,8,'Greetings'),(16,8,'Basics');
INSERT INTO questions(lesson_id,prompt,options,answer,explanation) VALUES
(7,'Translate "Hello"','Ciao|Grazie|Arrivederci','Ciao','Ciao means hello.'),
(7,'What does "Grazie" mean?','Thank you|Please|Sorry','Thank you','Grazie is thank you.'),
(7,'Type the Italian word for "Yes"',NULL,'Sì','Sì means yes.'),
(7,'Listen: Arrivederci','Goodbye|Hello|Thank you','Goodbye','Arrivederci means goodbye.'),
(8,'Translate "Water"','Acqua|Pane|Latte','Acqua','Acqua is water.'),
(8,'What does "Pane" mean?','Bread|Cheese|Rice','Bread','Pane is bread.'),
(8,'Type the Italian word for "Good morning"',NULL,'Buongiorno','Buongiorno means good morning.'),
(8,'Listen: Buonanotte','Good night|Good morning|Goodbye','Good night','Buonanotte means good night.'),
(9,'Translate "Hello"','Konnichiwa|Arigatou|Sayounara','Konnichiwa','Konnichiwa means hello.'),
(9,'What does "Arigatou" mean?','Thank you|Sorry|Please','Thank you','Arigatou is thank you.'),
(9,'Type the Japanese word for "Yes"',NULL,'Hai','Hai means yes.'),
(9,'Listen: Sayounara','Goodbye|Hello|Thank you','Goodbye','Sayounara means goodbye.'),
(10,'Translate "Water"','Mizu|Gohan|Ocha','Mizu','Mizu is water.'),
(10,'What does "Ocha" mean?','Tea|Rice|Fish','Tea','Ocha is tea.'),
(10,'Type the Japanese word for "No"',NULL,'Iie','Iie means no.'),
(10,'Listen: Ohayou','Good morning|Good night|Thank you','Good morning','Ohayou means good morning.'),
(11,'Translate "Hello"','Hallo|Dank je|Tot ziens','Hallo','Hallo means hello.'),
(11,'What does "Dank je" mean?','Thank you|Please|Sorry','Thank you','Dank je is thank you.'),
(11,'Type the Dutch word for "Yes"',NULL,'Ja','Ja means yes.'),
(11,'Listen: Tot ziens','Goodbye|Hello|Thank you','Goodbye','Tot ziens means goodbye.'),
(12,'Translate "Milk"','Melk|Water|Kaas','Melk','Melk is milk.'),
(12,'What does "Brood" mean?','Bread|Milk|Cheese','Bread','Brood is bread.'),
(12,'Type the Dutch word for "Cheese"',NULL,'Kaas','Kaas means cheese.'),
(12,'Listen: Goedemorgen','Good morning|Good night|Goodbye','Good morning','Goedemorgen means good morning.'),
(13,'Translate "Hello"','Privet|Spasibo|Da','Privet','Privet means hello.'),
(13,'What does "Spasibo" mean?','Thank you|Please|Sorry','Thank you','Spasibo is thank you.'),
(13,'Type the Russian word for "Yes"',NULL,'Da','Da means yes.'),
(13,'Listen: Do svidaniya','Goodbye|Hello|Thank you','Goodbye','Do svidaniya means goodbye.'),
(14,'Translate "Water"','Voda|Khleb|Moloko','Voda','Voda is water.'),
(14,'What does "Khleb" mean?','Bread|Milk|Fish','Bread','Khleb is bread.'),
(14,'Type the Russian word for "No"',NULL,'Net','Net means no.'),
(14,'Listen: Dobroe utro','Good morning|Good night|Goodbye','Good morning','Dobroe utro means good morning.'),
(15,'Translate "Hello"','Salaam|Shukriya|Khuda hafiz','Salaam','Salaam means hello.'),
(15,'What does "Shukriya" mean?','Thank you|Sorry|Please','Thank you','Shukriya is thank you.'),
(15,'Type the Urdu word for "Thank you"',NULL,'Shukriya','Shukriya means thank you.'),
(15,'Listen: Khuda hafiz','Goodbye|Hello|Thank you','Goodbye','Khuda hafiz means goodbye.'),
(16,'Translate "Milk"','Doodh|Paani|Roti','Doodh','Doodh is milk.'),
(16,'What does "Paani" mean?','Water|Bread|Milk','Water','Paani is water.'),
(16,'Type the Urdu word for "Bread"',NULL,'Roti','Roti means bread.'),
(16,'Listen: Subah bakhair','Good morning|Good night|Goodbye','Good morning','Subah bakhair means good morning.');
SQL;

if (isset($_GET['action'])) {
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
header('Content-Type: application/json');

function out($d, $code = 200) { http_response_code($code); echo json_encode($d); exit; }
function fail($m, $code = 400) { out(['error' => $m], $code); }
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function uid() { return $_SESSION['uid'] ?? fail('Please log in first.', 401); }
function clean($s) {
  $s = mb_strtolower(trim($s, " \t\n.!?¿¡"), 'UTF-8');
  return strtr($s, ['á'=>'a','é'=>'e','è'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u','ö'=>'o','ä'=>'a','ê'=>'e','ç'=>'c','œ'=>'oe','ì'=>'i','à'=>'a','ò'=>'o','ù'=>'u','â'=>'a','î'=>'i','ô'=>'o','û'=>'u','ß'=>'ss']);
}
function me() {
  return q('SELECT id,name,email,role,xp, IF(last_active >= ?, streak, 0) streak FROM users WHERE id=?',
    [date('Y-m-d', strtotime('-1 day')), uid()])->fetch();
}

try {
  $user = 'root'; $pass = '';
$opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
$dsn = 'mysql:host=127.0.0.1;charset=utf8mb4';
try {
  $pdo = new PDO("$dsn;dbname=duolingo_clone_v2", $user, $pass, $opt);
} catch (PDOException $e) {
  if ($e->getCode() != 1049) throw $e;
  $pdo = new PDO($dsn, $user, $pass, $opt);
  foreach (preg_split('/;\s*\n/', $schema . "\n") as $sql)
    if (trim($sql) !== '') $pdo->exec($sql);
}
$pdo->prepare('SET time_zone = ?')->execute([date('P')]);
  // adds the extra courses to new and existing databases (runs once)
  if ((int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn() < 8) {
    $pdo->beginTransaction();
    foreach (preg_split('/;\s*\n/', $more . "\n") as $sql) if (trim($sql) !== '') $pdo->exec($sql);
    $pdo->commit();
  }

  $a = $_GET['action'] ?? '';
  $in = [];
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) fail('JSON only.');
    $in = json_decode(file_get_contents('php://input'), true) ?: [];
  } elseif (in_array($a, ['register','login','logout','answer','finish','add_question','delete_question','password'])) fail('Use POST.', 405);
  $v = fn($k) => trim((string)($in[$k] ?? ''));

  switch ($a) {
    case 'register':
      if (mb_strlen($v('name')) < 2) fail('Enter your name.');
      if (!filter_var($v('email'), FILTER_VALIDATE_EMAIL)) fail('Enter a valid email.');
      if (strlen($v('password')) < 8) fail('Password needs at least 8 characters.');
      if (q('SELECT 1 FROM users WHERE email=?', [$v('email')])->fetch()) fail('That email is already registered.');
      $role = q('SELECT COUNT(*) FROM users')->fetchColumn() ? 'learner' : 'admin'; // first account is admin
      q('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)',
        [mb_substr($v('name'), 0, 60), $v('email'), password_hash($v('password'), PASSWORD_DEFAULT), $role]);
      session_regenerate_id(true);
      $_SESSION['uid'] = (int)$pdo->lastInsertId();
      out(me());
    case 'login':
      $u = q('SELECT id,password_hash FROM users WHERE email=?', [$v('email')])->fetch();
      if (!$u || !password_verify($v('password'), $u['password_hash'])) fail('Wrong email or password.');
      session_regenerate_id(true);
      $_SESSION['uid'] = $u['id'];
      out(me());
    case 'logout': session_destroy(); out(['ok' => true]);
    case 'me': out(me());
    case 'courses':
      $rows = q('SELECT l.id, l.title, c.name course, c.description,
        (SELECT MAX(score) FROM attempts a WHERE a.lesson_id=l.id AND a.user_id=?) best,
        (SELECT COUNT(*) FROM questions x WHERE x.lesson_id=l.id) total
        FROM lessons l JOIN courses c ON c.id=l.course_id ORDER BY c.id,l.id', [uid()])->fetchAll();
      out($rows);
    case 'lesson':
      uid();
      $id = (int)($_GET['id'] ?? 0);
      $locked = q('SELECT COUNT(*) FROM lessons p JOIN lessons l ON p.course_id=l.course_id AND p.id<l.id
        WHERE l.id=? AND NOT EXISTS(SELECT 1 FROM attempts a WHERE a.lesson_id=p.id AND a.user_id=?)', [$id, uid()])->fetchColumn();
      if ($locked) fail('Finish the earlier lesson first.', 403);
      $rows = q('SELECT id,prompt,options FROM questions WHERE lesson_id=? ORDER BY id', [$id])->fetchAll();
      if (!$rows) fail('This lesson has no questions yet.', 404);
      $_SESSION['quiz'] = ['lesson' => $id, 'ids' => array_column($rows, 'id'), 'done' => []];
      foreach ($rows as &$r) if ($r['options']) { $r['options'] = explode('|', $r['options']); shuffle($r['options']); }
      out($rows);
    case 'answer':
      uid();
      $id = (int)$v('id');
      $z = $_SESSION['quiz'] ?? null;
      if (!$z || !in_array($id, $z['ids']) || isset($z['done'][$id])) fail('Restart the lesson.');
      $r = q('SELECT answer,explanation FROM questions WHERE id=?', [$id])->fetch();
      $ok = clean($v('answer')) === clean($r['answer']);
      $_SESSION['quiz']['done'][$id] = $ok;
      $hearts = 3 - count(array_filter($_SESSION['quiz']['done'], fn($x) => !$x));
      if ($hearts < 1) unset($_SESSION['quiz']);
      out(['correct' => $ok, 'hearts' => $hearts] + $r);
    case 'finish':
      $u = uid();
      $z = $_SESSION['quiz'] ?? null;
      if (!$z || count($z['done']) < count($z['ids'])) fail('Answer every question first.');
      $score = count(array_filter($z['done']));
      $best = (int)q('SELECT MAX(score) FROM attempts WHERE user_id=? AND lesson_id=?', [$u, $z['lesson']])->fetchColumn();
      $earned = max(0, $score - $best) * 10 + 2; // 10 per newly mastered answer, 2 for practice
      q('INSERT INTO attempts(user_id,lesson_id,score,total,earned) VALUES(?,?,?,?,?)', [$u, $z['lesson'], $score, count($z['ids']), $earned]);
      // streak is assigned before last_active, so it sees the old date
      q('UPDATE users SET xp=xp+?, streak=CASE WHEN last_active=? THEN streak WHEN last_active=? THEN streak+1 ELSE 1 END, last_active=? WHERE id=?',
        [$earned, date('Y-m-d'), date('Y-m-d', strtotime('-1 day')), date('Y-m-d'), $u]);
      unset($_SESSION['quiz']);
      out(['score' => $score, 'total' => count($z['ids']), 'xp' => $earned]);
    case 'dashboard':
      out(['user' => me(),
        'today' => (int)q('SELECT SUM(earned) FROM attempts WHERE user_id=? AND DATE(created_at)=CURDATE()', [uid()])->fetchColumn(),
        'perfect' => (bool)q('SELECT 1 FROM attempts WHERE user_id=? AND score=total LIMIT 1', [uid()])->fetch(),
        'history' => q('SELECT c.name course,l.title,a.score,a.total,a.created_at FROM attempts a
          JOIN lessons l ON l.id=a.lesson_id JOIN courses c ON c.id=l.course_id
          WHERE a.user_id=? ORDER BY a.id DESC LIMIT 10', [uid()])->fetchAll()]);
    case 'words':
      out(q('SELECT DISTINCT c.name course, x.prompt, x.answer, x.explanation FROM questions x
        JOIN lessons l ON l.id=x.lesson_id JOIN courses c ON c.id=l.course_id
        JOIN attempts a ON a.lesson_id=l.id AND a.user_id=? ORDER BY c.id, x.id', [uid()])->fetchAll());
    case 'week':
      out(q('SELECT DATE(created_at) day, SUM(earned) xp FROM attempts WHERE user_id=? AND created_at >= CURDATE() - INTERVAL 6 DAY GROUP BY day', [uid()])->fetchAll());
    case 'admin':
      if (me()['role'] !== 'admin') fail('Admins only.', 403);
      out(['users' => q('SELECT name,email,role,xp FROM users ORDER BY id')->fetchAll(),
        'attempts' => q('SELECT COUNT(*) FROM attempts')->fetchColumn(),
        'questions' => q('SELECT id,prompt,answer FROM questions ORDER BY id DESC')->fetchAll()]);
    case 'delete_question':
      if (me()['role'] !== 'admin') fail('Admins only.', 403);
      q('DELETE FROM questions WHERE id=?', [(int)$v('id')]);
      out(['ok' => true]);
    case 'password':
      $u = q('SELECT password_hash FROM users WHERE id=?', [uid()])->fetch();
      if (!password_verify($v('old'), $u['password_hash'])) fail('Current password is wrong.');
      if (strlen($v('new')) < 8) fail('New password needs at least 8 characters.');
      q('UPDATE users SET password_hash=? WHERE id=?', [password_hash($v('new'), PASSWORD_DEFAULT), uid()]);
      out(['ok' => true]);
    case 'leaderboard':
      uid();
      out(q('SELECT name,xp FROM users ORDER BY xp DESC, id LIMIT 10')->fetchAll());
    case 'add_question':
      if (me()['role'] !== 'admin') fail('Admins only.', 403);
      $opts = $v('options');
      if (!$v('prompt') || !$v('answer')) fail('Prompt and answer are required.');
      if ($opts && !in_array($v('answer'), explode('|', $opts), true)) fail('The answer must be one of the choices.');
      q('INSERT INTO questions(lesson_id,prompt,options,answer,explanation) VALUES(?,?,?,?,?)',
        [(int)$v('lesson_id'), $v('prompt'), $opts ?: null, $v('answer'), $v('explanation')]);
      out(['ok' => true]);
    default: fail('Unknown action.', 404);
  }
} catch (PDOException $e) {
  error_log($e->getMessage());
  fail('Database error. Check that MySQL is running and database.sql is imported.', 500);
}

exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Duolingo Clone: small steps, big progress</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
<style>
:root{--green:#58cc02;--gd:#58a700;--ink:#4b4b4b;--muted:#777;--bg:#fff;--card:#fff;--line:#e5e5e5;--soft:#f7f7f7;--yellow:#ffc800;--red:#ff4b4b;--blue:#1cb0f6}
body.dark{--ink:#f1f1f1;--muted:#b4b4b4;--bg:#131f24;--card:#1a2b32;--line:#37464f;--soft:#202f36}
*{box-sizing:border-box}[hidden]{display:none!important}
body{margin:0;padding:0 340px 0 250px;background:var(--bg);color:var(--ink);font:700 1rem Nunito,system-ui,sans-serif;line-height:1.5}
header{position:fixed;inset:0 auto 0 0;width:250px;background:var(--bg);border-right:2px solid var(--line);padding:24px 14px;display:flex;flex-direction:column;gap:20px;overflow-y:auto;z-index:5}
.brand{color:var(--green);font-weight:800;font-size:1.7rem;text-decoration:none;padding:0 12px;letter-spacing:-1px}
nav{display:flex;flex-direction:column;gap:6px}
nav a{color:var(--muted);text-decoration:none;padding:12px 14px;border:2px solid transparent;border-radius:14px;font-weight:800;font-size:.9rem;letter-spacing:.8px;text-transform:uppercase}
nav a:hover{background:var(--soft)}nav a.on{background:#ddf4ff;border-color:#84d8ff;color:var(--blue)}
body.dark nav a.on{background:#18343f}
#theme{margin:10px 4px 0;background:var(--soft);color:var(--muted);border-color:var(--line)}#pill{display:none}
main#app{max-width:760px;margin:0 auto;padding:36px 28px 90px}main.in{animation:in .25s}
@keyframes in{from{opacity:0;transform:translateY(8px)}}
#side{position:fixed;top:0;right:0;width:340px;padding:28px 24px;display:flex;flex-direction:column;gap:16px}#side:empty{display:none}
.stats{display:flex;justify-content:space-between;font-size:1.1rem;color:#ff9600;padding:0 6px}.stats span:last-child{color:var(--yellow)}
a{color:var(--blue)}h1{font-size:2rem;line-height:1.2;margin:0 0 10px;font-weight:800}h2{font-size:1.5rem;margin:.4em 0}p{color:var(--muted)}
button,.btn{font:800 .95rem Nunito,sans-serif;letter-spacing:.8px;text-transform:uppercase;display:inline-block;background:var(--green);color:#fff;border:0;border-bottom:4px solid var(--gd);border-radius:16px;padding:13px 24px;cursor:pointer;text-decoration:none;text-align:center}
button:hover,.btn:hover{filter:brightness(1.07)}button:active,.btn:active{transform:translateY(3px);border-bottom-width:1px}
button:disabled{background:var(--line);color:#afafaf;border-color:#cfcfcf;cursor:not-allowed;transform:none}
.btn.alt{background:var(--card);color:var(--blue);border:2px solid var(--line);border-bottom-width:4px}
:focus-visible{outline:3px solid var(--blue);outline-offset:3px}
input,select{width:100%;font:inherit;padding:14px;margin:6px 0 14px;border:2px solid var(--line);border-radius:14px;background:var(--soft);color:var(--ink)}
input:focus,select:focus{outline:0;border-color:var(--blue)}main form{max-width:420px}
.option{display:block;width:100%;margin:12px 0;text-align:left;text-transform:none;letter-spacing:0;font-size:1.05rem;background:var(--card);color:var(--ink);border:2px solid var(--line);border-bottom-width:4px;padding:16px 18px}
.option:hover{background:var(--soft)}.option.sel{background:#ddf4ff;border-color:var(--blue);color:#1899d6}
.hero{text-align:center;padding:50px 10px 20px}.hero h1{font-size:2.3rem}.hero .btn{display:block;max-width:340px;margin:12px auto}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin:20px 0}
.card{background:var(--card);border:2px solid var(--line);border-bottom-width:4px;border-radius:18px;padding:20px;text-align:center;color:var(--ink);text-decoration:none}
a.card:hover{background:var(--soft)}.card b{display:block;font-size:1.5rem}
.ring{width:92px;height:92px;border-radius:50%;margin:0 auto 10px;display:grid;place-content:center;font-weight:800;background:radial-gradient(var(--card) 58%,#0000 60%),conic-gradient(var(--green) calc(var(--p)*1%),var(--line) 0)}
.bar{height:16px;background:var(--line);border-radius:20px;overflow:hidden;flex:1}.bar i{display:block;height:100%;background:var(--green);border-radius:20px;transition:width .4s}
.banner{background:var(--green);color:#fff;border-radius:18px;padding:18px 22px;margin:28px 0 8px;box-shadow:0 4px 0 var(--gd)}
.banner h2,.banner p,.banner small{margin:0;color:#fff;font-weight:800}.banner.French{background:#1cb0f6;box-shadow:0 4px 0 #1899d6}.banner.German{background:#ce82ff;box-shadow:0 4px 0 #a568cc}
.path{display:flex;flex-direction:column;align-items:center;gap:18px;padding:24px 0}
.node{position:relative;display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--ink);text-decoration:none;font-size:.85rem}
.node:nth-child(4n+2){translate:60px}.node:nth-child(4n){translate:-60px}
.dot{width:76px;height:70px;border-radius:50%;display:grid;place-content:center;font-size:1.8rem;color:#fff;background:var(--green);border-bottom:7px solid var(--gd)}
.node:hover .dot{filter:brightness(1.08)}.node.done .dot{background:var(--yellow);border-color:#d9a900}.node.locked{pointer-events:none}.node.locked .dot{background:var(--line);border-color:#cfcfcf;color:#afafaf}
.start{position:absolute;top:-30px;background:var(--card);color:var(--green);border:2px solid var(--line);border-radius:12px;padding:2px 12px;font-weight:800;animation:bob 1s infinite alternate}
@keyframes bob{to{transform:translateY(-5px)}}
.note{padding:14px;border-radius:14px;background:var(--soft)}.note.bad{color:var(--red);border:2px solid var(--red)}
table{width:100%;border-collapse:collapse}td{padding:12px 6px;border-bottom:2px solid var(--line)}.scroll{overflow-x:auto}
.flip{min-height:120px;text-transform:none;letter-spacing:0;background:var(--card);color:var(--ink);border:2px solid var(--line);border-bottom-width:4px}
.chart{display:flex;align-items:flex-end;gap:10px;height:150px}.chart div{flex:1;text-align:center;font-size:.75rem;color:var(--muted)}.chart i{display:block;background:var(--green);border-radius:8px 8px 0 0;min-height:4px}
.top{display:flex;align-items:center;gap:16px;max-width:760px;margin:0 auto 40px}.top a{font-size:1.5rem;color:var(--muted);text-decoration:none}.top b{color:var(--red)}
.q{max-width:640px;margin:auto}.speaker{font-size:1.6rem;padding:14px 22px;background:var(--blue);border-color:#1899d6}
.foot{position:fixed;left:0;right:0;bottom:0;padding:20px 8%;border-top:2px solid var(--line);background:var(--bg);display:flex;justify-content:space-between;align-items:center;gap:14px}
.foot #msg{font-size:1.2rem;font-weight:800}.foot #msg small{display:block;font-size:.9rem}.foot.ok{background:#d7ffb8;color:var(--gd)}.foot.bad{background:#ffdfe0;color:#ea2b2b}
.foot.bad #check{background:var(--red);border-color:#ea2b2b}.foot #check{min-width:170px}
.confetti{position:fixed;top:-12px;width:10px;height:14px;animation:fall 2s ease-in forwards;z-index:10}@keyframes fall{to{transform:translateY(105vh) rotate(720deg)}}
.badge-off{opacity:.5}body.focus{padding:0}body.focus header,body.focus #side{display:none}body.focus main#app{padding:30px 20px 140px}
@media(max-width:1250px){body{padding-right:0}#side{display:none}}
@media(max-width:850px){body{padding-left:0}header{position:sticky;top:0;width:100%;flex-direction:row;align-items:center;padding:8px 12px;border-right:0;border-bottom:2px solid var(--line)}.brand{font-size:1.2rem}nav{flex-direction:row;overflow-x:auto}nav a{white-space:nowrap;padding:8px 10px}#theme{margin:0}main#app{padding:24px 16px 80px}.foot{padding:14px 5%}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
.brand:before{content:"🦉";font-size:1.9rem;margin-right:8px}
.mascot{position:relative;display:inline-block;margin-bottom:18px}
.owl{background:none;border:0;padding:0;font-size:5.5rem;line-height:1;cursor:pointer;display:block;animation:bob 1.2s infinite alternate}
.owl.jump{animation:jump .5s}@keyframes jump{40%{transform:translateY(-34px) rotate(-12deg)}}
.bubble{position:absolute;left:105%;top:0;white-space:nowrap;background:var(--card);border:2px solid var(--line);border-radius:16px;padding:8px 16px;color:var(--ink);font-weight:800}
.bubble:before{content:"";position:absolute;left:-9px;top:18px;width:14px;height:14px;background:var(--card);border-left:2px solid var(--line);border-bottom:2px solid var(--line);rotate:45deg}
.chips{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:16px}
.chip{background:var(--card);color:var(--ink);border:2px solid var(--line);border-bottom-width:4px;text-transform:none;letter-spacing:0}
.chip.on{background:#ddf4ff;border-color:var(--blue);color:#1899d6}
.demo{max-width:560px;margin:10px auto;text-align:left}.demo .bar{margin-bottom:14px}.demo .option{transition:background .2s}
#snd{margin:6px 4px 0;background:var(--soft);color:var(--muted);border-color:var(--line)}
header{scrollbar-width:thin;scrollbar-color:#58cc02 transparent}
header::-webkit-scrollbar{width:6px}
header::-webkit-scrollbar-track{background:transparent}
header::-webkit-scrollbar-thumb{background:#58cc02;border-radius:10px}
.flag{border-radius:5px;box-shadow:0 0 0 1px #0002;vertical-align:middle;overflow:hidden;flex:none}
.chip .flag,.card .flag{margin-right:6px}.banner{display:flex;align-items:center;gap:18px}.banner .flag{box-shadow:0 0 0 2px #fff8}
.banner.Italian{background:#14b8a6;box-shadow:0 4px 0 #0f9488}.banner.Japanese{background:#ef4444;box-shadow:0 4px 0 #c93636}
.banner.Dutch{background:#f59e0b;box-shadow:0 4px 0 #c98200}.banner.Russian{background:#6366f1;box-shadow:0 4px 0 #4f52c9}.banner.Urdu{background:#15803d;box-shadow:0 4px 0 #116430}
.langs{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;margin:12px 0 4px}
.lang{display:flex;flex-direction:column;align-items:center;gap:6px;text-transform:none;letter-spacing:0;background:var(--card);color:var(--ink);border:2px solid var(--line);border-bottom-width:4px;padding:16px 10px}
.lang:hover{background:var(--soft)}.lang small{color:var(--muted)}
.brand{font-size:1.45rem;white-space:nowrap}
</style>
</head>
<body>
<header>
  <a class="brand" href="#home">Duolingo Clone</a>
  <nav><a href="#home">🏠 Home</a><a href="#courses">📚 Learn</a><a href="#awards">🎖️ Achievements</a><a href="#words">🃏 Flashcards</a><a href="#speed">⚡ Speed round</a><a href="#admin">🛠️ Admin</a><a href="#leaders">🏆 Leaderboard</a><a href="#profile">👤 Profile</a><button id="theme">Dark mode</button><button id="snd">🔊 Sound on</button></nav><div id="pill"></div>
</header>
<main id="app" aria-live="polite"></main>
<aside id="side"></aside>
<script>
const app = document.getElementById('app');
const esc = s => String(s).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
let user = null;

async function api(action, body, query = '') {
  const res = await fetch(`index.php?action=${action}${query}`, body
    ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) } : {});
  const data = await res.json().catch(() => ({ error: 'Server error. Open the site through Apache (http://localhost).' }));
  if (!res.ok || data.error) throw Object.assign(new Error(data.error), { status: res.status });
  return data;
}
const show = html => { app.innerHTML = html; };
const problem = e => e.status === 401 ? (location.hash = 'login')
  : app.insertAdjacentHTML('afterbegin', `<p class="note bad">${esc(e.message)}</p>`);
function onSubmit(fn) {
  app.querySelector('form').onsubmit = async e => {
    e.preventDefault();
    try { await fn(Object.fromEntries(new FormData(e.target))); } catch (err) { problem(err); }
  };
}

let sound = true;
try { sound = localStorage.getItem('sound') !== '0'; } catch {}
// Japanese, Russian and Urdu are written in Latin letters, so they use the English voice
const LANG = { Spanish: 'es-ES', French: 'fr-FR', German: 'de-DE', Italian: 'it-IT', Dutch: 'nl-NL', Japanese: 'en-US', Russian: 'en-US', Urdu: 'en-US' };
const v3 = (a, b, c, d) => `<rect width="30" height="20" fill="#fff"/>` + [a, b, c].map((f, i) => d ? `<rect x="${i * 10}" width="10" height="20" fill="${f}"/>` : `<rect y="${i * 6.67}" width="30" height="6.67" fill="${f}"/>`).join('');
const star = [...Array(10)].map((_, i) => { const a = -Math.PI / 2 + i * Math.PI / 5, r = i % 2 ? 0.9 : 2.2; return (22.4 + r * Math.cos(a)).toFixed(2) + ',' + (7.3 + r * Math.sin(a)).toFixed(2); }).join(' ');
// flags are drawn as SVG because Windows does not show flag emojis
const FLAG_ART = {
  Spanish: '<rect width="30" height="20" fill="#c60b1e"/><rect y="5" width="30" height="10" fill="#ffc400"/>',
  French: v3('#0055a4', '#fff', '#ef4135', 1), German: v3('#000', '#dd0000', '#ffce00'), Italian: v3('#009246', '#fff', '#ce2b37', 1),
  Dutch: v3('#ae1c28', '#fff', '#21468b'), Russian: v3('#fff', '#0039a6', '#d52b1e'),
  Japanese: '<rect width="30" height="20" fill="#fff"/><circle cx="15" cy="10" r="6" fill="#bc002d"/>',
  Urdu: `<rect width="30" height="20" fill="#01411c"/><rect width="7.5" height="20" fill="#fff"/><circle cx="18.6" cy="10" r="5" fill="#fff"/><circle cx="20.2" cy="8.9" r="4.3" fill="#01411c"/><polygon fill="#fff" points="${star}"/>`
};
const flag = (name, w = 32) => FLAG_ART[name] ? `<svg class="flag" viewBox="0 0 30 20" width="${w}" height="${Math.round(w * 2 / 3)}" role="img" aria-label="${name} flag">${FLAG_ART[name]}</svg>` : '🌐';
function speakText(text, course) {
  if (!sound || !window.speechSynthesis) return;
  const u = new SpeechSynthesisUtterance(text);
  u.lang = LANG[course] || 'en-US';
  u.rate = 0.85;
  speechSynthesis.cancel(); speechSynthesis.speak(u);
}
// the word in the language being learned, whichever side of the question it is on
const targetOf = (p, a) => p.match(/^What does "(.+)" mean/)?.[1] || (p.startsWith('Listen: ') ? p.slice(8) : a);
const snd = document.getElementById('snd');
const paintSnd = () => { snd.textContent = sound ? '🔊 Sound on' : '🔇 Sound off'; };
paintSnd();
snd.onclick = () => {
  sound = !sound; paintSnd();
  if (!sound) speechSynthesis.cancel();
  try { localStorage.setItem('sound', sound ? '1' : '0'); } catch {}
};
let audio;
function beep(ok) {
  if (!sound) return;
  try {
    audio ||= new AudioContext();
    const o = audio.createOscillator(), g = audio.createGain();
    o.frequency.value = ok ? 880 : 200; g.gain.value = 0.08;
    o.connect(g).connect(audio.destination); o.start(); o.stop(audio.currentTime + 0.18);
  } catch {}
}
function confetti() {
  for (let i = 0; i < 70; i++) {
    const p = document.createElement('i');
    p.className = 'confetti';
    p.style.cssText = `left:${Math.random() * 100}vw;background:hsl(${Math.random() * 360} 85% 55%);animation-delay:${Math.random() / 2}s`;
    document.body.append(p);
    setTimeout(() => p.remove(), 2800);
  }
}
const theme = document.getElementById('theme');
const setDark = on => { document.body.classList.toggle('dark', on); theme.textContent = on ? 'Light mode' : 'Dark mode'; };
try { setDark(localStorage.getItem('dark') === '1'); } catch {}
theme.onclick = () => {
  const on = !document.body.classList.contains('dark');
  setDark(on);
  try { localStorage.setItem('dark', on ? '1' : '0'); } catch {}
};
addEventListener('keydown', e => {
  if (e.target.matches('input,select')) return;
  const b = app.querySelectorAll('.option')[e.key - 1];
  if (b && !b.disabled) b.click();
});
function onSubmitLast(fn) {
  app.querySelector('form:not(#pw)').onsubmit = async e => {
    e.preventDefault();
    try { await fn(Object.fromEntries(new FormData(e.target))); } catch (err) { problem(err); }
  };
}
function certificate(name, course) {
  const c = document.createElement('canvas');
  c.width = 1200; c.height = 800;
  const x = c.getContext('2d');
  x.fillStyle = '#fff'; x.fillRect(0, 0, 1200, 800);
  x.strokeStyle = '#2f9e44'; x.lineWidth = 24; x.strokeRect(30, 30, 1140, 740);
  x.fillStyle = '#17301f'; x.textAlign = 'center';
  [['Certificate of Completion', 60, 220], [name, 72, 390], [`completed the ${course} course`, 36, 500],
   ['Duolingo Clone, ' + new Date().toLocaleDateString('en-GB'), 28, 660]].forEach(([t, size, y]) => {
    x.font = `600 ${size}px sans-serif`; x.fillText(t, 600, y, 1050);
  });
  const a = document.createElement('a');
  a.href = c.toDataURL(); a.download = `${course}-certificate.png`; a.click();
}
const pages = {
  async home() {
    let u, rows;
    try { u = await api('me'); rows = await api('courses'); } catch { return pages.landing(); }
    const next = rows.find((l, i) => l.best === null && (i === 0 || rows[i - 1].course !== l.course || rows[i - 1].best !== null));
    show(`<div class="hero"><h1>Hi, ${esc(u.name)}</h1><p>${u.streak}-day streak and ${u.xp} XP so far.</p>
      <a class="btn" href="#${next ? 'lesson-' + next.id : 'speed'}">${next ? `Continue: ${esc(next.course)}, ${esc(next.title)}` : 'Play a speed round'}</a></div>
      <div class="cards">${[...new Set(rows.map(r => r.course))].map(c => {
        const list = rows.filter(r => r.course === c);
        const done = list.filter(r => r.best !== null).length;
        const pct = Math.round(done / list.length * 100);
        return `<div class="card"><div class="ring" style="--p:${pct}">${pct}%</div>${flag(c, 28)} ${esc(c)}<br>
          ${pct === 100 ? `<button data-cert="${esc(c)}">Get certificate</button>` : `<small>${done} of ${list.length} lessons</small>`}</div>`;
      }).join('')}</div>`);
    const words = [['Gracias', 'Thank you', 'es-ES'], ['Bonjour', 'Hello', 'fr-FR'], ['Freund', 'Friend', 'de-DE'], ['Amigo', 'Friend', 'es-ES'], ['Merci', 'Thank you', 'fr-FR']];
    const [word, meaning, lang] = words[Math.floor(Date.now() / 864e5) % words.length];
    app.insertAdjacentHTML('beforeend', `<div class="card"><small>Word of the day</small><b>${word}</b>${meaning}<br><button id="say">🔊 Listen</button></div>
      <div class="cards">${[['⚡ Speed round', 'speed'], ['🃏 Flashcards', 'words'], ['🎖️ Achievements', 'awards'], ['🏆 Leaderboard', 'leaders']]
        .map(([t, h]) => `<a class="card" href="#${h}">${t}</a>`).join('')}</div>`);
    document.getElementById('say').onclick = () => {
      const m = new SpeechSynthesisUtterance(word);
      m.lang = lang;
      speechSynthesis.speak(m);
    };
    app.querySelectorAll('[data-cert]').forEach(b => b.onclick = () => certificate(u.name, b.dataset.cert));
  },
  async awards() {
    const u = await api('me');
    const rows = await api('courses');
    const done = rows.filter(r => r.best !== null).length;
    const perfect = rows.filter(r => r.best !== null && r.best >= r.total).length;
    const list = [['First steps', done, 1], ['Explorer', done, 3], ['Graduate', done, rows.length], ['Perfectionist', perfect, 3],
      ['On fire', u.streak, 7], ['XP hunter', u.xp, 100], ['XP master', u.xp, 500]];
    show('<h2>Achievements</h2><div class="cards">' + list.map(([name, have, need]) =>
      `<div class="card ${have < need ? 'badge-off' : ''}"><b>${have < need ? '🔒' : '🏅'}</b>${name}
      <div class="bar"><i style="width:${Math.min(have / need, 1) * 100}%"></i></div><small>${Math.min(have, need)} / ${need}</small></div>`).join('') + '</div>');
  },
  landing() {
    const demo = {
      Spanish: [['Hello', 'Hola', ['Gracias', 'Hola', 'Adiós']], ['Thank you', 'Gracias', ['Gracias', 'Sí', 'Agua']], ['Water', 'Agua', ['Pan', 'Agua', 'Leche']]],
      French: [['Hello', 'Bonjour', ['Merci', 'Oui', 'Bonjour']], ['Thank you', 'Merci', ['Merci', 'Pain', 'Non']], ['Goodbye', 'Au revoir', ['Au revoir', 'Bonsoir', 'Oui']]],
      German: [['Hello', 'Hallo', ['Danke', 'Hallo', 'Nein']], ['Thank you', 'Danke', ['Ja', 'Danke', 'Eins']], ['Two', 'Zwei', ['Drei', 'Eins', 'Zwei']]],
      Italian: [['Hello', 'Ciao', ['Grazie', 'Ciao', 'No']], ['Thank you', 'Grazie', ['Grazie', 'Pane', 'No']], ['Water', 'Acqua', ['Latte', 'Acqua', 'Pane']]],
      Japanese: [['Hello', 'Konnichiwa', ['Arigatou', 'Hai', 'Konnichiwa']], ['Thank you', 'Arigatou', ['Arigatou', 'Mizu', 'Iie']], ['Water', 'Mizu', ['Mizu', 'Ocha', 'Gohan']]],
      Dutch: [['Hello', 'Hallo', ['Dank je', 'Hallo', 'Ja']], ['Thank you', 'Dank je', ['Tot ziens', 'Dank je', 'Ja']], ['Milk', 'Melk', ['Melk', 'Brood', 'Kaas']]]
    };
    const code = { Spanish: 'es-ES', French: 'fr-FR', German: 'de-DE', Italian: 'it-IT', Japanese: 'en-US', Dutch: 'nl-NL' };
    const hello = [['Hola!', 'es-ES'], ['Bonjour!', 'fr-FR'], ['Hallo!', 'de-DE'], ['Ciao!', 'it-IT']];
    let lang = 'Spanish', step = 0, score = 0, g = 0;
    const say = (t, l) => { try { const u = new SpeechSynthesisUtterance(t); u.lang = l; speechSynthesis.cancel(); speechSynthesis.speak(u); } catch {} };
    const bubble = t => { const b = document.getElementById('bubble'); if (b) b.textContent = t; };
    show(`<div class="hero"><div class="mascot"><div class="bubble" id="bubble">Hola!</div>
      <button class="owl" id="owl" aria-label="Tap the owl to hear a greeting">🦉</button></div>
      <h1>The free, fun way to learn a language!</h1><p>Pick a language and try a quick lesson. No sign-up needed.</p>
      <div class="chips">${Object.keys(demo).map(l => `<button class="chip" data-l="${l}">${flag(l, 24)} ${l}</button>`).join('')}</div></div>
      <div class="card demo" id="demo" aria-live="polite"></div>
      <div class="cards"><div class="card"><b>🎧</b>Listening practice</div><div class="card"><b>❤️</b>3 hearts per lesson</div>
      <div class="card"><b>🔥</b>Daily streaks</div><div class="card"><b>🏆</b>Leaderboard</div></div>
      <div class="hero"><a class="btn" href="#signup">Get started</a><a class="btn alt" href="#login">I already have an account</a></div>`);
    const draw = () => {
      const box = document.getElementById('demo');
      if (!box) return;
      const qs = demo[lang];
      document.querySelectorAll('.chip').forEach(c => c.classList.toggle('on', c.dataset.l === lang));
      if (step >= qs.length) {
        box.innerHTML = `<h2>${score} / ${qs.length} correct!</h2><p>Sign up to unlock full courses, hearts, streaks and XP.</p>
          <a class="btn" href="#signup">Create free account</a> <button id="again">Try again</button>`;
        if (score === qs.length) confetti();
        bubble(score === qs.length ? 'Perfect!' : 'Nice try!');
        document.getElementById('again').onclick = () => { step = 0; score = 0; draw(); };
        return;
      }
      const [en, ans, opts] = qs[step];
      box.innerHTML = `<div class="bar"><i style="width:${step / qs.length * 100}%"></i></div><h3>How do you say “${en}” in ${lang}?</h3>` +
        opts.map(o => `<button class="option" data-a="${esc(o)}">${esc(o)}</button>`).join('');
      box.querySelectorAll('.option').forEach(b => b.onclick = () => {
        const ok = b.dataset.a === ans;
        b.style.background = ok ? '#d7ffb8' : '#ffdfe0';
        b.style.borderColor = ok ? '#58cc02' : '#ff4b4b';
        box.querySelectorAll('.option').forEach(o => o.style.pointerEvents = 'none');
        beep(ok);
        bubble(ok ? 'Great job!' : 'Oops! Keep going!');
        if (ok) { score++; say(ans, code[lang]); }
        setTimeout(() => { step++; draw(); }, 900);
      });
    };
    document.querySelectorAll('.chip').forEach(c => c.onclick = () => { lang = c.dataset.l; step = 0; score = 0; draw(); });
    document.getElementById('owl').onclick = e => {
      g = (g + 1) % hello.length;
      bubble(hello[g][0]);
      say(hello[g][0], hello[g][1]);
      e.currentTarget.classList.remove('jump'); void e.currentTarget.offsetWidth; e.currentTarget.classList.add('jump');
    };
    draw();
  },
  login(register = false) {
    show(`<h2>${register ? 'Create your account' : 'Log in'}</h2><form>
      ${register ? '<label>Name<input name="name" required minlength="2"></label>' : ''}
      <label>Email<input name="email" type="email" required></label>
      <label>Password<input name="password" type="password" required minlength="8"></label>
      <button>${register ? 'Sign up' : 'Log in'}</button></form>
      <p><a href="#${register ? 'login' : 'signup'}">${register ? 'I already have an account' : 'Create an account'}</a></p>`);
    onSubmit(async d => { user = await api(register ? 'register' : 'login', d); location.hash = 'courses'; });
  },
  signup() { pages.login(true); },
  async courses() {

    const rows = await api('courses');
    const groups = Object.groupBy ? Object.groupBy(rows, r => r.course)
      : rows.reduce((g, r) => ((g[r.course] ||= []).push(r), g), {});
    const done = rows.filter(r => r.best !== null).length;
    show(`<p>${done} of ${rows.length} lessons completed</p><h3>Choose a language</h3><div class="langs">${Object.entries(groups).map(([name, list]) => `<button class="lang" data-go="${esc(name)}">${flag(name, 44)}<span>${esc(name)}</span><small>${list.filter(l => l.best !== null).length}/${list.length} lessons</small></button>`).join('')}</div>` + Object.entries(groups).map(([name, list]) => {
      const cur = list.findIndex(l => l.best === null);
      return `<div class="banner ${esc(name)}" id="course-${esc(name)}">${flag(name, 64)}<div><small>COURSE</small><h2>${esc(name)}</h2><p>${esc(list[0].description)}</p></div></div><div class="path">` +
        list.map((l, n) => {
          const locked = n > 0 && list[n - 1].best === null;
          return `<a class="node ${l.best !== null ? 'done' : ''} ${locked ? 'locked' : ''}" ${locked ? 'aria-disabled="true"' : `href="#lesson-${l.id}"`}>
            ${n === cur ? '<span class="start">START</span>' : ''}<span class="dot">${l.best !== null ? '✓' : locked ? '🔒' : '★'}</span><small>${esc(l.title)}</small></a>`;
        }).join('') + '</div>';
    }).join(''));
    app.querySelectorAll('[data-go]').forEach(b => b.onclick = () => document.getElementById('course-' + b.dataset.go).scrollIntoView({ behavior: 'smooth' }));
  },
  async lesson(id) {
    const list = await api('lesson', null, `&id=${Number(id)}`);
    const course = (await api('courses')).find(l => l.id == id).course;
    const speak = text => speakText(text, course);
    let i = 0, hearts = 3, kb = false;
    const ask = () => {
      const x = list[i];
      const heard = x.prompt.startsWith('Listen: ') && x.prompt.slice(8);
      const typing = !x.options || kb;
      const word = heard || x.prompt.match(/^What does "(.+)" mean/)?.[1];
      let pick = '', checked = false;
      show(`<div class="top"><a href="#courses" aria-label="Quit lesson">✕</a><div class="bar"><i style="width:${i / list.length * 100}%"></i></div><b>❤️ ${hearts}</b></div>
        <div class="q"><h2>${heard ? 'Tap what you hear' : esc(x.prompt)}</h2>
        ${word ? '<button type="button" class="speaker" id="play" aria-label="Play audio">🔊</button>' : ''}
        ${!typing ? x.options.map(o => `<button class="option" data-a="${esc(o)}">${esc(o)}</button>`).join('')
          : '<input id="typed" aria-label="Type your answer" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="Type your answer">'}
        ${x.options ? `<p><button type="button" class="chip" id="kb">${kb ? '👆 Use choices' : '⌨️ Type the answer'}</button></p>` : ''}</div>
        <div class="foot" id="foot"><div id="msg"></div><button id="check" disabled>Check</button></div>`);
      if (word) { document.getElementById('play').onclick = () => speak(word); speak(word); }
      const kbBtn = document.getElementById('kb');
      if (kbBtn) kbBtn.onclick = () => { kb = !kb; ask(); };
      const check = document.getElementById('check'), foot = document.getElementById('foot');
      const opts = [...app.querySelectorAll('.option')];
      opts.forEach(b => b.onclick = () => {
        if (checked) return;
        opts.forEach(o => o.classList.remove('sel'));
        b.classList.add('sel'); pick = b.dataset.a; check.disabled = false;
        if (!word) speak(pick);
      });
      const typed = document.getElementById('typed');
      if (typed) {
        typed.focus();
        typed.oninput = () => { pick = typed.value; check.disabled = !pick.trim(); };
        typed.onkeydown = e => { if (e.key === 'Enter' && !check.disabled) check.click(); };
      }
      check.onclick = async () => {
        if (checked) return !hearts ? pages.lesson(id).catch(problem) : ++i < list.length ? ask() : finish();
        check.disabled = true;
        try {
          const r = await api('answer', { id: x.id, answer: pick });
          checked = true; hearts = r.hearts; beep(r.correct);
          if (!word) setTimeout(() => speak(r.answer), 250);
          opts.forEach(o => o.style.pointerEvents = 'none');
          if (typed) typed.disabled = true;
          if (kbBtn) kbBtn.hidden = true;
          foot.className = 'foot ' + (r.correct ? 'ok' : 'bad');
          document.getElementById('msg').innerHTML = `${r.correct ? 'Nicely done!' : 'Correct answer: ' + esc(r.answer)}<small>${esc(r.explanation)}</small>`;
          check.textContent = !hearts ? 'Try again' : 'Continue';
          check.disabled = false; check.focus();
        } catch (e) { check.disabled = false; problem(e); }
      };
    };
    const finish = async () => {
      try {
        const r = await api('finish', {});
        confetti();
        show(`<div class="hero"><h1>Lesson complete!</h1><div class="cards"><div class="card"><b>⚡ ${r.xp}</b>XP earned</div>
          <div class="card"><b>🎯 ${Math.round(r.score / r.total * 100)}%</b>Accuracy</div></div></div>
          <div class="foot"><span></span><a class="btn" href="#courses">Continue</a></div>`);
      } catch (e) { problem(e); }
    };
    ask();
  },
  async words() {
    const rows = await api('words');
    show('<h2>Flashcards</h2><p>' + (rows.length ? 'Tap a card to flip it and hear the word.' : 'Finish a lesson to unlock your flashcards.') + '</p><div class="cards">' +
      rows.map((w, n) => `<button class="flip" data-n="${n}">${esc(w.prompt.replace('Listen: ', ''))}<br><small>${flag(w.course, 22)} ${esc(w.course)}</small></button>`).join('') + '</div>');
    app.querySelector('h2').insertAdjacentHTML('afterend', '<input id="find" placeholder="Search words" aria-label="Search words">');
    document.getElementById('find').oninput = e => app.querySelectorAll('.flip').forEach(b => {
      const w = rows[b.dataset.n];
      b.hidden = !`${w.prompt} ${w.answer} ${w.course}`.toLowerCase().includes(e.target.value.toLowerCase());
    });
    app.querySelectorAll('.flip').forEach(b => {
      const front = b.innerHTML;
      let open = false;
      b.onclick = () => {
        open = !open;
        if (open) speakText(targetOf(rows[b.dataset.n].prompt, rows[b.dataset.n].answer), rows[b.dataset.n].course);
        b.innerHTML = open ? `${esc(rows[b.dataset.n].answer)}<br><small>${esc(rows[b.dataset.n].explanation)}</small>` : front;
      };
    });
  },
  async speed() {
    const words = await api('words');
    const answers = [...new Set(words.map(w => w.answer))];
    if (answers.length < 4) return show('<h2>Speed round</h2><p>Finish a lesson first to unlock the speed round.</p>');
    show('<h2>Speed round</h2><p>Answer as many as you can in 60 seconds. Practice only, no XP.</p><button id="go">Start</button>');
    document.getElementById('go').onclick = () => {
      let score = 0, time = 60;
      const mix = a => a.sort(() => Math.random() - 0.5);
      const next = () => {
        const w = words[Math.floor(Math.random() * words.length)];
        const opts = mix([w.answer, ...mix(answers.filter(a => a !== w.answer)).slice(0, 3)]);
        show(`<p id="clock">${time}s left, score ${score}</p><h2>${esc(w.prompt.replace('Listen: ', ''))}</h2>` +
          opts.map(o => `<button class="option" data-a="${esc(o)}">${esc(o)}</button>`).join(''));
        app.querySelectorAll('.option').forEach(b => b.onclick = () => {
          const ok = b.dataset.a === w.answer;
          if (ok) score++;
          beep(ok);
          speakText(targetOf(w.prompt, w.answer), w.course);
          next();
        });
      };
      next();
      const timer = setInterval(() => {
        const clock = document.getElementById('clock');
        if (!clock || location.hash !== '#speed') return clearInterval(timer);
        clock.textContent = `${--time}s left, score ${score}`;
        if (time > 0) return;
        clearInterval(timer);
        confetti();
        show(`<div class="hero"><h1>${score}</h1><p>correct answers in 60 seconds</p><a class="btn" href="#courses">Back to courses</a></div>`);
      }, 1000);
    };
  },
  async admin() {
    const d = await api('admin');
    show(`<h2>Admin dashboard</h2><div class="cards"><div class="card"><b>${d.users.length}</b>Users</div>
      <div class="card"><b>${d.questions.length}</b>Questions</div><div class="card"><b>${d.attempts}</b>Lesson attempts</div></div>
      <p>Add new questions from the Profile page.</p><h3>Users</h3><div class="scroll"><table>${d.users.map(u =>
      `<tr><td>${esc(u.name)}</td><td>${esc(u.email)}</td><td>${u.role}</td><td>${u.xp} XP</td></tr>`).join('')}</table></div>
      <h3>Questions</h3><table>${d.questions.map(x =>
      `<tr><td>${esc(x.prompt)}</td><td>${esc(x.answer)}</td><td><button data-id="${x.id}">Delete</button></td></tr>`).join('')}</table>`);
    app.querySelectorAll('[data-id]').forEach(b => b.onclick = async () => {
      if (b.textContent === 'Delete') return b.textContent = 'Click to confirm';
      try { await api('delete_question', { id: b.dataset.id }); await pages.admin(); } catch (e) { problem(e); }
    });
  },
  async leaders() {
    const rows = await api('leaderboard');
    show('<h2>Leaderboard</h2><table>' + rows.map((r, n) =>
      `<tr><td>${n + 1}</td><td>${esc(r.name)}</td><td>${r.xp} XP</td></tr>`).join('') + '</table>');
  },
  async profile() {
    const { user: u, history, today, perfect } = await api('dashboard');
    const badges = [[history.length, 'First lesson'], [perfect, 'Perfect score'], [u.streak >= 3, '3-day streak'], [u.xp >= 100, '100 XP']]
      .filter(b => b[0]).map(b => b[1]).join(', ');
    const lessons = u.role === 'admin' ? await api('courses') : [];
    show(`<h2>${esc(u.name)}</h2><div class="cards"><div class="card"><b>⚡ ${u.xp}</b>Total XP</div>
      <div class="card"><b>🔥 ${u.streak}</b>Day streak</div><div class="card"><b>⭐ ${Math.floor(u.xp / 50) + 1}</b>Level</div></div><p>Daily goal: ${Math.min(today, 30)} / 30 XP</p><div class="bar"><i style="width:${Math.min(today / 30, 1) * 100}%"></i></div>
      <p>Badges: ${badges || 'Finish a lesson to earn your first one.'}</p><h3>XP this week</h3><div class="chart" id="chart"></div><h3>Recent lessons</h3>
      <table>${history.map(h => `<tr><td>${esc(h.course)}: ${esc(h.title)}</td><td>${h.score}/${h.total}</td><td>${h.created_at.slice(0, 10)}</td></tr>`).join('')
        || '<tr><td>No lessons yet. Open Courses to start one.</td></tr>'}</table>
      <p><button id="out">Log out</button></p>
      ${lessons.length ? `<h3>Add a question</h3><form>
        <select name="lesson_id" aria-label="Lesson">${lessons.map(l => `<option value="${l.id}">${esc(l.course)}: ${esc(l.title)}</option>`).join('')}</select>
        <input name="prompt" placeholder="Question" required>
        <input name="options" placeholder="Choices split by | (empty = typed answer)">
        <input name="answer" placeholder="Correct answer" required>
        <input name="explanation" placeholder="Explanation" required>
        <button>Add question</button></form>` : ''}`);
    const week = await api('week');
    const days = [...Array(7)].map((_, i) => new Date(Date.now() - (6 - i) * 864e5));
    const xp = days.map(d => Number(week.find(w => w.day === d.toLocaleDateString('en-CA'))?.xp || 0));
    const top = Math.max(...xp, 1);
    document.getElementById('chart').innerHTML = days.map((d, i) =>
      `<div>${xp[i]}<i style="height:${xp[i] / top * 100}px"></i>${d.toLocaleDateString('en', { weekday: 'short' })}</div>`).join('');
    document.getElementById('out').insertAdjacentHTML('afterend', `<h3>Change password</h3><form id="pw">
      <input name="old" type="password" placeholder="Current password" required><input name="new" type="password" placeholder="New password" minlength="8" required>
      <button>Change password</button></form>`);
    document.getElementById('pw').onsubmit = async e => {
      e.preventDefault();
      try {
        await api('password', Object.fromEntries(new FormData(e.target)));
        e.target.reset();
        e.target.insertAdjacentHTML('beforeend', '<p class="note">Password changed.</p>');
      } catch (err) { problem(err); }
    };
    document.getElementById('out').onclick = async () => {
      try { await api('logout', {}); location.hash = 'login'; } catch (e) { problem(e); }
    };
    if (lessons.length) onSubmitLast(async d => { await api('add_question', d); await pages.profile(); });
  }
};

async function route() {
  const [name, id] = (location.hash.slice(1) || 'home').split('-');
  try { await (pages[name] || pages.home)(name === 'lesson' ? id : undefined); }
  catch (e) { show(''); problem(e); }
}
if (location.protocol === 'file:') show('<p class="note bad">Do not double-click index.html. Start Apache and MySQL in XAMPP, then open http://localhost/duolingo-clone/</p>');
else { const refresh = async () => {
    const page = location.hash.slice(1).split('-')[0] || 'home';
    document.querySelectorAll('nav a').forEach(a => a.classList.toggle('on', a.hash === '#' + (page === 'lesson' ? 'courses' : page)));
    app.classList.remove('in'); void app.offsetWidth; app.classList.add('in');
    document.body.classList.toggle('focus', page === 'lesson');
    const d = await api('dashboard').catch(() => null), u = d?.user;
    document.querySelector('nav a[href="#admin"]').hidden = u?.role !== 'admin';
    document.getElementById('side').innerHTML = u ? `<div class="stats"><span>🔥 ${u.streak}</span><span>⚡ ${u.xp}</span></div>
      <div class="card"><h3 style="margin:0">Daily goal</h3><p>${Math.min(d.today, 30)} / 30 XP</p><div class="bar"><i style="width:${Math.min(d.today / 30, 1) * 100}%"></i></div></div>
      <a class="card" href="#leaders">🏆 View leaderboard</a>` : '';
  };
  addEventListener('hashchange', () => { route(); refresh(); }); route(); refresh(); }
</script>
</body>
</html>