<?php
// PATH WAJIB BENAR
include 'config.php';

// OPTIONAL DEBUG (boleh hapus kalau sudah jalan)
if (!$conn) {
    die("Koneksi database gagal");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Komentar Vulnerable</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card p-4 border-danger shadow">
            <h4 class="text-danger mb-4">
                Diskusi Publik (Rentan XSS & HTML Injection)
            </h4>

            <!-- FORM KOMENTAR -->
            <form method="POST" class="mb-4">
                <label class="form-label fw-bold">Tulis Komentar:</label>
                <textarea
                    name="comment"
                    class="form-control mb-2"
                    rows="3"
                    placeholder="Masukkan payload XSS di sini..."
                    required></textarea>
                <button class="btn btn-danger w-100">Kirim Komentar</button>
            </form>

            <hr>
            <h5>Daftar Komentar:</h5>

            <div class="mt-3">
                <?php
                // INSERT DATA (SENGAJA RENTAN)
                if ($_SERVER["REQUEST_METHOD"] === "POST") {
                    $comment = $_POST['comment'];

                    // QUERY TANPA FILTER (VULNERABLE)
                    $query = "INSERT INTO comments (body) VALUES ('$comment')";
                    $result = mysqli_query($conn, $query);

                    if (!$result) {
                        echo "<div class='alert alert-warning mt-3'>
            SQL Error: " . mysqli_error($conn) . "
          </div>";
                    }
                }

                // TAMPILKAN KOMENTAR (SENGAJA TANPA htmlspecialchars)
                $res = mysqli_query($conn, "SELECT body FROM comments ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "
                <div class='card mb-3 shadow-sm'>
                    <div class='card-body bg-white text-dark'>
                        {$row['body']}
                    </div>
                </div>
                ";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>