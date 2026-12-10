<?php
session_start();
$configFile = dirname(__DIR__) . '/config.php';
$config = file_exists($configFile) ? require $configFile : [];
$config = array_merge([
 'site_name' => getenv('SITE_NAME') ?: 'BrightPress',
 'site_tagline' => getenv('SITE_TAGLINE') ?: 'Stories, ideas and useful knowledge',
 'base_url' => getenv('BASE_URL') ?: '',
 'adsense_client' => getenv('ADSENSE_CLIENT') ?: '',
 'adsense_slot' => getenv('ADSENSE_SLOT') ?: '',
], $config);
try {
 $databaseUrl = getenv('DATABASE_URL');
 if ($databaseUrl) {
  $parts = parse_url($databaseUrl);
  if (!$parts || empty($parts['host']) || empty($parts['path'])) throw new RuntimeException('Invalid DATABASE_URL');
  $dsn = 'pgsql:host='.$parts['host'].';port='.($parts['port'] ?? 5432).';dbname='.ltrim($parts['path'], '/').';sslmode=require';
  $dbUser = isset($parts['user']) ? rawurldecode($parts['user']) : '';
  $dbPass = isset($parts['pass']) ? rawurldecode($parts['pass']) : '';
 } else {
  $dsn = 'pgsql:host='.getenv('PGHOST').';port='.(getenv('PGPORT') ?: '5432').';dbname='.getenv('PGDATABASE').';sslmode=require';
  $dbUser = getenv('PGUSER'); $dbPass = getenv('PGPASSWORD');
 }
 $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (Throwable $e) { http_response_code(500); exit('Database connection failed. Check your Render DATABASE_URL setting.'); }
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url($path=''){ global $config; return rtrim($config['base_url'],'/').'/'.ltrim($path,'/'); }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(){ if(!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid security token. Go back and try again.'); } }
function admin_only(){ if(empty($_SESSION['admin_id'])) { header('Location: '.url('admin/login.php')); exit; } }
function slugify($s){ $s=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$s); $s=strtolower(trim($s)); $s=preg_replace('/[^a-z0-9]+/','-',$s); return trim($s,'-') ?: 'article-'.time(); }
function ad_block(){ global $config; if(!empty($config['adsense_client']) && !empty($config['adsense_slot'])): ?>
 <div class="ad-wrap"><span>Advertisement</span><ins class="adsbygoogle" style="display:block" data-ad-client="<?=e($config['adsense_client'])?>" data-ad-slot="<?=e($config['adsense_slot'])?>" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle=window.adsbygoogle||[]).push({});</script></div>
 <?php else: ?><div class="ad-placeholder">Ad space · Add your AdSense publisher ID and slot in config.php</div><?php endif;
}
