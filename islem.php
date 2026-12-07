<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$adSoyad = htmlspecialchars(trim($_POST["ad_soyad"] ?? ""), ENT_QUOTES, "UTF-8");
$eposta  = htmlspecialchars(trim($_POST["eposta"] ?? ""), ENT_QUOTES, "UTF-8");
$mesaj   = htmlspecialchars(trim($_POST["mesaj"] ?? ""), ENT_QUOTES, "UTF-8");

if ($adSoyad === "" || !filter_var($eposta, FILTER_VALIDATE_EMAIL) || $mesaj === "") {
    echo "<!DOCTYPE html><html lang='tr'><head><meta charset='UTF-8'><title>Eksik Bilgi</title></head><body>";
    echo "<h2>Form bilgileri eksik veya hatalı.</h2>";
    echo "<p><a href='index.html'>Ana sayfaya dön</a></p>";
    echo "</body></html>";
    exit;
}

$zaman = date("Y-m-d H:i:s");
$kayitMetni = "[" . $zaman . "] Ad Soyad: " . $adSoyad . " | E-posta: " . $eposta . " | Mesaj: " . $mesaj . PHP_EOL;
file_put_contents("kayitlar.txt", $kayitMetni, FILE_APPEND | LOCK_EX);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Başvurunuz Alındı | Demir &amp; Rota Dijital</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8fafc;
      color: #0f172a;
      margin: 0;
      padding: 40px 16px;
    }
    .onay-karti {
      max-width: 600px;
      margin: 0 auto;
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 12px;
      padding: 28px;
    }
    h1 {
      margin-top: 0;
      color: #1d4ed8;
      font-size: 1.5rem;
    }
    .ozet-satir {
      margin: 12px 0;
      padding: 10px 12px;
      background-color: #f1f5f9;
      border-radius: 8px;
    }
    .geri-link {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 16px;
      background-color: #0d9488;
      color: #ffffff;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="onay-karti">
    <h1>Mesajınız başarıyla alındı!</h1>
    <p>Gönderdiğiniz bilgilerin özeti aşağıdadır:</p>
    <div class="ozet-satir"><strong>Ad Soyad:</strong> <?= $adSoyad ?></div>
    <div class="ozet-satir"><strong>E-posta:</strong> <?= $eposta ?></div>
    <div class="ozet-satir"><strong>Mesaj:</strong><br /><?= nl2br($mesaj) ?></div>
    <a href="index.html" class="geri-link">← Siteye Geri Dön</a>
  </div>
</body>
</html>