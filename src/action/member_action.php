<?php
include '../config/db.php';

// Fetch Data
if (isset($_GET['fetch'])) {
    header('Content-Type: text/html; charset=utf-8');
    $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr class='border-b hover:bg-slate-50 transition-colors'>
                <td class='px-6 py-4 text-sm font-medium text-slate-900'>{$row['member_id']}</td>
                <td class='px-6 py-4 text-sm text-slate-700'>{$row['fullname']}</td>
                <td class='px-6 py-4 text-sm text-slate-700'>{$row['faculty']}</td>
                <td class='px-6 py-4 text-sm text-slate-700 space-x-2'>
                    <button class='p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-all focus:ring-2 focus:ring-amber-200' 
                        onclick=\"editMember('{$row['id']}', '{$row['member_id']}', '{$row['fullname']}', '{$row['faculty']}')\">
                        <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z'/></svg>
                    </button>
                    <button class='p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-all focus:ring-2 focus:ring-rose-200' 
                        onclick=\"deleteMember('{$row['id']}')\">
                        <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='3 6 5 6 21 6'/><path d='M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2'/><line x1='10' y1='11' x2='10' y2='17'/><line x1='14' y1='11' x2='14' y2='17'/></svg>
                    </button>
                </td>
              </tr>";
    }
    exit;
}

// Handle POST actions
$action = $_POST['action'] ?? '';
header('Content-Type: application/json; charset=utf-8');

try {
    if ($action == 'add') {
        $sql = "INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)";
        $conn->prepare($sql)->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty']]);
        echo json_encode(['status' => 'success', 'message' => 'เพิ่มข้อมูลสำเร็จ']);
    } 

    elseif ($action == 'update') {
        $sql = "UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?";
        $conn->prepare($sql)->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty'], $_POST['id']]);
        echo json_encode(['status' => 'success', 'message' => 'อัปเดตข้อมูลสำเร็จ']);
    } 

    elseif ($action == 'delete') {
        $sql = "DELETE FROM members WHERE id = ?";
        $conn->prepare($sql)->execute([$_POST['id']]);
        echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ']);
    }
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>