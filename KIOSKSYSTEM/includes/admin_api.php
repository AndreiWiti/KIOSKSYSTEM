<?php
// includes/admin_api.php
// Super Admin API endpoints

declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Do not force redirect for read-only API. If logged in, we have a user; otherwise, null.
$user = auth_user();
$isSuper = $user && strtolower((string)($user['role'] ?? '')) === 'superadmin';

$pdo = get_pdo();

// bootstrap minimal tables if missing
$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS admin_status (
  user_id INT UNSIGNED PRIMARY KEY,
  blocked TINYINT(1) NOT NULL DEFAULT 0,
  current_action VARCHAR(100) DEFAULT NULL,
  last_activity TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS admin_permissions (
  user_id INT UNSIGNED PRIMARY KEY,
  can_serve TINYINT(1) NOT NULL DEFAULT 1,
  can_hold TINYINT(1) NOT NULL DEFAULT 1,
  can_reports TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS admin_activity_log (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  action VARCHAR(100) NOT NULL,
  meta TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$action = (string)($_GET['action'] ?? '');

function getAdmins(PDO $pdo): array {
    // Fetch potential window admins (role window or has a window label)
    $rows = $pdo->query("SELECT id, username, window_label, role FROM users WHERE (role='window' OR (window_label IS NOT NULL AND window_label <> '')) LIMIT 100")->fetchAll();

    // Deduplicate by parsed window number and order by window 1..6
    $byWn = [];
    foreach ($rows as $r) {
        $wlabel = (string)($r['window_label'] ?? '');
        $wuser  = (string)($r['username'] ?? '');
        $wn = 0;
        if (preg_match('/window\s*(\d+)/i', $wlabel, $m)) { $wn = (int)$m[1]; }
        if ($wn <= 0 && preg_match('/(\d+)/', $wlabel, $m2)) { $wn = (int)$m2[1]; }
        if ($wn <= 0 && preg_match('/window\s*(\d+)/i', $wuser, $m3)) { $wn = (int)$m3[1]; }
        if ($wn <= 0 || $wn > 50) { continue; }
        if (!isset($byWn[$wn])) { $byWn[$wn] = $r; }
    }
    ksort($byWn, SORT_NUMERIC);

    $out = [];
    foreach ($byWn as $wn => $r) {
        // Ensure default status row exists
        $pdo->prepare('INSERT IGNORE INTO admin_status (user_id, blocked) VALUES (?, 0)')->execute([$r['id']]);
        $st = $pdo->prepare('SELECT blocked, current_action, last_activity FROM admin_status WHERE user_id=?');
        $st->execute([$r['id']]);
        $status = $st->fetch() ?: ['blocked'=>0,'current_action'=>null,'last_activity'=>null];

        // Ensure default permissions row exists
        $pdo->prepare('INSERT IGNORE INTO admin_permissions (user_id, can_serve, can_hold, can_reports) VALUES (?,1,1,1)')->execute([$r['id']]);
        $perm = $pdo->prepare('SELECT can_serve, can_hold, can_reports FROM admin_permissions WHERE user_id=?');
        $perm->execute([$r['id']]);
        $perms = $perm->fetch() ?: ['can_serve'=>1,'can_hold'=>1,'can_reports'=>1];

        // Metrics bound to this window number
        $todayServed = 0; $avgTime = 0; $queueAssignments = $r['window_label'] ?: '';
        $nowServing = '';
        // current serving
        $q = $pdo->prepare("SELECT queue_number, name, served_at FROM students_queue WHERE window_number=? AND status='serving' ORDER BY served_at DESC LIMIT 1");
        $q->execute([$wn]);
        if ($row = $q->fetch()) {
            $nowServing = 'Serving ' . (string)$row['queue_number'];
            $status['last_activity'] = $status['last_activity'] ?: (string)($row['served_at'] ?? '');
        }
        // served today
        $q2 = $pdo->prepare("SELECT COUNT(*) AS c FROM students_queue WHERE window_number=? AND status='done' AND DATE(completed_at)=CURDATE()");
        $q2->execute([$wn]);
        $todayServed = (int)($q2->fetch()['c'] ?? 0);
        // avg handling time (minutes)
        $q3 = $pdo->prepare("SELECT AVG(TIMESTAMPDIFF(MINUTE, served_at, completed_at)) AS avgm FROM students_queue WHERE window_number=? AND status='done' AND DATE(completed_at)=CURDATE()");
        $q3->execute([$wn]);
        $avgTime = (int)round((float)($q3->fetch()['avgm'] ?? 0));
        // queue assignments (waiting count)
        $q4 = $pdo->prepare("SELECT COUNT(*) AS w FROM students_queue WHERE window_number=? AND status='waiting'");
        $q4->execute([$wn]);
        $queueAssignments = (string)((int)($q4->fetch()['w'] ?? 0));

        $out[] = [
            'id' => (int)$r['id'],
            'name' => (string)$r['username'],
            'window' => (string)($r['window_label'] ?? ''),
            'blocked' => (int)$status['blocked'] === 1,
            'current_action' => (string)($status['current_action'] ?: $nowServing),
            'last_activity' => (string)($status['last_activity'] ?? ''),
            'metrics' => [
                'servedToday' => $todayServed,
                'avgMinutes' => $avgTime,
                'queueAssignments' => $queueAssignments,
            ],
            'permissions' => [
                'can_serve' => (int)$perms['can_serve'] === 1,
                'can_hold' => (int)$perms['can_hold'] === 1,
                'can_reports' => (int)$perms['can_reports'] === 1,
            ],
        ];
    }
    return $out;
}

try {
    switch ($action) {
        case 'list_admins': {
            $admins = getAdmins($pdo);
            json_response(['ok'=>true,'admins'=>$admins]);
        }
        case 'activity_all': {
            // All-admin activity feed with filters
            $date = trim((string)($_GET['date'] ?? ''));
            if ($date === '') {
                $date = date('Y-m-d');
            }
            $adminId = (int)($_GET['admin_id'] ?? 0);
            $actionFilter = trim((string)($_GET['action_filter'] ?? ''));
            $q = trim((string)($_GET['q'] ?? ''));

            $sql = "SELECT l.id, l.user_id, u.username AS admin_name, u.window_label, l.action, l.meta, l.created_at
                    FROM admin_activity_log l
                    JOIN users u ON u.id = l.user_id
                    WHERE DATE(l.created_at) = :d";
            $params = [':d' => $date];

            if ($adminId > 0) {
                $sql .= " AND l.user_id = :uid";
                $params[':uid'] = $adminId;
            }
            if ($actionFilter !== '') {
                $sql .= " AND l.action = :act";
                $params[':act'] = $actionFilter;
            }
            if ($q !== '') {
                $sql .= " AND (l.meta LIKE :q OR l.action LIKE :q OR u.username LIKE :q)";
                $params[':q'] = '%' . $q . '%';
            }

            $sql .= " ORDER BY l.id DESC LIMIT 300";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll();
            json_response(['ok'=>true,'items'=>$rows]);
        }
        case 'block': {
            if (!$isSuper) json_response(['ok'=>false,'error'=>'forbidden'], 403);
            $uid = (int)($_POST['user_id'] ?? 0);
            $reason = trim((string)($_POST['reason'] ?? ''));
            if ($uid<=0) json_response(['ok'=>false,'error'=>'invalid_user'], 400);
            $pdo->prepare('INSERT INTO admin_status (user_id, blocked) VALUES (?,1) ON DUPLICATE KEY UPDATE blocked=1')->execute([$uid]);
            $pdo->prepare('INSERT INTO admin_activity_log (user_id, action, meta) VALUES (?,?,?)')->execute([$uid,'block', $reason]);
            json_response(['ok'=>true]);
        }
        case 'unblock': {
            if (!$isSuper) json_response(['ok'=>false,'error'=>'forbidden'], 403);
            $uid = (int)($_POST['user_id'] ?? 0);
            if ($uid<=0) json_response(['ok'=>false,'error'=>'invalid_user'], 400);
            $pdo->prepare('INSERT INTO admin_status (user_id, blocked) VALUES (?,0) ON DUPLICATE KEY UPDATE blocked=0')->execute([$uid]);
            $pdo->prepare('INSERT INTO admin_activity_log (user_id, action) VALUES (?,?)')->execute([$uid,'unblock']);
            json_response(['ok'=>true]);
        }
        case 'permissions_set': {
            if (!$isSuper) json_response(['ok'=>false,'error'=>'forbidden'], 403);
            $uid = (int)($_POST['user_id'] ?? 0);
            $serve = (int)($_POST['can_serve'] ?? 1) ? 1 : 0;
            $hold = (int)($_POST['can_hold'] ?? 1) ? 1 : 0;
            $rep  = (int)($_POST['can_reports'] ?? 1) ? 1 : 0;
            if ($uid<=0) json_response(['ok'=>false,'error'=>'invalid_user'], 400);
            $pdo->prepare('INSERT INTO admin_permissions (user_id, can_serve, can_hold, can_reports) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE can_serve=VALUES(can_serve), can_hold=VALUES(can_hold), can_reports=VALUES(can_reports)')->execute([$uid,$serve,$hold,$rep]);
            $pdo->prepare('INSERT INTO admin_activity_log (user_id, action, meta) VALUES (?,?,?)')->execute([$uid,'permissions_set', json_encode(['serve'=>$serve,'hold'=>$hold,'reports'=>$rep])]);
            json_response(['ok'=>true]);
        }
        case 'activity_log': {
            $uid = (int)($_GET['user_id'] ?? 0);
            if ($uid<=0) json_response(['ok'=>false,'error'=>'invalid_user'], 400);

            // Derive window number from this admin
            $wn = 0;
            try {
                $u = $pdo->prepare('SELECT username, window_label FROM users WHERE id=? LIMIT 1');
                $u->execute([$uid]);
                if ($ur = $u->fetch()){
                    $wlabel = (string)($ur['window_label'] ?? '');
                    $wuser  = (string)($ur['username'] ?? '');
                    if (preg_match('/window\s*(\d+)/i', $wlabel, $m)) { $wn = (int)$m[1]; }
                    if ($wn<=0 && preg_match('/(\d+)/', $wlabel, $m2)) { $wn = (int)$m2[1]; }
                    if ($wn<=0 && preg_match('/window\s*(\d+)/i', $wuser, $m3)) { $wn = (int)$m3[1]; }
                }
            } catch (Throwable $e) { $wn = 0; }

            if ($wn > 0) {
                // Prefer robust JSON filter on window_number; also include direct user_id matches
                $stmt = $pdo->prepare("SELECT action, meta, created_at
                                        FROM admin_activity_log
                                        WHERE user_id = ?
                                           OR CAST(JSON_UNQUOTE(JSON_EXTRACT(meta,'$.window_number')) AS UNSIGNED) = ?
                                           OR meta REGEXP ?
                                        ORDER BY id DESC LIMIT 200");
                $stmt->execute([$uid, $wn, '\\"window_number\\"\\s*:\\s*' . (int)$wn]);
                $rows = $stmt->fetchAll();
                if (!$rows || count($rows) === 0) {
                    // Synthesize minimal history from students_queue for the last 7 days for this window
                    $q = $pdo->prepare("SELECT queue_number, student_id, name, department, purpose, window_number, created_at, served_at, completed_at
                                        FROM students_queue
                                        WHERE window_number = ? AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                                        ORDER BY created_at DESC LIMIT 150");
                    $q->execute([$wn]);
                    $synthetic = [];
                    while ($r = $q->fetch()) {
                        $meta = json_encode([
                            'queue' => (string)($r['queue_number'] ?? ''),
                            'student_id' => (string)($r['student_id'] ?? ''),
                            'name' => (string)($r['name'] ?? ''),
                            'department' => (string)($r['department'] ?? ''),
                            'purpose' => (string)($r['purpose'] ?? ''),
                            'window_number' => (int)($r['window_number'] ?? 0)
                        ]);
                        // creation
                        $synthetic[] = ['action'=>'create_ticket','meta'=>$meta,'created_at'=>$r['created_at']];
                        // served
                        if (!empty($r['served_at'])) {
                            $synthetic[] = ['action'=>'next','meta'=>$meta,'created_at'=>$r['served_at']];
                        }
                        // completed
                        if (!empty($r['completed_at'])) {
                            $synthetic[] = ['action'=>'complete','meta'=>$meta,'created_at'=>$r['completed_at']];
                        }
                    }
                    // Sort desc by time
                    usort($synthetic, function($a,$b){ return strcmp($b['created_at'],$a['created_at']); });
                    json_response(['ok'=>true,'items'=>$synthetic]);
                }
                json_response(['ok'=>true,'items'=>$rows]);
            } else {
                $logs = $pdo->prepare('SELECT action, meta, created_at FROM admin_activity_log WHERE user_id=? ORDER BY id DESC LIMIT 100');
                $logs->execute([$uid]);
                json_response(['ok'=>true,'items'=>$logs->fetchAll()]);
            }
        }
        case 'summary': {
            $admins = getAdmins($pdo);

            // Optional date filter (defaults to today)
            $date = trim((string)($_GET['date'] ?? ''));
            if ($date === '') {
                $date = date('Y-m-d');
            }

            // Total actions and active admins for the date
            $s = $pdo->prepare('SELECT COUNT(*) AS c, COUNT(DISTINCT user_id) AS u FROM admin_activity_log WHERE DATE(created_at)=?');
            $s->execute([$date]);
            $base = $s->fetch() ?: ['c'=>0,'u'=>0];

            // Most active admin
            $ma = $pdo->prepare('SELECT l.user_id, u.username, COUNT(*) AS c
                                 FROM admin_activity_log l
                                 JOIN users u ON u.id = l.user_id
                                 WHERE DATE(l.created_at)=?
                                 GROUP BY l.user_id, u.username
                                 ORDER BY c DESC
                                 LIMIT 1');
            $ma->execute([$date]);
            $mostActive = $ma->fetch() ?: null;

            // Most common action
            $mc = $pdo->prepare('SELECT action, COUNT(*) AS c
                                 FROM admin_activity_log
                                 WHERE DATE(created_at)=?
                                 GROUP BY action
                                 ORDER BY c DESC
                                 LIMIT 1');
            $mc->execute([$date]);
            $mostCommon = $mc->fetch() ?: null;

            // Blocked admins / alerts
            $ba = $pdo->query("SELECT s.user_id, u.username, u.window_label
                               FROM admin_status s
                               JOIN users u ON u.id = s.user_id
                               WHERE s.blocked = 1");
            $blocked = $ba->fetchAll() ?: [];

            // Preserve existing placeholder metrics for backward compatibility
            $served = 0; $avg = 0;

            json_response([
                'ok' => true,
                'servedToday' => $served,
                'avgWaitMinutes' => $avg,
                'byWindow' => [],
                'admins' => $admins,
                'totalActionsToday' => (int)($base['c'] ?? 0),
                'activeAdminsToday' => (int)($base['u'] ?? 0),
                'mostActiveAdmin' => $mostActive,
                'mostCommonAction' => $mostCommon,
                'blockedAlerts' => $blocked,
            ]);
        }
        case 'force_logout': {
            if (!$isSuper) json_response(['ok'=>false,'error'=>'forbidden'], 403);
            // This requires a session tracking mechanism per user; placeholder logs only
            $uid = (int)($_POST['user_id'] ?? 0);
            if ($uid<=0) json_response(['ok'=>false,'error'=>'invalid_user'], 400);
            $pdo->prepare('INSERT INTO admin_activity_log (user_id, action) VALUES (?,?)')->execute([$uid,'force_logout']);
            json_response(['ok'=>true]);
        }
        default:
            json_response(['ok'=>false,'error'=>'unknown_action'], 400);
    }
} catch (Throwable $e){
    json_response(['ok'=>false,'error'=>$e->getMessage()], 500);
}
