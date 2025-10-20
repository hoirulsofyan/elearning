<?php
session_start();
include 'config.php';
ob_start();

// Validasi sesi
if (!isset($_SESSION['Guru']) && !isset($_SESSION['Siswa'])) {
    echo "<div class='alert alert-danger'>Anda harus login untuk mengakses forum! <a href='login.php'>Login di sini</a></div>";
    exit;
}

if (isset($_SESSION['Guru'])) {
    $id_pengirim = $_SESSION['Guru'];
    $tipe_pengirim = 'guru';
} elseif (isset($_SESSION['Siswa'])) {
    $id_pengirim = $_SESSION['id_siswa'];
    $tipe_pengirim = 'siswa';
}

$id_materi = isset($_GET['id_materi']) ? (int)$_GET['id_materi'] : 0;

// Handle delete chat
if (isset($_POST['delete_chat']) && isset($_POST['id_chat'])) {
    $id_chat = (int)$_POST['id_chat'];

    // Cek apakah pengguna adalah pemilik pesan
    $stmt = $con->prepare("SELECT id_pengirim, tipe_pengirim FROM fordisk_chat WHERE id_chat = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id_chat);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($result && $result['id_pengirim'] == $id_pengirim && $result['tipe_pengirim'] == $tipe_pengirim) {
            // Hapus balasan terlebih dahulu
            $stmt = $con->prepare("DELETE FROM fordisk_chat WHERE balasan_dari = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id_chat);
                $stmt->execute();
                $stmt->close();
            }

            // Hapus pesan utama
            $stmt = $con->prepare("DELETE FROM fordisk_chat WHERE id_chat = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id_chat);
                if ($stmt->execute()) {
                    echo "
			<script type='text/javascript'>
			setTimeout(function () {
			swal({
			title: 'Error',
			text:  'Gagal menyimpan balasan: " . addslashes($stmt->error) . "',
			type: 'error',
			timer: 3000,
			showConfirmButton: true
			});     
			},10);  
			window.setTimeout(function(){ 
			window.location.replace('index.php?page=materi&act=fordisk&id_materi=$id_materi" . (isset($_GET['ID']) ? "&ID=" . htmlspecialchars($_GET['ID']) : "") . (isset($_GET['jurusan']) ? "&jurusan=" . urlencode($_GET['jurusan']) : "") . "');
			} ,3000);   
		</script>";
                } else {
                    $_SESSION['error_message'] = "Gagal menghapus chat!";
                }
                $stmt->close();
            }
        } else {
            $_SESSION['error_message'] = "Anda hanya bisa menghapus pesan Anda sendiri!";
        }
    }

    // Redirect untuk mencegah resubmit
    $redirect_url = "index.php?page=materi&act=fordisk&id_materi=$id_materi";
    if (isset($_GET['ID'])) $redirect_url .= "&ID=" . htmlspecialchars($_GET['ID']);
    if (isset($_GET['jurusan'])) $redirect_url .= "&jurusan=" . urlencode($_GET['jurusan']);
    header("Location: $redirect_url");
    exit;
}

$stmt = $con->prepare("SELECT * FROM tb_materi WHERE id_materi = ?");
if (!$stmt) {
    $_SESSION['error_message'] = "Error preparing statement untuk materi: " . $con->error;
    header("Location: index.php?page=materi");
    exit;
}
$stmt->bind_param("i", $id_materi);
$stmt->execute();
$materi = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$materi) {
    $_SESSION['error_message'] = "Materi dengan id_materi = $id_materi tidak ditemukan!";
    header("Location: index.php?page=materi");
    exit;
}

