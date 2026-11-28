<?php
/* ==========================================================
   Auto-setup: builds the database from database.sql.
   If MySQL cannot create InnoDB tables (common on a damaged
   XAMPP install -> "#2006 server has gone away"), it reconnects
   and retries the table with ENGINE=MyISAM automatically.
   ========================================================== */
function portfolio_setup($host, $user, $pass, $db) {
    $prevReport = mysqli_report(MYSQLI_REPORT_OFF);
    $log = []; $ok = true;

    $connect = function () use ($host, $user, $pass, $db) {
        $c = @new mysqli($host, $user, $pass);
        if ($c->connect_error) return null;
        $c->set_charset('utf8mb4');
        @$c->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        @$c->select_db($db);
        return $c;
    };

    $conn = $connect();
    if (!$conn) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        return [false, [['err', 'Cannot connect to MySQL — start MySQL in the XAMPP Control Panel.']]];
    }

    $sql = file_get_contents(__DIR__ . '/../database.sql');
    $sql = preg_replace('/^\s*--.*$/m', '', str_replace("\r\n", "\n", $sql));
    $statements = array_filter(array_map('trim', explode(";\n", $sql)));

    foreach ($statements as $stmt) {
        $stmt = rtrim($stmt, "; \n");
        if ($stmt === '' || preg_match('/^(CREATE DATABASE|USE)\b/i', $stmt)) continue;
        $short = mb_strimwidth(preg_replace('/\s+/', ' ', $stmt), 0, 80, '…');

        $res = @$conn->query($stmt);
        if (!$res && preg_match('/^CREATE TABLE/i', $stmt)) {
            // InnoDB failed or server dropped: reconnect and retry with MyISAM
            $conn = $connect();
            if ($conn) {
                $alt = preg_replace('/ENGINE=\w+/i', 'ENGINE=MyISAM', $stmt);
                $res = @$conn->query($alt);
                if ($res) { $log[] = ['ok', $short . '  (MyISAM fallback)']; continue; }
            }
        }
        if ($res) { $log[] = ['ok', $short]; continue; }

        $ok = false;
        $log[] = ['err', ($conn ? $conn->error : 'MySQL server stopped') . ' → ' . $short];
        break;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    return [$ok, $log];
}
