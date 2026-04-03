<?php
// api.php – handles all AJAX / JSON requests
require_once 'config.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$db     = getDB();

switch ($action) {

    /* ---- AUTH ---- */
    case 'login':
        $email = $db->real_escape_string($_POST['email']);
        $pass  = hash('sha256', $_POST['password']);
        $r = $db->query("SELECT * FROM Staff WHERE email='$email' AND password_hash='$pass'");
        if ($r && $r->num_rows === 1) {
            $row = $r->fetch_assoc();
            $_SESSION['staff_id']   = $row['staff_id'];
            $_SESSION['staff_name'] = $row['first_name'] . ' ' . $row['last_name'];
            $_SESSION['staff_role'] = $row['role'];
            echo json_encode(['ok' => true, 'name' => $_SESSION['staff_name'], 'role' => $row['role']]);
        } else {
            echo json_encode(['ok' => false, 'msg' => 'Invalid credentials']);
        }
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['ok' => true]);
        break;

    /* ---- BOOKS ---- */
    case 'get_books':
        $search = $db->real_escape_string($_GET['q'] ?? '');
        $genre  = intval($_GET['genre'] ?? 0);
        $avail  = intval($_GET['avail'] ?? 0);

        $where = "WHERE 1=1";
        if ($search) $where .= " AND (title LIKE '%$search%' OR isbn LIKE '%$search%' OR author_name LIKE '%$search%')";
        if ($genre)  $where .= " AND genre_id = $genre";
        if ($avail)  $where .= " AND available_copies > 0";

        $r = $db->query("SELECT * FROM vw_book_availability $where ORDER BY title LIMIT 100");
        $books = [];
        while ($row = $r->fetch_assoc()) $books[] = $row;
        echo json_encode($books);
        break;

    case 'get_book':
        $id = intval($_GET['id']);
        $r  = $db->query("SELECT * FROM vw_book_availability WHERE book_id=$id");
        echo json_encode($r->fetch_assoc());
        break;

    case 'add_book':
        requireLogin();
        $isbn    = $db->real_escape_string($_POST['isbn']);
        $title   = $db->real_escape_string($_POST['title']);
        $pub     = intval($_POST['publisher_id']);
        $genre   = intval($_POST['genre_id']);
        $edition = $db->real_escape_string($_POST['edition']);
        $year    = intval($_POST['publish_year']);
        $copies  = intval($_POST['total_copies']);
        $rack    = $db->real_escape_string($_POST['location_rack']);

        $db->query("INSERT INTO Book (isbn,title,publisher_id,genre_id,edition,publish_year,total_copies,available_copies,location_rack)
                    VALUES ('$isbn','$title',$pub,$genre,'$edition',$year,$copies,$copies,'$rack')");

        if ($db->error) echo json_encode(['ok' => false, 'msg' => $db->error]);
        else            echo json_encode(['ok' => true, 'id' => $db->insert_id]);
        break;

    case 'delete_book':
        requireLogin();
        $id = intval($_POST['id']);
        // Check no active borrows
        $r = $db->query("SELECT COUNT(*) AS c FROM Borrow WHERE book_id=$id AND status IN ('Active','Overdue')");
        if ($r->fetch_assoc()['c'] > 0) {
            echo json_encode(['ok'=>false,'msg'=>'Cannot delete: book has active borrows.']);
        } else {
            $db->query("DELETE FROM Book WHERE book_id=$id");
            echo json_encode(['ok' => true]);
        }
        break;

    /* ---- MEMBERS ---- */
    case 'get_members':
        $search = $db->real_escape_string($_GET['q'] ?? '');
        $type   = $db->real_escape_string($_GET['type'] ?? '');
        $status = $db->real_escape_string($_GET['status'] ?? '');

        $where = "WHERE 1=1";
        if ($search) $where .= " AND (first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR email LIKE '%$search%')";
        if ($type)   $where .= " AND member_type='$type'";
        if ($status) $where .= " AND status='$status'";

        $r = $db->query("SELECT m.*, fn_member_outstanding_fine(m.member_id) AS outstanding_fine,
                                fn_can_borrow(m.member_id) AS can_borrow
                         FROM Member m $where ORDER BY last_name, first_name");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'add_member':
        requireLogin();
        $fn   = $db->real_escape_string($_POST['first_name']);
        $ln   = $db->real_escape_string($_POST['last_name']);
        $em   = $db->real_escape_string($_POST['email']);
        $ph   = $db->real_escape_string($_POST['phone']);
        $type = $db->real_escape_string($_POST['member_type']);
        $addr = $db->real_escape_string($_POST['address']);

        $db->query("INSERT INTO Member (first_name,last_name,email,phone,member_type,address,membership_date)
                    VALUES ('$fn','$ln','$em','$ph','$type','$addr',CURRENT_DATE)");
        if ($db->error) echo json_encode(['ok'=>false,'msg'=>$db->error]);
        else            echo json_encode(['ok'=>true,'id'=>$db->insert_id]);
        break;

    case 'update_member_status':
        requireLogin();
        $id     = intval($_POST['id']);
        $status = $db->real_escape_string($_POST['status']);
        $db->query("UPDATE Member SET status='$status' WHERE member_id=$id");
        echo json_encode(['ok' => true]);
        break;

    case 'get_member_history':
        $id = intval($_GET['id']);
        $stmt = $db->prepare("CALL sp_member_history(?)");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $r = $stmt->get_result();
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    /* ---- BORROW / RETURN ---- */
    case 'issue_book':
        requireLogin();
        $member_id = intval($_POST['member_id']);
        $book_id   = intval($_POST['book_id']);
        $staff_id  = intval($_SESSION['staff_id'] ?? 1);
        $result    = '';

        $stmt = $db->prepare("CALL sp_issue_book(?,?,?,@res)");
        $stmt->bind_param('iii', $member_id, $book_id, $staff_id);
        $stmt->execute();
        $r = $db->query("SELECT @res AS result");
        $result = $r->fetch_assoc()['result'];

        echo json_encode(['ok' => str_starts_with($result, 'SUCCESS'), 'msg' => $result]);
        break;

    case 'return_book':
        requireLogin();
        $borrow_id = intval($_POST['borrow_id']);
        $result    = '';

        $stmt = $db->prepare("CALL sp_return_book(?,@res)");
        $stmt->bind_param('i', $borrow_id);
        $stmt->execute();
        $r = $db->query("SELECT @res AS result");
        $result = $r->fetch_assoc()['result'];

        echo json_encode(['ok' => str_starts_with($result, 'SUCCESS'), 'msg' => $result]);
        break;

    case 'get_active_borrows':
        $r = $db->query("SELECT * FROM vw_active_borrows ORDER BY days_overdue DESC, borrow_date DESC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    /* ---- FINES ---- */
    case 'get_fines':
        $status = $db->real_escape_string($_GET['status'] ?? '');
        $where  = $status ? "WHERE f.status='$status'" : "";
        $r = $db->query("SELECT f.*, CONCAT(m.first_name,' ',m.last_name) AS member_name,
                                bk.title AS book_title, br.due_date, br.return_date
                         FROM Fine f
                         JOIN Borrow br ON f.borrow_id=br.borrow_id
                         JOIN Member m  ON br.member_id=m.member_id
                         JOIN Book bk   ON br.book_id=bk.book_id
                         $where ORDER BY f.fine_date DESC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'pay_fine':
        requireLogin();
        $fine_id = intval($_POST['fine_id']);
        $amount  = floatval($_POST['amount']);
        $db->query("UPDATE Fine SET paid_amount = paid_amount + $amount,
                    paid_date = CASE WHEN paid_amount+$amount >= amount THEN CURRENT_DATE ELSE paid_date END,
                    status    = CASE WHEN paid_amount+$amount >= amount THEN 'Paid' ELSE 'Partial' END
                    WHERE fine_id=$fine_id");
        echo json_encode(['ok' => true]);
        break;

    case 'waive_fine':
        requireLogin();
        $fine_id = intval($_POST['fine_id']);
        $db->query("UPDATE Fine SET status='Waived', paid_date=CURRENT_DATE WHERE fine_id=$fine_id");
        echo json_encode(['ok' => true]);
        break;

    /* ---- RESERVATIONS ---- */
    case 'reserve_book':
        $member_id = intval($_POST['member_id']);
        $book_id   = intval($_POST['book_id']);
        // Check no duplicate pending reservation
        $dup = $db->query("SELECT reservation_id FROM Reservation WHERE member_id=$member_id AND book_id=$book_id AND status='Pending'");
        if ($dup->num_rows > 0) {
            echo json_encode(['ok'=>false,'msg'=>'Already has a pending reservation for this book.']);
        } else {
            $db->query("INSERT INTO Reservation (member_id,book_id) VALUES ($member_id,$book_id)");
            echo json_encode(['ok'=>true]);
        }
        break;

    case 'get_reservations':
        $r = $db->query("SELECT rs.*, CONCAT(m.first_name,' ',m.last_name) AS member_name,
                                bk.title AS book_title, bk.available_copies
                         FROM Reservation rs
                         JOIN Member m ON rs.member_id=m.member_id
                         JOIN Book bk  ON rs.book_id=bk.book_id
                         WHERE rs.status='Pending'
                         ORDER BY rs.reserved_on ASC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    /* ---- DASHBOARD STATS ---- */
    case 'get_stats':
        $stats = [];
        $stats['total_books']   = $db->query("SELECT COUNT(*) AS c FROM Book")->fetch_assoc()['c'];
        $stats['total_members'] = $db->query("SELECT COUNT(*) AS c FROM Member WHERE status='Active'")->fetch_assoc()['c'];
        $stats['active_borrows']= $db->query("SELECT COUNT(*) AS c FROM Borrow WHERE status IN ('Active','Overdue')")->fetch_assoc()['c'];
        $stats['overdue']       = $db->query("SELECT COUNT(*) AS c FROM Borrow WHERE status='Overdue' OR (return_date IS NULL AND due_date < CURRENT_DATE)")->fetch_assoc()['c'];
        $stats['pending_fines'] = $db->query("SELECT COALESCE(SUM(amount-paid_amount),0) AS s FROM Fine WHERE status IN ('Pending','Partial')")->fetch_assoc()['s'];
        $stats['total_copies']  = $db->query("SELECT SUM(total_copies) AS s FROM Book")->fetch_assoc()['s'];

        // Borrow trend – last 7 days
        $trend = [];
        $r = $db->query("SELECT DATE(borrow_date) AS d, COUNT(*) AS c FROM Borrow
                         WHERE borrow_date >= DATE_SUB(CURRENT_DATE, INTERVAL 6 DAY)
                         GROUP BY DATE(borrow_date) ORDER BY d");
        while ($row = $r->fetch_assoc()) $trend[] = $row;
        $stats['trend'] = $trend;

        // Top genres
        $r = $db->query("SELECT g.genre_name, COUNT(br.borrow_id) AS c
                         FROM Borrow br JOIN Book bk ON br.book_id=bk.book_id
                         JOIN Genre g ON bk.genre_id=g.genre_id
                         GROUP BY g.genre_id ORDER BY c DESC LIMIT 5");
        $genres = [];
        while ($row = $r->fetch_assoc()) $genres[] = $row;
        $stats['top_genres'] = $genres;

        echo json_encode($stats);
        break;

    /* ---- LOOKUPS ---- */
    case 'get_genres':
        $r = $db->query("SELECT * FROM Genre ORDER BY genre_name");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'get_publishers':
        $r = $db->query("SELECT * FROM Publisher ORDER BY name");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'get_audit_log':
        requireLogin();
        $r = $db->query("SELECT * FROM Audit_Log ORDER BY change_time DESC LIMIT 50");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    /* ---- ADVANCED QUERIES (for demo) ---- */
    case 'query_never_borrowed':
        // Nested subquery: members who never borrowed
        $r = $db->query("SELECT member_id, CONCAT(first_name,' ',last_name) AS name, email, member_type
                         FROM Member
                         WHERE member_id NOT IN (SELECT DISTINCT member_id FROM Borrow)
                         ORDER BY last_name");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'query_top_books':
        // Correlated subquery: books with above-average borrow count
        $r = $db->query("SELECT bk.title, bk.isbn,
                                (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) AS borrow_count
                         FROM Book bk
                         WHERE (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) >
                               (SELECT AVG(cnt) FROM (SELECT COUNT(*) AS cnt FROM Borrow GROUP BY book_id) AS sub)
                         ORDER BY borrow_count DESC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    case 'query_overdue_detail':
        $r = $db->query("SELECT CONCAT(m.first_name,' ',m.last_name) AS member,
                                m.email, m.phone, bk.title,
                                br.borrow_date, br.due_date,
                                DATEDIFF(CURRENT_DATE, br.due_date) AS days_late,
                                COALESCE(f.amount,0) AS fine_due
                         FROM Borrow br
                         JOIN Member m  ON br.member_id=m.member_id
                         JOIN Book   bk ON br.book_id=bk.book_id
                         LEFT JOIN Fine f ON br.borrow_id=f.borrow_id
                         WHERE br.return_date IS NULL AND br.due_date < CURRENT_DATE
                         ORDER BY days_late DESC");
        $rows = [];
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        break;

    default:
        echo json_encode(['error' => 'Unknown action: ' . $action]);
}

$db->close();
?>