$stmt = $con->prepare("
    SELECT c.*, 
           CASE 
             WHEN c.tipe_pengirim = 'guru' THEN g.nama_guru 
             WHEN c.tipe_pengirim = 'siswa' THEN s.nama_siswa 
           END AS nama_pengirim
    FROM fordisk_chat c
    LEFT JOIN tb_guru g ON c.id_pengirim = g.id_guru AND c.tipe_pengirim = 'guru'
    LEFT JOIN tb_siswa s ON c.id_pengirim = s.id_siswa AND c.tipe_pengirim = 'siswa'
    WHERE c.id_materi = ? AND c.balasan_dari IS NULL
    ORDER BY c.tanggal ASC
");
if (!$stmt) {
    $_SESSION['error_message'] = "Error preparing statement untuk pesan: " . $con->error;
    header("Location: index.php?page=materi");
    exit;
}
$stmt->bind_param("i", $id_materi);
$stmt->execute();
$pesan = $stmt->get_result();
$stmt->close();
?>

<div class="content-wrapper">
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success_message']) ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <h4 class="mb-3">
        <b>🗨️ Forum Diskusi: <?= htmlspecialchars($materi['judul_materi']) ?></b>
        <?php if (isset($_GET['jurusan'])): ?>
            <span class="badge badge-secondary ml-2"><?= htmlspecialchars($_GET['jurusan']) ?></span>
        <?php endif; ?>
    </h4>
    <hr>

    <?php if (isset($_GET['ID'])): ?>
        <a href="index.php?page=materi&ID=<?= htmlspecialchars($_GET['ID']) ?>" class="btn btn-outline-secondary mb-4">
            <i class="fa fa-arrow-left"></i> Kembali ke Materi
        </a>
    <?php endif; ?>

    <?php if (!isset($_GET['act']) || $_GET['act'] == 'fordisk'): ?>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5 class="card-title">💬 Kirim Pesan Baru</h5>
                <form action="index.php?page=proses&act=send&id_materi=<?= $id_materi ?><?= isset($_GET['ID']) ? '&ID=' . htmlspecialchars($_GET['ID']) : '' ?><?= isset($_GET['jurusan']) ? '&jurusan=' . urlencode($_GET['jurusan']) : '' ?>" method="POST">
                    <input type="hidden" name="id_kelas" value="<?= htmlspecialchars(isset($materi['id_kelas']) ? $materi['id_kelas'] : '') ?>">

                    <input type="hidden" name="id_jurusan" value="<?= htmlspecialchars(isset($materi['id_jurusan']) ? $materi['id_jurusan'] : '') ?>">

                    <div class="form-group">
                        <textarea name="isi_pesan" class="form-control" rows="4" placeholder="Tulis pesan atau pertanyaan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Kirim
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!isset($_GET['act']) || $_GET['act'] == 'fordisk'): ?>
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">📚 Daftar Diskusi</h5>
                <?php if ($pesan->num_rows > 0): ?>
                    <?php while ($row = $pesan->fetch_assoc()) { ?>
                        <div class="card shadow-sm mt-3 border-left-primary" style="border-left: 4px solid #007bff;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <strong><?= htmlspecialchars($row['nama_pengirim']) ?></strong>
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted mr-2"><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></small>
                                        <?php if ($row['id_pengirim'] == $id_pengirim && $row['tipe_pengirim'] == $tipe_pengirim): ?>
                                            <button onclick="confirmDelete(<?= $row['id_chat'] ?>)" class="btn btn-sm btn-outline-danger" title="Hapus pesan">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="mt-2 mb-2"><?= nl2br(htmlspecialchars($row['isi_pesan'])) ?></p>
                                <button onclick="toggleReplyForm(<?= $row['id_chat'] ?>)" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-reply"></i> Balas
                                </button>

                                <div id="reply-form-<?= $row['id_chat'] ?>" style="display:none;" class="mt-3">
                                    <form action="index.php?page=proses&act=send_reply&id_materi=<?= $id_materi ?><?= isset($_GET['ID']) ? '&ID=' . htmlspecialchars($_GET['ID']) : '' ?><?= isset($_GET['jurusan']) ? '&jurusan=' . urlencode($_GET['jurusan']) : '' ?>" method="POST">
                                        <input type="hidden" name="id_kelas" value="<?= htmlspecialchars($row['id_kelas']) ?>">
                                        <input type="hidden" name="id_jurusan" value="<?= htmlspecialchars($row['id_jurusan']) ?>">
                                        <input type="hidden" name="balasan_dari" value="<?= htmlspecialchars($row['id_chat']) ?>">
                                        <div class="form-group">
                                            <textarea name="isi_pesan" class="form-control" rows="3" placeholder="Tulis balasan..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fa fa-paper-plane"></i> Kirim Balasan
                                        </button>
                                    </form>
                                </div>

                                <?php
                                $stmt = $con->prepare("
                                    SELECT c.*, 
                                           CASE 
                                             WHEN c.tipe_pengirim = 'guru' THEN g.nama_guru 
                                             WHEN c.tipe_pengirim = 'siswa' THEN s.nama_siswa 
                                           END AS nama_pengirim
                                    FROM fordisk_chat c
                                    LEFT JOIN tb_guru g ON c.id_pengirim = g.id_guru AND c.tipe_pengirim = 'guru'
                                    LEFT JOIN tb_siswa s ON c.id_pengirim = s.id_siswa AND c.tipe_pengirim = 'siswa'
                                    WHERE c.balasan_dari = ?
                                    ORDER BY c.tanggal ASC
                                ");
                                if ($stmt) {
                                    $stmt->bind_param("i", $row['id_chat']);
                                    $stmt->execute();
                                    $balasan = $stmt->get_result();
                                    while ($reply = $balasan->fetch_assoc()) { ?>
                                        <div class="mt-3 pl-3 border-left" style="border-left: 3px solid #6c757d;">
                                            <div class="d-flex justify-content-between">
                                                <strong><?= htmlspecialchars($reply['nama_pengirim']) ?></strong>
                                                <div class="d-flex align-items-center">
                                                    <small class="text-muted mr-2"><?= date('d M Y H:i', strtotime($reply['tanggal'])) ?></small>
                                                    <?php if ($reply['id_pengirim'] == $id_pengirim && $reply['tipe_pengirim'] == $tipe_pengirim): ?>
                                                        <button onclick="confirmDeleteReply(<?= $reply['id_chat'] ?>)" class="btn btn-sm btn-outline-danger" title="Hapus balasan">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <p class="mt-2"><?= nl2br(htmlspecialchars($reply['isi_pesan'])) ?></p>
                                        </div>
                                <?php }
                                    $stmt->close();
                                } ?>
                            </div>
                        </div>
                    <?php } ?>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fa fa-comments"></i> Belum ada diskusi. Jadilah yang pertama!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php
    if (isset($_GET['act']) && $_GET['act'] == 'reply' && isset($_GET['id_chat'])) {
        $id_chat = (int)$_GET['id_chat'];
        $stmt = $con->prepare("
            SELECT c.*, 
                   CASE 
                     WHEN c.tipe_pengirim = 'guru' THEN g.nama_guru 
                     WHEN c.tipe_pengirim = 'siswa' THEN s.nama_siswa 
                   END AS nama_pengirim
            FROM fordisk_chat c
            LEFT JOIN tb_guru g ON c.id_pengirim = g.id_guru AND c.tipe_pengirim = 'guru'
            LEFT JOIN tb_siswa s ON c.id_pengirim = s.id_siswa AND c.tipe_pengirim = 'siswa'
            WHERE c.id_chat = ? AND c.id_materi = ?
        ");
        if ($stmt) {
            $stmt->bind_param("ii", $id_chat, $id_materi);
            $stmt->execute();
            $pesan_reply = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($pesan_reply) {
    ?>
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Balas Pesan dari: <?= htmlspecialchars($pesan_reply['nama_pengirim']) ?></h5>
                        <div class="alert alert-info">
                            <strong>Pesan Asli:</strong><br>
                            <?= nl2br(htmlspecialchars($pesan_reply['isi_pesan'])) ?>
                        </div>
                        <form action="index.php?page=proses&act=send_reply&id_materi=<?= $id_materi ?><?= isset($_GET['ID']) ? '&ID=' . htmlspecialchars($_GET['ID']) : '' ?><?= isset($_GET['jurusan']) ? '&jurusan=' . urlencode($_GET['jurusan']) : '' ?>" method="POST">
                            <input type="hidden" name="id_kelas" value="<?= htmlspecialchars(isset($pesan_reply['id_kelas']) ? $pesan_reply['id_kelas'] : '') ?>">

                            <input type="hidden" name="id_jurusan" value="<?= htmlspecialchars(isset($pesan_reply['id_jurusan']) ? $pesan_reply['id_jurusan'] : '') ?>">

                            <input type="hidden" name="balasan_dari" value="<?= htmlspecialchars($pesan_reply['id_chat']) ?>">
                            <div class="form-group">
                                <label for="isi_pesan">Balasan:</label>
                                <textarea name="isi_pesan" id="isi_pesan" class="form-control" rows="4" placeholder="Tulis balasan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark">
                                <i class="fa fa-reply"></i> Kirim Balasan
                            </button>
                            <a href="index.php?page=materi&act=fordisk&id_materi=<?= $id_materi ?><?= isset($_GET['ID']) ? '&ID=' . htmlspecialchars($_GET['ID']) : '' ?><?= isset($_GET['jurusan']) ? '&jurusan=' . urlencode($_GET['jurusan']) : '' ?>" class="btn btn-secondary ml-2">
                                <i class="fa fa-times"></i> Batal
                            </a>
                        </form>
                    </div>
                </div>
    <?php
            }
        }
    }
    ?>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus pesan ini?</p>
                <small class="text-danger">
                    <i class="fa fa-warning"></i> Menghapus pesan utama akan menghapus semua balasan yang terkait!
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    <input type="hidden" name="delete_chat" value="1">
                    <input type="hidden" name="id_chat" id="deleteIdChat">
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Balasan -->
<div class="modal fade" id="deleteReplyModal" tabindex="-1" role="dialog" aria-labelledby="deleteReplyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteReplyModalLabel">Konfirmasi Hapus Balasan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus balasan ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteReplyForm" method="POST" style="display:inline;">
                    <input type="hidden" name="delete_chat" value="1">
                    <input type="hidden" name="id_chat" id="deleteReplyIdChat">
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleReplyForm(id) {
        const form = document.getElementById('reply-form-' + id);
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    function confirmDelete(id) {
        document.getElementById('deleteIdChat').value = id;
        $('#deleteModal').modal('show');
    }

    function confirmDeleteReply(id) {
        document.getElementById('deleteReplyIdChat').value = id;
        $('#deleteReplyModal').modal('show');
    }
</script>

<?php ob_end_flush(); ?>